<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../models/Utilizador.php';

const DEMO_ADMIN_EMAIL = 'admin.demo@larseguro.local';
const DEMO_ADMIN_PASSWORD = 'Teste1234';

try {
    $connection = db_connection();
    $existingUser = utilizador_find_by_email(DEMO_ADMIN_EMAIL, $connection);

    if ($existingUser !== null) {
        echo 'Admin demo ja existe.' . PHP_EOL;
        echo 'id_utilizador=' . (int) $existingUser['id_utilizador'] . PHP_EOL;
        echo 'email=' . DEMO_ADMIN_EMAIL . PHP_EOL;
        echo 'senha=' . DEMO_ADMIN_PASSWORD . PHP_EOL;
        exit(0);
    }

    $idUtilizador = utilizador_create([
        'nome' => 'Admin Demo',
        'email' => DEMO_ADMIN_EMAIL,
        'senha' => password_hash(DEMO_ADMIN_PASSWORD, PASSWORD_DEFAULT),
        'funcao' => 'admin',
        'telefone' => '910000000',
    ], $connection);

    echo 'Admin demo criado com sucesso.' . PHP_EOL;
    echo 'id_utilizador=' . $idUtilizador . PHP_EOL;
    echo 'email=' . DEMO_ADMIN_EMAIL . PHP_EOL;
    echo 'senha=' . DEMO_ADMIN_PASSWORD . PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, 'Erro ao criar admin demo: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
