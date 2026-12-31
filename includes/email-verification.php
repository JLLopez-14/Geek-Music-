<?php
/**
 * Geração, rate limit e consumo atômico de tokens de verificação.
 *
 * O transporte chamado por este arquivo é apenas simulado em desenvolvimento.
 * A autenticação normal não depende do campo email_verificado_em nesta missão.
 */

require_once __DIR__ . '/email-transport.php';

function geek_music_email_verificacao_token_valido(string $token): bool
{
    return preg_match('/\A[a-f0-9]{64}\z/D', $token) === 1;
}

/**
 * Consome um token em uma única instrução condicional.
 * Em solicitações simultâneas, somente uma atualização pode afetar uma linha.
 */
function geek_music_email_verificacao_confirmar(PDO $pdo, string $token): bool
{
    if (!geek_music_email_verificacao_token_valido($token)) {
        return false;
    }

    $stmt = $pdo->prepare(
        'UPDATE usuarios
         SET email_verificado_em = UTC_TIMESTAMP(),
             email_verificacao_token_hash = NULL,
             email_verificacao_token_expira_em = NULL
         WHERE email_verificacao_token_hash = :token_hash
           AND email_verificacao_token_expira_em > UTC_TIMESTAMP()
           AND email_verificado_em IS NULL'
    );
    $stmt->execute([':token_hash' => hash('sha256', $token)]);

    return $stmt->rowCount() === 1;
}

function geek_music_email_verificacao_chave_rate_limit(): ?string
{
    $chave = getenv('GEEK_MUSIC_EMAIL_RATE_LIMIT_KEY');
    if (!is_string($chave) || strlen($chave) < 32) {
        return null;
    }

    return $chave;
}

function geek_music_email_verificacao_url_base(): ?string
{
    $baseUrl = getenv('GEEK_MUSIC_BASE_URL');
    if (!is_string($baseUrl) || trim($baseUrl) === '') {
        return null;
    }

    $partes = parse_url($baseUrl);
    if (
        !is_array($partes)
        || !in_array(strtolower((string) ($partes['scheme'] ?? '')), ['http', 'https'], true)
        || empty($partes['host'])
        || isset($partes['user'])
        || isset($partes['pass'])
        || isset($partes['query'])
        || isset($partes['fragment'])
    ) {
        return null;
    }

    return rtrim($baseUrl, '/');
}

/**
 * Emite ou reemite um token para uma conta autenticada.
 *
 * Limites padrão: 60 segundos entre envios, 5 por conta/hora e 10 por IP/hora.
 * O HMAC do IP é limpo de forma oportunista após 48 horas sem envio aceito;
 * tentativas já bloqueadas não prolongam a retenção e o IP original não persiste.
 *
 * @return array{status:string}
 */
