<?php
/**
 * Fallback demonstrativo (conteúdo original do projeto).
 * Usado apenas quando NÃO há conteúdo público elegível no banco.
 * Não inventa dados: apenas adapta os arrays originais de pages/dados-*.php.
 */

function geek_music_demo_carregar_musicas(): array
{
    $musicas = [];
    require __DIR__ . '/../pages/dados-musicas.php';
    return is_array($musicas) ? $musicas : [];
}

function geek_music_demo_carregar_artistas(): array
{
    $artistas = [];
    require __DIR__ . '/../pages/dados-artistas.php';
    return is_array($artistas) ? $artistas : [];
}


function geek_music_demo_e_origem_demo(): bool
{
    return isset($_GET['origem'])
        && is_string($_GET['origem'])
        && $_GET['origem'] === 'demo';
}

function geek_music_demo_url_musica(int $id): string
{
    return 'musica.php?id=' . $id . '&origem=demo';
}

function geek_music_demo_url_artista(int $id): string
{
    return 'artista.php?id=' . $id . '&origem=demo';
}
function geek_music_demo_normalizar_texto(string $texto): string
{
    $texto = mb_strtolower(trim($texto), 'UTF-8');
    $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
    if ($ascii !== false && $ascii !== '') {
        $texto = $ascii;
    }
    $texto = preg_replace('/\s+/', ' ', $texto);
    return $texto ?? '';
}

function geek_music_demo_contem(string $palheiro, string $agulha): bool
{
    $agulha = geek_music_demo_normalizar_texto($agulha);
    if ($agulha === '') {
        return true;
    }
    return mb_strpos(geek_music_demo_normalizar_texto($palheiro), $agulha, 0, 'UTF-8') !== false;
}

function geek_music_demo_mapa_artistas_por_nome(): array
{
    $mapa = [];
    foreach (geek_music_demo_carregar_artistas() as $artista) {
        $nome = trim((string) ($artista['nome'] ?? ''));
        if ($nome !== '') {
            $mapa[$nome] = $artista;
        }
    }
    return $mapa;
}

function geek_music_demo_artista_por_nome(string $nome): ?array
{
    $mapa = geek_music_demo_mapa_artistas_por_nome();
    return $mapa[$nome] ?? null;
}

function geek_music_demo_artista_por_id(int $id): ?array
{
    foreach (geek_music_demo_carregar_artistas() as $artista) {
        if ((int) ($artista['id'] ?? 0) === $id) {
            return $artista;
        }
    }
    return null;
}

function geek_music_demo_musica_id_por_titulo(string $titulo): int
{
    foreach (geek_music_demo_carregar_musicas() as $musica) {
        if ((string) ($musica['titulo'] ?? '') === $titulo) {
            return (int) ($musica['id'] ?? 0);
        }
    }

    return 0;
}

function geek_music_demo_artista_id_por_nome(string $nome): int
{
    foreach (geek_music_demo_carregar_artistas() as $artista) {
        if ((string) ($artista['nome'] ?? '') === $nome) {
            return (int) ($artista['id'] ?? 0);
        }
    }

    return 0;
}

function geek_music_demo_musica_por_id(int $id): ?array
{
    foreach (geek_music_demo_carregar_musicas() as $musica) {
        if ((int) ($musica['id'] ?? 0) === $id) {
            return $musica;
        }
    }
    return null;
}

/**
 * Converte música demonstrativa para o formato normalizado usado pelo catálogo/DB.
 */
function geek_music_demo_normalizar_musica(array $musica): array
{
    $nomeArtista = (string) ($musica['artista'] ?? '');
    $artista = geek_music_demo_artista_por_nome($nomeArtista);
    $genero = trim((string) ($musica['genero'] ?? ''));
    $obra = trim((string) ($musica['obra'] ?? ''));
    $anime = trim((string) ($musica['anime'] ?? ''));
    $jogo = trim((string) ($musica['jogo'] ?? ''));
    $obras = $obra !== '' ? [$obra] : [];
    $animes = $anime !== '' ? [$anime] : [];
    $jogos = $jogo !== '' ? [$jogo] : [];

    return [
        'id' => (int) ($musica['id'] ?? 0),
        'titulo' => (string) ($musica['titulo'] ?? ''),
        'capa' => (string) ($musica['capa'] ?? ''),
        'ouvir' => (string) ($musica['ouvir'] ?? ''),
        'lancamento' => (string) ($musica['lancamento'] ?? ''),
        'tipo_lancamento' => '',
        'extra' => (string) ($musica['extra'] ?? ''),
        'descricao' => (string) ($musica['descricao'] ?? ''),
        'artista' => $nomeArtista,
        'artista_id' => (int) ($artista['id'] ?? 0),
        'artista_bio' => (string) ($artista['descricao'] ?? ''),
        'artista_foto' => (string) ($artista['foto'] ?? ''),
        'artista_independente' => !empty($artista['independente']),
        'generos' => $genero !== '' ? [$genero] : [],
        'obras' => $obras,
        'animes' => $animes,
        'jogos' => $jogos,
        'origem' => 'demo',
    ];
}

