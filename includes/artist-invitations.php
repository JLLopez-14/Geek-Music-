<?php
/**
 * Convites individuais para habilitar elegibilidade de artistas no beta.
 * O token original nunca é persistido; o banco e a sessão guardam somente hash.
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/email-verification.php';

if (!defined('GEEK_MUSIC_CONVITES_LIMITE_ADMIN_HORA')) {
    define('GEEK_MUSIC_CONVITES_LIMITE_ADMIN_HORA', 20);
}

function geek_music_convite_artista_normalizar_email(string $email): ?string
{
    $normalizado = mb_strtolower(trim($email), 'UTF-8');
    if (
        $normalizado === ''
        || mb_strlen($normalizado, 'UTF-8') > 190
        || filter_var($normalizado, FILTER_VALIDATE_EMAIL) === false
    ) {
        return null;
    }

    return $normalizado;
}

function geek_music_convite_artista_token_valido(string $token): bool
{
    return preg_match('/\A[a-f0-9]{64}\z/D', $token) === 1;
}

function geek_music_convite_artista_schema_disponivel(PDO $pdo): bool
{
    static $disponivel = null;
    if ($disponivel !== null) {
        return $disponivel;
    }

    $stmt = $pdo->prepare(
        'SELECT COUNT(*)
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :nome
           AND TABLE_TYPE = :tipo'
    );
    $stmt->execute([
        ':nome' => 'convites_artista',
        ':tipo' => 'BASE TABLE',
    ]);
    $disponivel = (int) $stmt->fetchColumn() === 1;

    return $disponivel;
}

function geek_music_convite_artista_contexto_limpar(): void
{
    geek_music_session_start();
    unset($_SESSION['convite_artista_resgate']);
}

function geek_music_convite_artista_contexto_hash(): ?string
{
    geek_music_session_start();
    $contexto = $_SESSION['convite_artista_resgate'] ?? null;
    if (!is_array($contexto)) {
        return null;
    }

    $hash = $contexto['token_hash'] ?? null;
    $expiraEm = $contexto['expira_em'] ?? null;
    if (
        !is_string($hash)
        || preg_match('/\A[a-f0-9]{64}\z/D', $hash) !== 1
        || !is_int($expiraEm)
        || $expiraEm <= time()
    ) {
        geek_music_convite_artista_contexto_limpar();
        return null;
    }

    return $hash;
}

/**
 * Valida o convite recebido pelo fragmento e salva apenas seu hash na sessão.
 * Esta etapa não consome o convite.
 *
 * @return array{status:string}
 */
function geek_music_convite_artista_contexto_preparar(PDO $pdo, string $token): array
{
    if (!geek_music_convite_artista_token_valido($token) || $pdo->inTransaction()) {
        return ['status' => 'invalido'];
    }

    $tokenHash = hash('sha256', $token);
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'SELECT id, expira_em, revogado_em, utilizado_em, reserva_ativa
             FROM convites_artista
             WHERE token_hash = :token_hash
             LIMIT 1
             FOR UPDATE'
        );
        $stmt->execute([':token_hash' => $tokenHash]);
        $convite = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!is_array($convite)) {
            $pdo->rollBack();
            return ['status' => 'invalido'];
        }
        if (!empty($convite['utilizado_em'])) {
            $pdo->rollBack();
            return ['status' => 'utilizado'];
        }
        if (!empty($convite['revogado_em'])) {
            $pdo->rollBack();
            return ['status' => 'revogado'];
        }

        $stmtExpirado = $pdo->prepare(
            'SELECT expira_em <= UTC_TIMESTAMP()
             FROM convites_artista
             WHERE id = :id'
        );
        $stmtExpirado->execute([':id' => (int) $convite['id']]);
        if ((int) $stmtExpirado->fetchColumn() === 1) {
            $stmtLibera = $pdo->prepare(
                'UPDATE convites_artista
                 SET reserva_ativa = 0
                 WHERE id = :id
                   AND utilizado_em IS NULL
                   AND revogado_em IS NULL'
            );
            $stmtLibera->execute([':id' => (int) $convite['id']]);
            $pdo->commit();
            return ['status' => 'expirado'];
        }
        if ((int) $convite['reserva_ativa'] !== 1) {
            $pdo->rollBack();
            return ['status' => 'indisponivel'];
        }

        $expiraEpoch = strtotime((string) $convite['expira_em'] . ' UTC');
        if ($expiraEpoch === false) {
            $pdo->rollBack();
            return ['status' => 'indisponivel'];
        }
        $pdo->commit();

        geek_music_session_start();
        $_SESSION['convite_artista_resgate'] = [
            'token_hash' => $tokenHash,
            'expira_em' => min($expiraEpoch, time() + 1800),
        ];

        return ['status' => 'preparado'];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['status' => 'indisponivel'];
    }
}

