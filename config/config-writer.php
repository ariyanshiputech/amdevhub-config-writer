<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Package Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration options for the config-writer package.
    | You can publish this config file using:
    |
    | php artisan vendor:publish --tag="config-writer-config"
    |
    */

    'enabled' => env('CONFIG_WRITER_ENABLED', true),

    'default_option' => env('CONFIG_WRITER_DEFAULT_OPTION', 'default_value'),

    'api_key' => env('CONFIG_WRITER_API_KEY', null),

    'timeout' => env('CONFIG_WRITER_TIMEOUT', 30),

    // Storage file for persisted runtime config (JSON)
    'storage_file' => env('CONFIG_WRITER_STORAGE_FILE', storage_path('app/config-writer.json')),

    // When true, calls to `set` and `delete` will automatically persist to disk.
    'auto_persist' => env('CONFIG_WRITER_AUTO_PERSIST', false),

    'cache' => [
        'enabled' => env('CONFIG_WRITER_CACHE_ENABLED', true),
        'ttl' => env('CONFIG_WRITER_CACHE_TTL', 3600),
    ],
];
