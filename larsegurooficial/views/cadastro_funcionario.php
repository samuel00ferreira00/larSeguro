<?php
$pageTitle = 'Cadastro de Funcionário | Lar Seguro';
$activePublicNav = 'funcionarios';
require __DIR__ . '/../layuts/public_layout_start.php';
?>

<?php require __DIR__ . '/../layuts/flash.php'; ?>

    <!-- Content -->
    <div class="container py-5 animate-fade-in">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <!-- Card -->
                <div class="card border-0">
                    <div class="card-header text-center">
                        <div class="bg-primary bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-person-badge-fill text-primary fs-2"></i>
                        </div>
                        <h2 class="fw-800 text-dark mb-1">Novo Funcionário</h2>
                    </div>
                    <div class="card-body">
                        <form action="<?= htmlspecialchars(route('funcionario.store'), ENT_QUOTES, 'UTF-8'); ?>" method="POST" class="needs-validation" novalidate>
                            
                            <!-- Nome Completo -->
                            <div class="mb-4">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="nome" name="nome" placeholder="Ex: João Silva" required>
                                </div>
                            </div>

                            <!-- E-mail -->
                            <div class="mb-4">
                                <label for="email" class="form-label">E-mail Profissional</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope-at"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="nome@larseguro.pt" required>
                                </div>
                            </div>

                            <!-- Cargo -->
                            <div class="mb-4">
                                <label for="cargo" class="form-label">Cargo ou Função</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-briefcase"></i></span>
                                    <select class="form-select" id="cargo" name="cargo" required>
                                        <option value="" disabled selected>Escolha uma opção...</option>
                                        <option value="cuidador">Cuidador / Enfermeiro</option>
                                        <option value="medico">Médico Assistente</option>
                                        <option value="administrativo">Administrativo</option>
                                        <option value="gestor">Gestor de Sistema</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Senha -->
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="senha" class="form-label">Senha</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                        <input type="password" class="form-control" id="senha" name="senha" placeholder="********" required minlength="8">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="confirmar_senha" class="form-label">Confirmar</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                                        <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" placeholder="********" required minlength="8">
                                    </div>
                                </div>
                            </div>

                            <!-- Botão Principal -->
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-primary py-3">
                                    Finalizar Cadastro <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Validation Script -->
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
<?php require __DIR__ . '/../layuts/page_end.php'; ?>
