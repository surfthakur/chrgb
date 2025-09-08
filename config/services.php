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

    'resend' => [
        'key' => env('RESEND_KEY'),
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

    'chargebee' => [
        'site' => env('CHARGEBEE_SITE'),
        'publishable_key' => env('CHARGEBEE_PUBLISHABLE_KEY'),
        'api_key' => env('CHARGEBEE_API_KEY'),
        'environment' => env('CHARGEBEE_ENV', 'production'),
        'success_url' => env('CHARGEBEE_SUCCESS_URL', '/checkout/success'),
        'cancel_url' => env('CHARGEBEE_CANCEL_URL', '/checkout/cancel'),
    ],

];
