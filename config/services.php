<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'warehouse' => [
        'url'     => rtrim(preg_replace('#/api/?$#', '', env('WAREHOUSE_URL', env('WAREHOUSE_API_URL', env('WRH_API', 'http://10.11.10.130:8087')))), '/'),
        'api_url' => rtrim(preg_replace('#/api/?$#', '', env('WAREHOUSE_URL', env('WAREHOUSE_API_URL', env('WRH_API', 'http://10.11.10.130:8087')))), '/') . '/api',
    ],

    'production' => [
        'url' => env('PRODUCTION_URL', 'http://10.11.10.130:8095'),
    ],

    'wpm' => [
        'master_barang_url' => env('WPM_API_URL', rtrim(env('WRH_API', 'http://10.11.10.130:8087/api'), '/') . '/wpm/master-barang'),
    ],

    'wrm' => [
        'stock_on_hand_url' => env('WRM_STOCK_API_URL', rtrim(env('WRH_API', 'http://10.11.10.130:8087/api'), '/') . '/wrm/stock-on-hand'),
    ],

    'engineering' => [
        'url'     => env('ENGINEERING_API_URL', 'http://127.0.0.1:8080'),
        'api_key' => env('ENGINEERING_MTC_API_KEY', ''),
        'timeout' => (int) env('ENGINEERING_API_TIMEOUT', 15),
    ],

];
