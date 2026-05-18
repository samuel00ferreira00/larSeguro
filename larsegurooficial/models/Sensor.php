<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

if (!function_exists('sensor_fields')) {
    function sensor_fields(): array
    {
        return ['id_utente', 'nome_sensor', 'tipo_sensor', 'ativo', 'data_instalacao'];
    }
}

if (!function_exists('sensor_find_by_id')) {
    function sensor_find_by_id(int $idSensor, ?PDO $connection = null): ?array
    {
        return model_find_by_id('sensor', 'id_sensor', $idSensor, $connection);
    }
}

if (!function_exists('sensor_create')) {
    function sensor_create(array $data, ?PDO $connection = null): int
    {
        return model_create('sensor', sensor_fields(), $data, $connection);
    }
}

if (!function_exists('sensor_update')) {
    function sensor_update(int $idSensor, array $data, ?PDO $connection = null): bool
    {
        return model_update('sensor', 'id_sensor', sensor_fields(), $idSensor, $data, $connection);
    }
}

if (!function_exists('sensor_delete')) {
    function sensor_delete(int $idSensor, ?PDO $connection = null): bool
    {
        return model_delete('sensor', 'id_sensor', $idSensor, $connection);
    }
}

if (!function_exists('sensor_count_active_by_utente')) {
    function sensor_count_active_by_utente(int $idUtente, ?PDO $connection = null): int
    {
        $statement = model_connection($connection)->prepare(
            'SELECT COUNT(*) FROM sensor WHERE id_utente = :id_utente AND ativo = 1'
        );
        $statement->execute(['id_utente' => $idUtente]);

        return (int) $statement->fetchColumn();
    }
}

if (!function_exists('sensor_find_by_utente_and_name')) {
    function sensor_find_by_utente_and_name(int $idUtente, string $nomeSensor, ?PDO $connection = null): ?array
    {
        return model_fetch_one(
            'SELECT * FROM sensor WHERE id_utente = :id_utente AND nome_sensor = :nome_sensor LIMIT 1',
            [
                'id_utente' => $idUtente,
                'nome_sensor' => $nomeSensor,
            ],
            $connection
        );
    }
}

if (!function_exists('sensor_create_default_set_for_utente')) {
    function sensor_create_default_set_for_utente(int $idUtente, ?PDO $connection = null): void
    {
        $defaults = [
            ['nome_sensor' => 'Sensor Sala', 'tipo_sensor' => 'movimento'],
            ['nome_sensor' => 'Sensor Quarto', 'tipo_sensor' => 'movimento'],
            ['nome_sensor' => 'Sensor Cozinha', 'tipo_sensor' => 'movimento'],
            ['nome_sensor' => 'Sensor Banho', 'tipo_sensor' => 'movimento'],
            ['nome_sensor' => 'Sensor Porta Interior', 'tipo_sensor' => 'porta'],
            ['nome_sensor' => 'Sensor Porta Exterior', 'tipo_sensor' => 'porta'],
        ];

        foreach ($defaults as $sensor) {
            if (sensor_find_by_utente_and_name($idUtente, $sensor['nome_sensor'], $connection) !== null) {
                continue;
            }

            sensor_create([
                'id_utente' => $idUtente,
                'nome_sensor' => $sensor['nome_sensor'],
                'tipo_sensor' => $sensor['tipo_sensor'],
                'ativo' => 1,
            ], $connection);
        }
    }
}

if (!function_exists('sensor_deactivate_by_utente')) {
    function sensor_deactivate_by_utente(int $idUtente, ?PDO $connection = null): bool
    {
        return model_execute(
            'UPDATE sensor SET ativo = 0 WHERE id_utente = :id_utente',
            ['id_utente' => $idUtente],
            $connection
        );
    }
}

if (!function_exists('sensor_activate_by_utente')) {
    function sensor_activate_by_utente(int $idUtente, ?PDO $connection = null): bool
    {
        return model_execute(
            'UPDATE sensor SET ativo = 1 WHERE id_utente = :id_utente',
            ['id_utente' => $idUtente],
            $connection
        );
    }
}

if (!function_exists('sensor_ensure')) {
    function sensor_ensure(int $idUtente, string $nomeSensor, string $tipoSensor = 'movimento', ?PDO $connection = null): array
    {
        $sensor = sensor_find_by_utente_and_name($idUtente, $nomeSensor, $connection);

        if ($sensor !== null) {
            return $sensor;
        }

        $idSensor = sensor_create([
            'id_utente' => $idUtente,
            'nome_sensor' => $nomeSensor,
            'tipo_sensor' => $tipoSensor,
            'ativo' => 1,
        ], $connection);

        $sensor = sensor_find_by_id($idSensor, $connection);
        if ($sensor === null) {
            throw new RuntimeException('Nao foi possivel criar o sensor automaticamente.');
        }

        return $sensor;
    }
}
