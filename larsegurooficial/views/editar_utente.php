<?php
require_once __DIR__ . '/../models/TempoComodoUtente.php';
require_once __DIR__ . '/../models/Utente.php';

$pageTitle = 'Editar Dados do Utente | Lar Seguro';
$activeAdminNav = 'utentes';
$idUtente = (int) ($_GET['id'] ?? 0);
$errorMessage = null;

try {
    $utente = $idUtente > 0 ? utente_find_detailed_by_id($idUtente) : null;

    if ($utente !== null) {
        $temposRows = tempo_comodo_utente_list_by_utente($idUtente);
        $tempos = ['sala' => 60, 'quarto' => 120, 'cozinha' => 30, 'banho' => 15];
        foreach ($temposRows as $tempo) {
            $tempos[$tempo['comodo']] = (int) $tempo['tempo_maximo_minutos'];
        }
    } else {
        $tempos = ['sala' => 60, 'quarto' => 120, 'cozinha' => 30, 'banho' => 15];
        $errorMessage = 'Utente nao encontrado.';
    }
} catch (Throwable $exception) {
    $utente = null;
    $tempos = ['sala' => 60, 'quarto' => 120, 'cozinha' => 30, 'banho' => 15];
    $errorMessage = 'Nao foi possivel carregar os dados do utente.';
}

require __DIR__ . '/../layuts/admin_layout_start.php';
?>
<?php require __DIR__ . '/../layuts/flash.php'; ?>
<?php if ($errorMessage !== null): ?>
    <div class="alert alert-warning shadow-sm mb-4"><?= e($errorMessage); ?></div>
<?php endif; ?>
            <div class="topbar">
                <div class="d-flex align-items-center gap-3">
                    <a href="<?= e(route('utentes.list')); ?>" class="btn btn-light rounded-circle p-2 shadow-sm"><i class="bi bi-arrow-left"></i></a>
                    <div>
                        <h4 class="fw-800 mb-0">Editar Utente</h4>
                        <p class="text-muted small mb-0">Atualize as informacoes principais e os tempos de seguranca.</p>
                    </div>
                </div>
            </div>

