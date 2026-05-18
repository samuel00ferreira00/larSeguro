<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function schema_table_exists(PDO $connection, string $table): bool
{
    $statement = $connection->prepare(
        'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = :table'
    );
    $statement->execute(['table' => $table]);

    return (int) $statement->fetchColumn() > 0;
}

function schema_column_exists(PDO $connection, string $table, string $column): bool
{
    $statement = $connection->prepare(
        'SELECT COUNT(*) FROM information_schema.columns
         WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column'
    );
    $statement->execute([
        'table' => $table,
        'column' => $column,
    ]);

    return (int) $statement->fetchColumn() > 0;
}

function schema_index_exists(PDO $connection, string $table, string $index): bool
{
    $statement = $connection->prepare(
        'SELECT COUNT(*) FROM information_schema.statistics
         WHERE table_schema = DATABASE() AND table_name = :table AND index_name = :index_name'
    );
    $statement->execute([
        'table' => $table,
        'index_name' => $index,
    ]);

    return (int) $statement->fetchColumn() > 0;
}

function schema_execute(PDO $connection, string $sql): void
{
    $connection->exec($sql);
    echo '[OK] ' . $sql . PHP_EOL;
}

$connection = db_connection();

schema_execute(
    $connection,
    "ALTER TABLE utilizador
     MODIFY funcao ENUM('admin', 'funcionario', 'utente') NOT NULL"
);

if (schema_column_exists($connection, 'utente', 'nome')) {
    schema_execute(
        $connection,
        'ALTER TABLE utente MODIFY nome VARCHAR(150) NULL'
    );
}

if (!schema_column_exists($connection, 'utente', 'id_utilizador')) {
    schema_execute(
        $connection,
        'ALTER TABLE utente ADD COLUMN id_utilizador INT NULL AFTER id_utente'
    );
}

$utenteColumns = [
    'codigo_postal' => 'ALTER TABLE utente ADD COLUMN codigo_postal VARCHAR(20) NULL AFTER andar',
    'localidade' => 'ALTER TABLE utente ADD COLUMN localidade VARCHAR(100) NULL AFTER codigo_postal',
    'condicao' => 'ALTER TABLE utente ADD COLUMN condicao VARCHAR(150) NULL AFTER localidade',
    'status_presenca' => "ALTER TABLE utente ADD COLUMN status_presenca VARCHAR(20) NOT NULL DEFAULT 'em_casa' AFTER condicao",
    'ultimo_comodo_movimento' => 'ALTER TABLE utente ADD COLUMN ultimo_comodo_movimento VARCHAR(50) NULL AFTER status_presenca',
    'ultima_atividade' => 'ALTER TABLE utente ADD COLUMN ultima_atividade DATETIME NULL AFTER ultimo_comodo_movimento',
    'ultima_atualizacao_presenca' => 'ALTER TABLE utente ADD COLUMN ultima_atualizacao_presenca DATETIME NULL AFTER ultima_atividade',
    'data_registo' => 'ALTER TABLE utente ADD COLUMN data_registo TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER ultima_atualizacao_presenca',
];

foreach ($utenteColumns as $column => $sql) {
    if (!schema_column_exists($connection, 'utente', $column)) {
        schema_execute($connection, $sql);
    }
}

if (schema_column_exists($connection, 'utente', 'data_criacao')) {
    schema_execute(
        $connection,
        'UPDATE utente SET data_registo = COALESCE(data_registo, data_criacao)'
    );
}

if (!schema_index_exists($connection, 'utente', 'idx_utente_id_utilizador')) {
    schema_execute(
        $connection,
        'ALTER TABLE utente ADD INDEX idx_utente_id_utilizador (id_utilizador)'
    );
}

if (schema_column_exists($connection, 'alerta', 'tipo') && !schema_column_exists($connection, 'alerta', 'tipo_alerta')) {
    schema_execute(
        $connection,
        'ALTER TABLE alerta CHANGE COLUMN tipo tipo_alerta VARCHAR(100) NULL'
    );
}

