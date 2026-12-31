<?php
/**
 * Helpers centrais de autenticação por sessão (ETAPA 2).
 *
 * - Sessão usada para autenticação e proteção CSRF.
 * - Não armazena senha em sessão.
 * - Não expõe credenciais.
 */

function geek_music_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((string) ($_SERVER['SERVER_PORT'] ?? '') === '443');

    // Compatível com localhost (secure=false em HTTP) e seguro quando HTTPS estiver ativo.
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    } else {
        session_set_cookie_params(0, '/; samesite=Lax', '', $secure, true);
    }

    session_name('geekmusic_session');
    session_start();
}

function geek_music_csrf_token(string $form): string
{
    geek_music_session_start();
    $key = 'csrf_tokens';
    if (!isset($_SESSION[$key]) || !is_array($_SESSION[$key])) {
        $_SESSION[$key] = [];
    }
    if (!isset($_SESSION[$key][$form]) || !is_string($_SESSION[$key][$form]) || $_SESSION[$key][$form] === '') {
        $_SESSION[$key][$form] = bin2hex(random_bytes(32));
    }
    return $_SESSION[$key][$form];
}

function geek_music_csrf_validate(string $form, ?string $token): bool
{
    geek_music_session_start();
    $key = 'csrf_tokens';
    $expected = $_SESSION[$key][$form] ?? '';
    if (!is_string($expected) || $expected === '' || !is_string($token) || $token === '') {
        return false;
    }
    return hash_equals($expected, $token);
}

function geek_music_csrf_rotate(string $form): string
{
    geek_music_session_start();
    if (!isset($_SESSION['csrf_tokens']) || !is_array($_SESSION['csrf_tokens'])) {
        $_SESSION['csrf_tokens'] = [];
    }
    $_SESSION['csrf_tokens'][$form] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_tokens'][$form];
}

function geek_music_auth_user(): ?array
{
    geek_music_session_start();
    $auth = $_SESSION['auth_user'] ?? null;
    if (!is_array($auth) || empty($auth['id'])) {
        return null;
    }
    return [
        'id' => (int) $auth['id'],
        'nome' => isset($auth['nome']) && is_string($auth['nome']) ? $auth['nome'] : '',
        'email' => isset($auth['email']) && is_string($auth['email']) ? $auth['email'] : '',
        'tipo_conta' => isset($auth['tipo_conta']) && is_string($auth['tipo_conta']) ? $auth['tipo_conta'] : '',
        'status_conta' => isset($auth['status_conta']) && is_string($auth['status_conta']) ? $auth['status_conta'] : '',
    ];
}

function geek_music_is_logged_in(): bool
{
    return geek_music_auth_user() !== null;
}

function geek_music_login_user(array $usuario): void
{
    geek_music_session_start();
    session_regenerate_id(true);

    $_SESSION['auth_user'] = [
        'id' => (int) ($usuario['id'] ?? 0),
        'nome' => (string) ($usuario['nome'] ?? ''),
        'email' => (string) ($usuario['email'] ?? ''),
        'tipo_conta' => (string) ($usuario['tipo_conta'] ?? ''),
        'status_conta' => (string) ($usuario['status_conta'] ?? 'ativo'),
    ];

    // Remove token antigo de login para evitar reuso; mantém isolamento por formulário.
    geek_music_csrf_rotate('login');
}

function geek_music_logout_user(): void
{
    geek_music_session_start();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'] ?? '/',
            $params['domain'] ?? '',
            (bool) ($params['secure'] ?? false),
            (bool) ($params['httponly'] ?? true)
        );
    }

    session_destroy();
}

function geek_music_require_login(string $redirectTo = 'login.php'): void
{
    if (!geek_music_is_logged_in()) {
        header('Location: ' . $redirectTo);
        exit;
    }
}

/**
 * Lê e limpa mensagem flash de autenticação (ex.: conta bloqueada durante sessão ativa).
 */
function geek_music_pop_auth_flash(): ?string
{
    geek_music_session_start();
    $msg = $_SESSION['auth_flash'] ?? null;
    if (is_string($msg) && $msg !== '') {
        unset($_SESSION['auth_flash']);
        return $msg;
    }
    unset($_SESSION['auth_flash']);
    return null;
}

/**
 * Busca o usuário autenticado no banco pelo ID da sessão.
 * Nunca usa ID vindo de URL/formulário.
 */
