<?php

namespace RelayHQ\RelayCloud;

use Illuminate\Broadcasting\Broadcasters\PusherBroadcaster;
use Pusher\Pusher;

class RelayCloudBroadcaster extends PusherBroadcaster
{
    public function __construct(Pusher $pusher, array $config = [])
    {
        parent::__construct($pusher);
    }

    /**
     * Return the Pusher client configured for Relay Cloud.
     * Allows access for testing and introspection.
     */
    public function getPusher(): Pusher
    {
        return $this->pusher;
    }
}
