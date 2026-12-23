<?php
$paginaAtual = 'musicas';
$tituloPagina = 'Catálogo de Músicas — Geek Music';
$baseUrl = '../';

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/catalogo-musicas.php';
require_once __DIR__ . '/../includes/catalogo-artistas.php';
require_once __DIR__ . '/../includes/demo-conteudo.php';

$q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$estilo = isset($_GET['estilo']) ? trim((string) $_GET['estilo']) : '';
$anime = isset($_GET['anime']) ? trim((string) $_GET['anime']) : '';
$jogo = isset($_GET['jogo']) ? trim((string) $_GET['jogo']) : '';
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

$erroCatalogo = null;
$estilos = [];
$animes = [];
$jogos = [];
$musicasVisiveis = [];
$totalResultados = 0;

$usarDemoMusicas = false;
try {
    $pdo = geek_music_pdo();

    // Decisão por seção: catálogo usa banco quando há músicas públicas elegíveis.
    // Busca/filtros sem resultado NÃO ativam fallback (checagem sem filtros).
    $temMusicasPublicas = geek_music_catalogo_contar($pdo, []) > 0;

    if ($temMusicasPublicas) {
        $opcoes = geek_music_catalogo_opcoes_filtros($pdo);
        $estilos = $opcoes['estilos'];
        $animes = $opcoes['animes'];
        $jogos = $opcoes['jogos'];

        if ($estilo !== '' && !isset($estilos[$estilo])) {
            $estilo = '';
        }
        if ($anime !== '' && !isset($animes[$anime])) {
            $anime = '';
        }
        if ($jogo !== '' && !isset($jogos[$jogo])) {
            $jogo = '';
        }

        $filtros = [
            'q' => $q,
            'estilo' => $estilo,
            'anime' => $anime,
            'jogo' => $jogo,
        ];

        $totalResultados = geek_music_catalogo_contar($pdo, $filtros);
        $musicasVisiveis = geek_music_catalogo_listar($pdo, $filtros, $mostrar);
    } else {
        // Fallback demonstrativo: só quando não há músicas públicas elegíveis no banco.
        $usarDemoMusicas = true;
        $opcoes = geek_music_demo_opcoes_filtros_catalogo();
        $estilos = $opcoes['estilos'];
        $animes = $opcoes['animes'];
        $jogos = $opcoes['jogos'];

        if ($estilo !== '' && !isset($estilos[$estilo])) {
            $estilo = '';
        }
        if ($anime !== '' && !isset($animes[$anime])) {
            $anime = '';
        }
        if ($jogo !== '' && !isset($jogos[$jogo])) {
            $jogo = '';
        }

        $filtros = [
            'q' => $q,
            'estilo' => $estilo,
            'anime' => $anime,
            'jogo' => $jogo,
        ];

        $totalResultados = geek_music_demo_musicas_contar($filtros);
        $musicasVisiveis = geek_music_demo_musicas_listar($filtros, $mostrar);
    }
} catch (Throwable $e) {
    // Falha de conexão/SQL: não usa fallback demonstrativo; mantém erro genérico.
    $erroCatalogo = 'Não foi possível carregar o catálogo agora. Tente novamente em instantes.';
    $estilo = '';
    $anime = '';
    $jogo = '';
    $totalResultados = 0;
    $musicasVisiveis = [];
}
$temMais = $totalResultados > count($musicasVisiveis);
$proximoMostrar = $mostrar + 8;

function url_catalogo(array $params = []): string
{
    $query = http_build_query(array_filter($params, static function ($value): bool {
        return $value !== '' && $value !== null;
    }));
    return 'musicas.php' . ($query !== '' ? '?' . $query : '');
}

$temFiltros = ($q !== '' || $estilo !== '' || $anime !== '' || $jogo !== '');

