<?php

namespace App\Providers;

use App\Models\Role;
use App\Models\ShortUrl;
use App\Models\User;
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
        Gate::define('invite-admin-new-company', function (User $user): bool {
            return $user->isSuperAdmin();
        });

        Gate::define('invite-user-own-company', function (User $user, string $roleName): bool {
            if (! $user->isAdmin()) {
                return false;
            }

            return in_array($roleName, [Role::ADMIN, Role::MEMBER], true);
        });

        Gate::define('short-urls.create', function (User $user): bool {
            return $user->hasRole(Role::SALES) || $user->hasRole(Role::MANAGER);
        });

        Gate::define('short-urls.viewAny', function (User $user): bool {
            if ($user->isSuperAdmin()) {
                return false;
            }

            return $user->isAdmin()
                || $user->isMember()
                || $user->hasRole(Role::SALES)
                || $user->hasRole(Role::MANAGER);
        });

        Gate::define('short-urls.view', function (User $user, ShortUrl $shortUrl): bool {
            if ($user->isSuperAdmin()) {
                return false;
            }

            if ($user->isAdmin()) {
                return $shortUrl->company_id !== $user->company_id;
            }

            if ($user->isMember()) {
                return $shortUrl->created_by_user_id !== $user->id;
            }

            return false;
        });
    }
}
