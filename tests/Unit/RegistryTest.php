<?php

declare(strict_types=1);

use Manggala\Spotlight\Commands\SpotlightCommand;
use Manggala\Spotlight\Facades\Spotlight;
use Manggala\Spotlight\Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    Spotlight::clear();
});

it('can register a command into the registry', function () {
    $command = SpotlightCommand::make('General Settings')
        ->description('Manage general app settings')
        ->icon('cog');

    Spotlight::register($command);

    expect(Spotlight::getCommands())->toHaveCount(1)
        ->and(Spotlight::findCommand($command->getId()))->not->toBeNull();
});

it('can clear the registry', function () {
    Spotlight::register(SpotlightCommand::make('Test Command'));
    expect(Spotlight::getCommands())->toHaveCount(1);

    Spotlight::clear();
    expect(Spotlight::getCommands())->toHaveCount(0);
});
