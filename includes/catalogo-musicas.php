<?php
/**
 * Consultas de leitura do catálogo público de músicas.
 *
 * Usa a conexão PDO existente em includes/db.php e prepared statements.
 * Regras de visibilidade aplicadas em todas as consultas:
 * - musicas.status_publicacao = 'publicada'
 * - perfis_artistas.status_aprovacao = 'aprovado'
 * - usuarios.status_conta = 'ativo'
 */

function geek_music_catalogo_condicao_visibilidade(): string
{
    return "m.status_publicacao = 'publicada'
        AND pa.status_aprovacao = 'aprovado'
        AND u.status_conta = 'ativo'";
}

function geek_music_catalogo_sql_de(): string
{
    return "FROM musicas m
        INNER JOIN perfis_artistas pa ON pa.id = m.perfil_artista_id
        INNER JOIN usuarios u ON u.id = pa.usuario_id";
}

function geek_music_catalogo_normalizar_texto(string $texto): string
{
    // A collation utf8mb4_unicode_ci das tabelas já torna a busca case/accent-insensitive.
    return mb_strtolower(trim($texto), 'UTF-8');
}

function geek_music_catalogo_escapar_like(string $texto): string
{
    // Usa '!' como caractere de escape para não tratar %, _ ou ! do usuário como curingas.
    return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $texto);
}

/**
 * Monta o trecho WHERE adicional e os parâmetros ligados (nomes distintos por ocorrência).
 */
function geek_music_catalogo_where(array $filtros, array &$params): string
{
    $params = [];
    $clausulas = [];

    $busca = isset($filtros['q']) ? trim((string) $filtros['q']) : '';
    if ($busca !== '') {
        $termo = '%' . geek_music_catalogo_escapar_like(geek_music_catalogo_normalizar_texto($busca)) . '%';
        $clausulas[] = "( m.titulo LIKE :q_titulo ESCAPE '!'
            OR pa.nome_artistico LIKE :q_artista ESCAPE '!'
            OR EXISTS (
                SELECT 1 FROM musica_generos mg
                INNER JOIN generos g ON g.id = mg.genero_id
                WHERE mg.musica_id = m.id AND g.ativo = 1 AND g.nome LIKE :q_genero ESCAPE '!'
            )
            OR EXISTS (
                SELECT 1 FROM musica_obras mo
                INNER JOIN obras o ON o.id = mo.obra_id
                WHERE mo.musica_id = m.id AND o.ativo = 1 AND o.nome LIKE :q_obra ESCAPE '!'
            ) )";
        $params[':q_titulo'] = $termo;
        $params[':q_artista'] = $termo;
        $params[':q_genero'] = $termo;
        $params[':q_obra'] = $termo;
    }

    $estilo = isset($filtros['estilo']) ? trim((string) $filtros['estilo']) : '';
    if ($estilo !== '') {
        $clausulas[] = "EXISTS (
            SELECT 1 FROM musica_generos mg
            INNER JOIN generos g ON g.id = mg.genero_id
            WHERE mg.musica_id = m.id AND g.ativo = 1 AND g.nome = :estilo
        )";
        $params[':estilo'] = $estilo;
    }

    $anime = isset($filtros['anime']) ? trim((string) $filtros['anime']) : '';
    if ($anime !== '') {
        $clausulas[] = "EXISTS (
            SELECT 1 FROM musica_obras mo
            INNER JOIN obras o ON o.id = mo.obra_id
            WHERE mo.musica_id = m.id AND o.ativo = 1 AND o.tipo = 'anime' AND o.nome = :anime
        )";
        $params[':anime'] = $anime;
    }

    $jogo = isset($filtros['jogo']) ? trim((string) $filtros['jogo']) : '';
    if ($jogo !== '') {
        $clausulas[] = "EXISTS (
            SELECT 1 FROM musica_obras mo
            INNER JOIN obras o ON o.id = mo.obra_id
            WHERE mo.musica_id = m.id AND o.ativo = 1 AND o.tipo = 'jogo' AND o.nome = :jogo
        )";
        $params[':jogo'] = $jogo;
    }

    $perfilArtistaId = isset($filtros['perfil_artista_id']) ? (int) $filtros['perfil_artista_id'] : 0;
    if ($perfilArtistaId > 0) {
        $clausulas[] = 'm.perfil_artista_id = :perfil_artista_id';
        $params[':perfil_artista_id'] = $perfilArtistaId;
    }

    return $clausulas === [] ? '' : ' AND ' . implode(' AND ', $clausulas);
}

