<?php
$paginaAtual = 'inicio';
$tituloPagina = 'Geek Music — Música geek em um só lugar';
$baseUrl = '';

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/catalogo-artistas.php';
require_once __DIR__ . '/includes/demo-conteudo.php';

function gm_home_formatar_data_br(?string $data): string
{
    $data = trim((string) $data);
    if ($data === '') {
        return '';
    }
    $timestamp = strtotime($data);
    if ($timestamp === false) {
        return $data;
    }
    return date('d/m/Y', $timestamp);
}

function gm_home_resumo(string $texto, int $limite = 120): string
{
    $texto = trim(preg_replace('/\s+/u', ' ', $texto) ?? $texto);
    if ($texto === '' || mb_strlen($texto, 'UTF-8') <= $limite) {
        return $texto;
    }
    $cortado = rtrim(mb_substr($texto, 0, $limite - 1, 'UTF-8'));
    $espaco = mb_strrpos($cortado, ' ', 0, 'UTF-8');
    if ($espaco !== false && $espaco > 40) {
        $cortado = rtrim(mb_substr($cortado, 0, $espaco, 'UTF-8'));
    }
    return $cortado . '…';
}

$erroHome = null;
$destaques = [];
$recomendacoes = [];
$artistasDestaque = [];
$musicasPopulares = [];
$lancamentos = [];
$eventos = [];

try {
    $pdo = geek_music_pdo();

    // Decisão por bloco (sem filtros): busca sem resultado NÃO ativa fallback.
    $temMusicasPublicas = geek_music_catalogo_contar($pdo, []) > 0;
    $temLancamentosPublicos = geek_music_catalogo_contar_lancamentos($pdo, []) > 0;
    $temArtistasPublicos = geek_music_artistas_contar($pdo, []) > 0;

    // Carrossel: usa lançamentos reais quando existirem; senão mantém demonstrativo original.
    if ($temLancamentosPublicos) {
        $lancamentosDbCarrossel = geek_music_catalogo_listar_lancamentos($pdo, [], 4);
        foreach ($lancamentosDbCarrossel as $musica) {
            $obra = !empty($musica['obras']) ? implode(', ', array_map('strval', (array) $musica['obras'])) : 'música geek original';
            $descricao = (string) ($musica['descricao'] ?? '');
            if ($descricao === '') {
                $descricao = 'Lançamento de ' . (string) ($musica['artista'] ?? 'artista geek') . ' inspirado em ' . $obra . '.';
            }
            $destaques[] = [
                'categoria' => 'Lançamento',
                'titulo' => (string) ($musica['titulo'] ?? ''),
                'descricao' => gm_home_resumo($descricao, 150),
                'imagem' => (string) ($musica['capa'] ?? ''),
                'alt' => 'Capa de ' . (string) ($musica['titulo'] ?? 'música'),
                'cta' => 'Ver lançamento',
                'url' => 'pages/musica.php?id=' . (int) ($musica['id'] ?? 0),
                'tipo' => 'interno',
            ];
        }
    } else {
        $destaques = geek_music_demo_home_destaques();
    }

    // Recomendações manuais do MVP: músicas públicas reais (sem algoritmo personalizado).
    if ($temMusicasPublicas) {
        $recomendacoesDb = geek_music_catalogo_listar($pdo, [], 5);
        foreach ($recomendacoesDb as $musica) {
            $obra = !empty($musica['obras']) ? implode(', ', array_map('strval', (array) $musica['obras'])) : 'Original geek';
            $genero = !empty($musica['generos']) ? (string) $musica['generos'][0] : 'Geek';
            $recomendacoes[] = [
                'titulo' => (string) ($musica['titulo'] ?? ''),
                'artista' => (string) ($musica['artista'] ?? ''),
                'genero' => $genero,
                'obra' => $obra,
                'capa' => (string) ($musica['capa'] ?? ''),
                'url' => 'pages/musica.php?id=' . (int) ($musica['id'] ?? 0),
            ];
        }
    } else {
        $recomendacoes = geek_music_demo_home_recomendacoes();
    }

    // Artistas em destaque: só quando há artistas públicos elegíveis.
    if ($temArtistasPublicos) {
        $artistasDb = geek_music_artistas_listar_destaque($pdo, 5);
        foreach ($artistasDb as $artista) {
            $artistasDestaque[] = [
                'nome' => (string) ($artista['nome'] ?? ''),
                'generos' => (string) (($artista['estilo'] ?? '') !== '' ? $artista['estilo'] : 'Música geek'),
                'independente' => !empty($artista['independente']),
                'foto' => (string) ($artista['foto'] ?? ''),
                'url' => 'pages/artista.php?id=' . (int) ($artista['id'] ?? 0),
            ];
        }
    } else {
        $artistasDestaque = geek_music_demo_home_artistas_destaque();
    }

    // "Músicas populares": sem métrica real de reproduções; usa músicas públicas reais quando existirem.
    if ($temMusicasPublicas) {
        $popularesDb = geek_music_catalogo_listar($pdo, [], 5);
        foreach ($popularesDb as $musica) {
            $musicasPopulares[] = [
                'titulo' => (string) ($musica['titulo'] ?? ''),
                'artista' => (string) ($musica['artista'] ?? ''),
                'capa' => (string) ($musica['capa'] ?? ''),
                'url' => 'pages/musica.php?id=' . (int) ($musica['id'] ?? 0),
                'ouvir' => (string) ($musica['ouvir'] ?? ''),
            ];
        }
    } else {
        $musicasPopulares = geek_music_demo_home_populares();
    }

    // Lançamentos recentes: somente quando há músicas públicas com data de lançamento.
    if ($temLancamentosPublicos) {
        $lancamentosDb = geek_music_catalogo_listar_lancamentos($pdo, [], 4);
        foreach ($lancamentosDb as $musica) {
            $lancamentos[] = [
                'titulo' => (string) ($musica['titulo'] ?? ''),
                'artista' => (string) ($musica['artista'] ?? ''),
                'tipo' => (string) (($musica['extra'] ?? '') !== '' ? $musica['extra'] : (($musica['tipo_lancamento'] ?? '') !== '' ? ucfirst((string) $musica['tipo_lancamento']) : 'Single')),
                'data' => gm_home_formatar_data_br((string) ($musica['lancamento'] ?? '')),
                'capa' => (string) ($musica['capa'] ?? ''),
                'url' => 'pages/musica.php?id=' . (int) ($musica['id'] ?? 0),
                'ouvir' => (string) ($musica['ouvir'] ?? ''),
            ];
        }
    } else {
        $lancamentos = geek_music_demo_home_lancamentos();
    }

} catch (Throwable $e) {
    // Falha de conexão/SQL: não usa fallback demonstrativo para seções integradas ao banco.
    $erroHome = 'Não foi possível carregar alguns conteúdos agora. Tente novamente em instantes.';
    $destaques = [];
    $recomendacoes = [];
    $artistasDestaque = [];
    $musicasPopulares = [];
    $lancamentos = [];
}

