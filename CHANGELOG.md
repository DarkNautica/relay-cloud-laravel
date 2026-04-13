# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-04-12

### Added
- `RelayCloudServiceProvider` with auto-discovery and zero-config broadcasting setup
- `RelayCloudBroadcaster` extending Laravel's PusherBroadcaster for Relay Cloud
- `relay:install` Artisan command for setup confirmation and Laravel Echo snippet
- Publishable `config/relay.php` configuration file
- Auto-configuration of `broadcasting.default` and `broadcasting.connections.relay-cloud` at runtime
- Support for self-hosted Relay servers via `RELAY_HOST`, `RELAY_PORT`, and `RELAY_SCHEME` env vars
- Full test suite using Orchestra Testbench
- GitHub Actions CI matrix for PHP 8.1–8.4 and Laravel 10–12