function geek_music_catalogo_lista_nomes(?string $lista): array
{
    if ($lista === null || trim($lista) === '') {
        return [];
    }
    $nomes = array_map('trim', explode('||', $lista));
    return array_values(array_filter($nomes, static function (string $nome): bool {
        return $nome !== '';
    }));
}

function geek_music_catalogo_normalizar_linha(array $linha): array
{
    return [
        'id' => (int) ($linha['id'] ?? 0),
        'titulo' => (string) ($linha['titulo'] ?? ''),
        'slug' => (string) ($linha['slug'] ?? ''),
        'artista' => (string) ($linha['nome_artistico'] ?? ''),
        'artista_id' => (int) ($linha['artista_id'] ?? 0),
        'artista_bio' => (string) ($linha['artista_biografia'] ?? ''),
        'artista_foto' => (string) ($linha['artista_foto'] ?? ''),
        'artista_independente' => !empty($linha['artista_independente']),
        'capa' => (string) ($linha['capa_url'] ?? ''),
        'ouvir' => (string) ($linha['link_ouvir'] ?? ''),
        'lancamento' => (string) ($linha['data_lancamento'] ?? ''),
        'tipo_lancamento' => (string) ($linha['tipo_lancamento'] ?? ''),
        'extra' => (string) ($linha['extra_info'] ?? ''),
        'descricao' => (string) ($linha['descricao'] ?? ''),
        'generos' => geek_music_catalogo_lista_nomes($linha['generos_lista'] ?? null),
        'obras' => geek_music_catalogo_lista_nomes($linha['obras_lista'] ?? null),
        'animes' => geek_music_catalogo_lista_nomes($linha['animes_lista'] ?? null),
        'jogos' => geek_music_catalogo_lista_nomes($linha['jogos_lista'] ?? null),
    ];
}

/**
 * Consulta única (sem N+1) que devolve músicas com todos os gêneros e obras agregados.
 */
function geek_music_catalogo_listar(PDO $pdo, array $filtros, int $limite): array
{
    $params = [];
    $filtroWhere = geek_music_catalogo_where($filtros, $params);

    $sql = "SELECT
            m.id, m.titulo, m.slug, m.capa_url, m.link_ouvir, m.data_lancamento,
            m.tipo_lancamento, m.extra_info, m.descricao,
            pa.id AS artista_id, pa.nome_artistico, pa.biografia AS artista_biografia,
            pa.foto_url AS artista_foto, pa.independente AS artista_independente,
            GROUP_CONCAT(DISTINCT g.nome ORDER BY g.nome SEPARATOR '||') AS generos_lista,
            GROUP_CONCAT(DISTINCT o.nome ORDER BY o.nome SEPARATOR '||') AS obras_lista,
            GROUP_CONCAT(DISTINCT CASE WHEN o.tipo = 'anime' THEN o.nome END ORDER BY o.nome SEPARATOR '||') AS animes_lista,
            GROUP_CONCAT(DISTINCT CASE WHEN o.tipo = 'jogo' THEN o.nome END ORDER BY o.nome SEPARATOR '||') AS jogos_lista
        " . geek_music_catalogo_sql_de() . "
        LEFT JOIN musica_generos mg ON mg.musica_id = m.id
        LEFT JOIN generos g ON g.id = mg.genero_id AND g.ativo = 1
        LEFT JOIN musica_obras mo ON mo.musica_id = m.id
        LEFT JOIN obras o ON o.id = mo.obra_id AND o.ativo = 1
        WHERE " . geek_music_catalogo_condicao_visibilidade() . $filtroWhere . "
        GROUP BY m.id, m.titulo, m.slug, m.capa_url, m.link_ouvir, m.data_lancamento,
                 m.tipo_lancamento, m.extra_info, m.descricao, m.publicado_em,
                 pa.id, pa.nome_artistico, pa.biografia, pa.foto_url, pa.independente
        ORDER BY m.publicado_em DESC, m.data_lancamento DESC, m.id DESC
        LIMIT :limite";

    $stmt = $pdo->prepare($sql);
    foreach ($params as $nome => $valor) {
        $tipo = $nome === ':perfil_artista_id' ? PDO::PARAM_INT : PDO::PARAM_STR;
        $stmt->bindValue($nome, $valor, $tipo);
    }
    $stmt->bindValue(':limite', max(1, $limite), PDO::PARAM_INT);
    $stmt->execute();

    return array_map('geek_music_catalogo_normalizar_linha', $stmt->fetchAll(PDO::FETCH_ASSOC));
}

