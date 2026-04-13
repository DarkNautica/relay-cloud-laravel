<?php

namespace RelayHQ\RelayCloud\Tests;

use Illuminate\Broadcasting\BroadcastManager;
use Illuminate\Broadcasting\Broadcasters\PusherBroadcaster;
use Pusher\Pusher;
use RelayHQ\RelayCloud\RelayCloudBroadcaster;

class RelayCloudBroadcasterTest extends TestCase
{
    public function test_broadcaster_extends_pusher_broadcaster(): void
    {
        $broadcaster = $this->app->make(BroadcastManager::class)->driver('relay-cloud');

        $this->assertInstanceOf(PusherBroadcaster::class, $broadcaster);
        $this->assertInstanceOf(RelayCloudBroadcaster::class, $broadcaster);
    }

    public function test_get_pusher_returns_pusher_instance(): void
    {
        /** @var RelayCloudBroadcaster $broadcaster */
        $broadcaster = $this->app->make(BroadcastManager::class)->driver('relay-cloud');

        $this->assertInstanceOf(Pusher::class, $broadcaster->getPusher());
    }

    public function test_pusher_is_configured_with_relay_settings(): void
    {
        /** @var RelayCloudBroadcaster $broadcaster */
        $broadcaster = $this->app->make(BroadcastManager::class)->driver('relay-cloud');
        $pusher = $broadcaster->getPusher();

        $settings = $pusher->getSettings();

        $this->assertEquals('ws.relaycloud.dev', $settings['host']);
        $this->assertEquals(443, $settings['port']);
        $this->assertEquals('https', $settings['scheme']);
    }
}
