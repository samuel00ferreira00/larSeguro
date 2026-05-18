<?php

if (!function_exists('app_root_path')) {
    function app_root_path(): string
    {
        return realpath(__DIR__ . '/..') ?: dirname(__DIR__);
    }
}

if (!function_exists('app_base_url')) {
    function app_base_url(): string
    {
        static $baseUrl = null;

        if ($baseUrl !== null) {
            return $baseUrl;
        }

        $projectRoot = str_replace('\\', '/', app_root_path());
        $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
        $documentRoot = str_replace('\\', '/', $documentRoot);

        if ($documentRoot !== '' && str_starts_with($projectRoot, $documentRoot)) {
            $baseUrl = substr($projectRoot, strlen($documentRoot));
        } else {
            $scriptDir = dirname(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''));
            $baseUrl = preg_replace('#/(controllers|views|models|layuts|config|routes)$#', '', $scriptDir) ?: '';
        }

        if ($baseUrl === '/' || $baseUrl === '.') {
            $baseUrl = '';
        }

        return rtrim($baseUrl, '/');
    }
}

if (!function_exists('app_routes')) {
    function app_routes(): array
    {
        return [
            'home' => '/index.php',
            'login' => '/views/login.php',
            'dashboard' => '/views/dashboard.php',
            'utente.panel' => '/views/painel_utente.php',
            'utente.create' => '/views/cadastro_utente.php',
            'funcionario.create' => '/views/cadastro_funcionario.php',
            'utentes.list' => '/views/lista_utentes.php',
            'funcionarios.list' => '/views/lista_funcionarios.php',
            'utente.edit' => '/views/editar_utente.php',
            'funcionario.edit' => '/views/editar_funcionario.php',
            'utente.detail' => '/views/detalhe_utente.php',
            'alertas' => '/views/alertas.php',
            'auth.login' => '/controllers/AuthController.php',
            'auth.logout' => '/controllers/LogoutController.php',
            'alerta.resolve' => '/controllers/AlertaController.php',
            'utente.store' => '/controllers/UtenteController.php',
            'utente.update' => '/controllers/UtenteController.php',
            'utente.suspend' => '/controllers/UtenteController.php',
            'utente.resume' => '/controllers/UtenteController.php',
            'utente.delete' => '/controllers/UtenteController.php',
            'funcionario.store' => '/controllers/FuncionarioController.php',
            'funcionario.update' => '/controllers/FuncionarioController.php',
            'funcionario.delete' => '/controllers/FuncionarioController.php',
        ];
    }
}

if (!function_exists('route')) {
    function route(string $name): string
    {
        $routes = app_routes();

        if (!isset($routes[$name])) {
            throw new InvalidArgumentException('Rota nao definida: ' . $name);
        }

        return app_base_url() . $routes[$name];
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return app_base_url() . '/public/' . ltrim($path, '/');
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
