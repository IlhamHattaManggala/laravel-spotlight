<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Commands;

use Closure;
use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Support\Str;
use Manggala\Spotlight\Contracts\CommandInterface;

final class SpotlightCommand implements CommandInterface
{
    private string $id;

    private ?string $description = null;

    private ?string $icon = null;

    private string $group = SpotlightGroup::NAVIGATION;

    private array $keywords = [];

    private ?Closure $action = null;

    private ?string $ability = null;

    private array $roles = [];

    private ?Closure $whenCallback = null;

    private ?string $url = null;

    public function __construct(private readonly string $title)
    {
        $this->id = Str::slug($title) . '-' . Str::random(6);
    }

    public static function make(string $title): self
    {
        return new self($title);
    }

    public function id(string $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function description(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function icon(string $icon): self
    {
        $this->icon = $icon;

        return $this;
    }

    public function group(string $group): self
    {
        $this->group = $group;

        return $this;
    }

    public function keywords(array $keywords): self
    {
        $this->keywords = array_map('mb_strtolower', $keywords);

        return $this;
    }

    public function action(Closure $action): self
    {
        $this->action = $action;

        return $this;
    }

    public function url(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function can(string $ability): self
    {
        $this->ability = $ability;

        return $this;
    }

    public function roles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    public function when(Closure $callback): self
    {
        $this->whenCallback = $callback;

        return $this;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getGroup(): string
    {
        return $this->group;
    }

    public function getKeywords(): array
    {
        return $this->keywords;
    }

    public function execute(): mixed
    {
        if ($this->action instanceof Closure) {
            return ($this->action)();
        }

        if ($this->url !== null) {
            return redirect()->to($this->url);
        }

        return null;
    }

    public function isAuthorized(?Authorizable $user = null): bool
    {
        if ($this->whenCallback instanceof Closure) {
            if (! ($this->whenCallback)($user)) {
                return false;
            }
        }

        if ($this->ability !== null) {
            if (! $user || ! $user->can($this->ability)) {
                return false;
            }
        }

        if (! empty($this->roles)) {
            if (! $user || ! method_exists($user, 'hasAnyRole') || ! $user->hasAnyRole($this->roles)) {
                return false;
            }
        }

        return true;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'icon' => $this->icon,
            'group' => $this->group,
            'keywords' => $this->keywords,
            'url' => $this->url,
        ];
    }
}
