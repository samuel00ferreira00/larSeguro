<?php

declare(strict_types=1);

require_once __DIR__ . '/../routes/web.php';
require_once __DIR__ . '/../config/iot.php';

if (PHP_SAPI !== 'cli') {
    echo "Este script deve ser executado pela linha de comandos.\n";
    exit(1);
}

$options = getopt('', ['type:', 'utente:', 'room::', 'door::', 'base-url::']);

$type = $options['type'] ?? '';
$utenteId = (int) ($options['utente'] ?? 0);
$baseUrl = rtrim((string) ($options['base-url'] ?? 'http://127.0.0.1/larSeguro'), '/');

if ($type === '' || $utenteId <= 0) {
    echo "Uso:\n";
    echo "  php scripts/simulate_sensor_event.php --type=room --utente=1 --room=sala [--base-url=http://127.0.0.1/larSeguro]\n";
    echo "  php scripts/simulate_sensor_event.php --type=door --utente=1 --door=entrou [--base-url=http://127.0.0.1/larSeguro]\n";
    exit(1);
}

$payload = [
    'token' => iot_shared_token(),
    'utente_id' => $utenteId,
];

if ($type === 'room') {
    $room = strtolower(trim((string) ($options['room'] ?? '')));

    if (!in_array($room, ['sala', 'cozinha', 'quarto', 'banho'], true)) {
        fwrite(STDERR, "Divisao invalida. Use: sala, cozinha, quarto ou banho.\n");
        exit(1);
    }

    $payload['event_type'] = 'room_motion';
    $payload['room'] = $room;
}

if ($type === 'door') {
    $door = strtolower(trim((string) ($options['door'] ?? '')));

    if (!in_array($door, ['entrou', 'saiu'], true)) {
        fwrite(STDERR, "Evento de porta invalido. Use: entrou ou saiu.\n");
        exit(1);
    }

    $payload['event_type'] = 'door_event';
    $payload['door_state'] = $door;
}

if (!isset($payload['event_type'])) {
    fwrite(STDERR, "Tipo invalido. Use: room ou door.\n");
    exit(1);
}

$url = $baseUrl . '/api/sensor_event.php';
$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\n",
        'content' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        'ignore_errors' => true,
        'timeout' => 10,
    ],
]);

$response = @file_get_contents($url, false, $context);

if ($response === false) {
    fwrite(STDERR, "Nao foi possivel contactar o endpoint: {$url}\n");
    exit(1);
}

$statusLine = $http_response_header[0] ?? 'HTTP/1.1 000 UNKNOWN';
echo $statusLine . PHP_EOL;
echo $response . PHP_EOL;