include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-catalogo">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="../index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Músicas</span>
                </nav>
                <p class="eyebrow">Explorar</p>
                <h1 class="page-title" id="titulo-catalogo">Catálogo de Músicas</h1>
                <p class="page-description">Encontre músicas geek por nome, artista, estilo, anime ou jogo. Descubra novos sons e acesse as plataformas oficiais para ouvir.</p>
            </div>
        </section>

        <section class="catalog-layout" aria-label="Busca e filtros do catálogo">
            <div class="container">
                <?php if ($erroCatalogo !== null): ?>
                    <div class="alert alert-soft alert-error gm-alert" role="alert">
                        <span class="gm-alert-icon" aria-hidden="true">!</span>
                        <p class="gm-alert-text"><?php echo htmlspecialchars($erroCatalogo, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php endif; ?>

                <div class="filters-panel">
                    <form class="filters-form" action="musicas.php" method="get" role="search" aria-label="Filtrar músicas">
                        <div class="filter-group">
                            <label class="filter-label" for="q">Buscar música ou artista</label>
                            <input class="filter-input" type="search" id="q" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ex.: Akuma no Ko, Hiro Tanaka..." maxlength="60" autocomplete="off">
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

                        <div class="filter-group">
                            <label class="filter-label" for="anime">Anime</label>
                            <select class="filter-select" id="anime" name="anime">
                                <option value="">Todos os animes</option>
                                <?php foreach ($animes as $opcao): ?>
                                    <option value="<?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $anime === $opcao ? ' selected' : ''; ?>><?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="jogo">Jogo</label>
                            <select class="filter-select" id="jogo" name="jogo">
                                <option value="">Todos os jogos</option>
                                <?php foreach ($jogos as $opcao): ?>
                                    <option value="<?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $jogo === $opcao ? ' selected' : ''; ?>><?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filters-actions">
                            <button class="btn-geek btn-primary-geek" type="submit">Filtrar</button>
                            <a class="btn-geek btn-secondary-geek" href="musicas.php">Limpar</a>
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
                            <?php if ($anime !== ''): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Anime:</span> <?php echo htmlspecialchars($anime, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                            <?php if ($jogo !== ''): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Jogo:</span> <?php echo htmlspecialchars($jogo, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="filters-meta">
                    <p class="results-count" aria-live="polite">
                        <?php if ($totalResultados === 0): ?>
                            <strong>0</strong> músicas encontradas
                        <?php elseif ($totalResultados === 1): ?>
                            Mostrando <strong>1</strong> música
                        <?php else: ?>
                            Mostrando <strong><?php echo count($musicasVisiveis); ?></strong> de <strong><?php echo $totalResultados; ?></strong> músicas
                        <?php endif; ?>
                        <?php if ($temFiltros): ?>
                            <span class="visually-muted"> com os filtros selecionados.</span>
                        <?php endif; ?>
                    </p>
                </div>

                <?php if ($totalResultados > 0): ?>
                    <div class="catalog-grid catalog-grid-4" aria-label="Lista de músicas">
                        <?php foreach ($musicasVisiveis as $musica): ?>
                            <article class="card-media catalog-card">
                                <a class="card-cover-wrap" href="<?php echo htmlspecialchars($usarDemoMusicas ? geek_music_demo_url_musica((int) $musica['id']) : 'musica.php?id=' . urlencode((string) $musica['id']), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <img class="card-cover" src="<?php echo htmlspecialchars($musica['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa da música <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="700" height="700">
                                </a>
                                <div class="card-body">
                                    <h2 class="card-title">
                                        <a href="<?php echo htmlspecialchars($usarDemoMusicas ? geek_music_demo_url_musica((int) $musica['id']) : 'musica.php?id=' . urlencode((string) $musica['id']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?></a>
                                    </h2>
                                    <p class="card-meta"><?php echo htmlspecialchars($musica['artista'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p class="card-meta-sub"><?php echo htmlspecialchars($musica['obras'] !== [] ? implode(' · ', $musica['obras']) : 'Música geek original', ENT_QUOTES, 'UTF-8'); ?></p>

                                    <div class="card-badges" aria-label="Informações da música">
                                        <?php foreach ($musica['generos'] as $genero): ?>
                                            <span class="badge badge-style"><?php echo htmlspecialchars($genero, ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endforeach; ?>
                                        <?php foreach ($musica['animes'] as $nomeAnime): ?>
                                            <span class="badge badge-anime">Anime: <?php echo htmlspecialchars($nomeAnime, ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endforeach; ?>
                                        <?php foreach ($musica['jogos'] as $nomeJogo): ?>
                                            <span class="badge badge-game">Jogo: <?php echo htmlspecialchars($nomeJogo, ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endforeach; ?>
                                        <?php if ($musica['animes'] === [] && $musica['jogos'] === []): ?>
                                            <span class="badge badge-muted">Original geek</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-actions">
                                        <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($musica['ouvir'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                            Ouvir
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <span class="sr-only">(abre em nova aba)</span>
                                        </a>
                                        <a class="section-link" href="<?php echo htmlspecialchars($usarDemoMusicas ? geek_music_demo_url_musica((int) $musica['id']) : 'musica.php?id=' . urlencode((string) $musica['id']), ENT_QUOTES, 'UTF-8'); ?>" style="padding:4px 0; font-size:0.84rem;">Detalhes</a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($temMais): ?>
                        <div class="load-more-wrap">
                            <a class="btn-geek btn-primary-geek" href="<?php echo htmlspecialchars(url_catalogo(['q' => $q, 'estilo' => $estilo, 'anime' => $anime, 'jogo' => $jogo, 'mostrar' => $proximoMostrar]), ENT_QUOTES, 'UTF-8'); ?>">
                                Carregar mais músicas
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
                        <h2 class="empty-state-title">Nenhuma música encontrada</h2>
                        <p class="empty-state-text">
                            <?php if ($q !== ''): ?>
                                Não encontramos resultados para "<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" com os filtros selecionados. Tente outro termo ou limpe os filtros.
                            <?php else: ?>
                                Não encontramos músicas com os filtros selecionados. Tente outra combinação ou limpe os filtros para ver todo o catálogo.
                            <?php endif; ?>
                        </p>
                        <div class="empty-state-actions">
                            <a class="btn-geek btn-primary-geek" href="musicas.php">Limpar filtros</a>
                            <a class="btn-geek btn-secondary-geek" href="../index.php">Voltar ao início</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
