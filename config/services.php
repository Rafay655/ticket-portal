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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'firebase' => [
        'project_id'  => env('FIREBASE_PROJECT_ID', ''),
        'credentials' => env('FIREBASE_CREDENTIALS', ''),
        // Public Firebase Web App configuration. These values are safe to
        // expose to the browser; keep the service-account credentials private.
        'web' => [
            'api_key'            => env('FIREBASE_WEB_API_KEY', ''),
            'auth_domain'        => env('FIREBASE_WEB_AUTH_DOMAIN', ''),
            'project_id'         => env('FIREBASE_WEB_PROJECT_ID', env('FIREBASE_PROJECT_ID', '')),
            'storage_bucket'     => env('FIREBASE_WEB_STORAGE_BUCKET', ''),
            'messaging_sender_id'=> env('FIREBASE_WEB_MESSAGING_SENDER_ID', ''),
            'app_id'             => env('FIREBASE_WEB_APP_ID', ''),
            'measurement_id'     => env('FIREBASE_WEB_MEASUREMENT_ID', ''),
            'vapid_key'          => env('FIREBASE_WEB_VAPID_KEY', ''),
        ],
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

];


