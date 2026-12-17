# AGENTS.md — Geek Music

Guia rápido para trabalhar neste projeto com segurança e consistência.
O produto está descrito em PRODUCT.md. O plano de execução está em PLANO.md.

## 1) Tecnologias permitidas

### Permitidas (MVP)
- **PHP** (lado do servidor, sem framework).
- **MySQL / MariaDB** (banco de dados) — planejado para integração futura.
- **HTML5** (estrutura).
- **CSS3** (estilos).
- **JavaScript simples** (opcional, apenas quando necessário; sem framework).
- **XAMPP** (Apache + MySQL) para ambiente local.
- **SQL** (scripts em sql/ quando a fase de banco for iniciada).

### Evitar nesta fase (para manter simples)
- Frameworks PHP (Laravel, Symfony etc.) e CMS.
- Bibliotecas/front-end frameworks (React, Vue, Bootstrap obrigatório etc.), salvo pedido explícito.
- Dependências de build complexas (Node bundlers) sem necessidade real.
- ORMs pesados ou camadas de abstração desnecessárias.

> Se uma nova tecnologia parecer necessária, registrar o motivo antes de adotar.

## 2) Convenções do projeto

### Estrutura e nomes
- Usar a estrutura do projeto como referência (ver PLANO.md para estado atual/previsto).
- Nomes de arquivos em **minúsculas**, sem espaços (ex.: musicas.php, db.example.php).
- Uma responsabilidade por arquivo (ex.: header.php só para cabeçalho/menu).
- Páginas públicas em pages/; trechos reutilizáveis em includes/; estilos em ssets/css/; JS em ssets/js/.
- Assets locais de imagem em ssets/images/ (ou ssets/img/ se já existir no projeto); não duplicar assets sem necessidade.

### Estado atual (importante)
- Páginas públicas implementadas: index.php, pages/musicas.php, pages/artistas.php, pages/lancamentos.php, pages/eventos.php.
- Páginas pendentes: pages/musica.php (detalhe da música) e pages/artista.php (perfil do artista).
- O projeto **ainda não tem banco de dados integrado**; as páginas atuais usam dados fictícios em arrays PHP.
- Pastas/arquivos previstos para a fase de banco (ainda não criados): sql/, config/db.example.php, includes/db.php, .gitignore.

### PHP / HTML / CSS
- Indentação consistente (4 espaços ou o padrão já usado no arquivo; não misturar).
- Incluir header.php/ooter.php nas páginas para evitar duplicação.
- Usar htmlspecialchars(...) ao imprimir dados vindos de array/GET/banco/usuário.
- Usar **prepared statements** (PDO ou mysqli) para qualquer consulta com entrada do usuário quando o banco for integrado.
- Manter o código legível para iniciante: funções pequenas, nomes claros, comentários curtos quando necessário.
- Textos da interface em **português (pt-BR)**, coerentes com o produto.
- Preservar encoding UTF-8 (sem BOM) em arquivos texto.

### Banco de dados (quando for implementado)
- Nomes de tabelas/colunas em minúsculas e descritivos (ex.: rtistas, musica_id).
- Definir chaves primárias e estrangeiras no sql/schema.sql.
- Guardar alterações de estrutura no SQL (não só “feito no phpMyAdmin”).
- Usar charset utf8mb4.

### Git / mudanças
- Commits pequenos e descritivos (quando houver git).
- Não misturar refatoração grande com mudança funcional no mesmo commit.
- Não apagar arquivos existentes sem confirmar (ex.: PRODUCT.md, index.php).

## 3) Cuidados com segredos e dados sensíveis

- **Nunca** versionar senha real de banco, tokens ou chaves.
- includes/db.php deve conter credenciais locais e **não deve ser commitado** (quando criado).
- Manter config/db.example.php com placeholders (ex.: DB_PASS => '' ou 'SUA_SENHA_AQUI') quando a fase de banco for iniciada.
- Criar/garantir .gitignore incluindo (quando aplicável):
  - includes/db.php
  - arquivos de ambiente/segredos (ex.: .env se algum dia for usado)
  - arquivos temporários do SO/editor
- Não colar credenciais reais em issues, prints, logs ou exemplos.
- Ao compartilhar configuração, usar sempre valores fictícios.
- Links e conteúdos cadastrados devem apontar para fontes oficiais/identificáveis (respeitar direitos autorais; não hospedar áudio sem autorização).
- No estado atual (dados fictícios), links externos podem ser placeholders claramente identificados como exemplo.

## 4) Procedimento de testes (manual, MVP)

Como não há suíte automatizada nesta fase, usar este checklist manual.

### 4.1 Preparar ambiente
1. Iniciar **Apache** no XAMPP (MySQL será necessário quando houver integração com banco).
2. Confirmar que o projeto está em C:\xampp\htdocs\geek music.
3. Quando o banco for implementado: criar/importar sql/schema.sql e sql/seed.sql.
4. Quando o banco for implementado: copiar config/db.example.php para includes/db.php e configurar credenciais locais.

### 4.2 Smoke test (toda mudança)
- Abrir http://localhost/geek%20music/.
- A página carrega sem erro fatal de PHP.
- O menu navega para as páginas principais.
- O console do navegador (F12) não mostra erro 404 de CSS/JS/imagens essenciais.

### 4.3 Testes por funcionalidade
- **Catálogo (pages/musicas.php):** lista músicas com título, artista, gênero e obra relacionada; busca/filtros por GET funcionam; limpar filtros funciona; estado vazio aparece quando não há resultado; "Carregar mais" mantém filtros.
- **Pesquisa/filtros:** buscar por nome de música/artista/obra; testar filtros e combinação de parâmetros; limpar filtro volta ao estado inicial.
- **Detalhe da música (pages/musica.php)**: *pendente* (quando existir, validar id válido/inválido).
- **Artistas (pages/artistas.php):** lista abre; busca/filtro por estilo funcionam; cards exibem informações e badge de independente; links de perfil apontam para rtista.php?id=... (página ainda pendente).
- **Lançamentos/novos artistas (pages/lancamentos.php):** abas por 	ipo funcionam; busca/filtros funcionam; "Carregar mais" e estados vazios funcionam.
- **Eventos (pages/eventos.php):** busca, cidade, tipo (presencial/online) e ordenação funcionam; estado vazio funciona; links externos de exemplo/placeholder abrem em nova aba e estão identificados como placeholder.
- **Home/destaques:** seções renderizam e links internos/externos funcionam.
- **Links externos:** abrem em nova aba e usam el="noopener noreferrer".

### 4.4 Segurança básica (verificação rápida)
- Testar busca com caracteres especiais (' " < >) — não deve quebrar a página.
- Testar entrada como <script>alert(1)</script> em campos de busca — não deve executar.
- Confirmar que consultas com entrada do usuário usam prepared statements (quando houver banco).
- Confirmar que includes/db.php não está no git (git status) quando existir.

### 4.5 Antes de considerar uma tarefa pronta
- Executar o smoke test.
- Executar o teste da funcionalidade alterada.
- Verificar no mobile/viewport menor (layout não quebra).
- Registrar qualquer limitação conhecida no PR/nota da tarefa.
- Repassar os critérios de aceitação do MVP em PRODUCT.md (seção 8) quando a tarefa afetar o fluxo principal.