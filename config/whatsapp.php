<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Whatsapp API URI
    |--------------------------------------------------------------------------
    |
    | The Whatsapp Message API URI.
    |
    */
    'api_uri' => env('WHATSAPP_API_URI', 'https://graph.facebook.com/v22.0/'),

    /*
    |--------------------------------------------------------------------------
    | API Version
    |--------------------------------------------------------------------------
    |
    | The WhatsApp Business API version.
    |
    */
    'api_version' => env('WHATSAPP_API_VERSION', 'v22.0'),

    /*
    |--------------------------------------------------------------------------
    | WHATSAPP BUSINESS ACCOUNT ID
    |--------------------------------------------------------------------------
    |
    | The Whatsapp business account id (waba_id).
    |
    */
    'whatsapp_business_account_id' => env('WHATSAPP_BUSINESS_ACCOUNT_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | ACCESS TOKEN
    |--------------------------------------------------------------------------
    |
    | The Whatsapp business account user access token.
    |
    */
    'access_token' => env('WHATSAPP_ACCESS_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | FROM PHONE NUMBER ID
    |--------------------------------------------------------------------------
    |
    | The Whatsapp register phone number Id.
    |
    */
    'from_phone_number_id' => env('WHATSAPP_FROM_PHONE_NUMBER_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | WEBHOOK VERIFY TOKEN
    |--------------------------------------------------------------------------
    |
    | The Whatsapp webhook verify token for Meta verification.
    |
    */
    'webhook_verify_token' => env('WHATSAPP_WEBHOOK_VERIFY_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | WEBHOOK SECRET
    |--------------------------------------------------------------------------
    |
    | The Whatsapp webhook secret for signature verification.
    |
    */
    'webhook_secret' => env('WHATSAPP_WEBHOOK_SECRET', ''),

    /*
    |--------------------------------------------------------------------------
    | HTTP Client Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for HTTP client requests to WhatsApp API.
    |
    */
    'timeout' => env('WHATSAPP_TIMEOUT', 30),
    'retry_times' => env('WHATSAPP_RETRY_TIMES', 3),

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Maximum messages per second allowed by WhatsApp Business API.
    |
    */
    'rate_limit' => env('WHATSAPP_RATE_LIMIT', 80),

    /*
    |--------------------------------------------------------------------------
    | Media Upload URL
    |--------------------------------------------------------------------------
    |
    | Endpoint for uploading media files to WhatsApp.
    |
    */
    'media_upload_url' => env('WHATSAPP_MEDIA_UPLOAD_URL', '/media'),

    /*
    |--------------------------------------------------------------------------
    | Webhook Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for webhook endpoints and subscribed fields.
    |
    */
    'webhook_fields' => [
        'messages',
        'message_template_status_update',
        'phone_number_name_update',
        'account_update',
        'account_review_update',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Language
    |--------------------------------------------------------------------------
    |
    | Default language code for templates.
    |
    */
    'default_language' => env('WHATSAPP_DEFAULT_LANGUAGE', 'pt_BR'),

    /*
    |--------------------------------------------------------------------------
    | Debug Mode
    |--------------------------------------------------------------------------
    |
    | Enable debug mode for detailed logging of API requests/responses.
    |
    */
    'debug' => env('WHATSAPP_DEBUG', false),
];