<?php if ($utente !== null): ?>
            <div class="row justify-content-center animate-fade-in">
                <div class="col-12 col-xl-10">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-lg-5">
                            <form action="<?= e(route('utente.update')); ?>" method="POST" class="needs-validation" novalidate>
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id_utente" value="<?= e((string) $utente['id_utente']); ?>">
                                <input type="hidden" name="id_utilizador" value="<?= e((string) $utente['id_utilizador']); ?>">

                                <div class="section-title">
                                    <i class="bi bi-person-lines-fill"></i> Identificacao do Utente
                                </div>
                                <div class="row g-4">
                                    <div class="col-md-8">
                                        <label for="nome" class="form-label">Nome Completo</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" class="form-control" id="nome" name="nome" value="<?= e($utente['nome']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="idade" class="form-label">Idade</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                            <input type="number" class="form-control" id="idade" name="idade" value="<?= e((string) ($utente['idade'] ?? '')); ?>" required min="1">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">E-mail de Contacto</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                            <input type="email" class="form-control" id="email" name="email" value="<?= e($utente['email']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="contacto_pessoal" class="form-label">Contacto Pessoal</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                            <input type="tel" class="form-control" id="contacto_pessoal" name="contacto_pessoal" value="<?= e($utente['telefone'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="contacto_emergencia" class="form-label">Contacto de Emergencia</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-telephone-outbound"></i></span>
                                            <input type="tel" class="form-control" id="contacto_emergencia" name="contacto_emergencia" value="<?= e($utente['contacto_emergencia'] ?? ''); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="genero" class="form-label">Genero</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-gender-ambiguous"></i></span>
                                            <select class="form-select" id="genero" name="genero">
                                                <option value="feminino"<?= ($utente['genero'] ?? '') === 'feminino' ? ' selected' : ''; ?>>Feminino</option>
                                                <option value="masculino"<?= ($utente['genero'] ?? '') === 'masculino' ? ' selected' : ''; ?>>Masculino</option>
                                                <option value="outro"<?= ($utente['genero'] ?? '') === 'outro' ? ' selected' : ''; ?>>Outro</option>
                                                <option value="nao_indicar"<?= ($utente['genero'] ?? '') === 'nao_indicar' ? ' selected' : ''; ?>>Prefiro nao indicar</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="section-title mt-5">
                                    <i class="bi bi-geo-alt-fill"></i> Localizacao e Saude
                                </div>
                                <div class="row g-4">
                                    <div class="col-md-8">
                                        <label for="rua" class="form-label">Rua</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-signpost-2"></i></span>
                                            <input type="text" class="form-control" id="rua" name="rua" value="<?= e($utente['rua']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="numero_porta" class="form-label">Numero</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                            <input type="text" class="form-control" id="numero_porta" name="numero_porta" value="<?= e($utente['numero_porta'] ?? ''); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="andar" class="form-label">Andar</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-building"></i></span>
                                            <input type="text" class="form-control" id="andar" name="andar" value="<?= e($utente['andar'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="codigo_postal" class="form-label">Codigo Postal</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-mailbox"></i></span>
                                            <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" value="<?= e($utente['codigo_postal']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <label for="localidade" class="form-label">Localidade</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-geo"></i></span>
                                            <input type="text" class="form-control" id="localidade" name="localidade" value="<?= e($utente['localidade']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="debilidade" class="form-label">Condicao Medica / Debilidade</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-activity"></i></span>
                                            <select class="form-select" id="debilidade" name="debilidade" required>
                                                <option value="sem_condicao"<?= ($utente['condicao'] ?? '') === 'sem_condicao' ? ' selected' : ''; ?>>Sem condicao especifica</option>
                                                <option value="alzheimer_leve"<?= ($utente['condicao'] ?? '') === 'alzheimer_leve' ? ' selected' : ''; ?>>Alzheimer leve</option>
                                                <option value="mobilidade_reduzida"<?= ($utente['condicao'] ?? '') === 'mobilidade_reduzida' ? ' selected' : ''; ?>>Mobilidade reduzida</option>
                                                <option value="diabetes_tipo_2"<?= ($utente['condicao'] ?? '') === 'diabetes_tipo_2' ? ' selected' : ''; ?>>Diabetes Tipo 2</option>
                                                <option value="risco_queda"<?= ($utente['condicao'] ?? '') === 'risco_queda' ? ' selected' : ''; ?>>Risco de queda</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="section-title mt-5">
                                    <i class="bi bi-broadcast-pin"></i> Parametros de Seguranca
                                </div>
                                <div class="row g-4">
                                    <div class="col-6 col-md-3 text-center">
                                        <label for="tempo_sala" class="form-label d-block mb-2">Sala</label>
                                        <input type="number" class="form-control text-center fw-bold bg-light" id="tempo_sala" name="tempo_sala" value="<?= e((string) $tempos['sala']); ?>" required min="1">
                                    </div>
                                    <div class="col-6 col-md-3 text-center">
                                        <label for="tempo_quarto" class="form-label d-block mb-2">Quarto</label>
                                        <input type="number" class="form-control text-center fw-bold bg-light" id="tempo_quarto" name="tempo_quarto" value="<?= e((string) $tempos['quarto']); ?>" required min="1">
                                    </div>
                                    <div class="col-6 col-md-3 text-center">
                                        <label for="tempo_cozinha" class="form-label d-block mb-2">Cozinha</label>
                                        <input type="number" class="form-control text-center fw-bold bg-light" id="tempo_cozinha" name="tempo_cozinha" value="<?= e((string) $tempos['cozinha']); ?>" required min="1">
                                    </div>
                                    <div class="col-6 col-md-3 text-center">
                                        <label for="tempo_casa_banho" class="form-label d-block mb-2">Banho</label>
                                        <input type="number" class="form-control text-center fw-bold bg-light" id="tempo_casa_banho" name="tempo_casa_banho" value="<?= e((string) $tempos['banho']); ?>" required min="1">
                                    </div>
                                </div>

                                <div class="row mt-5 pt-4 border-top">
                                    <div class="col-md-6 mb-2">
                                        <a href="<?= e(route('utente.detail') . '?id=' . (int) $utente['id_utente']); ?>" class="btn btn-light rounded-pill px-5 w-100 fw-bold py-3 text-muted">Cancelar</a>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="submit" class="btn btn-primary rounded-pill px-5 w-100 fw-bold py-3">
                                            <i class="bi bi-check-circle me-2"></i> Gravar Alteracoes
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                (function () {
                    'use strict'
                    var forms = document.querySelectorAll('.needs-validation')
                    Array.prototype.slice.call(forms).forEach(function (form) {
                        form.addEventListener('submit', function (event) {
                            if (!form.checkValidity()) {
                                event.preventDefault()
                                event.stopPropagation()
                            }
                            form.classList.add('was-validated')
                        }, false)
                    })
                })()
            </script>
<?php endif; ?>
<?php require __DIR__ . '/../layuts/admin_layout_end.php'; ?>
