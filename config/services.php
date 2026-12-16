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

    'lionsms' => [
        'api_key' => env('LIONSMS_API_KEY', 'dcd3c5c00112b83116657d7f656660a1'),
        'sender_id' => env('LIONSMS_SENDER_ID', 'RADHTR'),
        'route' => env('LIONSMS_ROUTE', '9'),
        'base_url' => env('LIONSMS_BASE_URL', 'https://msg.lionsms.com/api/smsapi'),
        'otp_template_id' => env('LIONSMS_OTP_TEMPLATE_ID', '1107172187374253331'),
    ],

    'waapi' => [
        'endpoint' => env('WAAPI_ENDPOINT', 'https://waapi.automationclub.in/api/integration/whatsapp-message/747598631767762/messages'),
        'token' => env('WAAPI_TOKEN', 'dJEFvrN8T-RhN7XprIFXUcgBNOCfG-ru9rDjhVLAT0P3jO_b2YGd9SEz23thnAok'),
        'chit_reminder_template' => env('WAAPI_CHIT_REMINDER_TEMPLATE', 'chit_monthly_reminder'),
        'chit_reminder_lang' => env('WAAPI_CHIT_REMINDER_LANG', 'en'),
        'chit_dashboard_base_url' => env('CHIT_DASHBOARD_BASE_URL', 'https://radhecrackers.com'),
    ],

    'chitfunds' => [
        'email' => env('CHITFUNDS_ADMIN_EMAIL', 'admin@radhecrackers.com'),
        'password_hash' => env('CHITFUNDS_ADMIN_PASSWORD_HASH', '$2y$12$BLsymBXoWurT5g9mo2/qfu03vZt0u7g0ffHrW/IVSKT3EgYImKd3a'),
    ],

];
