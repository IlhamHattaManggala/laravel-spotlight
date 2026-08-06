<?php

declare(strict_types=1);

use Manggala\Spotlight\Commands\SpotlightCommand;
use Manggala\Spotlight\Commands\SpotlightGroup;
use Manggala\Spotlight\Tests\TestCase;

uses(TestCase::class);

it('sets attributes fluently on spotlight command DTO', function () {
    $command = SpotlightCommand::make('User Management')
        ->description('Manage system users')
        ->icon('user')
        ->group(SpotlightGroup::NAVIGATION)
        ->keywords(['users', 'people']);

    expect($command->getTitle())->toBe('User Management')
        ->and($command->getDescription())->toBe('Manage system users')
        ->and($command->getIcon())->toBe('user')
        ->and($command->getGroup())->toBe(SpotlightGroup::NAVIGATION)
        ->and($command->getKeywords())->toContain('users');
});

it('serializes command to array correctly', function () {
    $command = SpotlightCommand::make('Clear Cache')
        ->description('Clear app cache');

    $array = $command->toArray();

    expect($array)->toHaveKeys(['id', 'title', 'description', 'icon', 'group', 'keywords', 'url'])
        ->and($array['title'])->toBe('Clear Cache');
});
