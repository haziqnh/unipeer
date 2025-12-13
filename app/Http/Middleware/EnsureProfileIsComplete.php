<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileIsComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        $profile = $user->profile;

        $isIncomplete =
            !$profile ||
            empty($profile->full_name) ||
            empty($profile->ic_number) ||
            empty($profile->phone);

        if ($isIncomplete && !$request->routeIs('settings.account') && !$request->routeIs('settings.account.update')) {
            return redirect()->route('settings.account')->with('warning', 'Please complete your profile details before continuing.');
        }

        return $next($request);
    }
}
