<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login'); // If user is not authenticated redirect to login
        }

        if (!$user->roles()->whereIn('name', $roles)->exists()) {
            abort(403, 'You do not have permissions to access this resource.'); // If user does not have any of the required roles
        }

        return $next($request);
    }
}
