<?php

namespace Dedesfr\DiscordLogger;

use Illuminate\Support\ServiceProvider;

class DiscordLoggerServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/discordlogger.php', 'discordlogger');
    }

    public function boot()
    {
        // Publish configuration
        $this->publishes([
            __DIR__.'/../config/discordlogger.php' => config_path('discordlogger.php'),
        ], 'config');

        // Load routes
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
    }
}
