<?php
/**
 * Cadastro real de usuário (integração com banco de dados).
 *
 * - Usa PDO e prepared statements.
 * - Valida dados no servidor.
 * - Armazena senha com password_hash().
 * - Usa token CSRF (sessão usada apenas para proteção do formulário, sem autenticação/login).
 * - Não cria sessão de autenticação, não faz login e não altera outras páginas.
 */

require_once __DIR__ . '/../includes/auth.php';
geek_music_session_start();

$paginaAtual = 'cadastro';
$tituloPagina = 'Criar conta — Geek Music';
$baseUrl = '../';

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/email-verification.php';

$erros = [];
$mensagem = null;
$tipoMensagem = 'info';

$valores = [
    'email' => '',
    'nome' => '',
    'nascimento' => '',
    'artista' => '',
];

function gm_texto_post(string $campo): string
{
    return isset($_POST[$campo]) && is_string($_POST[$campo]) ? trim($_POST[$campo]) : '';
}

function gm_campo_invalido(array $erros, string $campo): string
{
    if (!isset($erros[$campo])) {
        return '';
    }

    return ' aria-invalid="true" aria-describedby="erro-' . htmlspecialchars($campo, ENT_QUOTES, 'UTF-8') . '"';
}

function gm_data_valida(string $valor): bool
{
    $partes = explode('-', $valor);
    if (count($partes) !== 3) {
        return false;
    }

    list($ano, $mes, $dia) = $partes;
    if (!ctype_digit($ano) || !ctype_digit($mes) || !ctype_digit($dia)) {
        return false;
    }

    return checkdate((int) $mes, (int) $dia, (int) $ano);
}

function gm_idade(string $dataNascimento): int
{
    $nascimento = new DateTimeImmutable($dataNascimento);
    $hoje = new DateTimeImmutable('today');
    return $nascimento->diff($hoje)->y;
}

function gm_slug_base(string $texto): string
{
    $texto = trim($texto);
    $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
    if (is_string($ascii) && $ascii !== '') {
        $texto = $ascii;
    }
    $texto = mb_strtolower($texto, 'UTF-8');
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto) ?? '';
    $texto = trim($texto, '-');
    if ($texto === '') {
        $texto = 'artista';
    }
    return mb_substr($texto, 0, 120, 'UTF-8');
}

