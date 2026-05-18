<?php $activePublicNav = $activePublicNav ?? ''; ?>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= htmlspecialchars(route('home'), ENT_QUOTES, 'UTF-8'); ?>">
                <i class="bi bi-shield-check"></i>
                <span>Lar Seguro</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link px-3<?= $activePublicNav === 'inicio' ? ' active fw-bold' : ''; ?>" href="<?= htmlspecialchars(route('home'), ENT_QUOTES, 'UTF-8'); ?>">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3<?= $activePublicNav === 'funcionarios' ? ' active fw-bold' : ''; ?>" href="<?= htmlspecialchars(route('funcionario.create'), ENT_QUOTES, 'UTF-8'); ?>">Funcionários</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3<?= $activePublicNav === 'utentes' ? ' active fw-bold' : ''; ?>" href="<?= htmlspecialchars(route('utente.create'), ENT_QUOTES, 'UTF-8'); ?>">Utentes</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
<?php if (auth_check()): ?>
                        <a class="btn btn-outline-primary rounded-pill px-4 fw-bold me-2" href="<?= htmlspecialchars(auth_home_route(), ENT_QUOTES, 'UTF-8'); ?>">Painel</a>
                        <a class="btn btn-primary rounded-pill px-4 fw-bold" href="<?= htmlspecialchars(route('auth.logout'), ENT_QUOTES, 'UTF-8'); ?>">Sair</a>
<?php else: ?>
                        <a class="btn btn-primary rounded-pill px-4 fw-bold" href="<?= htmlspecialchars(route('login'), ENT_QUOTES, 'UTF-8'); ?>">Entrar</a>
<?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
