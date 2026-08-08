<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Bridges;

use Manggala\Spotlight\Commands\SpotlightCommand;
use Manggala\Spotlight\Core\SpotlightRegistry;

final class ManggalaSuiteBridge
{
    public static function registerAutoDiscoveredCommands(SpotlightRegistry $registry): void
    {
        // 1. Bridge to manggala/laravel-status-page
        if (class_exists('Manggala\\StatusPage\\Probes\\DatabaseProbe')) {
            $registry->register(
                SpotlightCommand::make('View Application Status Page')
                    ->description('Open self-hosted health diagnostics and incident history')
                    ->icon('activity')
                    ->action(fn () => redirect('/status'))
            );

            $registry->register(
                SpotlightCommand::make('Check Diagnostic Probes')
                    ->description('Run real-time database, cache, and HTTP probe diagnostics')
                    ->icon('heart')
                    ->action(fn () => redirect('/status'))
            );
        }

        // 2. Bridge to manggala/laravel-dashboard-builder
        if (class_exists('Manggala\\DashboardBuilder\\Models\\Dashboard')) {
            $registry->register(
                SpotlightCommand::make('Open Dashboards')
                    ->description('View custom user metrics, charts, and interactive canvas widgets')
                    ->icon('layout')
                    ->action(fn () => redirect('/dashboard-builder'))
            );

            $registry->register(
                SpotlightCommand::make('Create New Dashboard')
                    ->description('Launch visual drag-and-drop dashboard canvas editor')
                    ->icon('plus')
                    ->action(fn () => redirect('/dashboard-builder/create'))
            );
        }

        // 3. Bridge to manggala/laravel-datatable
        if (class_exists('Manggala\\DataTable\\Core\\DataTable')) {
            $registry->register(
                SpotlightCommand::make('Search Records in Data Tables')
                    ->description('Filter and query server-driven data tables')
                    ->icon('table')
            );
        }
    }
}
