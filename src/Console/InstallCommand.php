<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Console;

use Illuminate\Console\Command;

final class InstallCommand extends Command
{
    protected $signature = 'spotlight:install';

    protected $description = 'Install and publish resources for manggala/laravel-spotlight';

    public function handle(): int
    {
        $this->info('🚀 Installing Laravel Spotlight...');

        $this->call('vendor:publish', [
            '--tag' => 'spotlight-config',
            '--force' => true,
        ]);

        $this->call('vendor:publish', [
            '--tag' => 'spotlight-views',
            '--force' => true,
        ]);

        $this->info('✅ Laravel Spotlight installed successfully!');
        $this->comment('Include <SpotlightModal /> in your Inertia React Layout.');

        return self::SUCCESS;
    }
}