// Usa o mecanismo CSRF centralizado em includes/auth.php.
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $valores['email'] = gm_texto_post('email');
    $valores['nome'] = gm_texto_post('nome');
    $valores['nascimento'] = gm_texto_post('nascimento');
    $valores['artista'] = gm_texto_post('artista');
    $senha = isset($_POST['senha']) && is_string($_POST['senha']) ? $_POST['senha'] : '';
    $confirmarSenha = isset($_POST['confirmar_senha']) && is_string($_POST['confirmar_senha']) ? $_POST['confirmar_senha'] : '';
    $csrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

    if (!geek_music_csrf_validate('cadastro', $csrf)) {
        $erros['form'] = 'Não foi possível validar o envio do formulário. Atualize a página e tente novamente.';
    }

    if ($valores['email'] === '') {
        $erros['email'] = 'Informe seu e-mail.';
    } elseif (mb_strlen($valores['email'], 'UTF-8') > 190) {
        $erros['email'] = 'O e-mail deve ter no máximo 190 caracteres.';
    } elseif (filter_var($valores['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erros['email'] = 'Digite um e-mail válido, como nome@exemplo.com.';
    }

    if ($valores['nome'] === '') {
        $erros['nome'] = 'Informe seu nome.';
    } elseif (mb_strlen($valores['nome'], 'UTF-8') > 120) {
        $erros['nome'] = 'O nome deve ter no máximo 120 caracteres.';
    }

    if ($valores['nascimento'] === '') {
        $erros['nascimento'] = 'Informe sua data de nascimento.';
    } elseif (!gm_data_valida($valores['nascimento'])) {
        $erros['nascimento'] = 'Digite uma data válida.';
    } elseif (strtotime($valores['nascimento'] . ' 00:00:00') > strtotime('today')) {
        $erros['nascimento'] = 'A data de nascimento não pode ser futura.';
    } elseif (gm_idade($valores['nascimento']) < 13) {
        $erros['nascimento'] = 'Você precisa ter pelo menos 13 anos para criar uma conta.';
    }

    if ($valores['artista'] !== 'sim' && $valores['artista'] !== 'nao') {
        $erros['artista'] = 'Selecione uma opção: você é artista?';
    }

    if ($senha === '') {
        $erros['senha'] = 'Informe sua senha.';
    } elseif (strlen($senha) < 8) {
        $erros['senha'] = 'A senha deve ter pelo menos 8 caracteres.';
    } elseif (strlen($senha) > 72) {
        $erros['senha'] = 'A senha deve ter no máximo 72 caracteres.';
    }

    if ($confirmarSenha === '') {
        $erros['confirmar_senha'] = 'Confirme sua senha.';
    } elseif ($senha !== $confirmarSenha) {
        $erros['confirmar_senha'] = 'As senhas não coincidem.';
    }

    if ($erros === []) {
        try {
            $pdo = geek_music_pdo();
            $emailNormalizado = mb_strtolower($valores['email'], 'UTF-8');

            $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $emailNormalizado]);
            $existente = $stmt->fetch();

            if ($existente) {
                $erros['email'] = 'Este e-mail já está cadastrado. Tente entrar ou use outro e-mail.';
            } else {
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                if ($senhaHash === false) {
                    throw new RuntimeException('Falha ao processar senha.');
                }

                $tipoConta = $valores['artista'] === 'sim' ? 'artista' : 'comum';

                $pdo->beginTransaction();
                try {
                    $insertUsuario = $pdo->prepare(
                        'INSERT INTO usuarios (nome, data_nascimento, email, senha_hash, tipo_conta, status_conta)
                         VALUES (:nome, :data_nascimento, :email, :senha_hash, :tipo_conta, :status_conta)'
                    );
                    $insertUsuario->execute([
                        ':nome' => $valores['nome'],
                        ':data_nascimento' => $valores['nascimento'],
                        ':email' => $emailNormalizado,
                        ':senha_hash' => $senhaHash,
                        ':tipo_conta' => $tipoConta,
                        ':status_conta' => 'ativo',
                    ]);

                    $usuarioId = (int) $pdo->lastInsertId();

                    if ($tipoConta === 'artista') {
                        // Interesse em ser artista: cria perfil com status "nao_solicitado" (sem aprovação/publicação).
                        $slugBase = gm_slug_base($valores['nome']);
                        $slug = $slugBase;
                        $tentativa = 0;
                        $perfilCriado = false;

                        while (!$perfilCriado && $tentativa < 20) {
                            try {
                                $insertPerfil = $pdo->prepare(
                                    'INSERT INTO perfis_artistas (usuario_id, nome_artistico, slug, status_aprovacao, independente)
                                     VALUES (:usuario_id, :nome_artistico, :slug, :status_aprovacao, :independente)'
                                );
                                $insertPerfil->execute([
                                    ':usuario_id' => $usuarioId,
                                    ':nome_artistico' => $valores['nome'],
                                    ':slug' => $slug,
                                    ':status_aprovacao' => 'nao_solicitado',
                                    ':independente' => 0,
                                ]);
                                $perfilCriado = true;
                            } catch (PDOException $ePerfil) {
                                $sqlState = (string) $ePerfil->getCode();
                                $erroInfo = isset($ePerfil->errorInfo[1]) ? (int) $ePerfil->errorInfo[1] : 0;
                                $ehDuplicidadeSlug = ($sqlState === '23000' && $erroInfo === 1062);
                                if (!$ehDuplicidadeSlug) {
                                    throw $ePerfil;
                                }
                                $tentativa++;
                                $sufixo = '-' . ($usuarioId > 0 ? $usuarioId : (string) random_int(100, 999));
                                if ($tentativa > 1) {
                                    $sufixo .= '-' . $tentativa;
                                }
                                $slug = mb_substr($slugBase, 0, 120 - mb_strlen($sufixo, 'UTF-8'), 'UTF-8') . $sufixo;
                            }
                        }

                        if (!$perfilCriado) {
                            throw new RuntimeException('Não foi possível preparar o perfil de artista.');
                        }
                    }

                    $pdo->commit();

                    // Limpa dados sensíveis e valores do formulário após sucesso.
                    unset($senha, $confirmarSenha, $csrf, $senhaHash);
                    $valores = ['email' => '', 'nome' => '', 'nascimento' => '', 'artista' => ''];

                    // Gera novo token para próximos envios.
                    geek_music_csrf_rotate('cadastro');

                    try {
                        $resultadoVerificacao = geek_music_email_verificacao_emitir(
                            $pdo,
                            $usuarioId,
                            (string) ($_SERVER['REMOTE_ADDR'] ?? '')
                        );
                    } catch (Throwable $eEmail) {
                        $resultadoVerificacao = ['status' => 'indisponivel'];
                    }

                    if ($tipoConta === 'artista') {
                        $mensagem = 'Conta criada com sucesso! Seu interesse em ser artista foi registrado, mas nenhuma aprovação foi concedida. Você já pode entrar pela página de login, mesmo antes de confirmar seu e-mail.';
                    } else {
                        $mensagem = 'Conta criada com sucesso! Você já pode entrar pela página de login, mesmo antes de confirmar seu e-mail.';
                    }
                    if (($resultadoVerificacao['status'] ?? '') === 'enviado') {
                        $mensagem .= ' A mensagem de verificação foi registrada no simulador local de e-mail.';
                    } else {
                        $mensagem .= ' Não foi possível preparar a mensagem de verificação agora; entre na conta e tente reenviar mais tarde.';
                    }
                    $tipoMensagem = 'sucesso';
                } catch (Throwable $eTransacao) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    throw $eTransacao;
                }
            }
        } catch (PDOException $e) {
            $sqlState = (string) $e->getCode();
            $erroInfo = isset($e->errorInfo[1]) ? (int) $e->errorInfo[1] : 0;
            if ($sqlState === '23000' && $erroInfo === 1062) {
                $erros['email'] = 'Este e-mail já está cadastrado. Tente entrar ou use outro e-mail.';
            } else {
                $erros['form'] = 'Não foi possível concluir o cadastro agora. Tente novamente em instantes.';
            }
        } catch (Throwable $e) {
            $erros['form'] = 'Não foi possível concluir o cadastro agora. Tente novamente em instantes.';
        }
    }

    // Nunca manter senhas em variáveis após o processamento.
    unset($senha, $confirmarSenha);

    if ($erros !== []) {
        if (!isset($mensagem) || $mensagem === null || $tipoMensagem !== 'sucesso') {
            $mensagem = isset($erros['form']) ? $erros['form'] : 'Não foi possível continuar. Confira os campos destacados abaixo.';
            $tipoMensagem = 'erro';
        }
        // Renova o token também em falhas de validação/envio.
        geek_music_csrf_rotate('cadastro');
    }
}

