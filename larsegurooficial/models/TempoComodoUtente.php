<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

if (!function_exists('tempo_comodo_utente_fields')) {
    function tempo_comodo_utente_fields(): array
    {
        return ['id_utente', 'comodo', 'tempo_maximo_minutos'];
    }
}

if (!function_exists('tempo_comodo_utente_find_by_id')) {
    function tempo_comodo_utente_find_by_id(int $idTempo, ?PDO $connection = null): ?array
    {
        return model_find_by_id('tempo_comodo_utente', 'id_tempo', $idTempo, $connection);
    }
}

if (!function_exists('tempo_comodo_utente_create')) {
    function tempo_comodo_utente_create(array $data, ?PDO $connection = null): int
    {
        return model_create('tempo_comodo_utente', tempo_comodo_utente_fields(), $data, $connection);
    }
}

if (!function_exists('tempo_comodo_utente_update')) {
    function tempo_comodo_utente_update(int $idTempo, array $data, ?PDO $connection = null): bool
    {
        return model_update('tempo_comodo_utente', 'id_tempo', tempo_comodo_utente_fields(), $idTempo, $data, $connection);
    }
}

if (!function_exists('tempo_comodo_utente_delete')) {
    function tempo_comodo_utente_delete(int $idTempo, ?PDO $connection = null): bool
    {
        return model_delete('tempo_comodo_utente', 'id_tempo', $idTempo, $connection);
    }
}

if (!function_exists('tempo_comodo_utente_list_by_utente')) {
    function tempo_comodo_utente_list_by_utente(int $idUtente, ?PDO $connection = null): array
    {
        return model_fetch_all_rows(
            "SELECT comodo, tempo_maximo_minutos
             FROM tempo_comodo_utente
             WHERE id_utente = :id_utente
             ORDER BY FIELD(comodo, 'sala', 'quarto', 'cozinha', 'banho'), comodo",
            ['id_utente' => $idUtente],
            $connection
        );
    }
}

if (!function_exists('tempo_comodo_utente_upsert_for_utente')) {
    function tempo_comodo_utente_upsert_for_utente(int $idUtente, string $comodo, int $tempoMaximo, ?PDO $connection = null): void
    {
        $existing = model_fetch_one(
            'SELECT id_tempo FROM tempo_comodo_utente WHERE id_utente = :id_utente AND comodo = :comodo LIMIT 1',
            [
                'id_utente' => $idUtente,
                'comodo' => $comodo,
            ],
            $connection
        );

        if ($existing !== null) {
            tempo_comodo_utente_update((int) $existing['id_tempo'], ['tempo_maximo_minutos' => $tempoMaximo], $connection);
            return;
        }

        tempo_comodo_utente_create([
            'id_utente' => $idUtente,
            'comodo' => $comodo,
            'tempo_maximo_minutos' => $tempoMaximo,
        ], $connection);
    }
}
