<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

if (!function_exists('controller_redirect')) {
    function controller_redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}

if (!function_exists('controller_redirect_to_route')) {
    function controller_redirect_to_route(string $routeName): void
    {
        controller_redirect(route($routeName));
    }
}

if (!function_exists('controller_set_flash')) {
    function controller_set_flash(string $type, string $message): void
    {
        flash_set($type, $message);
    }
}

if (!function_exists('controller_request_value')) {
    function controller_request_value(string $key): string
    {
        return trim((string) ($_POST[$key] ?? ''));
    }
}

if (!function_exists('controller_require_post_request')) {
    function controller_require_post_request(string $fallbackRoute): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            return;
        }

        controller_redirect_to_route($fallbackRoute);
    }
}
