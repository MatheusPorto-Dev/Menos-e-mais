<?php
$pageTitle = 'Álbuns';
require_once 'includes/header.php';
?>

<!-- Modal YouTube -->
<div id="yt-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); z-index:9999; align-items:center; justify-content:center;">
    <div style="position:relative; width:90%; max-width:860px;">
        <button onclick="fecharModal()" style="position:absolute; top:-40px; right:0; background:none; border:none; color:white; font-size:2rem; cursor:pointer;">&times;</button>
        <div style="position:relative; padding-bottom:56.25%; height:0; border-radius:16px; overflow:hidden;">
            <iframe id="yt-iframe" src="" frameborder="0" allowfullscreen
                style="position:absolute; top:0; left:0; width:100%; height:100%;"></iframe>
        </div>
    </div>
</div>

<script>
function abrirModal(url) {
    const videoId = url.match(/[?&]v=([^&]+)/)?.[1] || url.match(/youtu\.be\/([^?]+)/)?.[1];
    document.getElementById('yt-iframe').src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
    const modal = document.getElementById('yt-modal');
    modal.style.display = 'flex';
}
function fecharModal() {
    document.getElementById('yt-iframe').src = '';
    document.getElementById('yt-modal').style.display = 'none';
}
document.getElementById('yt-modal').addEventListener('click', function(e) {
    if (e.target === this) fecharModal();
});
</script>

