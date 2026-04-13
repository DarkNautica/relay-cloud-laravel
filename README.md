# Relay Cloud for Laravel

[![Tests](https://github.com/DarkNautica/relay-cloud-laravel/actions/workflows/tests.yml/badge.svg)](https://github.com/DarkNautica/relay-cloud-laravel/actions/workflows/tests.yml)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/darknautica/relay-cloud-laravel.svg)](https://packagist.org/packages/darknautica/relay-cloud-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

Zero-config WebSocket broadcasting for Laravel, powered by [Relay Cloud](https://relaycloud.dev).

## Installation

```bash
composer require darknautica/relay-cloud-laravel
```

Add your credentials to `.env`:

```env
RELAY_APP_KEY=your-app-key
RELAY_APP_SECRET=your-app-secret
```

That's it. Broadcasting works. No manual editing of `config/broadcasting.php` required.

Find your credentials at [relaycloud.dev](https://relaycloud.dev) under your project's settings.

## Usage

### Verify your setup

```bash
php artisan relay:install
```

This prints your connection details and the Laravel Echo JavaScript snippet you need for your frontend.

### Laravel Echo setup

Add this to `resources/js/bootstrap.js`:

```js
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_RELAY_APP_KEY,
    wsHost: 'ws.relaycloud.dev',
    wsPort: 443,
    wssPort: 443,
    forceTLS: true,
    disableStats: true,
    enabledTransports: ['ws', 'wss'],
});
```

Add to your `.env`:

```env
VITE_RELAY_APP_KEY="${RELAY_APP_KEY}"
```

### Broadcasting events

Use Laravel broadcasting as normal. All standard features work out of the box:

```php
broadcast(new OrderShipped($order));
```

## Self-hosted Relay

To point at your own Relay server instead of Relay Cloud, set these additional environment variables:

```env
RELAY_HOST=your-relay-host.example.com
RELAY_PORT=6001
RELAY_SCHEME=https
```

For local development without SSL:

```env
RELAY_HOST=127.0.0.1
RELAY_PORT=6001
RELAY_SCHEME=http
```

## Publishing the config

If you need to customize the configuration beyond environment variables:

```bash
php artisan vendor:publish --tag=relay-config
```

This publishes `config/relay.php` to your application's config directory.

## Local Development

To test the package in a local Laravel app before publishing to Packagist:

1. In your Laravel app's `composer.json`, add:

```json
"repositories": [
    {
        "type": "path",
        "url": "../relay-cloud-laravel"
    }
]
```

2. Then require the package:

```bash
composer require darknautica/relay-cloud-laravel:@dev
```

## Requirements

- PHP 8.1+
- Laravel 10, 11, or 12

## License

MIT. See [LICENSE](LICENSE) for details.

## Links

- [Relay Cloud](https://relaycloud.dev)
- [Documentation](https://relaycloud.dev/docs)
- [Getting Started Guide](https://relaycloud.dev/docs/cloud/getting-started)