function geek_music_demo_normalizar_artista(array $artista): array
{
    $generos = [];
    foreach (($artista['generos'] ?? []) as $g) {
        $g = trim((string) $g);
        if ($g !== '') {
            $generos[] = $g;
        }
    }
    return [
        'id' => (int) ($artista['id'] ?? 0),
        'nome' => (string) ($artista['nome'] ?? ''),
        'descricao' => (string) ($artista['descricao'] ?? ''),
        'foto' => (string) ($artista['foto'] ?? ''),
        'independente' => !empty($artista['independente']),
        'generos' => $generos,
        'estilo' => (string) ($artista['estilo'] ?? implode(' / ', $generos)),
        'links' => is_array($artista['links'] ?? null) ? $artista['links'] : [],
        'origem' => 'demo',
    ];
}

function geek_music_demo_musicas_filtrar(array $filtros): array
{
    $q = trim((string) ($filtros['q'] ?? ''));
    $estilo = trim((string) ($filtros['estilo'] ?? ''));
    $anime = trim((string) ($filtros['anime'] ?? ''));
    $jogo = trim((string) ($filtros['jogo'] ?? ''));
    $perfilArtistaId = (int) ($filtros['perfil_artista_id'] ?? 0);
    $genero = trim((string) ($filtros['genero'] ?? ''));
    $obra = trim((string) ($filtros['obra'] ?? ''));

    $resultado = [];
    foreach (geek_music_demo_carregar_musicas() as $m) {
        $artista = geek_music_demo_artista_por_nome((string) ($m['artista'] ?? ''));
        $artistaId = (int) ($artista['id'] ?? 0);

        if ($perfilArtistaId > 0 && $artistaId !== $perfilArtistaId) {
            continue;
        }
        if ($q !== '') {
            $haystack = (string) ($m['titulo'] ?? '') . ' ' . (string) ($m['artista'] ?? '') . ' ' . (string) ($m['genero'] ?? '') . ' ' . (string) ($m['obra'] ?? '') . ' ' . (string) ($m['anime'] ?? '') . ' ' . (string) ($m['jogo'] ?? '');
            if (!geek_music_demo_contem($haystack, $q)) {
                continue;
            }
        }
        $generoMusica = (string) ($m['genero'] ?? '');
        if ($estilo !== '' && $generoMusica !== $estilo) {
            continue;
        }
        if ($genero !== '' && $generoMusica !== $genero) {
            continue;
        }
        if ($anime !== '' && (string) ($m['anime'] ?? '') !== $anime) {
            continue;
        }
        if ($jogo !== '' && (string) ($m['jogo'] ?? '') !== $jogo) {
            continue;
        }
        if ($obra !== '' && (string) ($m['obra'] ?? '') !== $obra) {
            continue;
        }
        $resultado[] = geek_music_demo_normalizar_musica($m);
    }
    return $resultado;
}

function geek_music_demo_musicas_listar(array $filtros, int $limite): array
{
    $itens = geek_music_demo_musicas_filtrar($filtros);
    usort($itens, static function (array $a, array $b): int {
        $cmp = strcmp((string) ($b['lancamento'] ?? ''), (string) ($a['lancamento'] ?? ''));
        if ($cmp !== 0) return $cmp;
        $cmp = strcmp(mb_strtolower((string) ($a['titulo'] ?? ''), 'UTF-8'), mb_strtolower((string) ($b['titulo'] ?? ''), 'UTF-8'));
        if ($cmp !== 0) return $cmp;
        return ((int) ($a['id'] ?? 0)) <=> ((int) ($b['id'] ?? 0));
    });
    return array_slice($itens, 0, max(1, $limite));
}

function geek_music_demo_musicas_contar(array $filtros): int
{
    return count(geek_music_demo_musicas_filtrar($filtros));
}

