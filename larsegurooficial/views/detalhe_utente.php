<?php
require_once __DIR__ . '/../models/Alerta.php';
require_once __DIR__ . '/../models/HistoricoAtividade.php';
require_once __DIR__ . '/../models/Sensor.php';
require_once __DIR__ . '/../models/TempoComodoUtente.php';
require_once __DIR__ . '/../models/Utente.php';

$pageTitle = 'Detalhes do Utente | Lar Seguro';
$activeAdminNav = 'utentes';
$idUtente = (int) ($_GET['id'] ?? 0);
$errorMessage = null;

try {
    $utente = $idUtente > 0 ? utente_find_detailed_by_id($idUtente) : null;

    if ($utente === null) {
        $errorMessage = 'Utente nao encontrado.';
        $tempos = [];
        $historico = [];
        $alertas = [];
        $sensoresAtivos = 0;
    } else {
        $tempos = tempo_comodo_utente_list_by_utente($idUtente);
        $historico = historico_atividade_list_recent_by_utente($idUtente, 8);
        $alertas = alerta_list_by_utente($idUtente);
        $sensoresAtivos = sensor_count_active_by_utente($idUtente);
    }
} catch (Throwable $exception) {
    $utente = null;
    $tempos = [];
    $historico = [];
    $alertas = [];
    $sensoresAtivos = 0;
    $errorMessage = 'Nao foi possivel carregar os detalhes do utente.';
}

require __DIR__ . '/../layuts/admin_layout_start.php';
?>
<?php require __DIR__ . '/../layuts/flash.php'; ?>
<?php if ($errorMessage !== null): ?>
    <div class="alert alert-warning shadow-sm mb-4"><?= e($errorMessage); ?></div>
<?php endif; ?>

<?php if ($utente !== null): ?>
            <div class="topbar">
                <div class="d-flex align-items-center gap-3">
                    <a href="<?= e(route('utentes.list')); ?>" class="btn btn-light rounded-circle p-2 shadow-sm"><i class="bi bi-arrow-left"></i></a>
                    <div>
                        <h4 class="fw-800 mb-0">Perfil do Utente</h4>
                        <p class="text-muted small mb-0">Gestao detalhada e parametros de seguranca.</p>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4 animate-fade-in">
                <div class="col-12">
                    <div class="card border-0 bg-white shadow-sm overflow-hidden">
                        <div class="card-body p-4 p-lg-5">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <div class="user-avatar avatar-soft avatar-soft-lg"><?= e(user_initials($utente['nome'])); ?></div>
                                </div>
                                <div class="col">
                                    <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
                                        <h2 class="fw-800 m-0"><?= e($utente['nome']); ?></h2>
                                        <span class="badge-status <?= e(presence_badge_class($utente['status_presenca'])); ?>">Estado: <?= e(presence_label($utente['status_presenca'])); ?></span>
                                    </div>
                                    <p class="text-muted mb-4"><i class="bi bi-geo-alt me-1"></i> <?= e($utente['rua'] . ', ' . ($utente['numero_porta'] ?: 's/n') . ' - ' . $utente['localidade']); ?></p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="<?= e(route('utente.edit') . '?id=' . (int) $utente['id_utente']); ?>" class="btn btn-primary rounded-pill px-4"><i class="bi bi-pencil-square me-2"></i>Editar Dados</a>
<?php if (($utente['status_presenca'] ?? '') === 'fora_de_casa'): ?>
                                        <form action="<?= e(route('utente.resume')); ?>" method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="resume">
                                            <input type="hidden" name="id_utente" value="<?= e((string) $utente['id_utente']); ?>">
                                            <button type="submit" class="btn btn-outline-success rounded-pill px-4"><i class="bi bi-play-circle me-2"></i>Reativar Monitorizacao</button>
                                        </form>
<?php else: ?>
                                        <form action="<?= e(route('utente.suspend')); ?>" method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="suspend">
                                            <input type="hidden" name="id_utente" value="<?= e((string) $utente['id_utente']); ?>">
                                            <button type="submit" class="btn btn-outline-danger rounded-pill px-4"><i class="bi bi-pause-circle me-2"></i>Suspender Monitorizacao</button>
                                        </form>
