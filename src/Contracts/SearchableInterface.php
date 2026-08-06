<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Contracts;

use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Support\Collection;

interface SearchableInterface
{
    public function getGroup(): string;

    public function search(string $term, ?Authorizable $user = null): Collection;
}
