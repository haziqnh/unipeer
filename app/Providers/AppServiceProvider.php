<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
Use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
       $this->app->bind(\App\Services\Otp\OtpSender::class, \App\Services\Otp\EmailOtpSender::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
