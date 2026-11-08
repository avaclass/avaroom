<?php
declare(strict_types=1);
return [
    'name' => 'AVClass',
    'url' => $_ENV['APP_URL'] ?? 'http://localhost:8080',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOL),
    'locale' => $_ENV['APP_LOCALE'] ?? 'en-US',
    'timezone' => $_ENV['APP_TIMEZONE'] ?? 'UTC',
];
