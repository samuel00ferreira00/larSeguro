<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/iot.php';
require_once __DIR__ . '/../models/Alerta.php';
require_once __DIR__ . '/../models/HistoricoAtividade.php';
require_once __DIR__ . '/../models/LeituraSensor.php';
require_once __DIR__ . '/../models/Sensor.php';
require_once __DIR__ . '/../models/Utente.php';

header('Content-Type: application/json; charset=UTF-8');

if (!function_exists('sensor_event_response')) {
    function sensor_event_response(int $statusCode, array $payload): void
    {
        http_response_code($statusCode);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

if (!function_exists('sensor_event_now')) {
    function sensor_event_now(): string
    {
        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('sensor_event_room_name')) {
    function sensor_event_room_name(string $room): string
    {
        $map = [
            'sala' => 'Sensor Sala',
            'quarto' => 'Sensor Quarto',
            'cozinha' => 'Sensor Cozinha',
            'banho' => 'Sensor Banho',
        ];

        if (!isset($map[$room])) {
            throw new InvalidArgumentException('Divisao invalida.');
        }

        return $map[$room];
    }
}

if (!function_exists('sensor_event_door_name')) {
    function sensor_event_door_name(string $doorState): string
    {
        $map = [
            'entrou' => 'Sensor Porta Interior',
            'saiu' => 'Sensor Porta Exterior',
        ];

        if (!isset($map[$doorState])) {
            throw new InvalidArgumentException('Estado de porta invalido.');
        }

        return $map[$doorState];
    }
}

if (!function_exists('sensor_event_require_active_sensor')) {
    function sensor_event_require_active_sensor(array $sensor): void
    {
        if ((int) ($sensor['ativo'] ?? 0) === 1) {
            return;
        }

        throw new RuntimeException('A monitorizacao deste utente encontra-se suspensa.', 409);
    }
}

if (!function_exists('sensor_event_register_room_motion')) {
    function sensor_event_register_room_motion(int $idUtente, string $room, PDO $connection): array
    {
        $sensor = sensor_ensure($idUtente, sensor_event_room_name($room), 'movimento', $connection);
        sensor_event_require_active_sensor($sensor);

        $now = sensor_event_now();

        leitura_sensor_create([
            'id_sensor' => (int) $sensor['id_sensor'],
            'movimento' => 1,
            'data_hora' => $now,
        ], $connection);

        utente_update($idUtente, [
            'status_presenca' => 'em_casa',
            'ultimo_comodo_movimento' => $room,
            'ultima_atividade' => $now,
            'ultima_atualizacao_presenca' => $now,
        ], $connection);

        historico_atividade_create([
            'id_utente' => $idUtente,
            'descricao' => sprintf('Movimento detectado na divisao %s.', $room),
            'data_hora' => $now,
        ], $connection);

        alerta_resolve_active_inactivity_by_utente($idUtente, $connection);

        return [
            'sensor' => $sensor['nome_sensor'],
            'localizacao' => $room,
            'estado' => 'movimento',
            'status_presenca' => 'em_casa',
            'data_hora' => $now,
        ];
    }
}

if (!function_exists('sensor_event_register_door_event')) {
    function sensor_event_register_door_event(int $idUtente, string $doorState, PDO $connection): array
    {
        $sensor = sensor_ensure($idUtente, sensor_event_door_name($doorState), 'porta', $connection);
        sensor_event_require_active_sensor($sensor);

        $now = sensor_event_now();
        $statusPresenca = $doorState === 'saiu' ? 'fora_de_casa' : 'em_casa';
        $descricao = $doorState === 'saiu' ? 'Utente saiu de casa.' : 'Utente entrou em casa.';

        leitura_sensor_create([
            'id_sensor' => (int) $sensor['id_sensor'],
            'movimento' => 1,
            'data_hora' => $now,
        ], $connection);

        $payload = [
            'status_presenca' => $statusPresenca,
            'ultima_atividade' => $now,
            'ultima_atualizacao_presenca' => $now,
        ];

        if ($doorState === 'entrou') {
            $payload['ultimo_comodo_movimento'] = null;
        }

        utente_update($idUtente, $payload, $connection);

        historico_atividade_create([
            'id_utente' => $idUtente,
            'descricao' => $descricao,
            'data_hora' => $now,
        ], $connection);

        if ($doorState === 'saiu') {
            alerta_resolve_active_inactivity_by_utente($idUtente, $connection);
        }

        return [
            'sensor' => $sensor['nome_sensor'],
            'estado' => $doorState,
            'status_presenca' => $statusPresenca,
            'data_hora' => $now,
        ];
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    sensor_event_response(405, [
        'ok' => false,
        'message' => 'Metodo nao permitido. Use POST.',
    ]);
}

$rawBody = file_get_contents('php://input');
$payload = json_decode((string) $rawBody, true);

if (!is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
    sensor_event_response(400, [
        'ok' => false,
        'message' => 'JSON invalido.',
    ]);
}

$token = trim((string) ($payload['token'] ?? ''));
$idUtente = (int) ($payload['utente_id'] ?? 0);
$eventType = trim((string) ($payload['event_type'] ?? ''));

if (!iot_validate_token($token)) {
    sensor_event_response(401, [
        'ok' => false,
        'message' => 'Token IoT invalido.',
    ]);
}

if ($idUtente <= 0 || $eventType === '') {
    sensor_event_response(422, [
        'ok' => false,
        'message' => 'Campos obrigatorios em falta: utente_id e event_type.',
    ]);
}

try {
    $connection = db_connection();
    $utente = utente_find_by_id($idUtente, $connection);

    if ($utente === null) {
        sensor_event_response(404, [
            'ok' => false,
            'message' => 'Utente nao encontrado.',
        ]);
    }

    $connection->beginTransaction();

    if ($eventType === 'room_motion') {
        $room = strtolower(trim((string) ($payload['room'] ?? '')));

        if (!in_array($room, ['sala', 'quarto', 'cozinha', 'banho'], true)) {
            throw new InvalidArgumentException('Divisao invalida. Use: sala, quarto, cozinha ou banho.', 422);
        }

        $result = sensor_event_register_room_motion($idUtente, $room, $connection);
    } elseif ($eventType === 'door_event') {
        $doorState = strtolower(trim((string) ($payload['door_state'] ?? '')));

        if (!in_array($doorState, ['entrou', 'saiu'], true)) {
            throw new InvalidArgumentException('Estado de porta invalido. Use: entrou ou saiu.', 422);
        }

        $result = sensor_event_register_door_event($idUtente, $doorState, $connection);
    } else {
        throw new InvalidArgumentException('Tipo de evento invalido. Use room_motion ou door_event.', 422);
    }

    $connection->commit();

    sensor_event_response(200, [
        'ok' => true,
        'message' => 'Evento IoT registado com sucesso.',
        'dados' => array_merge([
            'id_utente' => $idUtente,
            'event_type' => $eventType,
        ], $result),
    ]);
} catch (Throwable $exception) {
    if (isset($connection) && $connection instanceof PDO && $connection->inTransaction()) {
        $connection->rollBack();
    }

    $statusCode = (int) $exception->getCode();
    if ($statusCode < 400 || $statusCode >= 600) {
        $statusCode = 500;
    }

    sensor_event_response($statusCode, [
        'ok' => false,
        'message' => $statusCode === 500
            ? 'Erro ao processar evento IoT.'
            : $exception->getMessage(),
    ]);
}
