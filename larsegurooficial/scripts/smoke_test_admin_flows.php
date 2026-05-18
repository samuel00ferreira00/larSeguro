<?php

declare(strict_types=1);

$baseUrl = 'http://127.0.0.1:8012/';
$cookieFile = tempnam(sys_get_temp_dir(), 'larseguro-admin-smoke-');

function request(
    string $method,
    string $url,
    array $data = [],
    ?string $cookieFile = null,
    string $contentType = 'application/x-www-form-urlencoded'
): array
{
    $ch = curl_init();
    $options = [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HEADER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
    ];

    if ($cookieFile !== null) {
        $options[CURLOPT_COOKIEJAR] = $cookieFile;
        $options[CURLOPT_COOKIEFILE] = $cookieFile;
    }

    if ($method === 'POST') {
        $options[CURLOPT_HTTPHEADER] = ['Content-Type: ' . $contentType];
        $options[CURLOPT_POSTFIELDS] = $contentType === 'application/json'
            ? json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            : http_build_query($data);
    }

    curl_setopt_array($ch, $options);
    $raw = curl_exec($ch);

    if ($raw === false) {
        throw new RuntimeException('Erro HTTP: ' . curl_error($ch));
    }

    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);

    return [
        'status' => $status,
        'headers' => substr($raw, 0, $headerSize),
        'body' => substr($raw, $headerSize),
    ];
}

function assert_contains(string $label, string $needle, string $haystack): void
{
    if (strpos($haystack, $needle) === false) {
        throw new RuntimeException(sprintf('Falhou %s: nao encontrou "%s".', $label, $needle));
    }

    echo $label . " OK\n";
}

function assert_not_contains(string $label, string $needle, string $haystack): void
{
    if (strpos($haystack, $needle) !== false) {
        throw new RuntimeException(sprintf('Falhou %s: encontrou "%s".', $label, $needle));
    }

    echo $label . " OK\n";
}

