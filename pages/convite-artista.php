<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/artist-invitations.php';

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

$paginaAtual = 'convite-artista';
$tituloPagina = 'Convite para artista — Geek Music';
$baseUrl = '../';
$pdo = null;
$usuario = null;
$feedback = null;
$feedbackTipo = 'info';
$feedbackContexto = 'link';
$csrfPreparar = '';
$csrfUtilizar = '';
$convitePreparado = false;
$resgateConcluido = false;
$statusContexto = null;
$resultadoUtilizacao = null;

function gm_convite_feedback(string $status): array
{
    $mensagens = [
        'preparado' => ['O convite foi preparado nesta sessão. Ele ainda não foi utilizado.', 'sucesso'],
        'invalido' => ['Este convite não está disponível. Solicite um novo link à administração.', 'erro'],
        'expirado' => ['Este convite expirou. Solicite um novo link à administração.', 'erro'],
        'revogado' => ['Este convite foi revogado e não pode ser utilizado.', 'erro'],
        'utilizado' => ['Este convite já foi utilizado.', 'info'],
        'ja_utilizado' => ['Este convite já foi utilizado.', 'info'],
        'email_pendente' => ['Confirme o e-mail desta conta em Minha Conta e retorne ao convite.', 'info'],
        'email_divergente' => ['Entre com a conta que corresponde a este convite. O endereço precisa estar verificado.', 'erro'],
        'administrador' => ['Contas administrativas não podem ser convertidas em contas de artista por convite.', 'erro'],
        'conta_indisponivel' => ['A conta atual não pode utilizar este convite.', 'erro'],
        'confirmacao_pendente' => ['Confirme abaixo para utilizar o convite. Esta ação não aprova o perfil nem libera publicação.', 'info'],
        'falha_perfil' => ['Não foi possível preparar o perfil. Nenhuma alteração foi aplicada; tente novamente.', 'erro'],
        'falha' => ['Não foi possível utilizar o convite. Nenhuma alteração foi aplicada; tente novamente.', 'erro'],
        'invalida' => ['Não foi possível validar o envio. Atualize a página e tente novamente.', 'erro'],
        'indisponivel' => ['Não foi possível carregar o convite agora. Tente novamente mais tarde.', 'erro'],
    ];

    return $mensagens[$status] ?? $mensagens['indisponivel'];
}

try {
    $pdo = geek_music_pdo();
    if (geek_music_is_logged_in()) {
        $usuario = geek_music_require_active_account($pdo, 'login.php');
    }

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        $acao = isset($_POST['acao']) && is_string($_POST['acao']) ? $_POST['acao'] : '';
        if ($acao === 'preparar') {
            $csrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
                ? $_POST['csrf_token']
                : '';
            $token = isset($_POST['token']) && is_string($_POST['token'])
                ? $_POST['token']
                : '';

            if (!geek_music_csrf_validate('convite_artista_preparar', $csrf)) {
                http_response_code(403);
                $feedbackContexto = 'link';
                list($feedback, $feedbackTipo) = gm_convite_feedback('invalida');
            } else {
                $resultado = geek_music_convite_artista_contexto_preparar($pdo, $token);
                $feedbackContexto = 'link';
                list($feedback, $feedbackTipo) = gm_convite_feedback((string) ($resultado['status'] ?? 'indisponivel'));
            }
            geek_music_csrf_rotate('convite_artista_preparar');
        } elseif ($acao === 'utilizar') {
            $csrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
                ? $_POST['csrf_token']
                : '';
            if (!geek_music_csrf_validate('convite_artista_utilizar', $csrf)) {
                http_response_code(403);
                $feedbackContexto = 'resgate';
                list($feedback, $feedbackTipo) = gm_convite_feedback('invalida');
            } else {
                $usuario = geek_music_require_active_account($pdo, 'login.php');
                $tokenHash = geek_music_convite_artista_contexto_hash();
                if ($tokenHash === null) {
                    $feedbackContexto = 'link';
                    list($feedback, $feedbackTipo) = gm_convite_feedback('invalido');
                } else {
                    $resultadoUtilizacao = geek_music_convite_artista_utilizar(
                        $pdo,
                        (int) $usuario['id'],
                        $tokenHash
                    );
                    $feedbackContexto = 'resgate';
                    if (
                        ($resultadoUtilizacao['status'] ?? '') === 'utilizado'
                        && array_key_exists('perfil_reutilizado', $resultadoUtilizacao)
                    ) {
                        $resgateConcluido = true;
                        $feedback = 'Convite utilizado. Sua conta está como artista; isso não aprova o perfil nem libera publicação.';
                        $feedbackTipo = 'sucesso';
                    } else {
                        list($feedback, $feedbackTipo) = gm_convite_feedback((string) ($resultadoUtilizacao['status'] ?? 'falha'));
                    }
                    $usuario = geek_music_fetch_authenticated_user($pdo);
                }
            }
            geek_music_csrf_rotate('convite_artista_utilizar');
        } else {
            http_response_code(400);
            $feedbackContexto = 'link';
            list($feedback, $feedbackTipo) = gm_convite_feedback('indisponivel');
        }
    }

    $csrfPreparar = geek_music_csrf_token('convite_artista_preparar');
    $csrfUtilizar = geek_music_csrf_token('convite_artista_utilizar');
    $hashContexto = geek_music_convite_artista_contexto_hash();
    if ($hashContexto !== null) {
        $convitePreparado = geek_music_convite_artista_contexto_disponivel($pdo);
        if ($convitePreparado && $usuario !== null) {
            $statusContexto = geek_music_convite_artista_contexto_status(
                $pdo,
                (int) $usuario['id'],
                $hashContexto
            );
            if ($feedback === null || $feedbackContexto !== 'resgate') {
                list($feedback, $feedbackTipo) = gm_convite_feedback($statusContexto);
                $feedbackContexto = 'resgate';
            }
        }
    }
} catch (Throwable $e) {
    $feedbackContexto = 'link';
    list($feedback, $feedbackTipo) = gm_convite_feedback('indisponivel');
}

