<?php
/**
 * Cria o usuário administrador padrão do Geek Music (idempotente).
 *
 * Execução: somente CLI.
 * Não imprime nem grava a senha em texto puro; armazena apenas password_hash().
 * Não cria banco/tabelas e não sobrescreve contas existentes.
 */

declare(strict_types=1);

const GEEK_MUSIC_ADMIN_EMAIL = 'admin@controle.com.br';
const GEEK_MUSIC_ADMIN_NAME = 'Administrador';
const GEEK_MUSIC_ADMIN_PASSWORD_ENV = 'GEEK_MUSIC_ADMIN_PASSWORD';

function geek_music_admin_script_is_cli(): bool
{
    return PHP_SAPI === 'cli';
}

function geek_music_admin_stdout(string $message): void
{
    fwrite(STDOUT, $message . PHP_EOL);
}

function geek_music_admin_stderr(string $message): void
{
    fwrite(STDERR, $message . PHP_EOL);
}

/**
 * Obtém a senha inicial da variável de ambiente.
 */
function geek_music_admin_password_from_env(array $env): string
{
    $value = $env[GEEK_MUSIC_ADMIN_PASSWORD_ENV] ?? getenv(GEEK_MUSIC_ADMIN_PASSWORD_ENV);
    return is_string($value) ? $value : '';
}

/**
 * Busca o usuário pelo e-mail padrão do admin.
 */
function geek_music_admin_find_by_email(PDO $pdo, string $email): ?array
{
    $stmt = $pdo->prepare('SELECT id, tipo_conta, status_conta FROM usuarios WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return is_array($row) ? $row : null;
}

/**
 * Cria o admin apenas quando já foi confirmado que o e-mail não existe.
 *
 * @return array{status:string,message:string,exit_code:int}
 */
function geek_music_admin_create(PDO $pdo, string $password): array
{
    if ($password === '') {
        return [
            'status' => 'erro',
            'message' => '[ERRO] Senha não informada. Defina a variável de ambiente ' . GEEK_MUSIC_ADMIN_PASSWORD_ENV . ' na sessão atual antes da execução.',
            'exit_code' => 1,
        ];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    if (!is_string($hash) || $hash === '') {
        return [
            'status' => 'erro',
            'message' => '[ERRO] Não foi possível gerar o hash da senha. Nenhuma alteração foi feita.',
            'exit_code' => 1,
        ];
    }

    $insert = $pdo->prepare(
        'INSERT INTO usuarios (nome, email, senha_hash, tipo_conta, status_conta)
         VALUES (:nome, :email, :senha_hash, :tipo_conta, :status_conta)'
    );
    $insert->execute([
        ':nome' => GEEK_MUSIC_ADMIN_NAME,
        ':email' => GEEK_MUSIC_ADMIN_EMAIL,
        ':senha_hash' => $hash,
        ':tipo_conta' => 'admin',
        ':status_conta' => 'ativo',
    ]);

    return [
        'status' => 'created',
        'message' => '[CRIADO] Usuário administrador padrão criado com sucesso (id=' . (int) $pdo->lastInsertId() . ').',
        'exit_code' => 0,
    ];
}

/**
 * Fluxo principal (ordem obrigatória):
 * 1) Consulta se admin@controle.com.br já existe.
 * 2) Se já for admin: sucesso sem exigir senha e sem alterar nada.
 * 3) Se existir com outro tipo: conflito sem alterar nada.
 * 4) Só se não existir: exige senha e cria.
 *
 * @return array{status:string,message:string,exit_code:int}
 */
function geek_music_ensure_default_admin(PDO $pdo, array $env = []): array
{
    $existing = geek_music_admin_find_by_email($pdo, GEEK_MUSIC_ADMIN_EMAIL);

    if (is_array($existing)) {
        $tipo = (string) ($existing['tipo_conta'] ?? '');
        if ($tipo === 'admin') {
            return [
                'status' => 'ok',
                'message' => '[OK] Usuário administrador padrão já existe (id=' . (int) ($existing['id'] ?? 0) . '). Nenhuma alteração foi feita.',
                'exit_code' => 0,
            ];
        }

        return [
            'status' => 'conflict',
            'message' => '[CONFLITO] O e-mail ' . GEEK_MUSIC_ADMIN_EMAIL . ' já existe com tipo de conta "' . $tipo . '". Nenhuma alteração foi feita.',
            'exit_code' => 1,
        ];
    }

    $password = geek_music_admin_password_from_env($env);
    return geek_music_admin_create($pdo, $password);
}

/**
 * @return array{status:string,message:string,exit_code:int}
 */
function geek_music_admin_main(array $env): array
{
    require_once __DIR__ . '/../includes/db.php';
    $pdo = geek_music_pdo();
    return geek_music_ensure_default_admin($pdo, $env);
}

if (PHP_SAPI !== 'cli' || realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== __FILE__) {
    if (PHP_SAPI !== 'cli') {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        echo "Acesso negado. Este script deve ser executado apenas por CLI.\n";
    }
    return;
}

try {
    $result = geek_music_admin_main($_ENV);
    $message = $result['message'] ?? '[ERRO] Resultado inesperado.';
    if (($result['exit_code'] ?? 1) === 0) {
        geek_music_admin_stdout($message);
    } else {
        geek_music_admin_stderr($message);
    }
    exit((int) ($result['exit_code'] ?? 1));
} catch (Throwable $e) {
    // Mensagem segura: não expõe detalhes sensíveis de conexão/ambiente.
    geek_music_admin_stderr('[ERRO] Falha ao executar a criação do administrador. Verifique a configuração local do banco e a estrutura da tabela usuarios.');
    exit(1);
}
