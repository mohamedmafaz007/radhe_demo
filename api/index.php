<?php

// Vercel serverless functions only allow writing to /tmp.
if (getenv('VERCEL') || isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    $tmpDirs = [
        '/tmp/storage/app/public',
        '/tmp/storage/fonts',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/framework/views',
        '/tmp/storage/logs',
        '/tmp/bootstrap/cache',
    ];

    foreach ($tmpDirs as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }

    $vercelEnv = [
        'APP_STORAGE' => '/tmp/storage',
        'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
        'APP_CONFIG_CACHE' => '/tmp/bootstrap/cache/config.php',
        'APP_ROUTES_CACHE' => '/tmp/bootstrap/cache/routes-v7.php',
        'APP_EVENTS_CACHE' => '/tmp/bootstrap/cache/events.php',
        'APP_PACKAGES_CACHE' => '/tmp/bootstrap/cache/packages.php',
        'APP_SERVICES_CACHE' => '/tmp/bootstrap/cache/services.php',
        'LOG_CHANNEL' => getenv('LOG_CHANNEL') ?: 'stderr',
    ];

    foreach ($vercelEnv as $key => $value) {
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
        putenv("{$key}={$value}");
    }
}

// Forward request to Laravel public/index.php
require __DIR__ . '/../public/index.php';
