<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;
use App\Services\ParkingSyncService;
use Illuminate\Support\Facades\Event;
use Illuminate\Console\Scheduling\Schedule;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrap();

        // Share menus with all views
        $this->shareMenusWithViews();

        // Auto-sync when coming online (for web applications)
        $this->setupNetworkStateListening();

        // Periodic sync scheduling
        $this->setupPeriodicSync();
    }

    /**
     * Share menus with all views
     */
    protected function shareMenusWithViews()
    {
        View::composer('*', function ($view) {
            $user = Auth::user();
            $menus = collect();

            if ($user) {
                $isSuperAdmin = $user->hasRole('Super Admin');

                if ($isSuperAdmin) {
                    // Super Admin gets access to all menus and submenus
                    $menus = Menu::whereNull('parent_id')
                        ->with('submenus')
                        ->orderBy('order')
                        ->get();
                } else {
                    // For non-super admins, fetch allowed menu_ids from roles
                    $roleMenuIds = $user->roles
                        ->pluck('menu_ids')
                        ->filter()
                        ->flatMap(function ($json) {
                            return json_decode($json, true) ?? [];
                        })
                        ->unique()
                        ->values()
                        ->toArray();

                    // Load parent menus
                    $menus = Menu::whereNull('parent_id')
                        ->with('submenus')
                        ->orderBy('order')
                        ->get();

                    // Filter parent menus
                    $menus = $menus->filter(function ($menu) use ($roleMenuIds) {
                        return in_array((string)$menu->id, $roleMenuIds);
                    });

                    // Filter submenus
                    foreach ($menus as $menu) {
                        $menu->submenus = $menu->submenus->filter(function ($submenu) use ($roleMenuIds) {
                            return in_array((string)$submenu->id, $roleMenuIds);
                        });
                    }
                }
            }

            $view->with('menus', $menus);
        });
    }

    /**
     * Setup network state listening for auto-sync
     */
    protected function setupNetworkStateListening()
    {
        // Check if we're running in a console context (artisan commands)
        if ($this->app->runningInConsole()) {
            return;
        }

        // Listen for online/offline events (you may need to implement this)
        Event::listen('network.online', function () {
            $syncService = app(ParkingSyncService::class);
            $syncService->syncToServer();
            $syncService->syncFromServer();
        });

        // Alternatively, you can use JavaScript to detect online/offline status
        // and make AJAX calls to trigger sync
    }

    /**
     * Setup periodic sync scheduling
     */
    protected function setupPeriodicSync()
    {
        // Only schedule in console mode (for artisan commands)
        if ($this->app->runningInConsole()) {
            $this->app->booted(function () {
                $schedule = $this->app->make(Schedule::class);
                
                if (config('app.sync_auto', true)) {
                    $schedule->call(function () {
                        $syncService = app(ParkingSyncService::class);
                        $syncService->syncToServer();
                        $syncService->syncFromServer();
                    })->everyFiveMinutes()
                      ->name('parking-sync')
                      ->withoutOverlapping()
                      ->onOneServer(); // If using multiple servers
                }
            });
        }
    }
}