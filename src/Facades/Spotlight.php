<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Facades;

use Illuminate\Support\Facades\Facade;
use Manggala\Spotlight\Core\ModelSearchProvider;
use Manggala\Spotlight\Core\SpotlightRegistry;

/**
 * @method static SpotlightRegistry register(array|\Manggala\Spotlight\Contracts\CommandInterface $commands)
 * @method static ModelSearchProvider search(string $modelClass)
 * @method static \Illuminate\Support\Collection getCommands()
 * @method static \Illuminate\Support\Collection getSearchProviders()
 * @method static \Illuminate\Support\Collection getCommandsForUser(?\Illuminate\Contracts\Auth\Access\Authorizable $user = null)
 * @method static mixed executeCommand(string $id, ?\Illuminate\Contracts\Auth\Access\Authorizable $user = null)
 * @method static \Illuminate\Support\Collection searchModels(string $query, ?\Illuminate\Contracts\Auth\Access\Authorizable $user = null)
 * @method static void clear()
 *
 * @see \Manggala\Spotlight\Core\SpotlightRegistry
 */
final class Spotlight extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'spotlight';
    }
}
