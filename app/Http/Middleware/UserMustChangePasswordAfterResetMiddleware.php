<?php

namespace App\Http\Middleware;

use App\Models\User;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserMustChangePasswordAfterResetMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        /** @var User $user */
        $user = auth()->user();

        $diff_days = 0;
        if ($user->password_last_changed) {
            $diff_days = Carbon::today()->diffInDays($user->password_last_changed);
        }

        if ($user->password_reset || ($user->password_expiry_days && $diff_days >= $user->password_expiry_days))
        {
            return redirect('/password/change');
        }

        return $next($request);
    }
}
