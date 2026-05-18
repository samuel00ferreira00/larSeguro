<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

if (!function_exists('historico_atividade_fields')) {
    function historico_atividade_fields(): array
    {
        return ['id_utente', 'descricao', 'data_hora'];
    }
}

if (!function_exists('historico_atividade_find_by_id')) {
    function historico_atividade_find_by_id(int $idHistorico, ?PDO $connection = null): ?array
    {
        return model_find_by_id('historico_atividade', 'id_historico', $idHistorico, $connection);
    }
}

if (!function_exists('historico_atividade_create')) {
    function historico_atividade_create(array $data, ?PDO $connection = null): int
    {
        return model_create('historico_atividade', historico_atividade_fields(), $data, $connection);
    }
}

if (!function_exists('historico_atividade_list_recent_by_utente')) {
    function historico_atividade_list_recent_by_utente(int $idUtente, int $limit = 5, ?PDO $connection = null): array
    {
        $statement = model_connection($connection)->prepare(
            "SELECT descricao, data_hora
             FROM historico_atividade
             WHERE id_utente = :id_utente
             ORDER BY data_hora DESC
             LIMIT :limit"
        );
        $statement->bindValue(':id_utente', $idUtente, PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
