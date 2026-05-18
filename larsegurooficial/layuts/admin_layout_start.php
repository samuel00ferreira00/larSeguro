<?php
$bodyClass = $bodyClass ?? 'dashboard-body';
$activeAdminNav = $activeAdminNav ?? '';
$requireAuth = $requireAuth ?? true;
$allowedRoles = $allowedRoles ?? ['admin', 'funcionario'];
require __DIR__ . '/page_start.php';
?>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a class="navbar-brand m-0" href="<?= htmlspecialchars(route('home'), ENT_QUOTES, 'UTF-8'); ?>">
                    <i class="bi bi-shield-check"></i>
                    <span>Lar Seguro</span>
                </a>
            </div>
            <nav class="sidebar-menu">
                <a href="<?= htmlspecialchars(route('dashboard'), ENT_QUOTES, 'UTF-8'); ?>" class="nav-link-custom<?= $activeAdminNav === 'dashboard' ? ' active' : ''; ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="<?= htmlspecialchars(route('utentes.list'), ENT_QUOTES, 'UTF-8'); ?>" class="nav-link-custom<?= $activeAdminNav === 'utentes' ? ' active' : ''; ?>">
                    <i class="bi bi-people-fill"></i>
                    <span>Utentes</span>
                </a>
                <a href="<?= htmlspecialchars(route('funcionarios.list'), ENT_QUOTES, 'UTF-8'); ?>" class="nav-link-custom<?= $activeAdminNav === 'funcionarios' ? ' active' : ''; ?>">
                    <i class="bi bi-person-badge-fill"></i>
                    <span>Funcionários</span>
                </a>
                <a href="<?= htmlspecialchars(route('alertas'), ENT_QUOTES, 'UTF-8'); ?>" class="nav-link-custom<?= $activeAdminNav === 'alertas' ? ' active' : ''; ?>">
                    <i class="bi bi-bell-fill"></i>
                    <span>Alertas</span>
                </a>
                <div class="mt-5 pt-5 border-top mx-3">
                    <a href="<?= htmlspecialchars(route('auth.logout'), ENT_QUOTES, 'UTF-8'); ?>" class="nav-link-custom text-danger">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Sair do Sistema</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
