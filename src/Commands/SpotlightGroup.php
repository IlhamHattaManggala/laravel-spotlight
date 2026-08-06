<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Commands;

final class SpotlightGroup
{
    public const NAVIGATION = 'Navigation';
    public const ACTIONS = 'Actions';
    public const SETTINGS = 'Settings';
    public const MODELS = 'Database';

    public function __construct(
        public readonly string $name,
        public readonly ?string $icon = null,
        public readonly int $priority = 10,
    ) {}

    public static function make(string $name, ?string $icon = null, int $priority = 10): self
    {
        return new self($name, $icon, $priority);
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'icon' => $this->icon,
            'priority' => $this->priority,
        ];
    }
}
