<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

geek_music_session_start();

$paginaAtual = 'admin';
$tituloPagina = 'Painel administrativo — Geek Music';
$baseUrl = '../../';

$erroPainel = null;
$usuario = null;
$logoutCsrf = '';
$metricas = [
    'usuarios' => null,
    'artistas' => null,
    'musicas' => null,
    'eventos' => null,
];

try {
    $pdo = geek_music_pdo();
    $usuario = geek_music_require_admin($pdo, '../login.php', '../minha-conta.php');
    $logoutCsrf = geek_music_csrf_token('logout');

    // Consultas reais e seguras. Apenas registros existentes nas tabelas atuais.
    $metricas['usuarios'] = (int) $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
    $metricas['artistas'] = (int) $pdo->query('SELECT COUNT(*) FROM perfis_artistas')->fetchColumn();
    $metricas['musicas'] = (int) $pdo->query('SELECT COUNT(*) FROM musicas')->fetchColumn();

    // Não existe tabela de eventos no schema atual; não inventar dados.
    $metricas['eventos'] = null;
} catch (Throwable $e) {
    // Se a falha ocorrer antes da autorização, require_admin já terá redirecionado.
    // Aqui tratamos falhas de consulta para não quebrar a página.
    $erroPainel = 'Não foi possível carregar algumas informações do painel agora.';
    if ($usuario === null) {
        $erroPainel = 'Não foi possível carregar o painel administrativo agora. Tente novamente.';
    }
}

$nomeAdmin = is_array($usuario) ? trim((string) ($usuario['nome'] ?? '')) : '';
$emailAdmin = is_array($usuario) ? trim((string) ($usuario['email'] ?? '')) : '';
$identificacaoAdmin = $nomeAdmin !== '' ? $nomeAdmin : ($emailAdmin !== '' ? $emailAdmin : 'Administrador');

