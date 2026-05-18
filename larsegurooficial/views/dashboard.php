<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/view_helpers.php';
require_once __DIR__ . '/../models/Alerta.php';
require_once __DIR__ . '/../models/LeituraSensor.php';
require_once __DIR__ . '/../models/Utente.php';
require_once __DIR__ . '/../models/Utilizador.php';

if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

$pageTitle = 'Dashboard Geral | Lar Seguro';
$activeAdminNav = 'dashboard';
$extraHeadContent = <<<'HTML'
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <!-- Leaflet.js -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        #mapa-utentes { height: 420px; width: 100%; border-radius: 0.5rem; z-index: 0; }
        .leaflet-popup-content strong { display: block; margin-bottom: 4px; }
        .marker-ausente { filter: grayscale(1) opacity(.6); }
    </style>
HTML;

$authUser = auth_user() ?? [];
$staffName = $authUser['nome'] ?? 'Equipa Lar Seguro';
$staffRole = staff_role_label($authUser['funcao'] ?? 'admin');
$dashboardError = null;
$dashboardRefreshedAt = date('H:i:s');

try {
    $totalUtentes = utente_count_all();
    $alertasAtivos = alerta_count_active();
    $alertasCriticos = alerta_count_critical_active();
    $movimentos24h = leitura_sensor_count_movements_last_24_hours();

    $activitySeries = leitura_sensor_movement_series_last_24_hours();
    $recentAlerts = alerta_list_recent_with_utente(6);
    $recentMovements = leitura_sensor_list_recent_movements(6);
    $divisionStats = alerta_count_by_division();
    $levelStats = alerta_count_by_level();
    $utentes = utente_list_with_user();
    $staffCount = utilizador_count_staff();
} catch (Throwable $exception) {
    $dashboardError = 'Nao foi possivel carregar todos os dados do dashboard.';
    $totalUtentes = 0;
    $alertasAtivos = 0;
    $alertasCriticos = 0;
    $movimentos24h = 0;
    $activitySeries = [];
    $recentAlerts = [];
    $recentMovements = [];
    $divisionStats = ['sala' => 0, 'quarto' => 0, 'cozinha' => 0, 'banho' => 0];
    $levelStats = ['critico' => 0, 'medio' => 0, 'baixo' => 0];
    $utentes = [];
    $staffCount = 0;
}

$activityLabels = [];
$activityData = [];
foreach ($activitySeries as $point) {
    $activityLabels[] = $point['hora'];
    $activityData[] = (int) $point['total'];
}
if ($activityLabels === []) {
    $activityLabels = ['Sem registo'];
    $activityData = [0];
}

$utentesByLocalidade = [];
foreach ($utentes as $utente) {
    $localidade = $utente['localidade'] ?: 'Sem localidade';
    $utentesByLocalidade[$localidade] = ($utentesByLocalidade[$localidade] ?? 0) + 1;
}
arsort($utentesByLocalidade);
$topLocalidades = array_slice($utentesByLocalidade, 0, 5, true);
$utentesComAtividade = count(array_filter($utentes, static fn(array $item): bool => !empty($item['ultima_atividade'])));
$alertasResolvidos = count(array_filter($recentAlerts, static fn(array $item): bool => (int) $item['resolvido'] === 1));

require __DIR__ . '/../layuts/admin_layout_start.php';
?>
<?php require __DIR__ . '/../layuts/flash.php'; ?>
<?php if ($dashboardError !== null): ?>
    <div class="container-fluid px-0 pb-4">
        <div class="alert alert-warning shadow-sm mb-0"><?= e($dashboardError); ?></div>
    </div>
