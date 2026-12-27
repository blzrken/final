<?php

function appSecrets() {
    static $secrets = null;
    if ($secrets !== null) {
        return $secrets;
    }

    $localFile = __DIR__ . '/secrets.local.php';
    $local = is_file($localFile) ? require $localFile : [];
    $secrets = [
        'gemini_api_key' => $local['gemini_api_key'] ?? (getenv('GEMINI_API_KEY') ?: ''),
        // Default to Cloudflare Turnstile official testing keys until real keys are placed in secrets.local.php
        'turnstile_site_key' => $local['turnstile_site_key'] ?? (getenv('TURNSTILE_SITE_KEY') ?: '1x00000000000000000000AA'),
        'turnstile_secret_key' => $local['turnstile_secret_key'] ?? (getenv('TURNSTILE_SECRET_KEY') ?: '1x0000000000000000000000000000000AA'),
    ];

    return $secrets;
}
