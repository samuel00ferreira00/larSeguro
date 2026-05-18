<?php require_once __DIR__ . '/config/auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lar Seguro | Monitorização Inteligente para o seu Lar</title>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars(asset('img/security.png'), ENT_QUOTES, 'UTF-8'); ?>">
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/style.css'), ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body>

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
                        <a class="nav-link active px-3" href="<?= htmlspecialchars(route('home'), ENT_QUOTES, 'UTF-8'); ?>">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#funcionalidades">Funcionalidades</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
<?php if (auth_check()): ?>
                        <a class="btn btn-outline-primary rounded-pill px-4 fw-bold me-2" href="<?= htmlspecialchars(auth_home_route(), ENT_QUOTES, 'UTF-8'); ?>">Painel</a>
<?php else: ?>
                        <a class="btn btn-outline-primary rounded-pill px-4 fw-bold me-2" href="<?= htmlspecialchars(route('login'), ENT_QUOTES, 'UTF-8'); ?>">Entrar</a>
<?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 animate-fade-in">
                    <h1 class="hero-title">Segurança e Cuidado em cada Divisão do seu Lar.</h1>
                    <p class="hero-subtitle mb-5">
                        O Lar Seguro utiliza monitorização inteligente para garantir que os seus entes queridos estão bem, disparando alertas automáticos em caso de inatividade prolongada.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#funcionalidades" class="btn btn-outline-dark btn-lg px-5 py-3 rounded-pill border-2 fw-bold">
                            Saber Mais
                        </a>
                    </div>
                    <div class="mt-5 d-flex align-items-center gap-4 animate-fade-in" style="animation-delay: 0.2s">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span class="small fw-600">Fácil Configuração</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span class="small fw-600">Alertas em Tempo Real</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 animate-fade-in" style="animation-delay: 0.3s">
                    <div class="position-relative">
                        <!-- Visual representation of the dashboard or a mockup -->
                        <div class="card border-0 shadow-lg p-2 rounded-5 overflow-hidden">
                            <img src="public/img/17eb301da3368e093f7e50472c3c8147.jpg" alt="Smart Home Monitoring" class="img-fluid rounded-4 shadow-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Proteção</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Privacidade</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">0.5s</span>
                        <span class="stat-label">Resposta</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="funcionalidades" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5 pb-3">
                <h2 class="fw-800 display-5 mb-3">Como cuidamos do seu Lar?</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    O nosso sistema foi desenhado para ser discreto, eficaz e focado na segurança de quem mais importa.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-broadcast"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Sensores Inteligentes</h4>
                        <p class="text-muted mb-0">Monitorização de movimento em todas as divisões chave: sala, quarto, cozinha e casa de banho.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-bell-fill"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Alertas Críticos</h4>
                        <p class="text-muted mb-0">Se não for detetado movimento no tempo configurado, os contactos de emergência são avisados instantaneamente.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Gestão de Utentes</h4>
                        <p class="text-muted mb-0">Perfis personalizados para cada utente, com tempos de alerta ajustados às suas necessidades reais.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5">
        <div class="container">
            <div class="cta-banner text-center">
                <h2 class="display-4 fw-800 mb-4">Pronto para dar mais segurança à sua família?</h2>
                <p class="lead mb-5 opacity-75">Junte-se a centenas de famílias que confiam no Lar Seguro.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="<?= htmlspecialchars(route('login'), ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold text-primary">
                        Começar Agora
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a class="navbar-brand mb-3 d-inline-block" href="<?= htmlspecialchars(route('home'), ENT_QUOTES, 'UTF-8'); ?>">
                        <i class="bi bi-shield-check"></i>
                        <span>Lar Seguro</span>
                    </a>
                    <p class="text-muted small pe-lg-5">
                        Soluções tecnológicas de monitorização para residências e utentes com necessidades especiais. Segurança, privacidade e cuidado 24/7.
                    </p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="btn btn-sm btn-light rounded-circle p-2"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-light rounded-circle p-2"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-sm btn-light rounded-circle p-2"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2 ms-lg-auto">
                    <h6 class="fw-bold mb-4">Links Rápidos</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="<?= htmlspecialchars(route('home'), ENT_QUOTES, 'UTF-8'); ?>" class="footer-link small">Início</a></li>
                        <li><a href="#funcionalidades" class="footer-link small">Funcionalidades</a></li>
                        <li><a href="<?= htmlspecialchars(route('login'), ENT_QUOTES, 'UTF-8'); ?>" class="footer-link small">Login</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold mb-4">Registo</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="<?= htmlspecialchars(route('utente.create'), ENT_QUOTES, 'UTF-8'); ?>" class="footer-link small">Novo Utente</a></li>
                        <li><a href="<?= htmlspecialchars(route('funcionario.create'), ENT_QUOTES, 'UTF-8'); ?>" class="footer-link small">Novo Funcionário</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-4">Contacto</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li class="small text-muted"><i class="bi bi-envelope me-2"></i> suporte@larseguro.pt</li>
                        <li class="small text-muted"><i class="bi bi-telephone me-2"></i> +351 800 123 456</li>
                        <li class="small text-muted"><i class="bi bi-geo-alt me-2"></i> Lisboa, Portugal</li>
                    </ul>
                </div>
            </div>
            <hr class="my-5 opacity-10">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p class="mb-0 small text-muted">© 2026 Lar Seguro. Todos os direitos reservados.</p>
                <div class="d-flex gap-4">
                    <a href="#" class="footer-link small">Privacidade</a>
                    <a href="#" class="footer-link small">Termos</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Smooth Scroll -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetSelector = this.getAttribute('href');
                if (!targetSelector || targetSelector === '#') {
                    return;
                }

                const target = document.querySelector(targetSelector);
                if (!target) {
                    return;
                }

                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