<?php endif; ?>
            <div class="topbar">
                <div>
                    <h4 class="fw-800 mb-1">Painel de Controlo</h4>
                    <p class="text-muted small mb-0">Resumo operacional com dados reais de utentes, alertas e sensores.</p>
                    <p class="text-muted smaller mb-0">Atualizacao automatica a cada 10 segundos. Ultima leitura: <?= e($dashboardRefreshedAt); ?></p>
                </div>
                <div class="user-profile">
                    <div class="user-avatar"><?= e(user_initials($staffName)); ?></div>
                    <div class="d-none d-md-block">
                        <p class="mb-0 small fw-bold"><?= e($staffName); ?></p>
                        <p class="mb-0 smaller text-muted"><?= e($staffRole); ?></p>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4 animate-fade-in">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="indicator-card">
                        <div class="indicator-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people"></i></div>
                        <div>
                            <span class="indicator-value"><?= e((string) $totalUtentes); ?></span>
                            <span class="indicator-label">Utentes Registados</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="indicator-card border-warning">
                        <div class="indicator-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-bell"></i></div>
                        <div>
                            <span class="indicator-value"><?= e((string) $alertasAtivos); ?></span>
                            <span class="indicator-label">Alertas Ativos</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="indicator-card border-danger">
                        <div class="indicator-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-triangle"></i></div>
                        <div>
                            <span class="indicator-value"><?= e((string) $alertasCriticos); ?></span>
                            <span class="indicator-label">Alertas Criticos</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="indicator-card border-success">
                        <div class="indicator-icon bg-success bg-opacity-10 text-success"><i class="bi bi-activity"></i></div>
                        <div>
                            <span class="indicator-value"><?= e((string) $movimentos24h); ?></span>
                            <span class="indicator-label">Movimentos nas Ultimas 24h</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4 animate-fade-in" style="animation-delay: 0.1s">
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h6 class="fw-bold mb-0">Atividade das Ultimas 24 Horas</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-container"><canvas id="activityChart"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h6 class="fw-bold mb-0">Alertas por Divisao</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-container"><canvas id="divisionChart"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header pb-0">
                            <h6 class="fw-bold mb-0">Niveis de Alerta</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-container"><canvas id="levelChart"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4 animate-fade-in" style="animation-delay: 0.2s">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-0">Alertas Recentes</h6>
                                <p class="small text-muted mb-0">Ultimas ocorrencias registadas pelo sistema.</p>
                            </div>
                            <a href="<?= e(route('alertas')); ?>" class="btn btn-sm btn-light rounded-pill px-3 fw-bold">Ver Tudo</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-custom m-0">
                                    <thead>
                                        <tr>
                                            <th>Utente</th>
                                            <th>Tipo</th>
                                            <th>Nivel</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php if ($recentAlerts === []): ?>
                                        <tr><td colspan="4" class="text-center text-muted py-4">Ainda nao existem alertas registados.</td></tr>
<?php else: ?>
<?php foreach ($recentAlerts as $alerta): ?>
                                        <tr>
                                            <td><span class="fw-bold"><?= e($alerta['nome_utente']); ?></span></td>
                                            <td class="small"><?= e($alerta['tipo_alerta']); ?></td>
                                            <td><span class="badge-status <?= e(badge_nivel_class($alerta['nivel'])); ?>"><?= e(label_nivel($alerta['nivel'])); ?></span></td>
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

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header">
                            <h6 class="fw-bold mb-0">Ultimos Movimentos</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-custom m-0">
                                    <thead>
                                        <tr>
                                            <th>Dispositivo</th>
                                            <th>Sensor</th>
                                            <th>Hora</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php if ($recentMovements === []): ?>
                                        <tr><td colspan="3" class="text-center text-muted py-4">Ainda nao existem leituras recentes de sensores.</td></tr>
