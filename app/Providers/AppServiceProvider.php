<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces
use App\Interfaces\AppointmentRepositoryInterface;
use App\Interfaces\BarberRepositoryInterface;
use App\Interfaces\ServiceRepositoryInterface;

// Repositories
use App\Repositories\Eloquent\AppointmentRepository;
use App\Repositories\Eloquent\BarberRepository;
use App\Repositories\Eloquent\ServiceRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            BarberRepositoryInterface::class,
            BarberRepository::class
        );

        $this->app->bind(
            ServiceRepositoryInterface::class,
            ServiceRepository::class
        );

        $this->app->bind(
            AppointmentRepositoryInterface::class,
            AppointmentRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Forçar HTTPS em produção (Railway, Heroku, etc) para evitar erro 419 no CSRF
        if (config('app.env') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        \Illuminate\Support\Facades\Gate::define('admin', function (\App\Models\User $user) {
            return $user->isAdmin();
        });

        \Illuminate\Support\Facades\Gate::define('employee', function (\App\Models\User $user) {
            return $user->isEmployee();
        });
    }
}
