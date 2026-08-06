<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Core;

use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Support\Collection;
use Manggala\Spotlight\Commands\SpotlightCommand;

final class SpotlightEngine
{
    public static function filterCommands(Collection $commands, string $query): Collection
    {
        $term = mb_strtolower(trim($query));

        if ($term === '') {
            return $commands;
        }

        return $commands->filter(function (SpotlightCommand $command) use ($term) {
            if (str_contains(mb_strtolower($command->getTitle()), $term)) {
                return true;
            }

            if ($command->getDescription() && str_contains(mb_strtolower($command->getDescription()), $term)) {
                return true;
            }

            foreach ($command->getKeywords() as $keyword) {
                if (str_contains(mb_strtolower($keyword), $term)) {
                    return true;
                }
            }

            return false;
        });
    }

    public static function groupResults(Collection $commands): Collection
    {
        return $commands->groupBy(fn (SpotlightCommand $command) => $command->getGroup());
    }
}
