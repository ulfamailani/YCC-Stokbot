<?php

namespace App\Providers;

use App\Models\User;
use App\Services\StatsService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(StatsService::class);
    }

    public function boot(): void
    {
        Gate::define('admin', fn (User $user) => $user->role === 'admin');
        Paginator::defaultView('vendor.pagination.stokbot');
        View::composer('layouts.app', function ($view) {
            $view->with('bell', auth()->check() ? app(StatsService::class)->bellCount() : 0);
        });
    }
}