function geek_music_convite_artista_contexto_disponivel(PDO $pdo): bool
{
    $tokenHash = geek_music_convite_artista_contexto_hash();
    if ($tokenHash === null) {
        return false;
    }

    $stmt = $pdo->prepare(
        'SELECT id
         FROM convites_artista
         WHERE token_hash = :token_hash
           AND reserva_ativa = 1
           AND utilizado_em IS NULL
           AND revogado_em IS NULL
           AND expira_em > UTC_TIMESTAMP()
         LIMIT 1'
    );
    $stmt->execute([':token_hash' => $tokenHash]);
    $disponivel = $stmt->fetchColumn() !== false;
    if (!$disponivel) {
        geek_music_convite_artista_contexto_limpar();
    }

    return $disponivel;
}

/**
 * Verifica a etapa atual sem revelar o e-mail guardado no convite.
 */
function geek_music_convite_artista_contexto_status(PDO $pdo, int $usuarioId, string $tokenHash): string
{
    if ($usuarioId <= 0 || preg_match('/\A[a-f0-9]{64}\z/D', $tokenHash) !== 1) {
        return 'indisponivel';
    }

    $stmt = $pdo->prepare(
        'SELECT u.email, u.tipo_conta, u.status_conta, u.email_verificado_em,
                c.destinatario_email, c.expira_em, c.revogado_em, c.utilizado_em,
                c.reserva_ativa, c.expira_em <= UTC_TIMESTAMP() AS expirado
         FROM usuarios u
         INNER JOIN convites_artista c ON c.token_hash = :token_hash
         WHERE u.id = :usuario_id
         LIMIT 1'
    );
    $stmt->execute([
        ':token_hash' => $tokenHash,
        ':usuario_id' => $usuarioId,
    ]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!is_array($linha)) {
        return 'indisponivel';
    }
    if ($linha['status_conta'] !== 'ativo') {
        return 'conta_indisponivel';
    }
    if ($linha['tipo_conta'] === 'admin') {
        return 'administrador';
    }
    if (!in_array($linha['tipo_conta'], ['comum', 'artista'], true)) {
        return 'conta_indisponivel';
    }
    if (!empty($linha['utilizado_em'])) {
        return 'utilizado';
    }
    if (!empty($linha['revogado_em'])) {
        return 'revogado';
    }
    if ((int) $linha['expirado'] === 1) {
        return 'expirado';
    }
    if ((int) $linha['reserva_ativa'] !== 1) {
        return 'indisponivel';
    }

    $emailUsuario = geek_music_convite_artista_normalizar_email((string) $linha['email']);
    $emailConvite = geek_music_convite_artista_normalizar_email((string) $linha['destinatario_email']);
    if (
        $emailUsuario === null
        || $emailConvite === null
        || !hash_equals($emailConvite, $emailUsuario)
    ) {
        return 'email_divergente';
    }
    if (empty($linha['email_verificado_em'])) {
        return 'email_pendente';
    }

    return 'confirmacao_pendente';
}

/**
 * Cria convite com limite de 20 emissões por administrador em uma hora.
 * A chave gerada só retorna nesta resposta; o banco guarda o SHA-256.
 *
 * @return array{status:string,link?:string}
 */
