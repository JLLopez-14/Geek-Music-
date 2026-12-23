<?php
$paginaAtual = 'lancamentos';
$tituloPagina = 'Lançamentos e Novos Artistas — Geek Music';
$baseUrl = '../';


require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/catalogo-artistas.php';
require_once __DIR__ . '/../includes/catalogo-musicas.php';
require_once __DIR__ . '/../includes/demo-conteudo.php';

function formatar_data_br(string $data): string
{
    $timestamp = strtotime($data);
    if ($timestamp === false || trim($data) === '') {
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

$erroLancamentos = null;
$generos = [];
$obras = [];
$itemsVisiveis = [];
$totalResultados = 0;

$usarDemoLancamentos = false;
$usarDemoNovos = false;
try {
    $pdo = geek_music_pdo();

    // Decisão por seção/domínio (sem filtros): busca sem resultado NÃO ativa fallback.
    $temLancamentosPublicos = geek_music_catalogo_contar_lancamentos($pdo, []) > 0;
    $temArtistasPublicos = geek_music_artistas_contar($pdo, []) > 0;

    if ($tipo === 'novos') {
        if ($temArtistasPublicos) {
            $opcoesLancamentos = geek_music_catalogo_opcoes_filtros_lancamentos($pdo);
            $generos = $opcoesLancamentos['generos'];
            $obras = $opcoesLancamentos['obras'];
            $estilosArtistas = geek_music_artistas_opcoes_estilos($pdo);
            foreach ($estilosArtistas as $nomeGenero) {
                $generos[$nomeGenero] = $nomeGenero;
            }
            natcasesort($generos);

            if ($genero !== '' && !isset($generos[$genero])) {
                $genero = '';
            }
            if ($obra !== '' && !isset($obras[$obra])) {
                $obra = '';
            }

            $filtrosArtista = ['q' => $q, 'genero' => $genero];
            if ($obra !== '') {
                // Filtro por obra não se aplica a artistas (comportamento preservado).
                $totalResultados = 0;
                $itemsVisiveis = [];
            } else {
                $totalResultados = geek_music_artistas_contar_novos($pdo, $filtrosArtista);
                $itemsVisiveis = geek_music_artistas_listar_novos($pdo, $filtrosArtista, $mostrar);
            }
        } else {
            // Sem artistas públicos no banco: fallback demonstrativo original (somente esta seção).
            $usarDemoNovos = true;
            $opcoesDemo = geek_music_demo_opcoes_filtros_lancamentos();
            $generos = $opcoesDemo['generos'];
            $obras = $opcoesDemo['obras'];
            if ($genero !== '' && !isset($generos[$genero])) {
                $genero = '';
            }
            if ($obra !== '' && !isset($obras[$obra])) {
                $obra = '';
            }
            $filtrosArtista = ['q' => $q, 'genero' => $genero];
            if ($obra !== '') {
                $totalResultados = 0;
                $itemsVisiveis = [];
            } else {
                $totalResultados = geek_music_demo_artistas_contar_novos($filtrosArtista);
                $itemsVisiveis = geek_music_demo_artistas_listar_novos($filtrosArtista, $mostrar);
            }
        }
    } else {
        if ($temLancamentosPublicos) {
            $opcoesLancamentos = geek_music_catalogo_opcoes_filtros_lancamentos($pdo);
            $generos = $opcoesLancamentos['generos'];
            $obras = $opcoesLancamentos['obras'];
            $estilosArtistas = geek_music_artistas_opcoes_estilos($pdo);
            foreach ($estilosArtistas as $nomeGenero) {
                $generos[$nomeGenero] = $nomeGenero;
            }
            natcasesort($generos);

            if ($genero !== '' && !isset($generos[$genero])) {
                $genero = '';
            }
            if ($obra !== '' && !isset($obras[$obra])) {
                $obra = '';
            }

            $filtrosMusica = ['q' => $q, 'genero' => $genero, 'obra' => $obra];
            $totalResultados = geek_music_catalogo_contar_lancamentos($pdo, $filtrosMusica);
            $itemsVisiveis = geek_music_catalogo_listar_lancamentos($pdo, $filtrosMusica, $mostrar);
        } else {
            // Sem lançamentos públicos (músicas públicas com data) no banco: fallback demonstrativo original.
            $usarDemoLancamentos = true;
            $opcoesDemo = geek_music_demo_opcoes_filtros_lancamentos();
            $generos = $opcoesDemo['generos'];
            $obras = $opcoesDemo['obras'];
            if ($genero !== '' && !isset($generos[$genero])) {
                $genero = '';
            }
            if ($obra !== '' && !isset($obras[$obra])) {
                $obra = '';
            }
            $filtrosMusica = ['q' => $q, 'genero' => $genero, 'obra' => $obra];
            $totalResultados = geek_music_demo_lancamentos_contar($filtrosMusica);
            $itemsVisiveis = geek_music_demo_lancamentos_listar($filtrosMusica, $mostrar);
        }
    }
} catch (Throwable $e) {
    // Falha de conexão/SQL: não usa fallback demonstrativo.
    $erroLancamentos = 'Não foi possível carregar os lançamentos agora. Tente novamente em instantes.';
    $genero = '';
    $obra = '';
    $totalResultados = 0;
    $itemsVisiveis = [];
}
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
                <?php if ($erroLancamentos !== null): ?>
                    <div class="alert alert-soft alert-error gm-alert" role="alert">
                        <span class="gm-alert-icon" aria-hidden="true">!</span>
                        <p class="gm-alert-text"><?php echo htmlspecialchars($erroLancamentos, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php endif; ?>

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
                                        <a class="artist-directory-photo-link" href="<?php echo htmlspecialchars($usarDemoNovos ? geek_music_demo_url_artista((int) $artista['id']) : 'artista.php?id=' . urlencode((string) $artista['id']), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver perfil de <?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <span class="artist-avatar-wrap<?php echo ($artista['foto'] ?? '') !== '' ? '' : ' has-image-error'; ?>" data-image-frame>
                                                <?php if (($artista['foto'] ?? '') !== ''): ?>
                                                    <img class="artist-photo" src="<?php echo htmlspecialchars($artista['foto'], ENT_QUOTES, 'UTF-8'); ?>" alt="Foto do artista <?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="500" height="500" data-image-fallback>
                                                <?php endif; ?>
                                                <span class="image-fallback" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><circle cx="12" cy="9" r="3.5" stroke="currentColor" stroke-width="1.6"/><path d="M5 20c0-3.6 3.1-6 7-6s7 2.4 7 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                                </span>
                                            </span>
                                        </a>
                                        <?php if (!empty($artista['independente'])): ?>
                                            <span class="badge-indie artist-directory-badge">Independente</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-body artist-directory-body">
                                        <p class="artist-directory-label">Novo artista</p>
                                        <h2 class="card-title artist-directory-name">
                                            <a href="<?php echo htmlspecialchars($usarDemoNovos ? geek_music_demo_url_artista((int) $artista['id']) : 'artista.php?id=' . urlencode((string) $artista['id']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?></a>
                                        </h2>
                                        <p class="artist-directory-style"><?php echo htmlspecialchars($artista['estilo'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <p class="artist-directory-bio"><?php echo htmlspecialchars($artista['descricao'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <div class="card-badges artist-directory-tags" aria-label="Estilos do artista">
                                            <?php foreach (array_slice($artista['generos'], 0, 3) as $g): ?>
                                                <span class="badge badge-style"><?php echo htmlspecialchars($g, ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="card-actions artist-directory-actions">
                                            <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($usarDemoNovos ? geek_music_demo_url_artista((int) $artista['id']) : 'artista.php?id=' . urlencode((string) $artista['id']), ENT_QUOTES, 'UTF-8'); ?>">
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
                                    <a class="card-cover-wrap" href="<?php echo htmlspecialchars($usarDemoLancamentos ? geek_music_demo_url_musica((int) $item['id']) : 'musica.php?id=' . urlencode((string) $item['id']), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($item['titulo'], ENT_QUOTES, 'UTF-8'); ?>" data-image-frame>
                                        <?php if (($item['capa'] ?? '') !== ''): ?>
                                            <img class="card-cover" src="<?php echo htmlspecialchars($item['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa do lançamento <?php echo htmlspecialchars($item['titulo'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="700" height="700" data-image-fallback>
                                        <?php endif; ?>
                                        <span class="image-fallback" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H10l2 2h5.5A2.5 2.5 0 0 1 20 8.5v9A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12.5" r="3" stroke="currentColor" stroke-width="1.5"/></svg>
                                            <span>Capa indisponível</span>
                                        </span>
                                    </a>
                                    <div class="card-body">
                                        <div class="release-topline">
                                            <span class="release-type"><?php echo htmlspecialchars(($item['extra'] !== '' ? $item['extra'] : ($item['tipo_lancamento'] !== '' ? ucfirst($item['tipo_lancamento']) : 'Single digital')), ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php if (!empty($item['lancamento'])): ?>
                                                <time class="release-date" datetime="<?php echo htmlspecialchars($item['lancamento'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(formatar_data_br($item['lancamento']), ENT_QUOTES, 'UTF-8'); ?></time>
                                            <?php endif; ?>
                                        </div>
                                        <h2 class="card-title">
                                            <a href="<?php echo htmlspecialchars($usarDemoLancamentos ? geek_music_demo_url_musica((int) $item['id']) : 'musica.php?id=' . urlencode((string) $item['id']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($item['titulo'], ENT_QUOTES, 'UTF-8'); ?></a>
                                        </h2>
                                        <p class="card-meta"><?php echo htmlspecialchars($item['artista'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <p class="card-meta-sub"><?php echo htmlspecialchars($item['obras'] !== [] ? implode(' · ', $item['obras']) : 'Música geek original', ENT_QUOTES, 'UTF-8'); ?></p>
                                        <div class="card-badges" aria-label="Informações do lançamento">
                                            <?php foreach ($item['generos'] as $g): ?>
                                                <span class="badge badge-style"><?php echo htmlspecialchars($g, ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php endforeach; ?>
                                            <?php foreach ($item['animes'] as $nomeAnime): ?>
                                                <span class="badge badge-anime">Anime: <?php echo htmlspecialchars($nomeAnime, ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php endforeach; ?>
                                            <?php foreach ($item['jogos'] as $nomeJogo): ?>
                                                <span class="badge badge-game">Jogo: <?php echo htmlspecialchars($nomeJogo, ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php endforeach; ?>
                                            <?php if ($item['animes'] === [] && $item['jogos'] === []): ?>
                                                <span class="badge badge-muted">Original geek</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-actions">
                                            <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($item['ouvir'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                                Ouvir
                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                <span class="sr-only">(abre em nova aba)</span>
                                            </a>
                                            <a class="section-link" href="<?php echo htmlspecialchars($usarDemoLancamentos ? geek_music_demo_url_musica((int) $item['id']) : 'musica.php?id=' . urlencode((string) $item['id']), ENT_QUOTES, 'UTF-8'); ?>" style="padding:4px 0; font-size:0.84rem;">Detalhes</a>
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