function geek_music_fetch_authenticated_user(PDO $pdo): ?array
{
    $auth = geek_music_auth_user();
    if (!$auth || empty($auth['id'])) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT id, nome, data_nascimento, email, tipo_conta, status_conta, email_verificado_em FROM usuarios WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int) $auth['id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return is_array($row) ? $row : null;
}

/**
 * Exige autenticação válida e conta ativa no banco.
 * Se a conta estiver ausente/bloqueada/excluída, encerra a autenticação e redireciona.
 * Nunca usa ID vindo de URL/formulário; usa apenas o ID da sessão.
 */
function geek_music_require_active_account(PDO $pdo, string $redirectTo = 'login.php'): array
{
    geek_music_require_login($redirectTo);

    $usuario = geek_music_fetch_authenticated_user($pdo);
    if (!$usuario) {
        geek_music_session_start();
        $_SESSION = [];
        $_SESSION['auth_flash'] = 'Sua sessão foi encerrada. Faça login novamente.';
        session_regenerate_id(true);
        header('Location: ' . $redirectTo);
        exit;
    }

    $status = (string) ($usuario['status_conta'] ?? '');
    if ($status !== 'ativo') {
        $mensagem = ($status === 'bloqueado')
            ? 'Sua conta está bloqueada. Entre em contato com o suporte/administrador.'
            : 'Sua sessão foi encerrada. Faça login novamente.';
        geek_music_session_start();
        $_SESSION = [];
        $_SESSION['auth_flash'] = $mensagem;
        session_regenerate_id(true);
        header('Location: ' . $redirectTo);
        exit;
    }

    // Atualiza dados mínimos da sessão a partir do banco (não confia no tipo/status da sessão).
    $_SESSION['auth_user'] = [
        'id' => (int) $usuario['id'],
        'nome' => (string) ($usuario['nome'] ?? ''),
        'email' => (string) ($usuario['email'] ?? ''),
        'tipo_conta' => (string) ($usuario['tipo_conta'] ?? ''),
        'status_conta' => (string) ($usuario['status_conta'] ?? ''),
    ];

    return $usuario;
}

/**
 * Exige usuário autenticado (alias explícito para proteção de rotas).
 * Não duplica lógica: delega para geek_music_require_login().
 */
function geek_music_require_authenticated(string $redirectTo = 'login.php'): void
{
    geek_music_require_login($redirectTo);
}

/**
 * Indica se o usuário tem perfil administrativo.
 * Aceita array de usuário (banco/sessão). Não confia em ID vindo de URL/formulário.
 */
function geek_music_is_admin_user($usuario): bool
{
    return is_array($usuario) && (($usuario['tipo_conta'] ?? '') === 'admin');
}

/**
 * Exige conta autenticada, ativa e com perfil administrativo.
 * Revalida status e tipo da conta no banco via geek_music_require_active_account().
 * Impede acesso de usuário comum/artista (ou qualquer perfil não-admin).
 */
function geek_music_require_admin(PDO $pdo, string $loginRedirect = 'login.php', string $deniedRedirect = 'minha-conta.php'): array
{
    $usuario = geek_music_require_active_account($pdo, $loginRedirect);

    if (!geek_music_is_admin_user($usuario)) {
        // Responde 403 de fato (Location reescreveria o status para 302), exibe
        // a mensagem e encaminha o navegador para Minha Conta em seguida.
        http_response_code(403);
        header('Content-Type: text/html; charset=UTF-8');
        $destino = htmlspecialchars($deniedRedirect, ENT_QUOTES, 'UTF-8');
        echo '<!doctype html><html lang="pt-BR"><head><meta charset="UTF-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<meta http-equiv="refresh" content="3;url=' . $destino . '">'
            . '<title>Acesso restrito — Geek Music</title>'
            . '<style>body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;'
            . 'background:#0b0b0b;color:#fff;font-family:system-ui,Arial,sans-serif;padding:24px}'
            . 'main{max-width:460px;border:1px solid #333;border-radius:12px;padding:28px;background:#161616}'
            . 'h1{font-size:1.3rem;margin:0 0 12px;color:#fff}p{color:#c9c9c9;line-height:1.6}'
            . 'a{color:#ff4d6a;font-weight:600}</style></head><body><main>'
            . '<h1>Acesso restrito</h1>'
            . '<p>Esta área é exclusiva para administradores. Você será redirecionado para Minha Conta.'
            . ' <a href="' . $destino . '">Ir agora</a>.</p>'
            . '</main></body></html>';
        exit;
    }

    return $usuario;
}