function geek_music_demo_lancamentos_listar(array $filtros, int $limite): array
{
    $itens = geek_music_demo_musicas_filtrar($filtros);
    $itens = array_values(array_filter($itens, static function (array $m): bool {
        return trim((string) ($m['lancamento'] ?? '')) !== '';
    }));
    usort($itens, static function (array $a, array $b): int {
        $cmp = strcmp((string) ($b['lancamento'] ?? ''), (string) ($a['lancamento'] ?? ''));
        if ($cmp !== 0) return $cmp;
        return ((int) ($b['id'] ?? 0)) <=> ((int) ($a['id'] ?? 0));
    });
    return array_slice($itens, 0, max(1, $limite));
}

function geek_music_demo_lancamentos_contar(array $filtros): int
{
    $itens = geek_music_demo_musicas_filtrar($filtros);
    $itens = array_filter($itens, static function (array $m): bool {
        return trim((string) ($m['lancamento'] ?? '')) !== '';
    });
    return count($itens);
}

function geek_music_demo_opcoes_filtros_catalogo(): array
{
    $estilos = [];
    $animes = [];
    $jogos = [];
    foreach (geek_music_demo_carregar_musicas() as $m) {
        $g = trim((string) ($m['genero'] ?? ''));
        $a = trim((string) ($m['anime'] ?? ''));
        $j = trim((string) ($m['jogo'] ?? ''));
        if ($g !== '') $estilos[$g] = $g;
        if ($a !== '') $animes[$a] = $a;
        if ($j !== '') $jogos[$j] = $j;
    }
    natcasesort($estilos); natcasesort($animes); natcasesort($jogos);
    return ['estilos' => $estilos, 'animes' => $animes, 'jogos' => $jogos];
}

function geek_music_demo_opcoes_filtros_lancamentos(): array
{
    $generos = [];
    $obras = [];
    foreach (geek_music_demo_carregar_musicas() as $m) {
        $g = trim((string) ($m['genero'] ?? ''));
        $o = trim((string) ($m['obra'] ?? ''));
        if ($g !== '') $generos[$g] = $g;
        if ($o !== '') $obras[$o] = $o;
    }
    foreach (geek_music_demo_carregar_artistas() as $a) {
        foreach (($a['generos'] ?? []) as $g) {
            $g = trim((string) $g);
            if ($g !== '') $generos[$g] = $g;
        }
    }
    natcasesort($generos); natcasesort($obras);
    return ['generos' => $generos, 'obras' => $obras];
}

function geek_music_demo_artistas_filtrar(array $filtros): array
{
    $q = trim((string) ($filtros['q'] ?? ''));
    $estilo = trim((string) ($filtros['estilo'] ?? ($filtros['genero'] ?? '')));
    $resultado = [];
    foreach (geek_music_demo_carregar_artistas() as $a) {
        $nome = (string) ($a['nome'] ?? '');
        $bio = (string) ($a['descricao'] ?? '');
        $generos = is_array($a['generos'] ?? null) ? $a['generos'] : [];
        $estiloTexto = (string) ($a['estilo'] ?? implode(' / ', $generos));
        if ($q !== '') {
            $haystack = $nome . ' ' . $bio . ' ' . $estiloTexto . ' ' . implode(' ', $generos);
            if (!geek_music_demo_contem($haystack, $q)) {
                continue;
            }
        }
        if ($estilo !== '' && !in_array($estilo, $generos, true)) {
            continue;
        }
        $resultado[] = geek_music_demo_normalizar_artista($a);
    }
    return $resultado;
}

function geek_music_demo_artistas_listar(array $filtros, int $limite): array
{
    $itens = geek_music_demo_artistas_filtrar($filtros);
    usort($itens, static function (array $a, array $b): int {
        $cmp = strcmp(mb_strtolower((string) ($a['nome'] ?? ''), 'UTF-8'), mb_strtolower((string) ($b['nome'] ?? ''), 'UTF-8'));
        if ($cmp !== 0) return $cmp;
        return ((int) ($a['id'] ?? 0)) <=> ((int) ($b['id'] ?? 0));
    });
    return array_slice($itens, 0, max(1, $limite));
}

function geek_music_demo_artistas_contar(array $filtros): int
{
    return count(geek_music_demo_artistas_filtrar($filtros));
}

function geek_music_demo_artistas_listar_novos(array $filtros, int $limite): array
{
    $itens = geek_music_demo_artistas_filtrar($filtros);
    usort($itens, static function (array $a, array $b): int {
        $cmp = ((int) (!empty($b['independente']))) <=> ((int) (!empty($a['independente'])));
        if ($cmp !== 0) return $cmp;
        return ((int) ($a['id'] ?? 0)) <=> ((int) ($b['id'] ?? 0));
    });
    return array_slice($itens, 0, max(1, $limite));
}

