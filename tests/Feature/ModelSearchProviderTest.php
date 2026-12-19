<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Collection;
use Manggala\Spotlight\Facades\Spotlight;
use Manggala\Spotlight\Tests\TestCase;

uses(TestCase::class);

class TestSearchUser extends Model
{
    protected $guarded = [];

    public $timestamps = false;

    public static array $records = [];

    public static function query()
    {
        $records = static::$records;

        return new class($records) {
            private ?string $column = null;

            private ?string $value = null;

            private ?int $limit = null;

            public function __construct(private array $records)
            {
            }

            public function where(string $column, string $operator, string $value): self
            {
                $this->column = $column;
                $this->value = mb_strtolower(trim($value, '%'));

                return $this;
            }

            public function limit(int $limit): self
            {
                $this->limit = $limit;

                return $this;
            }

            public function get(): Collection
            {
                $filtered = collect($this->records);

                if ($this->column !== null && $this->value !== null) {
                    $filtered = $filtered->filter(function (TestSearchUser $user) {
                        $field = (string) $user->getAttribute($this->column);

                        return str_contains(mb_strtolower($field), $this->value);
                    });
                }

                if ($this->limit !== null) {
                    $filtered = $filtered->take($this->limit);
                }

                return $filtered->values();
            }
        };
    }
}

class TestAuthorizableUser extends Authenticatable
{
    public array $abilities = [];

    public function can($abilities, $arguments = []): bool
    {
        return in_array($abilities, $this->abilities, true);
    }
}

beforeEach(function () {
    Spotlight::clear();

    $alice = new TestSearchUser(['id' => 1, 'name' => 'Alice Johnson', 'email' => 'alice@example.com']);
    $alice->id = 1;

    $bob = new TestSearchUser(['id' => 2, 'name' => 'Bob Smith', 'email' => 'bob@example.com']);
    $bob->id = 2;

    TestSearchUser::$records = [$alice, $bob];
});

it('searches eloquent models by default name column', function () {
    Spotlight::search(TestSearchUser::class);

    $results = Spotlight::searchModels('Alice');

    expect($results)->toHaveCount(1)
        ->and($results->first()['title'])->toBe('Alice Johnson')
        ->and($results->first()['subtitle'])->toBe('alice@example.com')
        ->and($results->first()['group'])->toBe('TestSearchUser');
});

it('supports custom query, title, subtitle, avatar, icon, and group callbacks', function () {
    Spotlight::search(TestSearchUser::class)
        ->group('Members')
        ->icon('users')
        ->query(fn ($query, string $term) => $query->where('email', 'like', "%{$term}%"))
        ->title(fn (TestSearchUser $user) => strtoupper($user->name))
        ->subtitle(fn (TestSearchUser $user) => "Email: {$user->email}")
        ->avatar(fn (TestSearchUser $user) => "https://example.com/avatar/{$user->id}.png");

    $results = Spotlight::searchModels('bob@example.com');

    expect($results)->toHaveCount(1);

    $item = $results->first();
    expect($item['title'])->toBe('BOB SMITH')
        ->and($item['subtitle'])->toBe('Email: bob@example.com')
        ->and($item['avatar'])->toBe('https://example.com/avatar/2.png')
        ->and($item['icon'])->toBe('users')
        ->and($item['group'])->toBe('Members');
});

it('returns empty collection for blank search term', function () {
    Spotlight::search(TestSearchUser::class);

    expect(Spotlight::searchModels('   '))->toBeEmpty();
});

it('enforces authorization ability check on model search provider', function () {
    Spotlight::search(TestSearchUser::class)
        ->can('view-users');

    expect(Spotlight::searchModels('Alice', null))->toBeEmpty();

    $unauthorizedUser = new TestAuthorizableUser();
    expect(Spotlight::searchModels('Alice', $unauthorizedUser))->toBeEmpty();

    $authorizedUser = new TestAuthorizableUser();
    $authorizedUser->abilities = ['view-users'];
    $results = Spotlight::searchModels('Alice', $authorizedUser);

    expect($results)->toHaveCount(1)
        ->and($results->first()['title'])->toBe('Alice Johnson');
});
