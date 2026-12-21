<?php
/**
 * Exemplo de configuração do banco de dados (SEM credenciais reais).
 *
 * Instruções (XAMPP):
 * 1) Copie este arquivo para: config/database.local.php
 * 2) Ajuste os valores locais (host, porta, nome do banco, usuário e senha).
 * 3) NÃO versione o arquivo config/database.local.php.
 *
 * Observação:
 * - Em XAMPP padrão, o usuário costuma ser "root" e a senha pode ser vazia,
 *   mas isso depende da sua máquina. Use as credenciais do seu ambiente local.
 */

return [
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'port' => 3306,
    'database' => 'geek_music',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    'timezone' => '+00:00',
];
