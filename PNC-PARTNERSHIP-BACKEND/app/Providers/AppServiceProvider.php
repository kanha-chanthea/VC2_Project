<?php

namespace App\Providers;

use App\Models\Agreement;
use App\Observers\AgreementObserver;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        config([
            'app.frontend_url' => env('FRONTEND_URL', env('APP_URL', 'http://localhost')),
        ]);
    }

    public function boot(): void
    {
        Gate::before(function ($user) {
            if ($user->hasRole('Admin')) {
                return true;
            }
        });

        // Register AgreementObserver to log auto-status changes
        Agreement::observe(AgreementObserver::class);
    }
}
