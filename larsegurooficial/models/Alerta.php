<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

if (!function_exists('alerta_fields')) {
    function alerta_fields(): array
    {
        return ['id_utente', 'tipo_alerta', 'descricao', 'nivel', 'resolvido', 'data_hora'];
    }
}

if (!function_exists('alerta_find_by_id')) {
    function alerta_find_by_id(int $idAlerta, ?PDO $connection = null): ?array
    {
        return model_find_by_id('alerta', 'id_alerta', $idAlerta, $connection);
    }
}

if (!function_exists('alerta_create')) {
    function alerta_create(array $data, ?PDO $connection = null): int
    {
        return model_create('alerta', alerta_fields(), $data, $connection);
    }
}

if (!function_exists('alerta_update')) {
    function alerta_update(int $idAlerta, array $data, ?PDO $connection = null): bool
    {
        return model_update('alerta', 'id_alerta', alerta_fields(), $idAlerta, $data, $connection);
    }
}

if (!function_exists('alerta_delete')) {
    function alerta_delete(int $idAlerta, ?PDO $connection = null): bool
    {
        return model_delete('alerta', 'id_alerta', $idAlerta, $connection);
    }
}

if (!function_exists('alerta_count_active')) {
    function alerta_count_active(?PDO $connection = null): int
    {
        return (int) model_connection($connection)->query('SELECT COUNT(*) FROM alerta WHERE resolvido = 0')->fetchColumn();
    }
}

if (!function_exists('alerta_count_critical_active')) {
    function alerta_count_critical_active(?PDO $connection = null): int
    {
        return (int) model_connection($connection)->query(
            "SELECT COUNT(*) FROM alerta WHERE resolvido = 0 AND nivel = 'critico'"
        )->fetchColumn();
    }
}

if (!function_exists('alerta_count_active_by_utente')) {
    function alerta_count_active_by_utente(int $idUtente, ?PDO $connection = null): int
    {
        $statement = model_connection($connection)->prepare(
            'SELECT COUNT(*) FROM alerta WHERE id_utente = :id_utente AND resolvido = 0'
        );
        $statement->execute(['id_utente' => $idUtente]);

        return (int) $statement->fetchColumn();
    }
}

