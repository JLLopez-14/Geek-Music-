# AGENTS.md — Geek Music

Guia rápido para trabalhar neste projeto com segurança e consistência.
O produto está descrito em `PRODUCT (1).md`. O plano de execução está em `PLANO.md`.

## 1) Tecnologias permitidas

### Permitidas (MVP)
- **PHP** (lado do servidor, sem framework).
- **MySQL / MariaDB** (banco de dados).
- **HTML5** (estrutura).
- **CSS3** (estilos).
- **JavaScript simples** (opcional, apenas quando necessário; sem framework).
- **XAMPP** (Apache + MySQL) para ambiente local.
- **SQL** (scripts em `sql/`).

### Evitar nesta fase (para manter simples)
- Frameworks PHP (Laravel, Symfony etc.) e CMS.
- Bibliotecas/front-end frameworks (React, Vue, Bootstrap obrigatório etc.), salvo pedido explícito.
- Dependências de build complexas (Node bundlers) sem necessidade real.
- ORMs pesados ou camadas de abstração desnecessárias.

> Se uma nova tecnologia parecer necessária, registrar o motivo antes de adotar.

## 2) Convenções do projeto

### Estrutura e nomes
- Usar a estrutura definida em `PLANO.md`.
- Nomes de arquivos em **minúsculas**, sem espaços (ex.: `musicas.php`, `db.example.php`).
- Uma responsabilidade por arquivo (ex.: `header.php` só para cabeçalho/menu).
- Páginas públicas em `pages/`; trechos reutilizáveis em `includes/`; estilos em `assets/css/`.

### PHP / HTML / CSS
- Indentação consistente (4 espaços ou o padrão já usado no arquivo; não misturar).
- Incluir `header.php`/`footer.php` nas páginas para evitar duplicação.
- Usar `htmlspecialchars(...)` ao imprimir dados vindos do banco/usuário.
- Usar **prepared statements** (PDO ou mysqli) para qualquer consulta com entrada do usuário.
- Manter o código legível para iniciante: funções pequenas, nomes claros, comentários curtos quando necessário.
- Textos da interface em **português (pt-BR)**, coerentes com o produto.

### Banco de dados
- Nomes de tabelas/colunas em minúsculas e descritivos (ex.: `artistas`, `musica_id`).
- Definir chaves primárias e estrangeiras no `sql/schema.sql`.
- Guardar alterações de estrutura no SQL (não só “feito no phpMyAdmin”).
- Usar charset `utf8mb4`.

### Git / mudanças
- Commits pequenos e descritivos (quando houver git).
- Não misturar refatoração grande com mudança funcional no mesmo commit.
- Não apagar arquivos existentes sem confirmar (ex.: `PRODUCT (1).md`, `index.php`).

## 3) Cuidados com segredos e dados sensíveis

- **Nunca** versionar senha real de banco, tokens ou chaves.
- `includes/db.php` deve conter credenciais locais e **não deve ser commitado**.
- Manter `config/db.example.php` com placeholders (ex.: `DB_PASS => ''` ou `'SUA_SENHA_AQUI'`).
- Garantir que `.gitignore` inclua:
  - `includes/db.php`
  - arquivos de ambiente/segredos (ex.: `.env` se algum dia for usado)
  - arquivos temporários do SO/editor
- Não colar credenciais reais em issues, prints, logs ou exemplos.
- Ao compartilhar configuração, usar sempre valores fictícios.
- Links e conteúdos cadastrados devem apontar para fontes oficiais/identificáveis (respeitar direitos autorais; não hospedar áudio sem autorização).

## 4) Procedimento de testes (manual, MVP)

Como não há suíte automatizada nesta fase, usar este checklist manual.

### 4.1 Preparar ambiente
1. Iniciar **Apache** e **MySQL** no XAMPP.
2. Confirmar que o projeto está em `C:\xampp\htdocs\geek music`.
3. Criar o banco e importar `sql/schema.sql` e depois `sql/seed.sql` (quando existirem).
4. Copiar `config/db.example.php` para `includes/db.php` e configurar credenciais locais.

### 4.2 Smoke test (toda mudança)
- Abrir `http://localhost/geek%20music/`.
- A página carrega sem erro fatal de PHP.
- O menu navega para as páginas principais.
- O console do navegador (F12) não mostra erro 404 de CSS/JS/imagens essenciais.

### 4.3 Testes por funcionalidade
- **Catálogo:** lista músicas com título, artista, gênero e obra relacionada.
- **Pesquisa/filtros:** buscar por nome de música/artista; filtrar por gênero e obra; limpar filtro volta ao normal.
- **Detalhe da música:** abrir por `id` válido mostra dados; `id` inválido não causa erro fatal.
- **Artistas:** lista abre; perfil mostra músicas daquele artista.
- **Lançamentos/novos artistas:** página exibe conteúdos cadastrados.
- **Eventos/shows:** mostra nome, artista/atração, data, local e link oficial (quando houver).
- **Home/destaques:** exibe conteúdos em destaque.
- **Links externos:** abrem em nova aba e usam URL válida.

### 4.4 Segurança básica (verificação rápida)
- Testar busca com caracteres especiais (`' " < >`) — não deve quebrar a página.
- Testar entrada como `<script>alert(1)</script>` em campos de busca — não deve executar.
- Confirmar que consultas com entrada do usuário usam prepared statements.
- Confirmar que `includes/db.php` não está no git (`git status`).

### 4.5 Antes de considerar uma tarefa pronta
- Executar o smoke test.
- Executar o teste da funcionalidade alterada.
- Verificar no mobile/viewport menor (layout não quebra totalmente).
- Registrar qualquer limitação conhecida no PR/nota da tarefa.
- Repassar os critérios de aceitação do MVP em `PRODUCT (1).md` (seção 8) quando a tarefa afetar o fluxo principal.
