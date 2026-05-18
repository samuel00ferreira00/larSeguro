<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/view_helpers.php';
require_once __DIR__ . '/../models/Alerta.php';
require_once __DIR__ . '/../models/HistoricoAtividade.php';
require_once __DIR__ . '/../models/Sensor.php';
require_once __DIR__ . '/../models/TempoComodoUtente.php';
require_once __DIR__ . '/../models/Utente.php';

$pageTitle = 'Painel do Utente | Lar Seguro';
$bodyClass = 'dashboard-body';
$requireAuth = true;
$allowedRoles = ['utente'];

$authUser = auth_user() ?? [];
$userName = $authUser['nome'] ?? 'Utente';
$errorMessage = null;

try {
    $utente = utente_find_detailed_by_user_id((int) ($authUser['id_utilizador'] ?? 0));

    if ($utente === null) {
        throw new RuntimeException('Utente nao encontrado.');
    }

    $activeAlerts = alerta_count_active_by_utente((int) $utente['id_utente']);
    $activeSensors = sensor_count_active_by_utente((int) $utente['id_utente']);
    $safetyTimes = tempo_comodo_utente_list_by_utente((int) $utente['id_utente']);
    $history = historico_atividade_list_recent_by_utente((int) $utente['id_utente'], 5);
    $lastResolvedAlert = alerta_latest_resolved_by_utente((int) $utente['id_utente']);
} catch (Throwable $exception) {
    $errorMessage = 'Nao foi possivel carregar o seu painel neste momento.';
    $utente = [
        'nome' => $userName,
        'contacto_emergencia' => '',
        'telefone' => '',
        'condicao' => '',
        'ultima_atividade' => null,
        'ultimo_comodo_movimento' => '',
        'ultima_atualizacao_presenca' => null,
    ];
    $activeAlerts = 0;
    $activeSensors = 0;
    $safetyTimes = [];
    $history = [];
    $lastResolvedAlert = null;
}

$contactNumbers = array_values(array_filter([
    ['label' => 'Contacto de emergencia', 'number' => $utente['contacto_emergencia'] ?? '', 'color' => ''],
    ['label' => 'Telefone pessoal', 'number' => $utente['telefone'] ?? '', 'color' => 'background:#16a34a;'],
], static fn(array $item): bool => $item['number'] !== ''));

$reminders = [
    [
        'title' => 'Ultima atividade',
        'text' => !empty($utente['ultima_atividade'])
            ? 'Registo mais recente ' . time_ago_pt($utente['ultima_atividade']) . ' em ' . label_comodo($utente['ultimo_comodo_movimento']) . '.'
            : 'Ainda nao existem leituras de atividade registadas.',
        'icon' => 'bi bi-clock-history',
        'class' => 'bg-primary bg-opacity-10 text-primary',
    ],
    [
        'title' => 'Sensores ativos',
        'text' => $activeSensors > 0
            ? 'Existem ' . $activeSensors . ' sensores ativos a acompanhar o seu lar.'
            : 'Ainda nao existem sensores ativos associados ao seu perfil.',
        'icon' => 'bi bi-shield-fill-check',
        'class' => 'bg-success bg-opacity-10 text-success',
    ],
    [
        'title' => 'Estado dos alertas',
        'text' => $activeAlerts > 0
            ? 'Tem ' . $activeAlerts . ' alerta(s) ativo(s) a ser acompanhado(s) pela equipa.'
            : 'Nao existem alertas ativos neste momento.',
        'icon' => 'bi bi-bell-fill',
        'class' => 'bg-warning bg-opacity-10 text-warning',
    ],
];

require __DIR__ . '/../layuts/page_start.php';
?>
<?php require __DIR__ . '/../layuts/flash.php'; ?>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <a class="navbar-brand m-0" href="<?= e(route('home')); ?>">
                    <i class="bi bi-shield-check"></i>
                    <span>Lar Seguro</span>
                </a>
            </div>
            <nav class="sidebar-menu">
                <a href="<?= e(route('utente.panel')); ?>" class="nav-link-custom active">
                    <i class="bi bi-house-heart-fill"></i>
                    <span>Meu Painel</span>
                </a>
                <a href="#atividade" class="nav-link-custom">
                    <i class="bi bi-activity"></i>
                    <span>Atividade</span>
                </a>
                <a href="#seguranca" class="nav-link-custom">
                    <i class="bi bi-shield-fill-check"></i>
                    <span>Seguranca</span>
                </a>
                <a href="#contactos" class="nav-link-custom">
                    <i class="bi bi-telephone-fill"></i>
                    <span>Contactos</span>
                </a>
                <div class="mt-5 pt-5 border-top mx-3">
                    <a href="<?= e(route('auth.logout')); ?>" class="nav-link-custom text-danger">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Terminar Sessao</span>
                    </a>
                </div>
            </nav>
        </aside>

        <main class="main-content">
