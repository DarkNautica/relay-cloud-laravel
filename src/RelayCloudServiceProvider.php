<?php

namespace RelayHQ\RelayCloud;

use Illuminate\Broadcasting\BroadcastManager;
use Illuminate\Support\ServiceProvider;

class RelayCloudServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/relay.php',
            'relay'
        );
    }

    public function boot(): void
    {
        // Allow config publishing
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/relay.php' => config_path('relay.php'),
            ], 'relay-config');

            $this->commands([
                Console\InstallCommand::class,
            ]);
        }

        // Register the relay-cloud broadcasting driver
        $this->app->make(BroadcastManager::class)
            ->extend('relay-cloud', function ($app, $config) {
                return new RelayCloudBroadcaster(
                    new \Pusher\Pusher(
                        config('relay.key'),
                        config('relay.secret'),
                        config('relay.app_id') ?? config('relay.key'),
                        [
                            'host'   => config('relay.host'),
                            'port'   => config('relay.port'),
                            'scheme' => config('relay.scheme'),
                        ]
                    ),
                    $config
                );
            });

        // Auto-configure broadcasting if RELAY_APP_KEY is present
        // and the app has not already set a default broadcaster
        $this->configureDefaultBroadcaster();
    }

    protected function configureDefaultBroadcaster(): void
    {
        // Only auto-configure if the user hasn't explicitly set a broadcaster
        // (i.e. BROADCAST_CONNECTION env var is not set to something else)
        $currentDefault = config('broadcasting.default');

        // Only auto-configure if relay credentials are set
        if (empty(config('relay.key')) || empty(config('relay.secret'))) {
            // If relay-cloud is explicitly set as the default but credentials
            // are missing, register a stub that throws a helpful error
            if ($currentDefault === 'relay-cloud') {
                throw new \RuntimeException(
                    'Relay Cloud is set as your broadcast driver but RELAY_APP_KEY and RELAY_APP_SECRET are not configured. Add them to your .env file. Find your credentials at https://relaycloud.dev'
                );
            }
            return;
        }
        if ($currentDefault !== null && $currentDefault !== 'null' && $currentDefault !== 'relay-cloud') {
            return;
        }

        // Set relay-cloud as the default broadcaster at runtime
        // This does NOT modify any config files on disk
        config(['broadcasting.default' => 'relay-cloud']);

        // Inject the relay-cloud connection into broadcasting.connections
        // so BroadcastManager can find it without config/broadcasting.php edits
        config([
            'broadcasting.connections.relay-cloud' => [
                'driver' => 'relay-cloud',
                'key'    => config('relay.key'),
                'secret' => config('relay.secret'),
                'app_id' => config('relay.app_id') ?? config('relay.key'),
                'host'   => config('relay.host'),
                'port'   => config('relay.port'),
                'scheme' => config('relay.scheme'),
            ],
        ]);
    }
}
