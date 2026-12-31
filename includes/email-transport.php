<?php
/**
 * Transporte simulado: grava mensagens somente fora da raiz pública e apenas
 * quando GEEK_MUSIC_ENV=development. Nunca usa mail(), SMTP ou serviços reais.
 */

function geek_music_email_simulado_enviar(string $destinatario, string $assunto, string $corpo): bool
{
    if (getenv('GEEK_MUSIC_ENV') !== 'development') {
        return false;
    }
    if (preg_match('/[\r\n]/', $destinatario) === 1 || preg_match('/[\r\n]/', $assunto) === 1) {
        return false;
    }
    if (filter_var($destinatario, FILTER_VALIDATE_EMAIL) === false) {
        return false;
    }

    $diretorio = getenv('GEEK_MUSIC_DEV_MAIL_DIR');
    if (!is_string($diretorio) || trim($diretorio) === '') {
        $diretorio = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'geek-music-dev-mail';
    }
    if (!is_dir($diretorio) && !@mkdir($diretorio, 0700, true) && !is_dir($diretorio)) {
        return false;
    }

    $diretorioReal = realpath($diretorio);
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
    if ($diretorioReal === false) {
        return false;
    }
    if (is_string($documentRoot) && $documentRoot !== '') {
        $raiz = rtrim($documentRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $alvo = rtrim($diretorioReal, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (stripos($alvo, $raiz) === 0) {
            return false;
        }
    }

    $mensagem = [
        'simulado' => true,
        'criado_em_utc' => gmdate('c'),
        'para' => $destinatario,
        'assunto' => $assunto,
        'corpo' => $corpo,
    ];
    $json = json_encode($mensagem, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_string($json)) {
        return false;
    }

    $nomeArquivo = 'email-' . gmdate('Ymd-His') . '-' . bin2hex(random_bytes(8)) . '.json';
    $caminho = $diretorioReal . DIRECTORY_SEPARATOR . $nomeArquivo;
    $mascaraAnterior = umask(0077);
    try {
        $gravado = file_put_contents($caminho, $json . PHP_EOL, LOCK_EX);
        if ($gravado === false) {
            return false;
        }
        @chmod($caminho, 0600);
    } finally {
        umask($mascaraAnterior);
    }

    return true;
}
