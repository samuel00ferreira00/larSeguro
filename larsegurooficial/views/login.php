<?php
$pageTitle = 'Entrar | Lar Seguro';
$bodyClass = 'd-flex align-items-center justify-content-center';
$guestOnly = true;
require __DIR__ . '/../layuts/page_start.php';
?>

<?php require __DIR__ . '/../layuts/flash.php'; ?>

    <!-- Content -->
    <div class="container animate-fade-in">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-4 text-center">
                <a href="<?= htmlspecialchars(route('home'), ENT_QUOTES, 'UTF-8'); ?>" class="text-decoration-none d-inline-flex align-items-center gap-2 mb-4 hover-link">
                    <i class="bi bi-arrow-left"></i>
                    <span class="fw-bold small text-uppercase letter-spacing-1">Voltar ao Início</span>
                </a>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-4">
                <!-- Card -->
                <div class="card border-0">
                    <div class="card-header text-center pt-5">
                        <div class="bg-primary bg-opacity-10 d-inline-block p-4 rounded-circle mb-4">
                            <i class="bi bi-shield-lock-fill text-primary fs-1"></i>
                        </div>
                        <h1 class="fw-800 text-dark mb-1 h3">Lar Seguro</h1>
                        <p class="text-muted small px-3">Bem-vindo! Entre para monitorizar e gerir o sistema.</p>
                    </div>
                    <div class="card-body px-4 pb-5">
                        <form action="<?= htmlspecialchars(route('auth.login'), ENT_QUOTES, 'UTF-8'); ?>" method="POST" class="needs-validation" novalidate>
                            
                            <!-- E-mail -->
                            <div class="mb-4">
                                <label for="email" class="form-label">E-mail</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="nome@exemplo.pt" required autofocus>
                                </div>
                            </div>

                            <!-- Senha -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label for="senha" class="form-label">Senha</label>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                                    <input type="password" class="form-control" id="senha" name="senha" placeholder="********" required>
                                </div>
                            </div>

                            <!-- Botão Entrar -->
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary py-3">
                                    Entrar <i class="bi bi-box-arrow-in-right ms-2"></i>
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
