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

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    // 'google' => [
    //     'client_id'     => env('GOOGLE_ID'),
    //     'client_secret' => env('GOOGLE_SECRET'),
    //     'redirect'      => env('GOOGLE_URL'),
    // ],
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
        'allow_email_linking' => env('GOOGLE_ALLOW_EMAIL_LINKING', false),
    ],
    'fonnte' => [
        'token' => env('FONNTE_API_TOKEN'),
        'url' => env('FONNTE_BASE_URL', 'https://connecthub.ehr.co.id/api/v1/messages'),
    ],
    'n8n' => [
        'webhook_url' => env('N8N_WEBHOOK_URL'),
        'webhook_url_loker' => env('N8N_WEBHOOK_URL_LOKER'),
    ],
    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'article_chat_id' => env('TELEGRAM_ARTICLE_CHAT_ID'),
    ],

    'visitor_geolocation' => [
        'enabled' => (bool) env('VISITOR_GEOLOCATION_ENABLED', true),
        'url' => env('VISITOR_GEOLOCATION_URL', 'https://ipwho.is'),
        'cache_days' => (int) env('VISITOR_GEOLOCATION_CACHE_DAYS', 30),
        'timeout' => (int) env('VISITOR_GEOLOCATION_TIMEOUT', 2),
    ],


];