function geek_music_convite_artista_criar(
    PDO $pdo,
    int $administradorId,
    string $emailBruto,
    bool $usarSimulador
): array {
    $email = geek_music_convite_artista_normalizar_email($emailBruto);
    $baseUrl = geek_music_email_verificacao_url_base();
    if (
        $administradorId <= 0
        || $pdo->inTransaction()
        || $email === null
        || $baseUrl === null
    ) {
        return ['status' => 'indisponivel'];
    }
    try {
        $token = bin2hex(random_bytes(32));
    } catch (Throwable $e) {
        return ['status' => 'indisponivel'];
    }
    $tokenHash = hash('sha256', $token);

    $pdo->beginTransaction();
    try {
        // Serializa criações simultâneas pelo mesmo admin e revalida sua permissão.
        $stmtAdmin = $pdo->prepare(
            'SELECT id, tipo_conta, status_conta
             FROM usuarios
             WHERE id = :id
             LIMIT 1
             FOR UPDATE'
        );
        $stmtAdmin->execute([':id' => $administradorId]);
        $admin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);
        if (
            !is_array($admin)
            || $admin['tipo_conta'] !== 'admin'
            || $admin['status_conta'] !== 'ativo'
        ) {
            $pdo->rollBack();
            return ['status' => 'nao_autorizado'];
        }

        $stmtLimite = $pdo->prepare(
            'SELECT COUNT(*)
             FROM convites_artista
             WHERE administrador_usuario_id = :admin_id
               AND criado_em > UTC_TIMESTAMP() - INTERVAL 1 HOUR'
        );
        $stmtLimite->execute([':admin_id' => $administradorId]);
        if ((int) $stmtLimite->fetchColumn() >= GEEK_MUSIC_CONVITES_LIMITE_ADMIN_HORA) {
            $pdo->rollBack();
            return ['status' => 'limite'];
        }

        // Expiração preguiçosa: libera a reserva ao reemitir, sem cron/job.
        $stmtLiberaExpirados = $pdo->prepare(
            'UPDATE convites_artista
             SET reserva_ativa = 0
             WHERE destinatario_email = :email
               AND reserva_ativa = 1
               AND utilizado_em IS NULL
               AND revogado_em IS NULL
               AND expira_em <= UTC_TIMESTAMP()'
        );
        $stmtLiberaExpirados->execute([':email' => $email]);

        $stmtAtivo = $pdo->prepare(
            'SELECT id
             FROM convites_artista
             WHERE email_ativo = :email
             LIMIT 1
             FOR UPDATE'
        );
        $stmtAtivo->execute([':email' => $email]);
        if ($stmtAtivo->fetchColumn() !== false) {
            $pdo->rollBack();
            return ['status' => 'convite_ativo_existente'];
        }

        $stmtInsert = $pdo->prepare(
            'INSERT INTO convites_artista
                (destinatario_email, token_hash, administrador_usuario_id, expira_em, reserva_ativa)
             VALUES
                (:email, :token_hash, :admin_id, UTC_TIMESTAMP() + INTERVAL 7 DAY, 1)'
        );
        $stmtInsert->execute([
            ':email' => $email,
            ':token_hash' => $tokenHash,
            ':admin_id' => $administradorId,
        ]);
        $pdo->commit();
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $erroMysql = isset($e->errorInfo[1]) ? (int) $e->errorInfo[1] : 0;
        if ((string) $e->getCode() === '23000' && $erroMysql === 1062) {
            return ['status' => 'convite_ativo_existente'];
        }
        return ['status' => 'indisponivel'];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['status' => 'indisponivel'];
    }

    $link = $baseUrl . '/pages/convite-artista.php#token=' . rawurlencode($token);
    $status = 'criado';
    if ($usarSimulador) {
        if (getenv('GEEK_MUSIC_ENV') === 'development') {
            $assunto = 'Convite para artista — Geek Music';
            $corpo = "Você recebeu um convite individual para participar do beta do Geek Music.\n\n"
                . "O convite é válido por sete dias e só pode ser utilizado uma vez:\n"
                . $link . "\n\n"
                . 'Entre ou crie sua conta com este mesmo e-mail, confirme o endereço e retorne ao convite.';
            try {
                $enviado = geek_music_email_simulado_enviar($email, $assunto, $corpo);
            } catch (Throwable $e) {
                $enviado = false;
            }
            $status = $enviado ? 'criado_simulado' : 'criado_sem_transporte';
        } else {
            $status = 'criado_sem_transporte';
        }
    }

    return ['status' => $status, 'link' => $link];
}

