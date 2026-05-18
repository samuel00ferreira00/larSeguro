<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';

if (!function_exists('logout_controller_logout')) {
    function logout_controller_logout(): void
    {
        auth_logout_user();
        flash_set('success', 'Sessao terminada com sucesso.');
        controller_redirect_to_route('login');
    }
}

logout_controller_logout();
