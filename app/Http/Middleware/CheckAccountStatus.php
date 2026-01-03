<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckAccountStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::User();

        if ($user && $user->accountStatus) { 

            if (in_array($user->accountStatus->status, ['deactivated', 'suspended'])) {

                Auth::logout();

                return redirect()->route('login')->withErrors([
                    'student_id' => 'Your account is ' . $user->accountStatus->status .
                        '. Reason: ' . ($user->accountStatus->reason ?? 'Please contact admin.')
                ]);
            }
        }

        return $next($request);
    }
}
