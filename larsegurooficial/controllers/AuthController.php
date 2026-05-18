<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Utilizador.php';

if (!function_exists('auth_controller_login')) {
    function auth_controller_login(): void
    {
        controller_require_post_request('login');

        $email = controller_request_value('email');
        $senha = controller_request_value('senha');

        if ($email === '' || $senha === '') {
            controller_set_flash('error', 'Preencha o e-mail e a senha.');
            controller_redirect_to_route('login');
        }

        try {
            $utilizador = utilizador_find_by_email($email);

            if ($utilizador === null) {
                controller_set_flash('error', 'Credenciais invalidas.');
                controller_redirect_to_route('login');
            }

            $senhaGuardada = (string) ($utilizador['senha'] ?? '');
            $senhaValida = password_verify($senha, $senhaGuardada) || hash_equals($senhaGuardada, $senha);

            if (!$senhaValida) {
                controller_set_flash('error', 'Credenciais invalidas.');
                controller_redirect_to_route('login');
            }

            auth_store_user([
                'id_utilizador' => (int) $utilizador['id_utilizador'],
                'nome' => $utilizador['nome'],
                'email' => $utilizador['email'],
                'funcao' => $utilizador['funcao'],
            ]);

            if (($utilizador['funcao'] ?? '') === 'utente') {
                controller_redirect_to_route('utente.panel');
            }

            controller_redirect_to_route('dashboard');
        } catch (Throwable $exception) {
            controller_set_flash('error', 'Nao foi possivel autenticar no momento.');
            controller_redirect_to_route('login');
        }
    }
}

auth_controller_login();
