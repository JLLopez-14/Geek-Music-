<?php
/**
 * Perfil do artista: banco tem prioridade; fallback demonstrativo só sem conteúdo público elegível.
 */

$paginaAtual = 'artistas';
$baseUrl = '../';

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/catalogo-artistas.php';
require_once __DIR__ . '/../includes/catalogo-musicas.php';
require_once __DIR__ . '/../includes/demo-conteudo.php';

$idBruto = $_GET['id'] ?? '';
$id = is_string($idBruto) && ctype_digit($idBruto) ? (int) $idBruto : 0;
$artista = null;
$erroBancoArtista = false;
$links = [];
$musicasArtista = [];
$obras = [];
$animes = [];
$jogos = [];
$origemDemo = geek_music_demo_e_origem_demo();

if ($id > 0) {
    if ($origemDemo) {
        // Origem demonstrativa explícita (?origem=demo): nunca consulta/mescla com banco.
        $artista = geek_music_demo_artistas_buscar_por_id($id);
        if ($artista !== null) {
            $links = geek_music_demo_artistas_listar_links($id);
            $musicasArtista = geek_music_demo_musicas_listar(['perfil_artista_id' => $id], 500);
        }
    } else {
        try {
            $pdo = geek_music_pdo();
            $artista = geek_music_artistas_buscar_por_id($pdo, $id);

            if ($artista !== null) {
                $links = geek_music_artistas_listar_links($pdo, $id);
                // Reaproveita a consulta do catálogo com o filtro por perfil_artista_id.
                $musicasArtista = geek_music_catalogo_listar($pdo, ['perfil_artista_id' => $id], 500);
            } else {
                // Fallback demonstrativo apenas quando NÃO há artistas públicos elegíveis no banco.
                // (IDs antigos de demo sem ?origem=demo continuam funcionando quando não há conteúdo real.)
                if (geek_music_artistas_contar($pdo, []) === 0) {
                    $artista = geek_music_demo_artistas_buscar_por_id($id);
                    if ($artista !== null) {
                        $links = geek_music_demo_artistas_listar_links($id);
                        $musicasArtista = geek_music_demo_musicas_listar(['perfil_artista_id' => $id], 500);
                        $origemDemo = true;
                    }
                }
            }
        } catch (Throwable $e) {
            // Falha de conexão/SQL: não revela detalhes e não usa fallback demonstrativo.
            $erroBancoArtista = true;
            $artista = null;
            $links = [];
            $musicasArtista = [];
        }
    }

    if ($artista !== null) {
        foreach ($musicasArtista as $musica) {
            foreach (($musica['obras'] ?? []) as $nomeObra) {
                $obras[$nomeObra] = $nomeObra;
            }
            foreach (($musica['animes'] ?? []) as $nomeAnime) {
                $animes[$nomeAnime] = $nomeAnime;
            }
            foreach (($musica['jogos'] ?? []) as $nomeJogo) {
                $jogos[$nomeJogo] = $nomeJogo;
            }
        }
        natcasesort($obras);
        natcasesort($animes);
        natcasesort($jogos);
    }
}

$tituloPagina = $artista !== null
    ? $artista['nome'] . ' — Geek Music'
    : 'Artista não encontrado — Geek Music';

