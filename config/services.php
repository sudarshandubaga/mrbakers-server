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

    'bsnl' => [
        'api_key' => env('BSNL_SMS_API_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJodHRwOi8vc2NoZW1hcy54bWxzb2FwLm9yZy93cy8yMDA1LzA1L2lkZW50aXR5L2NsYWltcy9uYW1lIjoiMTE0MzYgMSIsIm5iZiI6MTc4NjY4ODk1NiwiZXhwIjoxODE4MjI0OTU2LCJpc3MiOiJodHRwczovL2J1bGtzbXMuYnNubC5pbjo1MDEwIiwiYXVkIjoiMTE0MzYgMSJ9.om5pv642FQBAfLHb4TX_m7PeXlljyXwGan8ILauyOFE'),
        'url' => env('BSNL_SMS_URL', 'https://bulksms.bsnl.in:5010/api/Send_SMS'),
        'header' => env('BSNL_SMS_HEADER', 'INFGRM'),
        'entity_id' => env('BSNL_SMS_ENTITY_ID', '1401445800000080565'),
        'content_template_id' => env('BSNL_SMS_CONTENT_TEMPLATE_ID', '1477178660272275395'),
    ],

];
