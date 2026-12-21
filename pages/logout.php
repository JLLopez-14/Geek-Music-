<?php
/**
 * Logout real (ETAPA 2).
 * - Exige usuário autenticado.
 * - Aceita apenas POST com token CSRF válido.
 * - Encerra sessão e remove dados de autenticação.
 */

require_once __DIR__ . '/../includes/auth.php';

geek_music_session_start();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    // Não permite logout por GET sem proteção.
    if (geek_music_is_logged_in()) {
        header('Location: minha-conta.php');
    } else {
        header('Location: login.php');
    }
    exit;
}

if (!geek_music_is_logged_in()) {
    header('Location: login.php');
    exit;
}

$csrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
if (!geek_music_csrf_validate('logout', $csrf)) {
    // Token inválido/ausente: não encerra sessão.
    http_response_code(403);
    $paginaAtual = '';
    $tituloPagina = 'Saída não autorizada — Geek Music';
    $baseUrl = '../';
    include __DIR__ . '/../includes/header.php';
    ?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-logout-erro">
            <div class="container">
                <p class="eyebrow">Conta</p>
                <h1 class="page-title" id="titulo-logout-erro">Não foi possível sair</h1>
                <p class="page-description">A solicitação de saída não pôde ser validada. Tente novamente pelo botão "Sair".</p>
                <p><a class="btn-geek btn-secondary-geek" href="minha-conta.php">Voltar para minha conta</a></p>
            </div>
        </section>
    </main>
    <?php
    include __DIR__ . '/../includes/footer.php';
    exit;
}

geek_music_logout_user();
geek_music_session_start(); // nova sessão limpa apenas para transportar mensagem via query não é necessário; usamos query string.
geek_music_csrf_rotate('login');

header('Location: login.php?logout=1');
exit;