try {
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../models/BaseModel.php';
    require_once __DIR__ . '/../models/Alerta.php';
    require_once __DIR__ . '/../models/Utente.php';
    require_once __DIR__ . '/../models/Utilizador.php';

    $utenteEmail = 'e2e.utente.' . date('YmdHis') . '@larseguro.local';
    $funcEmail = 'e2e.func.' . date('YmdHis') . '@larseguro.local';

    $response = request('POST', $baseUrl . 'controllers/AuthController.php', [
        'email' => 'admin.demo@larseguro.local',
        'senha' => 'Teste1234',
    ], $cookieFile);
    assert_contains('LOGIN', 'Dashboard Geral', $response['body']);

    $response = request('POST', $baseUrl . 'controllers/UtenteController.php', [
        'nome' => 'Utente E2E',
        'data_nascimento' => '1948-05-10',
        'genero' => 'feminino',
        'email' => $utenteEmail,
        'contacto_pessoal' => '910111222',
        'contacto_emergencia' => '919111222',
        'senha' => 'Teste1234',
        'confirmar_senha' => 'Teste1234',
        'rua' => 'Rua de Teste',
        'numero_porta' => '15',
        'andar' => '2',
        'codigo_postal' => '1000-200',
        'localidade' => 'Lisboa',
        'debilidade' => 'sem_condicao',
        'tempo_sala' => '45',
        'tempo_quarto' => '90',
        'tempo_cozinha' => '25',
        'tempo_casa_banho' => '12',
    ], $cookieFile);
    assert_contains('CREATE_UTENTE', 'Utente registado com sucesso', $response['body']);

    $response = request('GET', $baseUrl . 'views/lista_utentes.php', [], $cookieFile);
    assert_contains('LIST_UTENTES', $utenteEmail, $response['body']);

    $utilizadorUtente = utilizador_find_by_email($utenteEmail);
    if ($utilizadorUtente === null) {
        throw new RuntimeException('Nao foi possivel encontrar o utilizador do utente criado.');
    }

    $utente = utente_find_by_user_id((int) $utilizadorUtente['id_utilizador']);
    if ($utente === null) {
        throw new RuntimeException('Nao foi possivel encontrar o utente criado.');
    }

    $idUtente = (int) $utente['id_utente'];
    $idUtilizadorUtente = (int) $utilizadorUtente['id_utilizador'];

    $response = request('POST', $baseUrl . 'controllers/UtenteController.php', [
        'action' => 'update',
        'id_utente' => (string) $idUtente,
        'id_utilizador' => (string) $idUtilizadorUtente,
        'nome' => 'Utente E2E Atualizado',
        'idade' => '77',
        'genero' => 'feminino',
        'email' => $utenteEmail,
        'contacto_pessoal' => '910111999',
        'contacto_emergencia' => '919111999',
        'rua' => 'Rua Atualizada',
        'numero_porta' => '99',
        'andar' => '3',
        'codigo_postal' => '1000-201',
        'localidade' => 'Lisboa',
        'debilidade' => 'mobilidade_reduzida',
        'tempo_sala' => '60',
        'tempo_quarto' => '120',
        'tempo_cozinha' => '30',
        'tempo_casa_banho' => '15',
    ], $cookieFile);
    assert_contains('UPDATE_UTENTE', 'Utente atualizado com sucesso', $response['body']);

    $response = request('POST', $baseUrl . 'controllers/UtenteController.php', [
        'action' => 'suspend',
        'id_utente' => (string) $idUtente,
    ], $cookieFile);
    assert_contains('SUSPEND_UTENTE', 'Monitorizacao suspensa com sucesso', $response['body']);

    $response = request('POST', $baseUrl . 'controllers/UtenteController.php', [
        'action' => 'resume',
        'id_utente' => (string) $idUtente,
    ], $cookieFile);
    assert_contains('RESUME_UTENTE', 'Monitorizacao reativada com sucesso', $response['body']);

    $response = request('POST', $baseUrl . 'controllers/FuncionarioController.php', [
        'nome' => 'Funcionario E2E',
        'email' => $funcEmail,
        'cargo' => 'cuidador',
        'senha' => 'Teste1234',
        'confirmar_senha' => 'Teste1234',
    ], $cookieFile);
    assert_contains('CREATE_FUNCIONARIO', 'Funcionario registado com sucesso', $response['body']);

    $response = request('GET', $baseUrl . 'views/lista_funcionarios.php', [], $cookieFile);
    assert_contains('LIST_FUNCIONARIOS', $funcEmail, $response['body']);

    $utilizadorFuncionario = utilizador_find_by_email($funcEmail);
    if ($utilizadorFuncionario === null) {
        throw new RuntimeException('Nao foi possivel encontrar o funcionario criado.');
    }

    $idUtilizadorFuncionario = (int) $utilizadorFuncionario['id_utilizador'];

    $response = request('POST', $baseUrl . 'controllers/FuncionarioController.php', [
        'action' => 'update',
        'id_utilizador' => (string) $idUtilizadorFuncionario,
        'nome' => 'Funcionario E2E Atualizado',
        'email' => $funcEmail,
        'cargo' => 'gestor',
    ], $cookieFile);
    assert_contains('UPDATE_FUNCIONARIO', 'Funcionario atualizado com sucesso', $response['body']);

    $response = request('POST', $baseUrl . 'api/sensor_event.php', [
        'token' => 'larseguro-iot-2026',
        'utente_id' => $idUtente,
        'event_type' => 'room_motion',
        'room' => 'quarto',
    ], $cookieFile, 'application/json');
    assert_contains('IOT_ROOM_EVENT', 'Evento IoT registado com sucesso', $response['body']);

    $connection = db_connection();
    $idAlerta = alerta_create([
        'id_utente' => $idUtente,
        'tipo_alerta' => 'Inatividade prolongada',
        'nivel' => 'medio',
        'resolvido' => 0,
        'descricao' => 'Alerta E2E',
    ], $connection);

    $response = request('GET', $baseUrl . 'views/alertas.php', [], $cookieFile);
    assert_contains('ALERTAS_LISTA', 'Alerta E2E', $response['body']);

    $response = request('POST', $baseUrl . 'controllers/AlertaController.php', [
        'id_alerta' => (string) $idAlerta,
    ], $cookieFile);
    assert_contains('RESOLVE_ALERTA', 'Alerta marcado como resolvido', $response['body']);

    $alertaAtualizado = alerta_find_by_id($idAlerta, $connection);
    if ($alertaAtualizado === null || (int) ($alertaAtualizado['resolvido'] ?? 0) !== 1) {
        throw new RuntimeException('Falhou RESOLVE_ALERTA: o alerta continua ativo na base de dados.');
    }
    echo "RESOLVE_ALERTA_BD OK\n";

    $response = request('POST', $baseUrl . 'controllers/FuncionarioController.php', [
        'action' => 'delete',
        'id_utilizador' => (string) $idUtilizadorFuncionario,
    ], $cookieFile);
    assert_contains('DELETE_FUNCIONARIO', 'Funcionario removido com sucesso', $response['body']);

    $response = request('POST', $baseUrl . 'controllers/UtenteController.php', [
        'action' => 'delete',
        'id_utente' => (string) $idUtente,
    ], $cookieFile);
    assert_contains('DELETE_UTENTE', 'Utente removido com sucesso', $response['body']);

    $response = request('GET', $baseUrl . 'views/lista_utentes.php', [], $cookieFile);
    assert_not_contains('UTENTE_REMOVIDO_DA_LISTA', $utenteEmail, $response['body']);

    $response = request('GET', $baseUrl . 'views/lista_funcionarios.php', [], $cookieFile);
    assert_not_contains('FUNCIONARIO_REMOVIDO_DA_LISTA', $funcEmail, $response['body']);

    echo "ADMIN FLOWS OK\n";
} finally {
    if ($cookieFile !== false && is_string($cookieFile) && file_exists($cookieFile)) {
        unlink($cookieFile);
    }
}
