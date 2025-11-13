<?php

namespace App\Http\Controllers;

use App\Jobs\SendEmailOTP;
use App\Jobs\SendEmailResetToken;
use App\Jobs\SendSMSOTP;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginView()
    {
        return view('auth.login');
    }

    public function registerView()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:artisan,client']
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_activated' => true,
            'password_reset' => null,
            'password_last_changed' => now(),
            'password_expiry_days' => 999, // Set high value to prevent immediate password expiry
            'two_factor' => 'disabled',
            'status' => 1,
            'login_attempts' => 0,
            'reset_attempts' => 0,
            'otp_login_email' => false,
            'otp_login_sms' => false
        ]);

        return api()->success(true)->build('Registration successful! Please login to continue.');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function otp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => 'required'
        ]);

        /** @var User $user */
        $user = User::query()->where('email', '=', $request->get('email'))->first();

        if ($user) {

            if ($user->login_attempts >= 3) {
                return validation_error('email', 'Your account is locked');
            }

            $user->update([
                'login_attempts' => (int)$user->login_attempts + 1,
            ]);

            if (Hash::check($request->get('password'), $user->password)) {

                $user->update([
                    'login_attempts' => 0,
                ]);

                if ($user->status) {
                    if ($user->two_factor === "enabled") {

                        $otp = config('app.env') == 'local' ? 123456 : random_int(100000, 999999);

                        $message = 'Your OTP Sent to ';

                        if ($user->otp_login_email) {
                            $message .= obfuscate_email($user->email) . ' ';
                            dispatch(new SendEmailOTP($user->email, $otp));
                        }

                        if ($user->otp_login_sms) {
                            $message .= obfuscate_phone_number($user->phone);
                            dispatch(new SendSMSOTP($user->phone, $otp));
                        }

                        $user->update([
                            'otp' => Hash::make($otp),
                            'otp_expiry' => now()->addMinutes(30)
                        ]);

                        return api()->data('requires_otp', true)->build($message);

                    } else {

                        $user->update([
                            'last_login' =>  now()
                        ]);

                        Auth::login($user, true); // Remember the user
                        
                        // Force session regeneration to prevent issues
                        request()->session()->regenerate();
                        
                        return api()->data('login', true)->data('role', $user->role)->build('Welcome Back , ' . $user->name);
                    }

                }

                return validation_error('email', 'Your account is disabled');
            }
        }

        return validation_error('email', 'Your login credentials are incorrect');
    }


    public function login(Request $request)
    {

        $request->validate([
            'email' => ['required', 'email'],
            'password' => 'required',
            'otp' => 'required',
        ]);

        /** @var User $user */
        $user = User::query()->where('email', '=', $request->get('email'))->first();


        // Check if User Exists

        if ($user) {
            // Check if user password matches

            if (Hash::check($request->get('password'), $user->password)) {
                // check if user otp matches

                if (Hash::check($request->get('otp'), $user->otp)) {
                    // check if otp is still valid

                    if ($user->otp_expiry >= now()) {

                        $user->update([
                            'last_login' =>  now()
                        ]);

                        Auth::loginUsingId($user->id);
                        return api()->success(true)->data('role', $user->role)->build('Welcome Back , ' . $user->full_name);
                    }

                    return validation_error('otp', 'OTP expired , request new OTP');
                }
            }
        }

        return validation_error('email', 'Your login credentials are incorrect or OTP');

    }


    public function resetView()
    {
        return view('auth.reset');
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        /** @var User $user */
        $user = User::query()->where('email', '=', $request->get('email'))->first();

        if ($user)
        {

            $otp = config('app.env') == 'local' ? 123456 : random_int(100000, 999999);

            $message = 'Your password reset Token Sent to ' . obfuscate_email($user->email);

            $user->update([
                'password_reset_token' => Hash::make($otp),
                'password_reset_token_expiry' => now()->addHour()
            ]);

            dispatch(new SendEmailResetToken($user->email, $otp));

            return api()->build($message);
        }

        return validation_error('email', 'Invalid Credentials');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'token' => 'required',
        ]);

        /** @var User $user */
        $user = User::query()->where('email', '=', $request->get('email'))->first();

        // Check if User Exists

        if ($user) {

            if ($user->reset_attempts >= 3 )
            {
                return validation_error('email' , 'Account reset password locked');
            }

            $user->update([
                'reset_attempts' => (int)$user->reset_attempts + 1
            ]);

            // check if user otp matches

            if (Hash::check($request->get('token'), $user->password_reset_token)) {
                // check if otp is still valid

                $user->update([
                    'reset_attempts' => 0
                ]);

                if ($user->password_reset_token_expiry >= now()) {

                    $request->validate([
                        'password' => password_policy($user)
                    ]);

                    $user->update([
                        'password' => Hash::make($request->get('password')),
                        'password_reset' => null,
                        'password_last_changed'=> now(),
                        'login_attempts' => 0,
                    ]);

                    return api()->success(true)->build('Password was changed Successfully');
                }

                return validation_error('otp', 'Token expired , request new Token');
            }
        }

        return validation_error('email', 'Invalid Email or Token');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

}
