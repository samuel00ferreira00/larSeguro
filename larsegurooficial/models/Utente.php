<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

if (!function_exists('utente_fields')) {
    function utente_fields(): array
    {
        return [
            'id_utilizador',
            'nome',
            'idade',
            'genero',
            'contacto_emergencia',
            'rua',
            'numero_porta',
            'andar',
            'codigo_postal',
            'localidade',
            'condicao',
            'status_presenca',
            'ultimo_comodo_movimento',
            'ultima_atividade',
            'ultima_atualizacao_presenca',
            'data_registo',
        ];
    }
}

if (!function_exists('utente_find_by_id')) {
    function utente_find_by_id(int $idUtente, ?PDO $connection = null): ?array
    {
        return model_find_by_id('utente', 'id_utente', $idUtente, $connection);
    }
}

if (!function_exists('utente_create')) {
    function utente_create(array $data, ?PDO $connection = null): int
    {
        return model_create('utente', utente_fields(), $data, $connection);
    }
}

if (!function_exists('utente_update')) {
    function utente_update(int $idUtente, array $data, ?PDO $connection = null): bool
    {
        return model_update('utente', 'id_utente', utente_fields(), $idUtente, $data, $connection);
    }
}

if (!function_exists('utente_delete')) {
    function utente_delete(int $idUtente, ?PDO $connection = null): bool
    {
        return model_delete('utente', 'id_utente', $idUtente, $connection);
    }
}

if (!function_exists('utente_count_all')) {
    function utente_count_all(?PDO $connection = null): int
    {
        return (int) model_connection($connection)->query('SELECT COUNT(*) FROM utente')->fetchColumn();
    }
}

if (!function_exists('utente_find_by_user_id')) {
    function utente_find_by_user_id(int $userId, ?PDO $connection = null): ?array
    {
        return model_fetch_one(
            'SELECT * FROM utente WHERE id_utilizador = :id_utilizador LIMIT 1',
            ['id_utilizador' => $userId],
            $connection
        );
    }
}

if (!function_exists('utente_find_detailed_by_user_id')) {
    function utente_find_detailed_by_user_id(int $userId, ?PDO $connection = null): ?array
    {
        return model_fetch_one(
            "SELECT
                u.*,
                COALESCE(NULLIF(usr.nome, ''), NULLIF(u.nome, ''), CONCAT('Utente #', u.id_utente)) AS nome,
                usr.email,
                usr.telefone
             FROM utente u
             LEFT JOIN utilizador usr ON usr.id_utilizador = u.id_utilizador
             WHERE u.id_utilizador = :id_utilizador
             LIMIT 1",
            ['id_utilizador' => $userId],
            $connection
        );
    }
}

if (!function_exists('utente_find_detailed_by_id')) {
    function utente_find_detailed_by_id(int $idUtente, ?PDO $connection = null): ?array
    {
        return model_fetch_one(
            "SELECT
                u.*,
                COALESCE(NULLIF(usr.nome, ''), NULLIF(u.nome, ''), CONCAT('Utente #', u.id_utente)) AS nome,
                usr.email,
                usr.telefone
             FROM utente u
             LEFT JOIN utilizador usr ON usr.id_utilizador = u.id_utilizador
             WHERE u.id_utente = :id_utente
             LIMIT 1",
            ['id_utente' => $idUtente],
            $connection
        );
    }
}

if (!function_exists('utente_list_with_user')) {
    function utente_list_with_user(?PDO $connection = null): array
    {
        return model_fetch_all_rows(
            "SELECT
                u.id_utente,
                u.id_utilizador,
                u.idade,
                u.condicao,
                u.contacto_emergencia,
                u.status_presenca,
                u.ultimo_comodo_movimento,
                u.ultima_atividade,
                u.localidade,
                COALESCE(NULLIF(usr.nome, ''), NULLIF(u.nome, ''), CONCAT('Utente #', u.id_utente)) AS nome,
                usr.email
             FROM utente u
             LEFT JOIN utilizador usr ON usr.id_utilizador = u.id_utilizador
             ORDER BY COALESCE(u.ultima_atividade, u.data_registo) DESC, nome ASC",
            [],
            $connection
        );
    }
}

if (!function_exists('utente_list_recent_activity')) {
    function utente_list_recent_activity(int $limit = 5, ?PDO $connection = null): array
    {
        $statement = model_connection($connection)->prepare(
            "SELECT
                u.id_utente,
                COALESCE(NULLIF(usr.nome, ''), NULLIF(u.nome, ''), CONCAT('Utente #', u.id_utente)) AS nome,
                u.ultimo_comodo_movimento,
                u.ultima_atividade
             FROM utente u
             LEFT JOIN utilizador usr ON usr.id_utilizador = u.id_utilizador
             WHERE u.ultima_atividade IS NOT NULL
             ORDER BY u.ultima_atividade DESC
             LIMIT :limit"
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }
}

if (!function_exists('utente_list_for_map')) {
    function utente_list_for_map(?PDO $connection = null): array
    {
        return model_fetch_all_rows(
            "SELECT
                u.id_utente,
                COALESCE(NULLIF(usr.nome, ''), NULLIF(u.nome, ''), CONCAT('Utente #', u.id_utente)) AS nome,
                u.rua,
                u.numero_porta,
                u.codigo_postal,
                u.localidade,
                u.condicao,
                u.status_presenca,
                u.ultima_atividade,
                u.latitude,
                u.longitude
             FROM utente u
             LEFT JOIN utilizador usr ON usr.id_utilizador = u.id_utilizador
             ORDER BY u.id_utente ASC",
            [],
            $connection
        );
    }
}

if (!function_exists('utente_save_coordinates')) {
    function utente_save_coordinates(int $idUtente, float $latitude, float $longitude, ?PDO $connection = null): void
    {
        $pdo = model_connection($connection);
        $stmt = $pdo->prepare('UPDATE utente SET latitude = :lat, longitude = :lng WHERE id_utente = :id');
        $stmt->execute([':lat' => $latitude, ':lng' => $longitude, ':id' => $idUtente]);
    }
}

if (!function_exists('utente_list_for_inactivity_monitoring')) {
    function utente_list_for_inactivity_monitoring(?PDO $connection = null): array
    {
        return model_fetch_all_rows(
            "SELECT
                u.id_utente,
                COALESCE(NULLIF(usr.nome, ''), NULLIF(u.nome, ''), CONCAT('Utente #', u.id_utente)) AS nome,
                u.status_presenca,
                u.ultimo_comodo_movimento,
                u.ultima_atividade,
                u.condicao,
                t.tempo_maximo_minutos
             FROM utente u
             LEFT JOIN utilizador usr ON usr.id_utilizador = u.id_utilizador
             LEFT JOIN tempo_comodo_utente t
                 ON t.id_utente = u.id_utente
                AND t.comodo = u.ultimo_comodo_movimento
             WHERE u.status_presenca = 'em_casa'",
            [],
            $connection
        );
    }
}
