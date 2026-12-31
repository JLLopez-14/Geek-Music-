<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/artist-invitations.php';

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

$paginaAtual = 'admin-convites-artista';
$tituloPagina = 'Convites para artistas — Geek Music';
$baseUrl = '../../';
$usuario = null;
$pdo = null;
$feedback = null;
$feedbackTipo = 'info';
$linkGerado = null;
$convites = [];
$totalConvites = 0;
$pagina = isset($_GET['pagina']) && is_string($_GET['pagina']) && ctype_digit($_GET['pagina'])
    ? max(1, (int) $_GET['pagina'])
    : 1;
$porPagina = 50;
$csrfCriar = '';
$csrfRevogar = '';

function gm_convite_estado_label(string $estado): string
{
    $estados = [
        'ativo' => 'Ativo',
        'utilizado' => 'Utilizado',
        'expirado' => 'Expirado',
        'revogado' => 'Revogado',
    ];

    return $estados[$estado] ?? 'Indisponível';
}

function gm_convite_estado_classe(string $estado): string
{
    if ($estado === 'ativo') {
        return 'gm-badge--success';
    }
    if ($estado === 'utilizado') {
        return 'gm-badge--neutral';
    }
    if ($estado === 'revogado') {
        return 'gm-badge--danger';
    }

    return 'gm-badge--warning';
}

function gm_convite_data(?string $valor): string
{
    if ($valor === null || trim($valor) === '') {
        return '—';
    }
    $data = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $valor, new DateTimeZone('UTC'));
    return $data ? $data->setTimezone(new DateTimeZone(date_default_timezone_get()))->format('d/m/Y H:i') : '—';
}

try {
    $pdo = geek_music_pdo();
    $usuario = geek_music_require_admin($pdo, '../login.php', '../minha-conta.php');

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        $acao = isset($_POST['acao']) && is_string($_POST['acao']) ? $_POST['acao'] : '';
        $csrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        $formulario = $acao === 'revogar' ? 'convite_artista_revogar' : 'convite_artista_criar';

        if (!geek_music_csrf_validate($formulario, $csrf)) {
            http_response_code(403);
            $feedback = 'Não foi possível validar a operação. Atualize a página e tente novamente.';
            $feedbackTipo = 'erro';
        } elseif ($acao === 'criar') {
            $emailBruto = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
            if (geek_music_convite_artista_normalizar_email($emailBruto) === null) {
                $feedback = 'Informe um endereço de e-mail válido.';
                $feedbackTipo = 'erro';
            } else {
                $usarSimulador = isset($_POST['usar_simulador'])
                    && is_string($_POST['usar_simulador'])
                    && $_POST['usar_simulador'] === 'sim';
                $resultado = geek_music_convite_artista_criar(
                    $pdo,
                    (int) $usuario['id'],
                    $emailBruto,
                    $usarSimulador
                );
                $estado = (string) ($resultado['status'] ?? 'indisponivel');

                if (in_array($estado, ['criado', 'criado_simulado', 'criado_sem_transporte'], true)) {
                    $linkGerado = isset($resultado['link']) && is_string($resultado['link'])
                        ? $resultado['link']
                        : null;
                    if ($estado === 'criado_simulado') {
                        $feedback = 'Convite criado. A mensagem foi registrada no simulador local.';
                        $feedbackTipo = 'sucesso';
                    } elseif ($estado === 'criado_sem_transporte') {
                        $feedback = 'Convite criado. O transporte simulado não está disponível nesta configuração; copie o link agora.';
                        $feedbackTipo = 'info';
                    } else {
                        $feedback = 'Convite criado. Copie o link agora; o token não poderá ser recuperado depois.';
                        $feedbackTipo = 'sucesso';
                    }
                } elseif ($estado === 'convite_ativo_existente') {
                    $feedback = 'Já existe um convite ativo para esse e-mail. Revogue-o ou aguarde a expiração antes de emitir outro.';
                    $feedbackTipo = 'erro';
                } elseif ($estado === 'limite') {
                    $feedback = 'O limite de convites deste administrador nesta hora foi atingido.';
                    $feedbackTipo = 'erro';
                } elseif ($estado === 'simulador_indisponivel') {
                    $feedback = 'O transporte simulado só está disponível em desenvolvimento.';
                    $feedbackTipo = 'erro';
                } else {
                    $feedback = 'Não foi possível criar o convite agora.';
                    $feedbackTipo = 'erro';
                }
            }
        } elseif ($acao === 'revogar') {
            $idBruto = isset($_POST['convite_id']) && is_string($_POST['convite_id'])
                ? $_POST['convite_id']
                : '';
            $conviteId = ctype_digit($idBruto) ? (int) $idBruto : 0;
            $resultado = geek_music_convite_artista_revogar($pdo, (int) $usuario['id'], $conviteId);
            $estado = (string) ($resultado['status'] ?? 'indisponivel');

            if ($estado === 'revogado') {
                $feedback = 'Convite revogado. Agora é possível emitir um novo convite para esse e-mail.';
                $feedbackTipo = 'sucesso';
            } elseif ($estado === 'expirado') {
                $feedback = 'Esse convite já expirou. Agora é possível emitir um novo convite para esse e-mail.';
                $feedbackTipo = 'info';
            } elseif ($estado === 'utilizado') {
                $feedback = 'Um convite utilizado não pode ser revogado.';
                $feedbackTipo = 'erro';
            } elseif ($estado === 'nao_encontrado') {
                $feedback = 'Convite não encontrado.';
                $feedbackTipo = 'erro';
            } else {
                $feedback = 'Não foi possível revogar esse convite.';
                $feedbackTipo = 'erro';
            }
        } else {
            http_response_code(400);
            $feedback = 'Operação inválida.';
            $feedbackTipo = 'erro';
        }

        geek_music_csrf_rotate($formulario);
    }

    $csrfCriar = geek_music_csrf_token('convite_artista_criar');
    $csrfRevogar = geek_music_csrf_token('convite_artista_revogar');
    $resultadoLista = geek_music_convite_artista_listar($pdo, $pagina, $porPagina);
    $convites = $resultadoLista['items'];
    $totalConvites = $resultadoLista['total'];
} catch (Throwable $e) {
    if ($usuario !== null) {
        $feedback = 'Não foi possível carregar os convites agora.';
        $feedbackTipo = 'erro';
    }
}

