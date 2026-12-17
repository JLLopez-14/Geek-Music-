<?php
$paginaAtual = 'inicio';
$tituloPagina = 'Geek Music — Música geek em um só lugar';
$baseUrl = '';

$destaques = [
    [
        'categoria' => 'Lançamento',
        'titulo' => 'Akuma no Ko ganha versão rock para abrir a nova temporada',
        'descricao' => 'O single reúne guitarras pesadas e clima de anime em um lançamento feito para fãs de Attack on Titan.',
        'imagem' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=1600&q=80',
        'alt' => '',
        'cta' => 'Ver lançamento',
        'url' => 'pages/musica.php?id=1',
        'tipo' => 'interno',
    ],
    [
        'categoria' => 'Novo artista',
        'titulo' => 'Lia Kurogane estreia com som que mistura J-pop e synthwave',
        'descricao' => 'A artista independente chega ao Geek Music com identidade própria, influências de games e vocais marcantes.',
        'imagem' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=1600&q=80',
        'alt' => '',
        'cta' => 'Ver artista',
        'url' => 'pages/artista.php?id=2',
        'tipo' => 'interno',
    ],
    [
        'categoria' => 'Show',
        'titulo' => 'Noite Geek em São Paulo reúne anisons, RPG e comunidade',
        'descricao' => 'O evento traz bandas e DJs com trilhas de anime, games e cultura pop para um show especial na capital.',
        'imagem' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=1600&q=80',
        'alt' => '',
        'cta' => 'Ver evento',
        'url' => 'pages/eventos.php',
        'tipo' => 'interno',
    ],
    [
        'categoria' => 'Lançamento',
        'titulo' => 'Boss Battle EP traz energia de videogame para a pista',
        'descricao' => 'Ryu Beats lança um EP inspirado em batalhas de RPG, com batidas eletrônicas e clima de arcade.',
        'imagem' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=1600&q=80',
        'alt' => '',
        'cta' => 'Ver lançamento',
        'url' => 'pages/musica.php?id=4',
        'tipo' => 'interno',
    ],
];

