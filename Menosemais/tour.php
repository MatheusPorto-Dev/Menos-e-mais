<?php
$pageTitle = 'Tour';
require_once 'includes/header.php';
?>

<main>
    <section class="page-banner">
        <div class="container position-relative" style="z-index:2;">
            <h1>Tour 2025</h1>
            <p>Veja a agenda completa de shows do Menos é Mais</p>
        </div>
    </section>

    <section class="section-pad" style="background: var(--cinza-claro);">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-8">
                    <div class="mb-4 reveal">
                        <h2 class="section-title">Próximos <span>Shows</span></h2>
                        <div class="title-divider"></div>
                    </div>

                    <?php
                    $shows = [
                        ['dia' => '15', 'mes' => 'Jun', 'cidade' => 'São Paulo, SP', 'local' => 'Espaço das Américas', 'hora' => '21h00', 'preco' => 'R$ 80 - R$ 200', 'status' => 'Disponível'],
                        ['dia' => '28', 'mes' => 'Jun', 'cidade' => 'Rio de Janeiro, RJ', 'local' => 'Circo Voador', 'hora' => '20h00', 'preco' => 'R$ 60 - R$ 150', 'status' => 'Disponível'],
                        ['dia' => '12', 'mes' => 'Jul', 'cidade' => 'Belo Horizonte, MG', 'local' => 'Chevrolet Hall', 'hora' => '21h00', 'preco' => 'R$ 70 - R$ 180', 'status' => 'Poucos ingressos'],
                        ['dia' => '25', 'mes' => 'Jul', 'cidade' => 'Curitiba, PR', 'local' => 'Pedreira Paulo Leminski', 'hora' => '20h30', 'preco' => 'R$ 60 - R$ 140', 'status' => 'Disponível'],
                        ['dia' => '08', 'mes' => 'Ago', 'cidade' => 'Salvador, BA', 'local' => 'Arena Fonte Nova', 'hora' => '21h00', 'preco' => 'R$ 90 - R$ 220', 'status' => 'Disponível'],
                        ['dia' => '20', 'mes' => 'Ago', 'cidade' => 'Fortaleza, CE', 'local' => 'Centro de Eventos do Ceará', 'hora' => '20h00', 'preco' => 'R$ 70 - R$ 160', 'status' => 'Esgotado'],
                        ['dia' => '05', 'mes' => 'Set', 'cidade' => 'Brasília, DF', 'local' => 'Ginásio Nilson Nelson', 'hora' => '21h00', 'preco' => 'R$ 80 - R$ 190', 'status' => 'Disponível'],
                        ['dia' => '18', 'mes' => 'Set', 'cidade' => 'Manaus, AM', 'local' => 'Studio 5', 'hora' => '20h30', 'preco' => 'R$ 60 - R$ 130', 'status' => 'Disponível'],
                    ];
                    foreach ($shows as $show): 
                        $statusClass = $show['status'] === 'Esgotado' ? 'danger' : ($show['status'] === 'Poucos ingressos' ? 'warning' : 'success');
                    ?>
                    <div class="tour-card reveal">
                        <div class="tour-date-box">
                            <div class="day"><?= $show['dia'] ?></div>
                            <div class="month"><?= $show['mes'] ?></div>
                        </div>
                        <div class="tour-info flex-grow-1">
                            <h5 class="mb-1"><?= $show['cidade'] ?></h5>
                            <p class="mb-1"><i class="bi bi-geo-alt text-warning"></i> <?= $show['local'] ?></p>
                            <p class="mb-0" style="font-size:0.82rem; color:#aaa;">
                                <i class="bi bi-clock"></i> <?= $show['hora'] ?> &nbsp;|&nbsp;
                                <i class="bi bi-ticket-perforated"></i> <?= $show['preco'] ?>
                            </p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-<?= $statusClass ?> mb-2 d-block" style="font-size:0.75rem;"><?= $show['status'] ?></span>
                            <?php if ($show['status'] !== 'Esgotado'): ?>
                            <a href="#" class="btn-primary-custom" style="font-size:0.8rem; padding:7px 16px;">Comprar</a>
                            <?php else: ?>
                            <button class="btn-primary-custom" disabled style="font-size:0.8rem; padding:7px 16px; background:#ccc; color:#888; cursor:not-allowed;">Esgotado</button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="col-lg-4 reveal">
                    <!-- Info lateral -->
                    <div style="background: var(--azul); border-radius: var(--radius); padding: 2rem; color: white; position: sticky; top: 100px;">
                        <h4 style="font-family:'Bebas Neue',sans-serif; font-size:1.8rem; color:var(--amarelo); letter-spacing:1px; margin-bottom:1rem;">
                            <i class="bi bi-info-circle"></i> Informações
                        </h4>
                        <div style="border-top: 1px solid rgba(255,215,0,0.2); padding-top: 1rem;">
                            <h6 style="color: var(--amarelo); font-weight: 800; margin-bottom: 0.5rem;">📋 Regras Gerais</h6>
                            <ul style="font-size:0.85rem; color:rgba(255,255,255,0.7); padding-left:1.2rem; line-height:2;">
                                <li>Documento com foto obrigatório</li>
                                <li>Proibida a entrada de menores sem responsável</li>
                                <li>Sem devolução de ingressos</li>
                                <li>Meia-entrada conforme lei</li>
                            </ul>
                            <h6 style="color: var(--amarelo); font-weight: 800; margin: 1rem 0 0.5rem;">📞 Contato</h6>
                            <p style="font-size:0.85rem; color:rgba(255,255,255,0.7); margin:0;">
                                Para shows corporativos e contratos:<br>
                                <a href="mailto:shows@menosemais.com.br" style="color: var(--amarelo);">shows@menosemais.com.br</a>
                            </p>
                            <div class="mt-3 pt-3" style="border-top: 1px solid rgba(255,215,0,0.2);">
                                <a href="contactos.php" class="btn-primary-custom" style="display:block; text-align:center; font-size:0.9rem;">
                                    <i class="bi bi-envelope-fill"></i> Falar com Assessoria
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>