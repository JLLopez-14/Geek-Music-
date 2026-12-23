<?php
$paginaAtual = 'artistas';
$tituloPagina = 'Diretório de Artistas — Geek Music';
$baseUrl = '../';

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/catalogo-artistas.php';
require_once __DIR__ . '/../includes/catalogo-musicas.php';
require_once __DIR__ . '/../includes/demo-conteudo.php';

$q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$estilo = isset($_GET['estilo']) ? trim((string) $_GET['estilo']) : '';
$mostrar = isset($_GET['mostrar']) ? (int) $_GET['mostrar'] : 8;

if (mb_strlen($q, 'UTF-8') > 60) {
    $q = mb_substr($q, 0, 60, 'UTF-8');
}
if ($mostrar < 8) {
    $mostrar = 8;
}
if ($mostrar > 50) {
    $mostrar = 50;
}

$erroDiretorio = null;
$estilos = [];
$artistasVisiveis = [];
$totalResultados = 0;

$usarDemoArtistas = false;
try {
    $pdo = geek_music_pdo();
    // Decisão por seção: artistas usa banco quando há artistas públicos elegíveis.
    // Busca/filtros sem resultado NÃO ativam fallback (checagem sem filtros).
    $temArtistasPublicos = geek_music_artistas_contar($pdo, []) > 0;

    if ($temArtistasPublicos) {
        $estilos = geek_music_artistas_opcoes_estilos($pdo);
        if ($estilo !== '' && !isset($estilos[$estilo])) {
            $estilo = '';
        }
        $filtros = ['q' => $q, 'estilo' => $estilo];
        $totalResultados = geek_music_artistas_contar($pdo, $filtros);
        $artistasVisiveis = geek_music_artistas_listar($pdo, $filtros, $mostrar);
    } else {
        $usarDemoArtistas = true;
        $estilos = geek_music_demo_artistas_opcoes_estilos();
        if ($estilo !== '' && !isset($estilos[$estilo])) {
            $estilo = '';
        }
        $filtros = ['q' => $q, 'estilo' => $estilo];
        $totalResultados = geek_music_demo_artistas_contar($filtros);
        $artistasVisiveis = geek_music_demo_artistas_listar($filtros, $mostrar);
    }
} catch (Throwable $e) {
    // Falha de conexão/SQL: não usa fallback demonstrativo.
    $erroDiretorio = 'Não foi possível carregar os artistas agora. Tente novamente em instantes.';
    $estilo = '';
    $totalResultados = 0;
    $artistasVisiveis = [];
}
$temMais = $totalResultados > count($artistasVisiveis);
$proximoMostrar = $mostrar + 8;

function url_artistas(array $params = []): string
{
    $query = http_build_query(array_filter($params, static function ($value): bool {
        return $value !== '' && $value !== null;
    }));
    return 'artistas.php' . ($query !== '' ? '?' . $query : '');
}

$temFiltros = ($q !== '' || $estilo !== '');

