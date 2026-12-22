<?php
/**
 * Login real de usuário (ETAPA 2).
 * - Autentica por e-mail/senha usando PDO + password_verify().
 * - Usa sessão apenas para autenticação/CSRF.
 * - Não expõe credenciais nem detalhes sensíveis.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

geek_music_session_start();

if (geek_music_is_logged_in()) {
    $usuarioLogado = geek_music_auth_user();
    if (is_array($usuarioLogado) && (($usuarioLogado['tipo_conta'] ?? '') === 'admin')) {
        header('Location: admin/index.php');
    } else {
        header('Location: minha-conta.php');
    }
    exit;
}

$paginaAtual = 'login';
$tituloPagina = 'Entrar — Geek Music';
$baseUrl = '../';

$erros = [];
$mensagem = null;
$tipoMensagem = 'info';
$email = '';

if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    $mensagem = 'Você saiu da sua conta com segurança.';
    $tipoMensagem = 'sucesso';
}
if (isset($_GET['cadastro']) && $_GET['cadastro'] === '1') {
    $mensagem = 'Cadastro realizado. Faça login para acessar sua conta.';
    $tipoMensagem = 'sucesso';
}
$flash = geek_music_pop_auth_flash();
if ($flash !== null && $mensagem === null) {
    $mensagem = $flash;
    $tipoMensagem = 'erro';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $senha = isset($_POST['senha']) && is_string($_POST['senha']) ? $_POST['senha'] : '';
    $csrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

    if (!geek_music_csrf_validate('login', $csrf)) {
        $erros['form'] = 'Não foi possível validar o envio do formulário. Atualize a página e tente novamente.';
    }

    if ($email === '') {
        $erros['email'] = 'Informe seu e-mail.';
    } elseif (mb_strlen($email, 'UTF-8') > 190) {
        $erros['email'] = 'O e-mail informado é inválido.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erros['email'] = 'Digite um e-mail válido, como nome@exemplo.com.';
    }

    if ($senha === '') {
        $erros['senha'] = 'Informe sua senha.';
    }

    if ($erros === []) {
        try {
            $pdo = geek_music_pdo();
            $emailNormalizado = mb_strtolower($email, 'UTF-8');
            $stmt = $pdo->prepare('SELECT id, nome, email, senha_hash, tipo_conta, status_conta FROM usuarios WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $emailNormalizado]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            $credenciaisInvalidas = 'E-mail ou senha inválidos.';

            if (!$usuario || !is_string($usuario['senha_hash'] ?? null) || !password_verify($senha, $usuario['senha_hash'])) {
                $erros['form'] = $credenciaisInvalidas;
            } else {
                $status = (string) ($usuario['status_conta'] ?? '');
                if ($status === 'bloqueado') {
                    $erros['form'] = 'Sua conta está bloqueada. Entre em contato com o suporte/administrador.';
                } elseif ($status === 'excluido') {
                    // Mensagem neutra para não expor detalhes sensíveis da conta.
                    $erros['form'] = $credenciaisInvalidas;
                } elseif ($status !== 'ativo') {
                    $erros['form'] = 'Não foi possível entrar com esta conta no momento.';
                } else {
                    geek_music_login_user($usuario);
                    // Não mantém senha em memória além do necessário.
                    $tipoContaLogin = (string) ($usuario['tipo_conta'] ?? '');
                    unset($senha, $usuario);
                    if ($tipoContaLogin === 'admin') {
                        header('Location: admin/index.php');
                    } else {
                        header('Location: minha-conta.php');
                    }
                    exit;
                }
            }
        } catch (Throwable $e) {
            $erros['form'] = 'Não foi possível entrar agora. Tente novamente em instantes.';
        }
    }

    unset($senha); // Nunca reexibir/persistir senha.

    if ($erros !== []) {
        $mensagem = $erros['form'] ?? 'Não foi possível continuar. Confira os campos destacados abaixo.';
        $tipoMensagem = 'erro';
        // Rotaciona token após tentativa inválida.
        geek_music_csrf_rotate('login');
    }
}

$csrfToken = geek_music_csrf_token('login');

function gm_campo_invalido(array $erros, string $campo): string
{
    if (!isset($erros[$campo])) {
        return '';
    }
    return ' aria-invalid="true" aria-describedby="erro-' . htmlspecialchars($campo, ENT_QUOTES, 'UTF-8') . '"';
}

$classeMensagem = $tipoMensagem === 'erro' ? 'erro' : ($tipoMensagem === 'sucesso' ? 'sucesso' : 'info');
$iconeMensagem = $tipoMensagem === 'erro' ? '!' : ($tipoMensagem === 'sucesso' ? '✓' : 'i');
$papelMensagem = $tipoMensagem === 'erro' ? 'alert' : 'status';

include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-login">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="../index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Login</span>
                </nav>
                <p class="eyebrow">Conta</p>
                <h1 class="page-title" id="titulo-login">Entrar no Geek Music</h1>
                <p class="page-description">Acesse sua conta para usar os recursos disponíveis no momento.</p>
            </div>
        </section>

        <section class="auth-section" aria-label="Formulário de login">
            <div class="container">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <p class="eyebrow">Acesso</p>
                        <h2 class="auth-card-title" id="auth-card-title">Entrar</h2>
                    </div>

                    <form class="auth-form" action="login.php" method="post" aria-labelledby="auth-card-title" aria-describedby="login-mensagem" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="auth-message auth-message--<?php echo htmlspecialchars($classeMensagem, ENT_QUOTES, 'UTF-8'); ?>" id="login-mensagem" role="<?php echo htmlspecialchars($papelMensagem, ENT_QUOTES, 'UTF-8'); ?>" aria-live="polite" aria-atomic="true" tabindex="-1"><?php if ($mensagem !== null): ?><span class="auth-message-icon" aria-hidden="true"><?php echo htmlspecialchars($iconeMensagem, ENT_QUOTES, 'UTF-8'); ?></span><p><?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?></div>

                        <div class="auth-field">
                            <label class="auth-label" for="email">E-mail <span class="auth-required" aria-hidden="true">*</span><span class="sr-only"> (obrigatório)</span></label>
                            <input class="auth-input" type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" placeholder="voce@exemplo.com" title="Digite um e-mail válido, como nome@exemplo.com." autocomplete="username" maxlength="190" required<?php echo gm_campo_invalido($erros, 'email'); ?>>
                            <?php if (isset($erros['email'])): ?>
                                <p class="auth-field-error" id="erro-email" role="alert"><span class="auth-field-error-icon" aria-hidden="true">!</span><?php echo htmlspecialchars($erros['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="senha">Senha <span class="auth-required" aria-hidden="true">*</span><span class="sr-only"> (obrigatório)</span></label>
                            <div class="auth-password-wrap">
                                <input class="auth-input" type="password" id="senha" name="senha" placeholder="Sua senha" autocomplete="current-password" required<?php echo gm_campo_invalido($erros, 'senha'); ?>>
                                <button class="auth-password-toggle" type="button" data-password-toggle="senha" aria-controls="senha" aria-pressed="false" aria-label="Mostrar senha" hidden><span class="auth-password-toggle-text" aria-hidden="true">Mostrar</span></button>
                            </div>
                            <?php if (isset($erros['senha'])): ?>
                                <p class="auth-field-error" id="erro-senha" role="alert"><span class="auth-field-error-icon" aria-hidden="true">!</span><?php echo htmlspecialchars($erros['senha'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="auth-secondary-row">
                            <span class="auth-inline-link" aria-disabled="true" style="opacity:.7; cursor:default;">Recuperação de senha em breve</span>
                        </div>

                        <div class="auth-actions">
                            <button class="btn-geek btn-primary-geek" type="submit">Entrar</button>
                        </div>
                    </form>

                    <div class="auth-divider" aria-hidden="true"></div>
                    <p class="auth-footer-note">Não tem uma conta? <a class="auth-inline-link" href="cadastro.php">Cadastre-se</a></p>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
