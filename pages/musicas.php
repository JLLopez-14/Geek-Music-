<?php
$paginaAtual = 'musicas';
$tituloPagina = 'Catálogo de Músicas — Geek Music';
$baseUrl = '../';

$musicas = [
    ['id' => 1, 'titulo' => 'Akuma no Ko (Rock Ver.)', 'artista' => 'Hiro Tanaka', 'genero' => 'Rock', 'anime' => 'Attack on Titan', 'jogo' => '', 'obra' => 'Attack on Titan', 'capa' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 2, 'titulo' => 'Neon Respawn', 'artista' => 'Lia Kurogane', 'genero' => 'Synthwave', 'anime' => '', 'jogo' => 'Cyber Drift', 'obra' => 'Cyber Drift', 'capa' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
    ['id' => 3, 'titulo' => 'Boss Battle', 'artista' => 'Ryu Beats', 'genero' => 'Eletrônico', 'anime' => '', 'jogo' => 'Final Fantasy', 'obra' => 'Final Fantasy', 'capa' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 4, 'titulo' => 'Luz de Konoha', 'artista' => 'Neko Flow', 'genero' => 'Lo-fi', 'anime' => 'Naruto', 'jogo' => '', 'obra' => 'Naruto', 'capa' => 'https://images.unsplash.com/photo-1453090927415-5f45085b65c0?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
    ['id' => 5, 'titulo' => 'Pixel Hearts', 'artista' => 'Lia Kurogane', 'genero' => 'J-pop', 'anime' => '', 'jogo' => 'Stardew Valley', 'obra' => 'Stardew Valley', 'capa' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 6, 'titulo' => 'Shinigami Pulse', 'artista' => 'Sakura Noise', 'genero' => 'Metal', 'anime' => 'Death Note', 'jogo' => '', 'obra' => 'Death Note', 'capa' => 'https://images.unsplash.com/photo-1471478331149-c72f17e33c73?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 7, 'titulo' => 'Overdrive Horizon', 'artista' => 'Kenta Vox', 'genero' => 'Rock', 'anime' => '', 'jogo' => 'Sonic Frontiers', 'obra' => 'Sonic Frontiers', 'capa' => 'https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
    ['id' => 8, 'titulo' => 'Midnight Summon', 'artista' => 'Yumi Eclipse', 'genero' => 'J-pop', 'anime' => 'Jujutsu Kaisen', 'jogo' => '', 'obra' => 'Jujutsu Kaisen', 'capa' => 'https://images.unsplash.com/photo-1483412033650-1015ddeb83d1?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 9, 'titulo' => '8-Bit Rebellion', 'artista' => 'Ryu Beats', 'genero' => 'Chiptune', 'anime' => '', 'jogo' => 'Mega Man', 'obra' => 'Mega Man', 'capa' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
    ['id' => 10, 'titulo' => 'Crimson Titan', 'artista' => 'Hiro Tanaka', 'genero' => 'Rock', 'anime' => 'Attack on Titan', 'jogo' => '', 'obra' => 'Attack on Titan', 'capa' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 11, 'titulo' => 'Starlight Quest', 'artista' => 'Mika Aozora', 'genero' => 'Orquestral', 'anime' => '', 'jogo' => 'The Legend of Zelda', 'obra' => 'The Legend of Zelda', 'capa' => 'https://images.unsplash.com/photo-1462331940025-496dfbfc7564?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
    ['id' => 12, 'titulo' => 'Afterlife Frequency', 'artista' => 'Neko Flow', 'genero' => 'Lo-fi', 'anime' => 'Bleach', 'jogo' => '', 'obra' => 'Bleach', 'capa' => 'https://images.unsplash.com/photo-1487180144351-b8472da7d491?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 13, 'titulo' => 'Arena Zero', 'artista' => 'Kenta Vox', 'genero' => 'Eletrônico', 'anime' => '', 'jogo' => 'Valorant', 'obra' => 'Valorant', 'capa' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
    ['id' => 14, 'titulo' => 'Sakura Rising', 'artista' => 'Yumi Eclipse', 'genero' => 'J-pop', 'anime' => 'Demon Slayer', 'jogo' => '', 'obra' => 'Demon Slayer', 'capa' => 'https://images.unsplash.com/photo-1528360983277-13d401cdc186?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
];

function normalizar_texto(string $texto): string
{
    $texto = mb_strtolower(trim($texto), 'UTF-8');
    $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
    if ($ascii !== false && $ascii !== '') {
        $texto = $ascii;
    }
    $texto = preg_replace('/\s+/', ' ', $texto);
    return $texto ?? '';
}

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

$estilos = [];
$animes = [];
$jogos = [];
foreach ($musicas as $musica) {
    if ($musica['genero'] !== '') {
        $estilos[$musica['genero']] = $musica['genero'];
    }
    if ($musica['anime'] !== '') {
        $animes[$musica['anime']] = $musica['anime'];
    }
    if ($musica['jogo'] !== '') {
        $jogos[$musica['jogo']] = $musica['jogo'];
    }
}
natcasesort($estilos);
natcasesort($animes);
natcasesort($jogos);

if ($estilo !== '' && !isset($estilos[$estilo])) {
    $estilo = '';
}
if ($anime !== '' && !isset($animes[$anime])) {
    $anime = '';
}
if ($jogo !== '' && !isset($jogos[$jogo])) {
    $jogo = '';
}

$musicasFiltradas = array_values(array_filter($musicas, static function (array $musica) use ($q, $estilo, $anime, $jogo): bool {
    if ($q !== '') {
        $needle = normalizar_texto($q);
        $haystack = normalizar_texto($musica['titulo'] . ' ' . $musica['artista'] . ' ' . $musica['obra']);
        if ($needle === '' || strpos($haystack, $needle) === false) {
            return false;
        }
    }
    if ($estilo !== '' && $musica['genero'] !== $estilo) {
        return false;
    }
    if ($anime !== '' && $musica['anime'] !== $anime) {
        return false;
    }
    if ($jogo !== '' && $musica['jogo'] !== $jogo) {
        return false;
    }
    return true;
}));

$totalResultados = count($musicasFiltradas);
$musicasVisiveis = array_slice($musicasFiltradas, 0, $mostrar);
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
                                <a class="card-cover-wrap" href="musica.php?id=<?php echo urlencode((string) $musica['id']); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <img class="card-cover" src="<?php echo htmlspecialchars($musica['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa da música <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="700" height="700">
                                </a>
                                <div class="card-body">
                                    <h2 class="card-title">
                                        <a href="musica.php?id=<?php echo urlencode((string) $musica['id']); ?>"><?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?></a>
                                    </h2>
                                    <p class="card-meta"><?php echo htmlspecialchars($musica['artista'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p class="card-meta-sub"><?php echo htmlspecialchars($musica['obra'] !== '' ? $musica['obra'] : 'Música geek original', ENT_QUOTES, 'UTF-8'); ?></p>

                                    <div class="card-badges" aria-label="Informações da música">
                                        <span class="badge badge-style"><?php echo htmlspecialchars($musica['genero'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php if ($musica['anime'] !== ''): ?>
                                            <span class="badge badge-anime">Anime: <?php echo htmlspecialchars($musica['anime'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                        <?php if ($musica['jogo'] !== ''): ?>
                                            <span class="badge badge-game">Jogo: <?php echo htmlspecialchars($musica['jogo'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                        <?php if ($musica['anime'] === '' && $musica['jogo'] === ''): ?>
                                            <span class="badge badge-muted">Original geek</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-actions">
                                        <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($musica['ouvir'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                            Ouvir
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <span class="sr-only">(abre em nova aba)</span>
                                        </a>
                                        <a class="section-link" href="musica.php?id=<?php echo urlencode((string) $musica['id']); ?>" style="padding:4px 0; font-size:0.84rem;">Detalhes</a>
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