include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-convite-artista">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="../index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Convite para artista</span>
                </nav>
                <p class="eyebrow">Beta fechado</p>
                <h1 class="page-title" id="titulo-convite-artista">Convite para artista</h1>
                <p class="page-description">Um convite habilita a elegibilidade para solicitar aprovação; não aprova o perfil nem libera publicação.</p>
            </div>
        </section>

        <section class="auth-section" aria-label="Resgate de convite para artista">
            <div class="container">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <p class="eyebrow">Convite individual</p>
                        <h2 class="auth-card-title">Participe do beta fechado</h2>
                        <p class="auth-hint" id="invite-link-status" role="status" aria-live="polite">
                            O convite precisa ser confirmado após entrar com uma conta ativa e verificar o e-mail correspondente.
                        </p>
                    </div>

                    <?php if ($feedback !== null): ?>
                        <div class="auth-message auth-message--<?php echo $feedbackTipo === 'erro' ? 'erro' : ($feedbackTipo === 'sucesso' ? 'sucesso' : 'info'); ?>" role="<?php echo $feedbackTipo === 'erro' ? 'alert' : 'status'; ?>" aria-live="polite">
                            <span class="auth-message-icon" aria-hidden="true"><?php echo $feedbackTipo === 'erro' ? '!' : ($feedbackTipo === 'sucesso' ? '✓' : 'i'); ?></span>
                            <p><?php echo htmlspecialchars($feedback, ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!$convitePreparado): ?>
                        <form class="auth-form" action="convite-artista.php" method="post" data-invite-prepare-form hidden>
                            <input type="hidden" name="acao" value="preparar">
                            <input type="hidden" name="token" value="">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfPreparar, ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="auth-actions">
                                <button class="btn-geek btn-primary-geek" type="submit" data-invite-prepare-submit disabled>Continuar com este convite</button>
                            </div>
                        </form>
                    <?php endif; ?>

                    <?php if ($resgateConcluido): ?>
                        <div class="auth-actions">
                            <a class="btn-geek btn-primary-geek" href="minha-conta.php">Ir para Minha Conta</a>
                        </div>
                    <?php elseif (!$convitePreparado && $feedbackContexto === 'link'): ?>
                        <p class="auth-footer-note">
                            Recebeu um convite? Abra o link completo. Sem um convite válido, você ainda pode criar uma conta de artista, mas não poderá solicitar aprovação durante o beta.
                        </p>
                    <?php elseif ($convitePreparado && $usuario === null): ?>
                        <div class="auth-actions">
                            <a class="btn-geek btn-primary-geek" href="login.php">Entrar para continuar</a>
                        </div>
                        <p class="auth-footer-note">Se ainda não tem conta, cadastre-se com o e-mail destinatário do convite. Depois entre, confirme esse endereço e retome o convite em Minha Conta.</p>
                    <?php elseif ($convitePreparado && $statusContexto === 'email_pendente'): ?>
                        <p class="auth-footer-note"><a class="auth-inline-link" href="minha-conta.php">Ir para Minha Conta e confirmar o e-mail</a>. O convite permanece associado temporariamente a esta sessão.</p>
                    <?php elseif ($convitePreparado && $statusContexto === 'email_divergente'): ?>
                        <p class="auth-footer-note">Saia da conta, entre com a conta correspondente e reabra o link original do convite. O endereço do destinatário não é exibido nesta página.</p>
                    <?php elseif ($convitePreparado && $statusContexto === 'administrador'): ?>
                        <p class="auth-footer-note">Entre com uma conta comum ou de artista. Contas administrativas não podem ser convertidas.</p>
                    <?php elseif ($convitePreparado && $statusContexto === 'confirmacao_pendente'): ?>
                        <form class="auth-form" action="convite-artista.php" method="post">
                            <input type="hidden" name="acao" value="utilizar">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfUtilizar, ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="auth-actions">
                                <button class="btn-geek btn-primary-geek" type="submit">Confirmar e utilizar convite</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
