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

    'audd' => [
        // De API-sleutel staat alleen in .env, nooit in Git.
        'token' => env('AUDD_API_TOKEN'),
        'url' => env('AUDD_API_URL', 'https://api.audd.io/'),
        'timeout' => (int) env('AUDD_TIMEOUT', 15),

        // Nep-modus: de app stuurt geen echt verzoek naar Audd.io, maar krijgt
        // een vast placeholder-antwoord terug uit resources/fakes/audd.
        // Mogelijke scenario's: match, no_match, error, unavailable.
        'fake' => (bool) env('AUDD_FAKE', false),
        'fake_scenario' => env('AUDD_FAKE_SCENARIO', 'match'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
