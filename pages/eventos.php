<?php
$paginaAtual = 'eventos';
$tituloPagina = 'Eventos — Geek Music';
$baseUrl = '../';

$eventos = [
    [
        'id' => 1,
        'nome' => 'Anime Songs Live SP',
        'data' => '2027-01-16',
        'hora' => '19:00',
        'tipo' => 'presencial',
        'cidade' => 'São Paulo',
        'local' => 'Audio Club, Av. Francisco Matarazzo',
        'estado' => 'SP',
        'descricao' => 'Noite de anisons e temas de anime com banda ao vivo, covers de aberturas clássicas e clima de arena geek.',
        'imagem' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=1200&q=80',
        'link' => 'https://example.com/ingressos-anime-songs-live-sp',
        'link_label' => 'Informações (link de exemplo)',
        'destaque' => true,
    ],
    [
        'id' => 2,
        'nome' => 'Geek Game Music Night',
        'data' => '2027-01-24',
        'hora' => '20:00',
        'tipo' => 'presencial',
        'cidade' => 'Rio de Janeiro',
        'local' => 'Arena Geek Rio, Centro',
        'estado' => 'RJ',
        'descricao' => 'Show com trilhas de games, medleys de RPG e batalhas sonoras inspiradas em clássicos dos consoles.',
        'imagem' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=1200&q=80',
        'link' => 'https://example.com/ingressos-geek-game-music-night',
        'link_label' => 'Ingressos (link de exemplo)',
        'destaque' => true,
    ],
    [
        'id' => 3,
        'nome' => 'Chiptune Arcade Festival',
        'data' => '2027-02-07',
        'hora' => '18:00',
        'tipo' => 'presencial',
        'cidade' => 'Curitiba',
        'local' => 'Espaço Pixel, Centro Cívico',
        'estado' => 'PR',
        'descricao' => 'Festival com sets de chiptune, visuals retrô e homenagem às trilhas de fliperama e consoles 8-bit.',
        'imagem' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1200&q=80',
        'link' => 'https://example.com/info-chiptune-arcade-festival',
        'link_label' => 'Ver detalhes (link de exemplo)',
        'destaque' => false,
    ],
    [
        'id' => 4,
        'nome' => 'Synthwave Neon Stream',
        'data' => '2027-01-20',
        'hora' => '21:00',
        'tipo' => 'online',
        'cidade' => 'Online',
        'local' => 'Transmissão ao vivo (plataforma oficial do evento)',
        'estado' => '',
        'descricao' => 'Live especial com synthwave, game music e estética neon para curtir de casa com a comunidade geek.',
        'imagem' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=1200&q=80',
        'link' => 'https://example.com/live-synthwave-neon-stream',
        'link_label' => 'Assistir (link de exemplo)',
        'destaque' => true,
    ],
    [
        'id' => 5,
        'nome' => 'RPG Orchestra Experience',
        'data' => '2027-02-14',
        'hora' => '17:00',
        'tipo' => 'presencial',
        'cidade' => 'Belo Horizonte',
        'local' => 'Teatro Minascentro',
        'estado' => 'MG',
        'descricao' => 'Concerto inspirado em trilhas de RPGs, com arranjos orquestrais e momentos de nostalgia gamer.',
        'imagem' => 'https://images.unsplash.com/photo-1462331940025-496dfbfc7564?auto=format&fit=crop&w=1200&q=80',
        'link' => 'https://example.com/ingressos-rpg-orchestra-experience',
        'link_label' => 'Ingressos (link de exemplo)',
        'destaque' => false,
    ],
    [
        'id' => 6,
        'nome' => 'Lo-fi Geek Study Session',
        'data' => '2027-01-11',
        'hora' => '20:30',
        'tipo' => 'online',
        'cidade' => 'Online',
        'local' => 'Evento online com chat ao vivo',
        'estado' => '',
        'descricao' => 'Sessão ao vivo de lo-fi com temática anime para estudar, relaxar e descobrir artistas independentes.',
        'imagem' => 'https://images.unsplash.com/photo-1453090927415-5f45085b65c0?auto=format&fit=crop&w=1200&q=80',
        'link' => 'https://example.com/live-lofi-geek-study-session',
        'link_label' => 'Ver programação (link de exemplo)',
        'destaque' => false,
    ],
    [
        'id' => 7,
        'nome' => 'K-Pop & Anison Fusion Fest',
        'data' => '2027-03-01',
        'hora' => '16:00',
        'tipo' => 'presencial',
        'cidade' => 'São Paulo',
        'local' => 'Parque da Música Geek, Zona Norte',
        'estado' => 'SP',
        'descricao' => 'Encontro com apresentações de J-pop, K-pop e anisons em um lineup voltado para fãs de cultura pop asiática.',
        'imagem' => 'https://images.unsplash.com/photo-1524368535928-5b5e00ddc76b?auto=format&fit=crop&w=1200&q=80',
        'link' => 'https://example.com/ingressos-kpop-anison-fusion-fest',
        'link_label' => 'Informações (link de exemplo)',
        'destaque' => false,
    ],
    [
        'id' => 8,
        'nome' => 'Retro Game Sound Battle',
        'data' => '2026-11-20',
        'hora' => '19:30',
        'tipo' => 'presencial',
        'cidade' => 'Recife',
        'local' => 'Estação Geek Recife',
        'estado' => 'PE',
        'descricao' => 'Batalha musical com temas de jogos retrô e apresentações de bandas independentes da cena geek.',
        'imagem' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1200&q=80',
        'link' => 'https://example.com/info-retro-game-sound-battle',
        'link_label' => 'Ver informações (link de exemplo)',
        'destaque' => false,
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

function formatar_data_br_evento(string $data): string
{
    $ts = strtotime($data);
    if ($ts === false) {
        return $data;
    }
    return date('d/m/Y', $ts);
}

function data_curta_evento(string $data): array
{
    $ts = strtotime($data);
    if ($ts === false) {
        return ['dia' => '--', 'mes' => '---'];
    }
    $meses = ['JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];
    $mesNum = (int) date('n', $ts);
    return [
        'dia' => date('d', $ts),
        'mes' => $meses[$mesNum - 1] ?? '---',
    ];
}

$hoje = date('Y-m-d');

$q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$cidade = isset($_GET['cidade']) ? trim((string) $_GET['cidade']) : '';
$tipo = isset($_GET['tipo']) ? trim((string) $_GET['tipo']) : '';
$ordem = isset($_GET['ordem']) ? trim((string) $_GET['ordem']) : 'proximos';

if (mb_strlen($q, 'UTF-8') > 60) {
    $q = mb_substr($q, 0, 60, 'UTF-8');
}
if (!in_array($tipo, ['', 'presencial', 'online'], true)) {
    $tipo = '';
}
if (!in_array($ordem, ['proximos', 'recentes'], true)) {
    $ordem = 'proximos';
}

$cidades = [];
foreach ($eventos as $evento) {
    if ($evento['cidade'] !== '') {
        $cidades[$evento['cidade']] = $evento['cidade'];
    }
}
natcasesort($cidades);
if ($cidade !== '' && !isset($cidades[$cidade])) {
    $cidade = '';
}

$eventosFiltrados = array_values(array_filter($eventos, static function (array $evento) use ($q, $cidade, $tipo): bool {
    if ($q !== '') {
        $needle = normalizar_texto($q);
        $haystack = normalizar_texto($evento['nome'] . ' ' . $evento['descricao'] . ' ' . $evento['local'] . ' ' . $evento['cidade']);
        if ($needle === '' || strpos($haystack, $needle) === false) {
            return false;
        }
    }
    if ($cidade !== '' && $evento['cidade'] !== $cidade) {
        return false;
    }
    if ($tipo !== '' && $evento['tipo'] !== $tipo) {
        return false;
    }
    return true;
}));

usort($eventosFiltrados, static function (array $a, array $b) use ($ordem, $hoje): int {
    $dataA = $a['data'] . ' ' . $a['hora'];
    $dataB = $b['data'] . ' ' . $b['hora'];

    if ($ordem === 'recentes') {
        return strcmp($dataB, $dataA);
    }

    $aFuturo = $a['data'] >= $hoje;
    $bFuturo = $b['data'] >= $hoje;
    if ($aFuturo !== $bFuturo) {
        return $aFuturo ? -1 : 1;
    }
    if ($aFuturo) {
        return strcmp($dataA, $dataB);
    }
    return strcmp($dataB, $dataA);
});

$destaques = array_values(array_filter($eventosFiltrados, static function (array $evento) use ($hoje): bool {
    return !empty($evento['destaque']) && $evento['data'] >= $hoje;
}));
$destaques = array_slice($destaques, 0, 2);

$listaEventos = $eventosFiltrados;
$totalResultados = count($listaEventos);
$temFiltros = ($q !== '' || $cidade !== '' || $tipo !== '' || $ordem !== 'proximos');

function url_eventos(array $params = []): string
{
    $query = http_build_query(array_filter($params, static function ($value): bool {
        return $value !== '' && $value !== null;
    }));
    return 'eventos.php' . ($query !== '' ? '?' . $query : '');
}

include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-eventos">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="../index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Eventos</span>
                </nav>
                <p class="eyebrow">Agenda geek</p>
                <h1 class="page-title" id="titulo-eventos">Eventos</h1>
                <p class="page-description">Descubra shows, apresentações e encontros de música geek. Acompanhe datas, locais e links de exemplo para informações sobre cada evento.</p>
            </div>
        </section>

        <section class="catalog-layout" aria-label="Pesquisa e filtros de eventos">
            <div class="container">
                <div class="filters-panel">
                    <form class="filters-form filters-form-eventos" action="eventos.php" method="get" role="search" aria-label="Filtrar eventos">
                        <div class="filter-group">
                            <label class="filter-label" for="q">Pesquisar evento</label>
                            <input class="filter-input" type="search" id="q" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ex.: Anime Songs, chiptune..." maxlength="60" autocomplete="off">
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="cidade">Cidade</label>
                            <select class="filter-select" id="cidade" name="cidade">
                                <option value="">Todas as cidades</option>
                                <?php foreach ($cidades as $opcao): ?>
                                    <option value="<?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $cidade === $opcao ? ' selected' : ''; ?>><?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="tipo">Tipo de evento</label>
                            <select class="filter-select" id="tipo" name="tipo">
                                <option value="">Todos os tipos</option>
                                <option value="presencial"<?php echo $tipo === 'presencial' ? ' selected' : ''; ?>>Presencial</option>
                                <option value="online"<?php echo $tipo === 'online' ? ' selected' : ''; ?>>Online</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="ordem">Ordenar por</label>
                            <select class="filter-select" id="ordem" name="ordem">
                                <option value="proximos"<?php echo $ordem === 'proximos' ? ' selected' : ''; ?>>Próximos primeiro</option>
                                <option value="recentes"<?php echo $ordem === 'recentes' ? ' selected' : ''; ?>>Mais recentes na lista</option>
                            </select>
                        </div>

                        <div class="filters-actions">
                            <button class="btn-geek btn-primary-geek" type="submit">Filtrar</button>
                            <a class="btn-geek btn-secondary-geek" href="eventos.php">Limpar</a>
                        </div>
                    </form>

                    <?php if ($temFiltros): ?>
                        <div class="active-filters" aria-label="Filtros ativos">
                            <span class="filter-chip"><span class="filter-chip-label">Filtros ativos</span></span>
                            <?php if ($q !== ''): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Busca:</span> <?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                            <?php if ($cidade !== ''): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Cidade:</span> <?php echo htmlspecialchars($cidade, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                            <?php if ($tipo !== ''): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Tipo:</span> <?php echo htmlspecialchars($tipo === 'online' ? 'Online' : 'Presencial', ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                            <?php if ($ordem !== 'proximos'): ?>
                                <span class="filter-chip"><span class="filter-chip-label">Ordem:</span> Mais recentes na lista</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (count($destaques) > 0): ?>
                    <div class="section-header events-subhead">
                        <div>
                            <p class="eyebrow">Destaques</p>
                            <h2 class="section-title">Eventos em evidência</h2>
                        </div>
                    </div>
                    <div class="events-featured-grid" aria-label="Eventos em destaque">
                        <?php foreach ($destaques as $evento): ?>
                            <?php $dc = data_curta_evento($evento['data']); ?>
                            <article class="card-media event-featured-card">
                                <a class="event-featured-media" href="<?php echo htmlspecialchars($evento['link'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="Abrir informações de exemplo sobre <?php echo htmlspecialchars($evento['nome'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <img class="event-featured-image" src="<?php echo htmlspecialchars($evento['imagem'], ENT_QUOTES, 'UTF-8'); ?>" alt="Imagem de divulgação do evento <?php echo htmlspecialchars($evento['nome'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="1200" height="800">
                                    <span class="event-featured-overlay" aria-hidden="true"></span>
                                    <span class="event-featured-badge">Destaque</span>
                                </a>
                                <div class="card-body event-featured-body">
                                    <div class="event-topline">
                                        <div class="event-date-badge" aria-label="Data: <?php echo htmlspecialchars(formatar_data_br_evento($evento['data']), ENT_QUOTES, 'UTF-8'); ?>">
                                            <span class="event-day"><?php echo htmlspecialchars($dc['dia'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <span class="event-month"><?php echo htmlspecialchars($dc['mes'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                        <div class="event-topline-meta">
                                            <span class="event-label event-label-upcoming">Próximo evento</span>
                                            <span class="badge badge-style event-type-badge"><?php echo htmlspecialchars($evento['tipo'] === 'online' ? 'Online' : 'Presencial', ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                    </div>
                                    <h3 class="event-title"><?php echo htmlspecialchars($evento['nome'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                    <p class="event-attraction"><?php echo htmlspecialchars($evento['descricao'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <div class="event-details">
                                        <p class="event-detail">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M8 7V3m8 4V3M4 9h16M6 5h12a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                            <span><?php echo htmlspecialchars(formatar_data_br_evento($evento['data']), ENT_QUOTES, 'UTF-8'); ?> • <?php echo htmlspecialchars($evento['hora'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        </p>
                                        <p class="event-detail">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M12 21s7-5.4 7-11.2A7 7 0 1 0 5 9.8C5 15.6 12 21 12 21Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.7" stroke="currentColor" stroke-width="1.6"/></svg>
                                            <span><?php echo htmlspecialchars($evento['local'], ENT_QUOTES, 'UTF-8'); ?><?php echo $evento['cidade'] !== 'Online' ? ' — ' . htmlspecialchars($evento['cidade'] . ($evento['estado'] ? '/' . $evento['estado'] : ''), ENT_QUOTES, 'UTF-8') : ' — Online'; ?></span>
                                        </p>
                                    </div>
                                    <div class="event-actions">
                                        <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($evento['link'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                            <?php echo htmlspecialchars($evento['link_label'], ENT_QUOTES, 'UTF-8'); ?>
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <span class="sr-only">(abre em nova aba, link fictício de placeholder)</span>
                                        </a>
                                        <span class="event-placeholder-note">Placeholder: não é página real de compra.</span>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="filters-meta events-list-meta">
                    <p class="results-count" aria-live="polite">
                        <?php if ($totalResultados === 0): ?>
                            <strong>0</strong> eventos encontrados
                        <?php elseif ($totalResultados === 1): ?>
                            Mostrando <strong>1</strong> evento
                        <?php else: ?>
                            Mostrando <strong><?php echo $totalResultados; ?></strong> eventos
                        <?php endif; ?>
                        <?php if ($temFiltros): ?>
                            <span class="visually-muted"> com os filtros selecionados.</span>
                        <?php endif; ?>
                    </p>
                </div>

                <?php if ($totalResultados > 0): ?>
                    <div class="section-header events-subhead">
                        <div>
                            <p class="eyebrow">Agenda</p>
                            <h2 class="section-title">Próximos eventos e encontros</h2>
                        </div>
                    </div>
                    <div class="events-grid events-page-grid" aria-label="Lista de eventos">
                        <?php foreach ($listaEventos as $evento): ?>
                            <?php
                            $dc = data_curta_evento($evento['data']);
                            $isPast = $evento['data'] < $hoje;
                            $cidadeUf = $evento['cidade'] === 'Online' ? 'Online' : ($evento['cidade'] . ($evento['estado'] ? '/' . $evento['estado'] : ''));
                            ?>
                            <article class="event-card event-card-with-media">
                                <div class="event-card-media-wrap">
                                    <img class="event-card-media" src="<?php echo htmlspecialchars($evento['imagem'], ENT_QUOTES, 'UTF-8'); ?>" alt="Imagem de divulgação do evento <?php echo htmlspecialchars($evento['nome'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="1200" height="700">
                                </div>
                                <div class="event-card-main">
                                    <div class="event-date-badge" aria-label="Data: <?php echo htmlspecialchars(formatar_data_br_evento($evento['data']), ENT_QUOTES, 'UTF-8'); ?>">
                                        <span class="event-day"><?php echo htmlspecialchars($dc['dia'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <span class="event-month"><?php echo htmlspecialchars($dc['mes'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="event-content">
                                        <div class="event-badges-row">
                                            <span class="event-label <?php echo $isPast ? 'event-label-past' : 'event-label-upcoming'; ?>"><?php echo $isPast ? 'Evento passado' : 'Próximo evento'; ?></span>
                                            <span class="badge badge-style event-type-badge"><?php echo htmlspecialchars($evento['tipo'] === 'online' ? 'Online' : 'Presencial', ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                        <h3 class="event-title"><?php echo htmlspecialchars($evento['nome'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                        <p class="event-attraction"><?php echo htmlspecialchars($evento['descricao'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <div class="event-details">
                                            <p class="event-detail">
                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M8 7V3m8 4V3M4 9h16M6 5h12a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                                <span><?php echo htmlspecialchars(formatar_data_br_evento($evento['data']), ENT_QUOTES, 'UTF-8'); ?> • <?php echo htmlspecialchars($evento['hora'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            </p>
                                            <p class="event-detail">
                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M12 21s7-5.4 7-11.2A7 7 0 1 0 5 9.8C5 15.6 12 21 12 21Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.7" stroke="currentColor" stroke-width="1.6"/></svg>
                                                <span><?php echo htmlspecialchars($evento['local'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            </p>
                                            <p class="event-detail">
                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                                <span><?php echo htmlspecialchars($cidadeUf, ENT_QUOTES, 'UTF-8'); ?></span>
                                            </p>
                                        </div>
                                        <div class="event-actions">
                                            <a class="btn-geek btn-secondary-geek btn-sm-geek" href="<?php echo htmlspecialchars($evento['link'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                                <?php echo htmlspecialchars($evento['link_label'], ENT_QUOTES, 'UTF-8'); ?>
                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                <span class="sr-only">(abre em nova aba, link fictício de placeholder)</span>
                                            </a>
                                            <span class="event-placeholder-note">Placeholder</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state" role="status" aria-live="polite">
                        <div class="empty-state-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="26" height="26" fill="none">
                                <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/>
                                <path d="m16.2 16.2 3.3 3.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h2 class="empty-state-title">Nenhum evento encontrado</h2>
                        <p class="empty-state-text">Não encontramos eventos com os filtros selecionados. Tente outra cidade, tipo ou termo de busca, ou limpe os filtros para ver a agenda completa.</p>
                        <div class="empty-state-actions">
                            <a class="btn-geek btn-primary-geek" href="eventos.php">Limpar filtros</a>
                            <a class="btn-geek btn-secondary-geek" href="../index.php">Voltar ao início</a>
                        </div>
                    </div>
                <?php endif; ?>

                <p class="events-note">O Geek Music apenas divulga eventos. Os botões de informações/ingressos usam links fictícios de exemplo (placeholder), sem páginas reais de compra.</p>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>