/**
 * Revoga um convite ainda ativo. Convites expirados são liberados sem alterar
 * seu histórico para que continuem sendo apresentados como expirados.
 *
 * @return array{status:string}
 */
function geek_music_convite_artista_revogar(PDO $pdo, int $administradorId, int $conviteId): array
{
    if ($administradorId <= 0 || $conviteId <= 0 || $pdo->inTransaction()) {
        return ['status' => 'indisponivel'];
    }

    $pdo->beginTransaction();
    try {
        $stmtAdmin = $pdo->prepare(
            'SELECT id, tipo_conta, status_conta
             FROM usuarios
             WHERE id = :id
             LIMIT 1
             FOR UPDATE'
        );
        $stmtAdmin->execute([':id' => $administradorId]);
        $admin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);
        if (
            !is_array($admin)
            || $admin['tipo_conta'] !== 'admin'
            || $admin['status_conta'] !== 'ativo'
        ) {
            $pdo->rollBack();
            return ['status' => 'nao_autorizado'];
        }

        $stmt = $pdo->prepare(
            'SELECT id, utilizado_em, revogado_em, expira_em, reserva_ativa,
                    expira_em <= UTC_TIMESTAMP() AS expirado
             FROM convites_artista
             WHERE id = :id
             LIMIT 1
             FOR UPDATE'
        );
        $stmt->execute([':id' => $conviteId]);
        $convite = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($convite)) {
            $pdo->rollBack();
            return ['status' => 'nao_encontrado'];
        }
        if (!empty($convite['utilizado_em'])) {
            $pdo->rollBack();
            return ['status' => 'utilizado'];
        }
        if (!empty($convite['revogado_em'])) {
            $pdo->rollBack();
            return ['status' => 'revogado'];
        }
        if ((int) $convite['expirado'] === 1) {
            $pdo->prepare('UPDATE convites_artista SET reserva_ativa = 0 WHERE id = :id')
                ->execute([':id' => $conviteId]);
            $pdo->commit();
            return ['status' => 'expirado'];
        }
        if ((int) $convite['reserva_ativa'] !== 1) {
            $pdo->rollBack();
            return ['status' => 'indisponivel'];
        }

        $stmtRevoga = $pdo->prepare(
            'UPDATE convites_artista
             SET revogado_em = UTC_TIMESTAMP(),
                 reserva_ativa = 0
             WHERE id = :id
               AND utilizado_em IS NULL
               AND revogado_em IS NULL
               AND reserva_ativa = 1
               AND expira_em > UTC_TIMESTAMP()'
        );
        $stmtRevoga->execute([':id' => $conviteId]);
        if ($stmtRevoga->rowCount() !== 1) {
            $pdo->rollBack();
            return ['status' => 'indisponivel'];
        }
        $pdo->commit();

        return ['status' => 'revogado'];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['status' => 'indisponivel'];
    }
}

/**
 * Resgata o convite e converte/cria o perfil na mesma transação.
 *
 * @return array{status:string,perfil_reutilizado?:bool}
 */