function geek_music_demo_artistas_contar_novos(array $filtros): int
{
    return count(geek_music_demo_artistas_filtrar($filtros));
}

function geek_music_demo_artistas_opcoes_estilos(): array
{
    $estilos = [];
    foreach (geek_music_demo_carregar_artistas() as $a) {
        foreach (($a['generos'] ?? []) as $g) {
            $g = trim((string) $g);
            if ($g !== '') $estilos[$g] = $g;
        }
    }
    natcasesort($estilos);
    return $estilos;
}

function geek_music_demo_artistas_buscar_por_id(int $id): ?array
{
    $artista = geek_music_demo_artista_por_id($id);
    return $artista ? geek_music_demo_normalizar_artista($artista) : null;
}

function geek_music_demo_artistas_listar_links(int $id): array
{
    $artista = geek_music_demo_artista_por_id($id);
    if (!$artista) return [];
    $links = [];
    foreach (($artista['links'] ?? []) as $link) {
        $label = trim((string) ($link['label'] ?? ''));
        $url = trim((string) ($link['url'] ?? ''));
        if ($label !== '' && $url !== '') {
            $links[] = ['label' => $label, 'url' => $url];
        }
    }
    return $links;
}

function geek_music_demo_home_destaques(): array
{
    // Conteúdo original do carrossel da Home (recuperado do Git, sem invenção).
    return [
        [
            'categoria' => 'Lançamento',
            'titulo' => 'Akuma no Ko ganha versão rock para abrir a nova temporada',
            'descricao' => 'O single reúne guitarras pesadas e clima de anime em um lançamento feito para fãs de Attack on Titan.',
            'imagem' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=1600&q=80',
            'alt' => '',
            'cta' => 'Ver lançamento',
            'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Akuma no Ko (Rock Ver.)')),
            'tipo' => 'interno',
        ],
        [
            'categoria' => 'Novo artista',
            'titulo' => 'Lia Kurogane estreia com som que mistura J-pop e synthwave',
            'descricao' => 'A artista independente chega ao Geek Music com identidade própria, influências de games e vocais marcantes.',
            'imagem' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=1600&q=80',
            'alt' => '',
            'cta' => 'Ver artista',
            'url' => 'pages/' . geek_music_demo_url_artista(geek_music_demo_artista_id_por_nome('Lia Kurogane')),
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
            'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Boss Battle')),
            'tipo' => 'interno',
        ],
    ];
}

