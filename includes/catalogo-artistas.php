<?php
/**
 * Consultas de leitura do diretório e dos perfis públicos de artistas.
 *
 * Reaproveita a conexão PDO de includes/db.php e os helpers de texto de
 * includes/catalogo-musicas.php.
 * Regras de visibilidade aplicadas em todas as consultas:
 * - perfis_artistas.status_aprovacao = 'aprovado'
 * - usuarios.status_conta = 'ativo'
 */

require_once __DIR__ . '/catalogo-musicas.php';

function geek_music_artistas_condicao_visibilidade(): string
{
    return "pa.status_aprovacao = 'aprovado'
        AND u.status_conta = 'ativo'";
}

function geek_music_artistas_sql_de(): string
{
    return 'FROM perfis_artistas pa
        INNER JOIN usuarios u ON u.id = pa.usuario_id';
}

/**
 * Monta o trecho WHERE adicional e os parâmetros ligados.
 */
function geek_music_artistas_where(array $filtros, array &$params): string
{
    $params = [];
    $clausulas = [];

    $busca = isset($filtros['q']) ? trim((string) $filtros['q']) : '';
    if ($busca !== '') {
        $termo = '%' . geek_music_catalogo_escapar_like(geek_music_catalogo_normalizar_texto($busca)) . '%';
        $clausulas[] = "( pa.nome_artistico LIKE :q_nome ESCAPE '!'
            OR pa.biografia LIKE :q_bio ESCAPE '!'
            OR EXISTS (
                SELECT 1 FROM artista_generos ag
                INNER JOIN generos g ON g.id = ag.genero_id
                WHERE ag.perfil_artista_id = pa.id AND g.ativo = 1 AND g.nome LIKE :q_genero ESCAPE '!'
            ) )";
        $params[':q_nome'] = $termo;
        $params[':q_bio'] = $termo;
        $params[':q_genero'] = $termo;
    }

    $estilo = isset($filtros['estilo']) ? trim((string) $filtros['estilo']) : '';
    if ($estilo !== '') {
        $clausulas[] = "EXISTS (
            SELECT 1 FROM artista_generos ag
            INNER JOIN generos g ON g.id = ag.genero_id
            WHERE ag.perfil_artista_id = pa.id AND g.ativo = 1 AND g.nome = :estilo
        )";
        $params[':estilo'] = $estilo;
    }

    return $clausulas === [] ? '' : ' AND ' . implode(' AND ', $clausulas);
}

function geek_music_artistas_normalizar_linha(array $linha): array
{
    $generos = geek_music_catalogo_lista_nomes($linha['generos_lista'] ?? null);
    return [
        'id' => (int) ($linha['id'] ?? 0),
        'nome' => (string) ($linha['nome_artistico'] ?? ''),
        'descricao' => (string) ($linha['biografia'] ?? ''),
        'foto' => (string) ($linha['foto_url'] ?? ''),
        'independente' => !empty($linha['independente']),
        'generos' => $generos,
        'estilo' => implode(' / ', $generos),
    ];
}

function geek_music_artistas_select(): string
{
    return "SELECT
            pa.id, pa.nome_artistico, pa.biografia, pa.foto_url, pa.independente,
            GROUP_CONCAT(DISTINCT g.nome ORDER BY g.nome SEPARATOR '||') AS generos_lista
        " . geek_music_artistas_sql_de() . "
        LEFT JOIN artista_generos ag ON ag.perfil_artista_id = pa.id
        LEFT JOIN generos g ON g.id = ag.genero_id AND g.ativo = 1";
}

function geek_music_artistas_group_by(): string
{
    return 'GROUP BY pa.id, pa.nome_artistico, pa.biografia, pa.foto_url, pa.independente';
}

/**
 * Consulta única (sem N+1) que devolve artistas com todos os gêneros agregados.
 */