$alertaColumns = [
    'nivel' => "ALTER TABLE alerta ADD COLUMN nivel VARCHAR(20) NOT NULL DEFAULT 'medio' AFTER descricao",
    'resolvido' => 'ALTER TABLE alerta ADD COLUMN resolvido TINYINT(1) NOT NULL DEFAULT 0 AFTER nivel',
];

foreach ($alertaColumns as $column => $sql) {
    if (!schema_column_exists($connection, 'alerta', $column)) {
        schema_execute($connection, $sql);
    }
}

if (!schema_table_exists($connection, 'sensor')) {
    schema_execute(
        $connection,
        "CREATE TABLE sensor (
            id_sensor INT(11) NOT NULL AUTO_INCREMENT,
            id_utente INT(11) NOT NULL,
            nome_sensor VARCHAR(100) NOT NULL,
            tipo_sensor VARCHAR(50) NOT NULL,
            ativo TINYINT(1) NOT NULL DEFAULT 1,
            data_instalacao TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id_sensor),
            KEY idx_sensor_utente (id_utente),
            UNIQUE KEY uk_sensor_utente_nome (id_utente, nome_sensor)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
    );
}

if (!schema_table_exists($connection, 'leitura_sensor')) {
    schema_execute(
        $connection,
        "CREATE TABLE leitura_sensor (
            id_leitura INT(11) NOT NULL AUTO_INCREMENT,
            id_sensor INT(11) NOT NULL,
            movimento TINYINT(1) NOT NULL DEFAULT 1,
            data_hora TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id_leitura),
            KEY idx_leitura_sensor (id_sensor),
            KEY idx_leitura_data (data_hora)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
    );
}

if (!schema_table_exists($connection, 'historico_atividade')) {
    schema_execute(
        $connection,
        "CREATE TABLE historico_atividade (
            id_historico INT(11) NOT NULL AUTO_INCREMENT,
            id_utente INT(11) NOT NULL,
            descricao VARCHAR(255) NOT NULL,
            data_hora TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id_historico),
            KEY idx_historico_utente (id_utente),
            KEY idx_historico_data (data_hora)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
    );
}

if (!schema_table_exists($connection, 'tempo_comodo_utente')) {
    schema_execute(
        $connection,
        "CREATE TABLE tempo_comodo_utente (
            id_tempo INT(11) NOT NULL AUTO_INCREMENT,
            id_utente INT(11) NOT NULL,
            comodo VARCHAR(50) NOT NULL,
            tempo_maximo_minutos INT(11) NOT NULL,
            PRIMARY KEY (id_tempo),
            UNIQUE KEY uk_tempo_utente_comodo (id_utente, comodo),
            KEY idx_tempo_utente (id_utente)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
    );
}

if (schema_table_exists($connection, 'tempo_comodo')) {
    schema_execute(
        $connection,
        "INSERT INTO tempo_comodo_utente (id_utente, comodo, tempo_maximo_minutos)
         SELECT tc.id_utente,
                LOWER(
                    CASE
                        WHEN tc.comodo = 'Casa de banho' THEN 'banho'
                        ELSE tc.comodo
                    END
                ) AS comodo,
                GREATEST(1, ROUND(tc.tempo_max_segundos / 60))
         FROM tempo_comodo tc
         LEFT JOIN tempo_comodo_utente tcu
             ON tcu.id_utente = tc.id_utente
            AND tcu.comodo = LOWER(
                CASE
                    WHEN tc.comodo = 'Casa de banho' THEN 'banho'
                    ELSE tc.comodo
                END
            )
         WHERE tcu.id_tempo IS NULL"
    );
}

schema_execute(
    $connection,
    "UPDATE utente
     SET status_presenca = COALESCE(NULLIF(status_presenca, ''), 'em_casa')"
);

echo 'Schema atualizado com sucesso.' . PHP_EOL;
