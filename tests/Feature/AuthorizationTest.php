<?php

declare(strict_types=1);

use Illuminate\Foundation\Auth\User as Authenticatable;
use Manggala\Spotlight\Commands\SpotlightCommand;
use Manggala\Spotlight\Facades\Spotlight;
use Manggala\Spotlight\Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    Spotlight::clear();
});

it('allows unrestricted commands for guest users', function () {
    $command = SpotlightCommand::make('Public Home');
    Spotlight::register($command);

    $authorized = Spotlight::getCommandsForUser(null);
    expect($authorized)->toHaveCount(1);
});

it('restricts commands when closure check returns false', function () {
    $command = SpotlightCommand::make('Admin Panel')
        ->when(fn ($user) => false);

    Spotlight::register($command);

    $authorized = Spotlight::getCommandsForUser(null);
    expect($authorized)->toHaveCount(0);
});