function geek_music_artistas_listar(PDO $pdo, array $filtros, int $limite): array
{
    $params = [];
    $filtroWhere = geek_music_artistas_where($filtros, $params);

    $sql = geek_music_artistas_select() . "
        WHERE " . geek_music_artistas_condicao_visibilidade() . $filtroWhere . "
        " . geek_music_artistas_group_by() . "
        ORDER BY pa.nome_artistico ASC, pa.id ASC
        LIMIT :limite";

    $stmt = $pdo->prepare($sql);
    foreach ($params as $nome => $valor) {
        $stmt->bindValue($nome, $valor, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limite', max(1, $limite), PDO::PARAM_INT);
    $stmt->execute();

    return array_map('geek_music_artistas_normalizar_linha', $stmt->fetchAll(PDO::FETCH_ASSOC));
}

function geek_music_artistas_contar(PDO $pdo, array $filtros): int
{
    $params = [];
    $filtroWhere = geek_music_artistas_where($filtros, $params);

    $sql = 'SELECT COUNT(*) ' . geek_music_artistas_sql_de()
        . ' WHERE ' . geek_music_artistas_condicao_visibilidade() . $filtroWhere;

    $stmt = $pdo->prepare($sql);
    foreach ($params as $nome => $valor) {
        $stmt->bindValue($nome, $valor, PDO::PARAM_STR);
    }
    $stmt->execute();

    return (int) $stmt->fetchColumn();
}

/**
 * Opções de estilo calculadas somente a partir dos artistas visíveis.
 */
function geek_music_artistas_opcoes_estilos(PDO $pdo): array
{
    $sql = 'SELECT DISTINCT g.nome AS valor
        ' . geek_music_artistas_sql_de() . '
        INNER JOIN artista_generos ag ON ag.perfil_artista_id = pa.id
        INNER JOIN generos g ON g.id = ag.genero_id
        WHERE ' . geek_music_artistas_condicao_visibilidade() . ' AND g.ativo = 1
        ORDER BY g.nome';

    $estilos = [];
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $linha) {
        $valor = (string) ($linha['valor'] ?? '');
        if ($valor !== '') {
            $estilos[$valor] = $valor;
        }
    }
    natcasesort($estilos);

    return $estilos;
}

function geek_music_artistas_buscar_por_id(PDO $pdo, int $id): ?array
{
    if ($id <= 0) {
        return null;
    }

    $sql = geek_music_artistas_select() . "
        WHERE " . geek_music_artistas_condicao_visibilidade() . "
          AND pa.id = :id
        " . geek_music_artistas_group_by();

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);

    return is_array($linha) ? geek_music_artistas_normalizar_linha($linha) : null;
}

/**
 * Links externos do perfil, ordenados conforme o campo ordem.
 */
function geek_music_artistas_listar_links(PDO $pdo, int $perfilId): array
{
    if ($perfilId <= 0) {
        return [];
    }

    $stmt = $pdo->prepare(
        'SELECT rotulo, url FROM artista_links
         WHERE perfil_artista_id = :perfil_id
         ORDER BY ordem ASC, id ASC'
    );
    $stmt->bindValue(':perfil_id', $perfilId, PDO::PARAM_INT);
    $stmt->execute();

    $links = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $linha) {
        $label = trim((string) ($linha['rotulo'] ?? ''));
        $url = trim((string) ($linha['url'] ?? ''));
        if ($label !== '' && $url !== '') {
            $links[] = ['label' => $label, 'url' => $url];
        }
    }

    return $links;
}

/**
 * Lista artistas aprovados/ativos para a aba "Novos artistas".
 * Critério adotado (coerente com "novos"): mais recentes por data de aprovação, depois criação.
 */