<?php endif; ?>
                                        <form action="<?= e(route('utente.delete')); ?>" method="POST" class="d-inline" onsubmit="return confirm('Tem a certeza que quer remover este utente e os respetivos registos?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id_utente" value="<?= e((string) $utente['id_utente']); ?>">
                                            <button type="submit" class="btn btn-outline-danger rounded-pill px-4"><i class="bi bi-trash me-2"></i>Remover Utente</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4 animate-fade-in" style="animation-delay: 0.1s">
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h5 class="fw-bold m-0">Dados Pessoais</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-column gap-3">
                                <div class="info-block"><span class="info-label">Idade</span><span class="info-value"><?= e(($utente['idade'] ?? 'Sem registo') . ((int) ($utente['idade'] ?? 0) > 0 ? ' anos' : '')); ?></span></div>
                                <div class="info-block"><span class="info-label">Condicao</span><span class="info-value"><?= e(label_condicao($utente['condicao'])); ?></span></div>
                                <div class="info-block"><span class="info-label">Contacto de Emergencia</span><span class="info-value"><?= e($utente['contacto_emergencia'] ?: 'Sem contacto'); ?></span></div>
                                <div class="info-block"><span class="info-label">E-mail Registado</span><span class="info-value"><?= e($utente['email']); ?></span></div>
                                <div class="info-block"><span class="info-label">Sensores Ativos</span><span class="info-value"><?= e((string) $sensoresAtivos); ?></span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0 d-flex justify-content-between">
                            <h5 class="fw-bold m-0">Parametros de Seguranca</h5>
                            <span class="small text-muted fw-bold text-uppercase letter-spacing-1">Tempo de Inatividade</span>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
<?php if ($tempos === []): ?>
                                <div class="col-12"><p class="text-muted mb-0">Ainda nao existem parametros de seguranca configurados.</p></div>
<?php else: ?>
<?php foreach ($tempos as $tempo): ?>
                                <div class="col-sm-6 col-md-3">
                                    <div class="p-3 bg-light rounded-4 text-center border">
                                        <i class="bi bi-shield-check fs-3 text-primary mb-2 d-block"></i>
                                        <span class="info-label"><?= e(label_comodo($tempo['comodo'])); ?></span>
                                        <span class="fw-800 fs-4"><?= e((string) $tempo['tempo_maximo_minutos']); ?></span><span class="small text-muted ms-1">min</span>
                                    </div>
                                </div>
<?php endforeach; ?>
<?php endif; ?>
                            </div>
                            <div class="mt-4 bg-primary bg-opacity-10 p-3 rounded-4 d-flex align-items-center gap-3 border border-primary border-opacity-10">
                                <i class="bi bi-info-circle-fill text-primary fs-4"></i>
                                <p class="small mb-0 text-dark fw-500">O sistema dispara um alerta quando nao existe movimento dentro dos limites definidos acima.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 animate-fade-in" style="animation-delay: 0.2s">
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h5 class="fw-bold m-0">Historico de Atividade</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-custom m-0">
                                    <thead>
                                        <tr>
                                            <th>Descricao</th>
                                            <th>Hora</th>
                                            <th>Quando</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php if ($historico === []): ?>
                                        <tr><td colspan="3" class="text-center text-muted py-4">Sem historico recente.</td></tr>
<?php else: ?>
<?php foreach ($historico as $item): ?>
                                        <tr>
                                            <td class="small fw-600"><?= e($item['descricao']); ?></td>
                                            <td class="small text-muted"><?= e((new DateTimeImmutable($item['data_hora']))->format('H:i')); ?></td>
                                            <td class="small"><?= e(time_ago_pt($item['data_hora'])); ?></td>
                                        </tr>
<?php endforeach; ?>
<?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h5 class="fw-bold m-0">Historico de Alertas</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-custom m-0">
                                    <thead>
                                        <tr>
                                            <th>Alerta</th>
                                            <th>Nivel</th>
                                            <th>Data</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php if ($alertas === []): ?>
                                        <tr><td colspan="4" class="text-center text-muted py-4">Sem alertas registados.</td></tr>
<?php else: ?>
<?php foreach ($alertas as $alerta): ?>
                                        <tr>
                                            <td class="small fw-600"><?= e($alerta['tipo_alerta']); ?></td>
                                            <td><span class="badge-status <?= e(badge_nivel_class($alerta['nivel'])); ?>"><?= e(label_nivel($alerta['nivel'])); ?></span></td>
                                            <td class="small text-muted"><?= e(format_datetime_pt($alerta['data_hora'])); ?></td>
                                            <td><span class="badge <?= e(status_alerta_class($alerta['resolvido'])); ?> rounded-pill px-2 py-1 small"><?= e(status_alerta_label($alerta['resolvido'])); ?></span></td>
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
<?php endif; ?>
<?php require __DIR__ . '/../layuts/admin_layout_end.php'; ?>
