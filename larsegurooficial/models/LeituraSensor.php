<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

if (!function_exists('leitura_sensor_fields')) {
    function leitura_sensor_fields(): array
    {
        return ['id_sensor', 'movimento', 'data_hora'];
    }
}

if (!function_exists('leitura_sensor_find_by_id')) {
    function leitura_sensor_find_by_id(int $idLeitura, ?PDO $connection = null): ?array
    {
        return model_find_by_id('leitura_sensor', 'id_leitura', $idLeitura, $connection);
    }
}

if (!function_exists('leitura_sensor_create')) {
    function leitura_sensor_create(array $data, ?PDO $connection = null): int
    {
        return model_create('leitura_sensor', leitura_sensor_fields(), $data, $connection);
    }
}

if (!function_exists('leitura_sensor_count_movements_last_24_hours')) {
    function leitura_sensor_count_movements_last_24_hours(?PDO $connection = null): int
    {
        return (int) model_connection($connection)->query(
            "SELECT COUNT(*) FROM leitura_sensor
             WHERE movimento = 1 AND data_hora >= DATE_SUB(NOW(), INTERVAL 24 HOUR)"
        )->fetchColumn();
    }
}

if (!function_exists('leitura_sensor_movement_series_last_24_hours')) {
    function leitura_sensor_movement_series_last_24_hours(?PDO $connection = null): array
    {
        return model_fetch_all_rows(
            "SELECT DATE_FORMAT(data_hora, '%H:00') AS hora, COUNT(*) AS total
             FROM leitura_sensor
             WHERE movimento = 1 AND data_hora >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
             GROUP BY DATE_FORMAT(data_hora, '%H:00')
             ORDER BY hora ASC",
            [],
            $connection
        );
    }
}

if (!function_exists('leitura_sensor_list_recent_movements')) {
    function leitura_sensor_list_recent_movements(int $limit = 5, ?PDO $connection = null): array
    {
        $statement = model_connection($connection)->prepare(
            "SELECT
                s.id_sensor,
                COALESCE(NULLIF(usr.nome, ''), NULLIF(u.nome, ''), CONCAT('Utente #', u.id_utente)) AS nome_utente,
                s.nome_sensor,
                s.tipo_sensor,
                u.ultimo_comodo_movimento,
                l.data_hora
             FROM leitura_sensor l
             INNER JOIN sensor s ON s.id_sensor = l.id_sensor
             INNER JOIN utente u ON u.id_utente = s.id_utente
             LEFT JOIN utilizador usr ON usr.id_utilizador = u.id_utilizador
             WHERE l.movimento = 1
             ORDER BY l.data_hora DESC
             LIMIT :limit"
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }
}
