<?php

return [

    'provider' => env('WEAPON_CATALOG_PROVIDER', 'weapondata'),

    'weapondata' => [
        'base_url' => env('WEAPONDATA_BASE_URL', 'https://api.weapondata.com'),
        'api_key' => env('WEAPONDATA_API_KEY'),
        'locale' => env('WEAPONDATA_LOCALE', 'ar'),
        'timeout' => (int) env('WEAPONDATA_TIMEOUT', 10),
    ],

    'cache_ttl' => (int) env('WEAPON_CATALOG_CACHE_TTL', 3600),

];
