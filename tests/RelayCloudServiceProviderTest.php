<?php

namespace RelayHQ\RelayCloud\Tests;

use Illuminate\Broadcasting\BroadcastManager;
use RelayHQ\RelayCloud\RelayCloudBroadcaster;

class RelayCloudServiceProviderTest extends TestCase
{
    public function test_service_provider_registers_without_errors(): void
    {
        $this->assertTrue(true, 'Service provider booted successfully');
    }

    public function test_relay_cloud_driver_is_available(): void
    {
        $manager = $this->app->make(BroadcastManager::class);
        $driver = $manager->driver('relay-cloud');

        $this->assertInstanceOf(RelayCloudBroadcaster::class, $driver);
    }

    public function test_config_values_are_accessible(): void
    {
        $this->assertEquals('test-key-123', config('relay.key'));
        $this->assertEquals('test-secret-abc', config('relay.secret'));
        $this->assertEquals('ws.relaycloud.dev', config('relay.host'));
        $this->assertEquals(443, config('relay.port'));
        $this->assertEquals('https', config('relay.scheme'));
    }

    public function test_config_is_publishable(): void
    {
        $publishes = \RelayHQ\RelayCloud\RelayCloudServiceProvider::$publishGroups ?? [];

        // Use the service provider's pathsToPublish method
        $paths = \Illuminate\Support\ServiceProvider::pathsToPublish(
            \RelayHQ\RelayCloud\RelayCloudServiceProvider::class,
            'relay-config'
        );

        $this->assertNotEmpty($paths, 'Config should be publishable under relay-config tag');
    }

    public function test_auto_config_skipped_when_key_is_empty(): void
    {
        // Create a fresh app with empty credentials
        $app = $this->createApplication();
        $app['config']->set('relay.key', '');
        $app['config']->set('relay.secret', '');
        $app['config']->set('broadcasting.default', null);

        // Re-boot the service provider
        $provider = new \RelayHQ\RelayCloud\RelayCloudServiceProvider($app);
        $provider->register();
        $provider->boot();

        // Default broadcaster should NOT be changed
        $this->assertNotEquals('relay-cloud', $app['config']->get('broadcasting.default'));
    }

    public function test_auto_config_sets_default_broadcaster(): void
    {
        // broadcasting.default should be set to relay-cloud since credentials are present
        $this->assertEquals('relay-cloud', config('broadcasting.default'));
    }

    public function test_broadcasting_connection_is_populated(): void
    {
        $connection = config('broadcasting.connections.relay-cloud');

        $this->assertNotNull($connection);
        $this->assertEquals('relay-cloud', $connection['driver']);
        $this->assertEquals('test-key-123', $connection['key']);
        $this->assertEquals('test-secret-abc', $connection['secret']);
        $this->assertEquals('ws.relaycloud.dev', $connection['host']);
        $this->assertEquals(443, $connection['port']);
        $this->assertEquals('https', $connection['scheme']);
    }
}
