<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public Menu Caching
    |--------------------------------------------------------------------------
    | Enable or disable caching for tenant menus.
    */
    'cache_enabled' => env('MENU_CACHE_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Cache TTL (minutes)
    |--------------------------------------------------------------------------
    | How long the menu should be cached per tenant.
    */
    'cache_ttl' => env('MENU_CACHE_TTL', 60),

];