function geek_music_email_verificacao_emitir(PDO $pdo, int $usuarioId, string $ipRemoto): array
{
    if ($usuarioId <= 0 || $pdo->inTransaction()) {
        return ['status' => 'indisponivel'];
    }
    if (getenv('GEEK_MUSIC_ENV') !== 'development') {
        return ['status' => 'indisponivel'];
    }

    $chaveRateLimit = geek_music_email_verificacao_chave_rate_limit();
    $baseUrl = geek_music_email_verificacao_url_base();
    if ($chaveRateLimit === null || $baseUrl === null) {
        return ['status' => 'indisponivel'];
    }

    $ip = filter_var($ipRemoto, FILTER_VALIDATE_IP);
    if ($ip === false) {
        $ip = 'ip-indisponivel';
    }
    $ipHash = hash_hmac('sha256', (string) $ip, $chaveRateLimit);

    try {
        $token = bin2hex(random_bytes(32));
    } catch (Throwable $e) {
        return ['status' => 'indisponivel'];
    }
    $tokenHash = hash('sha256', $token);
    // O fragmento não é enviado ao servidor nem incluído em access logs/referrers.
    $urlVerificacao = $baseUrl . '/pages/verificar-email.php#token=' . rawurlencode($token);

    $pdo->beginTransaction();
    try {
        $stmtUsuario = $pdo->prepare(
            'SELECT id, nome, email, email_verificado_em, email_verificacao_ultimo_envio_em,
                    email_verificacao_janela_em, email_verificacao_envios_janela
             FROM usuarios
             WHERE id = :id
             LIMIT 1
             FOR UPDATE'
        );
        $stmtUsuario->execute([':id' => $usuarioId]);
        $usuario = $stmtUsuario->fetch(PDO::FETCH_ASSOC);

        if (!is_array($usuario)) {
            $pdo->rollBack();
            return ['status' => 'indisponivel'];
        }
        if (!empty($usuario['email_verificado_em'])) {
            $pdo->rollBack();
            return ['status' => 'ja_verificado'];
        }

        $ultimoEnvio = isset($usuario['email_verificacao_ultimo_envio_em'])
            ? strtotime((string) $usuario['email_verificacao_ultimo_envio_em'] . ' UTC')
            : false;
        if ($ultimoEnvio !== false && $ultimoEnvio > time() - 60) {
            $pdo->rollBack();
            return ['status' => 'limite'];
        }

        $janelaInicio = isset($usuario['email_verificacao_janela_em'])
            ? strtotime((string) $usuario['email_verificacao_janela_em'] . ' UTC')
            : false;
        $enviosJanela = (int) ($usuario['email_verificacao_envios_janela'] ?? 0);
        if ($janelaInicio === false || $janelaInicio <= time() - 3600) {
            $janelaInicioSql = gmdate('Y-m-d H:i:s');
            $enviosJanela = 0;
        } else {
            $janelaInicioSql = (string) $usuario['email_verificacao_janela_em'];
        }
        if ($enviosJanela >= 5) {
            $pdo->rollBack();
            return ['status' => 'limite'];
        }

        $pdo->exec(
            'DELETE FROM email_verificacao_rate_limits
             WHERE atualizado_em < UTC_TIMESTAMP() - INTERVAL 48 HOUR'
        );
        $stmtIp = $pdo->prepare(
            'INSERT INTO email_verificacao_rate_limits (ip_hash, janela_inicio, envios)
             VALUES (:ip_hash, UTC_TIMESTAMP(), 1)
             ON DUPLICATE KEY UPDATE
                 envios = IF(
                     janela_inicio <= UTC_TIMESTAMP() - INTERVAL 1 HOUR,
                     1,
                     LEAST(envios + 1, 11)
                 ),
                 janela_inicio = IF(janela_inicio <= UTC_TIMESTAMP() - INTERVAL 1 HOUR, UTC_TIMESTAMP(), janela_inicio),
                 atualizado_em = IF(envios <= 10, UTC_TIMESTAMP(), atualizado_em)'
        );
        $stmtIp->execute([':ip_hash' => $ipHash]);
        $stmtCountIp = $pdo->prepare(
            'SELECT envios FROM email_verificacao_rate_limits WHERE ip_hash = :ip_hash'
        );
        $stmtCountIp->execute([':ip_hash' => $ipHash]);
        if ((int) $stmtCountIp->fetchColumn() > 10) {
            $pdo->commit();
            return ['status' => 'limite'];
        }

        $stmtAtualiza = $pdo->prepare(
            'UPDATE usuarios
             SET email_verificacao_token_hash = :token_hash,
                 email_verificacao_token_expira_em = :expira_em,
                 email_verificacao_ultimo_envio_em = UTC_TIMESTAMP(),
                 email_verificacao_janela_em = :janela_inicio,
                 email_verificacao_envios_janela = :envios_janela
             WHERE id = :id
               AND email_verificado_em IS NULL'
        );
        $stmtAtualiza->execute([
            ':token_hash' => $tokenHash,
            ':expira_em' => gmdate('Y-m-d H:i:s', time() + 86400),
            ':janela_inicio' => $janelaInicioSql,
            ':envios_janela' => $enviosJanela + 1,
            ':id' => $usuarioId,
        ]);
        if ($stmtAtualiza->rowCount() !== 1) {
            $pdo->rollBack();
            return ['status' => 'ja_verificado'];
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['status' => 'indisponivel'];
    }

    $assunto = 'Confirme seu e-mail — Geek Music';
    $nome = trim((string) ($usuario['nome'] ?? ''));
    $saudacao = $nome !== '' ? 'Olá, ' . $nome . '!' : 'Olá!';
    $corpo = $saudacao . "\n\n"
        . "Para confirmar seu e-mail no Geek Music, abra este link nas próximas 24 horas:\n"
        . $urlVerificacao . "\n\n"
        . "Se você não solicitou esta confirmação, ignore esta mensagem.";
    try {
        $enviado = geek_music_email_simulado_enviar((string) $usuario['email'], $assunto, $corpo);
    } catch (Throwable $e) {
        $enviado = false;
    }

    return ['status' => $enviado ? 'enviado' : 'falha_transporte'];
}
