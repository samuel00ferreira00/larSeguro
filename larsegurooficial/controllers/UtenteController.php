<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Sensor.php';
require_once __DIR__ . '/../models/TempoComodoUtente.php';
require_once __DIR__ . '/../models/Utente.php';
require_once __DIR__ . '/../models/Utilizador.php';

if (!function_exists('utente_controller_handle')) {
    function utente_controller_handle(): void
    {
        $action = controller_request_value('action');

        if ($action === 'update') {
            utente_controller_update();
            return;
        }

        if ($action === 'suspend') {
            utente_controller_suspend_monitoring();
            return;
        }

        if ($action === 'resume') {
            utente_controller_resume_monitoring();
            return;
        }

        if ($action === 'delete') {
            utente_controller_delete();
            return;
        }

        utente_controller_store();
    }
}

if (!function_exists('utente_controller_store')) {
    function utente_controller_store(): void
    {
        controller_require_post_request('utente.create');

        $nome = controller_request_value('nome');
        $dataNascimento = controller_request_value('data_nascimento');
        $genero = controller_request_value('genero');
        $email = controller_request_value('email');
        $contactoPessoal = controller_request_value('contacto_pessoal');
        $contactoEmergencia = controller_request_value('contacto_emergencia');
        $senha = controller_request_value('senha');
        $confirmarSenha = controller_request_value('confirmar_senha');
        $rua = controller_request_value('rua');
        $numeroPorta = controller_request_value('numero_porta');
        $andar = controller_request_value('andar');
        $codigoPostal = controller_request_value('codigo_postal');
        $localidade = controller_request_value('localidade');
        $condicao = controller_request_value('debilidade');

        $tempos = [
            'sala' => (int) ($_POST['tempo_sala'] ?? 0),
            'quarto' => (int) ($_POST['tempo_quarto'] ?? 0),
            'cozinha' => (int) ($_POST['tempo_cozinha'] ?? 0),
            'banho' => (int) ($_POST['tempo_casa_banho'] ?? 0),
        ];

        if (
            $nome === '' || $dataNascimento === '' || $genero === '' || $email === '' ||
            $contactoPessoal === '' || $contactoEmergencia === '' || $senha === '' ||
            $confirmarSenha === '' || $rua === '' || $numeroPorta === '' ||
            $codigoPostal === '' || $localidade === ''
        ) {
            controller_set_flash('error', 'Preencha todos os campos obrigatorios do utente.');
            controller_redirect_to_route('utente.create');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            controller_set_flash('error', 'Introduza um e-mail valido.');
            controller_redirect_to_route('utente.create');
        }

        if ($senha !== $confirmarSenha) {
            controller_set_flash('error', 'As senhas do utente nao coincidem.');
            controller_redirect_to_route('utente.create');
        }

        foreach ($tempos as $tempo) {
            if ($tempo <= 0) {
                controller_set_flash('error', 'Os tempos de seguranca devem ser superiores a zero.');
                controller_redirect_to_route('utente.create');
            }
        }

        $connection = null;

        try {
            $connection = db_connection();

            if (utilizador_find_by_email($email, $connection) !== null) {
                controller_set_flash('error', 'Ja existe um utilizador com esse e-mail.');
                controller_redirect_to_route('utente.create');
            }

            $idade = utente_controller_calculate_age($dataNascimento);

            $connection->beginTransaction();

            $idUtilizador = utilizador_create([
                'nome' => $nome,
                'email' => $email,
                'senha' => password_hash($senha, PASSWORD_DEFAULT),
                'funcao' => 'utente',
                'telefone' => $contactoPessoal,
            ], $connection);

            $idUtente = utente_create([
                'id_utilizador' => $idUtilizador,
                'nome' => $nome,
                'idade' => $idade,
                'genero' => $genero,
                'contacto_emergencia' => $contactoEmergencia,
                'rua' => $rua,
                'numero_porta' => $numeroPorta,
                'andar' => $andar,
                'codigo_postal' => $codigoPostal,
                'localidade' => $localidade,
                'condicao' => $condicao,
            ], $connection);

            foreach ($tempos as $comodo => $tempoMaximo) {
                tempo_comodo_utente_create([
                    'id_utente' => $idUtente,
                    'comodo' => $comodo,
                    'tempo_maximo_minutos' => $tempoMaximo,
                ], $connection);
            }

            sensor_create_default_set_for_utente($idUtente, $connection);

            $connection->commit();

            controller_set_flash('success', 'Utente registado com sucesso. Ja pode iniciar sessao.');
            controller_redirect_to_route('login');
        } catch (Throwable) {
            if ($connection instanceof PDO && $connection->inTransaction()) {
                $connection->rollBack();
            }

            controller_set_flash('error', 'Nao foi possivel registar o utente.');
            controller_redirect_to_route('utente.create');
        }
    }
}

