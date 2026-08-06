<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Contracts;

use Illuminate\Contracts\Auth\Access\Authorizable;

interface CommandInterface
{
    public function getId(): string;

    public function getTitle(): string;

    public function getDescription(): ?string;

    public function getIcon(): ?string;

    public function getGroup(): string;

    public function getKeywords(): array;

    public function isAuthorized(?Authorizable $user = null): bool;

    public function toArray(): array;
}
