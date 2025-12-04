<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer(['layouts.learner', 'layouts.tutor', 'layouts.admin'], function ($view) {
            if (Auth::check()) {

                $user = Auth::user();

                $notifications = $user->notifications()
                    ->orderBy('notification_user.created_at', 'desc')
                    ->limit(10)
                    ->get();

                $unreadCount = $user->notifications()
                    ->wherePivot('read_at', null)
                    ->count();
            } else {
                $notifications = collect();
                $unreadCount = 0;
            }

            $view->with(compact('notifications', 'unreadCount'));
        });
    }
}