include __DIR__ . '/../../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-convites-artista">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="../../index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <a href="index.php">Administração</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Convites para artistas</span>
                </nav>
                <p class="eyebrow">Área administrativa</p>
                <h1 class="page-title" id="titulo-convites-artista">Convites para artistas</h1>
                <p class="page-description">Convites individuais vinculados ao e-mail, válidos por sete dias e utilizáveis uma única vez.</p>
            </div>
        </section>

        <section class="section" aria-label="Gerenciamento de convites">
            <div class="container">
                <?php if ($feedback !== null): ?>
                    <div class="alert alert-soft <?php echo $feedbackTipo === 'erro' ? 'alert-error' : ($feedbackTipo === 'sucesso' ? 'alert-success' : 'alert-info'); ?> gm-alert" role="<?php echo $feedbackTipo === 'erro' ? 'alert' : 'status'; ?>">
                        <span class="gm-alert-icon" aria-hidden="true"><?php echo $feedbackTipo === 'erro' ? '!' : ($feedbackTipo === 'sucesso' ? '✓' : 'i'); ?></span>
                        <p class="gm-alert-text"><?php echo htmlspecialchars($feedback, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($linkGerado !== null): ?>
                    <section class="card gm-account-card" aria-labelledby="titulo-link-convite">
                        <div class="card-body">
                            <h2 class="gm-subtitle" id="titulo-link-convite">Link do convite recém-criado</h2>
                            <p class="gm-inline-note">Copie agora. O token original não fica armazenado para recuperação posterior.</p>
                            <div class="auth-field">
                                <label class="auth-label" for="link-convite-gerado">Link individual</label>
                                <input class="auth-input" id="link-convite-gerado" type="text" readonly value="<?php echo htmlspecialchars($linkGerado, ENT_QUOTES, 'UTF-8'); ?>" data-invite-link>
                            </div>
                            <button class="btn-geek btn-secondary-geek btn-sm-geek" type="button" data-copy-invite>Copiar link</button>
                            <span class="gm-inline-note" role="status" aria-live="polite" data-copy-invite-status></span>
                        </div>
                    </section>
                <?php endif; ?>

                <div class="gm-account-layout">
                    <section class="card gm-account-card" aria-labelledby="titulo-criar-convite">
                        <div class="card-body">
                            <p class="eyebrow">Novo convite</p>
                            <h2 class="gm-card-title" id="titulo-criar-convite">Convidar artista</h2>
                            <p class="gm-card-description">O endereço precisa corresponder à conta utilizada no resgate. A confirmação de e-mail e a aceitação explícita continuam obrigatórias.</p>
                            <form action="convites-artista.php" method="post" class="auth-form">
                                <input type="hidden" name="acao" value="criar">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfCriar, ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="auth-field">
                                    <label class="auth-label" for="email-destinatario-convite">E-mail do destinatário</label>
                                    <input class="auth-input" id="email-destinatario-convite" name="email" type="email" maxlength="190" required>
                                </div>
                                <?php if (getenv('GEEK_MUSIC_ENV') === 'development'): ?>
                                    <label class="auth-choice-option" for="usar-simulador-convite">
                                        <input id="usar-simulador-convite" type="checkbox" name="usar_simulador" value="sim">
                                        <span>Registrar mensagem no simulador local de e-mail</span>
                                    </label>
                                <?php else: ?>
                                    <p class="gm-inline-note">O transporte simulado de e-mail está disponível somente em desenvolvimento.</p>
                                <?php endif; ?>
                                <div class="auth-actions">
                                    <button class="btn-geek btn-primary-geek" type="submit">Criar convite</button>
                                </div>
                            </form>
                            <p class="gm-inline-note">Limite técnico: até <?php echo GEEK_MUSIC_CONVITES_LIMITE_ADMIN_HORA; ?> convites criados por administrador por hora.</p>
                        </div>
                    </section>

                    <section class="card gm-account-card" aria-labelledby="titulo-lista-convites">
                        <div class="card-body">
                            <div class="gm-section-head">
                                <div>
                                    <p class="eyebrow">Histórico</p>
                                    <h2 class="gm-card-title" id="titulo-lista-convites">Convites emitidos</h2>
                                </div>
                                <span class="badge gm-badge gm-badge--outline"><?php echo htmlspecialchars((string) $totalConvites, ENT_QUOTES, 'UTF-8'); ?> total</span>
                            </div>
                            <?php if ($convites === []): ?>
                                <div class="gm-empty-state" role="status">
                                    <h3 class="gm-empty-title">Nenhum convite encontrado</h3>
                                    <p class="gm-empty-text">Convites emitidos aparecerão aqui com seus estados atuais.</p>
                                </div>
                            <?php else: ?>
                                <div class="gm-music-list">
                                    <?php foreach ($convites as $convite): ?>
                                        <?php $estadoConvite = geek_music_convite_artista_estado($convite); ?>
                                        <article class="gm-music-item card">
                                            <div class="gm-music-body">
                                                <div class="gm-music-top">
                                                    <p class="gm-music-title"><?php echo htmlspecialchars((string) $convite['destinatario_email'], ENT_QUOTES, 'UTF-8'); ?></p>
                                                    <span class="badge gm-badge <?php echo htmlspecialchars(gm_convite_estado_classe($estadoConvite), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(gm_convite_estado_label($estadoConvite), ENT_QUOTES, 'UTF-8'); ?></span>
                                                </div>
                                                <p class="gm-music-meta">Criado: <?php echo htmlspecialchars(gm_convite_data((string) $convite['criado_em']), ENT_QUOTES, 'UTF-8'); ?> · Expira: <?php echo htmlspecialchars(gm_convite_data((string) $convite['expira_em']), ENT_QUOTES, 'UTF-8'); ?></p>
                                                <p class="gm-music-meta">Responsável: <?php echo htmlspecialchars((string) ($convite['administrador_nome'] ?? 'Administrador'), ENT_QUOTES, 'UTF-8'); ?></p>
                                                <?php if ($convite['utilizado_em'] !== null): ?>
                                                    <p class="gm-music-meta">Utilizado: <?php echo htmlspecialchars(gm_convite_data((string) $convite['utilizado_em']), ENT_QUOTES, 'UTF-8'); ?><?php if ($convite['usuario_associado_id'] !== null): ?> · Conta associada #<?php echo htmlspecialchars((string) $convite['usuario_associado_id'], ENT_QUOTES, 'UTF-8'); ?><?php endif; ?></p>
                                                <?php elseif ($convite['revogado_em'] !== null): ?>
                                                    <p class="gm-music-meta">Revogado: <?php echo htmlspecialchars(gm_convite_data((string) $convite['revogado_em']), ENT_QUOTES, 'UTF-8'); ?></p>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($estadoConvite === 'ativo'): ?>
                                                <form action="convites-artista.php" method="post">
                                                    <input type="hidden" name="acao" value="revogar">
                                                    <input type="hidden" name="convite_id" value="<?php echo htmlspecialchars((string) $convite['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfRevogar, ENT_QUOTES, 'UTF-8'); ?>">
                                                    <button class="btn-geek btn-secondary-geek btn-sm-geek" type="submit">Revogar</button>
                                                </form>
                                            <?php endif; ?>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                                <?php
                                $totalPaginas = max(1, (int) ceil($totalConvites / $porPagina));
                                ?>
                                <?php if ($totalPaginas > 1): ?>
                                    <nav class="pagination" aria-label="Paginação de convites">
                                        <?php if ($pagina > 1): ?><a class="btn-geek btn-secondary-geek btn-sm-geek" href="convites-artista.php?pagina=<?php echo $pagina - 1; ?>">Anterior</a><?php endif; ?>
                                        <span class="gm-inline-note">Página <?php echo $pagina; ?> de <?php echo $totalPaginas; ?></span>
                                        <?php if ($pagina < $totalPaginas): ?><a class="btn-geek btn-secondary-geek btn-sm-geek" href="convites-artista.php?pagina=<?php echo $pagina + 1; ?>">Próxima</a><?php endif; ?>
                                    </nav>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>
                <p class="gm-inline-note"><a class="auth-inline-link" href="index.php">Voltar ao painel administrativo</a></p>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
