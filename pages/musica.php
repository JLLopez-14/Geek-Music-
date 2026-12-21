<?php
/**
 * Detalhe da música com dados fictícios, seguindo o padrão do catálogo.
 * Quando houver integração com MySQL (ETAPA 2), estes dados virão do banco.
 */

$paginaAtual = 'musicas';
$baseUrl = '../';

// Fontes únicas das músicas e dos artistas.
require __DIR__ . '/dados-musicas.php';
require __DIR__ . '/dados-artistas.php';

function formatar_data_musica(string $data): string
{
    $timestamp = strtotime($data);
    if ($timestamp === false) {
        return $data;
    }

    return date('d/m/Y', $timestamp);
}

$idBruto = $_GET['id'] ?? '';
$id = is_string($idBruto) && ctype_digit($idBruto) ? (int) $idBruto : 0;
$musica = null;

foreach ($musicas as $item) {
    if ((int) $item['id'] === $id) {
        $musica = $item;
        break;
    }
}

$tituloPagina = $musica !== null
    ? ($musica['titulo'] ?? 'Música') . ' — Geek Music'
    : 'Música não encontrada — Geek Music';

include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <?php if ($musica === null): ?>
            <section class="catalog-layout" aria-labelledby="titulo-nao-encontrada">
                <div class="container">
                    <div class="empty-state">
                        <div class="empty-state-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H10l2 2h5.5A2.5 2.5 0 0 1 20 8.5v9A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.6"/><path d="m9 13 6 6m0-6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </div>
                        <h1 class="empty-state-title" id="titulo-nao-encontrada">Música não encontrada</h1>
                        <p class="empty-state-text">Não encontramos uma música com esse identificador. Ela pode ter sido removida ou o link pode estar desatualizado.</p>
                        <div class="empty-state-actions">
                            <a class="btn-geek btn-primary-geek" href="musicas.php">Voltar ao catálogo</a>
                            <a class="btn-geek btn-secondary-geek" href="../index.php">Ir para o início</a>
                        </div>
                    </div>
                </div>
            </section>
        <?php else: ?>
            <?php
            $titulo = $musica['titulo'] ?? '';
            $nomeArtista = $musica['artista'] ?? '';
            $infoArtista = null;
            foreach ($artistas as $candidato) {
                if (($candidato['nome'] ?? '') === $nomeArtista) {
                    $infoArtista = $candidato;
                    break;
                }
            }
            $idArtista = isset($infoArtista['id']) ? (int) $infoArtista['id'] : 0;
            $descricaoArtista = $infoArtista['descricao'] ?? '';
            $fotoArtista = $infoArtista['foto'] ?? '';
            $capa = $musica['capa'] ?? '';
            $ouvir = $musica['ouvir'] ?? '';
            $lancamento = $musica['lancamento'] ?? '';
            $descricao = $musica['descricao'] ?? '';
            $extra = $musica['extra'] ?? '';
            $obra = $musica['obra'] ?? '';
            $anime = $musica['anime'] ?? '';
            $jogo = $musica['jogo'] ?? '';
            $genero = $musica['genero'] ?? '';
            $urlArtista = $idArtista > 0 ? 'artista.php?id=' . urlencode((string) $idArtista) : 'artistas.php';
            ?>

            <section class="page-hero" aria-labelledby="titulo-musica">
                <div class="container">
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        <a href="../index.php">Início</a>
                        <span class="breadcrumb-sep" aria-hidden="true">/</span>
                        <a href="musicas.php">Músicas</a>
                        <span class="breadcrumb-sep" aria-hidden="true">/</span>
                        <span aria-current="page">Detalhes</span>
                    </nav>
                    <p class="eyebrow">Música</p>
                    <h1 class="page-title" id="titulo-musica"><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></h1>
                    <p class="page-description">Informações da faixa, artista e link para ouvir em uma plataforma externa oficial.</p>
                </div>
            </section>

            <section class="music-detail-section" aria-label="Detalhes da música">
                <div class="container">
                    <div class="music-detail-layout">
                        <figure class="music-cover-frame" data-image-frame>
                            <?php if ($capa !== ''): ?>
                                <img class="music-cover" src="<?php echo htmlspecialchars($capa, ENT_QUOTES, 'UTF-8'); ?>" alt="Capa da música <?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?>" width="700" height="700" data-image-fallback>
                            <?php endif; ?>
                            <span class="image-fallback" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="42" height="42" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H10l2 2h5.5A2.5 2.5 0 0 1 20 8.5v9A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12.5" r="3" stroke="currentColor" stroke-width="1.5"/></svg>
                                <span>Capa indisponível</span>
                            </span>
                            <figcaption class="sr-only">Capa da música <?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></figcaption>
                        </figure>

                        <article class="music-detail-panel">
                            <p class="eyebrow">Faixa</p>
                            <h2 class="music-detail-name"><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></h2>
                            <p class="music-detail-byline">por <?php echo htmlspecialchars($nomeArtista, ENT_QUOTES, 'UTF-8'); ?></p>

                            <div class="card-badges" aria-label="Classificação da música">
                                <?php if ($genero !== ''): ?>
                                    <span class="badge badge-style"><?php echo htmlspecialchars($genero, ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endif; ?>
                                <?php if ($anime !== ''): ?>
                                    <span class="badge badge-anime">Anime: <?php echo htmlspecialchars($anime, ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endif; ?>
                                <?php if ($jogo !== ''): ?>
                                    <span class="badge badge-game">Jogo: <?php echo htmlspecialchars($jogo, ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endif; ?>
                                <?php if ($anime === '' && $jogo === ''): ?>
                                    <span class="badge badge-muted">Original geek</span>
                                <?php endif; ?>
                            </div>

                            <dl class="music-facts">
                                <div class="music-fact">
                                    <dt>Artista</dt>
                                    <dd><?php echo htmlspecialchars($nomeArtista, ENT_QUOTES, 'UTF-8'); ?></dd>
                                </div>
                                <div class="music-fact">
                                    <dt>Categoria relacionada</dt>
                                    <dd><?php echo htmlspecialchars($obra !== '' ? $obra : 'Música geek original', ENT_QUOTES, 'UTF-8'); ?></dd>
                                </div>
                                <?php if ($genero !== ''): ?>
                                    <div class="music-fact">
                                        <dt>Gênero musical</dt>
                                        <dd><?php echo htmlspecialchars($genero, ENT_QUOTES, 'UTF-8'); ?></dd>
                                    </div>
                                <?php endif; ?>
                                <?php if ($lancamento !== ''): ?>
                                    <div class="music-fact">
                                        <dt>Data de lançamento</dt>
                                        <dd><time datetime="<?php echo htmlspecialchars($lancamento, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(formatar_data_musica($lancamento), ENT_QUOTES, 'UTF-8'); ?></time></dd>
                                    </div>
                                <?php endif; ?>
                                <?php if ($extra !== ''): ?>
                                    <div class="music-fact">
                                        <dt>Informações adicionais</dt>
                                        <dd><?php echo htmlspecialchars($extra, ENT_QUOTES, 'UTF-8'); ?></dd>
                                    </div>
                                <?php endif; ?>
                            </dl>

                            <?php if ($descricao !== ''): ?>
                                <section class="music-description" aria-labelledby="titulo-descricao">
                                    <h2 id="titulo-descricao">Sobre a faixa</h2>
                                    <p><?php echo htmlspecialchars($descricao, ENT_QUOTES, 'UTF-8'); ?></p>
                                </section>
                            <?php endif; ?>

                            <div class="music-actions">
                                <?php if ($ouvir !== ''): ?>
                                    <a class="btn-geek btn-primary-geek" href="<?php echo htmlspecialchars($ouvir, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                        Ouvir música
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <span class="sr-only">(abre em nova aba)</span>
                                    </a>
                                <?php endif; ?>
                                <a class="btn-geek btn-secondary-geek" href="musicas.php">Voltar ao catálogo</a>
                            </div>
                        </article>
                    </div>

                    <section class="music-artist-card" aria-labelledby="titulo-artista-musica">
                        <div class="music-artist-head">
                            <h2 id="titulo-artista-musica">Sobre o artista</h2>
                            <p>Conheça mais sobre quem criou esta faixa.</p>
                        </div>
                        <a class="artist-link music-artist-link" href="<?php echo htmlspecialchars($urlArtista, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Ver perfil de <?php echo htmlspecialchars($nomeArtista, ENT_QUOTES, 'UTF-8'); ?>">
                            <span class="artist-avatar-wrap music-artist-avatar" data-image-frame>
                                <img class="artist-photo" src="<?php echo htmlspecialchars($fotoArtista, ENT_QUOTES, 'UTF-8'); ?>" alt="Foto do artista <?php echo htmlspecialchars($nomeArtista, ENT_QUOTES, 'UTF-8'); ?>" width="500" height="500" data-image-fallback>
                                <span class="image-fallback" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none"><circle cx="12" cy="9" r="3.5" stroke="currentColor" stroke-width="1.6"/><path d="M5 20c0-3.6 3.1-6 7-6s7 2.4 7 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                </span>
                            </span>
                            <span class="artist-name"><?php echo htmlspecialchars($nomeArtista, ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="artist-meta">Ver perfil do artista</span>
                        </a>
                        <?php if ($descricaoArtista !== ''): ?>
                            <p class="music-artist-bio"><?php echo htmlspecialchars($descricaoArtista, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                    </section>
                </div>
            </section>
        <?php endif; ?>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
