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

    'sms' => [
        'username' => env('SMS_USERNAME'),
        'password' => env('SMS_PASSWORD'),
    ],

    /*
    | Business Analyst alert when a public client inquiry is submitted
    | (contact form / quick ask). Phone in 255XXXXXXXXX format.
    */
    'business_analyst' => [
        'notify_phone' => env('BUSINESS_ANALYST_NOTIFY_PHONE', '255749719998'),
        'notify_enabled' => filter_var(env('BUSINESS_ANALYST_NOTIFY_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    ],

    /*
    | Platform student subscription billing.
    | - cycle_days: a student becomes billable after this many days from
    |   admission_date (fallback: created_at).
    | - payment_frequency_months: default contract window (1 = monthly).
    |   Charge = min(completed 30-day periods, frequency) × per_student_month.
    |   So for frequency=1: 1+ completed periods → TZS 500.
    */
    'billing' => [
        'per_student_month' => (int) env('BILLING_PER_STUDENT_MONTH', 500),
        'cycle_days' => (int) env('BILLING_CYCLE_DAYS', 30),
        'payment_frequency_months' => (int) env('BILLING_PAYMENT_FREQUENCY_MONTHS', 1),
        'invoice_due_days' => (int) env('BILLING_INVOICE_DUE_DAYS', 14),
        'auto_invoice' => filter_var(env('BILLING_AUTO_INVOICE', true), FILTER_VALIDATE_BOOLEAN),
    ],

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4.1-mini'),
        'vector_store_id' => env('OPENAI_VECTOR_STORE_ID'),
        'enabled' => filter_var(env('AI_SUPPORT_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        'timeout' => (int) env('OPENAI_TIMEOUT', 60),
        'rate_limit_per_minute' => (int) env('AI_SUPPORT_RATE_LIMIT', 20),
    ],

    /*
    | Wolfram|Alpha Full Results API
    | Docs: https://products.wolframalpha.com/api/documentation
    | Base: https://api.wolframalpha.com/v2/query  (appid + input required)
    | units: metric | nonmetric
    */
    'wolfram' => [
        'app_id' => env('WOLFRAM_APP_ID'),
        'api_url' => env('WOLFRAM_API_URL', 'https://api.wolframalpha.com/v2/query'),
        'timeout' => (int) env('WOLFRAM_TIMEOUT', 25),
        'units' => env('WOLFRAM_UNITS', 'metric'),
    ],

];
