<?php
$pageTitle = 'Início';
require_once 'includes/header.php';
?>

<main>
    <!-- HERO -->
    <section class="hero-section">
        <div class="hero-particles"></div>
        <div class="container">
            <div class="row align-items-center min-vh-100 py-5">
                <div class="col-lg-6 hero-content">
                    <span class="hero-tag">🎵 Grupo de Pagode Brasileiro</span>
                    <h1 class="hero-title">
                        MENOS<br>É<br><span>MAIS</span>
                    </h1>
                    <p class="hero-subtitle">Simplicidade que move corações. Pagode de verdade, do Brasil para o mundo!</p>
                    <div class="hero-btns d-flex flex-wrap gap-3">
                        <a href="albuns.php" class="btn-primary-custom">
                            <i class="bi bi-music-note-beamed me-2"></i>Ouvir Músicas
                        </a>
                        <a href="tour.php" class="btn-outline-custom">
                            <i class="bi bi-calendar-event me-2"></i>Ver Shows
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 hero-img-wrap">
    <div style="border-radius: 24px; overflow: hidden; height: 420px;">
        <img src="imagens/fotodogrupo.jpg" 
             alt="Grupo Menos é Mais"
             style="width: 100%; height: 100%; object-fit: contain; object-position: center top;">
    </div>
</div>
                </div>
            </div>
        </div>
        <div class="hero-scroll">
            <i class="bi bi-chevron-double-down d-block fs-5 mb-1"></i>
            Scroll
        </div>
    </section>

    <!-- SOBRE (resumo) -->
    <section class="section-pad bg-white">
        <div class="container">
            <div class="row align-items-center gy-5">
               <div class="col-lg-5 reveal">
    <div style="border-radius: 24px; overflow: hidden;">
        <img src="imagens/fotosobre.jpg" 
             alt="Grupo Menos é Mais" 
             style="width: 100%; height: auto; display: block;">
    </div>
</div>
                <div class="col-lg-6 offset-lg-1 reveal">
                    <span style="color: var(--laranja); font-weight: 800; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 3px;">Sobre o Grupo</span>
                    <h2 class="section-title mt-2">Do coração<br>do <span>Brasil</span></h2>
                    <div class="title-divider"></div>
                    <p class="mb-3" style="color: #555; line-height: 1.8;">
                        Fundado em São Paulo, o grupo <strong>Menos é Mais</strong> nasceu com a missão de levar o pagode autêntico para todos os cantos do Brasil. Com letras que falam de amor, saudade e alegria, o grupo conquistou milhões de fãs em pouco tempo.
                    </p>
                    <p class="mb-4" style="color: #555; line-height: 1.8;">
                        Com mais de 10 anos de estrada, o grupo já lançou 5 álbuns, realizou centenas de shows e se tornou referência no pagode nacional.
                    </p>
                    <a href="sobre.php" class="btn-primary-custom">Conhecer o Grupo</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ÚLTIMOS ÁLBUNS -->
    <section class="section-pad" style="background: var(--cinza-claro);">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="section-title">Últimos <span>Álbuns</span></h2>
                <div class="title-divider mx-auto"></div>
                <p class="section-subtitle mx-auto">Confira os trabalhos mais recentes do grupo</p>
            </div>
            <div class="row g-4">
                <?php
              $albuns = [
    ['capa' => 'imagens/menosemaisaovivo.jpg', 'titulo' => 'Menos é Mais ao Vivo', 'ano' => '2023', 'faixas' => '15 faixas', 'pos' => 'center center'],
    ['capa' => 'imagens/raizesdopagode.jpg', 'titulo' => 'Raízes do Pagode', 'ano' => '2021', 'faixas' => '12 faixas', 'pos' => 'center top'],
    ['capa' => 'imagens/simplicidade.jpg', 'titulo' => 'Simplicidade', 'ano' => '2019', 'faixas' => '10 faixas', 'pos' => 'center center'],
];
foreach ($albuns as $album): ?>
<div class="col-lg-4 col-md-6 reveal">
    <div class="album-card">
        <div class="album-cover" style="padding: 0; overflow: hidden; height: 200px;">
            <img src="<?= $album['capa'] ?>" 
                 alt="Capa do álbum <?= $album['titulo'] ?>"
style="width: 100%; height: 100%; object-fit: cover; object-position: <?= $album['pos'] ?>;">        </div>
                        <div class="album-info">
                            <div class="album-title"><?= $album['titulo'] ?></div>
                            <div class="album-year"><?= $album['ano'] ?> &bull; <?= $album['faixas'] ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-5 reveal">
                <a href="albuns.php" class="btn-primary-custom">Ver Todos os Álbuns</a>
            </div>
        </div>
    </section>

    <!-- PRÓXIMOS SHOWS -->
    <section class="section-pad bg-white">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="section-title">Próximos <span>Shows</span></h2>
                <div class="title-divider mx-auto"></div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <?php
                    $shows = [
                        ['dia' => '15', 'mes' => 'Jun', 'cidade' => 'São Paulo, SP', 'local' => 'Espaço das Américas'],
                        ['dia' => '28', 'mes' => 'Jun', 'cidade' => 'Rio de Janeiro, RJ', 'local' => 'Circo Voador'],
                        ['dia' => '12', 'mes' => 'Jul', 'cidade' => 'Belo Horizonte, MG', 'local' => 'Chevrolet Hall'],
                    ];
                    foreach ($shows as $show): ?>
                    <div class="tour-card reveal">
                        <div class="tour-date-box">
                            <div class="day"><?= $show['dia'] ?></div>
                            <div class="month"><?= $show['mes'] ?></div>
                        </div>
                        <div class="tour-info flex-grow-1">
                            <h5><?= $show['cidade'] ?></h5>
                            <p><i class="bi bi-geo-alt"></i> <?= $show['local'] ?></p>
                        </div>
                        <a href="tour.php" class="btn-primary-custom" style="font-size: 0.85rem; padding: 8px 20px; white-space: nowrap;">
                            Ver Detalhes
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="text-center mt-4 reveal">
                <a href="tour.php" class="btn-outline-custom" style="color: var(--azul); border-color: var(--azul);">Ver Agenda Completa</a>
            </div>
        </div>
    </section>

    <!-- CTA LOJA -->
    <section class="section-pad" style="background: linear-gradient(135deg, #FFD700, #FF6B35);">
        <div class="container text-center reveal">
            <h2 style="font-family: 'Bebas Neue', sans-serif; font-size: clamp(2rem,5vw,4rem); letter-spacing: 3px; color: var(--azul); margin-bottom: 1rem;">
                Loja Oficial
            </h2>
            <p style="color: rgba(26,26,46,0.75); font-size: 1.1rem; max-width: 500px; margin: 0 auto 2rem;">
                Camisetas, bonés, CDs e muito mais! Vista a camisa do grupo!
            </p>
            <a href="loja.php" style="background: var(--azul); color: var(--amarelo); font-weight: 900; padding: 14px 40px; border-radius: 50px; text-decoration: none; font-size: 1.1rem; display: inline-block; transition: all 0.3s;">
                <i class="bi bi-shop me-2"></i>Ir para a Loja
            </a>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>