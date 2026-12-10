<?php

// Gunakan /tmp karena filesystem Vercel bersifat read-only
$_ENV['APP_CONFIG_CACHE'] = '/tmp/config.php';
$_ENV['APP_ROUTES_CACHE'] = '/tmp/routes.php';
$_ENV['APP_SERVICES_CACHE'] = '/tmp/services.php';
$_ENV['APP_PACKAGES_CACHE'] = '/tmp/packages.php';
$_ENV['VIEW_COMPILED_PATH'] = '/tmp/views';

if (!is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0755, true);
}

// Pastikan Laravel tidak menganggap /api sebagai subfolder base URL
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
unset($_SERVER['ORIG_SCRIPT_NAME']);

require __DIR__ . '/../public/index.php';
