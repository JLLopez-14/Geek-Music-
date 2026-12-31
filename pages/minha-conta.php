<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/email-verification.php';
require_once __DIR__ . '/../includes/artist-invitations.php';

geek_music_session_start();

$paginaAtual = 'minha-conta';
$tituloPagina = 'Minha conta — Geek Music';
$baseUrl = '../';

$erroConta = null;
$usuario = null;
$perfilArtista = null;
$generos = [];
$links = [];
$musicasArtista = [];
$solicitacaoAprovacao = null;
$logoutCsrf = '';
$emailVerificationCsrf = '';
$emailVerificationFeedback = null;
$emailVerificationFeedbackType = 'info';
$conviteArtistaRetomar = false;
$elegibilidadeAprovacao = ['elegivel' => false, 'status' => 'nao_artista'];

function gm_formatar_data_br(?string $data): string
{
    if (!$data) {
        return '';
    }
    $dt = DateTime::createFromFormat('Y-m-d', substr($data, 0, 10));
    if (!$dt) {
        return '';
    }
    return $dt->format('d/m/Y');
}

function gm_tipo_conta_label(string $tipo): string
{
    $map = [
        'comum' => 'Usuário comum',
        'artista' => 'Artista',
        'admin' => 'Administrador',
    ];
    return $map[$tipo] ?? ucfirst($tipo);
}

function gm_status_conta_label(string $status): string
{
    $map = [
        'ativo' => 'Ativa',
        'bloqueado' => 'Bloqueada',
        'excluido' => 'Excluída',
    ];
    return $map[$status] ?? ucfirst($status);
}

function gm_status_aprovacao_label(string $status): string
{
    $map = [
        'nao_solicitado' => 'Não solicitado',
        'pendente' => 'Pendente',
        'aprovado' => 'Aprovado',
        'rejeitado' => 'Rejeitado',
    ];
    return $map[$status] ?? ucfirst(str_replace('_', ' ', $status));
}

function gm_status_aprovacao_badge_class(string $status): string
{
    if ($status === 'aprovado') {
        return 'gm-badge--success';
    }
    if ($status === 'rejeitado') {
        return 'gm-badge--danger';
    }
    if ($status === 'pendente') {
        return 'gm-badge--warning';
    }
    return 'gm-badge--neutral';
}

function gm_status_conta_badge_class(string $status): string
{
    if ($status === 'ativo') {
        return 'gm-badge--success';
    }
    if ($status === 'bloqueado' || $status === 'excluido') {
        return 'gm-badge--danger';
    }
    return 'gm-badge--neutral';
}

function gm_status_publicacao_label(string $status): string
{
    $map = [
        'rascunho' => 'Rascunho',
        'publicada' => 'Publicada',
        'oculta' => 'Oculta',
        'bloqueada' => 'Bloqueada',
    ];
    return $map[$status] ?? ucfirst($status);
}

function gm_status_publicacao_badge_class(string $status): string
{
    if ($status === 'publicada') {
        return 'gm-badge--success';
    }
    if ($status === 'bloqueada') {
        return 'gm-badge--danger';
    }
    if ($status === 'rascunho' || $status === 'oculta') {
        return 'gm-badge--warning';
    }
    return 'gm-badge--neutral';
}