<main>
    <section class="page-banner">
        <div class="container position-relative" style="z-index:2;">
            <h1>Discografia</h1>
            <p>Todos os álbuns e singles do Menos é Mais</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="section-title">Nossos <span>Álbuns</span></h2>
                <div class="title-divider mx-auto"></div>
                <p class="section-subtitle mx-auto">5 anos de música, amor e pagode em cada faixa</p>
            </div>
            <div class="row g-4">
                <?php
                $albuns = [
                    [
                        'titulo' => 'Churrasquinho Menos é Mais 4',
                        'ano' => '2023',
                        'faixas' => 15,
                        'capa' => 'imagens/churrasquinho4.png',
                        'yt' => 'https://www.youtube.com/watch?v=Wnbu1m793Ik&list=PLByvozZNn68wqLoISaWNIL9aCxJBlRgNt',
                        'descricao' => 'O show mais esperado do ano, gravado ao vivo com o público apaixonado.',
                        'musicas' => ['Amor de Verdade', 'Saudade Demais', 'Pagode na Veia', 'Simplicidade']
                    ],
                    [
                        'titulo' => 'Churrasquinho Menos é Mais 3',
                        'ano' => '2021',
                        'faixas' => 12,
                        'capa' => 'imagens/churrasquinho3.jpg',
                        'yt' => 'https://www.youtube.com/watch?v=qPgwDlqdiD0&list=PLByvozZNn68z0zYt49bgLxRnTSDHq40MK',
                        'descricao' => 'Um tributo às raízes do pagode clássico com arranjos modernos.',
                        'musicas' => ['Volta pra Mim', 'Samba de Roda', 'Coração Partido', 'Faz Tempo']
                    ],
                    [
                        'titulo' => 'Molho',
                        'ano' => '2022',
                        'faixas' => 10,
                        'capa' => 'imagens/molho.jpg',
                        'yt' => 'https://www.youtube.com/watch?v=F5RlIyn8Cs8&list=PLByvozZNn68zkjhPm25lPPzSQYV7eVyNN',
                        'descricao' => 'Queria Ser Tu / Interfone - Ao Vivo.',
                        'musicas' => ['Queria Ser Tu', 'Interfone', 'Simples Assim', 'Do Começo']
                    ],
                    [
                        'titulo' => 'Virado no Pagode',
                        'ano' => '2020',
                        'faixas' => 8,
                        'capa' => 'imagens/viradonopagode.jpg',
                        'yt' => 'https://www.youtube.com/watch?v=eektjA-ZyrY&list=PLByvozZNn68zsm6EioLGWrCvYZ8DaWJKv',
                        'descricao' => 'Memórias - com Luísa Sonza.',
                        'musicas' => ['Memórias', 'Roda de Pagode', 'Amizade', 'Batuque']
                    ],
                    [
                        'titulo' => 'Plano Piloto',
                        'ano' => '2019',
                        'faixas' => 10,
                        'capa' => 'imagens/planopiloto.jpg',
                        'yt' => 'https://www.youtube.com/watch?v=1Z-8YUbRUZk&list=PLByvozZNn68y6NViwaKtHS2LfWBmhSXDe',
                        'descricao' => 'Adorei - Clipe Oficial.',
                        'musicas' => ['Adorei', 'Mooca é Pagode', 'Saudade da Vila', 'Roda Viva']
                    ],
                ];
                foreach ($albuns as $album): ?>
                <div class="col-lg-4 col-md-6 reveal">
                    <div class="card-custom">
                        <div class="card-img-wrap" style="padding:0; overflow:hidden; height:220px;">
                            <img src="<?= $album['capa'] ?>" 
                                 alt="<?= $album['titulo'] ?>"
                                 style="width:100%; height:100%; object-fit:cover;">
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h3 class="card-title mb-0"><?= $album['titulo'] ?></h3>
                                <span style="background: var(--amarelo); color: var(--azul); font-size: 0.75rem; font-weight: 800; padding: 3px 10px; border-radius: 20px; white-space: nowrap; margin-left: 8px;"><?= $album['ano'] ?></span>
                            </div>
                            <p style="font-size:0.85rem; color:#777; margin-bottom:1rem;"><?= $album['descricao'] ?></p>
                            <div style="background: var(--cinza-claro); border-radius: 10px; padding: 0.75rem; margin-bottom: 1rem;">
                                <p style="font-size:0.75rem; font-weight:800; color: #aaa; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Faixas em destaque:</p>
                                <?php foreach ($album['musicas'] as $musica): ?>
                                <div style="font-size:0.85rem; color: #555; padding: 3px 0; border-bottom: 1px dashed #eee;">
                                    <i class="bi bi-music-note text-warning" style="font-size:0.75rem;"></i> <?= $musica ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span style="font-size:0.82rem; color:#999;"><i class="bi bi-collection-play"></i> <?= $album['faixas'] ?> faixas</span>
                                <button onclick="abrirModal('<?= $album['yt'] ?>')" class="btn-primary-custom" style="font-size:0.82rem; padding:7px 18px; border:none; cursor:pointer;">
                                    <i class="bi bi-play-circle"></i> Ouvir
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Singles -->
    <section class="section-pad" style="background: var(--cinza-claro);">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="section-title">Singles & <span>Clipes</span></h2>
                <div class="title-divider mx-auto"></div>
            </div>
            <div class="row g-3">
                <?php
                $singles = [
                    ['titulo' => 'Champanhe', 'ano' => '2024', 'views' => '12M', 'capa' => 'imagens/champanhe.jfif', 'yt' => 'https://www.youtube.com/watch?v=VNnd55XCX1E'],
                    ['titulo' => 'P do Pecado', 'ano' => '2023', 'views' => '8.5M', 'capa' => 'imagens/pdopecado.jpg', 'yt' => 'https://www.youtube.com/watch?v=eAIivxKZYZw'],
                    ['titulo' => 'Mais do Mesmo', 'ano' => '2022', 'views' => '15M', 'capa' => 'imagens/maisdomesmo.jfif', 'yt' => 'https://www.youtube.com/watch?v=HFMPHGo2oVQ'],
                    ['titulo' => 'Oposto', 'ano' => '2021', 'views' => '20M', 'capa' => 'imagens/oposto.jpg', 'yt' => 'https://www.youtube.com/watch?v=FZ5ZNERpSbw'],
                ];
                foreach ($singles as $s): ?>
                <div class="col-lg-3 col-md-6 reveal">
                    <div style="background:white; border-radius:var(--radius); overflow:hidden; box-shadow:var(--sombra); transition:var(--transition);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div style="height:160px; overflow:hidden;">
                            <img src="<?= $s['capa'] ?>" alt="<?= $s['titulo'] ?>" style="width:100%; height:100%; object-fit:cover;">
                        </div>
                        <div style="padding:1rem; text-align:center;">
                            <h5 style="font-weight:900; font-size:1rem; margin-bottom:0.25rem;"><?= $s['titulo'] ?></h5>
                            <p style="font-size:0.8rem; color:#aaa; margin-bottom:0.5rem;"><?= $s['ano'] ?></p>
                            <span style="background:rgba(255,107,53,0.1); color:var(--laranja); font-size:0.78rem; font-weight:700; padding:3px 10px; border-radius:20px; display:block; margin-bottom:0.75rem;">
                                <i class="bi bi-eye"></i> <?= $s['views'] ?> views
                            </span>
                            <button onclick="abrirModal('<?= $s['yt'] ?>')" class="btn-primary-custom" style="font-size:0.82rem; padding:7px 18px; border:none; cursor:pointer; width:100%;">
                                <i class="bi bi-play-circle"></i> Ouvir
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>