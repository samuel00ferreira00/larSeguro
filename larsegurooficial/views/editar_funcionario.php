<?php
require_once __DIR__ . '/../models/Utilizador.php';

$pageTitle = 'Editar Funcionario | Lar Seguro';
$activeAdminNav = 'funcionarios';
$idUtilizador = (int) ($_GET['id'] ?? 0);
$errorMessage = null;

try {
    $funcionario = $idUtilizador > 0 ? utilizador_find_staff_by_id($idUtilizador) : null;

    if ($funcionario === null) {
        $errorMessage = 'Funcionario nao encontrado.';
    }
} catch (Throwable $exception) {
    $funcionario = null;
    $errorMessage = 'Nao foi possivel carregar os dados do funcionario.';
}

require __DIR__ . '/../layuts/admin_layout_start.php';
?>
<?php require __DIR__ . '/../layuts/flash.php'; ?>
<?php if ($errorMessage !== null): ?>
    <div class="alert alert-warning shadow-sm mb-4"><?= e($errorMessage); ?></div>
<?php endif; ?>
            <div class="topbar">
                <div class="d-flex align-items-center gap-3">
                    <a href="<?= e(route('funcionarios.list')); ?>" class="btn btn-light rounded-circle p-2 shadow-sm"><i class="bi bi-arrow-left"></i></a>
                    <div>
                        <h4 class="fw-800 mb-0">Editar Funcionario</h4>
                        <p class="text-muted small mb-0">Atualize os dados profissionais e de acesso.</p>
                    </div>
                </div>
            </div>

<?php if ($funcionario !== null): ?>
            <div class="row justify-content-center animate-fade-in">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-lg-5">
                            <form action="<?= e(route('funcionario.update')); ?>" method="POST" class="needs-validation" novalidate>
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id_utilizador" value="<?= e((string) $funcionario['id_utilizador']); ?>">

                                <div class="mb-4">
                                    <label for="nome" class="form-label">Nome Completo</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text" class="form-control" id="nome" name="nome" value="<?= e($funcionario['nome']); ?>" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="email" class="form-label">E-mail Profissional</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope-at"></i></span>
                                        <input type="email" class="form-control" id="email" name="email" value="<?= e($funcionario['email']); ?>" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="telefone" class="form-label">Telefone</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                        <input type="tel" class="form-control" id="telefone" name="telefone" value="<?= e($funcionario['telefone'] ?? ''); ?>" placeholder="+351 --- --- ---">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="cargo" class="form-label">Cargo ou Funcao</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-briefcase"></i></span>
                                        <select class="form-select" id="cargo" name="cargo" required>
                                            <option value="gestor"<?= ($funcionario['funcao'] ?? '') === 'admin' ? ' selected' : ''; ?>>Gestor de Sistema</option>
                                            <option value="cuidador"<?= ($funcionario['funcao'] ?? '') === 'funcionario' ? ' selected' : ''; ?>>Funcionario</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="senha" class="form-label">Nova Senha</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                        <input type="password" class="form-control" id="senha" name="senha" placeholder="Deixe em branco para manter a atual" minlength="8">
                                    </div>
                                </div>

                                <div class="row mt-5 pt-4 border-top">
                                    <div class="col-md-6 mb-2">
                                        <a href="<?= e(route('funcionarios.list')); ?>" class="btn btn-light rounded-pill px-5 w-100 fw-bold py-3 text-muted">Cancelar</a>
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
<?php endif; ?>
<?php require __DIR__ . '/../layuts/admin_layout_end.php'; ?>
