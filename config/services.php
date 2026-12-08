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
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'places' => [
            'api_key' => env('GOOGLE_PLACES_API_KEY'),
        ],
    ],

    'unsplash' => [
        'access_key' => env('UNSPLASH_ACCESS_KEY'),
    ],

    'mpesa' => [
        'consumer_key' => env('MPESA_CONSUMER_KEY'),
        'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
        'shortcode' => env('MPESA_SHORTCODE'),
        'party_b' => env('MPESA_PARTY_B', env('MPESA_SHORTCODE')),
        'passkey' => env('MPESA_PASSKEY'),
        'transaction_type' => env('MPESA_TRANSACTION_TYPE', 'CustomerBuyGoodsOnline'),
        'callback_url' => env('MPESA_CALLBACK_URL'),
        'environment' => env('MPESA_ENVIRONMENT', 'sandbox'), // 'sandbox' or 'production'
    ],

    'yesim' => [
        'api_key' => env('YESIM_API_KEY'),
        'partner_id' => env('YESIM_PARTNER_ID'),
        'base_url' => env('YESIM_API_BASE_URL', 'https://api.yesim.app'),
    ],

    'esim_go' => [
        'api_key' => env('ESIM_GO_API_KEY'),
        'base_url' => env('ESIM_GO_API_URL', 'https://api.esim-go.com/v2.4'),
    ],

    'jenga' => [
        'api_key'        => env('JENGA_API_KEY'),
        'consumer_secret'=> env('JENGA_CONSUMER_SECRET'),
        'merchant_code'  => env('JENGA_MERCHANT_CODE'),
        'account_number' => env('JENGA_ACCOUNT_NUMBER'),
        'merchant_name'  => env('JENGA_MERCHANT_NAME', 'Miles Montego'),
        'private_key'    => env('JENGA_PRIVATE_KEY'),
        'environment'    => env('JENGA_ENVIRONMENT', 'sandbox'),
        'currency'       => env('JENGA_CURRENCY', 'KES'),
        'country_code'   => env('JENGA_COUNTRY_CODE', 'KE'),
        'callback_url'   => env('JENGA_CALLBACK_URL'),
    ],
'pesapal' => [
    'consumer_key'    => env('PESAPAL_CONSUMER_KEY'),
    'consumer_secret' => env('PESAPAL_CONSUMER_SECRET'),
    'environment'     => env('PESAPAL_ENVIRONMENT', 'sandbox'),
    'ipn_id'          => env('PESAPAL_IPN_ID'),
    'callback_url'    => env('PESAPAL_CALLBACK_URL'),
    ],

];
