<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'rvo' => [
        'person_check_url' => env('RVO_PERSON_CHECK'),
        'unknown_location_id' => env('RVO_UNKNOWN_LOCATION_ID', 0),
        'cert_path' => env('CERT'),
        'cert_password' => env('CERTP'),
        'casino_cert_path' => env('CASINO_CERT'),
        'casino_cert_password' => env('CASINO_CERTP'),
        'timeout' => (int) env('RVO_TIMEOUT', 10),
    ],

    'service_doc_pdf' => [
        'logo_path' => env('SD_PDF_LOGO_PATH', 'images/nv.jpg'),
    ],    

];
