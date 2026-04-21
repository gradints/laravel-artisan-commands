<?php

namespace Gradin\LaravelArtisanCommands;

use Gradin\LaravelArtisanCommands\Console\Commands\MakeAttribute;
use Illuminate\Support\ServiceProvider;

class LaravelArtisanCommandsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                MakeAttribute::class,
            ]);
        }
    }
}
