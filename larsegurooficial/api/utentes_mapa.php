<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Utente.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if (!auth_check()) {
    http_response_code(401);
    echo json_encode(['error' => 'Nao autorizado'], JSON_UNESCAPED_UNICODE);
    exit;
}

function nominatim_geocode(string $address): ?array
{
    $url = 'https://nominatim.openstreetmap.org/search?'
        . http_build_query(['q' => $address, 'format' => 'json', 'limit' => 1, 'countrycodes' => 'pt']);

    $context = stream_context_create([
        'http' => [
            'method'  => 'GET',
            'header'  => "User-Agent: LarSeguro/1.0\r\nAccept: application/json\r\n",
            'timeout' => 4,
        ],
        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
    ]);

    $raw = @file_get_contents($url, false, $context);
    if ($raw === false) {
        return null;
    }

    $data = json_decode($raw, true);
    if (!is_array($data) || $data === []) {
        return null;
    }

    return [(float) $data[0]['lat'], (float) $data[0]['lon']];
}

function build_address(array $utente): string
{
    $parts = array_filter([
        trim((string) ($utente['rua'] ?? '')),
        trim((string) ($utente['numero_porta'] ?? '')),
        trim((string) ($utente['codigo_postal'] ?? '')),
        trim((string) ($utente['localidade'] ?? '')),
        'Portugal',
    ], static fn(string $v): bool => $v !== '');

    return implode(', ', $parts);
}

try {
    $utentes   = utente_list_for_map();
    $markers   = [];
    $geocoded  = 0;
    $maxGeocode = 5; // max geocoding per request to avoid timeout

    foreach ($utentes as $utente) {
        $lat = $utente['latitude'] !== null ? (float) $utente['latitude'] : null;
        $lng = $utente['longitude'] !== null ? (float) $utente['longitude'] : null;

        if (($lat === null || $lng === null) && $geocoded < $maxGeocode) {
            $address = build_address($utente);
            if ($address !== 'Portugal' && $address !== '') {
                $coords = nominatim_geocode($address);
                if ($coords !== null) {
                    [$lat, $lng] = $coords;
                    utente_save_coordinates((int) $utente['id_utente'], $lat, $lng);
                }
                $geocoded++;
                if ($geocoded < $maxGeocode) {
                    sleep(1); // Nominatim usage policy: max 1 req/sec
                }
            }
        }

        if ($lat !== null && $lng !== null) {
            $markers[] = [
                'id'         => (int) $utente['id_utente'],
                'nome'       => (string) $utente['nome'],
                'localidade' => (string) ($utente['localidade'] ?? ''),
                'condicao'   => (string) ($utente['condicao'] ?? ''),
                'status'     => (string) ($utente['status_presenca'] ?? ''),
                'lat'        => $lat,
                'lng'        => $lng,
            ];
        }
    }

    echo json_encode(
        ['markers' => $markers, 'total' => count($markers)],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
} catch (Throwable $ex) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro interno do servidor'], JSON_UNESCAPED_UNICODE);
}
