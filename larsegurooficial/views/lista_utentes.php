<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/view_helpers.php';
require_once __DIR__ . '/../models/Utente.php';

$pageTitle = 'Lista de Utentes | Lar Seguro';
$activeAdminNav = 'utentes';
$authUser = auth_user() ?? [];
$adminName = $authUser['nome'] ?? 'Equipa Lar Seguro';
$adminRole = staff_role_label($authUser['funcao'] ?? 'admin');
$errorMessage = null;

try {
    $utentes = utente_list_with_user();
} catch (Throwable $exception) {
    $utentes = [];
    $errorMessage = 'Nao foi possivel carregar a lista de utentes.';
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
                    <h4 class="fw-800 mb-1">Gestao de Utentes</h4>
                    <p class="text-muted small mb-0">Total de <?= e((string) count($utentes)); ?> utente<?= count($utentes) !== 1 ? 's' : ''; ?> registado<?= count($utentes) !== 1 ? 's' : ''; ?> no sistema.</p>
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
                <div class="col-lg-12">
                    <div class="card page-intro-card border-0 p-3 shadow-sm">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-8">
                                <div>
                                    <h6 class="fw-bold mb-1">Dados reais dos utentes</h6>
                                    <p class="small text-muted mb-0">A tabela abaixo mostra os registos atuais da base de dados, incluindo ultima atividade e estado de presenca.</p>
                                </div>
                            </div>
                            <div class="col-md-4 d-grid">
                                <a href="<?= e(route('utente.create')); ?>" class="btn btn-primary rounded-pill">
                                    <i class="bi bi-person-plus me-1"></i> Novo Utente
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 animate-fade-in" style="animation-delay: 0.1s">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-custom m-0">
                                    <thead>
                                        <tr>
                                            <th>Utente</th>
                                            <th>Idade</th>
                                            <th>Condicao</th>
                                            <th>Contacto Emergencia</th>
                                            <th>Ultima Atividade</th>
                                            <th>Estado</th>
                                            <th>Acoes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php if ($utentes === []): ?>
                                        <tr>
                                            <td colspan="7">
                                                <div class="empty-state">
                                                    <i class="bi bi-people"></i>
                                                    <p class="empty-state-title">Ainda nao existem utentes registados</p>
                                                    <p class="empty-state-text">Crie o primeiro utente para começar a acompanhar a atividade e os alertas.</p>
                                                </div>
                                            </td>
                                        </tr>
<?php else: ?>
<?php foreach ($utentes as $utente): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="user-avatar avatar-soft"><?= e(user_initials($utente['nome'])); ?></div>
                                                    <div>
                                                        <span class="fw-700 d-block"><?= e($utente['nome']); ?></span>
                                                        <span class="small text-muted"><?= e($utente['email']); ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= e($utente['idade'] !== null ? $utente['idade'] . ' anos' : 'Sem registo'); ?></td>
                                            <td><?= e(label_condicao($utente['condicao'])); ?></td>
                                            <td class="small fw-600"><?= e($utente['contacto_emergencia'] ?: 'Sem contacto'); ?></td>
                                            <td class="small text-muted"><?= e(time_ago_pt($utente['ultima_atividade'])); ?></td>
                                            <td><span class="badge-status <?= e(presence_badge_class($utente['status_presenca'])); ?>"><?= e(presence_label($utente['status_presenca'])); ?></span></td>
                                            <td>
                                                <div class="action-cluster">
                                                    <a href="<?= e(route('utente.detail') . '?id=' . (int) $utente['id_utente']); ?>" class="btn btn-sm btn-light rounded-pill px-3 fw-600">Detalhe</a>
                                                    <a href="<?= e(route('utente.edit') . '?id=' . (int) $utente['id_utente']); ?>" class="btn btn-sm btn-outline-primary rounded-circle"><i class="bi bi-pencil-square"></i></a>
                                                    <form action="<?= e(route('utente.delete')); ?>" method="POST" class="d-inline" onsubmit="return confirm('Tem a certeza que quer remover este utente?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id_utente" value="<?= e((string) $utente['id_utente']); ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle"><i class="bi bi-trash"></i></button>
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
