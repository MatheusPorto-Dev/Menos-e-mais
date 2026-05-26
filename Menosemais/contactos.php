<?php
$pageTitle = 'Contactos';
require_once 'includes/header.php';
?>

<main>
    <section class="page-banner">
        <div class="container position-relative" style="z-index:2;">
            <h1>Contactos</h1>
            <p>Entre em contacto com a equipa do Menos é Mais</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row gy-5">
                <!-- FORMULÁRIO -->
                <div class="col-lg-7 reveal">
                    <h2 class="section-title mb-2">Envie uma <span>mensagem</span></h2>
                    <div class="title-divider"></div>
                    <p style="color:#666; margin-bottom: 2rem;">Preencha o formulário abaixo e entraremos em contacto em breve!</p>

                    <!-- Mensagem de sucesso -->
                    <div id="successMessage" class="alert alert-success d-flex align-items-center mb-4" style="display:none!important; border-radius:12px; background:rgba(0,168,89,0.1); border:1px solid var(--verde); color:#1a6636;">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div><strong>Mensagem enviada!</strong> Obrigado pelo contacto. Responderemos em breve.</div>
                    </div>

                    <form id="contactForm" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nome" class="form-label fw-bold">Nome <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nome" name="nome" placeholder="O seu nome" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="apelido" class="form-label fw-bold">Apelido <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="apelido" name="apelido" placeholder="O seu apelido" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="data_nascimento" class="form-label fw-bold">Data de Nascimento <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="seu@email.com" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12">
                                <label for="telefone" class="form-label fw-bold">Telefone <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="+55 (11) 99999-9999" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12">
                                <label for="mensagem" class="form-label fw-bold">Mensagem <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="mensagem" name="mensagem" rows="5" placeholder="Escreva a sua mensagem aqui..." required style="resize:vertical;"></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-primary-custom" style="font-size: 1rem; padding: 13px 36px;">
                                    <i class="bi bi-send-fill me-2"></i>Enviar Mensagem
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- INFO LATERAL -->
                <div class="col-lg-4 offset-lg-1 reveal">
                    <div style="position: sticky; top: 100px;">
                        <h4 style="font-family:'Bebas Neue',sans-serif; font-size:2rem; color:var(--azul); letter-spacing:2px; margin-bottom:1.5rem;">Informações de <span style="background: linear-gradient(90deg,var(--laranja),var(--vermelho)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">Contacto</span></h4>

                        <?php
                        $contatos = [
                            ['icon' => 'bi-envelope-fill', 'titulo' => 'Email Geral', 'info' => 'contato@menosemais.com.br'],
                            ['icon' => 'bi-music-note-beamed', 'titulo' => 'Assessoria de Imprensa', 'info' => 'imprensa@menosemais.com.br'],
                            ['icon' => 'bi-briefcase-fill', 'titulo' => 'Shows & Eventos', 'info' => 'shows@menosemais.com.br'],
                            ['icon' => 'bi-telephone-fill', 'titulo' => 'Telefone', 'info' => '+55 (11) 99999-9999'],
                            ['icon' => 'bi-geo-alt-fill', 'titulo' => 'Localização', 'info' => 'São Paulo, SP - Brasil'],
                        ];
                        foreach ($contatos as $c): ?>
                        <div style="display:flex; gap:1rem; align-items:flex-start; margin-bottom:1.5rem; padding:1.2rem; background:white; border-radius:var(--radius); box-shadow:var(--sombra);">
                            <div style="width:45px; height:45px; background:linear-gradient(135deg,var(--amarelo),var(--laranja)); border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <i class="bi <?= $c['icon'] ?>" style="color:var(--azul); font-size:1.1rem;"></i>
                            </div>
                            <div>
                                <div style="font-weight:800; font-size:0.85rem; color:#aaa; text-transform:uppercase; letter-spacing:1px;"><?= $c['titulo'] ?></div>
                                <div style="font-weight:600; color:var(--texto-escuro); margin-top:2px;"><?= $c['info'] ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <div style="margin-top: 2rem; padding: 1.5rem; background: var(--azul); border-radius: var(--radius); color: white;">
                            <h6 style="color:var(--amarelo); font-weight:800; margin-bottom:0.75rem;">Redes Sociais</h6>
                            <div class="social-links">
                                <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
                                <a href="#" title="YouTube"><i class="bi bi-youtube"></i></a>
                                <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
                                <a href="#" title="Spotify"><i class="bi bi-spotify"></i></a>
                                <a href="#" title="TikTok"><i class="bi bi-tiktok"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>