if (!function_exists('alerta_list_recent_with_utente')) {
    function alerta_list_recent_with_utente(int $limit = 5, ?PDO $connection = null): array
    {
        $statement = model_connection($connection)->prepare(
            "SELECT
                a.id_alerta,
                a.tipo_alerta,
                a.descricao,
                a.nivel,
                a.resolvido,
                a.data_hora,
                u.id_utente,
                u.ultimo_comodo_movimento,
                COALESCE(NULLIF(usr.nome, ''), NULLIF(u.nome, ''), CONCAT('Utente #', u.id_utente)) AS nome_utente
             FROM alerta a
             INNER JOIN utente u ON u.id_utente = a.id_utente
             LEFT JOIN utilizador usr ON usr.id_utilizador = u.id_utilizador
             ORDER BY a.data_hora DESC
             LIMIT :limit"
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }
}

if (!function_exists('alerta_list_all_with_utente')) {
    function alerta_list_all_with_utente(?PDO $connection = null): array
    {
        return model_fetch_all_rows(
            "SELECT
                a.id_alerta,
                a.tipo_alerta,
                a.descricao,
                a.nivel,
                a.resolvido,
                a.data_hora,
                COALESCE(NULLIF(usr.nome, ''), NULLIF(u.nome, ''), CONCAT('Utente #', u.id_utente)) AS nome_utente
             FROM alerta a
             INNER JOIN utente u ON u.id_utente = a.id_utente
             LEFT JOIN utilizador usr ON usr.id_utilizador = u.id_utilizador
             ORDER BY a.resolvido ASC, a.data_hora DESC",
            [],
            $connection
        );
    }
}

if (!function_exists('alerta_list_by_utente')) {
    function alerta_list_by_utente(int $idUtente, ?PDO $connection = null): array
    {
        return model_fetch_all_rows(
            "SELECT id_alerta, tipo_alerta, descricao, nivel, resolvido, data_hora
             FROM alerta
             WHERE id_utente = :id_utente
             ORDER BY data_hora DESC",
            ['id_utente' => $idUtente],
            $connection
        );
    }
}

if (!function_exists('alerta_latest_resolved_by_utente')) {
    function alerta_latest_resolved_by_utente(int $idUtente, ?PDO $connection = null): ?array
    {
        return model_fetch_one(
            "SELECT tipo_alerta, data_hora
             FROM alerta
             WHERE id_utente = :id_utente AND resolvido = 1
             ORDER BY data_hora DESC
             LIMIT 1",
            ['id_utente' => $idUtente],
            $connection
        );
    }
}

if (!function_exists('alerta_mark_as_resolved')) {
    function alerta_mark_as_resolved(int $idAlerta, ?PDO $connection = null): bool
    {
        return model_execute(
            'UPDATE alerta SET resolvido = 1 WHERE id_alerta = :id_alerta',
            ['id_alerta' => $idAlerta],
            $connection
        );
    }
}

if (!function_exists('alerta_find_active_by_utente_and_description')) {
    function alerta_find_active_by_utente_and_description(int $idUtente, string $descricao, ?PDO $connection = null): ?array
    {
        return model_fetch_one(
            "SELECT *
             FROM alerta
             WHERE id_utente = :id_utente
               AND descricao = :descricao
               AND resolvido = 0
             LIMIT 1",
            [
                'id_utente' => $idUtente,
                'descricao' => $descricao,
            ],
            $connection
        );
    }
}

if (!function_exists('alerta_resolve_active_by_utente_and_description')) {
    function alerta_resolve_active_by_utente_and_description(int $idUtente, string $descricao, ?PDO $connection = null): bool
    {
        return model_execute(
            "UPDATE alerta
             SET resolvido = 1
             WHERE id_utente = :id_utente
               AND descricao = :descricao
               AND resolvido = 0",
            [
                'id_utente' => $idUtente,
                'descricao' => $descricao,
            ],
            $connection
        );
    }
}

if (!function_exists('alerta_resolve_active_inactivity_by_utente_and_room')) {
    function alerta_resolve_active_inactivity_by_utente_and_room(int $idUtente, string $room, ?PDO $connection = null): bool
    {
        return model_execute(
            "UPDATE alerta
             SET resolvido = 1
             WHERE id_utente = :id_utente
               AND tipo_alerta = 'Inatividade prolongada'
               AND descricao LIKE :descricao
               AND resolvido = 0",
            [
                'id_utente' => $idUtente,
                'descricao' => "Sem movimento na divisao {$room}%",
            ],
            $connection
        );
    }
}

if (!function_exists('alerta_resolve_active_inactivity_by_utente')) {
    function alerta_resolve_active_inactivity_by_utente(int $idUtente, ?PDO $connection = null): bool
    {
        return model_execute(
            "UPDATE alerta
             SET resolvido = 1
             WHERE id_utente = :id_utente
               AND tipo_alerta = 'Inatividade prolongada'
               AND resolvido = 0",
            ['id_utente' => $idUtente],
            $connection
        );
    }
}

if (!function_exists('alerta_create_if_missing')) {
    function alerta_create_if_missing(array $data, ?PDO $connection = null): bool
    {
        $idUtente = (int) ($data['id_utente'] ?? 0);
        $descricao = trim((string) ($data['descricao'] ?? ''));

        if ($idUtente <= 0 || $descricao === '') {
            throw new InvalidArgumentException('Dados insuficientes para verificar alerta duplicado.');
        }

        if (alerta_find_active_by_utente_and_description($idUtente, $descricao, $connection) !== null) {
            return false;
        }

        alerta_create($data, $connection);
        return true;
    }
}

if (!function_exists('alerta_count_by_level')) {
    function alerta_count_by_level(?PDO $connection = null): array
    {
        $statement = model_connection($connection)->query('SELECT nivel, COUNT(*) AS total FROM alerta GROUP BY nivel');
        $result = ['critico' => 0, 'medio' => 0, 'baixo' => 0];

        foreach ($statement->fetchAll() as $row) {
            $result[$row['nivel']] = (int) $row['total'];
        }

        return $result;
    }
}

if (!function_exists('alerta_count_by_division')) {
    function alerta_count_by_division(?PDO $connection = null): array
    {
        $rows = model_fetch_all_rows(
            "SELECT COALESCE(NULLIF(u.ultimo_comodo_movimento, ''), 'desconhecido') AS comodo, COUNT(*) AS total
             FROM alerta a
             INNER JOIN utente u ON u.id_utente = a.id_utente
             GROUP BY comodo",
            [],
            $connection
        );

        $result = ['sala' => 0, 'quarto' => 0, 'cozinha' => 0, 'banho' => 0];
        foreach ($rows as $row) {
            $key = strtolower((string) $row['comodo']);
            if (isset($result[$key])) {
                $result[$key] = (int) $row['total'];
            }
        }

        return $result;
    }
}
