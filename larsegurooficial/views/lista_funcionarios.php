<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/view_helpers.php';
require_once __DIR__ . '/../models/Utilizador.php';

$pageTitle = 'Lista de Funcionarios | Lar Seguro';
$activeAdminNav = 'funcionarios';
$authUser = auth_user() ?? [];
$adminName = $authUser['nome'] ?? 'Equipa Lar Seguro';
$adminRole = staff_role_label($authUser['funcao'] ?? 'admin');
$errorMessage = null;

try {
    $funcionarios = utilizador_list_staff();
} catch (Throwable $exception) {
    $funcionarios = [];
    $errorMessage = 'Nao foi possivel carregar a lista de funcionarios.';
}

require __DIR__ . '/../layuts/admin_layout_start.php';
?>
<?php require __DIR__ . '/../layuts/flash.php'; ?>
<?php if ($errorMessage !== null): ?>
    <div class="container-fluid px-0 pb-4">
        <div class="alert alert-warning shadow-sm mb-0"><?= e($errorMessage); ?></div>
    </div>
<?php endif; ?>
            <div class="topbar">
                <div>
                    <h4 class="fw-800 mb-1">Gestao de Staff</h4>
                    <p class="text-muted small mb-0">Total de <?= e((string) count($funcionarios)); ?> colaborador<?= count($funcionarios) !== 1 ? 'es' : ''; ?> registado<?= count($funcionarios) !== 1 ? 's' : ''; ?> no sistema.</p>
                </div>
                <div class="user-profile">
                    <div class="user-avatar"><?= e(user_initials($adminName)); ?></div>
                    <div class="d-none d-md-block">
                        <p class="mb-0 small fw-bold"><?= e($adminName); ?></p>
                        <p class="mb-0 smaller text-muted"><?= e($adminRole); ?></p>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4 animate-fade-in">
                <div class="col-12">
                    <div class="card page-intro-card border-0 p-3 shadow-sm">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-8">
                                <div>
                                    <h6 class="fw-bold mb-1">Equipa operacional</h6>
                                    <p class="small text-muted mb-0">Lista atual de gestores e funcionarios registados na base de dados.</p>
                                </div>
                            </div>
                            <div class="col-md-4 d-grid">
                                <a href="<?= e(route('funcionario.create')); ?>" class="btn btn-primary rounded-pill">
                                    <i class="bi bi-person-plus-fill me-2"></i> Registar Novo Funcionario
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row animate-fade-in" style="animation-delay: 0.1s">
                <div class="col-12">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-custom m-0">
                                    <thead>
                                        <tr>
                                            <th>Funcionario</th>
                                            <th>Cargo</th>
                                            <th>E-mail</th>
                                            <th>Telefone</th>
                                            <th class="text-center">Acoes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php if ($funcionarios === []): ?>
                                        <tr>
                                            <td colspan="5">
                                                <div class="empty-state">
                                                    <i class="bi bi-person-badge"></i>
                                                    <p class="empty-state-title">Ainda nao existem funcionarios registados</p>
                                                    <p class="empty-state-text">Registe a equipa para gerir utentes, alertas e monitorização.</p>
                                                </div>
                                            </td>
                                        </tr>
<?php else: ?>
<?php foreach ($funcionarios as $funcionario): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="user-avatar avatar-soft-sm"><?= e(user_initials($funcionario['nome'])); ?></div>
                                                    <span class="fw-700"><?= e($funcionario['nome']); ?></span>
                                                </div>
                                            </td>
                                            <td><span class="badge <?= e(staff_role_badge_class($funcionario['funcao'])); ?> px-3 py-2 rounded-pill small fw-bold"><?= e(staff_role_label($funcionario['funcao'])); ?></span></td>
                                            <td class="small text-muted"><?= e($funcionario['email']); ?></td>
                                            <td class="small text-muted"><?= e($funcionario['telefone'] ?: 'Sem telefone'); ?></td>
                                            <td class="text-center">
                                                <div class="action-cluster justify-content-center">
                                                    <a href="<?= e(route('funcionario.edit') . '?id=' . (int) $funcionario['id_utilizador']); ?>" class="btn btn-sm btn-light rounded-pill px-3 fw-bold">Editar</a>
                                                    <form action="<?= e(route('funcionario.delete')); ?>" method="POST" class="d-inline" onsubmit="return confirm('Tem a certeza que quer remover este funcionario?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id_utilizador" value="<?= e((string) $funcionario['id_utilizador']); ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold">Remover</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
<?php endforeach; ?>
<?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php require __DIR__ . '/../layuts/admin_layout_end.php'; ?>