<?php else: ?>
<?php foreach ($recentMovements as $movement): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="small fw-bold">Dispositivo #<?= e((string) ($movement['id_sensor'] ?? '')); ?></span>
                                                    <span class="small text-muted">Utente: <?= e($movement['nome_utente'] ?? 'Sem nome'); ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="small"><?= e($movement['nome_sensor'] ?? 'Sensor'); ?></span>
                                                    <span class="small text-muted">
                                                        <?= e(($movement['tipo_sensor'] ?? '') === 'porta'
                                                            ? 'Evento de porta'
                                                            : label_comodo($movement['ultimo_comodo_movimento'] ?: '')); ?>
                                                    </span>
                                                </div>
                                            </td>
                                            <td><span class="small text-muted"><?= e(time_ago_pt($movement['data_hora'])); ?></span></td>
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

            <div class="row g-4 mb-4 animate-fade-in" style="animation-delay: 0.3s">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-0">Localizacao dos Utentes</h6>
                                <p class="small text-muted mb-0">Marcadores geograficos baseados na morada registada.</p>
                            </div>
                            <span id="mapa-badge" class="badge bg-primary rounded-pill">A carregar...</span>
                        </div>
                        <div class="card-body p-2">
                            <div id="mapa-utentes"></div>
                            <p id="mapa-aviso" class="text-muted small mt-2 mb-0 px-1" style="display:none"></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 animate-fade-in" style="animation-delay: 0.4s">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header pb-0">
                            <h6 class="fw-bold mb-0">Distribuicao por Localidade</h6>
                        </div>
                        <div class="card-body">
<?php if ($topLocalidades === []): ?>
                            <p class="text-muted mb-0">Ainda nao existem utentes com localidade registada.</p>
<?php else: ?>
                            <div class="d-flex flex-column gap-3">
<?php foreach ($topLocalidades as $localidade => $total): ?>
                                <div class="d-flex justify-content-between align-items-center border rounded-pill px-3 py-2 bg-light bg-opacity-50">
                                    <span class="fw-600"><?= e($localidade); ?></span>
                                    <span class="badge bg-primary rounded-pill"><?= e((string) $total); ?> utente<?= $total !== 1 ? 's' : ''; ?></span>
                                </div>
<?php endforeach; ?>
                            </div>
<?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header pb-0">
                            <h6 class="fw-bold mb-0">Resumo Operacional</h6>
                        </div>
                        <div class="card-body d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center border rounded-4 px-3 py-3">
                                <div>
                                    <p class="fw-bold mb-1">Equipa de apoio</p>
                                    <p class="small text-muted mb-0">Numero de utilizadores administrativos e operacionais.</p>
                                </div>
                                <span class="badge bg-primary rounded-pill fs-6"><?= e((string) $staffCount); ?></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center border rounded-4 px-3 py-3">
                                <div>
                                    <p class="fw-bold mb-1">Utentes com atividade recente</p>
                                    <p class="small text-muted mb-0">Baseado na ultima atividade registada na base de dados.</p>
                                </div>
                                <span class="badge bg-success rounded-pill fs-6"><?= e((string) $utentesComAtividade); ?></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center border rounded-4 px-3 py-3">
                                <div>
                                    <p class="fw-bold mb-1">Alertas resolvidos na amostra</p>
                                    <p class="small text-muted mb-0">Numero de alertas resolvidos entre os alertas mais recentes.</p>
                                </div>
                                <span class="badge bg-secondary rounded-pill fs-6"><?= e((string) $alertasResolvidos); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<script>
setTimeout(() => { window.location.reload(); }, 10000);

const activityLabels = <?= json_encode($activityLabels, JSON_UNESCAPED_UNICODE); ?>;
const activityData = <?= json_encode($activityData, JSON_UNESCAPED_UNICODE); ?>;
const divisionData = <?= json_encode([
    (int) ($divisionStats['sala'] ?? 0),
    (int) ($divisionStats['quarto'] ?? 0),
    (int) ($divisionStats['cozinha'] ?? 0),
    (int) ($divisionStats['banho'] ?? 0),
], JSON_UNESCAPED_UNICODE); ?>;
const levelData = <?= json_encode([
    (int) ($levelStats['critico'] ?? 0),
    (int) ($levelStats['medio'] ?? 0),
    (int) ($levelStats['baixo'] ?? 0),
], JSON_UNESCAPED_UNICODE); ?>;

