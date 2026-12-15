<?php

namespace App\Providers;

use App\Models\JenisIncoming;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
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