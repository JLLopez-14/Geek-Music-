<?php
/**
 * Conexão centralizada com MySQL via PDO (ETAPA 2 - infraestrutura).
 *
 * Este arquivo NÃO deve conter credenciais reais versionadas.
 * Ele lê a configuração local em config/database.local.php (não versionado)
 * ou, opcionalmente, variáveis de ambiente.
 *
 * Uso básico:
 *   require_once __DIR__ . '/db.php';
 *   $pdo = geek_music_pdo();
 */

function geek_music_db_config(): array
{
    $config = [
        'driver' => 'mysql',
        'host' => getenv('GEEK_MUSIC_DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('GEEK_MUSIC_DB_PORT') ?: 3306),
        'database' => getenv('GEEK_MUSIC_DB_NAME') ?: 'geek_music',
        'username' => getenv('GEEK_MUSIC_DB_USER') ?: null,
        'password' => getenv('GEEK_MUSIC_DB_PASS') ?: null,
        'charset' => getenv('GEEK_MUSIC_DB_CHARSET') ?: 'utf8mb4',
        'timezone' => getenv('GEEK_MUSIC_DB_TIMEZONE') ?: '+00:00',
    ];

    $localConfigPath = __DIR__ . '/../config/database.local.php';
    if (is_file($localConfigPath)) {
        $localConfig = require $localConfigPath;
        if (is_array($localConfig)) {
            $config = array_merge($config, $localConfig);
        }
    }

    // Normaliza tipos básicos.
    $config['host'] = (string) ($config['host'] ?? '127.0.0.1');
    $config['port'] = (int) ($config['port'] ?? 3306);
    $config['database'] = (string) ($config['database'] ?? 'geek_music');
    $config['charset'] = (string) ($config['charset'] ?? 'utf8mb4');
    $config['timezone'] = (string) ($config['timezone'] ?? '+00:00');

    $missing = [];
    if ($config['database'] === '') {
        $missing[] = 'database';
    }
    if (!is_string($config['username']) || $config['username'] === '') {
        $missing[] = 'username';
    }
    if (!array_key_exists('password', $config) || $config['password'] === null) {
        // Permite senha vazia (''), mas não null ausente sem configuração local/env.
        $missing[] = 'password';
    }

    if ($missing !== []) {
        throw new RuntimeException(
            'Configuração do banco ausente. Crie config/database.local.php a partir de config/database.example.php.'
        );
    }

    return $config;
}

function geek_music_pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = geek_music_db_config();

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $config['host'],
        $config['port'],
        $config['database'],
        $config['charset']
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, (string) $config['username'], (string) $config['password'], $options);

    // Garante UTF-8 e timezone da sessão (sem expor detalhes em caso de erro externo).
    $pdo->exec("SET NAMES " . $config['charset']);
    $stmt = $pdo->prepare('SET time_zone = :tz');
    $stmt->execute([':tz' => $config['timezone']]);

    return $pdo;
}
