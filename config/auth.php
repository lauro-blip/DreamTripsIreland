<?php

use App\Models\AdminUser;

/*
| Only staff log in to this site (the /admin panel). Public visitors never
| authenticate, so the single provider is the separate `admin_users` table.
*/

return [

    'defaults' => [
        'guard' => 'admin',
        'passwords' => 'admin_users',
    ],

    'guards' => [
        'admin' => [
            'driver' => 'session',
            'provider' => 'admin_users',
        ],
        // Laravel internals expect a "web" guard to exist; it points at the same provider.
        'web' => [
            'driver' => 'session',
            'provider' => 'admin_users',
        ],
    ],

    'providers' => [
        'admin_users' => [
            'driver' => 'eloquent',
            'model' => AdminUser::class,
        ],
    ],

    'passwords' => [
        'admin_users' => [
            'provider' => 'admin_users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
