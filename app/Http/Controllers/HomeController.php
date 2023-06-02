<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = auth()->user();
        $permissions = $user->getAllPermissions();
        $user = $user->toArray();
        $user['permissions'] = $permissions;

        return view('application' , [
            'user' => $user
        ]);
    }

    public function passwordView()
    {
        return view('auth.reset');
    }

    public function password(Request $request)
    {
        /** @var User $user */
        $user = auth()->user();

        $request->validate([
            'old_password' => ['required','current_password'],
            'password' => password_policy($user),
        ],[
            'old_password.current_password' => 'Your old password is wrong'
        ]);

        $user->update([
            'password_reset' => null,
            'password_last_changed' => now(),
            'password' => Hash::make($request->get('password'))
        ]);

        return api()->message('Password was changed successfully')->build();

    }
}
