<?php

namespace App\Providers;

use App\Models\JenisIncoming;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::define('permission', function (User $user, string $permissionName) {
            return $user->hasPermission($permissionName);
        });

        Gate::define('role', function (User $user, string $roleName) {
            if (strtolower(trim((string) $user->role)) === strtolower(trim($roleName))) {
                return true;
            }

            return $user->rbacRoles()
                ->where(function ($q) use ($roleName) {
                    $q->where('slug', $roleName)->orWhere('name', $roleName);
                })
                ->exists();
        });

        Gate::before(function (User $user, string $ability) {
            if (strtolower(trim((string) $user->role)) === 'admin') {
                return true;
            }

            if ($user->hasPermission('super-admin')) {
                return true;
            }

            return null;
        });

        $memoizedMenu = null;

        View::composer('*', function ($view) use (&$memoizedMenu): void {
            if ($memoizedMenu === null) {
                try {
                    $memoizedMenu = Cache::remember('jenis_incoming_menu_v1', 300, function () {
                        if (! Schema::hasTable('jenis_incomings')) {
                            return collect();
                        }

                        return JenisIncoming::query()
                            ->orderBy('id')
                            ->get();
                    });
                } catch (Throwable $exception) {
                    $memoizedMenu = collect();
                }
            }

            $view->with('jenisIncomingMenu', $memoizedMenu);
        });
    }
}