try {
    $pdo = geek_music_pdo();
    $usuario = geek_music_require_active_account($pdo, 'login.php');
    $logoutCsrf = geek_music_csrf_token('logout');
    $emailVerificationCsrf = geek_music_csrf_token('email_verification_resend');
    $convitesDisponiveis = geek_music_convite_artista_schema_disponivel($pdo);
    $conviteArtistaRetomar = $convitesDisponiveis
        && ($usuario['tipo_conta'] ?? '') !== 'admin'
        && geek_music_convite_artista_contexto_disponivel($pdo);
    if (($usuario['tipo_conta'] ?? '') === 'artista' && $convitesDisponiveis) {
        $elegibilidadeAprovacao = geek_music_artista_elegibilidade_aprovacao($pdo, (int) $usuario['id']);
    } elseif (!$convitesDisponiveis) {
        $elegibilidadeAprovacao = ['elegivel' => false, 'status' => 'schema_indisponivel'];
    }

    if (
        ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
        && isset($_POST['acao'])
        && is_string($_POST['acao'])
        && $_POST['acao'] === 'reenviar_verificacao_email'
    ) {
        $csrfVerificacao = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
            ? $_POST['csrf_token']
            : '';

        if (!geek_music_csrf_validate('email_verification_resend', $csrfVerificacao)) {
            http_response_code(403);
            $emailVerificationFeedback = 'Não foi possível validar o envio. Atualize a página e tente novamente.';
            $emailVerificationFeedbackType = 'erro';
        } else {
            $resultadoVerificacao = geek_music_email_verificacao_emitir(
                $pdo,
                (int) $usuario['id'],
                (string) ($_SERVER['REMOTE_ADDR'] ?? '')
            );
            $statusEnvio = (string) ($resultadoVerificacao['status'] ?? 'indisponivel');

            if ($statusEnvio === 'enviado') {
                $emailVerificationFeedback = 'A mensagem de confirmação foi registrada no simulador local de e-mail.';
                $emailVerificationFeedbackType = 'sucesso';
            } elseif ($statusEnvio === 'ja_verificado') {
                $emailVerificationFeedback = 'O e-mail desta conta já está confirmado.';
                $emailVerificationFeedbackType = 'info';
            } elseif ($statusEnvio === 'limite') {
                $emailVerificationFeedback = 'Aguarde antes de solicitar outra mensagem de confirmação.';
                $emailVerificationFeedbackType = 'erro';
            } else {
                $emailVerificationFeedback = 'Não foi possível preparar a mensagem agora. Tente novamente mais tarde.';
                $emailVerificationFeedbackType = 'erro';
            }
        }

        geek_music_csrf_rotate('email_verification_resend');
        $emailVerificationCsrf = geek_music_csrf_token('email_verification_resend');
    }

    $usuarioId = (int) $usuario['id'];
    $tipoConta = (string) ($usuario['tipo_conta'] ?? '');

    // Não confia no tipo da sessão: usa o tipo atual do banco.
    if ($tipoConta === 'artista') {
        $stmtPerfil = $pdo->prepare(
            'SELECT id, usuario_id, nome_artistico, slug, biografia, foto_url, independente, status_aprovacao, aprovado_em
             FROM perfis_artistas
             WHERE usuario_id = :usuario_id
             LIMIT 1'
        );
        $stmtPerfil->execute([':usuario_id' => $usuarioId]);
        $perfil = $stmtPerfil->fetch(PDO::FETCH_ASSOC);
        $perfilArtista = is_array($perfil) ? $perfil : null;

        if ($perfilArtista) {
            $perfilId = (int) $perfilArtista['id'];

            $stmtGeneros = $pdo->prepare(
                'SELECT g.nome
                 FROM artista_generos ag
                 INNER JOIN generos g ON g.id = ag.genero_id
                 WHERE ag.perfil_artista_id = :perfil_id
                 ORDER BY ag.ordem ASC, g.nome ASC'
            );
            $stmtGeneros->execute([':perfil_id' => $perfilId]);
            $generos = array_values(array_filter(array_map(static function ($row) {
                return is_array($row) ? (string) ($row['nome'] ?? '') : '';
            }, $stmtGeneros->fetchAll(PDO::FETCH_ASSOC))));

            $stmtLinks = $pdo->prepare(
                'SELECT tipo, rotulo, url
                 FROM artista_links
                 WHERE perfil_artista_id = :perfil_id
                 ORDER BY ordem ASC, id ASC'
            );
            $stmtLinks->execute([':perfil_id' => $perfilId]);
            $links = array_values(array_filter(array_map(static function ($row) {
                if (!is_array($row)) {
                    return null;
                }
                $label = trim((string) ($row['rotulo'] ?? ''));
                $url = trim((string) ($row['url'] ?? ''));
                if ($label === '' || $url === '') {
                    return null;
                }
                return ['label' => $label, 'url' => $url];
            }, $stmtLinks->fetchAll(PDO::FETCH_ASSOC))));

            $stmtSol = $pdo->prepare(
                'SELECT status, canal_youtube_url, musica_comprovacao_url, comprovante_visualizacoes_url,
                        inscritos_canal_declarados, visualizacoes_musica_declaradas, declaracao_sem_ia,
                        resposta_admin, enviado_em, avaliado_em
                 FROM solicitacoes_aprovacao_artista
                 WHERE perfil_artista_id = :perfil_id
                 ORDER BY enviado_em DESC, id DESC
                 LIMIT 1'
            );
            $stmtSol->execute([':perfil_id' => $perfilId]);
            $sol = $stmtSol->fetch(PDO::FETCH_ASSOC);
            $solicitacaoAprovacao = is_array($sol) ? $sol : null;

            // Somente músicas do perfil vinculado ao usuário autenticado.
            $stmtMusicas = $pdo->prepare(
                'SELECT m.id, m.titulo, m.capa_url, m.link_ouvir, m.status_publicacao, m.data_lancamento,
                        GROUP_CONCAT(DISTINCT g.nome ORDER BY mg.ordem ASC, g.nome ASC SEPARATOR ", ") AS generos,
                        (
                            SELECT o.nome
                            FROM musica_obras mo
                            INNER JOIN obras o ON o.id = mo.obra_id
                            WHERE mo.musica_id = m.id
                            ORDER BY (mo.papel = "principal") DESC, o.nome ASC
                            LIMIT 1
                        ) AS obra_nome
                 FROM musicas m
                 LEFT JOIN musica_generos mg ON mg.musica_id = m.id
                 LEFT JOIN generos g ON g.id = mg.genero_id
                 WHERE m.perfil_artista_id = :perfil_id
                 GROUP BY m.id, m.titulo, m.capa_url, m.link_ouvir, m.status_publicacao, m.data_lancamento, m.criado_em
                 ORDER BY m.criado_em DESC, m.id DESC'
            );
            $stmtMusicas->execute([':perfil_id' => $perfilId]);
            $musicasArtista = $stmtMusicas->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }
    }
} catch (Throwable $e) {
    // Não expõe erro interno/credenciais.
    $erroConta = 'Não foi possível carregar os dados da sua conta agora. Tente novamente em instantes.';
}

$tipoConta = (string) ($usuario['tipo_conta'] ?? '');
$ehArtista = ($tipoConta === 'artista');
$nomeExibicao = $ehArtista && $perfilArtista ? (string) ($perfilArtista['nome_artistico'] ?? $usuario['nome']) : (string) ($usuario['nome'] ?? 'Usuário');
$foto = $ehArtista && $perfilArtista ? (string) ($perfilArtista['foto_url'] ?? '') : '';
$descricao = $ehArtista && $perfilArtista ? (string) ($perfilArtista['biografia'] ?? '') : '';
$estiloResumo = $ehArtista ? (count($generos) > 0 ? implode(' • ', array_slice($generos, 0, 3)) : 'Artista geek') : 'Conta pessoal';
$statusAprovacao = $ehArtista && $perfilArtista ? (string) ($perfilArtista['status_aprovacao'] ?? 'nao_solicitado') : '';
$statusAprovacaoLabel = $statusAprovacao !== '' ? gm_status_aprovacao_label($statusAprovacao) : '';
$aprovadoParaPublicar = $ehArtista && $perfilArtista && $statusAprovacao === 'aprovado';
$tipoContaLabel = gm_tipo_conta_label($tipoConta);
$statusConta = (string) ($usuario['status_conta'] ?? '');
$statusContaLabel = gm_status_conta_label($statusConta);
$dataNascimentoBr = gm_formatar_data_br(isset($usuario['data_nascimento']) ? (string) $usuario['data_nascimento'] : null);
$iniciais = '';
if ($nomeExibicao !== '') {
    $partes = preg_split('/\s+/u', trim($nomeExibicao)) ?: [];
    $primeira = $partes[0] ?? '';
    $ultima = count($partes) > 1 ? $partes[count($partes) - 1] : '';
    $iniciais = mb_strtoupper(mb_substr($primeira, 0, 1, 'UTF-8') . ($ultima !== '' ? mb_substr($ultima, 0, 1, 'UTF-8') : ''), 'UTF-8');
}

