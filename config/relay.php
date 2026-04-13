<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Relay App Key
    |--------------------------------------------------------------------------
    | Your Relay Cloud app key. Find this in your Relay Cloud dashboard
    | at https://relaycloud.dev under your project's credentials.
    */
    'key' => env('RELAY_APP_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Relay App Secret
    |--------------------------------------------------------------------------
    | Your Relay Cloud app secret. Keep this private — never commit it.
    */
    'secret' => env('RELAY_APP_SECRET', ''),

    /*
    |--------------------------------------------------------------------------
    | Relay App ID
    |--------------------------------------------------------------------------
    | Your Relay Cloud app ID. Optional — defaults to the app key if not set.
    */
    'app_id' => env('RELAY_APP_ID', null),

    /*
    |--------------------------------------------------------------------------
    | Relay Host
    |--------------------------------------------------------------------------
    | The WebSocket host. Defaults to Relay Cloud. Override this if you are
    | self-hosting the Relay server.
    */
    'host' => env('RELAY_HOST', 'ws.relaycloud.dev'),

    /*
    |--------------------------------------------------------------------------
    | Relay Port
    |--------------------------------------------------------------------------
    */
    'port' => env('RELAY_PORT', 443),

    /*
    |--------------------------------------------------------------------------
    | Relay Scheme
    |--------------------------------------------------------------------------
    | Use 'https' for Relay Cloud and most self-hosted setups with SSL.
    | Use 'http' only for local development without SSL.
    */
    'scheme' => env('RELAY_SCHEME', 'https'),

    /*
    |--------------------------------------------------------------------------
    | Laravel Echo Frontend Config
    |--------------------------------------------------------------------------
    | These values are used by the InstallCommand to generate your Echo config.
    */
    'echo' => [
        'broadcaster' => 'pusher',
        'key' => env('RELAY_APP_KEY', ''),
        'wsHost' => env('RELAY_HOST', 'ws.relaycloud.dev'),
        'wsPort' => env('RELAY_PORT', 443),
        'wssPort' => env('RELAY_PORT', 443),
        'forceTLS' => true,
        'encrypted' => true,
        'disableStats' => true,
        'enabledTransports' => ['ws', 'wss'],
    ],
];