// Eventos: sem tabela no schema atual; conteúdo estático original da Home (não depende do banco).
$eventos = geek_music_demo_home_eventos();
include __DIR__ . '/includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <h1 class="sr-only">Geek Music — música geek em um só lugar</h1>

        <?php if ($erroHome !== null): ?>
            <section class="section" aria-label="Aviso">
                <div class="container">
                    <div class="alert alert-soft alert-error gm-alert" role="alert">
                        <span class="gm-alert-icon" aria-hidden="true">!</span>
                        <p class="gm-alert-text"><?php echo htmlspecialchars($erroHome, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- 2. Carrossel de destaques -->
        <?php if ($destaques !== []): ?>
        <section class="hero-section" aria-labelledby="titulo-destaques">
            <div class="container">
                <div class="section-header hero-head">
                    <div>
                        <p class="eyebrow">Novidades da semana</p>
                        <h2 class="section-title" id="titulo-destaques">Destaques</h2>
                    </div>
                </div>

                <div class="hero-carousel" data-carousel aria-roledescription="carrossel" aria-label="Destaques do Geek Music">
                    <p class="carousel-status" data-carousel-status aria-live="polite">Destaque 1 de <?php echo count($destaques); ?></p>
                    <div class="carousel-viewport" data-carousel-viewport tabindex="0" aria-label="Slides de destaques">
                        <ul class="carousel-track" data-carousel-track>
                            <?php foreach ($destaques as $index => $destaque): ?>
                                <li class="carousel-slide" data-carousel-slide aria-roledescription="slide" aria-label="Destaque <?php echo $index + 1; ?> de <?php echo count($destaques); ?>">
                                    <article class="hero-card">
                                        <div class="hero-media" data-image-frame>
                                            <?php if (($destaque['imagem'] ?? '') !== ''): ?>
                                                <img src="<?php echo htmlspecialchars($destaque['imagem'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($destaque['alt'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?> width="1600" height="900" data-image-fallback>
                                            <?php endif; ?>
                                            <span class="image-fallback" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" width="36" height="36" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H10l2 2h5.5A2.5 2.5 0 0 1 20 8.5v9A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12.5" r="3" stroke="currentColor" stroke-width="1.5"/></svg>
                                                <span>Imagem indisponível</span>
                                            </span>
                                            <div class="hero-overlay" aria-hidden="true"></div>
                                        </div>
                                        <div class="hero-content">
                                            <span class="badge badge-cat hero-badge"><?php echo htmlspecialchars($destaque['categoria'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <p class="hero-title"><?php echo htmlspecialchars($destaque['titulo'], ENT_QUOTES, 'UTF-8'); ?></p>
                                            <p class="hero-description"><?php echo htmlspecialchars($destaque['descricao'], ENT_QUOTES, 'UTF-8'); ?></p>
                                            <div class="hero-actions">
                                                <a class="btn-geek btn-primary-geek" href="<?php echo htmlspecialchars($destaque['url'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    <?php echo htmlspecialchars($destaque['cta'], ENT_QUOTES, 'UTF-8'); ?>
                                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" aria-hidden="true">
                                                        <path d="M5 12h14m-6-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="carousel-controls" aria-label="Controles do carrossel">
                        <button type="button" class="carousel-arrow" data-carousel-prev aria-label="Destaque anterior">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" aria-hidden="true">
                                <path d="m14 6-6 6 6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button type="button" class="carousel-arrow" data-carousel-next aria-label="Próximo destaque">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" aria-hidden="true">
                                <path d="m10 6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>

                    <div class="carousel-indicators" data-carousel-indicators aria-label="Indicadores de destaques"></div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- 3. Recomendações -->
        <section class="section" aria-labelledby="titulo-recomendacoes">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="eyebrow">Nossas escolhas</p>
                        <h2 class="section-title" id="titulo-recomendacoes">Recomendações</h2>
                    </div>
                    <a class="section-link" href="pages/musicas.php">
                        Ver catálogo
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" aria-hidden="true"><path d="M5 12h14m-6-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>

                <?php if ($recomendacoes !== []): ?>
                <div class="rail" aria-label="Músicas recomendadas">
                    <?php foreach ($recomendacoes as $musica): ?>
                        <article class="card-media">
                            <a class="card-cover-wrap" href="<?php echo htmlspecialchars($musica['url'], ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>" data-image-frame>
                                <?php if (($musica['capa'] ?? '') !== ''): ?>
                                    <img class="card-cover" src="<?php echo htmlspecialchars($musica['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa da música <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="600" height="600" data-image-fallback>
                                <?php endif; ?>
                                <span class="image-fallback" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><path d="M9 18V5l10-2v13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="7" cy="18" r="2" stroke="currentColor" stroke-width="1.5"/><circle cx="17" cy="16" r="2" stroke="currentColor" stroke-width="1.5"/></svg>
                                    <span>Capa indisponível</span>
                                </span>
                            </a>
                            <div class="card-body">
                                <h3 class="card-title">
                                    <a href="<?php echo htmlspecialchars($musica['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?></a>
                                </h3>
                                <p class="card-meta"><?php echo htmlspecialchars($musica['artista'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <p class="card-meta-sub"><?php echo htmlspecialchars($musica['genero'], ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars($musica['obra'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h3 class="empty-title">Nenhuma recomendação disponível no momento</h3>
                        <p class="empty-text">Quando houver músicas públicas no catálogo, elas aparecerão aqui.</p>
                        <a class="btn-geek btn-secondary-geek" href="pages/musicas.php">Ver catálogo</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- 4. Artistas em destaque -->
        <section class="section" aria-labelledby="titulo-artistas">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="eyebrow">Cenas e vozes</p>
                        <h2 class="section-title" id="titulo-artistas">Artistas em destaque</h2>
                    </div>
                    <a class="section-link" href="pages/artistas.php">
                        Ver todos os artistas
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" aria-hidden="true"><path d="M5 12h14m-6-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>

                <?php if ($artistasDestaque !== []): ?>
                <div class="rail rail-artistas" aria-label="Artistas em destaque">
                    <?php foreach ($artistasDestaque as $artista): ?>
                        <article class="card-artist">
                            <a class="artist-link" href="<?php echo htmlspecialchars($artista['url'], ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="artist-avatar-wrap<?php echo ($artista['foto'] ?? '') !== '' ? '' : ' has-image-error'; ?>" data-image-frame>
                                    <?php if (($artista['foto'] ?? '') !== ''): ?>
                                        <img class="artist-photo" src="<?php echo htmlspecialchars($artista['foto'], ENT_QUOTES, 'UTF-8'); ?>" alt="Foto do artista <?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="500" height="500" data-image-fallback>
                                    <?php endif; ?>
                                    <span class="image-fallback" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><circle cx="12" cy="9" r="3.5" stroke="currentColor" stroke-width="1.6"/><path d="M5 20c0-3.6 3.1-6 7-6s7 2.4 7 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                    </span>
                                </div>
                                <h3 class="artist-name"><?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="artist-meta"><?php echo htmlspecialchars($artista['generos'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <?php if (!empty($artista['independente'])): ?>
                                    <span class="badge-indie">Independente</span>
                                <?php endif; ?>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h3 class="empty-title">Nenhum artista em destaque no momento</h3>
                        <p class="empty-text">Quando houver artistas aprovados e ativos, eles aparecerão aqui.</p>
                        <a class="btn-geek btn-secondary-geek" href="pages/artistas.php">Ver artistas</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- 5. Músicas populares -->
        <section class="section" aria-labelledby="titulo-populares">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="eyebrow">Em alta no Geek Music</p>
                        <h2 class="section-title" id="titulo-populares">Músicas populares</h2>
                    </div>
                    <a class="section-link" href="pages/musicas.php">
                        Ver catálogo
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" aria-hidden="true"><path d="M5 12h14m-6-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>

                <?php if ($musicasPopulares !== []): ?>
                <div class="popular-list" aria-label="Lista de músicas populares">
                    <?php foreach ($musicasPopulares as $index => $musica): ?>
                        <article class="popular-item">
                            <span class="popular-rank" aria-hidden="true"><?php echo $index + 1; ?></span>
                            <a class="popular-cover-link" href="<?php echo htmlspecialchars($musica['url'], ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>" data-image-frame>
                                <?php if (($musica['capa'] ?? '') !== ''): ?>
                                    <img class="popular-cover" src="<?php echo htmlspecialchars($musica['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa da música <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="200" height="200" data-image-fallback>
                                <?php endif; ?>
                                <span class="image-fallback" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none"><path d="M9 18V5l10-2v13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="7" cy="18" r="2" stroke="currentColor" stroke-width="1.5"/><circle cx="17" cy="16" r="2" stroke="currentColor" stroke-width="1.5"/></svg>
                                </span>
                            </a>
                            <div class="popular-info">
                                <h3>
                                    <a class="popular-title" href="<?php echo htmlspecialchars($musica['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?></a>
                                </h3>
                                <p class="popular-artist"><?php echo htmlspecialchars($musica['artista'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                            <div class="popular-action">
                                <?php if (($musica['ouvir'] ?? '') !== ''): ?>
                                    <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($musica['ouvir'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                        Ouvir
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <span class="sr-only">(abre em nova aba)</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h3 class="empty-title">Nenhuma música popular disponível no momento</h3>
                        <p class="empty-text">Quando houver músicas públicas no catálogo, elas aparecerão aqui.</p>
                        <a class="btn-geek btn-secondary-geek" href="pages/musicas.php">Ver catálogo</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- 6. Lançamentos recentes -->
        <section class="section" aria-labelledby="titulo-lancamentos">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="eyebrow">Acabou de chegar</p>
                        <h2 class="section-title" id="titulo-lancamentos">Lançamentos recentes</h2>
                    </div>
                    <a class="section-link" href="pages/lancamentos.php">
                        Ver todos os lançamentos
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" aria-hidden="true"><path d="M5 12h14m-6-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>

                <?php if ($lancamentos !== []): ?>
                <div class="releases-grid">
                    <?php foreach ($lancamentos as $lancamento): ?>
                        <article class="release-card">
                            <a class="card-cover-wrap" href="<?php echo htmlspecialchars($lancamento['url'], ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($lancamento['titulo'], ENT_QUOTES, 'UTF-8'); ?>" data-image-frame>
                                <?php if (($lancamento['capa'] ?? '') !== ''): ?>
                                    <img class="card-cover" src="<?php echo htmlspecialchars($lancamento['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa do lançamento <?php echo htmlspecialchars($lancamento['titulo'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="700" height="700" data-image-fallback>
                                <?php endif; ?>
                                <span class="image-fallback" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><path d="M9 18V5l10-2v13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="7" cy="18" r="2" stroke="currentColor" stroke-width="1.5"/><circle cx="17" cy="16" r="2" stroke="currentColor" stroke-width="1.5"/></svg>
                                    <span>Capa indisponível</span>
                                </span>
                            </a>
                            <div class="release-body">
                                <span class="release-type"><?php echo htmlspecialchars($lancamento['tipo'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <h3 class="release-title">
                                    <a href="<?php echo htmlspecialchars($lancamento['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lancamento['titulo'], ENT_QUOTES, 'UTF-8'); ?></a>
                                </h3>
                                <p class="release-meta"><?php echo htmlspecialchars($lancamento['artista'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <?php if (($lancamento['data'] ?? '') !== ''): ?>
                                    <span class="release-date"><?php echo htmlspecialchars($lancamento['data'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endif; ?>
                                <div class="release-actions">
                                    <?php if (($lancamento['ouvir'] ?? '') !== ''): ?>
                                        <a class="link-external" href="<?php echo htmlspecialchars($lancamento['ouvir'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                            Ouvir
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <span class="sr-only">(abre em nova aba)</span>
                                        </a>
                                    <?php endif; ?>
                                    <a class="section-link" href="<?php echo htmlspecialchars($lancamento['url'], ENT_QUOTES, 'UTF-8'); ?>" style="padding:4px 0; font-size:0.84rem;">Ver detalhes</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h3 class="empty-title">Nenhum lançamento disponível no momento</h3>
                        <p class="empty-text">Quando houver músicas públicas com data de lançamento, elas aparecerão aqui.</p>
                        <a class="btn-geek btn-secondary-geek" href="pages/lancamentos.php">Ver lançamentos</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- 7. Shows e eventos -->
        <section class="section" aria-labelledby="titulo-eventos">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="eyebrow">Agenda geek</p>
                        <h2 class="section-title" id="titulo-eventos">Shows e eventos</h2>
                    </div>
                    <a class="section-link" href="pages/eventos.php">
                        Ver todos os eventos
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" aria-hidden="true"><path d="M5 12h14m-6-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>

                                <?php if ($eventos !== []): ?>
                <div class="events-grid">
                    <?php foreach ($eventos as $evento): ?>
                        <article class="event-card">
                            <div class="event-date-badge" aria-label="Data: <?php echo htmlspecialchars((string)($evento['dia'] ?? ''), ENT_QUOTES, 'UTF-8'); ?> de <?php echo htmlspecialchars((string)($evento['mes'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                <span class="event-day"><?php echo htmlspecialchars((string)($evento['dia'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="event-month"><?php echo htmlspecialchars((string)($evento['mes'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="event-content">
                                <?php if (($evento['status'] ?? '') === 'passado'): ?>
                                    <span class="event-label event-label-past">Evento passado</span>
                                <?php else: ?>
                                    <span class="event-label event-label-upcoming">Próximo evento</span>
                                <?php endif; ?>
                                <h3 class="event-title"><?php echo htmlspecialchars((string)($evento['nome'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="event-attraction"><?php echo htmlspecialchars((string)($evento['atracao'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                                <div class="event-details">
                                    <p class="event-detail">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" aria-hidden="true"><path d="M12 21s-6-5.4-6-10a6 6 0 1 1 12 0c0 4.6-6 10-6 10Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="11" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>
                                        <span><?php echo htmlspecialchars((string)($evento['local'] ?? ''), ENT_QUOTES, 'UTF-8'); ?> — <?php echo htmlspecialchars((string)($evento['cidade'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                                    </p>
                                    <p class="event-detail">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.6"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                        <span><?php echo htmlspecialchars((string)($evento['hora'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                                    </p>
                                </div>
                                <div class="event-actions">
                                    <?php if (!empty($evento['link'])): ?>
                                        <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars((string)$evento['link'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                            <?php echo htmlspecialchars((string)($evento['linkTexto'] ?? 'Mais informações'), ENT_QUOTES, 'UTF-8'); ?>
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <span class="sr-only">(abre em nova aba)</span>
                                        </a>
                                    <?php else: ?>
                                        <span class="event-unavailable">Link oficial ainda não disponível.</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h3 class="empty-title">Nenhum evento cadastrado no momento</h3>
                        <p class="empty-text">A agenda de eventos ainda não possui dados reais cadastrados. Quando houver eventos, eles aparecerão aqui.</p>
                        <a class="btn-geek btn-secondary-geek" href="pages/eventos.php">Ver página de eventos</a>
                    </div>
                <?php endif; ?>

                <p class="events-note">O Geek Music apenas divulga eventos. Não somos organizadores nem responsáveis pela venda de ingressos.</p>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/includes/footer.php'; ?>
