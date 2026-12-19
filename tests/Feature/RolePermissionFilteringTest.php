<?php

declare(strict_types=1);

use Illuminate\Foundation\Auth\User as Authenticatable;
use Manggala\Spotlight\Commands\SpotlightCommand;
use Manggala\Spotlight\Facades\Spotlight;
use Manggala\Spotlight\Tests\TestCase;
use Symfony\Component\HttpKernel\Exception\HttpException;

uses(TestCase::class);

class TestPermissionUser extends Authenticatable
{
    public array $abilities = [];

    public array $userRoles = [];

    public function can($abilities, $arguments = []): bool
    {
        return in_array($abilities, $this->abilities, true);
    }

    public function hasAnyRole(array $roles): bool
    {
        return count(array_intersect($roles, $this->userRoles)) > 0;
    }
}

beforeEach(function () {
    Spotlight::clear();
});

it('filters commands by permission ability', function () {
    $command = SpotlightCommand::make('Manage Billing')
        ->can('manage-billing');

    Spotlight::register($command);

    expect(Spotlight::getCommandsForUser(null))->toHaveCount(0);

    $regularUser = new TestPermissionUser();
    expect(Spotlight::getCommandsForUser($regularUser))->toHaveCount(0);

    $billingUser = new TestPermissionUser();
    $billingUser->abilities = ['manage-billing'];
    expect(Spotlight::getCommandsForUser($billingUser))->toHaveCount(1);
});

it('filters commands by user roles', function () {
    $command = SpotlightCommand::make('Admin Dashboard')
        ->roles(['admin', 'super-admin']);

    Spotlight::register($command);

    expect(Spotlight::getCommandsForUser(null))->toHaveCount(0);

    $viewer = new TestPermissionUser();
    $viewer->userRoles = ['viewer'];
    expect(Spotlight::getCommandsForUser($viewer))->toHaveCount(0);

    $admin = new TestPermissionUser();
    $admin->userRoles = ['admin'];
    expect(Spotlight::getCommandsForUser($admin))->toHaveCount(1);
});

it('aborts with 403 when executing command without required permission or role', function () {
    $command = SpotlightCommand::make('Delete Users')
        ->can('delete-users')
        ->roles(['admin']);

    Spotlight::register($command);

    $userWithRoleOnly = new TestPermissionUser();
    $userWithRoleOnly->userRoles = ['admin'];

    expect(fn () => Spotlight::executeCommand($command->getId(), $userWithRoleOnly))
        ->toThrow(HttpException::class);

    $authorizedUser = new TestPermissionUser();
    $authorizedUser->userRoles = ['admin'];
    $authorizedUser->abilities = ['delete-users'];

    expect(Spotlight::executeCommand($command->getId(), $authorizedUser))->toBeNull();
});
