<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Sensor.php';
require_once __DIR__ . '/../models/TempoComodoUtente.php';
require_once __DIR__ . '/../models/Utente.php';
require_once __DIR__ . '/../models/Utilizador.php';

const DEMO_USER_EMAIL = 'iot.demo@larseguro.local';
const DEMO_USER_PASSWORD = 'Teste1234';

try {
    $connection = db_connection();

    $existingUser = utilizador_find_by_email(DEMO_USER_EMAIL, $connection);

    if ($existingUser !== null) {
        $utente = utente_find_detailed_by_user_id((int) $existingUser['id_utilizador'], $connection);

        if ($utente === null) {
            throw new RuntimeException('Existe o utilizador de teste, mas sem registo de utente associado.');
        }

        sensor_create_default_set_for_utente((int) $utente['id_utente'], $connection);

        echo 'Utente de teste ja existe.' . PHP_EOL;
        echo 'id_utilizador=' . (int) $existingUser['id_utilizador'] . PHP_EOL;
        echo 'id_utente=' . (int) $utente['id_utente'] . PHP_EOL;
        echo 'email=' . DEMO_USER_EMAIL . PHP_EOL;
        echo 'senha=' . DEMO_USER_PASSWORD . PHP_EOL;
        exit(0);
    }

    $connection->beginTransaction();

    $idUtilizador = utilizador_create([
        'nome' => 'Utente Demo IoT',
        'email' => DEMO_USER_EMAIL,
        'senha' => password_hash(DEMO_USER_PASSWORD, PASSWORD_DEFAULT),
        'funcao' => 'utente',
        'telefone' => '+351910000000',
    ], $connection);

    $idUtente = utente_create([
        'id_utilizador' => $idUtilizador,
        'nome' => 'Utente Demo IoT',
        'idade' => 78,
        'genero' => 'feminino',
        'contacto_emergencia' => '+351919999999',
        'rua' => 'Rua Demo',
        'numero_porta' => '10',
        'andar' => '1',
        'codigo_postal' => '1000-001',
        'localidade' => 'Lisboa',
        'condicao' => 'mobilidade_reduzida',
        'status_presenca' => 'em_casa',
        'ultimo_comodo_movimento' => 'sala',
        'ultima_atividade' => date('Y-m-d H:i:s', strtotime('-5 minutes')),
        'ultima_atualizacao_presenca' => date('Y-m-d H:i:s', strtotime('-5 minutes')),
    ], $connection);

    $tempos = [
        'sala' => 30,
        'quarto' => 60,
        'cozinha' => 20,
        'banho' => 15,
    ];

    foreach ($tempos as $comodo => $tempoMaximo) {
        tempo_comodo_utente_create([
            'id_utente' => $idUtente,
            'comodo' => $comodo,
            'tempo_maximo_minutos' => $tempoMaximo,
        ], $connection);
    }

    sensor_create_default_set_for_utente($idUtente, $connection);

    $connection->commit();

    echo 'Utente de teste criado com sucesso.' . PHP_EOL;
    echo 'id_utilizador=' . $idUtilizador . PHP_EOL;
    echo 'id_utente=' . $idUtente . PHP_EOL;
    echo 'email=' . DEMO_USER_EMAIL . PHP_EOL;
    echo 'senha=' . DEMO_USER_PASSWORD . PHP_EOL;
} catch (Throwable $exception) {
    if (isset($connection) && $connection instanceof PDO && $connection->inTransaction()) {
        $connection->rollBack();
    }

    fwrite(STDERR, 'Erro ao criar utente de teste: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