$csrfToken = geek_music_csrf_token('cadastro');
$classeMensagem = $tipoMensagem === 'sucesso' ? 'sucesso' : ($tipoMensagem === 'erro' ? 'erro' : 'info');
$iconeMensagem = $tipoMensagem === 'sucesso' ? '✓' : ($tipoMensagem === 'erro' ? '!' : 'i');
$papelMensagem = $tipoMensagem === 'erro' ? 'alert' : 'status';

include __DIR__ . '/../includes/header.php';
?>
    <main class="site-main" id="conteudo-principal">
        <section class="page-hero" aria-labelledby="titulo-cadastro">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="../index.php">Início</a>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span aria-current="page">Cadastro</span>
                </nav>
                <p class="eyebrow">Conta</p>
                <h1 class="page-title" id="titulo-cadastro">Criar conta no Geek Music</h1>
                <p class="page-description">Crie sua conta para acompanhar novidades da plataforma. Se você demonstrar interesse em ser artista, sua solicitação ficará sujeita à aprovação administrativa em uma etapa futura.</p>
            </div>
        </section>

        <section class="auth-section" aria-label="Formulário de cadastro">
            <div class="container">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <p class="eyebrow">Cadastro</p>
                        <h2 class="auth-card-title" id="auth-card-title">Criar conta</h2>
                    </div>

                    <form class="auth-form" action="cadastro.php" method="post" aria-labelledby="auth-card-title" aria-describedby="cadastro-mensagem" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="auth-message auth-message--<?php echo htmlspecialchars($classeMensagem, ENT_QUOTES, 'UTF-8'); ?>" id="cadastro-mensagem" role="<?php echo htmlspecialchars($papelMensagem, ENT_QUOTES, 'UTF-8'); ?>" aria-live="polite" aria-atomic="true" tabindex="-1"><?php if ($mensagem !== null): ?><span class="auth-message-icon" aria-hidden="true"><?php echo htmlspecialchars($iconeMensagem, ENT_QUOTES, 'UTF-8'); ?></span><p><?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?></div>

                        <div class="auth-field">
                            <label class="auth-label" for="cadastro-email">E-mail <span class="auth-required" aria-hidden="true">*</span><span class="sr-only"> (obrigatório)</span></label>
                            <input class="auth-input" type="email" id="cadastro-email" name="email" value="<?php echo htmlspecialchars($valores['email'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="voce@exemplo.com" title="Digite um e-mail válido, como nome@exemplo.com." autocomplete="email" maxlength="190" required<?php echo gm_campo_invalido($erros, 'email'); ?>>
                            <?php if (isset($erros['email'])): ?>
                                <p class="auth-field-error" id="erro-email" role="alert"><span class="auth-field-error-icon" aria-hidden="true">!</span><?php echo htmlspecialchars($erros['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="cadastro-nome">Nome <span class="auth-required" aria-hidden="true">*</span><span class="sr-only"> (obrigatório)</span></label>
                            <input class="auth-input" type="text" id="cadastro-nome" name="nome" value="<?php echo htmlspecialchars($valores['nome'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Seu nome" autocomplete="name" maxlength="120" required<?php echo gm_campo_invalido($erros, 'nome'); ?>>
                            <?php if (isset($erros['nome'])): ?>
                                <p class="auth-field-error" id="erro-nome" role="alert"><span class="auth-field-error-icon" aria-hidden="true">!</span><?php echo htmlspecialchars($erros['nome'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="cadastro-nascimento">Data de nascimento <span class="auth-required" aria-hidden="true">*</span><span class="sr-only"> (obrigatório)</span></label>
                            <input class="auth-input" type="date" id="cadastro-nascimento" name="nascimento" value="<?php echo htmlspecialchars($valores['nascimento'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="bday" max="<?php echo htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8'); ?>" required<?php echo gm_campo_invalido($erros, 'nascimento'); ?>>
                            <?php if (isset($erros['nascimento'])): ?>
                                <p class="auth-field-error" id="erro-nascimento" role="alert"><span class="auth-field-error-icon" aria-hidden="true">!</span><?php echo htmlspecialchars($erros['nascimento'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                        </div>

                        <fieldset class="auth-field auth-choice"<?php echo gm_campo_invalido($erros, 'artista'); ?>>
                            <legend class="auth-label">Você é artista? <span class="auth-required" aria-hidden="true">*</span><span class="sr-only"> (obrigatório)</span></legend>
                            <p class="auth-hint">Selecionar "Sim" registra apenas seu interesse. A aprovação de artista é manual e depende dos critérios da plataforma.</p>
                            <div class="auth-choice-options">
                                <label class="auth-choice-option">
                                    <input type="radio" name="artista" value="sim" data-auth-choice required<?php echo $valores['artista'] === 'sim' ? ' checked' : ''; ?>>
                                    <span>Sim</span>
                                </label>
                                <label class="auth-choice-option">
                                    <input type="radio" name="artista" value="nao" data-auth-choice required<?php echo $valores['artista'] === 'nao' ? ' checked' : ''; ?>>
                                    <span>Não</span>
                                </label>
                            </div>
                            <?php if (isset($erros['artista'])): ?>
                                <p class="auth-field-error" id="erro-artista" role="alert"><span class="auth-field-error-icon" aria-hidden="true">!</span><?php echo htmlspecialchars($erros['artista'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                        </fieldset>

                        <div class="auth-field">
                            <label class="auth-label" for="cadastro-senha">Senha <span class="auth-required" aria-hidden="true">*</span><span class="sr-only"> (obrigatório)</span></label>
                            <div class="auth-password-wrap">
                                <input class="auth-input" type="password" id="cadastro-senha" name="senha" placeholder="Crie uma senha" autocomplete="new-password" minlength="8" maxlength="72" required<?php echo gm_campo_invalido($erros, 'senha'); ?>>
                                <button class="auth-password-toggle" type="button" data-password-toggle="cadastro-senha" aria-controls="cadastro-senha" aria-pressed="false" aria-label="Mostrar senha" hidden><span class="auth-password-toggle-text" aria-hidden="true">Mostrar</span></button>
                            </div>
                            <p class="auth-hint">Use pelo menos 8 caracteres.</p>
                            <?php if (isset($erros['senha'])): ?>
                                <p class="auth-field-error" id="erro-senha" role="alert"><span class="auth-field-error-icon" aria-hidden="true">!</span><?php echo htmlspecialchars($erros['senha'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="auth-field">
                            <label class="auth-label" for="cadastro-confirmar-senha">Confirmar senha <span class="auth-required" aria-hidden="true">*</span><span class="sr-only"> (obrigatório)</span></label>
                            <div class="auth-password-wrap">
                                <input class="auth-input" type="password" id="cadastro-confirmar-senha" name="confirmar_senha" placeholder="Repita sua senha" autocomplete="new-password" minlength="8" maxlength="72" required<?php echo gm_campo_invalido($erros, 'confirmar_senha'); ?>>
                                <button class="auth-password-toggle" type="button" data-password-toggle="cadastro-confirmar-senha" aria-controls="cadastro-confirmar-senha" aria-pressed="false" aria-label="Mostrar confirmação de senha" data-label-mostrar="Mostrar confirmação de senha" data-label-ocultar="Ocultar confirmação de senha" hidden><span class="auth-password-toggle-text" aria-hidden="true">Mostrar</span></button>
                            </div>
                            <?php if (isset($erros['confirmar_senha'])): ?>
                                <p class="auth-field-error" id="erro-confirmar_senha" role="alert"><span class="auth-field-error-icon" aria-hidden="true">!</span><?php echo htmlspecialchars($erros['confirmar_senha'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="auth-actions">
                            <button class="btn-geek btn-primary-geek" type="submit">Criar conta</button>
                        </div>
                    </form>

                    <div class="auth-divider" aria-hidden="true"></div>
                    <p class="auth-footer-note">Já tem uma conta? <a class="auth-inline-link" href="login.php">Entrar</a></p>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
