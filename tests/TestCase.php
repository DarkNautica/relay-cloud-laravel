<?php

namespace RelayHQ\RelayCloud\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use RelayHQ\RelayCloud\RelayCloudServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [RelayCloudServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('relay.key', 'test-key-123');
        $app['config']->set('relay.secret', 'test-secret-abc');
        $app['config']->set('relay.host', 'ws.relaycloud.dev');
        $app['config']->set('relay.port', 443);
        $app['config']->set('relay.scheme', 'https');
    }
}