<?php if ($errorMessage !== null): ?>
            <div class="alert alert-warning shadow-sm mb-4"><?= e($errorMessage); ?></div>
<?php endif; ?>
            <div class="topbar">
                <div>
                    <h4 class="fw-800 mb-1">Bem-vindo, <?= e($utente['nome'] ?? $userName); ?></h4>
                    <p class="text-muted small mb-0">
                        <?= e($activeAlerts > 0 ? 'Existem alertas ativos a ser acompanhados pela equipa.' : 'A sua monitorizacao esta ativa e sem ocorrencias criticas neste momento.'); ?>
                    </p>
                </div>
                <div class="user-profile">
                    <div class="user-avatar"><?= e(user_initials($utente['nome'] ?? $userName)); ?></div>
                    <div class="d-none d-md-block">
                        <p class="mb-0 small fw-bold"><?= e($utente['nome'] ?? $userName); ?></p>
                        <p class="mb-0 smaller text-muted">Utente</p>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4 animate-fade-in">
                <div class="col-xl-8">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden">
                        <div class="card-body p-4 p-lg-5">
                            <div class="row align-items-center g-4">
                                <div class="col-lg-8">
                                    <span class="badge <?= $activeAlerts > 0 ? 'bg-warning bg-opacity-10 text-warning' : 'bg-success bg-opacity-10 text-success'; ?> rounded-pill px-3 py-2 fw-bold mb-3">
                                        <i class="bi bi-heart-pulse-fill me-2"></i>Estado Atual: <?= e($activeAlerts > 0 ? 'Em observacao' : 'Seguro'); ?>
                                    </span>
                                    <h1 class="h2 fw-800 mb-3">O sistema continua a acompanhar o seu lar.</h1>
                                    <p class="text-muted mb-4">
                                        <?= e(!empty($utente['ultima_atividade'])
                                            ? 'A ultima atividade foi registada ' . time_ago_pt($utente['ultima_atividade']) . ' em ' . label_comodo($utente['ultimo_comodo_movimento']) . '.'
                                            : 'Ainda nao existem leituras recentes, mas a monitorizacao continua preparada para o acompanhar.'); ?>
                                    </p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="#seguranca" class="btn btn-primary">Ver Seguranca <i class="bi bi-arrow-right ms-2"></i></a>
                                        <a href="#contactos" class="btn btn-light rounded-pill px-4 fw-bold">Contactos de Apoio</a>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="utente-highlight-card">
                                        <div class="utente-highlight-icon"><i class="bi bi-clock-history"></i></div>
                                        <span class="info-label">Ultima atividade</span>
                                        <h3 class="fw-800 mb-1"><?= e(time_ago_pt($utente['ultima_atividade'])); ?></h3>
                                        <p class="small text-muted mb-0">
                                            <?= e(!empty($utente['ultima_atividade'])
                                                ? 'Movimento detetado em ' . label_comodo($utente['ultimo_comodo_movimento']) . ' a ' . (new DateTimeImmutable($utente['ultima_atividade']))->format('H:i') . '.'
                                                : 'Sem atividade registada ate ao momento.'); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="row g-4 h-100">
                        <div class="col-sm-6 col-xl-12">
                            <div class="indicator-card h-100">
                                <div class="indicator-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-bell"></i></div>
                                <div>
                                    <span class="indicator-value"><?= e((string) $activeAlerts); ?></span>
                                    <span class="indicator-label">Alertas Ativos</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-12">
                            <div class="indicator-card h-100 border-success">
                                <div class="indicator-icon bg-success bg-opacity-10 text-success"><i class="bi bi-person-check-fill"></i></div>
                                <div>
                                    <span class="indicator-value"><?= e((string) count($contactNumbers)); ?></span>
                                    <span class="indicator-label">Contactos Disponiveis</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="atividade" class="row g-4 mb-4 animate-fade-in" style="animation-delay: 0.1s">
                <div class="col-lg-7">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h5 class="fw-bold m-0">Resumo de Atividade</h5>
                        </div>
                        <div class="card-body">
                            <div class="utente-timeline">
<?php if ($history === []): ?>
                                <div class="utente-timeline-item">
                                    <div class="utente-timeline-dot bg-secondary"></div>
                                    <div>
                                        <p class="fw-bold mb-1">Sem historico recente</p>
                                        <p class="small text-muted mb-0">Assim que existirem novos registos, eles aparecem aqui.</p>
                                    </div>
                                    <span class="small text-muted">--:--</span>
                                </div>
