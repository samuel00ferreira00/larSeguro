<?php

declare(strict_types=1);

if (!function_exists('db_config')) {
    function db_config(): array
    {
        return [
            'host' => '127.0.0.1',
            'port' => 3306,
            'database' => 'lar_seguro',
            'username' => 'root',
            'password' => '',
        ];
    }
}

if (!function_exists('db_connection')) {
    function db_connection(): PDO
    {
        static $connection = null;

        if ($connection instanceof PDO) {
            return $connection;
        }

        $config = db_config();
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['host'],
            $config['port'],
            $config['database']
        );

        try {
            $connection = new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            throw new RuntimeException(
                'Erro na ligacao a base de dados: ' . $exception->getMessage(),
                0,
                $exception
            );
        }

        return $connection;
    }
}
