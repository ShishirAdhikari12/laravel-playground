<?php

namespace App\Providers;

use App\Contracts\NotificationService;
use App\Contracts\PaymentService;
use App\Services\EmailNotificationService;
use App\Services\EsewaPaymentService;
use App\Services\ProductCounter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            NotificationService::class, EmailNotificationService::class
        );
        $this->app->bind(
            PaymentService::class, EsewaPaymentService::class
        );
        $this->app->singleton(ProductCounter::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Relation::enforceMorphMap([
            'student' => 'App\Models\Student',
            'teacher' => 'App\Models\Teacher',
        ]);
    }
}
