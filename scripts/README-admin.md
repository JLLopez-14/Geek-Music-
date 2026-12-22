# Criar administrador padrão (Geek Music)

Este procedimento cria o usuário administrativo padrão no banco **já existente** `geek_music`.

## Finalidade

- Garantir um acesso administrativo local inicial para o painel admin protegido (`pages/admin/index.php`).
- Criar a conta de forma idempotente, sem sobrescrever usuários existentes.

## Pré-requisitos

1. Apache/MySQL ativos no XAMPP.
2. `config/database.local.php` configurado (copiado de `config/database.example.php`).
3. Banco `geek_music` e tabela `usuarios` já criados (`sql/schema.sql`).
4. PHP CLI do XAMPP disponível em `C:\xampp\php\php.exe`.

## Segurança

- O script deve ser executado **apenas por CLI**.
- A senha **não** é aceita por argumento de linha de comando.
- Forneça a senha apenas pela variável de ambiente `GEEK_MUSIC_ADMIN_PASSWORD` na sessão atual do terminal.
- A senha **não** fica armazenada no script, no repositório ou em arquivo versionado.
- O script grava apenas o hash gerado por `password_hash()`.
- O script é **idempotente**:
  - se o admin já existir, não altera nada (e não exige senha);
  - se o e-mail existir com outro tipo de conta, interrompe e informa conflito;
  - não sobrescreve senha, dados ou status de conta existente.
- Não crie outro banco.
- Não disponibilize credenciais em páginas públicas.
- Não publique senhas em commits, histórico de comandos compartilhado, issues ou documentação.
- Evite colocar a senha literal em comandos que possam ficar registrados no histórico do terminal; prefira definir a variável na sessão e removê-la ao final.

## Como fornecer a senha com segurança

A senha só é necessária quando o administrador padrão **ainda não existe**.

Defina a variável de ambiente na sessão atual do PowerShell e remova ao final:

```powershell
$env:GEEK_MUSIC_ADMIN_PASSWORD = Read-Host "Senha inicial do administrador"
C:\xampp\php\php.exe scripts/create_admin_user.php
Remove-Item Env:\GEEK_MUSIC_ADMIN_PASSWORD
```

## Como executar pelo terminal do XAMPP

No diretório do projeto:

```powershell
cd "C:\xampp\htdocs\geek music"
$env:GEEK_MUSIC_ADMIN_PASSWORD = Read-Host "Senha inicial do administrador"
C:\xampp\php\php.exe scripts/create_admin_user.php
Remove-Item Env:\GEEK_MUSIC_ADMIN_PASSWORD
```

## Comportamento

1. O script consulta primeiro se `admin@controle.com.br` já existe.
2. Se já existir como **admin**: retorna sucesso, não exige senha e não altera nenhum dado.
3. Se existir como **outro tipo de conta** (ex.: comum/artista): retorna conflito e não modifica nada.
4. Somente se **não existir**: exige a senha pela variável de ambiente e cria o administrador com `tipo_conta=admin` e `status_conta=ativo`.

## Resultados esperados

- `[OK] ... Nenhuma alteração foi feita.` — administrador já existe (idempotente).
- `[CONFLITO] ...` — e-mail já existe como conta comum/artista; nenhuma alteração feita.
- `[CRIADO] ...` — administrador criado na primeira execução.
- `[ERRO] ...` — execução inválida/segura (ex.: senha não informada na criação, falha de banco/configuração).

## Verificação (opcional)

Faça login em `pages/login.php` com o e-mail administrativo padrão e a senha inicial informada localmente. O acesso administrativo por perfil é aplicado por helpers em `includes/auth.php` (`geek_music_require_admin()`).
