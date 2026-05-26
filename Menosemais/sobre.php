<?php
$pageTitle = 'Sobre';
require_once 'includes/header.php';
?>

<main>
    <!-- BANNER -->
    <section class="page-banner">
        <div class="container position-relative" style="z-index:2;">
            <h1>Sobre o Grupo</h1>
            <p>Conheça a história do Menos é Mais</p>
        </div>
    </section>

    <!-- HISTÓRIA -->
    <section class="section-pad">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-5 reveal">
    <div style="border-radius: 24px; overflow: hidden;">
        <img src="imagens/fotosobre2.webp" 
             alt="Grupo Menos é Mais" 
             style="width: 100%; height: auto; display: block;">
    </div>
</div>
                <div class="col-lg-6 offset-lg-1 reveal">
                    <span style="color: var(--laranja); font-weight: 800; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 3px;">Nossa História</span>
                    <h2 class="section-title mt-2">Uma história de <span>paixão</span></h2>
                    <div class="title-divider"></div>
                    <p style="color:#555; line-height:1.9; margin-bottom:1rem;">
                        O <strong>Menos é Mais</strong> surgiu em 2013, nas rodas de samba do bairro da Mooca, em São Paulo. O nome veio de uma filosofia de vida: fazer mais com menos, valorizar o essencial, o genuíno, o que vem do coração.
                    </p>
                    <p style="color:#555; line-height:1.9; margin-bottom:1rem;">
                        Com influências do pagode clássico, do samba de raiz e do romantismo brasileiro, o grupo criou um estilo próprio que mistura tradição e modernidade, conquistando fãs de todas as idades.
                    </p>
                    <p style="color:#555; line-height:1.9;">
                        Hoje, com mais de uma década de história, o grupo é um dos nomes mais importantes do pagode nacional, com milhões de streams nas plataformas digitais e shows esgotados em todo o Brasil.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- MEMBROS -->
    <section class="section-pad" style="background: var(--cinza-claro);">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="section-title">Os <span>Membros</span></h2>
                <div class="title-divider mx-auto"></div>
            </div>
            <div class="row g-4 justify-content-center">
                <?php
                $membros = [
                    ['nome' => 'Duzão', 'funcao' => 'Vocalista', 'foto' => 'imagens/duzao.jpeg'],
                    ['nome' => 'Gustavo Goes', 'funcao' => 'Repique de mão', 'foto' => 'imagens/gustavo.jpeg'],
                    ['nome' => 'Paulinho Félix', 'funcao' => 'Pandeiro', 'foto' => 'imagens/paulinho.jpeg'],
                    ['nome' => 'Ramon Alvarenga', 'funcao' => 'Surdo', 'foto' => 'imagens/ramon.jpeg'],                   
                ];
                foreach ($membros as $m): ?>
<div class="col-xl-2 col-lg-3 col-md-4 col-6 reveal">
    <div class="member-card">
        <div class="member-avatar" style="padding: 0; overflow: hidden; border-radius: 50%; width: 100px; height: 100px; margin: 0 auto;">
            <img src="<?= $m['foto'] ?>" 
                 alt="<?= $m['nome'] ?>"
                 style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div class="member-name"><?= $m['nome'] ?></div>
        <div class="member-role"><?= $m['funcao'] ?></div>
    </div>
</div>
<?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- NÚMEROS -->
    <section class="section-pad" style="background: linear-gradient(135deg,#1a1a2e,#16213e,#0f3460);">
        <div class="container">
            <div class="row g-4 text-center text-white">
                <?php
                $stats = [
                    ['numero' => '10+', 'label' => 'Anos de Estrada', 'icon' => 'bi-calendar-check'],
                    ['numero' => '5', 'label' => 'Álbuns Lançados', 'icon' => 'bi-disc'],
                    ['numero' => '500+', 'label' => 'Shows Realizados', 'icon' => 'bi-geo-alt-fill'],
                    ['numero' => '2M+', 'label' => 'Fãs nas Redes', 'icon' => 'bi-heart-fill'],
                ];
                foreach ($stats as $s): ?>
                <div class="col-lg-3 col-6 reveal">
                    <div style="padding: 2rem;">
                        <i class="bi <?= $s['icon'] ?>" style="font-size:2.5rem; color: var(--amarelo); display:block; margin-bottom:1rem;"></i>
                        <div style="font-family:'Bebas Neue',sans-serif; font-size:3.5rem; color:var(--amarelo); line-height:1;"><?= $s['numero'] ?></div>
                        <div style="color:rgba(255,255,255,0.65); font-weight:600; margin-top:0.5rem;"><?= $s['label'] ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>