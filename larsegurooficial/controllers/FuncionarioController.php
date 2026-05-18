<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Utilizador.php';

if (!function_exists('funcionario_controller_handle')) {
    function funcionario_controller_handle(): void
    {
        $action = controller_request_value('action');

        if ($action === 'update') {
            funcionario_controller_update();
            return;
        }

        if ($action === 'delete') {
            funcionario_controller_delete();
            return;
        }

        funcionario_controller_store();
    }
}

if (!function_exists('funcionario_controller_store')) {
    function funcionario_controller_store(): void
    {
        controller_require_post_request('funcionario.create');

        $nome = controller_request_value('nome');
        $email = controller_request_value('email');
        $cargo = controller_request_value('cargo');
        $senha = controller_request_value('senha');
        $confirmarSenha = controller_request_value('confirmar_senha');

        if ($nome === '' || $email === '' || $cargo === '' || $senha === '' || $confirmarSenha === '') {
            controller_set_flash('error', 'Preencha todos os campos obrigatorios do funcionario.');
            controller_redirect_to_route('funcionario.create');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            controller_set_flash('error', 'Introduza um e-mail valido.');
            controller_redirect_to_route('funcionario.create');
        }

        if ($senha !== $confirmarSenha) {
            controller_set_flash('error', 'As senhas do funcionario nao coincidem.');
            controller_redirect_to_route('funcionario.create');
        }

        try {
            if (utilizador_find_by_email($email) !== null) {
                controller_set_flash('error', 'Ja existe um utilizador com esse e-mail.');
                controller_redirect_to_route('funcionario.create');
            }

            $funcao = $cargo === 'gestor' ? 'admin' : 'funcionario';

            utilizador_create([
                'nome' => $nome,
                'email' => $email,
                'senha' => password_hash($senha, PASSWORD_DEFAULT),
                'funcao' => $funcao,
            ]);

            controller_set_flash('success', 'Funcionario registado com sucesso. Ja pode iniciar sessao.');
            controller_redirect_to_route('login');
        } catch (Throwable $exception) {
            controller_set_flash('error', 'Nao foi possivel registar o funcionario.');
            controller_redirect_to_route('funcionario.create');
        }
    }
}

if (!function_exists('funcionario_controller_update')) {
    function funcionario_controller_update(): void
    {
        controller_require_post_request('funcionario.edit');

        $idUtilizador = (int) ($_POST['id_utilizador'] ?? 0);
        $nome = controller_request_value('nome');
        $email = controller_request_value('email');
        $cargo = controller_request_value('cargo');
        $telefone = controller_request_value('telefone');
        $senha = controller_request_value('senha');

        if ($idUtilizador <= 0) {
            controller_set_flash('error', 'Funcionario invalido.');
            controller_redirect_to_route('funcionarios.list');
        }

        if ($nome === '' || $email === '' || $cargo === '') {
            controller_set_flash('error', 'Preencha os campos obrigatorios do funcionario.');
            controller_redirect(route('funcionario.edit') . '?id=' . $idUtilizador);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            controller_set_flash('error', 'Introduza um e-mail valido.');
            controller_redirect(route('funcionario.edit') . '?id=' . $idUtilizador);
        }

        try {
            $funcionarioAtual = utilizador_find_staff_by_id($idUtilizador);

            if ($funcionarioAtual === null) {
                controller_set_flash('error', 'Funcionario nao encontrado.');
                controller_redirect_to_route('funcionarios.list');
            }

            $utilizadorComMesmoEmail = utilizador_find_by_email($email);
            if (
                $utilizadorComMesmoEmail !== null &&
                (int) $utilizadorComMesmoEmail['id_utilizador'] !== $idUtilizador
            ) {
                controller_set_flash('error', 'Ja existe um utilizador com esse e-mail.');
                controller_redirect(route('funcionario.edit') . '?id=' . $idUtilizador);
            }

            $funcao = $cargo === 'gestor' ? 'admin' : 'funcionario';
            $payload = [
                'nome' => $nome,
                'email' => $email,
                'funcao' => $funcao,
                'telefone' => $telefone,
            ];

            if ($senha !== '') {
                if (strlen($senha) < 8) {
                    controller_set_flash('error', 'A nova senha deve ter pelo menos 8 caracteres.');
                    controller_redirect(route('funcionario.edit') . '?id=' . $idUtilizador);
                }

                $payload['senha'] = password_hash($senha, PASSWORD_DEFAULT);
            }

            utilizador_update($idUtilizador, $payload);

            controller_set_flash('success', 'Funcionario atualizado com sucesso.');
            controller_redirect_to_route('funcionarios.list');
        } catch (Throwable $exception) {
            controller_set_flash('error', 'Nao foi possivel atualizar o funcionario.');
            controller_redirect(route('funcionario.edit') . '?id=' . $idUtilizador);
        }
    }
}

if (!function_exists('funcionario_controller_delete')) {
    function funcionario_controller_delete(): void
    {
        controller_require_post_request('funcionarios.list');

        $idUtilizador = (int) ($_POST['id_utilizador'] ?? 0);

        if ($idUtilizador <= 0) {
            controller_set_flash('error', 'Funcionario invalido.');
            controller_redirect_to_route('funcionarios.list');
        }

        $authUser = auth_user();
        if ((int) ($authUser['id_utilizador'] ?? 0) === $idUtilizador) {
            controller_set_flash('error', 'Nao pode remover a sua propria conta enquanto esta autenticado.');
            controller_redirect_to_route('funcionarios.list');
        }

        try {
            $funcionarioAtual = utilizador_find_staff_by_id($idUtilizador);

            if ($funcionarioAtual === null) {
                controller_set_flash('error', 'Funcionario nao encontrado.');
                controller_redirect_to_route('funcionarios.list');
            }

            utilizador_delete($idUtilizador);

            controller_set_flash('success', 'Funcionario removido com sucesso.');
        } catch (Throwable $exception) {
            controller_set_flash('error', 'Nao foi possivel remover o funcionario.');
        }

        controller_redirect_to_route('funcionarios.list');
    }
}

funcionario_controller_handle();
