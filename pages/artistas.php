<?php
$paginaAtual = 'artistas';
$tituloPagina = 'Diretório de Artistas — Geek Music';
$baseUrl = '../';

$artistas = [
    [
        'id' => 1,
        'nome' => 'Yumi Eclipse',
        'estilo' => 'J-pop / Anison',
        'generos' => ['J-pop', 'Anison'],
        'descricao' => 'Voz marcante em aberturas com energia de anime e refrões que grudam na memória.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=500&q=80',
    ],
    [
        'id' => 2,
        'nome' => 'Hiro Tanaka',
        'estilo' => 'Rock / Anime OST',
        'generos' => ['Rock', 'Anime OST'],
        'descricao' => 'Guitarras pesadas e climão épico para fãs de batalhas, shounens e títulos de ação.',
        'independente' => false,
        'foto' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=500&q=80',
    ],
    [
        'id' => 3,
        'nome' => 'Lia Kurogane',
        'estilo' => 'Synthwave / Game Music',
        'generos' => ['Synthwave', 'Game Music'],
        'descricao' => 'Paisagens neon, nostalgia de arcade e batidas eletrônicas para noites de gameplay.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=500&q=80',
    ],
    [
        'id' => 4,
        'nome' => 'Ryu Beats',
        'estilo' => 'Chiptune / Eletrônico',
        'generos' => ['Chiptune', 'Eletrônico'],
        'descricao' => 'Do 8-bit ao drop moderno, cria trilhas com alma de fase secreta e boss battle.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1521119989659-a83eee488004?auto=format&fit=crop&w=500&q=80',
    ],
    [
        'id' => 5,
        'nome' => 'Sakura Noise',
        'estilo' => 'Metal Alternativo',
        'generos' => ['Metal', 'Alternativo'],
        'descricao' => 'Som intenso com letras sombrias, perfeito para quem curte animes dark e atmosfera pesada.',
        'independente' => false,
        'foto' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=500&q=80',
    ],
    [
        'id' => 6,
        'nome' => 'Neko Flow',
        'estilo' => 'Lo-fi / Chillhop',
        'generos' => ['Lo-fi', 'Chillhop'],
        'descricao' => 'Beats calmos para estudar, ler mangá ou revisitar cenas marcantes de anime.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=500&q=80',
    ],
    [
        'id' => 7,
        'nome' => 'Kenta Vox',
        'estilo' => 'Rock / Eletrônico',
        'generos' => ['Rock', 'Eletrônico'],
        'descricao' => 'Mistura vocais potentes e sintetizadores para trilhas com cara de torneio e rivalidade.',
        'independente' => false,
        'foto' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80',
    ],
    [
        'id' => 8,
        'nome' => 'Mika Aozora',
        'estilo' => 'Orquestral / Game Music',
        'generos' => ['Orquestral', 'Game Music'],
        'descricao' => 'Arranjos cinematográficos inspirados em RPGs, aventuras e mundos fantásticos.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=500&q=80',
    ],
    [
        'id' => 9,
        'nome' => 'Pixel Ronin',
        'estilo' => 'Chiptune / Rock',
        'generos' => ['Chiptune', 'Rock'],
        'descricao' => 'Riffs rápidos e timbres retrô que lembram cartuchos, fliperamas e speedruns.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1504257432389-52343af06ae3?auto=format&fit=crop&w=500&q=80',
    ],
    [
        'id' => 10,
        'nome' => 'Aki Haru',
        'estilo' => 'J-pop / Pop Rock',
        'generos' => ['J-pop', 'Pop Rock'],
        'descricao' => 'Canções leves e emotivas com clima de ending de anime e histórias de amizade.',
        'independente' => false,
        'foto' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=500&q=80',
    ],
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
foreach ($artistas as $artista) {
    foreach ($artista['generos'] as $genero) {
        $estilos[$genero] = $genero;
    }
}
natcasesort($estilos);

if ($estilo !== '' && !isset($estilos[$estilo])) {
    $estilo = '';
}

$artistasFiltrados = array_values(array_filter($artistas, static function (array $artista) use ($q, $estilo): bool {
    if ($q !== '') {
        $needle = normalizar_texto($q);
        $haystack = normalizar_texto($artista['nome'] . ' ' . $artista['estilo'] . ' ' . $artista['descricao']);
        if ($needle === '' || strpos($haystack, $needle) === false) {
            return false;
        }
    }
    if ($estilo !== '' && !in_array($estilo, $artista['generos'], true)) {
        return false;
    }
    return true;
}));

$totalResultados = count($artistasFiltrados);
$artistasVisiveis = array_slice($artistasFiltrados, 0, $mostrar);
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
                                    <p class="artist-directory-label">Artista geek</p>
                                    <h2 class="card-title artist-directory-name">
                                        <a href="artista.php?id=<?php echo urlencode((string) $artista['id']); ?>"><?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?></a>
                                    </h2>
                                    <p class="artist-directory-style"><?php echo htmlspecialchars($artista['estilo'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p class="artist-directory-bio"><?php echo htmlspecialchars($artista['descricao'], ENT_QUOTES, 'UTF-8'); ?></p>

                                    <div class="card-badges artist-directory-tags" aria-label="Estilos do artista">
                                        <?php foreach (array_slice($artista['generos'], 0, 3) as $genero): ?>
                                            <span class="badge badge-style"><?php echo htmlspecialchars($genero, ENT_QUOTES, 'UTF-8'); ?></span>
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