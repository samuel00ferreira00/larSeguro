<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

if (!function_exists('utilizador_fields')) {
    function utilizador_fields(): array
    {
        return ['nome', 'email', 'senha', 'funcao', 'telefone', 'data_criacao'];
    }
}

if (!function_exists('utilizador_find_by_id')) {
    function utilizador_find_by_id(int $idUtilizador, ?PDO $connection = null): ?array
    {
        return model_find_by_id('utilizador', 'id_utilizador', $idUtilizador, $connection);
    }
}

if (!function_exists('utilizador_create')) {
    function utilizador_create(array $data, ?PDO $connection = null): int
    {
        return model_create('utilizador', utilizador_fields(), $data, $connection);
    }
}

if (!function_exists('utilizador_update')) {
    function utilizador_update(int $idUtilizador, array $data, ?PDO $connection = null): bool
    {
        return model_update('utilizador', 'id_utilizador', utilizador_fields(), $idUtilizador, $data, $connection);
    }
}

if (!function_exists('utilizador_delete')) {
    function utilizador_delete(int $idUtilizador, ?PDO $connection = null): bool
    {
        return model_delete('utilizador', 'id_utilizador', $idUtilizador, $connection);
    }
}

if (!function_exists('utilizador_find_by_email')) {
    function utilizador_find_by_email(string $email, ?PDO $connection = null): ?array
    {
        return model_fetch_one(
            'SELECT * FROM utilizador WHERE email = :email LIMIT 1',
            ['email' => $email],
            $connection
        );
    }
}

if (!function_exists('utilizador_find_staff_by_id')) {
    function utilizador_find_staff_by_id(int $idUtilizador, ?PDO $connection = null): ?array
    {
        return model_fetch_one(
            "SELECT id_utilizador, nome, email, funcao, telefone, data_criacao
             FROM utilizador
             WHERE id_utilizador = :id_utilizador
               AND funcao IN ('admin', 'funcionario')
             LIMIT 1",
            ['id_utilizador' => $idUtilizador],
            $connection
        );
    }
}

if (!function_exists('utilizador_count_staff')) {
    function utilizador_count_staff(?PDO $connection = null): int
    {
        $statement = model_connection($connection)->query(
            "SELECT COUNT(*) FROM utilizador WHERE funcao IN ('admin', 'funcionario')"
        );

        return (int) $statement->fetchColumn();
    }
}

if (!function_exists('utilizador_list_staff')) {
    function utilizador_list_staff(?PDO $connection = null): array
    {
        return model_fetch_all_rows(
            "SELECT id_utilizador, nome, email, funcao, telefone, data_criacao
             FROM utilizador
             WHERE funcao IN ('admin', 'funcionario')
             ORDER BY data_criacao DESC, nome ASC",
            [],
            $connection
        );
    }
}
