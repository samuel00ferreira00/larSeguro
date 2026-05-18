<?php
$pageTitle = 'Cadastro de Utente | Lar Seguro';
$activePublicNav = 'utentes';
require __DIR__ . '/../layuts/public_layout_start.php';
?>

<?php require __DIR__ . '/../layuts/flash.php'; ?>

    <!-- Content -->
    <div class="container py-5 animate-fade-in">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-9">
                <!-- Card -->
                <div class="card border-0">
                    <div class="card-header text-center">
                        <div class="bg-primary bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-heart-pulse-fill text-primary fs-2"></i>
                        </div>
                        <h2 class="fw-800 text-dark mb-1">Novo Utente</h2>
                    </div>
                    <div class="card-body">
                        <form action="<?= htmlspecialchars(route('utente.store'), ENT_QUOTES, 'UTF-8'); ?>" method="POST" class="needs-validation" novalidate>
                            
                            <!-- Secção 1: Identificação -->
                            <div class="section-title">
                                <i class="bi bi-person-lines-fill"></i> Identificação do Utente
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label for="nome" class="form-label">Nome Completo</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome do utente" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                        <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label for="genero" class="form-label">Género</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-gender-ambiguous"></i></span>
                                        <select class="form-select" id="genero" name="genero" required>
                                            <option value="" disabled selected>Selecionar</option>
                                            <option value="feminino">Feminino</option>
                                            <option value="masculino">Masculino</option>
                                            <option value="outro">Outro</option>
                                            <option value="nao_indicar">Prefiro nao indicar</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">E-mail de Contacto</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="exemplo@email.com" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contacto_pessoal" class="form-label">Contacto Pessoal</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                        <input type="tel" class="form-control" id="contacto_pessoal" name="contacto_pessoal" placeholder="+351 --- --- ---" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contacto_emergencia" class="form-label">Contacto de Emergência</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-telephone-outbound"></i></span>
                                        <input type="tel" class="form-control" id="contacto_emergencia" name="contacto_emergencia" placeholder="+351 --- --- ---" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4 mt-1">
                                <div class="col-md-6">
                                    <label for="senha" class="form-label">Senha de Acesso</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                                        <input type="password" class="form-control" id="senha" name="senha" placeholder="Mínimo 8 caracteres" required minlength="8">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="confirmar_senha" class="form-label">Confirmar Senha</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                                        <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" placeholder="Repita a senha" required minlength="8">
                                    </div>
                                </div>
                            </div>

                            <!-- Secção 2: Localização e Saúde -->
                            <div class="section-title mt-5">
                                <i class="bi bi-geo-alt-fill"></i> Localização e Saúde
                            </div>
                            <div class="row g-4">
                                <div class="col-md-8">
                                    <label for="rua" class="form-label">Rua</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-signpost-2"></i></span>
                                        <input type="text" class="form-control" id="rua" name="rua" placeholder="Ex: Rua Direita" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label for="numero_porta" class="form-label">Número</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                        <input type="text" class="form-control" id="numero_porta" name="numero_porta" placeholder="Ex: 123" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label for="andar" class="form-label">Andar</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-building"></i></span>
                                        <input type="text" class="form-control" id="andar" name="andar" placeholder="Ex: 2º Esq.">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="codigo_postal" class="form-label">Código Postal</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-mailbox"></i></span>
                                        <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" placeholder="Ex: 1000-001" required>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label for="localidade" class="form-label">Localidade</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-geo"></i></span>
                                        <input type="text" class="form-control" id="localidade" name="localidade" placeholder="Ex: Lisboa" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="debilidade" class="form-label">Condição Médica / Debilidade</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-activity"></i></span>
                                        <select class="form-select" id="debilidade" name="debilidade" required>
                                            <option value="sem_condicao" selected>Sem condição específica</option>
                                            <option value="alzheimer_leve">Alzheimer leve</option>
                                            <option value="mobilidade_reduzida">Mobilidade reduzida</option>
                                            <option value="diabetes_tipo_2">Diabetes Tipo 2</option>
                                            <option value="risco_queda">Risco de queda</option>
                                        </select>
                                    </div>
                                    <div class="form-text">Os tempos de segurança abaixo são ajustados automaticamente conforme a condição selecionada.</div>
                                </div>
                            </div>

                            <!-- Secção 3: Sensores -->
                            <div class="section-title mt-5">
                                <i class="bi bi-broadcast-pin"></i> Parâmetros de Segurança
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded-4 mb-4 border border-primary border-opacity-10">
                                <div class="d-flex gap-3 align-items-center">
                                    <i class="bi bi-info-circle-fill text-primary fs-4"></i>
                                    <p class="small mb-0 text-dark fw-500">
                                        Defina o tempo máximo (em minutos) que o utente pode permanecer imóvel em cada divisão antes do sistema gerar um alerta crítico.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="row g-4">
                                <div class="col-6 col-md-3">
                                    <div class="p-3 bg-white border rounded-4 text-center h-100">
                                        <i class="bi bi-lamp fs-3 text-muted mb-2 d-block"></i>
                                        <label for="tempo_sala" class="form-label d-block mb-2">Sala</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control text-center fw-bold" id="tempo_sala" name="tempo_sala" value="60" required min="1">
                                            <span class="input-group-text bg-light border-start-0">min</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-3 bg-white border rounded-4 text-center h-100">
                                        <i class="bi bi-moon-stars fs-3 text-muted mb-2 d-block"></i>
                                        <label for="tempo_quarto" class="form-label d-block mb-2">Quarto</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control text-center fw-bold" id="tempo_quarto" name="tempo_quarto" value="120" required min="1">
                                            <span class="input-group-text bg-light border-start-0">min</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-3 bg-white border rounded-4 text-center h-100">
                                        <i class="bi bi-fire fs-3 text-muted mb-2 d-block"></i>
                                        <label for="tempo_cozinha" class="form-label d-block mb-2">Cozinha</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control text-center fw-bold" id="tempo_cozinha" name="tempo_cozinha" value="30" required min="1">
                                            <span class="input-group-text bg-light border-start-0">min</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-3 bg-white border rounded-4 text-center h-100">
                                        <i class="bi bi-water fs-3 text-muted mb-2 d-block"></i>
                                        <label for="tempo_casa_banho" class="form-label d-block mb-2">Banho</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control text-center fw-bold" id="tempo_casa_banho" name="tempo_casa_banho" value="15" required min="1">
                                            <span class="input-group-text bg-light border-start-0">min</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Botão Principal -->
                            <div class="row mt-5">
                                <div class="col-12 d-grid">
                                    <button type="submit" class="btn btn-primary py-3">
                                        Registar Utente e Ativar Monitorização <i class="bi bi-shield-plus ms-2"></i>
                                    </button>
                                </div>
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

        const perfisTempos = {
            sem_condicao: { sala: 60, quarto: 120, cozinha: 30, banho: 15 },
            alzheimer_leve: { sala: 45, quarto: 90, cozinha: 20, banho: 10 },
            mobilidade_reduzida: { sala: 60, quarto: 100, cozinha: 20, banho: 10 },
            diabetes_tipo_2: { sala: 60, quarto: 120, cozinha: 25, banho: 15 },
            risco_queda: { sala: 40, quarto: 75, cozinha: 20, banho: 8 }
        };

        const debilidadeSelect = document.getElementById('debilidade');
        const tempoSalaInput = document.getElementById('tempo_sala');
        const tempoQuartoInput = document.getElementById('tempo_quarto');
        const tempoCozinhaInput = document.getElementById('tempo_cozinha');
        const tempoBanhoInput = document.getElementById('tempo_casa_banho');

        function atualizarTemposPorCondicao() {
            const perfil = perfisTempos[debilidadeSelect.value];

            if (!perfil) {
                return;
            }

            tempoSalaInput.value = perfil.sala;
            tempoQuartoInput.value = perfil.quarto;
            tempoCozinhaInput.value = perfil.cozinha;
            tempoBanhoInput.value = perfil.banho;
        }

        debilidadeSelect.addEventListener('change', atualizarTemposPorCondicao);
        atualizarTemposPorCondicao();
    </script>
<?php require __DIR__ . '/../layuts/page_end.php'; ?>