function geek_music_catalogo_contar(PDO $pdo, array $filtros): int
{
    $params = [];
    $filtroWhere = geek_music_catalogo_where($filtros, $params);

    $sql = 'SELECT COUNT(*) ' . geek_music_catalogo_sql_de()
        . ' WHERE ' . geek_music_catalogo_condicao_visibilidade() . $filtroWhere;

    $stmt = $pdo->prepare($sql);
    foreach ($params as $nome => $valor) {
        $tipo = $nome === ':perfil_artista_id' ? PDO::PARAM_INT : PDO::PARAM_STR;
        $stmt->bindValue($nome, $valor, $tipo);
    }
    $stmt->execute();

    return (int) $stmt->fetchColumn();
}

/**
 * Opções de filtro calculadas somente a partir do catálogo visível.
 */
function geek_music_catalogo_opcoes_filtros(PDO $pdo): array
{
    $de = geek_music_catalogo_sql_de();
    $onde = geek_music_catalogo_condicao_visibilidade();

    $sql = "SELECT 'estilo' AS grupo, g.nome AS valor
            {$de}
            INNER JOIN musica_generos mg ON mg.musica_id = m.id
            INNER JOIN generos g ON g.id = mg.genero_id
            WHERE {$onde} AND g.ativo = 1
            UNION
            SELECT 'anime' AS grupo, o.nome AS valor
            {$de}
            INNER JOIN musica_obras mo ON mo.musica_id = m.id
            INNER JOIN obras o ON o.id = mo.obra_id
            WHERE {$onde} AND o.ativo = 1 AND o.tipo = 'anime'
            UNION
            SELECT 'jogo' AS grupo, o.nome AS valor
            {$de}
            INNER JOIN musica_obras mo ON mo.musica_id = m.id
            INNER JOIN obras o ON o.id = mo.obra_id
            WHERE {$onde} AND o.ativo = 1 AND o.tipo = 'jogo'
            ORDER BY grupo, valor";

    $opcoes = ['estilos' => [], 'animes' => [], 'jogos' => []];
    foreach ($pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $linha) {
        $grupo = (string) ($linha['grupo'] ?? '');
        $valor = (string) ($linha['valor'] ?? '');
        if ($valor === '') {
            continue;
        }
        if ($grupo === 'estilo') {
            $opcoes['estilos'][$valor] = $valor;
        } elseif ($grupo === 'anime') {
            $opcoes['animes'][$valor] = $valor;
        } elseif ($grupo === 'jogo') {
            $opcoes['jogos'][$valor] = $valor;
        }
    }

    natcasesort($opcoes['estilos']);
    natcasesort($opcoes['animes']);
    natcasesort($opcoes['jogos']);

    return $opcoes;
}