function geek_music_demo_home_recomendacoes(): array
{
    // Original da Home.
    return [
        ['titulo' => 'Akuma no Ko (Rock Ver.)', 'artista' => 'Hiro Tanaka', 'genero' => 'Rock', 'obra' => 'Attack on Titan', 'capa' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=600&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Akuma no Ko (Rock Ver.)'))],
        ['titulo' => 'Neon Respawn', 'artista' => 'Lia Kurogane', 'genero' => 'Synthwave', 'obra' => 'Original geek', 'capa' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=600&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Neon Respawn'))],
        ['titulo' => 'Boss Battle', 'artista' => 'Ryu Beats', 'genero' => 'Eletrônico', 'obra' => 'RPG / Games', 'capa' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=600&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Boss Battle'))],
        ['titulo' => 'Luz de Konoha', 'artista' => 'Neko Flow', 'genero' => 'Lo-fi', 'obra' => 'Naruto', 'capa' => 'https://images.unsplash.com/photo-1453090927415-5f45085b65c0?auto=format&fit=crop&w=600&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Luz de Konoha'))],
        ['titulo' => 'Pixel Hearts', 'artista' => 'Lia Kurogane', 'genero' => 'J-pop', 'obra' => 'Games retrô', 'capa' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?auto=format&fit=crop&w=600&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Pixel Hearts'))],
    ];
}

function geek_music_demo_home_artistas_destaque(): array
{
    return [
        ['nome' => 'Hiro Tanaka', 'generos' => 'Rock, anison', 'independente' => false, 'foto' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=500&q=80', 'url' => 'pages/' . geek_music_demo_url_artista(geek_music_demo_artista_id_por_nome('Hiro Tanaka'))],
        ['nome' => 'Lia Kurogane', 'generos' => 'Synthwave, J-pop', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1487180144351-b8472da7d491?auto=format&fit=crop&w=500&q=80', 'url' => 'pages/' . geek_music_demo_url_artista(geek_music_demo_artista_id_por_nome('Lia Kurogane'))],
        ['nome' => 'Ryu Beats', 'generos' => 'Eletrônico, game music', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=500&q=80', 'url' => 'pages/' . geek_music_demo_url_artista(geek_music_demo_artista_id_por_nome('Ryu Beats'))],
        ['nome' => 'Neko Flow', 'generos' => 'Lo-fi, rap geek', 'independente' => true, 'foto' => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=500&q=80', 'url' => 'pages/' . geek_music_demo_url_artista(geek_music_demo_artista_id_por_nome('Neko Flow'))],
        ['nome' => 'Sakura Noise', 'generos' => 'Metal, rock', 'independente' => false, 'foto' => 'https://images.unsplash.com/photo-1471478331149-c72f17e33c73?auto=format&fit=crop&w=500&q=80', 'url' => 'pages/' . geek_music_demo_url_artista(geek_music_demo_artista_id_por_nome('Sakura Noise'))],
    ];
}

function geek_music_demo_home_populares(): array
{
    return [
        ['titulo' => 'Akuma no Ko (Rock Ver.)', 'artista' => 'Hiro Tanaka', 'capa' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=200&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Akuma no Ko (Rock Ver.)')), 'ouvir' => 'https://www.youtube.com/'],
        ['titulo' => 'Neon Respawn', 'artista' => 'Lia Kurogane', 'capa' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=200&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Neon Respawn')), 'ouvir' => 'https://open.spotify.com/'],
        ['titulo' => 'Boss Battle', 'artista' => 'Ryu Beats', 'capa' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=200&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Boss Battle')), 'ouvir' => 'https://www.youtube.com/'],
        ['titulo' => 'Luz de Konoha', 'artista' => 'Neko Flow', 'capa' => 'https://images.unsplash.com/photo-1453090927415-5f45085b65c0?auto=format&fit=crop&w=200&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Luz de Konoha')), 'ouvir' => 'https://open.spotify.com/'],
        ['titulo' => 'Pixel Hearts', 'artista' => 'Lia Kurogane', 'capa' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?auto=format&fit=crop&w=200&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Pixel Hearts')), 'ouvir' => 'https://www.youtube.com/'],
    ];
}

function geek_music_demo_home_lancamentos(): array
{
    return [
        ['titulo' => 'Akuma no Ko (Rock Ver.)', 'artista' => 'Hiro Tanaka', 'tipo' => 'Single', 'data' => '10/05/2026', 'capa' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=700&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Akuma no Ko (Rock Ver.)')), 'ouvir' => 'https://www.youtube.com/'],
        ['titulo' => 'Boss Battle EP', 'artista' => 'Ryu Beats', 'tipo' => 'EP', 'data' => '02/05/2026', 'capa' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=700&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Boss Battle')), 'ouvir' => 'https://open.spotify.com/'],
        ['titulo' => 'Neon Respawn', 'artista' => 'Lia Kurogane', 'tipo' => 'Single', 'data' => '28/04/2026', 'capa' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=700&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Neon Respawn')), 'ouvir' => 'https://www.youtube.com/'],
        ['titulo' => 'Luz de Konoha', 'artista' => 'Neko Flow', 'tipo' => 'Álbum', 'data' => '20/04/2026', 'capa' => 'https://images.unsplash.com/photo-1453090927415-5f45085b65c0?auto=format&fit=crop&w=700&q=80', 'url' => 'pages/' . geek_music_demo_url_musica(geek_music_demo_musica_id_por_titulo('Luz de Konoha')), 'ouvir' => 'https://open.spotify.com/'],
    ];
}

function geek_music_demo_home_eventos(): array
{
    // Original da Home (resumo). Lista completa fica em pages/eventos.php.
    return [
        ['dia' => '20', 'mes' => 'JUN', 'nome' => 'Noite Geek SP', 'atracao' => 'Hiro Tanaka + DJs convidados', 'cidade' => 'São Paulo/SP', 'local' => 'Audio Club', 'hora' => '19:00', 'status' => 'proximo', 'link' => 'https://www.sympla.com.br/', 'linkTexto' => 'Mais informações'],
        ['dia' => '05', 'mes' => 'JUL', 'nome' => 'Anime Sound Festival', 'atracao' => 'Lia Kurogane e Sakura Noise', 'cidade' => 'Rio de Janeiro/RJ', 'local' => 'Arena Geek', 'hora' => '18:00', 'status' => 'proximo', 'link' => 'https://www.eventim.com.br/', 'linkTexto' => 'Ingressos'],
        ['dia' => '12', 'mes' => 'ABR', 'nome' => 'Retro Game Live', 'atracao' => 'Ryu Beats', 'cidade' => 'Belo Horizonte/MG', 'local' => 'Casa Pixel', 'hora' => '17:00', 'status' => 'passado', 'link' => '', 'linkTexto' => ''],
    ];
}
