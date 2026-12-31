    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <a class="brand footer-logo" href="<?php echo htmlspecialchars($baseUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>index.php" aria-label="Geek Music - Página inicial">
                    <img class="brand-logo footer-brand-logo" src="<?php echo htmlspecialchars($baseUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>assets/images/logo-geek-music.webp" alt="Logo Geek Music" width="2000" height="2000">
                    <span class="brand-text">Geek <span class="brand-accent">Music</span></span>
                </a>
                <p class="footer-tagline">Música geek em um só lugar.</p>
                <p class="footer-description">Descubra músicas, artistas, lançamentos e eventos do universo geek com curadoria e links para plataformas oficiais.</p>
            </div>

            <nav class="footer-nav" aria-label="Links do rodapé">
                <p class="footer-title">Navegação</p>
                <ul class="footer-links">
                    <li><a href="<?php echo htmlspecialchars($baseUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>index.php">Início</a></li>
                    <li><a href="<?php echo htmlspecialchars($baseUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>pages/musicas.php">Músicas</a></li>
                    <li><a href="<?php echo htmlspecialchars($baseUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>pages/artistas.php">Artistas</a></li>
                    <li><a href="<?php echo htmlspecialchars($baseUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>pages/lancamentos.php">Lançamentos</a></li>
                    <li><a href="<?php echo htmlspecialchars($baseUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>pages/eventos.php">Eventos</a></li>
                </ul>
            </nav>

            <div class="footer-notes">
                <p class="footer-title">Avisos</p>
                <p class="footer-legal">O Geek Music divulga conteúdos e eventos de terceiros. Não somos organizadores nem responsáveis pela venda de ingressos.</p>
                <p class="footer-legal">Não hospedamos áudio sem autorização. Os links levam às plataformas oficiais.</p>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Geek Music. Todos os direitos reservados.</p>
            <p class="footer-bottom-note">Feito para fãs de música geek.</p>
        </div>
    </footer>

    <?php if (!in_array(($paginaAtual ?? ''), ['verificar-email', 'convite-artista', 'admin-convites-artista'], true)): ?>
        <script src="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.js" defer></script>
    <?php endif; ?>
    <script src="<?php echo htmlspecialchars($baseUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>assets/js/main.js" defer></script>
</body>
</html>