if (!function_exists('utente_controller_update')) {
    function utente_controller_update(): void
    {
        controller_require_post_request('utente.edit');

        $idUtente = (int) ($_POST['id_utente'] ?? 0);
        $idUtilizador = (int) ($_POST['id_utilizador'] ?? 0);
        $nome = controller_request_value('nome');
        $idade = (int) ($_POST['idade'] ?? 0);
        $email = controller_request_value('email');
        $contactoPessoal = controller_request_value('contacto_pessoal');
        $contactoEmergencia = controller_request_value('contacto_emergencia');
        $rua = controller_request_value('rua');
        $numeroPorta = controller_request_value('numero_porta');
        $andar = controller_request_value('andar');
        $codigoPostal = controller_request_value('codigo_postal');
        $localidade = controller_request_value('localidade');
        $condicao = controller_request_value('debilidade');
        $genero = controller_request_value('genero');

        $tempos = [
            'sala' => (int) ($_POST['tempo_sala'] ?? 0),
            'quarto' => (int) ($_POST['tempo_quarto'] ?? 0),
            'cozinha' => (int) ($_POST['tempo_cozinha'] ?? 0),
            'banho' => (int) ($_POST['tempo_casa_banho'] ?? 0),
        ];

        if (
            $idUtente <= 0 || $idUtilizador <= 0 || $nome === '' || $idade <= 0 ||
            $email === '' || $contactoEmergencia === '' || $rua === '' ||
            $numeroPorta === '' || $codigoPostal === '' || $localidade === ''
        ) {
            controller_set_flash('error', 'Preencha corretamente os campos obrigatorios do utente.');
            controller_redirect(route('utente.edit') . '?id=' . $idUtente);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            controller_set_flash('error', 'Introduza um e-mail valido.');
            controller_redirect(route('utente.edit') . '?id=' . $idUtente);
        }

        foreach ($tempos as $tempo) {
            if ($tempo <= 0) {
                controller_set_flash('error', 'Os tempos de seguranca devem ser superiores a zero.');
                controller_redirect(route('utente.edit') . '?id=' . $idUtente);
            }
        }

        $connection = null;

        try {
            $connection = db_connection();

            $utenteAtual = utente_find_detailed_by_id($idUtente, $connection);
            if ($utenteAtual === null) {
                controller_set_flash('error', 'Utente nao encontrado.');
                controller_redirect_to_route('utentes.list');
            }

            $utilizadorComMesmoEmail = utilizador_find_by_email($email, $connection);
            if (
                $utilizadorComMesmoEmail !== null &&
                (int) $utilizadorComMesmoEmail['id_utilizador'] !== $idUtilizador
            ) {
                controller_set_flash('error', 'Ja existe um utilizador com esse e-mail.');
                controller_redirect(route('utente.edit') . '?id=' . $idUtente);
            }

            $connection->beginTransaction();

            utilizador_update($idUtilizador, [
                'nome' => $nome,
                'email' => $email,
                'telefone' => $contactoPessoal,
            ], $connection);

            utente_update($idUtente, [
                'nome' => $nome,
                'idade' => $idade,
                'genero' => $genero !== '' ? $genero : ($utenteAtual['genero'] ?? null),
                'contacto_emergencia' => $contactoEmergencia,
                'rua' => $rua,
                'numero_porta' => $numeroPorta,
                'andar' => $andar,
                'codigo_postal' => $codigoPostal,
                'localidade' => $localidade,
                'condicao' => $condicao,
            ], $connection);

            foreach ($tempos as $comodo => $tempoMaximo) {
                tempo_comodo_utente_upsert_for_utente($idUtente, $comodo, $tempoMaximo, $connection);
            }

            $connection->commit();

            controller_set_flash('success', 'Utente atualizado com sucesso.');
            controller_redirect(route('utente.detail') . '?id=' . $idUtente);
        } catch (Throwable) {
            if ($connection instanceof PDO && $connection->inTransaction()) {
                $connection->rollBack();
            }

            controller_set_flash('error', 'Nao foi possivel atualizar o utente.');
            controller_redirect(route('utente.edit') . '?id=' . $idUtente);
        }
    }
}