include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-artistas">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="../index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Artistas</span>
                </nav>
                <p class="eyebrow">Comunidade geek</p>
                <h1 class="page-title" id="titulo-artistas">Diretório de Artistas</h1>
                <p class="page-description">Conheça artistas que transformam animes, games e cultura geek em música. Descubra novos nomes, apoie artistas independentes e explore seus perfis.</p>
            </div>
        </section>

        <section class="catalog-layout" aria-label="Busca e filtros de artistas">
            <div class="container">
                <?php if ($erroDiretorio !== null): ?>
                    <div class="alert alert-soft alert-error gm-alert" role="alert">
                        <span class="gm-alert-icon" aria-hidden="true">!</span>
                        <p class="gm-alert-text"><?php echo htmlspecialchars($erroDiretorio, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php endif; ?>

                <div class="filters-panel">
                    <form class="filters-form filters-form-artists" action="artistas.php" method="get" role="search" aria-label="Filtrar artistas">
                        <div class="filter-group">
                            <label class="filter-label" for="q">Buscar artista</label>
                            <input class="filter-input" type="search" id="q" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ex.: Lia Kurogane, Neko Flow..." maxlength="60" autocomplete="off">
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="estilo">Estilo musical</label>
                            <select class="filter-select" id="estilo" name="estilo">
                                <option value="">Todos os estilos</option>
                                <?php foreach ($estilos as $opcao): ?>
                                    <option value="<?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $estilo === $opcao ? ' selected' : ''; ?>><?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filters-actions">
                            <button class="btn-geek btn-primary-geek" type="submit">Filtrar</button>
                            <a class="btn-geek btn-secondary-geek" href="artistas.php">Limpar</a>
                        </div>
                    </form>

                    <?php if ($temFiltros): ?>
                        <div class="active-filters" aria-label="Filtros ativos">
                            <span class="filter-chip"><span class="filter-chip-label">Filtros ativos</span></span>
                            <?php if ($q !== ''): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Busca:</span> <?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                            <?php if ($estilo !== ''): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Estilo:</span> <?php echo htmlspecialchars($estilo, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="filters-meta">
                    <p class="results-count" aria-live="polite">
                        <?php if ($totalResultados === 0): ?>
                            <strong>0</strong> artistas encontrados
                        <?php elseif ($totalResultados === 1): ?>
                            Mostrando <strong>1</strong> artista
                        <?php else: ?>
                            Mostrando <strong><?php echo count($artistasVisiveis); ?></strong> de <strong><?php echo $totalResultados; ?></strong> artistas
                        <?php endif; ?>
                        <?php if ($temFiltros): ?>
                            <span class="visually-muted"> com os filtros selecionados.</span>
                        <?php endif; ?>
                    </p>
                </div>

                <?php if ($totalResultados > 0): ?>
                    <div class="artists-directory-grid" aria-label="Lista de artistas">
                        <?php foreach ($artistasVisiveis as $artista): ?>
                            <article class="card-media artist-directory-card<?php echo $artista['independente'] ? ' is-independent' : ''; ?>">
                                <div class="artist-directory-top">
                                    <a class="artist-directory-photo-link" href="<?php echo htmlspecialchars($usarDemoArtistas ? geek_music_demo_url_artista((int) $artista['id']) : 'artista.php?id=' . urlencode((string) $artista['id']), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver perfil de <?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <span class="artist-avatar-wrap<?php echo $artista['foto'] !== '' ? '' : ' has-image-error'; ?>" data-image-frame>
                                            <?php if ($artista['foto'] !== ''): ?>
                                                <img class="artist-photo" src="<?php echo htmlspecialchars($artista['foto'], ENT_QUOTES, 'UTF-8'); ?>" alt="Foto do artista <?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="500" height="500" data-image-fallback>
                                            <?php endif; ?>
                                            <span class="image-fallback" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><circle cx="12" cy="9" r="3.5" stroke="currentColor" stroke-width="1.6"/><path d="M5 20c0-3.6 3.1-6 7-6s7 2.4 7 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                            </span>
                                        </span>
                                    </a>
                                    <?php if ($artista['independente']): ?>
                                        <span class="badge-indie artist-directory-badge">Independente</span>
                                    <?php endif; ?>
                                </div>

                                <div class="card-body artist-directory-body">
                                    <p class="artist-directory-label">Artista geek</p>
                                    <h2 class="card-title artist-directory-name">
                                        <a href="<?php echo htmlspecialchars($usarDemoArtistas ? geek_music_demo_url_artista((int) $artista['id']) : 'artista.php?id=' . urlencode((string) $artista['id']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?></a>
                                    </h2>
                                    <p class="artist-directory-style"><?php echo htmlspecialchars($artista['estilo'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p class="artist-directory-bio"><?php echo htmlspecialchars($artista['descricao'], ENT_QUOTES, 'UTF-8'); ?></p>

                                    <div class="card-badges artist-directory-tags" aria-label="Estilos do artista">
                                        <?php foreach (array_slice($artista['generos'], 0, 3) as $genero): ?>
                                            <span class="badge badge-style"><?php echo htmlspecialchars($genero, ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endforeach; ?>
                                    </div>

                                    <div class="card-actions artist-directory-actions">
                                        <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($usarDemoArtistas ? geek_music_demo_url_artista((int) $artista['id']) : 'artista.php?id=' . urlencode((string) $artista['id']), ENT_QUOTES, 'UTF-8'); ?>">
                                            Ver perfil
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($temMais): ?>
                        <div class="load-more-wrap">
                            <a class="btn-geek btn-primary-geek" href="<?php echo htmlspecialchars(url_artistas(['q' => $q, 'estilo' => $estilo, 'mostrar' => $proximoMostrar]), ENT_QUOTES, 'UTF-8'); ?>">
                                Carregar mais artistas
                            </a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-state" role="status" aria-live="polite">
                        <div class="empty-state-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="26" height="26" fill="none">
                                <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/>
                                <path d="m16.2 16.2 3.3 3.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h2 class="empty-state-title">Nenhum artista encontrado</h2>
                        <p class="empty-state-text">
                            <?php if ($q !== ''): ?>
                                Não encontramos artistas para "<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" com os filtros selecionados. Tente outro nome ou limpe os filtros.
                            <?php else: ?>
                                Não encontramos artistas com os filtros selecionados. Tente outra combinação ou limpe os filtros para ver todo o diretório.
                            <?php endif; ?>
                        </p>
                        <div class="empty-state-actions">
                            <a class="btn-geek btn-primary-geek" href="artistas.php">Limpar filtros</a>
                            <a class="btn-geek btn-secondary-geek" href="../index.php">Voltar ao início</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
