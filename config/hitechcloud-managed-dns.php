<?php

// HiTechCloud Managed DNS: configuration of hitechcloud/managed-dns-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-managed-dns-config

return [
    // API base URL; empty uses the SDK default (https://dns-api.hitechcloud.vn/api/v1).
    'base_url' => env('HITECHCLOUD_MANAGED_DNS_URL'),

    // API key (sent as a bearer token).
    'key' => env('HITECHCLOUD_MANAGED_DNS_KEY'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_MANAGED_DNS_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_MANAGED_DNS_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_MANAGED_DNS_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
