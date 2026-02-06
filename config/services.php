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
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'parkomate' => [
        'base_url' => 'https://beta.parkomate.com/api/v1/occupancy',
        'site_url' => 'https://devpark.fyagroup.com/',
        'api_key' => 'oIgFbF65KdDWfDWLaLcarHRgJ1DE48S9',
    ],

    'mosambee' => [
        'code' => '1751344933FLUAMB77Q',
        'key' => 'FDD508496694EFC9F6AE833FDAE87FB40F805999EDDEA5D6',
    ],

    'sync' => [
        'api_url' => env('SYNC_API_URL', 'http://127.0.0.1:8000'),
        'email' => env('SYNC_EMAIL'),
        'password' => env('SYNC_PASSWORD'),
        'api_key' => env('SYNC_API_KEY'),
        'type' => env('TYPE', 'owner'),
        'device_id' => env('DEVICE_ID'),
        'auto' => env('SYNC_AUTO', true),
    ],

];
