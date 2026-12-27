<?php

// HiTechCloud Sender: configuration of hitechcloud/sender-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-sender-config

return [
    // API base URL; empty uses the SDK default (https://api-sender.hitechcloud.vn/v1).
    'base_url' => env('HITECHCLOUD_SENDER_URL'),

    // API key (sent as a bearer token).
    'key' => env('HITECHCLOUD_SENDER_KEY'),

    // Webhook signing secret and maximum age of the signed timestamp in seconds (0 disables the age check).
    'webhook_secret' => env('HITECHCLOUD_SENDER_WEBHOOK_SECRET'),
    'webhook_tolerance' => (int) env('HITECHCLOUD_SENDER_WEBHOOK_TOLERANCE', 300),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_SENDER_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_SENDER_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_SENDER_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
