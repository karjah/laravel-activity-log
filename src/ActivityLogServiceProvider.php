<?php

namespace Karjah\ActivityLog;

use Illuminate\Support\ServiceProvider;

class ActivityLogServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Automatically load migrations from the package
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                \Karjah\ActivityLog\Commands\CleanActivityLogCommand::class,
            ]);
        }
    }

    public function register()
    {
        // Bind the logger class to the 'activity-log' key in the container
        $this->app->bind('activity-log', function ($app) {
            return new \Karjah\ActivityLog\ActivityLogger();
        });

        // Register the alias automatically (Laravel 11+ compatible)
        $this->app->booting(function () {
            $loader = \Illuminate\Foundation\AliasLoader::getInstance();
            $loader->alias('ActivityLog', \Karjah\ActivityLog\Facades\ActivityLog::class);
        });
    }
}
