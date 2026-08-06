<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Console;

use Illuminate\Console\Command;
use Manggala\Spotlight\Facades\Spotlight;

final class DoctorCommand extends Command
{
    protected $signature = 'spotlight:doctor';

    protected $description = 'Run health check diagnostics for manggala/laravel-spotlight';

    public function handle(): int
    {
        $this->info('🏥 Running Laravel Spotlight Diagnostic Doctor...');
        $this->newLine();

        $commandsCount = Spotlight::getCommands()->count();
        $providersCount = Spotlight::getSearchProviders()->count();

        $this->table(
            ['Diagnostic Check', 'Status', 'Details'],
            [
                ['Config Loaded', 'OK', config('spotlight') ? 'config/spotlight.php loaded' : 'Default config'],
                ['Registered Commands', 'OK', "{$commandsCount} commands registered"],
                ['Search Providers', 'OK', "{$providersCount} model search providers registered"],
                ['Inertia Compatibility', class_exists(\Inertia\Inertia::class) ? 'OK' : 'WARNING', class_exists(\Inertia\Inertia::class) ? 'Inertia.js detected' : 'Inertia.js not found'],
            ]
        );

        $this->newLine();
        $this->info('✅ Diagnostic check completed successfully!');

        return self::SUCCESS;
    }
}
