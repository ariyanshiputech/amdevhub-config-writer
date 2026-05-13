<?php

namespace Amdevhub\ConfigWriter;

use Illuminate\Support\ServiceProvider;

class ConfigWriterServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot(): void
    {
        // Publish config file
        $this->publishes([
            __DIR__.'/../config/config-writer.php' => config_path('config-writer.php'),
        ], 'config-writer-config');
    }

    /**
     * Register the application services.
     */
    public function register(): void
    {
        // Merge config file
        $this->mergeConfigFrom(__DIR__.'/../config/config-writer.php', 'config-writer');
    }
}