function geek_music_convite_artista_utilizar(PDO $pdo, int $usuarioId, string $tokenHash): array
{
    if (
        $usuarioId <= 0
        || preg_match('/\A[a-f0-9]{64}\z/D', $tokenHash) !== 1
        || $pdo->inTransaction()
    ) {
        return ['status' => 'invalido'];
    }

    $pdo->beginTransaction();
    try {
        $stmtUsuario = $pdo->prepare(
            'SELECT id, nome, email, tipo_conta, status_conta, email_verificado_em
             FROM usuarios
             WHERE id = :id
             LIMIT 1
             FOR UPDATE'
        );
        $stmtUsuario->execute([':id' => $usuarioId]);
        $usuario = $stmtUsuario->fetch(PDO::FETCH_ASSOC);
        if (!is_array($usuario) || $usuario['status_conta'] !== 'ativo') {
            $pdo->rollBack();
            return ['status' => 'conta_indisponivel'];
        }
        if ($usuario['tipo_conta'] === 'admin') {
            $pdo->rollBack();
            return ['status' => 'administrador'];
        }
        if (!in_array($usuario['tipo_conta'], ['comum', 'artista'], true)) {
            $pdo->rollBack();
            return ['status' => 'conta_indisponivel'];
        }
        if (empty($usuario['email_verificado_em'])) {
            $pdo->rollBack();
            return ['status' => 'email_pendente'];
        }

        $stmtConvite = $pdo->prepare(
            'SELECT id, destinatario_email, utilizado_em, revogado_em, reserva_ativa,
                    expira_em <= UTC_TIMESTAMP() AS expirado
             FROM convites_artista
             WHERE token_hash = :token_hash
             LIMIT 1
             FOR UPDATE'
        );
        $stmtConvite->execute([':token_hash' => $tokenHash]);
        $convite = $stmtConvite->fetch(PDO::FETCH_ASSOC);
        if (!is_array($convite)) {
            $pdo->rollBack();
            return ['status' => 'invalido'];
        }
        if (!empty($convite['utilizado_em'])) {
            $pdo->rollBack();
            return ['status' => 'ja_utilizado'];
        }
        if (!empty($convite['revogado_em'])) {
            $pdo->rollBack();
            return ['status' => 'revogado'];
        }
        if ((int) $convite['expirado'] === 1) {
            $pdo->prepare('UPDATE convites_artista SET reserva_ativa = 0 WHERE id = :id')
                ->execute([':id' => (int) $convite['id']]);
            $pdo->commit();
            return ['status' => 'expirado'];
        }
        if ((int) $convite['reserva_ativa'] !== 1) {
            $pdo->rollBack();
            return ['status' => 'indisponivel'];
        }

        $emailUsuario = geek_music_convite_artista_normalizar_email((string) $usuario['email']);
        $emailConvite = geek_music_convite_artista_normalizar_email((string) $convite['destinatario_email']);
        if (
            $emailUsuario === null
            || $emailConvite === null
            || !hash_equals($emailConvite, $emailUsuario)
        ) {
            $pdo->rollBack();
            return ['status' => 'email_divergente'];
        }

        $converteuContaComum = $usuario['tipo_conta'] === 'comum';
        if ($converteuContaComum) {
            $stmtConverte = $pdo->prepare(
                'UPDATE usuarios
                 SET tipo_conta = :tipo
                 WHERE id = :id
                   AND tipo_conta = :tipo_anterior
                   AND status_conta = :status
                   AND email_verificado_em IS NOT NULL'
            );
            $stmtConverte->execute([
                ':tipo' => 'artista',
                ':id' => $usuarioId,
                ':tipo_anterior' => 'comum',
                ':status' => 'ativo',
            ]);
            if ($stmtConverte->rowCount() !== 1) {
                $pdo->rollBack();
                return ['status' => 'conta_indisponivel'];
            }
        }

        $stmtPerfil = $pdo->prepare(
            'SELECT id
             FROM perfis_artistas
             WHERE usuario_id = :usuario_id
             LIMIT 1
             FOR UPDATE'
        );
        $stmtPerfil->execute([':usuario_id' => $usuarioId]);
        $perfilId = $stmtPerfil->fetchColumn();
        $perfilReutilizado = $perfilId !== false;
        if (!$perfilReutilizado) {
            $perfilResultado = geek_music_convite_artista_criar_perfil(
                $pdo,
                $usuarioId,
                (string) $usuario['nome']
            );
            if (($perfilResultado['status'] ?? '') !== 'ok') {
                $pdo->rollBack();
                return ['status' => 'falha_perfil'];
            }
            $perfilReutilizado = !empty($perfilResultado['reutilizado']);
        }

        $stmtConsome = $pdo->prepare(
            'UPDATE convites_artista
             SET utilizado_em = UTC_TIMESTAMP(),
                 usuario_associado_id = :usuario_id,
                 reserva_ativa = 0
             WHERE id = :id
               AND utilizado_em IS NULL
               AND revogado_em IS NULL
               AND reserva_ativa = 1
               AND expira_em > UTC_TIMESTAMP()'
        );
        $stmtConsome->execute([
            ':usuario_id' => $usuarioId,
            ':id' => (int) $convite['id'],
        ]);
        if ($stmtConsome->rowCount() !== 1) {
            $pdo->rollBack();
            return ['status' => 'invalido'];
        }

        $pdo->commit();
        if ($converteuContaComum) {
            $stmtSessao = $pdo->prepare(
                'SELECT id, nome, email, tipo_conta, status_conta
                 FROM usuarios
                 WHERE id = :id
                 LIMIT 1'
            );
            $stmtSessao->execute([':id' => $usuarioId]);
            $usuarioSessao = $stmtSessao->fetch(PDO::FETCH_ASSOC);
            if (is_array($usuarioSessao)) {
                try {
                    // A mudança de tipo renova o identificador e reflete artista na sessão.
                    geek_music_login_user($usuarioSessao);
                } catch (Throwable $e) {
                    // A conta já foi convertida; atualize no mínimo o estado autenticado.
                    geek_music_session_start();
                    $_SESSION['auth_user'] = [
                        'id' => (int) $usuarioSessao['id'],
                        'nome' => (string) $usuarioSessao['nome'],
                        'email' => (string) $usuarioSessao['email'],
                        'tipo_conta' => (string) $usuarioSessao['tipo_conta'],
                        'status_conta' => (string) $usuarioSessao['status_conta'],
                    ];
                    geek_music_csrf_rotate('login');
                }
            }
        }
        geek_music_convite_artista_contexto_limpar();

        return ['status' => 'utilizado', 'perfil_reutilizado' => $perfilReutilizado];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['status' => 'falha'];
    }
}

