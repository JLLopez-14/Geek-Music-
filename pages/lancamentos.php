<?php
$paginaAtual = 'lancamentos';
$tituloPagina = 'Lançamentos e Novos Artistas — Geek Music';
$baseUrl = '../';

$lancamentos = [
    ['id' => 1, 'titulo' => 'Crimson Titan', 'artista' => 'Hiro Tanaka', 'genero' => 'Rock', 'anime' => 'Attack on Titan', 'jogo' => '', 'obra' => 'Attack on Titan', 'tipo' => 'Single', 'data' => '2026-05-10', 'capa' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 2, 'titulo' => 'Neon Respawn', 'artista' => 'Lia Kurogane', 'genero' => 'Synthwave', 'anime' => '', 'jogo' => 'Cyber Drift', 'obra' => 'Cyber Drift', 'tipo' => 'Single', 'data' => '2026-05-07', 'capa' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
    ['id' => 3, 'titulo' => 'Midnight Summon', 'artista' => 'Yumi Eclipse', 'genero' => 'J-pop', 'anime' => 'Jujutsu Kaisen', 'jogo' => '', 'obra' => 'Jujutsu Kaisen', 'tipo' => 'EP', 'data' => '2026-05-02', 'capa' => 'https://images.unsplash.com/photo-1483412033650-1015ddeb83d1?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 4, 'titulo' => 'Boss Rush Protocol', 'artista' => 'Ryu Beats', 'genero' => 'Chiptune', 'anime' => '', 'jogo' => 'Mega Man', 'obra' => 'Mega Man', 'tipo' => 'Single', 'data' => '2026-04-28', 'capa' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
    ['id' => 5, 'titulo' => 'Sakura Rising', 'artista' => 'Yumi Eclipse', 'genero' => 'J-pop', 'anime' => 'Demon Slayer', 'jogo' => '', 'obra' => 'Demon Slayer', 'tipo' => 'Single', 'data' => '2026-04-24', 'capa' => 'https://images.unsplash.com/photo-1528360983277-13d401cdc186?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 6, 'titulo' => 'Afterlife Frequency', 'artista' => 'Neko Flow', 'genero' => 'Lo-fi', 'anime' => 'Bleach', 'jogo' => '', 'obra' => 'Bleach', 'tipo' => 'Álbum', 'data' => '2026-04-20', 'capa' => 'https://images.unsplash.com/photo-1487180144351-b8472da7d491?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
    ['id' => 7, 'titulo' => 'Arena Zero', 'artista' => 'Kenta Vox', 'genero' => 'Eletrônico', 'anime' => '', 'jogo' => 'Valorant', 'obra' => 'Valorant', 'tipo' => 'Single', 'data' => '2026-04-16', 'capa' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 8, 'titulo' => 'Starlight Quest', 'artista' => 'Mika Aozora', 'genero' => 'Orquestral', 'anime' => '', 'jogo' => 'The Legend of Zelda', 'obra' => 'The Legend of Zelda', 'tipo' => 'EP', 'data' => '2026-04-11', 'capa' => 'https://images.unsplash.com/photo-1462331940025-496dfbfc7564?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
    ['id' => 9, 'titulo' => 'Shinigami Pulse', 'artista' => 'Sakura Noise', 'genero' => 'Metal', 'anime' => 'Death Note', 'jogo' => '', 'obra' => 'Death Note', 'tipo' => 'Single', 'data' => '2026-04-06', 'capa' => 'https://images.unsplash.com/photo-1471478331149-c72f17e33c73?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://www.youtube.com/'],
    ['id' => 10, 'titulo' => 'Overdrive Horizon', 'artista' => 'Kenta Vox', 'genero' => 'Rock', 'anime' => '', 'jogo' => 'Sonic Frontiers', 'obra' => 'Sonic Frontiers', 'tipo' => 'Single', 'data' => '2026-03-30', 'capa' => 'https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?auto=format&fit=crop&w=700&q=80', 'ouvir' => 'https://open.spotify.com/'],
];

$novosArtistas = [
    ['id' => 3, 'nome' => 'Lia Kurogane', 'estilo' => 'Synthwave / Game Music', 'generos' => ['Synthwave', 'Game Music'], 'descricao' => 'Produz faixas neon inspiradas em arcades, corridas futuristas e noites de gameplay.', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=500&q=80'],
    ['id' => 6, 'nome' => 'Neko Flow', 'estilo' => 'Lo-fi / Chillhop', 'generos' => ['Lo-fi', 'Chillhop'], 'descricao' => 'Beats calmos para estudar, ler mangá e revisitar cenas marcantes de anime.', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=500&q=80'],
    ['id' => 8, 'nome' => 'Mika Aozora', 'estilo' => 'Orquestral / Game Music', 'generos' => ['Orquestral', 'Game Music'], 'descricao' => 'Arranjos cinematográficos inspirados em RPGs, aventuras e mundos fantásticos.', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=500&q=80'],
    ['id' => 4, 'nome' => 'Ryu Beats', 'estilo' => 'Chiptune / Eletrônico', 'generos' => ['Chiptune', 'Eletrônico'], 'descricao' => 'Mistura 8-bit com batidas modernas para trilhas com cara de boss battle.', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1521119989659-a83eee488004?auto=format&fit=crop&w=500&q=80'],
    ['id' => 9, 'nome' => 'Pixel Ronin', 'estilo' => 'Chiptune / Rock', 'generos' => ['Chiptune', 'Rock'], 'descricao' => 'Riffs rápidos e timbres retrô que lembram cartuchos, fliperamas e speedruns.', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1504257432389-52343af06ae3?auto=format&fit=crop&w=500&q=80'],
    ['id' => 1, 'nome' => 'Yumi Eclipse', 'estilo' => 'J-pop / Anison', 'generos' => ['J-pop', 'Anison'], 'descricao' => 'Voz marcante em aberturas com energia de anime e refrões que grudam na memória.', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=500&q=80'],
    ['id' => 7, 'nome' => 'Kenta Vox', 'estilo' => 'Rock / Eletrônico', 'generos' => ['Rock', 'Eletrônico'], 'descricao' => 'Mistura vocais potentes e sintetizadores para trilhas com clima de torneio.', 'independente' => false, 'foto' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80'],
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

function formatar_data_br(string $data): string
{
    $timestamp = strtotime($data);
    if ($timestamp === false) {
        return $data;
    }
    return date('d/m/Y', $timestamp);
}

$tipo = isset($_GET['tipo']) ? trim((string) $_GET['tipo']) : 'lancamentos';
if (!in_array($tipo, ['lancamentos', 'novos'], true)) {
    $tipo = 'lancamentos';
}

$q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$genero = isset($_GET['genero']) ? trim((string) $_GET['genero']) : '';
$obra = isset($_GET['obra']) ? trim((string) $_GET['obra']) : '';
$mostrar = isset($_GET['mostrar']) ? (int) $_GET['mostrar'] : 6;

if (mb_strlen($q, 'UTF-8') > 60) {
    $q = mb_substr($q, 0, 60, 'UTF-8');
}
if ($mostrar < 6) {
    $mostrar = 6;
}
if ($mostrar > 50) {
    $mostrar = 50;
}

$generos = [];
$obras = [];
foreach ($lancamentos as $item) {
    if ($item['genero'] !== '') {
        $generos[$item['genero']] = $item['genero'];
    }
    if ($item['obra'] !== '') {
        $obras[$item['obra']] = $item['obra'];
    }
}
foreach ($novosArtistas as $artista) {
    foreach ($artista['generos'] as $g) {
        $generos[$g] = $g;
    }
}
natcasesort($generos);
natcasesort($obras);

if ($genero !== '' && !isset($generos[$genero])) {
    $genero = '';
}
if ($obra !== '' && !isset($obras[$obra])) {
    $obra = '';
}

$lancamentosFiltrados = array_values(array_filter($lancamentos, static function (array $item) use ($q, $genero, $obra): bool {
    if ($q !== '') {
        $needle = normalizar_texto($q);
        $haystack = normalizar_texto($item['titulo'] . ' ' . $item['artista'] . ' ' . $item['obra'] . ' ' . $item['genero']);
        if ($needle === '' || strpos($haystack, $needle) === false) {
            return false;
        }
    }
    if ($genero !== '' && $item['genero'] !== $genero) {
        return false;
    }
    if ($obra !== '' && $item['obra'] !== $obra) {
        return false;
    }
    return true;
}));

usort($lancamentosFiltrados, static function (array $a, array $b): int {
    return strcmp($b['data'], $a['data']);
});

$artistasFiltrados = array_values(array_filter($novosArtistas, static function (array $artista) use ($q, $genero, $obra): bool {
    if ($q !== '') {
        $needle = normalizar_texto($q);
        $haystack = normalizar_texto($artista['nome'] . ' ' . $artista['estilo'] . ' ' . $artista['descricao']);
        if ($needle === '' || strpos($haystack, $needle) === false) {
            return false;
        }
    }
    if ($genero !== '' && !in_array($genero, $artista['generos'], true)) {
        return false;
    }
    if ($obra !== '') {
        return false;
    }
    return true;
}));

usort($artistasFiltrados, static function (array $a, array $b): int {
    return ((int) $b['independente']) <=> ((int) $a['independente']);
});

$items = $tipo === 'novos' ? $artistasFiltrados : $lancamentosFiltrados;
$totalResultados = count($items);
$itemsVisiveis = array_slice($items, 0, $mostrar);
$temMais = $totalResultados > count($itemsVisiveis);
$proximoMostrar = $mostrar + 6;

function url_lancamentos(array $params = []): string
{
    $query = http_build_query(array_filter($params, static function ($value): bool {
        return $value !== '' && $value !== null;
    }));
    return 'lancamentos.php' . ($query !== '' ? '?' . $query : '');
}

$temFiltros = ($q !== '' || $genero !== '' || $obra !== '');

include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-lancamentos">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="../index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Lançamentos</span>
                </nav>
                <p class="eyebrow">Novidades</p>
                <h1 class="page-title" id="titulo-lancamentos">Lançamentos e Novos Artistas</h1>
                <p class="page-description">Acompanhe músicas geek recém-lançadas e descubra novos artistas da cena, com destaque especial para talentos independentes.</p>
            </div>
        </section>

        <section class="catalog-layout" aria-label="Busca e filtros de lançamentos">
            <div class="container">
                <div class="filters-panel">
                    <form class="filters-form filters-form-lancamentos" action="lancamentos.php" method="get" role="search" aria-label="Filtrar lançamentos e novos artistas">
                        <input type="hidden" name="tipo" value="<?php echo htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8'); ?>">

                        <div class="filter-group">
                            <label class="filter-label" for="q">Buscar música ou artista</label>
                            <input class="filter-input" type="search" id="q" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ex.: Neon Respawn, Lia Kurogane..." maxlength="60" autocomplete="off">
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="genero">Gênero musical</label>
                            <select class="filter-select" id="genero" name="genero">
                                <option value="">Todos os gêneros</option>
                                <?php foreach ($generos as $opcao): ?>
                                    <option value="<?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $genero === $opcao ? ' selected' : ''; ?>><?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="obra">Obra relacionada</label>
                            <select class="filter-select" id="obra" name="obra">
                                <option value="">Todas as obras</option>
                                <?php foreach ($obras as $opcao): ?>
                                    <option value="<?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $obra === $opcao ? ' selected' : ''; ?>><?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filters-actions">
                            <button class="btn-geek btn-primary-geek" type="submit">Filtrar</button>
                            <a class="btn-geek btn-secondary-geek" href="<?php echo htmlspecialchars(url_lancamentos(['tipo' => $tipo]), ENT_QUOTES, 'UTF-8'); ?>">Limpar</a>
                        </div>
                    </form>

                    <?php if ($temFiltros): ?>
                        <div class="active-filters" aria-label="Filtros ativos">
                            <span class="filter-chip"><span class="filter-chip-label">Filtros ativos</span></span>
                            <?php if ($q !== ''): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Busca:</span> <?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                            <?php if ($genero !== ''): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Gênero:</span> <?php echo htmlspecialchars($genero, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                            <?php if ($obra !== ''): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Obra:</span> <?php echo htmlspecialchars($obra, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="tabs-switch" role="tablist" aria-label="Seções de lançamentos">
                    <a class="tab-switch-link<?php echo $tipo === 'lancamentos' ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $tipo === 'lancamentos' ? 'true' : 'false'; ?>" href="<?php echo htmlspecialchars(url_lancamentos(['tipo' => 'lancamentos', 'q' => $q, 'genero' => $genero, 'obra' => $obra]), ENT_QUOTES, 'UTF-8'); ?>">Lançamentos recentes</a>
                    <a class="tab-switch-link<?php echo $tipo === 'novos' ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $tipo === 'novos' ? 'true' : 'false'; ?>" href="<?php echo htmlspecialchars(url_lancamentos(['tipo' => 'novos', 'q' => $q, 'genero' => $genero, 'obra' => $obra]), ENT_QUOTES, 'UTF-8'); ?>">Novos artistas</a>
                </div>

                <div class="filters-meta">
                    <p class="results-count" aria-live="polite">
                        <?php if ($tipo === 'novos'): ?>
                            <?php if ($totalResultados === 0): ?>
                                <strong>0</strong> novos artistas encontrados
                            <?php elseif ($totalResultados === 1): ?>
                                Mostrando <strong>1</strong> novo artista
                            <?php else: ?>
                                Mostrando <strong><?php echo count($itemsVisiveis); ?></strong> de <strong><?php echo $totalResultados; ?></strong> novos artistas
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if ($totalResultados === 0): ?>
                                <strong>0</strong> lançamentos encontrados
                            <?php elseif ($totalResultados === 1): ?>
                                Mostrando <strong>1</strong> lançamento
                            <?php else: ?>
                                Mostrando <strong><?php echo count($itemsVisiveis); ?></strong> de <strong><?php echo $totalResultados; ?></strong> lançamentos
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php if ($temFiltros): ?>
                            <span class="visually-muted"> com os filtros selecionados.</span>
                        <?php endif; ?>
                    </p>
                </div>

                <?php if ($tipo === 'novos'): ?>
                    <?php if ($totalResultados > 0): ?>
                        <div class="artists-directory-grid" aria-label="Lista de novos artistas">
                            <?php foreach ($itemsVisiveis as $artista): ?>
                                <article class="card-media artist-directory-card<?php echo $artista['independente'] ? ' is-independent' : ''; ?>">
                                    <div class="artist-directory-top">
                                        <a class="artist-directory-photo-link" href="artista.php?id=<?php echo urlencode((string) $artista['id']); ?>" aria-label="Ver perfil de <?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <span class="artist-avatar-wrap">
                                                <img class="artist-photo" src="<?php echo htmlspecialchars($artista['foto'], ENT_QUOTES, 'UTF-8'); ?>" alt="Foto do artista <?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="500" height="500">
                                            </span>
                                        </a>
                                        <?php if ($artista['independente']): ?>
                                            <span class="badge-indie artist-directory-badge">Independente</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-body artist-directory-body">
                                        <p class="artist-directory-label">Novo artista</p>
                                        <h2 class="card-title artist-directory-name">
                                            <a href="artista.php?id=<?php echo urlencode((string) $artista['id']); ?>"><?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?></a>
                                        </h2>
                                        <p class="artist-directory-style"><?php echo htmlspecialchars($artista['estilo'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <p class="artist-directory-bio"><?php echo htmlspecialchars($artista['descricao'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <div class="card-badges artist-directory-tags" aria-label="Estilos do artista">
                                            <?php foreach (array_slice($artista['generos'], 0, 3) as $g): ?>
                                                <span class="badge badge-style"><?php echo htmlspecialchars($g, ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="card-actions artist-directory-actions">
                                            <a class="btn-geek btn-secondary-geek btn-sm-geek" href="artista.php?id=<?php echo urlencode((string) $artista['id']); ?>">
                                                Ver perfil
                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state" role="status" aria-live="polite">
                            <div class="empty-state-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="26" height="26" fill="none"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/><path d="m16.2 16.2 3.3 3.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            </div>
                            <h2 class="empty-state-title">Nenhum novo artista encontrado</h2>
                            <p class="empty-state-text">Não encontramos novos artistas com os filtros selecionados. Tente outra combinação ou limpe os filtros.</p>
                            <div class="empty-state-actions">
                                <a class="btn-geek btn-primary-geek" href="<?php echo htmlspecialchars(url_lancamentos(['tipo' => 'novos']), ENT_QUOTES, 'UTF-8'); ?>">Limpar filtros</a>
                                <a class="btn-geek btn-secondary-geek" href="artistas.php">Ver todos os artistas</a>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <?php if ($totalResultados > 0): ?>
                        <div class="catalog-grid catalog-grid-4" aria-label="Lista de lançamentos recentes">
                            <?php foreach ($itemsVisiveis as $item): ?>
                                <article class="card-media catalog-card">
                                    <a class="card-cover-wrap" href="musica.php?id=<?php echo urlencode((string) $item['id']); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($item['titulo'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <img class="card-cover" src="<?php echo htmlspecialchars($item['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa do lançamento <?php echo htmlspecialchars($item['titulo'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="700" height="700">
                                    </a>
                                    <div class="card-body">
                                        <div class="release-topline">
                                            <span class="release-type"><?php echo htmlspecialchars($item['tipo'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <time class="release-date" datetime="<?php echo htmlspecialchars($item['data'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(formatar_data_br($item['data']), ENT_QUOTES, 'UTF-8'); ?></time>
                                        </div>
                                        <h2 class="card-title">
                                            <a href="musica.php?id=<?php echo urlencode((string) $item['id']); ?>"><?php echo htmlspecialchars($item['titulo'], ENT_QUOTES, 'UTF-8'); ?></a>
                                        </h2>
                                        <p class="card-meta"><?php echo htmlspecialchars($item['artista'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <p class="card-meta-sub"><?php echo htmlspecialchars($item['obra'] !== '' ? $item['obra'] : 'Música geek original', ENT_QUOTES, 'UTF-8'); ?></p>
                                        <div class="card-badges" aria-label="Informações do lançamento">
                                            <span class="badge badge-style"><?php echo htmlspecialchars($item['genero'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php if ($item['anime'] !== ''): ?>
                                                <span class="badge badge-anime">Anime: <?php echo htmlspecialchars($item['anime'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php endif; ?>
                                            <?php if ($item['jogo'] !== ''): ?>
                                                <span class="badge badge-game">Jogo: <?php echo htmlspecialchars($item['jogo'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-actions">
                                            <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($item['ouvir'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                                Ouvir
                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                <span class="sr-only">(abre em nova aba)</span>
                                            </a>
                                            <a class="section-link" href="musica.php?id=<?php echo urlencode((string) $item['id']); ?>" style="padding:4px 0; font-size:0.84rem;">Detalhes</a>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state" role="status" aria-live="polite">
                            <div class="empty-state-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="26" height="26" fill="none"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/><path d="m16.2 16.2 3.3 3.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            </div>
                            <h2 class="empty-state-title">Nenhum lançamento encontrado</h2>
                            <p class="empty-state-text">Não encontramos lançamentos com os filtros selecionados. Tente outra combinação ou limpe os filtros.</p>
                            <div class="empty-state-actions">
                                <a class="btn-geek btn-primary-geek" href="<?php echo htmlspecialchars(url_lancamentos(['tipo' => 'lancamentos']), ENT_QUOTES, 'UTF-8'); ?>">Limpar filtros</a>
                                <a class="btn-geek btn-secondary-geek" href="musicas.php">Ver catálogo de músicas</a>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($temMais): ?>
                    <div class="load-more-wrap">
                        <a class="btn-geek btn-primary-geek" href="<?php echo htmlspecialchars(url_lancamentos(['tipo' => $tipo, 'q' => $q, 'genero' => $genero, 'obra' => $obra, 'mostrar' => $proximoMostrar]), ENT_QUOTES, 'UTF-8'); ?>">
                            Carregar mais
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>