<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Console;

use Illuminate\Console\Command;
use Manggala\Spotlight\Facades\Spotlight;

final class ClearCommand extends Command
{
    protected $signature = 'spotlight:clear';

    protected $description = 'Clear registered Spotlight commands and search providers cache';

    public function handle(): int
    {
        Spotlight::clear();
        $this->info('✅ Spotlight registry cache cleared successfully!');

        return self::SUCCESS;
    }
}
