<?php

declare(strict_types=1);

use Manggala\Spotlight\Commands\SpotlightCommand;
use Manggala\Spotlight\Facades\Spotlight;

if (! function_exists('spotlight')) {
    /**
     * Register or retrieve Spotlight command palette singleton.
     */
    function spotlight(SpotlightCommand|array|null $commands = null)
    {
        if ($commands !== null) {
            return Spotlight::register($commands);
        }

        return app('spotlight');
    }
}