include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <?php if ($erroBancoArtista): ?>
            <div class="container gm-mb-8">
                <div class="gm-alert gm-alert-error" role="alert">
                    <span class="gm-alert-icon" aria-hidden="true">!</span>
                    <p class="gm-alert-text">Não foi possível carregar este artista agora. Tente novamente em instantes.</p>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($artista === null && !$erroBancoArtista): ?>
            <section class="catalog-layout" aria-labelledby="titulo-artista-nao-encontrado">
                <div class="container">
                    <div class="empty-state">
                        <div class="empty-state-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><circle cx="12" cy="9" r="3.5" stroke="currentColor" stroke-width="1.6"/><path d="M5 20c0-3.6 3.1-6 7-6s7 2.4 7 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </div>
                        <h1 class="empty-state-title" id="titulo-artista-nao-encontrado">Artista não encontrado</h1>
                        <p class="empty-state-text">Não encontramos um artista com esse identificador. Ele pode ter sido removido ou o link pode estar desatualizado.</p>
                        <div class="empty-state-actions">
                            <a class="btn-geek btn-primary-geek" href="artistas.php">Voltar ao diretório de artistas</a>
                            <a class="btn-geek btn-secondary-geek" href="../index.php">Ir para o início</a>
                        </div>
                    </div>
                </div>
            </section>
        <?php elseif ($artista !== null): ?>
            <?php
            $nome = $artista['nome'];
            $estilo = (string) ($artista['estilo'] ?? '');
            $descricao = $artista['descricao'];
            $foto = $artista['foto'];
            $independente = $artista['independente'];
            $generos = $artista['generos'];
            ?>
            <section class="page-hero" aria-labelledby="titulo-perfil">
                <div class="container">
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        <a href="../index.php">Início</a>
                        <span class="breadcrumb-sep" aria-hidden="true">/</span>
                        <a href="artistas.php">Artistas</a>
                        <span class="breadcrumb-sep" aria-hidden="true">/</span>
                        <span aria-current="page"><?php echo htmlspecialchars($nome, ENT_QUOTES, 'UTF-8'); ?></span>
                    </nav>
                </div>
            </section>

            <section class="artist-profile-section" aria-labelledby="titulo-perfil">
                <div class="container">
                    <div class="artist-profile-layout">
                        <figure class="artist-profile-photo<?php echo $foto !== '' ? '' : ' has-image-error'; ?>" data-image-frame>
                            <?php if ($foto !== ''): ?>
                                <img class="artist-profile-image" src="<?php echo htmlspecialchars($foto, ENT_QUOTES, 'UTF-8'); ?>" alt="Foto do artista <?php echo htmlspecialchars($nome, ENT_QUOTES, 'UTF-8'); ?>" width="500" height="500" data-image-fallback>
                            <?php endif; ?>
                            <span class="image-fallback" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="42" height="42" fill="none"><circle cx="12" cy="9" r="3.5" stroke="currentColor" stroke-width="1.5"/><path d="M5 20c0-3.6 3.1-6 7-6s7 2.4 7 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                <span>Foto indisponível</span>
                            </span>
                            <figcaption class="sr-only">Foto do artista <?php echo htmlspecialchars($nome, ENT_QUOTES, 'UTF-8'); ?></figcaption>
                        </figure>

                        <article class="artist-profile-panel">
                            <p class="eyebrow">Perfil do artista</p>
                            <h1 class="artist-profile-name" id="titulo-perfil"><?php echo htmlspecialchars($nome, ENT_QUOTES, 'UTF-8'); ?></h1>
                            <?php if ($estilo !== ''): ?>
                                <p class="artist-profile-role"><?php echo htmlspecialchars($estilo, ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>

                            <?php if ($independente): ?>
                                <p class="badge-indie artist-profile-badge">Artista independente</p>
                            <?php endif; ?>

                            <?php if ($descricao !== ''): ?>
                                <section class="artist-profile-bio" aria-labelledby="titulo-biografia">
                                    <h2 id="titulo-biografia">Sobre o artista</h2>
                                    <p><?php echo htmlspecialchars($descricao, ENT_QUOTES, 'UTF-8'); ?></p>
                                </section>
                            <?php endif; ?>

                            <?php if ($generos !== []): ?>
                                <section class="artist-profile-group" aria-labelledby="titulo-generos">
                                    <h2 id="titulo-generos">Gêneros musicais</h2>
                                    <div class="card-badges" aria-label="Gêneros musicais do artista">
                                        <?php foreach ($generos as $genero): ?>
                                            <span class="badge badge-style"><?php echo htmlspecialchars((string) $genero, ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </section>
                            <?php endif; ?>

                            <?php if ($obras !== [] || $animes !== [] || $jogos !== []): ?>
                                <section class="artist-profile-group" aria-labelledby="titulo-works">
                                    <h2 id="titulo-works">Obras relacionadas</h2>
                                    <div class="artist-profile-works">
                                        <?php if ($obras !== []): ?>
                                            <div>
                                                <h3>Obras</h3>
                                                <ul class="artist-profile-list">
                                                    <?php foreach ($obras as $obra): ?>
                                                        <li><?php echo htmlspecialchars($obra, ENT_QUOTES, 'UTF-8'); ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($animes !== []): ?>
                                            <div>
                                                <h3>Animes</h3>
                                                <ul class="artist-profile-list">
                                                    <?php foreach ($animes as $anime): ?>
                                                        <li><?php echo htmlspecialchars($anime, ENT_QUOTES, 'UTF-8'); ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($jogos !== []): ?>
                                            <div>
                                                <h3>Jogos</h3>
                                                <ul class="artist-profile-list">
                                                    <?php foreach ($jogos as $jogo): ?>
                                                        <li><?php echo htmlspecialchars($jogo, ENT_QUOTES, 'UTF-8'); ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </section>
                            <?php endif; ?>

                            <?php if ($links !== []): ?>
                                <section class="artist-profile-group" aria-labelledby="titulo-links">
                                    <h2 id="titulo-links">Links do artista</h2>
                                    <div class="artist-profile-links">
                                        <?php foreach ($links as $link): ?>
                                            <?php
                                            $label = $link['label'] ?? '';
                                            $url = $link['url'] ?? '';
                                            if ($label === '' || $url === '') {
                                                continue;
                                            }
                                            ?>
                                            <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                                <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                <span class="sr-only">(abre em nova aba)</span>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </section>
                            <?php endif; ?>
                        </article>
                    </div>

                    <section class="artist-profile-music" aria-labelledby="titulo-musicas-artista">
                        <div class="section-heading">
                            <div>
                                <p class="eyebrow">Catálogo</p>
                                <h2 id="titulo-musicas-artista">Músicas de <?php echo htmlspecialchars($nome, ENT_QUOTES, 'UTF-8'); ?></h2>
                            </div>
                            <p class="section-heading-note"><?php echo count($musicasArtista); ?> <?php echo count($musicasArtista) === 1 ? 'faixa encontrada' : 'faixas encontradas'; ?></p>
                        </div>

                        <?php if ($musicasArtista !== []): ?>
                            <div class="catalog-grid catalog-grid-4" aria-label="Músicas do artista">
                                <?php foreach ($musicasArtista as $musica): ?>
                                    <article class="card-media catalog-card">
                                        <a class="card-cover-wrap" href="<?php echo htmlspecialchars(!empty($musica['origem']) && $musica['origem'] === 'demo' ? geek_music_demo_url_musica((int) ($musica['id'] ?? 0)) : 'musica.php?id=' . urlencode((string) ($musica['id'] ?? '')), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver detalhes de <?php echo htmlspecialchars($musica['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-image-frame>
                                            <?php if (($musica['capa'] ?? '') !== ''): ?>
                                                <img class="card-cover" src="<?php echo htmlspecialchars($musica['capa'], ENT_QUOTES, 'UTF-8'); ?>" alt="Capa da música <?php echo htmlspecialchars($musica['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="700" height="700" data-image-fallback>
                                            <?php endif; ?>
                                            <span class="image-fallback" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H10l2 2h5.5A2.5 2.5 0 0 1 20 8.5v9A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12.5" r="3" stroke="currentColor" stroke-width="1.5"/></svg>
                                                <span>Capa indisponível</span>
                                            </span>
                                        </a>
                                        <div class="card-body">
                                            <h3 class="card-title"><a href="<?php echo htmlspecialchars(!empty($musica['origem']) && $musica['origem'] === 'demo' ? geek_music_demo_url_musica((int) $musica['id']) : 'musica.php?id=' . urlencode((string) $musica['id']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($musica['titulo'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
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
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state" role="status" aria-live="polite">
                                <div class="empty-state-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="26" height="26" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H10l2 2h5.5A2.5 2.5 0 0 1 20 8.5v9A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.6"/></svg>
                                </div>
                                <h3 class="empty-state-title">Nenhuma música cadastrada</h3>
                                <p class="empty-state-text">Este artista ainda não possui faixas publicadas no catálogo do Geek Music.</p>
                                <div class="empty-state-actions">
                                    <a class="btn-geek btn-primary-geek" href="musicas.php">Explorar músicas</a>
                                    <a class="btn-geek btn-secondary-geek" href="artistas.php">Ver outros artistas</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>
            </section>
        <?php endif; ?>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
