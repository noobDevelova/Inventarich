<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Gate: Manage admin accounts (Super Admin only)
        Gate::define('manage-admins', function ($user) {
            return $user->isSuperAdmin();
        });

        // Gate: Manage categories (Super Admin only)
        Gate::define('manage-categories', function ($user) {
            return $user->isSuperAdmin();
        });

        // Gate: View activity logs (Super Admin only)
        Gate::define('view-logs', function ($user) {
            return $user->isSuperAdmin();
        });

        // Gate: Manage items (Both roles can manage items)
        Gate::define('manage-items', function ($user) {
            return $user->isSuperAdmin() || $user->isAdmin();
        });
    }
}
