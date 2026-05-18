<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/view_helpers.php';
require_once __DIR__ . '/../models/Alerta.php';

$pageTitle = 'Alertas | Lar Seguro';
$activeAdminNav = 'alertas';
$authUser = auth_user() ?? [];
$adminName = $authUser['nome'] ?? 'Equipa Lar Seguro';
$adminRole = staff_role_label($authUser['funcao'] ?? 'admin');
$errorMessage = null;

try {
    $alertas = alerta_list_all_with_utente();
    $ativos = array_values(array_filter($alertas, static fn(array $item): bool => (int) $item['resolvido'] === 0));
    $resolvidos = array_values(array_filter($alertas, static fn(array $item): bool => (int) $item['resolvido'] === 1));
} catch (Throwable $exception) {
    $alertas = [];
    $ativos = [];
    $resolvidos = [];
    $errorMessage = 'Nao foi possivel carregar os alertas.';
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
                    <h4 class="fw-800 mb-1">Centro de Alertas</h4>
                    <p class="text-muted small mb-0">Acompanhe as ocorrencias em tempo real e marque-as como resolvidas quando necessario.</p>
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
                <div class="col-md-4">
                    <div class="indicator-card h-100">
                        <div class="indicator-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-bell-fill"></i></div>
                        <div>
                            <span class="indicator-value"><?= e((string) count($ativos)); ?></span>
                            <span class="indicator-label">Alertas Ativos</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="indicator-card h-100 border-success">
                        <div class="indicator-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle-fill"></i></div>
                        <div>
                            <span class="indicator-value"><?= e((string) count($resolvidos)); ?></span>
                            <span class="indicator-label">Alertas Resolvidos</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="indicator-card h-100 border-warning">
                        <div class="indicator-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-exclamation-triangle-fill"></i></div>
                        <div>
                            <span class="indicator-value"><?= e((string) count(array_filter($ativos, static fn(array $item): bool => ($item['nivel'] ?? '') === 'critico'))); ?></span>
                            <span class="indicator-label">Criticos em Aberto</span>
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
                                            <th>Tipo de Alerta</th>
                                            <th>Utente</th>
                                            <th>Nivel</th>
                                            <th>Data e Hora</th>
                                            <th>Estado</th>
                                            <th class="text-center">Acoes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php if ($alertas === []): ?>
                                        <tr>
                                            <td colspan="6">
                                                <div class="empty-state">
                                                    <i class="bi bi-bell"></i>
                                                    <p class="empty-state-title">Ainda nao existem alertas registados</p>
                                                    <p class="empty-state-text">Os alertas aparecem aqui quando o sistema deteta eventos críticos ou inatividade prolongada.</p>
                                                </div>
                                            </td>
                                        </tr>
<?php else: ?>
<?php foreach ($alertas as $alerta): ?>
                                        <tr<?= (int) $alerta['resolvido'] === 0 && ($alerta['nivel'] ?? '') === 'critico' ? ' class="table-danger bg-opacity-10"' : ''; ?>>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="bi bi-exclamation-octagon-fill <?= (int) $alerta['resolvido'] === 0 ? 'text-danger' : 'text-success'; ?> fs-5"></i>
                                                    <div>
                                                        <span class="fw-700 d-block"><?= e($alerta['tipo_alerta']); ?></span>
                                                        <span class="small text-muted"><?= e($alerta['descricao']); ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-600"><?= e($alerta['nome_utente']); ?></td>
                                            <td><span class="badge-status <?= e(badge_nivel_class($alerta['nivel'])); ?>"><?= e(label_nivel($alerta['nivel'])); ?></span></td>
                                            <td class="small text-muted"><?= e(format_datetime_pt($alerta['data_hora'])); ?></td>
                                            <td><span class="badge <?= e(status_alerta_class($alerta['resolvido'])); ?> rounded-pill px-3 py-2"><?= e(status_alerta_label($alerta['resolvido'])); ?></span></td>
                                            <td class="text-center">
<?php if ((int) $alerta['resolvido'] === 1): ?>
                                                <button class="btn btn-sm btn-light rounded-pill px-4 py-2 fw-700" disabled>Resolvido</button>
<?php else: ?>
                                                <form action="<?= e(route('alerta.resolve')); ?>" method="POST" class="d-inline">
                                                    <input type="hidden" name="id_alerta" value="<?= e((string) $alerta['id_alerta']); ?>">
                                                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 py-2 fw-700">Marcar como Resolvido</button>
                                                </form>
<?php endif; ?>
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
