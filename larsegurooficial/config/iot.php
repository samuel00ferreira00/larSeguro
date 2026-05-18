<?php

declare(strict_types=1);

if (!function_exists('iot_shared_token')) {
    function iot_shared_token(): string
    {
        return 'larseguro-iot-2026';
    }
}

if (!function_exists('iot_validate_token')) {
    function iot_validate_token(?string $token): bool
    {
        $token = trim((string) $token);
        return $token !== '' && hash_equals(iot_shared_token(), $token);
    }
}