/**
 * Cria perfil inicial sem aprovação, ou reutiliza o perfil que já existir.
 *
 * @return array{status:string,reutilizado?:bool}
 */
function geek_music_convite_artista_criar_perfil(PDO $pdo, int $usuarioId, string $nome): array
{
    $stmtExiste = $pdo->prepare(
        'SELECT id
         FROM perfis_artistas
         WHERE usuario_id = :usuario_id
         LIMIT 1
         FOR UPDATE'
    );
    $stmtExiste->execute([':usuario_id' => $usuarioId]);
    if ($stmtExiste->fetchColumn() !== false) {
        return ['status' => 'ok', 'reutilizado' => true];
    }

    $slugBase = geek_music_convite_artista_slug_base($nome);
    for ($tentativa = 0; $tentativa < 20; $tentativa++) {
        $sufixo = $tentativa === 0 ? '' : '-' . $usuarioId . ($tentativa > 1 ? '-' . $tentativa : '');
        $limiteBase = 140 - mb_strlen($sufixo, 'UTF-8');
        $slug = mb_substr($slugBase, 0, $limiteBase, 'UTF-8') . $sufixo;
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO perfis_artistas
                    (usuario_id, nome_artistico, slug, status_aprovacao, independente)
                 VALUES
                    (:usuario_id, :nome_artistico, :slug, :status_aprovacao, 0)'
            );
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':nome_artistico' => mb_substr(trim($nome), 0, 120, 'UTF-8'),
                ':slug' => $slug,
                ':status_aprovacao' => 'nao_solicitado',
            ]);

            return ['status' => 'ok', 'reutilizado' => false];
        } catch (PDOException $e) {
            $erroMysql = isset($e->errorInfo[1]) ? (int) $e->errorInfo[1] : 0;
            if ((string) $e->getCode() !== '23000' || $erroMysql !== 1062) {
                throw $e;
            }

            // Uma criação concorrente do mesmo usuário pode ter inserido o perfil.
            $stmtExiste->execute([':usuario_id' => $usuarioId]);
            if ($stmtExiste->fetchColumn() !== false) {
                return ['status' => 'ok', 'reutilizado' => true];
            }
        }
    }

    return ['status' => 'falha'];
}

function geek_music_convite_artista_slug_base(string $nome): string
{
    $texto = trim($nome);
    $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
    if (is_string($ascii) && $ascii !== '') {
        $texto = $ascii;
    }
    $slug = preg_replace('/[^a-z0-9]+/', '-', mb_strtolower($texto, 'UTF-8')) ?? '';
    $slug = trim($slug, '-');

    return $slug !== '' ? mb_substr($slug, 0, 120, 'UTF-8') : 'artista';
}

