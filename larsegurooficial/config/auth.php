<?php

declare(strict_types=1);

require_once __DIR__ . '/../routes/web.php';

date_default_timezone_set('Europe/Lisbon');

if (!function_exists('ensure_session_started')) {
    function ensure_session_started(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }
}

if (!function_exists('flash_set')) {
    function flash_set(string $type, string $message): void
    {
        ensure_session_started();
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }
}

if (!function_exists('flash_pull')) {
    function flash_pull(): ?array
    {
        ensure_session_started();

        if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
            return null;
        }

        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);

        return $flash;
    }
}

if (!function_exists('auth_store_user')) {
    function auth_store_user(array $user): void
    {
        ensure_session_started();
        $_SESSION['auth_user'] = [
            'id_utilizador' => (int) ($user['id_utilizador'] ?? 0),
            'nome' => (string) ($user['nome'] ?? ''),
            'email' => (string) ($user['email'] ?? ''),
            'funcao' => (string) ($user['funcao'] ?? ''),
        ];
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        ensure_session_started();

        if (!isset($_SESSION['auth_user']) || !is_array($_SESSION['auth_user'])) {
            return null;
        }

        return $_SESSION['auth_user'];
    }
}

if (!function_exists('auth_check')) {
    function auth_check(): bool
    {
        return auth_user() !== null;
    }
}

if (!function_exists('auth_role')) {
    function auth_role(): string
    {
        return (string) (auth_user()['funcao'] ?? '');
    }
}

if (!function_exists('auth_home_route')) {
    function auth_home_route(): string
    {
        $role = auth_role();

        if ($role === 'utente') {
            return route('utente.panel');
        }

        if ($role === 'admin' || $role === 'funcionario') {
            return route('dashboard');
        }

        return route('login');
    }
}

if (!function_exists('auth_logout_user')) {
    function auth_logout_user(): void
    {
        ensure_session_started();
        unset($_SESSION['auth_user']);
    }
}

if (!function_exists('auth_redirect')) {
    function auth_redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}

if (!function_exists('require_guest_access')) {
    function require_guest_access(): void
    {
        if (auth_check()) {
            auth_redirect(auth_home_route());
        }
    }
}

if (!function_exists('require_authenticated_access')) {
    function require_authenticated_access(array $allowedRoles = []): void
    {
        if (!auth_check()) {
            flash_set('error', 'Precisa de iniciar sessao para aceder a esta pagina.');
            auth_redirect(route('login'));
        }

        if ($allowedRoles === []) {
            return;
        }

        if (!in_array(auth_role(), $allowedRoles, true)) {
            flash_set('error', 'Nao tem permissao para aceder a esta pagina.');
            auth_redirect(auth_home_route());
        }
    }
}