function geek_music_artistas_listar_novos(PDO $pdo, array $filtros, int $limite): array
{
    $params = [];
    $clausulas = [];

    $busca = isset($filtros['q']) ? trim((string) $filtros['q']) : '';
    if ($busca !== '') {
        $termo = '%' . geek_music_catalogo_escapar_like(geek_music_catalogo_normalizar_texto($busca)) . '%';
        $clausulas[] = "( pa.nome_artistico LIKE :q_nome ESCAPE '!'
            OR pa.biografia LIKE :q_bio ESCAPE '!'
            OR EXISTS (
                SELECT 1 FROM artista_generos ag
                INNER JOIN generos g ON g.id = ag.genero_id
                WHERE ag.perfil_artista_id = pa.id AND g.ativo = 1 AND g.nome LIKE :q_genero ESCAPE '!'
            ) )";
        $params[':q_nome'] = $termo;
        $params[':q_bio'] = $termo;
        $params[':q_genero'] = $termo;
    }

    $genero = isset($filtros['genero']) ? trim((string) $filtros['genero']) : '';
    if ($genero !== '') {
        $clausulas[] = "EXISTS (
            SELECT 1 FROM artista_generos ag
            INNER JOIN generos g ON g.id = ag.genero_id
            WHERE ag.perfil_artista_id = pa.id AND g.ativo = 1 AND g.nome = :genero
        )";
        $params[':genero'] = $genero;
    }

    $filtroWhere = $clausulas === [] ? '' : ' AND ' . implode(' AND ', $clausulas);

    $sql = geek_music_artistas_select() . "
        WHERE " . geek_music_artistas_condicao_visibilidade() . $filtroWhere . "
        " . geek_music_artistas_group_by() . "
        ORDER BY COALESCE(pa.aprovado_em, pa.criado_em) DESC, pa.id DESC
        LIMIT :limite";

    $stmt = $pdo->prepare($sql);
    foreach ($params as $nome => $valor) {
        $stmt->bindValue($nome, $valor, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limite', max(1, $limite), PDO::PARAM_INT);
    $stmt->execute();

    return array_map('geek_music_artistas_normalizar_linha', $stmt->fetchAll(PDO::FETCH_ASSOC));
}

function geek_music_artistas_contar_novos(PDO $pdo, array $filtros): int
{
    $params = [];
    $clausulas = [];

    $busca = isset($filtros['q']) ? trim((string) $filtros['q']) : '';
    if ($busca !== '') {
        $termo = '%' . geek_music_catalogo_escapar_like(geek_music_catalogo_normalizar_texto($busca)) . '%';
        $clausulas[] = "( pa.nome_artistico LIKE :q_nome ESCAPE '!'
            OR pa.biografia LIKE :q_bio ESCAPE '!'
            OR EXISTS (
                SELECT 1 FROM artista_generos ag
                INNER JOIN generos g ON g.id = ag.genero_id
                WHERE ag.perfil_artista_id = pa.id AND g.ativo = 1 AND g.nome LIKE :q_genero ESCAPE '!'
            ) )";
        $params[':q_nome'] = $termo;
        $params[':q_bio'] = $termo;
        $params[':q_genero'] = $termo;
    }

    $genero = isset($filtros['genero']) ? trim((string) $filtros['genero']) : '';
    if ($genero !== '') {
        $clausulas[] = "EXISTS (
            SELECT 1 FROM artista_generos ag
            INNER JOIN generos g ON g.id = ag.genero_id
            WHERE ag.perfil_artista_id = pa.id AND g.ativo = 1 AND g.nome = :genero
        )";
        $params[':genero'] = $genero;
    }

    $filtroWhere = $clausulas === [] ? '' : ' AND ' . implode(' AND ', $clausulas);

    $sql = 'SELECT COUNT(*) ' . geek_music_artistas_sql_de()
        . ' WHERE ' . geek_music_artistas_condicao_visibilidade() . $filtroWhere;

    $stmt = $pdo->prepare($sql);
    foreach ($params as $nome => $valor) {
        $stmt->bindValue($nome, $valor, PDO::PARAM_STR);
    }
    $stmt->execute();

    return (int) $stmt->fetchColumn();
}

/**
 * Seleção simples de artistas aprovados/ativos para a Home.
 * Prioriza independentes (valor real do banco), depois mais recentes por aprovação/criação.
 * Não usa critério de popularidade inventado.
 */
function geek_music_artistas_listar_destaque(PDO $pdo, int $limite): array
{
    $sql = geek_music_artistas_select() . "
        WHERE " . geek_music_artistas_condicao_visibilidade() . "
        " . geek_music_artistas_group_by() . "
        ORDER BY pa.independente DESC, COALESCE(pa.aprovado_em, pa.criado_em) DESC, pa.nome_artistico ASC, pa.id ASC
        LIMIT :limite";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limite', max(1, $limite), PDO::PARAM_INT);
    $stmt->execute();

    return array_map('geek_music_artistas_normalizar_linha', $stmt->fetchAll(PDO::FETCH_ASSOC));
}