new Chart(document.getElementById('activityChart'), {
    type: 'line',
    data: {
        labels: activityLabels,
        datasets: [{
            label: 'Movimentos',
            data: activityData,
            borderColor: '#4361ee',
            backgroundColor: 'rgba(67, 97, 238, 0.12)',
            fill: true,
            tension: 0.35,
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});

new Chart(document.getElementById('divisionChart'), {
    type: 'bar',
    data: {
        labels: ['Sala', 'Quarto', 'Cozinha', 'Banho'],
        datasets: [{
            data: divisionData,
            backgroundColor: ['#4361ee', '#4cc9f0', '#4ade80', '#f59e0b'],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } },
            x: { grid: { display: false } }
        }
    }
});

new Chart(document.getElementById('levelChart'), {
    type: 'doughnut',
    data: {
        labels: ['Critico', 'Medio', 'Baixo'],
        datasets: [{
            data: levelData,
            backgroundColor: ['#ef4444', '#f59e0b', '#4ade80'],
            borderWidth: 0,
            hoverOffset: 10
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 12, font: { size: 10, weight: 'bold' } }
            }
        },
        cutout: '68%'
    }
});
</script>

<script>
// ── Mapa Leaflet (bloco isolado para nao interferir com Chart.js) ─────────────
(function () {
    if (typeof L === 'undefined') {
        var b = document.getElementById('mapa-badge');
        if (b) { b.textContent = 'Mapa indisponivel'; b.className = 'badge bg-warning rounded-pill'; }
        return;
    }

    var map = L.map('mapa-utentes', { scrollWheelZoom: false }).setView([39.5696, -8.0372], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 18,
    }).addTo(map);

    var iconEmCasa = L.icon({
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34],
    });
    var iconAusente = L.icon({
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34],
        className: 'marker-ausente',
    });

    var badge = document.getElementById('mapa-badge');
    var aviso = document.getElementById('mapa-aviso');
    var apiUrl = <?= json_encode(app_base_url() . '/api/utentes_mapa.php'); ?>;

    fetch(apiUrl)
        .then(function (r) { return r.ok ? r.json() : Promise.reject(r.status); })
        .then(function (data) {
            var markers = data.markers || [];
            badge.textContent = markers.length + ' utente' + (markers.length !== 1 ? 's' : '') + ' no mapa';
            badge.className = 'badge rounded-pill ' + (markers.length > 0 ? 'bg-success' : 'bg-secondary');

            if (markers.length === 0) {
                aviso.textContent = 'Nenhum utente com morada geocodificada. Sera processado automaticamente.';
                aviso.style.display = '';
                return;
            }

            var group = L.featureGroup();
            markers.forEach(function (u) {
                var icon   = u.status === 'em_casa' ? iconEmCasa : iconAusente;
                var status = u.status === 'em_casa'
                    ? '<span style="color:#16a34a">&#9679; Em casa</span>'
                    : '<span style="color:#6b7280">&#9679; Ausente</span>';
                var popup =
                    '<strong>' + u.nome + '</strong>' +
                    (u.localidade ? '<span style="display:block;font-size:.85em;color:#6b7280">' + u.localidade + '</span>' : '') +
                    '<hr style="margin:4px 0">' + status +
                    (u.condicao ? '<br><small>' + u.condicao + '</small>' : '');
                L.marker([u.lat, u.lng], { icon: icon, title: u.nome }).bindPopup(popup).addTo(group);
            });
            group.addTo(map);
            map.fitBounds(group.getBounds().pad(0.2));
        })
        .catch(function () {
            badge.textContent = 'Erro ao carregar';
            badge.className = 'badge bg-danger rounded-pill';
        });
}());
</script>
<?php require __DIR__ . '/../layuts/admin_layout_end.php'; ?>
