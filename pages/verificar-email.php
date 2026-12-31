<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/email-verification.php';

geek_music_session_start();

header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store, private');
header('X-Robots-Tag: noindex, nofollow');
header(
    "Content-Security-Policy: default-src 'self'; "
    . "script-src 'self'; "
    . "style-src 'self' https://cdn.jsdelivr.net; "
    . "img-src 'self' data:; "
    . "font-src 'self' data: https://cdn.jsdelivr.net; "
    . "connect-src 'self'; "
    . "form-action 'self'; "
    . "base-uri 'self'; "
    . "object-src 'none'; "
    . "frame-ancestors 'none'"
);

$paginaAtual = 'verificar-email';
$tituloPagina = 'Confirmar e-mail — Geek Music';
$baseUrl = '../';

$token = '';
$csrf = '';
$statusConfirmacao = 'invalida';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    try {
        $pdo = geek_music_pdo();
        $tokenBruto = $_POST['token'] ?? '';
        $csrfBruto = $_POST['csrf_token'] ?? '';
        $token = is_string($tokenBruto) ? $tokenBruto : '';
        $csrf = is_string($csrfBruto) ? $csrfBruto : '';

        if (!geek_music_csrf_validate('email_verification_confirm', $csrf)) {
            http_response_code(403);
            $statusConfirmacao = 'csrf';
        } elseif (geek_music_email_verificacao_confirmar($pdo, $token)) {
            geek_music_csrf_rotate('email_verification_confirm');
            $statusConfirmacao = 'confirmado';
        } else {
            geek_music_csrf_rotate('email_verification_confirm');
            $statusConfirmacao = 'invalida';
        }
    } catch (Throwable $e) {
        $statusConfirmacao = 'indisponivel';
    }
} else {
    // O token vem no fragmento (#token=...), que não é enviado na requisição HTTP.
    // O JavaScript local transfere-o ao formulário POST e remove-o da barra de endereço.
    $statusConfirmacao = 'aguardando';
}

$csrfToken = geek_music_csrf_token('email_verification_confirm');
include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-verificacao">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="../index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Confirmar e-mail</span>
                </nav>
                <p class="eyebrow">Conta</p>
                <h1 class="page-title" id="titulo-verificacao">Confirmação de e-mail</h1>
            </div>
        </section>

        <section class="auth-section" aria-label="Confirmação de e-mail">
            <div class="container">
                <div class="auth-card">
                    <?php if ($statusConfirmacao === 'aguardando'): ?>
                        <div class="auth-card-header">
                            <p class="eyebrow">Verificação</p>
                            <h2 class="auth-card-title">Confirme seu e-mail</h2>
                            <p class="auth-hint" id="email-verification-status" role="status" aria-live="polite">Preparando confirmação segura do link.</p>
                        </div>
                        <form class="auth-form" action="verificar-email.php" method="post" data-email-verification-form hidden>
                            <input type="hidden" name="token" value="">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="auth-actions">
                                <button class="btn-geek btn-primary-geek" type="submit" data-email-verification-submit disabled>Confirmar e-mail</button>
                            </div>
                        </form>
                        <noscript><p class="auth-field-error">Ative JavaScript para confirmar este link com segurança. A confirmação continuará exigindo o envio protegido por POST.</p></noscript>
                    <?php elseif ($statusConfirmacao === 'confirmado'): ?>
                        <div class="auth-message auth-message--sucesso" role="status" aria-live="polite">
                            <span class="auth-message-icon" aria-hidden="true">✓</span>
                            <p>Seu e-mail foi confirmado. Você já pode continuar usando sua conta.</p>
                        </div>
                        <p class="auth-footer-note"><a class="auth-inline-link" href="login.php">Ir para o login</a></p>
                    <?php elseif ($statusConfirmacao === 'csrf'): ?>
                        <div class="auth-message auth-message--erro" role="alert">
                            <span class="auth-message-icon" aria-hidden="true">!</span>
                            <p>Não foi possível validar o envio. Atualize a página e tente novamente.</p>
                        </div>
                    <?php elseif ($statusConfirmacao === 'indisponivel'): ?>
                        <div class="auth-message auth-message--erro" role="alert">
                            <span class="auth-message-icon" aria-hidden="true">!</span>
                            <p>Não foi possível confirmar seu e-mail agora. Tente novamente mais tarde.</p>
                        </div>
                    <?php else: ?>
                        <div class="auth-message auth-message--erro" role="alert">
                            <span class="auth-message-icon" aria-hidden="true">!</span>
                            <p>Este link é inválido, expirou ou já foi utilizado. Entre na conta para solicitar um novo envio.</p>
                        </div>
                        <p class="auth-footer-note"><a class="auth-inline-link" href="login.php">Ir para o login</a></p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