include __DIR__ . '/../../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-admin">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Administração</span>
                </nav>
                <p class="eyebrow">Área administrativa</p>
                <h1 class="page-title" id="titulo-admin">Painel administrativo</h1>
                <p class="page-description">Visão geral da plataforma e ferramentas administrativas disponíveis no beta.</p>
            </div>
        </section>

        <section class="section" aria-labelledby="titulo-visao-geral-admin">
            <div class="container">
                <?php if ($erroPainel !== null): ?>
                    <div class="alert alert-error" role="alert" style="margin-bottom:16px;">
                        <strong>Atenção.</strong> <?php echo htmlspecialchars($erroPainel, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <div class="gm-shell">
                    <aside class="card gm-sidebar" aria-label="Menu administrativo">
                        <div class="card-body">
                            <p class="gm-sidebar-label">Administrador</p>
                            <div class="gm-profile-mini">
                                <div class="gm-avatar gm-avatar--sm" aria-hidden="true">
                                    <span class="gm-avatar-initials">AD</span>
                                </div>
                                <div class="gm-profile-mini-meta">
                                    <p class="gm-profile-name"><?php echo htmlspecialchars($identificacaoAdmin, ENT_QUOTES, 'UTF-8'); ?></p>
                                    <?php if ($emailAdmin !== ''): ?>
                                        <p class="gm-profile-email"><?php echo htmlspecialchars($emailAdmin, ENT_QUOTES, 'UTF-8'); ?></p>
                                    <?php endif; ?>
                                    <p class="gm-profile-sub">Perfil: Administrador</p>
                                </div>
                            </div>

                            <div class="gm-sidebar-divider" aria-hidden="true"></div>

                            <nav aria-label="Navegação do painel administrativo">
                                <ul class="menu gm-menu" style="list-style:none; padding:0; margin:0;">
                                    <li>
                                        <span class="gm-menu-link is-active" aria-current="page">
                                            <span>Visão geral</span>
                                        </span>
                                    </li>
                                    <li>
                                        <span class="gm-menu-link" aria-disabled="true" title="Disponível em breve">
                                            <span>Usuários</span>
                                            <span class="badge gm-badge gm-badge--neutral">Em breve</span>
                                        </span>
                                    </li>
                                    <li>
                                        <span class="gm-menu-link" aria-disabled="true" title="Disponível em breve">
                                            <span>Artistas</span>
                                            <span class="badge gm-badge gm-badge--neutral">Em breve</span>
                                        </span>
                                    </li>
                                    <li>
                                        <a class="gm-menu-link" href="convites-artista.php">
                                            <span>Convites para artistas</span>
                                        </a>
                                    </li>
                                    <li>
                                        <span class="gm-menu-link" aria-disabled="true" title="Disponível em breve">
                                            <span>Músicas</span>
                                            <span class="badge gm-badge gm-badge--neutral">Em breve</span>
                                        </span>
                                    </li>
                                    <li>
                                        <span class="gm-menu-link" aria-disabled="true" title="Disponível em breve">
                                            <span>Eventos</span>
                                            <span class="badge gm-badge gm-badge--neutral">Em breve</span>
                                        </span>
                                    </li>
                                    <li>
                                        <span class="gm-menu-link" aria-disabled="true" title="Disponível em breve">
                                            <span>Solicitações de aprovação</span>
                                            <span class="badge gm-badge gm-badge--neutral">Em breve</span>
                                        </span>
                                    </li>
                                </ul>
                            </nav>

                            <div class="gm-sidebar-divider" aria-hidden="true"></div>

                            <div class="gm-sidebar-actions">
                                <a class="btn-geek btn-secondary-geek btn-sm-geek" href="../minha-conta.php">Minha conta</a>
                                <form class="account-logout-form" action="../logout.php" method="post">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($logoutCsrf, ENT_QUOTES, 'UTF-8'); ?>">
                                    <button class="btn-geek btn-secondary-geek btn-sm-geek" type="submit">Sair</button>
                                </form>
                            </div>
                        </div>
                    </aside>

                    <div class="gm-content">
                        <div class="gm-pagehead">
                            <div>
                                <p class="eyebrow">Visão geral</p>
                                <h2 class="gm-page-title" id="titulo-visao-geral-admin">Resumo da plataforma</h2>
                                <p class="gm-page-sub">Números reais do banco de dados. O painel ainda não permite edição ou moderação.</p>
                            </div>
                            <div class="gm-pagehead-actions">
                                <span class="badge gm-badge gm-badge--outline">Somente leitura</span>
                            </div>
                        </div>

                        <div class="stats-grid" aria-label="Indicadores administrativos">
                            <article class="card stat-card">
                                <div class="card-body">
                                    <p class="stat-label">Total de usuários</p>
                                    <p class="stat-value"><?php echo $metricas['usuarios'] !== null ? htmlspecialchars((string) $metricas['usuarios'], ENT_QUOTES, 'UTF-8') : 'Indisponível'; ?></p>
                                    <p class="stat-note"><?php echo $metricas['usuarios'] !== null ? 'Contas registradas na tabela de usuários.' : 'Não foi possível obter este total com segurança.'; ?></p>
                                </div>
                            </article>

                            <article class="card stat-card">
                                <div class="card-body">
                                    <p class="stat-label">Total de artistas</p>
                                    <p class="stat-value"><?php echo $metricas['artistas'] !== null ? htmlspecialchars((string) $metricas['artistas'], ENT_QUOTES, 'UTF-8') : 'Indisponível'; ?></p>
                                    <p class="stat-note"><?php echo $metricas['artistas'] !== null ? 'Perfis de artistas cadastrados no banco.' : 'Não foi possível obter este total com segurança.'; ?></p>
                                </div>
                            </article>

                            <article class="card stat-card">
                                <div class="card-body">
                                    <p class="stat-label">Total de músicas</p>
                                    <p class="stat-value"><?php echo $metricas['musicas'] !== null ? htmlspecialchars((string) $metricas['musicas'], ENT_QUOTES, 'UTF-8') : 'Indisponível'; ?></p>
                                    <p class="stat-note"><?php echo $metricas['musicas'] !== null ? 'Músicas registradas na tabela de músicas.' : 'Não foi possível obter este total com segurança.'; ?></p>
                                </div>
                            </article>

                            <article class="card stat-card">
                                <div class="card-body">
                                    <p class="stat-label">Total de eventos</p>
                                    <p class="stat-value">Indisponível</p>
                                    <p class="stat-note">Não há tabela de eventos no banco atual; a página pública de eventos usa dados fictícios.</p>
                                </div>
                            </article>
                        </div>

                        <div class="card gm-card" style="margin-top:16px;">
                            <div class="card-body">
                                <div class="gm-card-head">
                                    <div>
                                        <p class="eyebrow">Próximas etapas</p>
                                        <h3 class="gm-card-title">Módulos administrativos</h3>
                                        <p class="gm-card-description">Os módulos de gestão de perfis, aprovação e publicação permanecem planejados.</p>
                                    </div>
                                </div>
                                <div class="gm-empty-state">
                                    <p class="gm-empty-title">Convites individuais disponíveis</p>
                                    <p class="gm-empty-text">Gerencie convites para o beta fechado. Solicitações, avaliação administrativa, publicação e moderação continuam indisponíveis.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
