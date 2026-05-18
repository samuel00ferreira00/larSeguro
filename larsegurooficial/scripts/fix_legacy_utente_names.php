<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

try {
    $connection = db_connection();
    $connection->beginTransaction();

    $updatedFromUsers = $connection->exec(
        "UPDATE utente u
         LEFT JOIN utilizador usr ON usr.id_utilizador = u.id_utilizador
         SET u.nome = usr.nome
         WHERE (u.nome IS NULL OR u.nome = '')
           AND usr.nome IS NOT NULL
           AND usr.nome <> ''"
    );

    $legacyNames = [
        3 => 'Utente Demo IoT',
        10 => 'Utente E2E Atualizado',
    ];

    $statement = $connection->prepare(
        "UPDATE utente
         SET nome = :nome
         WHERE id_utilizador = :id_utilizador
           AND (nome IS NULL OR nome = '')"
    );

    $updatedLegacy = 0;
    foreach ($legacyNames as $idUtilizador => $nome) {
        $statement->execute([
            'nome' => $nome,
            'id_utilizador' => $idUtilizador,
        ]);
        $updatedLegacy += $statement->rowCount();
    }

    $remainingWithoutName = (int) $connection->query(
        "SELECT COUNT(*)
         FROM utente
         WHERE nome IS NULL OR nome = ''"
    )->fetchColumn();

    $connection->commit();

    echo 'Atualizados a partir de utilizador: ' . (int) $updatedFromUsers . PHP_EOL;
    echo 'Atualizados por mapeamento legacy: ' . $updatedLegacy . PHP_EOL;
    echo 'Registos ainda sem nome: ' . $remainingWithoutName . PHP_EOL;
} catch (Throwable $exception) {
    if (isset($connection) && $connection instanceof PDO && $connection->inTransaction()) {
        $connection->rollBack();
    }

    fwrite(STDERR, 'Erro ao corrigir nomes legacy: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
