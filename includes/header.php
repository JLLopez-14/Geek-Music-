<?php
require_once __DIR__ . '/auth.php';
geek_music_session_start();

$paginaAtual = $paginaAtual ?? '';
$baseUrl = $baseUrl ?? '';
$usuarioLogado = geek_music_auth_user();

function gm_nav_class(string $pagina, string $paginaAtual): string
{
    return $pagina === $paginaAtual ? 'is-active' : '';
}

function gm_aria_current(string $pagina, string $paginaAtual): string
{
    return $pagina === $paginaAtual ? ' aria-current="page"' : '';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Geek Music — descubra músicas, artistas, lançamentos e eventos do universo geek em um só lugar.">
    <title><?php echo htmlspecialchars($tituloPagina ?? 'Geek Music', ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>assets/css/style.css">
    <?php if ($paginaAtual === 'verificar-email'): ?>
        <script src="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>assets/js/email-verification.js" defer></script>
    <?php elseif (in_array($paginaAtual, ['convite-artista', 'admin-convites-artista'], true)): ?>
        <script src="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>assets/js/artist-invitation.js" defer></script>
    <?php endif; ?>
</head>
<body>
    <a class="skip-link" href="#conteudo-principal">Pular para o conteúdo</a>
    <header class="site-header" id="site-header">
        <div class="container header-inner">
            <div class="header-auth">
                <?php if (is_array($usuarioLogado) && (($usuarioLogado['tipo_conta'] ?? '') === 'admin')): ?>
                    <a class="account-button" href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>pages/admin/index.php" aria-label="Painel administrativo" title="Painel administrativo">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true" focusable="false">
                            <path d="M4 5.5h7v5H4v-5Zm9 0h7v5h-7v-5Zm-9 8h7v5H4v-5Zm9 0h7v5h-7v-5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        </svg>
                    </a>
                <?php endif; ?>
                <a class="account-button" href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>pages/<?php echo $usuarioLogado ? 'minha-conta.php' : 'login.php'; ?>" aria-label="<?php echo $usuarioLogado ? 'Minha conta' : 'Entrar na conta'; ?>" title="<?php echo $usuarioLogado ? 'Minha conta' : 'Entrar'; ?>">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true" focusable="false">
                        <path d="M12 12.5a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-6.5 7c0-3.314 2.91-5.5 6.5-5.5s6.5 2.186 6.5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </a>
            </div>
            <a class="brand" href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>index.php" aria-label="Geek Music - Página inicial">
                <img class="brand-logo" src="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>assets/images/logo-geek-music.webp" alt="Logo Geek Music" width="96" height="96">
                <span class="brand-text">Geek <span class="brand-accent">Music</span></span>
            </a>

            <button class="menu-toggle" id="menu-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="Abrir menu">
                <svg class="icon-menu" viewBox="0 0 24 24" width="24" height="24" fill="none" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <svg class="icon-close" viewBox="0 0 24 24" width="24" height="24" fill="none" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </button>

            <nav class="site-nav" id="site-nav" aria-label="Menu principal">
                <ul class="nav-list">
                    <li><a class="nav-link <?php echo gm_nav_class('inicio', $paginaAtual); ?>" href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>index.php"<?php echo gm_aria_current('inicio', $paginaAtual); ?>>Início</a></li>
                    <li><a class="nav-link <?php echo gm_nav_class('musicas', $paginaAtual); ?>" href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>pages/musicas.php"<?php echo gm_aria_current('musicas', $paginaAtual); ?>>Músicas</a></li>
                    <li><a class="nav-link <?php echo gm_nav_class('artistas', $paginaAtual); ?>" href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>pages/artistas.php"<?php echo gm_aria_current('artistas', $paginaAtual); ?>>Artistas</a></li>
                    <li><a class="nav-link <?php echo gm_nav_class('lancamentos', $paginaAtual); ?>" href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>pages/lancamentos.php"<?php echo gm_aria_current('lancamentos', $paginaAtual); ?>>Lançamentos</a></li>
                    <li><a class="nav-link <?php echo gm_nav_class('eventos', $paginaAtual); ?>" href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>pages/eventos.php"<?php echo gm_aria_current('eventos', $paginaAtual); ?>>Eventos</a></li>
                </ul>
            </nav>

            <div class="header-search">
                <form class="search-form" action="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>pages/musicas.php" method="get" role="search">
                    <label class="sr-only" for="busca-site">Buscar música, artista ou obra</label>
                    <span class="search-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none">
                            <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/>
                            <path d="m16.2 16.2 3.3 3.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input class="search-input" type="search" id="busca-site" name="q" placeholder="Buscar música, artista ou obra" autocomplete="off" minlength="2" maxlength="60">
                    <button class="search-submit" type="submit">
                        <span class="search-submit-text">Buscar</span>
                        <svg class="search-submit-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" aria-hidden="true">
                            <path d="M5 12h14m-6-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </header>
    <div class="mobile-search container" id="mobile-search">
        <form class="search-form search-form-mobile" action="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>pages/musicas.php" method="get" role="search">
            <label class="sr-only" for="busca-site-mobile">Buscar música, artista ou obra</label>
            <span class="search-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none">
                    <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/>
                    <path d="m16.2 16.2 3.3 3.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </span>
            <input class="search-input" type="search" id="busca-site-mobile" name="q" placeholder="Buscar música, artista ou obra" autocomplete="off" minlength="2" maxlength="60">
            <button class="search-submit" type="submit">Buscar</button>
        </form>
    </div>
