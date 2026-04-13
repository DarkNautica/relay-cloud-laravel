<?php

namespace RelayHQ\RelayCloud\Console;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature   = 'relay:install';
    protected $description = 'Display Relay Cloud setup confirmation and Laravel Echo configuration';

    public function handle(): void
    {
        $key    = config('relay.key');
        $host   = config('relay.host');
        $port   = config('relay.port');

        if (empty($key)) {
            $this->error('RELAY_APP_KEY is not set in your .env file.');
            $this->line('Add these two lines to your .env:');
            $this->line('  RELAY_APP_KEY=your-app-key');
            $this->line('  RELAY_APP_SECRET=your-app-secret');
            $this->line('');
            $this->line('Find your credentials at https://relaycloud.dev');
            return;
        }

        $this->info('✓ Relay Cloud is configured.');
        $this->line('');
        $this->line('Connection details:');
        $this->line("  Host:   {$host}");
        $this->line("  Port:   {$port}");
        $this->line("  Key:    {$key}");
        $this->line('');
        $this->line('Add this to your Laravel Echo setup (resources/js/bootstrap.js):');
        $this->line('');
        $this->line("import Echo from 'laravel-echo';");
        $this->line("import Pusher from 'pusher-js';");
        $this->line('');
        $this->line('window.Pusher = Pusher;');
        $this->line('window.Echo = new Echo({');
        $this->line("    broadcaster: 'pusher',");
        $this->line("    key: '{$key}',");
        $this->line("    wsHost: '{$host}',");
        $this->line("    wsPort: {$port},");
        $this->line("    wssPort: {$port},");
        $this->line('    forceTLS: true,');
        $this->line('    disableStats: true,');
        $this->line("    enabledTransports: ['ws', 'wss'],");
        $this->line('});');
        $this->line('');
        $this->info('Documentation: https://relaycloud.dev/docs/cloud/getting-started');
    }
}