if (!function_exists('utente_controller_suspend_monitoring')) {
    function utente_controller_suspend_monitoring(): void
    {
        controller_require_post_request('utente.detail');

        $idUtente = (int) ($_POST['id_utente'] ?? 0);

        if ($idUtente <= 0) {
            controller_set_flash('error', 'Utente invalido.');
            controller_redirect_to_route('utentes.list');
        }

        $connection = null;

        try {
            $connection = db_connection();

            $utente = utente_find_detailed_by_id($idUtente, $connection);
            if ($utente === null) {
                controller_set_flash('error', 'Utente nao encontrado.');
                controller_redirect_to_route('utentes.list');
            }

            $connection->beginTransaction();
            sensor_deactivate_by_utente($idUtente, $connection);
            utente_update($idUtente, ['status_presenca' => 'fora_de_casa'], $connection);
            $connection->commit();

            controller_set_flash('success', 'Monitorizacao suspensa com sucesso.');
            controller_redirect(route('utente.detail') . '?id=' . $idUtente);
        } catch (Throwable) {
            if ($connection instanceof PDO && $connection->inTransaction()) {
                $connection->rollBack();
            }

            controller_set_flash('error', 'Nao foi possivel suspender a monitorizacao.');
            controller_redirect(route('utente.detail') . '?id=' . $idUtente);
        }
    }
}

if (!function_exists('utente_controller_resume_monitoring')) {
    function utente_controller_resume_monitoring(): void
    {
        controller_require_post_request('utente.detail');

        $idUtente = (int) ($_POST['id_utente'] ?? 0);

        if ($idUtente <= 0) {
            controller_set_flash('error', 'Utente invalido.');
            controller_redirect_to_route('utentes.list');
        }

        $connection = null;

        try {
            $connection = db_connection();

            $utente = utente_find_detailed_by_id($idUtente, $connection);
            if ($utente === null) {
                controller_set_flash('error', 'Utente nao encontrado.');
                controller_redirect_to_route('utentes.list');
            }

            $connection->beginTransaction();
            sensor_activate_by_utente($idUtente, $connection);
            utente_update($idUtente, ['status_presenca' => 'em_casa'], $connection);
            $connection->commit();

            controller_set_flash('success', 'Monitorizacao reativada com sucesso.');
            controller_redirect(route('utente.detail') . '?id=' . $idUtente);
        } catch (Throwable) {
            if ($connection instanceof PDO && $connection->inTransaction()) {
                $connection->rollBack();
            }

            controller_set_flash('error', 'Nao foi possivel reativar a monitorizacao.');
            controller_redirect(route('utente.detail') . '?id=' . $idUtente);
        }
    }
}

if (!function_exists('utente_controller_delete')) {
    function utente_controller_delete(): void
    {
        controller_require_post_request('utentes.list');

        $idUtente = (int) ($_POST['id_utente'] ?? 0);

        if ($idUtente <= 0) {
            controller_set_flash('error', 'Utente invalido.');
            controller_redirect_to_route('utentes.list');
        }

        try {
            $utente = utente_find_detailed_by_id($idUtente);
            if ($utente === null) {
                controller_set_flash('error', 'Utente nao encontrado.');
                controller_redirect_to_route('utentes.list');
            }

            utilizador_delete((int) $utente['id_utilizador']);

            controller_set_flash('success', 'Utente removido com sucesso.');
        } catch (Throwable) {
            controller_set_flash('error', 'Nao foi possivel remover o utente.');
        }

        controller_redirect_to_route('utentes.list');
    }
}

if (!function_exists('utente_controller_calculate_age')) {
    function utente_controller_calculate_age(string $birthDate): int
    {
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $birthDate);

        if (!$date instanceof DateTimeImmutable) {
            throw new InvalidArgumentException('Data de nascimento invalida.');
        }

        return $date->diff(new DateTimeImmutable('today'))->y;
    }
}

utente_controller_handle();
