<?php

namespace Calema\AnnouncementSystem;

use Illuminate\Support\ServiceProvider;

class AnnouncementSystemServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/announcement-system.php', 'announcement-system'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');

        // Load routes
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');

        // Load views
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'announcement-system');

        // Publish config
        $this->publishes([
            __DIR__.'/../config/announcement-system.php' => config_path('announcement-system.php'),
        ], 'announcement-system-config');

        // Publish views
        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/announcement-system'),
        ], 'announcement-system-views');

        // Publish migrations
        $this->publishes([
            __DIR__.'/Database/Migrations' => database_path('migrations'),
        ], 'announcement-system-migrations');
    }
}