<?php else: ?>
<?php foreach ($history as $item): ?>
                                <div class="utente-timeline-item">
                                    <div class="utente-timeline-dot bg-success"></div>
                                    <div>
                                        <p class="fw-bold mb-1"><?= e(label_comodo($utente['ultimo_comodo_movimento'])); ?></p>
                                        <p class="small text-muted mb-0"><?= e($item['descricao']); ?></p>
                                    </div>
                                    <span class="small text-muted"><?= e((new DateTimeImmutable($item['data_hora']))->format('H:i')); ?></span>
                                </div>
<?php endforeach; ?>
<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h5 class="fw-bold m-0">Resumo de Monitorizacao</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-column gap-3">
<?php foreach ($reminders as $reminder): ?>
                                <div class="reminder-card">
                                    <div class="reminder-icon <?= e($reminder['class']); ?>">
                                        <i class="<?= e($reminder['icon']); ?>"></i>
                                    </div>
                                    <div>
                                        <p class="fw-bold mb-1"><?= e($reminder['title']); ?></p>
                                        <p class="small text-muted mb-0"><?= e($reminder['text']); ?></p>
                                    </div>
                                </div>
<?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="seguranca" class="row g-4 mb-4 animate-fade-in" style="animation-delay: 0.2s">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h5 class="fw-bold m-0">Tempos de Seguranca por Divisao</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
<?php if ($safetyTimes === []): ?>
                                <div class="col-12">
                                    <p class="text-muted mb-0">Ainda nao foram configurados tempos de seguranca para este utente.</p>
                                </div>
<?php else: ?>
<?php foreach ($safetyTimes as $tempo): ?>
                                <div class="col-sm-6 col-xl-3">
                                    <div class="safety-room-card">
                                        <i class="bi bi-shield-check room-icon"></i>
                                        <span class="info-label"><?= e(label_comodo($tempo['comodo'])); ?></span>
                                        <span class="room-time"><?= e((string) $tempo['tempo_maximo_minutos']); ?> min</span>
                                        <p class="small text-muted mb-0">Limite configurado para alertar a equipa se nao existir atividade nesse periodo.</p>
                                    </div>
                                </div>
<?php endforeach; ?>
<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="contactos" class="row g-4 animate-fade-in" style="animation-delay: 0.3s">
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h5 class="fw-bold m-0">Contactos Disponiveis</h5>
                        </div>
                        <div class="card-body">
<?php if ($contactNumbers === []): ?>
                            <p class="text-muted mb-0">Ainda nao existem contactos registados para apresentar aqui.</p>
<?php else: ?>
                            <div class="d-flex flex-column gap-3">
<?php foreach ($contactNumbers as $contact): ?>
                                <div class="contact-card">
                                    <div class="user-avatar"<?= $contact['color'] !== '' ? ' style="' . e($contact['color']) . '"' : ''; ?>><?= e(user_initials($contact['label'])); ?></div>
                                    <div class="flex-grow-1">
                                        <p class="fw-bold mb-1"><?= e($contact['label']); ?></p>
                                        <p class="small text-muted mb-0"><?= e($contact['number']); ?></p>
                                    </div>
                                    <a href="tel:<?= e($contact['number']); ?>" class="btn btn-light rounded-pill px-3 fw-bold">Ligar</a>
                                </div>
<?php endforeach; ?>
                            </div>
<?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h5 class="fw-bold m-0">Historico do Sistema</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-column gap-3">
                                <div class="history-card">
                                    <div class="history-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle-fill"></i></div>
                                    <div>
                                        <p class="fw-bold mb-1">Monitorizacao ativa</p>
                                        <p class="small text-muted mb-0">Ultima atualizacao registada <?= e(time_ago_pt($utente['ultima_atualizacao_presenca'] ?? null)); ?>.</p>
                                    </div>
                                </div>
                                <div class="history-card">
                                    <div class="history-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-shield-fill-check"></i></div>
                                    <div>
                                        <p class="fw-bold mb-1">Configuracao atual</p>
                                        <p class="small text-muted mb-0">Condicao monitorizada: <?= e(label_condicao($utente['condicao'] ?? '')); ?>.</p>
                                    </div>
                                </div>
                                <div class="history-card">
                                    <div class="history-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-bell-fill"></i></div>
                                    <div>
                                        <p class="fw-bold mb-1">Ultimo alerta resolvido</p>
                                        <p class="small text-muted mb-0">
                                            <?= e($lastResolvedAlert !== null
                                                ? $lastResolvedAlert['tipo_alerta'] . ' em ' . format_datetime_pt($lastResolvedAlert['data_hora'])
                                                : 'Nao existem alertas resolvidos registados para si.'); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
<?php require __DIR__ . '/../layuts/page_end.php'; ?>
