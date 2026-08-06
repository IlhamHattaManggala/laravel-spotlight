<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Core;

use Closure;
use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Manggala\Spotlight\Contracts\SearchableInterface;
use Throwable;

final class ModelSearchProvider implements SearchableInterface
{
    private string $group;

    private string $icon = 'database';

    private ?Closure $queryCallback = null;

    private ?Closure $titleCallback = null;

    private ?Closure $subtitleCallback = null;

    private ?Closure $avatarCallback = null;

    private ?Closure $actionCallback = null;

    private ?string $ability = null;

    public function __construct(private readonly string $modelClass)
    {
        $className = class_basename($modelClass);
        $this->group = $className;
    }

    public static function for(string $modelClass): self
    {
        return new self($modelClass);
    }

    public function group(string $group): self
    {
        $this->group = $group;

        return $this;
    }

    public function icon(string $icon): self
    {
        $this->icon = $icon;

        return $this;
    }

    public function query(Closure $callback): self
    {
        $this->queryCallback = $callback;

        return $this;
    }

    public function title(Closure $callback): self
    {
        $this->titleCallback = $callback;

        return $this;
    }

    public function subtitle(Closure $callback): self
    {
        $this->subtitleCallback = $callback;

        return $this;
    }

    public function avatar(Closure $callback): self
    {
        $this->avatarCallback = $callback;

        return $this;
    }

    public function action(Closure $callback): self
    {
        $this->actionCallback = $callback;

        return $this;
    }

    public function can(string $ability): self
    {
        $this->ability = $ability;

        return $this;
    }

    public function getGroup(): string
    {
        return $this->group;
    }

    public function getModelClass(): string
    {
        return $this->modelClass;
    }

    public function search(string $term, ?Authorizable $user = null): Collection
    {
        if ($this->ability !== null && (! $user || ! $user->can($this->ability))) {
            return collect();
        }

        if (trim($term) === '') {
            return collect();
        }

        try {
            /** @var Builder $query */
            $query = forward_static_call([$this->modelClass, 'query']);

            if ($this->queryCallback instanceof Closure) {
                $query = ($this->queryCallback)($query, $term);
            } else {
                $query->where('name', 'like', "%{$term}%")->limit(8);
            }

            $models = $query->get();

            return $models->map(function (Model $model) {
                $title = $this->titleCallback instanceof Closure
                    ? ($this->titleCallback)($model)
                    : ($model->getAttribute('name') ?? $model->getAttribute('title') ?? (string) $model->getKey());

                $subtitle = $this->subtitleCallback instanceof Closure
                    ? ($this->subtitleCallback)($model)
                    : $model->getAttribute('email') ?? null;

                $avatar = $this->avatarCallback instanceof Closure
                    ? ($this->avatarCallback)($model)
                    : null;

                return [
                    'id' => Str::slug($this->group) . '-' . $model->getKey(),
                    'title' => (string) $title,
                    'subtitle' => $subtitle ? (string) $subtitle : null,
                    'avatar' => $avatar ? (string) $avatar : null,
                    'icon' => $this->icon,
                    'group' => $this->group,
                    'model_key' => $model->getKey(),
                    'model_class' => $this->modelClass,
                ];
            });
        } catch (Throwable) {
            return collect();
        }
    }
}
