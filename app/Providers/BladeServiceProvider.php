<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider {
    /**
     * Register services.
     */
    public function register(): void {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {
        Blade::directive('activeRoute', function ($routes) {
            return "<?php echo request()->routeIs($routes) ? 'active' : ''; ?>";
        });
    }
}