$recomendacoes = [
    ['titulo' => 'Akuma no Ko (Rock Ver.)', 'artista' => 'Hiro Tanaka', 'genero' => 'Rock', 'obra' => 'Attack on Titan', 'capa' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=600&q=80', 'url' => 'pages/musica.php?id=1'],
    ['titulo' => 'Neon Respawn', 'artista' => 'Lia Kurogane', 'genero' => 'Synthwave', 'obra' => 'Original geek', 'capa' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=600&q=80', 'url' => 'pages/musica.php?id=2'],
    ['titulo' => 'Boss Battle', 'artista' => 'Ryu Beats', 'genero' => 'Eletrônico', 'obra' => 'RPG / Games', 'capa' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=600&q=80', 'url' => 'pages/musica.php?id=4'],
    ['titulo' => 'Luz de Konoha', 'artista' => 'Neko Flow', 'genero' => 'Lo-fi', 'obra' => 'Naruto', 'capa' => 'https://images.unsplash.com/photo-1453090927415-5f45085b65c0?auto=format&fit=crop&w=600&q=80', 'url' => 'pages/musica.php?id=5'],
    ['titulo' => 'Pixel Hearts', 'artista' => 'Lia Kurogane', 'genero' => 'J-pop', 'obra' => 'Games retrô', 'capa' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?auto=format&fit=crop&w=600&q=80', 'url' => 'pages/musica.php?id=6'],
];

$artistasDestaque = [
    ['nome' => 'Hiro Tanaka', 'generos' => 'Rock, anison', 'independente' => false, 'foto' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=500&q=80', 'url' => 'pages/artista.php?id=1'],
    ['nome' => 'Lia Kurogane', 'generos' => 'Synthwave, J-pop', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1487180144351-b8472da7d491?auto=format&fit=crop&w=500&q=80', 'url' => 'pages/artista.php?id=2'],
    ['nome' => 'Ryu Beats', 'generos' => 'Eletrônico, game music', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=500&q=80', 'url' => 'pages/artista.php?id=3'],
    ['nome' => 'Neko Flow', 'generos' => 'Lo-fi, rap geek', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=500&q=80', 'url' => 'pages/artista.php?id=4'],
    ['nome' => 'Sakura Noise', 'generos' => 'Metal, rock', 'independente' => false, 'foto' => 'https://images.unsplash.com/photo-1471478331149-c72f17e33c73?auto=format&fit=crop&w=500&q=80', 'url' => 'pages/artista.php?id=5'],
];

$musicasPopulares = [
    ['titulo' => 'Akuma no Ko (Rock Ver.)', 'artista' => 'Hiro Tanaka', 'capa' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=200&q=80', 'url' => 'pages/musica.php?id=1', 'ouvir' => 'https://www.youtube.com/'],
    ['titulo' => 'Neon Respawn', 'artista' => 'Lia Kurogane', 'capa' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=200&q=80', 'url' => 'pages/musica.php?id=2', 'ouvir' => 'https://open.spotify.com/'],
    ['titulo' => 'Boss Battle', 'artista' => 'Ryu Beats', 'capa' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=200&q=80', 'url' => 'pages/musica.php?id=4', 'ouvir' => 'https://www.youtube.com/'],
    ['titulo' => 'Luz de Konoha', 'artista' => 'Neko Flow', 'capa' => 'https://images.unsplash.com/photo-1453090927415-5f45085b65c0?auto=format&fit=crop&w=200&q=80', 'url' => 'pages/musica.php?id=5', 'ouvir' => 'https://open.spotify.com/'],
    ['titulo' => 'Pixel Hearts', 'artista' => 'Lia Kurogane', 'capa' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?auto=format&fit=crop&w=200&q=80', 'url' => 'pages/musica.php?id=6', 'ouvir' => 'https://www.youtube.com/'],
];

$lancamentos = [
    ['titulo' => 'Akuma no Ko (Rock Ver.)', 'artista' => 'Hiro Tanaka', 'tipo' => 'Single', 'data' => '10/05/2026', 'capa' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=700&q=80', 'url' => 'pages/musica.php?id=1', 'ouvir' => 'https://www.youtube.com/'],
    ['titulo' => 'Boss Battle EP', 'artista' => 'Ryu Beats', 'tipo' => 'EP', 'data' => '02/05/2026', 'capa' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=700&q=80', 'url' => 'pages/musica.php?id=4', 'ouvir' => 'https://open.spotify.com/'],
    ['titulo' => 'Neon Respawn', 'artista' => 'Lia Kurogane', 'tipo' => 'Single', 'data' => '28/04/2026', 'capa' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=700&q=80', 'url' => 'pages/musica.php?id=2', 'ouvir' => 'https://www.youtube.com/'],
    ['titulo' => 'Luz de Konoha', 'artista' => 'Neko Flow', 'tipo' => 'Álbum', 'data' => '20/04/2026', 'capa' => 'https://images.unsplash.com/photo-1453090927415-5f45085b65c0?auto=format&fit=crop&w=700&q=80', 'url' => 'pages/musica.php?id=5', 'ouvir' => 'https://open.spotify.com/'],
];

$eventos = [
    ['dia' => '20', 'mes' => 'JUN', 'nome' => 'Noite Geek SP', 'atracao' => 'Hiro Tanaka + DJs convidados', 'cidade' => 'São Paulo/SP', 'local' => 'Audio Club', 'hora' => '19:00', 'status' => 'proximo', 'link' => 'https://www.sympla.com.br/', 'linkTexto' => 'Mais informações'],
    ['dia' => '05', 'mes' => 'JUL', 'nome' => 'Anime Sound Festival', 'atracao' => 'Lia Kurogane e Sakura Noise', 'cidade' => 'Rio de Janeiro/RJ', 'local' => 'Arena Geek', 'hora' => '18:00', 'status' => 'proximo', 'link' => 'https://www.eventim.com.br/', 'linkTexto' => 'Ingressos'],
    ['dia' => '12', 'mes' => 'ABR', 'nome' => 'Retro Game Live', 'atracao' => 'Ryu Beats', 'cidade' => 'Belo Horizonte/MG', 'local' => 'Casa Pixel', 'hora' => '17:00', 'status' => 'passado', 'link' => '', 'linkTexto' => ''],
];

include __DIR__ . '/includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <h1 class="sr-only">Geek Music — música geek em um só lugar</h1>

        <!-- 2. Carrossel de destaques -->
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
                                        <div class="hero-media">
                                            <img src="<?php echo htmlspecialchars($destaque['imagem'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($destaque['alt'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?> width="1600" height="900">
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

                <div class="rail" aria-label="Músicas recomendadas">
                    <?php foreach ($recomendacoes as $musica): ?>
                        <article class="card-media">
                            <a class="card-cover-wrap" href="<?php echo htmlspecialchars($musica['url'], ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>">
                                <img class="card-cover" src="<?php echo htmlspecialchars($musica['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa da música <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="600" height="600">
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

                <div class="rail rail-artistas" aria-label="Artistas em destaque">
                    <?php foreach ($artistasDestaque as $artista): ?>
                        <article class="card-artist">
                            <a class="artist-link" href="<?php echo htmlspecialchars($artista['url'], ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="artist-avatar-wrap">
                                    <img class="artist-photo" src="<?php echo htmlspecialchars($artista['foto'], ENT_QUOTES, 'UTF-8'); ?>" alt="Foto do artista <?php echo htmlspecialchars($artista['nome'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="500" height="500">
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

                <div class="popular-list" aria-label="Lista de músicas populares">
                    <?php foreach ($musicasPopulares as $index => $musica): ?>
                        <article class="popular-item">
                            <span class="popular-rank" aria-hidden="true"><?php echo $index + 1; ?></span>
                            <a class="popular-cover-link" href="<?php echo htmlspecialchars($musica['url'], ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>">
                                <img class="popular-cover" src="<?php echo htmlspecialchars($musica['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa da música <?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="200" height="200">
                            </a>
                            <div class="popular-info">
                                <h3>
                                    <a class="popular-title" href="<?php echo htmlspecialchars($musica['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?></a>
                                </h3>
                                <p class="popular-artist"><?php echo htmlspecialchars($musica['artista'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                            <div class="popular-action">
                                <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($musica['ouvir'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                    Ouvir
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span class="sr-only">(abre em nova aba)</span>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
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

                <div class="releases-grid">
                    <?php foreach ($lancamentos as $lancamento): ?>
                        <article class="release-card">
                            <a class="card-cover-wrap" href="<?php echo htmlspecialchars($lancamento['url'], ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($lancamento['titulo'], ENT_QUOTES, 'UTF-8'); ?>">
                                <img class="card-cover" src="<?php echo htmlspecialchars($lancamento['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa do lançamento <?php echo htmlspecialchars($lancamento['titulo'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="700" height="700">
                            </a>
                            <div class="release-body">
                                <span class="release-type"><?php echo htmlspecialchars($lancamento['tipo'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <h3 class="release-title">
                                    <a href="<?php echo htmlspecialchars($lancamento['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lancamento['titulo'], ENT_QUOTES, 'UTF-8'); ?></a>
                                </h3>
                                <p class="release-meta"><?php echo htmlspecialchars($lancamento['artista'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <span class="release-date"><?php echo htmlspecialchars($lancamento['data'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <div class="release-actions">
                                    <a class="link-external" href="<?php echo htmlspecialchars($lancamento['ouvir'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                        Ouvir
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <span class="sr-only">(abre em nova aba)</span>
                                    </a>
                                    <a class="section-link" href="<?php echo htmlspecialchars($lancamento['url'], ENT_QUOTES, 'UTF-8'); ?>" style="padding:4px 0; font-size:0.84rem;">Ver detalhes</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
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

                <div class="events-grid">
                    <?php foreach ($eventos as $evento): ?>
                        <article class="event-card">
                            <div class="event-date-badge" aria-label="Data: <?php echo htmlspecialchars($evento['dia'], ENT_QUOTES, 'UTF-8'); ?> de <?php echo htmlspecialchars($evento['mes'], ENT_QUOTES, 'UTF-8'); ?>">
                                <span class="event-day"><?php echo htmlspecialchars($evento['dia'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="event-month"><?php echo htmlspecialchars($evento['mes'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="event-content">
                                <?php if ($evento['status'] === 'passado'): ?>
                                    <span class="event-label event-label-past">Evento passado</span>
                                <?php else: ?>
                                    <span class="event-label event-label-upcoming">Próximo evento</span>
                                <?php endif; ?>
                                <h3 class="event-title"><?php echo htmlspecialchars($evento['nome'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="event-attraction"><?php echo htmlspecialchars($evento['atracao'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <div class="event-details">
                                    <p class="event-detail">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" aria-hidden="true"><path d="M12 21s-6-5.4-6-10a6 6 0 1 1 12 0c0 4.6-6 10-6 10Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="11" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>
                                        <span><?php echo htmlspecialchars($evento['local'], ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars($evento['cidade'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </p>
                                    <p class="event-detail">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.6"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                        <span><?php echo htmlspecialchars($evento['hora'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </p>
                                </div>
                                <div class="event-actions">
                                    <?php if (!empty($evento['link'])): ?>
                                        <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($evento['link'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                            <?php echo htmlspecialchars($evento['linkTexto'], ENT_QUOTES, 'UTF-8'); ?>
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

                <p class="events-note">O Geek Music apenas divulga eventos. Não somos organizadores nem responsáveis pela venda de ingressos.</p>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/includes/footer.php'; ?>