include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-minha-conta">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="../index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Minha conta</span>
                </nav>
                <p class="eyebrow"><?php echo $ehArtista ? 'Área do artista' : 'Área da conta'; ?></p>
                <h1 class="page-title" id="titulo-minha-conta">Minha conta</h1>
                <p class="page-description"><?php echo $ehArtista ? 'Gerencie as informações da sua conta e acompanhe o status do seu perfil de artista em um painel organizado.' : 'Veja os dados da sua conta Geek Music. Você usa a plataforma como usuário comum e pode acompanhar aqui as novidades da sua área.'; ?></p>
            </div>
        </section>

        <section class="account-dashboard" aria-label="Painel da conta">
            <div class="container">
                <?php if ($erroConta !== null): ?>
                    <div class="alert alert-soft alert-error gm-alert" role="alert">
                        <span class="gm-alert-icon" aria-hidden="true">!</span>
                        <p class="gm-alert-text"><?php echo htmlspecialchars($erroConta, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($usuario !== null): ?>
                    <?php
                    $emailVerificado = !empty($usuario['email_verificado_em']);
                    ?>
                    <section class="gm-field-block" aria-labelledby="titulo-verificacao-email">
                        <h2 class="gm-subtitle" id="titulo-verificacao-email">Verificação de e-mail</h2>
                        <?php if ($emailVerificationFeedback !== null): ?>
                            <div class="alert alert-soft <?php echo $emailVerificationFeedbackType === 'erro' ? 'alert-error' : ($emailVerificationFeedbackType === 'sucesso' ? 'alert-success' : 'alert-info'); ?> gm-alert" role="<?php echo $emailVerificationFeedbackType === 'erro' ? 'alert' : 'status'; ?>">
                                <span class="gm-alert-icon" aria-hidden="true"><?php echo $emailVerificationFeedbackType === 'erro' ? '!' : ($emailVerificationFeedbackType === 'sucesso' ? '✓' : 'i'); ?></span>
                                <p class="gm-alert-text"><?php echo htmlspecialchars($emailVerificationFeedback, ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        <?php endif; ?>
                        <?php if ($emailVerificado): ?>
                            <p class="gm-inline-note" role="status">Seu e-mail está confirmado.</p>
                        <?php else: ?>
                            <p class="gm-inline-note" role="status">Seu e-mail ainda não está confirmado. Isso não impede o login nesta etapa.</p>
                            <form action="minha-conta.php" method="post" class="gm-future-action">
                                <input type="hidden" name="acao" value="reenviar_verificacao_email">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($emailVerificationCsrf, ENT_QUOTES, 'UTF-8'); ?>">
                                <button class="btn-geek btn-secondary-geek btn-sm-geek" type="submit">Reenviar confirmação</button>
                            </form>
                        <?php endif; ?>
                    </section>
                    <?php if ($conviteArtistaRetomar): ?>
                        <section class="gm-field-block" aria-labelledby="titulo-retomar-convite">
                            <h2 class="gm-subtitle" id="titulo-retomar-convite">Convite para artista</h2>
                            <p class="gm-inline-note">Há um convite temporário aguardando nesta sessão. Entre com o e-mail correspondente, confirme-o e retome o resgate.</p>
                            <a class="btn-geek btn-secondary-geek btn-sm-geek" href="convite-artista.php">Retomar convite</a>
                        </section>
                    <?php endif; ?>
                    <?php if ($ehArtista): ?>
                        <section class="gm-field-block" aria-labelledby="titulo-elegibilidade-convite">
                            <h2 class="gm-subtitle" id="titulo-elegibilidade-convite">Elegibilidade para aprovação</h2>
                            <?php if ($elegibilidadeAprovacao['status'] === 'email_pendente'): ?>
                                <p class="gm-inline-note">E-mail não verificado. Confirme o endereço desta conta antes de utilizar um convite.</p>
                            <?php elseif ($elegibilidadeAprovacao['status'] === 'sem_convite'): ?>
                                <p class="gm-inline-note">Este perfil ainda não utilizou um convite individual do beta e não está elegível para solicitar aprovação.</p>
                            <?php elseif ($elegibilidadeAprovacao['elegivel']): ?>
                                <p class="gm-inline-note" role="status">Convite utilizado e e-mail confirmado. Este perfil está elegível para solicitar aprovação quando o formulário for disponibilizado.</p>
                            <?php elseif ($elegibilidadeAprovacao['status'] === 'status_existente'): ?>
                                <p class="gm-inline-note">O perfil já possui um estado de aprovação registrado. O envio ou reenvio de solicitação não está disponível nesta etapa.</p>
                            <?php elseif ($elegibilidadeAprovacao['status'] === 'perfil_ausente'): ?>
                                <p class="gm-inline-note">O perfil artístico desta conta não está disponível; a elegibilidade não pode ser verificada.</p>
                            <?php elseif ($elegibilidadeAprovacao['status'] === 'schema_indisponivel'): ?>
                                <p class="gm-inline-note">O gerenciamento de convites ainda não está configurado neste banco local.</p>
                            <?php else: ?>
                                <p class="gm-inline-note">A elegibilidade para solicitar aprovação não está disponível para esta conta.</p>
                            <?php endif; ?>
                            <p class="gm-inline-note">Utilizar um convite não aprova o perfil nem libera publicação de músicas.</p>
                        </section>
                    <?php endif; ?>
                    <div class="gm-account-layout">
                        <aside class="card gm-account-sidebar" aria-labelledby="titulo-resumo-conta">
                            <div class="card-body gm-sidebar-body">
                                <p class="eyebrow gm-eyebrow">Painel</p>
                                <h2 class="gm-card-title" id="titulo-resumo-conta"><?php echo $ehArtista ? 'Conta de artista' : 'Sua conta'; ?></h2>

                                <div class="gm-profile-summary">
                                    <div class="avatar gm-avatar-xl" data-image-frame>
                                        <?php if ($foto !== ''): ?>
                                            <img class="gm-avatar-img" src="<?php echo htmlspecialchars($foto, ENT_QUOTES, 'UTF-8'); ?>" alt="Foto de <?php echo htmlspecialchars($nomeExibicao, ENT_QUOTES, 'UTF-8'); ?>" width="160" height="160" loading="lazy" data-image-fallback>
                                        <?php endif; ?>
                                        <span class="gm-avatar-fallback<?php echo $foto !== '' ? ' gm-avatar-fallback--cover' : ''; ?>" aria-hidden="true">
                                            <span class="gm-avatar-initials"><?php echo htmlspecialchars($iniciais !== '' ? $iniciais : 'GM', ENT_QUOTES, 'UTF-8'); ?></span>
                                        </span>
                                    </div>

                                    <div class="gm-profile-summary-meta">
                                        <p class="gm-profile-name"><?php echo htmlspecialchars($nomeExibicao, ENT_QUOTES, 'UTF-8'); ?></p>
                                        <p class="gm-profile-sub"><?php echo htmlspecialchars($estiloResumo, ENT_QUOTES, 'UTF-8'); ?></p>
                                        <p class="gm-profile-email"><?php echo htmlspecialchars((string) ($usuario['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                                    </div>
                                </div>

                                <div class="divider gm-divider"></div>

                                <dl class="gm-meta-list">
                                    <div class="gm-meta-row">
                                        <dt>Tipo de conta</dt>
                                        <dd><span class="badge gm-badge gm-badge--outline"><?php echo htmlspecialchars($tipoContaLabel, ENT_QUOTES, 'UTF-8'); ?></span></dd>
                                    </div>
                                    <div class="gm-meta-row">
                                        <dt>Status da conta</dt>
                                        <dd><span class="badge gm-badge <?php echo htmlspecialchars(gm_status_conta_badge_class($statusConta), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($statusContaLabel, ENT_QUOTES, 'UTF-8'); ?></span></dd>
                                    </div>
                                    <?php if ($ehArtista && $statusAprovacaoLabel !== ''): ?>
                                        <div class="gm-meta-row">
                                            <dt>Status de aprovação</dt>
                                            <dd><span class="badge gm-badge <?php echo htmlspecialchars(gm_status_aprovacao_badge_class($statusAprovacao), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($statusAprovacaoLabel, ENT_QUOTES, 'UTF-8'); ?></span></dd>
                                        </div>
                                    <?php endif; ?>
                                </dl>

                                <p class="gm-sidebar-note"><?php echo $ehArtista ? 'O cadastro como artista não libera publicação automaticamente. A publicação de músicas ainda não está disponível nesta etapa, mesmo para perfis aprovados.' : 'Esta é sua conta pessoal no Geek Music. Aqui você acompanha seus dados e os recursos que serão liberados no futuro.'; ?></p>

                                <div class="gm-sidebar-actions">
                                    <form class="account-logout-form" action="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>pages/logout.php" method="post">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($logoutCsrf, ENT_QUOTES, 'UTF-8'); ?>">
                                        <button class="btn btn-outline btn-error gm-btn-block" type="submit">Sair da conta</button>
                                    </form>
                                </div>
                            </div>
                        </aside>

                        <div class="gm-account-main">
                            <div class="card gm-account-card">
                                <div class="card-body gm-main-body">
                                    <div class="gm-main-head">
                                        <div>
                                            <p class="eyebrow gm-eyebrow">Visão geral</p>
                                            <h2 class="gm-card-title">Painel da conta</h2>
                                            <p class="gm-card-description">Informações reais da sua conta, exibidas com segurança.</p>
                                        </div>
                                    </div>

                                    <?php if ($ehArtista): ?>
                                        <nav class="tabs tabs-bordered gm-tabs-nav" aria-label="Seções da conta do artista" role="tablist">
                                            <button type="button" class="tab active-tab:tab-active active" id="tab-artista-perfil" data-tab="#painel-artista-perfil" aria-controls="painel-artista-perfil" role="tab" aria-selected="true">
                                                <span class="gm-tab-label">Perfil do artista</span>
                                            </button>
                                            <button type="button" class="tab active-tab:tab-active" id="tab-artista-musicas" data-tab="#painel-artista-musicas" aria-controls="painel-artista-musicas" role="tab" aria-selected="false">
                                                <span class="gm-tab-label">Minhas músicas</span>
                                            </button>
                                            <button type="button" class="tab active-tab:tab-active" id="tab-artista-aprovacao" data-tab="#painel-artista-aprovacao" aria-controls="painel-artista-aprovacao" role="tab" aria-selected="false">
                                                <span class="gm-tab-label">Aprovação</span>
                                            </button>
                                            <button type="button" class="tab active-tab:tab-active" id="tab-artista-conta" data-tab="#painel-artista-conta" aria-controls="painel-artista-conta" role="tab" aria-selected="false">
                                                <span class="gm-tab-label">Dados da conta</span>
                                            </button>
                                        </nav>

                                        <div class="gm-tab-panels">
                                            <div id="painel-artista-perfil" role="tabpanel" aria-labelledby="tab-artista-perfil">
                                                <div class="gm-section-head">
                                                    <div>
                                                        <h3 class="gm-section-title">Meu perfil de artista</h3>
                                                        <p class="gm-card-description">Informações públicas do seu perfil vinculadas à sua conta.</p>
                                                    </div>
                                                    <button class="btn btn-outline btn-sm gm-btn-muted" type="button" disabled aria-disabled="true" title="Edição de perfil será implementada em etapa futura">Editar perfil (em breve)</button>
                                                </div>

                                                <?php if (!$perfilArtista): ?>
                                                    <div class="alert alert-soft alert-warning gm-alert" role="status">
                                                        <span class="gm-alert-icon" aria-hidden="true">!</span>
                                                        <p class="gm-alert-text">Seu perfil de artista ainda não foi encontrado. Isso pode acontecer se o cadastro estiver incompleto. Entre em contato com o suporte se o problema persistir.</p>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="gm-artist-profile-grid">
                                                        <div class="gm-artist-photo-wrap" data-image-frame>
                                                            <?php if ($foto !== ''): ?>
                                                                <img class="gm-artist-photo" src="<?php echo htmlspecialchars($foto, ENT_QUOTES, 'UTF-8'); ?>" alt="Foto de perfil de <?php echo htmlspecialchars($nomeExibicao, ENT_QUOTES, 'UTF-8'); ?>" width="640" height="640" loading="lazy" data-image-fallback>
                                                            <?php endif; ?>
                                                            <div class="gm-photo-fallback<?php echo $foto !== '' ? ' gm-photo-fallback--cover' : ''; ?>" aria-hidden="true">
                                                                <svg viewBox="0 0 24 24" width="38" height="38" fill="none"><circle cx="12" cy="9" r="3.5" stroke="currentColor" stroke-width="1.5"/><path d="M5 20c0-3.6 3.1-6 7-6s7 2.4 7 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                                                <span><?php echo $foto !== '' ? 'Foto indisponível' : 'Nenhuma foto cadastrada'; ?></span>
                                                            </div>
                                                        </div>

                                                        <div class="gm-artist-fields">
                                                            <dl class="gm-definitions">
                                                                <div class="gm-definition">
                                                                    <dt>Nome artístico</dt>
                                                                    <dd><?php echo htmlspecialchars($nomeExibicao, ENT_QUOTES, 'UTF-8'); ?></dd>
                                                                </div>
                                                                <div class="gm-definition">
                                                                    <dt>Biografia</dt>
                                                                    <dd><?php echo $descricao !== '' ? nl2br(htmlspecialchars($descricao, ENT_QUOTES, 'UTF-8')) : '<span class="gm-empty-inline">Nenhuma biografia cadastrada ainda.</span>'; ?></dd>
                                                                </div>
                                                                <div class="gm-definition">
                                                                    <dt>Status de aprovação</dt>
                                                                    <dd>
                                                                        <span class="badge gm-badge <?php echo htmlspecialchars(gm_status_aprovacao_badge_class($statusAprovacao), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($statusAprovacaoLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                                                                        <span class="gm-inline-note">A aprovação não libera publicação automática de músicas.</span>
                                                                    </dd>
                                                                </div>
                                                            </dl>

                                                            <div class="gm-field-block">
                                                                <h4 class="gm-subtitle">Gêneros musicais</h4>
                                                                <?php if ($generos !== []): ?>
                                                                    <div class="gm-badge-list" aria-label="Gêneros musicais">
                                                                        <?php foreach ($generos as $genero): ?>
                                                                            <span class="badge gm-badge gm-badge--outline"><?php echo htmlspecialchars((string) $genero, ENT_QUOTES, 'UTF-8'); ?></span>
                                                                        <?php endforeach; ?>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <p class="gm-empty-inline">Nenhum gênero cadastrado ainda.</p>
                                                                <?php endif; ?>
                                                            </div>

                                                            <div class="gm-field-block">
                                                                <h4 class="gm-subtitle">Links externos</h4>
                                                                <?php if ($links !== []): ?>
                                                                    <ul class="gm-links-list">
                                                                        <?php foreach ($links as $link): ?>
                                                                            <li>
                                                                                <a class="gm-link" href="<?php echo htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                                                                    <span><?php echo htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                                                    <span class="sr-only">(abre em nova aba)</span>
                                                                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M14 5h5v5M19 5l-8 8M10 5H7a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                                                </a>
                                                                            </li>
                                                                        <?php endforeach; ?>
                                                                    </ul>
                                                                <?php else: ?>
                                                                    <p class="gm-empty-inline">Nenhum link externo cadastrado.</p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <div id="painel-artista-musicas" class="hidden" role="tabpanel" aria-labelledby="tab-artista-musicas">
                                                <div class="gm-section-head">
                                                    <div>
                                                        <h3 class="gm-section-title">Minhas músicas</h3>
                                                        <p class="gm-card-description">Músicas vinculadas ao seu perfil de artista.</p>
                                                    </div>
                                                    <button class="btn btn-primary btn-sm gm-btn-primary" type="button" disabled aria-disabled="true" title="Publicação de músicas será implementada em etapa futura">Adicionar música (em breve)</button>
                                                </div>

                                                <div class="alert alert-soft <?php echo $aprovadoParaPublicar ? 'alert-info' : 'alert-warning'; ?> gm-alert" role="status">
                                                    <span class="gm-alert-icon" aria-hidden="true"><?php echo $aprovadoParaPublicar ? 'i' : '!'; ?></span>
                                                    <p class="gm-alert-text">
                                                        <?php if ($aprovadoParaPublicar): ?>
                                                            Seu perfil está aprovado. A publicação de músicas <strong>ainda não está disponível</strong> nesta etapa e será habilitada apenas em uma etapa futura.
                                                        <?php else: ?>
                                                            Seu perfil ainda não está aprovado para publicar músicas. Mesmo após aprovação futura, a publicação só será liberada quando o recurso for implementado.
                                                        <?php endif; ?>
                                                    </p>
                                                </div>

                                                <?php if ($musicasArtista !== []): ?>
                                                    <div class="gm-music-list">
                                                        <?php foreach ($musicasArtista as $musica): ?>
                                                            <?php
                                                                $musicaTitulo = (string) ($musica['titulo'] ?? 'Música sem título');
                                                                $musicaCapa = (string) ($musica['capa_url'] ?? '');
                                                                $musicaGenero = trim((string) ($musica['generos'] ?? ''));
                                                                $musicaObra = trim((string) ($musica['obra_nome'] ?? ''));
                                                                $musicaStatus = (string) ($musica['status_publicacao'] ?? '');
                                                                $musicaStatusLabel = gm_status_publicacao_label($musicaStatus);
                                                                $musicaData = gm_formatar_data_br(isset($musica['data_lancamento']) ? (string) $musica['data_lancamento'] : null);
                                                                $musicaMeta = ($musicaGenero !== '' ? $musicaGenero : 'Gênero não informado') . ' · ' . ($musicaObra !== '' ? $musicaObra : 'Obra não informada');
                                                            ?>
                                                            <article class="gm-music-item card">
                                                                <div class="gm-music-cover" data-image-frame>
                                                                    <?php if ($musicaCapa !== ''): ?>
                                                                        <img src="<?php echo htmlspecialchars($musicaCapa, ENT_QUOTES, 'UTF-8'); ?>" alt="Capa da música <?php echo htmlspecialchars($musicaTitulo, ENT_QUOTES, 'UTF-8'); ?>" width="160" height="160" loading="lazy" data-image-fallback>
                                                                    <?php endif; ?>
                                                                    <div class="gm-music-cover-fallback<?php echo $musicaCapa !== '' ? ' gm-photo-fallback--cover' : ''; ?>" aria-hidden="true">
                                                                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none"><path d="M9 18V6l10-2v12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="7" cy="18" r="2" stroke="currentColor" stroke-width="1.6"/><circle cx="17" cy="16" r="2" stroke="currentColor" stroke-width="1.6"/></svg>
                                                                        <span>Capa</span>
                                                                    </div>
                                                                </div>
                                                                <div class="gm-music-body">
                                                                    <div class="gm-music-top">
                                                                        <p class="gm-music-title"><?php echo htmlspecialchars($musicaTitulo, ENT_QUOTES, 'UTF-8'); ?></p>
                                                                        <span class="badge gm-badge <?php echo htmlspecialchars(gm_status_publicacao_badge_class($musicaStatus), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($musicaStatusLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                                                                    </div>
                                                                    <p class="gm-music-meta"><?php echo htmlspecialchars($musicaMeta, ENT_QUOTES, 'UTF-8'); ?></p>
                                                                    <p class="gm-music-meta"><?php echo $musicaData !== '' ? 'Lançamento: ' . htmlspecialchars($musicaData, ENT_QUOTES, 'UTF-8') : 'Data de lançamento não informada.'; ?></p>
                                                                </div>
                                                                <div class="gm-music-actions" aria-label="Ações da música (indisponíveis nesta etapa)">
                                                                    <button class="btn btn-outline btn-sm gm-btn-muted" type="button" disabled aria-disabled="true" title="Edição será implementada em etapa futura">Editar</button>
                                                                    <button class="btn btn-outline btn-sm gm-btn-danger-outline" type="button" disabled aria-disabled="true" title="Exclusão será implementada em etapa futura">Excluir</button>
                                                                </div>
                                                            </article>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="gm-empty-state" role="status">
                                                        <div class="gm-empty-icon" aria-hidden="true">
                                                            <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><path d="M9 18V6l10-2v12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="7" cy="18" r="2" stroke="currentColor" stroke-width="1.6"/><circle cx="17" cy="16" r="2" stroke="currentColor" stroke-width="1.6"/></svg>
                                                        </div>
                                                        <h4 class="gm-empty-title">Nenhuma música cadastrada</h4>
                                                        <p class="gm-empty-text">Quando houver músicas vinculadas ao seu perfil, elas aparecerão aqui.</p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <div id="painel-artista-aprovacao" class="hidden" role="tabpanel" aria-labelledby="tab-artista-aprovacao">
                                                <div class="gm-section-head">
                                                    <div>
                                                        <h3 class="gm-section-title">Solicitação de aprovação</h3>
                                                        <p class="gm-card-description">A avaliação é administrativa e considera critérios cumulativos.</p>
                                                    </div>
                                                    <span class="badge gm-badge <?php echo htmlspecialchars(gm_status_aprovacao_badge_class($statusAprovacao), ENT_QUOTES, 'UTF-8'); ?>">Status: <?php echo htmlspecialchars($statusAprovacaoLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                                                </div>

                                                <div class="alert alert-soft alert-info gm-alert" role="status">
                                                    <span class="gm-alert-icon" aria-hidden="true">i</span>
                                                    <p class="gm-alert-text">
                                                        Status atual de aprovação: <strong><?php echo htmlspecialchars($statusAprovacaoLabel, ENT_QUOTES, 'UTF-8'); ?></strong>.
                                                        <?php if ($statusAprovacao === 'aprovado'): ?>
                                                            Seu perfil foi aprovado pela administração. A publicação de músicas ainda <strong>não está disponível</strong> nesta etapa.
                                                        <?php elseif ($statusAprovacao === 'pendente'): ?>
                                                            Sua solicitação está em análise administrativa. Aguarde a avaliação.
                                                        <?php elseif ($statusAprovacao === 'rejeitado'): ?>
                                                            Sua solicitação foi rejeitada. O envio de nova solicitação será tratado em etapa futura.
                                                        <?php else: ?>
                                                            Você ainda não enviou uma solicitação de aprovação. O envio será implementado em etapa futura.
                                                        <?php endif; ?>
                                                    </p>
                                                </div>

                                                <div class="gm-info-grid">
                                                    <div class="gm-info-card">
                                                        <h4 class="gm-subtitle">Critérios obrigatórios (cumulativos)</h4>
                                                        <ul class="gm-check-list">
                                                            <li><span class="gm-check-dot" aria-hidden="true"></span><span>Ter pelo menos <strong>1 música com 10 mil visualizações</strong> (10.000).</span></li>
                                                            <li><span class="gm-check-dot" aria-hidden="true"></span><span>Ter um <strong>canal no YouTube com 5 mil inscritos</strong> (5.000).</span></li>
                                                        </ul>
                                                        <p class="gm-inline-note gm-inline-note--block">Os dois critérios devem ser atendidos ao mesmo tempo. A aprovação não é automática e <strong>não libera publicação de músicas nesta etapa</strong>.</p>
                                                    </div>

                                                    <div class="gm-info-card">
                                                        <h4 class="gm-subtitle">Informações da solicitação</h4>
                                                        <?php if ($solicitacaoAprovacao): ?>
                                                            <dl class="gm-definitions gm-definitions--compact">
                                                                <div class="gm-definition">
                                                                    <dt>Canal no YouTube</dt>
                                                                    <dd><?php $canal = trim((string) ($solicitacaoAprovacao['canal_youtube_url'] ?? '')); if ($canal !== ''): ?><a class="gm-link" href="<?php echo htmlspecialchars($canal, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer"><?php echo htmlspecialchars($canal, ENT_QUOTES, 'UTF-8'); ?><span class="sr-only"> (abre em nova aba)</span></a><?php else: ?><span class="gm-empty-inline">Não informado.</span><?php endif; ?></dd>
                                                                </div>
                                                                <div class="gm-definition">
                                                                    <dt>Música para comprovação</dt>
                                                                    <dd><?php $comp = trim((string) ($solicitacaoAprovacao['musica_comprovacao_url'] ?? '')); if ($comp !== ''): ?><a class="gm-link" href="<?php echo htmlspecialchars($comp, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer"><?php echo htmlspecialchars($comp, ENT_QUOTES, 'UTF-8'); ?><span class="sr-only"> (abre em nova aba)</span></a><?php else: ?><span class="gm-empty-inline">Não informado.</span><?php endif; ?></dd>
                                                                </div>
                                                                <div class="gm-definition">
                                                                    <dt>Declaração sobre IA</dt>
                                                                    <dd><?php echo ((int) ($solicitacaoAprovacao['declaracao_sem_ia'] ?? 0) === 1) ? 'Declarado: sem uso de IA na produção musical.' : '<span class="gm-empty-inline">Declaração não registrada.</span>'; ?></dd>
                                                                </div>
                                                                <?php $respAdmin = trim((string) ($solicitacaoAprovacao['resposta_admin'] ?? '')); if ($respAdmin !== ''): ?>
                                                                    <div class="gm-definition">
                                                                        <dt>Resposta da administração</dt>
                                                                        <dd><?php echo nl2br(htmlspecialchars($respAdmin, ENT_QUOTES, 'UTF-8')); ?></dd>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </dl>
                                                        <?php else: ?>
                                                            <p class="gm-empty-inline">Nenhuma solicitação de aprovação registrada até o momento.</p>
                                                        <?php endif; ?>
                                                        <div class="gm-future-action">
                                                            <button class="btn btn-outline btn-sm gm-btn-muted" type="button" disabled aria-disabled="true" title="Envio de solicitação será implementado em etapa futura">Enviar solicitação (em breve)</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="painel-artista-conta" class="hidden" role="tabpanel" aria-labelledby="tab-artista-conta">
                                                <div class="gm-section-head">
                                                    <div>
                                                        <h3 class="gm-section-title">Dados da conta</h3>
                                                        <p class="gm-card-description">Informações básicas da sua conta de acesso.</p>
                                                    </div>
                                                </div>

                                                <dl class="gm-definitions gm-definitions--compact gm-definitions--grid">
                                                    <div class="gm-definition"><dt>Nome</dt><dd><?php echo htmlspecialchars((string) ($usuario['nome'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></dd></div>
                                                    <div class="gm-definition"><dt>E-mail</dt><dd><?php echo htmlspecialchars((string) ($usuario['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></dd></div>
                                                    <div class="gm-definition"><dt>Data de nascimento</dt><dd><?php echo $dataNascimentoBr !== '' ? htmlspecialchars($dataNascimentoBr, ENT_QUOTES, 'UTF-8') : '<span class="gm-empty-inline">Não informada.</span>'; ?></dd></div>
                                                    <div class="gm-definition"><dt>Tipo de conta</dt><dd><?php echo htmlspecialchars($tipoContaLabel, ENT_QUOTES, 'UTF-8'); ?></dd></div>
                                                    <div class="gm-definition"><dt>Status da conta</dt><dd><span class="badge gm-badge <?php echo htmlspecialchars(gm_status_conta_badge_class($statusConta), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($statusContaLabel, ENT_QUOTES, 'UTF-8'); ?></span></dd></div>
                                                </dl>

                                                <div class="gm-future-grid">
                                                    <div class="gm-future-card">
                                                        <p class="gm-future-kicker">Em breve</p>
                                                        <h4 class="gm-subtitle">Favoritos</h4>
                                                        <p class="gm-empty-inline">Você poderá salvar músicas e artistas para acessar rapidamente.</p>
                                                    </div>
                                                    <div class="gm-future-card">
                                                        <p class="gm-future-kicker">Em breve</p>
                                                        <h4 class="gm-subtitle">Configurações</h4>
                                                        <p class="gm-empty-inline">Opções de conta e preferências estarão disponíveis em etapas futuras.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <?php else: ?>
                                        <nav class="tabs tabs-bordered gm-tabs-nav" aria-label="Seções da conta" role="tablist">
                                            <button type="button" class="tab active-tab:tab-active active" id="tab-comum-visao" data-tab="#painel-comum-visao" aria-controls="painel-comum-visao" role="tab" aria-selected="true">
                                                <span class="gm-tab-label">Visão geral</span>
                                            </button>
                                            <button type="button" class="tab active-tab:tab-active" id="tab-comum-conta" data-tab="#painel-comum-conta" aria-controls="painel-comum-conta" role="tab" aria-selected="false">
                                                <span class="gm-tab-label">Dados da conta</span>
                                            </button>
                                        </nav>

                                        <div class="gm-tab-panels">
                                            <div id="painel-comum-visao" role="tabpanel" aria-labelledby="tab-comum-visao">
                                                <div class="gm-section-head">
                                                    <div>
                                                        <h3 class="gm-section-title">Bem-vindo(a) ao Geek Music</h3>
                                                        <p class="gm-card-description">Sua conta pessoal está ativa para navegação e uso dos recursos disponíveis.</p>
                                                    </div>
                                                </div>

                                                <div class="gm-info-grid">
                                                    <div class="gm-info-card">
                                                        <h4 class="gm-subtitle">Resumo da conta</h4>
                                                        <dl class="gm-definitions gm-definitions--compact">
                                                            <div class="gm-definition"><dt>Nome</dt><dd><?php echo htmlspecialchars((string) ($usuario['nome'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></dd></div>
                                                            <div class="gm-definition"><dt>E-mail</dt><dd><?php echo htmlspecialchars((string) ($usuario['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></dd></div>
                                                            <div class="gm-definition"><dt>Tipo de conta</dt><dd><span class="badge gm-badge gm-badge--outline"><?php echo htmlspecialchars($tipoContaLabel, ENT_QUOTES, 'UTF-8'); ?></span></dd></div>
                                                            <div class="gm-definition"><dt>Status da conta</dt><dd><span class="badge gm-badge <?php echo htmlspecialchars(gm_status_conta_badge_class($statusConta), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($statusContaLabel, ENT_QUOTES, 'UTF-8'); ?></span></dd></div>
                                                        </dl>
                                                    </div>
                                                    <div class="gm-info-card">
                                                        <h4 class="gm-subtitle">O que você pode fazer agora</h4>
                                                        <ul class="gm-check-list">
                                                            <li><span class="gm-check-dot" aria-hidden="true"></span><span>Explorar músicas, artistas, lançamentos e eventos do Geek Music.</span></li>
                                                            <li><span class="gm-check-dot" aria-hidden="true"></span><span>Acompanhar seus dados de conta nesta área.</span></li>
                                                            <li><span class="gm-check-dot" aria-hidden="true"></span><span>Usar sua sessão com segurança (logout protegido por CSRF).</span></li>
                                                        </ul>
                                                    </div>
                                                </div>

                                                <div class="gm-future-grid">
                                                    <div class="gm-future-card">
                                                        <p class="gm-future-kicker">Em breve</p>
                                                        <h4 class="gm-subtitle">Favoritos</h4>
                                                        <p class="gm-empty-inline">Em uma etapa futura, você poderá salvar músicas e artistas favoritos aqui.</p>
                                                    </div>
                                                    <div class="gm-future-card">
                                                        <p class="gm-future-kicker">Em breve</p>
                                                        <h4 class="gm-subtitle">Configurações</h4>
                                                        <p class="gm-empty-inline">Preferências e ajustes da conta serão adicionados quando o recurso estiver disponível.</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="painel-comum-conta" class="hidden" role="tabpanel" aria-labelledby="tab-comum-conta">
                                                <div class="gm-section-head">
                                                    <div>
                                                        <h3 class="gm-section-title">Dados da conta</h3>
                                                        <p class="gm-card-description">Informações básicas da sua conta de acesso.</p>
                                                    </div>
                                                </div>

                                                <dl class="gm-definitions gm-definitions--compact gm-definitions--grid">
                                                    <div class="gm-definition"><dt>Nome</dt><dd><?php echo htmlspecialchars((string) ($usuario['nome'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></dd></div>
                                                    <div class="gm-definition"><dt>E-mail</dt><dd><?php echo htmlspecialchars((string) ($usuario['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></dd></div>
                                                    <div class="gm-definition"><dt>Data de nascimento</dt><dd><?php echo $dataNascimentoBr !== '' ? htmlspecialchars($dataNascimentoBr, ENT_QUOTES, 'UTF-8') : '<span class="gm-empty-inline">Não informada.</span>'; ?></dd></div>
                                                    <div class="gm-definition"><dt>Tipo de conta</dt><dd><?php echo htmlspecialchars($tipoContaLabel, ENT_QUOTES, 'UTF-8'); ?></dd></div>
                                                    <div class="gm-definition"><dt>Status da conta</dt><dd><span class="badge gm-badge <?php echo htmlspecialchars(gm_status_conta_badge_class($statusConta), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($statusContaLabel, ENT_QUOTES, 'UTF-8'); ?></span></dd></div>
                                                </dl>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
