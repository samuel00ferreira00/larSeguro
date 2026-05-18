<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Alerta.php';

if (!function_exists('alerta_controller_resolve')) {
    function alerta_controller_resolve(): void
    {
        controller_require_post_request('alertas');

        $idAlerta = (int) ($_POST['id_alerta'] ?? 0);

        if ($idAlerta <= 0) {
            controller_set_flash('error', 'Alerta invalido.');
            controller_redirect_to_route('alertas');
        }

        try {
            alerta_mark_as_resolved($idAlerta);
            controller_set_flash('success', 'Alerta marcado como resolvido.');
        } catch (Throwable $exception) {
            controller_set_flash('error', 'Nao foi possivel atualizar o alerta.');
        }

        controller_redirect_to_route('alertas');
    }
}

alerta_controller_resolve();
