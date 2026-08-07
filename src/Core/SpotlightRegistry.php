<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Core;

use Closure;
use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Support\Collection;
use Manggala\Spotlight\Commands\SpotlightCommand;
use Manggala\Spotlight\Contracts\CommandInterface;

final class SpotlightRegistry
{
    /** @var Collection<string, CommandInterface> */
    private Collection $commands;

    /** @var Collection<string, ModelSearchProvider> */
    private Collection $searchProviders;

    public function __construct()
    {
        $this->commands = new Collection();
        $this->searchProviders = new Collection();
    }

    public function register(CommandInterface|array $commands): self
    {
        if (is_array($commands)) {
            foreach ($commands as $command) {
                if ($command instanceof CommandInterface) {
                    $this->commands->put($command->getId(), $command);
                }
            }
        } else {
            $this->commands->put($commands->getId(), $commands);
        }

        return $this;
    }

    public function search(string $modelClass): ModelSearchProvider
    {
        $provider = ModelSearchProvider::for($modelClass);
        $this->searchProviders->put($modelClass, $provider);

        return $provider;
    }

    public function getCommands(): Collection
    {
        return $this->commands;
    }

    public function getSearchProviders(): Collection
    {
        return $this->searchProviders;
    }

    public function getCommandsForUser(?Authorizable $user = null): Collection
    {
        return $this->commands->filter(fn (CommandInterface $command) => $command->isAuthorized($user));
    }

    public function findCommand(string $id): ?CommandInterface
    {
        return $this->commands->get($id);
    }

    public function executeCommand(string $id, ?Authorizable $user = null): mixed
    {
        $command = $this->findCommand($id);

        if ($command instanceof SpotlightCommand) {
            if (! $command->isAuthorized($user)) {
                abort(403, 'Unauthorized Spotlight command execution.');
            }

            return $command->execute();
        }

        return null;
    }

    public function searchModels(string $query, ?Authorizable $user = null): Collection
    {
        $results = new Collection();

        foreach ($this->searchProviders as $provider) {
            /** @var ModelSearchProvider $provider */
            $items = $provider->search($query, $user);
            if ($items->isNotEmpty()) {
                $results = $results->merge($items);
            }
        }

        return $results;
    }

    public function clear(): void
    {
        $this->commands = new Collection();
        $this->searchProviders = new Collection();
    }
}
