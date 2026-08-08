<?php

declare(strict_types=1);

namespace Manggala\Spotlight;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Manggala\Spotlight\Console\ClearCommand;
use Manggala\Spotlight\Console\DoctorCommand;
use Manggala\Spotlight\Console\InstallCommand;
use Manggala\Spotlight\Core\SpotlightRegistry;
use Manggala\Spotlight\Http\Middleware\SpotlightMiddleware;

final class SpotlightServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/spotlight.php', 'spotlight');

        $this->app->singleton('spotlight', function () {
            return new SpotlightRegistry();
        });
    }

    public function boot(Router $router): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/spotlight.php' => config_path('spotlight.php'),
            ], 'spotlight-config');

            $this->publishes([
                __DIR__ . '/../resources/js' => resource_path('js/Vendor/Spotlight'),
            ], 'spotlight-views');

            $this->commands([
                InstallCommand::class,
                ClearCommand::class,
                DoctorCommand::class,
            ]);
        }

        $this->registerRoutes();
        $this->registerMiddleware($router);
        $this->registerHelpers();
        $this->registerBridges();
    }

    private function registerBridges(): void
    {
        /** @var SpotlightRegistry $registry */
        $registry = $this->app->make('spotlight');
        \Manggala\Spotlight\Bridges\ManggalaSuiteBridge::registerAutoDiscoveredCommands($registry);
    }

    private function registerRoutes(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }

    private function registerMiddleware(Router $router): void
    {
        $router->pushMiddlewareToGroup('web', SpotlightMiddleware::class);
    }

    private function registerHelpers(): void
    {
        if (file_exists(__DIR__ . '/Helpers/helpers.php')) {
            require_once __DIR__ . '/Helpers/helpers.php';
        }
    }
}
