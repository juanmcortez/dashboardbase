<?php

namespace App\Providers;

use App\Models\Users\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::before(fn (User $user, string $ability) => $user->hasRole('superadmin') ? true : null);

        Gate::define('view-action-logs', fn (User $user) => $user->hasRole('superadmin'));
    }
}