function geek_music_catalogo_buscar_por_id(PDO $pdo, int $id): ?array
{
    if ($id <= 0) {
        return null;
    }

    $sql = "SELECT
            m.id, m.titulo, m.slug, m.capa_url, m.link_ouvir, m.data_lancamento,
            m.tipo_lancamento, m.extra_info, m.descricao,
            pa.id AS artista_id, pa.nome_artistico, pa.biografia AS artista_biografia,
            pa.foto_url AS artista_foto, pa.independente AS artista_independente,
            GROUP_CONCAT(DISTINCT g.nome ORDER BY g.nome SEPARATOR '||') AS generos_lista,
            GROUP_CONCAT(DISTINCT o.nome ORDER BY o.nome SEPARATOR '||') AS obras_lista,
            GROUP_CONCAT(DISTINCT CASE WHEN o.tipo = 'anime' THEN o.nome END ORDER BY o.nome SEPARATOR '||') AS animes_lista,
            GROUP_CONCAT(DISTINCT CASE WHEN o.tipo = 'jogo' THEN o.nome END ORDER BY o.nome SEPARATOR '||') AS jogos_lista
        " . geek_music_catalogo_sql_de() . "
        LEFT JOIN musica_generos mg ON mg.musica_id = m.id
        LEFT JOIN generos g ON g.id = mg.genero_id AND g.ativo = 1
        LEFT JOIN musica_obras mo ON mo.musica_id = m.id
        LEFT JOIN obras o ON o.id = mo.obra_id AND o.ativo = 1
        WHERE " . geek_music_catalogo_condicao_visibilidade() . "
          AND m.id = :id
        GROUP BY m.id, m.titulo, m.slug, m.capa_url, m.link_ouvir, m.data_lancamento,
                 m.tipo_lancamento, m.extra_info, m.descricao,
                 pa.id, pa.nome_artistico, pa.biografia, pa.foto_url, pa.independente";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);

    return is_array($linha) ? geek_music_catalogo_normalizar_linha($linha) : null;
}

/**
 * Filtros da página de lançamentos (q, genero, obra). Reaproveita a visibilidade do catálogo.
 */
function geek_music_catalogo_where_lancamentos(array $filtros, array &$params): string
{
    $params = [];
    $clausulas = [];

    $busca = isset($filtros['q']) ? trim((string) $filtros['q']) : '';
    if ($busca !== '') {
        $termo = '%' . geek_music_catalogo_escapar_like(geek_music_catalogo_normalizar_texto($busca)) . '%';
        $clausulas[] = "( m.titulo LIKE :q_titulo ESCAPE '!'
            OR pa.nome_artistico LIKE :q_artista ESCAPE '!'
            OR EXISTS (
                SELECT 1 FROM musica_generos mg
                INNER JOIN generos g ON g.id = mg.genero_id
                WHERE mg.musica_id = m.id AND g.ativo = 1 AND g.nome LIKE :q_genero ESCAPE '!'
            )
            OR EXISTS (
                SELECT 1 FROM musica_obras mo
                INNER JOIN obras o ON o.id = mo.obra_id
                WHERE mo.musica_id = m.id AND o.ativo = 1 AND o.nome LIKE :q_obra ESCAPE '!'
            ) )";
        $params[':q_titulo'] = $termo;
        $params[':q_artista'] = $termo;
        $params[':q_genero'] = $termo;
        $params[':q_obra'] = $termo;
    }

    $genero = isset($filtros['genero']) ? trim((string) $filtros['genero']) : '';
    if ($genero !== '') {
        $clausulas[] = "EXISTS (
            SELECT 1 FROM musica_generos mg
            INNER JOIN generos g ON g.id = mg.genero_id
            WHERE mg.musica_id = m.id AND g.ativo = 1 AND g.nome = :genero
        )";
        $params[':genero'] = $genero;
    }

    $obra = isset($filtros['obra']) ? trim((string) $filtros['obra']) : '';
    if ($obra !== '') {
        $clausulas[] = "EXISTS (
            SELECT 1 FROM musica_obras mo
            INNER JOIN obras o ON o.id = mo.obra_id
            WHERE mo.musica_id = m.id AND o.ativo = 1 AND o.nome = :obra
        )";
        $params[':obra'] = $obra;
    }

    return $clausulas === [] ? '' : ' AND ' . implode(' AND ', $clausulas);
}

/**
 * Lista lançamentos públicos: músicas publicadas, de artista aprovado/ativo, com data de lançamento.
 * Critério de "lançamento recente": data_lancamento preenchida, ordenada do mais recente ao mais antigo.
 */
