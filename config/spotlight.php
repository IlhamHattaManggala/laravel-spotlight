<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Keyboard Shortcut Settings
    |--------------------------------------------------------------------------
    |
    | The key combinations that trigger the Spotlight modal overlay.
    | Default is 'k' for Cmd+K (macOS) and Ctrl+K (Windows/Linux).
    |
    */
    'keybinding' => [
        'shortcut' => 'k',
        'close_on_escape' => true,
        'prevent_default' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Async Search Performance & Throttling
    |--------------------------------------------------------------------------
    |
    | Configure the debouncing timing for Eloquent model searches and rate
    | limiting thresholds to prevent database resource exhaustion.
    |
    */
    'search' => [
        'debounce_ms' => 150,
        'rate_limit_per_minute' => 60,
        'max_results_per_group' => 8,
    ],

    /*
    |--------------------------------------------------------------------------
    | UI & Visual Customization
    |--------------------------------------------------------------------------
    |
    | Styling parameters for the Inertia React modal overlay component.
    |
    */
    'ui' => [
        'dark_mode' => true,
        'backdrop_blur' => true,
        'placeholder' => 'Type a command or search...',
        'max_height' => 'max-h-[450px]',
    ],

    /*
    |--------------------------------------------------------------------------
    | Ecosystem Auto-Discovery
    |--------------------------------------------------------------------------
    |
    | Enable automatic discovery for settings from manggala/laravel-manifest.
    |
    */
    'discover' => [
        'settings' => true,
        'dashboards' => true,
    ],

];
