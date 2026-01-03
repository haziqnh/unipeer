<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\TutoringSession;
use Carbon\Carbon;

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
        View::composer(['layouts.app'], function ($view) {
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

            if (!Auth::check()) {
                $view->with([
                    'upcomingSessions' => collect(),
                    'jsSessions' => [],
                ]);
                return;
            }

            $userId = Auth::id();
            $sessions = TutoringSession::with(['subject', 'tutor.profile', 'learner.profile'])
                ->where(function ($q) use ($userId) {
                    $q->where('learner_id', $userId)
                        ->orWhere('tutor_id', $userId);
                })
                ->where('status', 'confirmed')
                ->where('start_at', '>=', now())
                ->orderBy('start_at')
                ->limit(5)
                ->get();

            $jsSessions = $sessions->map(function ($session) use ($userId) {

                $with = $session->tutor_id === $userId
                    ? $session->learner->profile->full_name
                    : $session->tutor->profile->full_name;

                return [
                    'date'  => $session->start_at->toDateString(),
                    'title' => 'Upcoming session at ' . $session->start_at->format('g:i A'),
                ];
            });

            $view->with([
                'upcomingSessions' => $sessions,
                'jsSessions' => $jsSessions,
            ]);
        });
    }
}