function geek_music_catalogo_listar_lancamentos(PDO $pdo, array $filtros, int $limite): array
{
    $params = [];
    $filtroWhere = geek_music_catalogo_where_lancamentos($filtros, $params);

    $sql = "SELECT
            m.id, m.titulo, m.slug, m.capa_url, m.link_ouvir, m.data_lancamento,
            m.tipo_lancamento, m.extra_info, m.descricao,
            pa.id AS artista_id, pa.nome_artistico, pa.biografia AS artista_biografia,
            pa.foto_url AS artista_foto, pa.independente AS artista_independente,
            GROUP_CONCAT(DISTINCT g.nome ORDER BY g.nome SEPARATOR '||') AS generos_lista,
            GROUP_CONCAT(DISTINCT o.nome ORDER BY o.nome SEPARATOR '||') AS obras_lista,
            GROUP_CONCAT(DISTINCT CASE WHEN o.tipo = 'anime' THEN o.nome END ORDER BY o.nome SEPARATOR '||') AS animes_lista,
            GROUP_CONCAT(DISTINCT CASE WHEN o.tipo = 'jogo' THEN o.nome END ORDER BY o.nome SEPARATOR '||') AS jogos_lista
        " . geek_music_catalogo_sql_de() . "
        LEFT JOIN musica_generos mg ON mg.musica_id = m.id
        LEFT JOIN generos g ON g.id = mg.genero_id AND g.ativo = 1
        LEFT JOIN musica_obras mo ON mo.musica_id = m.id
        LEFT JOIN obras o ON o.id = mo.obra_id AND o.ativo = 1
        WHERE " . geek_music_catalogo_condicao_visibilidade() . "
          AND m.data_lancamento IS NOT NULL" . $filtroWhere . "
        GROUP BY m.id, m.titulo, m.slug, m.capa_url, m.link_ouvir, m.data_lancamento,
                 m.tipo_lancamento, m.extra_info, m.descricao, m.publicado_em,
                 pa.id, pa.nome_artistico, pa.biografia, pa.foto_url, pa.independente
        ORDER BY m.data_lancamento DESC, m.publicado_em DESC, m.id DESC
        LIMIT :limite";

    $stmt = $pdo->prepare($sql);
    foreach ($params as $nome => $valor) {
        $stmt->bindValue($nome, $valor, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limite', max(1, $limite), PDO::PARAM_INT);
    $stmt->execute();

    return array_map('geek_music_catalogo_normalizar_linha', $stmt->fetchAll(PDO::FETCH_ASSOC));
}

function geek_music_catalogo_contar_lancamentos(PDO $pdo, array $filtros): int
{
    $params = [];
    $filtroWhere = geek_music_catalogo_where_lancamentos($filtros, $params);

    $sql = 'SELECT COUNT(*) ' . geek_music_catalogo_sql_de()
        . ' WHERE ' . geek_music_catalogo_condicao_visibilidade()
        . ' AND m.data_lancamento IS NOT NULL' . $filtroWhere;

    $stmt = $pdo->prepare($sql);
    foreach ($params as $nome => $valor) {
        $stmt->bindValue($nome, $valor, PDO::PARAM_STR);
    }
    $stmt->execute();

    return (int) $stmt->fetchColumn();
}

/**
 * Opções de filtros (gêneros e obras) disponíveis entre lançamentos públicos visíveis.
 */
function geek_music_catalogo_opcoes_filtros_lancamentos(PDO $pdo): array
{
    $de = geek_music_catalogo_sql_de();
    $onde = geek_music_catalogo_condicao_visibilidade() . ' AND m.data_lancamento IS NOT NULL';

    $sql = "SELECT 'genero' AS grupo, g.nome AS valor
            {$de}
            INNER JOIN musica_generos mg ON mg.musica_id = m.id
            INNER JOIN generos g ON g.id = mg.genero_id
            WHERE {$onde} AND g.ativo = 1
            UNION
            SELECT 'obra' AS grupo, o.nome AS valor
            {$de}
            INNER JOIN musica_obras mo ON mo.musica_id = m.id
            INNER JOIN obras o ON o.id = mo.obra_id
            WHERE {$onde} AND o.ativo = 1
            ORDER BY grupo, valor";

    $opcoes = ['generos' => [], 'obras' => []];
    foreach ($pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $linha) {
        $grupo = (string) ($linha['grupo'] ?? '');
        $valor = (string) ($linha['valor'] ?? '');
        if ($valor === '') {
            continue;
        }
        if ($grupo === 'genero') {
            $opcoes['generos'][$valor] = $valor;
        } elseif ($grupo === 'obra') {
            $opcoes['obras'][$valor] = $valor;
        }
    }

    natcasesort($opcoes['generos']);
    natcasesort($opcoes['obras']);

    return $opcoes;
}
