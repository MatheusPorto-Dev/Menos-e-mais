<?php
// includes/footer.php
$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>

<!-- FOOTER -->
<footer class="site-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <h5 class="footer-brand">Menos é Mais</h5>
                <p class="footer-desc">O grupo de pagode que conquistou o Brasil com muito samba, amor e simplicidade. Menos é Mais mesmo!</p>
                <div class="social-links mt-3">
                    <a href="https://www.instagram.com/grupomenosemais/" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://www.youtube.com/@menosemaisoficial" title="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="https://open.spotify.com/intl-pt/artist/6vTqEFbTtTRJsuIpzZgjxi" title="Spotify"><i class="bi bi-spotify"></i></a>
                    <a href="https://www.tiktok.com/@grupomenosemais" title="TikTok"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <h6 class="footer-heading">Navegação</h6>
                <ul class="footer-links">
                    <li><a href="<?= $base ?>index.php">Início</a></li>
                    <li><a href="<?= $base ?>sobre.php">Sobre</a></li>
                    <li><a href="<?= $base ?>albuns.php">Álbuns</a></li>
                    <li><a href="<?= $base ?>tour.php">Tour</a></li>
                    <li><a href="<?= $base ?>contactos.php">Contactos</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <h6 class="footer-heading">Minha Conta</h6>
                <ul class="footer-links">
                    <li><a href="<?= $base ?>loja.php">Loja</a></li>
                    <li><a href="<?= $base ?>cart.php">Carrinho</a></li>
                    <li><a href="<?= $base ?>profile.php">Perfil</a></li>
                    <li><a href="<?= $base ?>login.php">Login</a></li>
                    <li><a href="<?= $base ?>register.php">Registar</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-heading">Contacto</h6>
                <ul class="footer-contact">
                    <li><i class="bi bi-envelope-fill"></i> contato@menosemais.com.br</li>
                    <li><i class="bi bi-telephone-fill"></i> +55 (11) 99999-9999</li>
                    <li><i class="bi bi-geo-alt-fill"></i> São Paulo, Brasil</li>
                </ul>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="footer-copy mb-0">&copy; <?= date('Y') ?> Menos é Mais. Todos os direitos reservados.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="footer-copy mb-0">Feito com </i>  muito pagode!</p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?= $base ?>js/main.js"></script>
</body>
</html>