/**
 * Elegibilidade reutilizável para o futuro POST de solicitação de aprovação.
 *
 * @return array{elegivel:bool,status:string}
 */
function geek_music_artista_elegibilidade_aprovacao(PDO $pdo, int $usuarioId): array
{
    if ($usuarioId <= 0) {
        return ['elegivel' => false, 'status' => 'conta_indisponivel'];
    }

    $stmt = $pdo->prepare(
        'SELECT u.email, u.tipo_conta, u.status_conta, u.email_verificado_em,
                p.id AS perfil_id, p.status_aprovacao,
                EXISTS(
                    SELECT 1
                    FROM convites_artista c
                    WHERE c.usuario_associado_id = u.id
                      AND c.utilizado_em IS NOT NULL
                      AND LOWER(c.destinatario_email) = LOWER(u.email)
                ) AS convite_utilizado
         FROM usuarios u
         LEFT JOIN perfis_artistas p ON p.usuario_id = u.id
         WHERE u.id = :id
         LIMIT 1'
    );
    $stmt->execute([':id' => $usuarioId]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!is_array($usuario) || $usuario['status_conta'] !== 'ativo') {
        return ['elegivel' => false, 'status' => 'conta_indisponivel'];
    }
    if ($usuario['tipo_conta'] === 'admin') {
        return ['elegivel' => false, 'status' => 'administrador'];
    }
    if ($usuario['tipo_conta'] !== 'artista') {
        return ['elegivel' => false, 'status' => 'nao_artista'];
    }
    if (empty($usuario['perfil_id'])) {
        return ['elegivel' => false, 'status' => 'perfil_ausente'];
    }
    if (empty($usuario['email_verificado_em'])) {
        return ['elegivel' => false, 'status' => 'email_pendente'];
    }
    if ((int) $usuario['convite_utilizado'] !== 1) {
        return ['elegivel' => false, 'status' => 'sem_convite'];
    }
    if ($usuario['status_aprovacao'] !== 'nao_solicitado') {
        return ['elegivel' => false, 'status' => 'status_existente'];
    }

    return ['elegivel' => true, 'status' => 'elegivel'];
}

/**
 * @return array{total:int,items:array<int,array<string,mixed>>}
 */
function geek_music_convite_artista_listar(PDO $pdo, int $pagina, int $porPagina = 50): array
{
    $pagina = max(1, $pagina);
    $porPagina = max(1, min(100, $porPagina));
    $total = (int) $pdo->query('SELECT COUNT(*) FROM convites_artista')->fetchColumn();
    $offset = ($pagina - 1) * $porPagina;
    $stmt = $pdo->prepare(
        'SELECT c.id, c.destinatario_email, c.administrador_usuario_id, c.criado_em,
                c.expira_em, c.revogado_em, c.utilizado_em, c.usuario_associado_id,
                c.reserva_ativa, c.expira_em <= UTC_TIMESTAMP() AS expirado,
                u.nome AS administrador_nome
         FROM convites_artista c
         INNER JOIN usuarios u ON u.id = c.administrador_usuario_id
         ORDER BY c.id DESC
         LIMIT :limite OFFSET :deslocamento'
    );
    $stmt->bindValue(':limite', $porPagina, PDO::PARAM_INT);
    $stmt->bindValue(':deslocamento', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return ['total' => $total, 'items' => $stmt->fetchAll(PDO::FETCH_ASSOC)];
}

function geek_music_convite_artista_estado(array $convite): string
{
    if (!empty($convite['utilizado_em'])) {
        return 'utilizado';
    }
    if (!empty($convite['revogado_em'])) {
        return 'revogado';
    }
    if (
        isset($convite['expirado'])
        ? (int) $convite['expirado'] === 1
        : (strtotime((string) ($convite['expira_em'] ?? '') . ' UTC') <= time())
    ) {
        return 'expirado';
    }

    return (int) ($convite['reserva_ativa'] ?? 0) === 1 ? 'ativo' : 'expirado';
}
