# AGENTS.md — Geek Music

Guia rápido para trabalhar neste projeto com segurança e consistência.
O produto está descrito em PRODUCT.md. O plano de execução está em PLANO.md.

## 1) Tecnologias permitidas

### Permitidas (MVP)
- **PHP** (lado do servidor, sem framework).
- **MySQL / MariaDB** (banco de dados) — integração futura, após a ETAPA 1 (interface de login/cadastro).
- **HTML5** (estrutura).
- **CSS3** (estilos).
- **JavaScript simples** (opcional, apenas quando necessário; sem framework).
- **XAMPP** (Apache + MySQL) para ambiente local.
- **SQL** (scripts em sql/ quando a fase de banco for iniciada - ETAPA 2).

### Evitar nesta fase (para manter simples)
- Frameworks PHP (Laravel, Symfony etc.) e CMS.
- Bibliotecas/front-end frameworks (React, Vue, Bootstrap obrigatório etc.), salvo pedido explícito.
- Dependências de build complexas (Node bundlers) sem necessidade real.
- ORMs pesados ou camadas de abstração desnecessárias.

> Se uma nova tecnologia parecer necessária, registrar o motivo antes de adotar.

## 2) Convenções do projeto

### Estrutura e nomes
- Usar a estrutura do projeto como referência (ver PLANO.md para estado atual/previsto e nova sequência).
- Nomes de arquivos em **minúsculas**, sem espaços (ex.: musicas.php, db.example.php).
- Uma responsabilidade por arquivo (ex.: header.php só para cabeçalho/menu).
- Páginas públicas em pages/; trechos reutilizáveis em includes/; estilos em assets/css/; JS em assets/js/.
- Assets locais de imagem em assets/images/ (ou assets/img/ se já existir no projeto); não duplicar assets sem necessidade.

### Estado atual (importante)
- Páginas públicas implementadas: index.php, pages/musicas.php, pages/artistas.php, pages/lancamentos.php, pages/eventos.php.
- Páginas pendentes do backlog público: pages/musica.php (detalhe da música) e pages/artista.php (perfil do artista).
- Próxima etapa (ETAPA 1): interface de pages/login.php e pages/cadastro.php — **sem autenticação real, sem banco, sem sessão, sem armazenamento de usuários**.
- Autenticação real depende da ETAPA 2 (banco de dados); não simular “usuário logado” como funcionalidade.
- Painel do artista e administração são etapas futuras (ETAPAS 3 e 4), fora do escopo atual.
- O projeto **ainda não tem banco de dados integrado**; as páginas atuais usam dados fictícios em arrays PHP.
- Pastas/arquivos previstos para a fase de banco (ainda não criados): sql/, config/db.example.php, includes/db.php, .gitignore.

### PHP / HTML / CSS
- Indentação consistente (4 espaços ou o padrão já usado no arquivo; não misturar).
- Incluir header.php/footer.php nas páginas para evitar duplicação.
- Usar htmlspecialchars(...) ao imprimir dados vindos de array/GET/banco/usuário.
- Usar **prepared statements** (PDO ou mysqli) para qualquer consulta com entrada do usuário **quando o banco for integrado (ETAPA 2)**.
- Senhas devem usar hash seguro (ex.: password_hash/password_verify) **somente na ETAPA 2**; nunca armazenar senha em texto puro.
- Sessões adequadas devem ser implementadas na ETAPA 2; na ETAPA 1, mensagens/formulários são apenas visuais/simulados.
- Manter o código legível para iniciante: funções pequenas, nomes claros, comentários curtos quando necessário.
- Textos da interface em **português (pt-BR)**, coerentes com o produto.
- Preservar encoding UTF-8 (sem BOM) em arquivos texto.

### Banco de dados (quando for implementado - ETAPA 2)
- Nomes de tabelas/colunas em minúsculas e descritivos (ex.: artistas, musica_id, usuario_id).
- Definir chaves primárias e estrangeiras no sql/schema.sql.
- Guardar alterações de estrutura no SQL (não só “feito no phpMyAdmin”).
- Usar charset utf8mb4.
- Criar tabela de usuários prevendo os dois tipos de conta documentados: **usuário comum** e **artista** (artista sujeito às regras de aprovação do PRODUCT.md).
- Não inventar permissões ou funcionalidades novas além das regras já documentadas.

### Git / mudanças
- Commits pequenos e descritivos (quando houver git).
- Não misturar refatoração grande com mudança funcional no mesmo commit.
- Não apagar arquivos existentes sem confirmar (ex.: PRODUCT.md, index.php).

## 3) Cuidados com segredos e dados sensíveis

- **Nunca** versionar senha real de banco, tokens ou chaves.
- includes/db.php deve conter credenciais locais e **não deve ser commitado** (quando criado na ETAPA 2).
- Manter config/db.example.php com placeholders (ex.: DB_PASS => '' ou 'SUA_SENHA_AQUI') quando a fase de banco for iniciada.
- Criar/garantir .gitignore incluindo (quando aplicável):
  - includes/db.php
  - arquivos de ambiente/segredos (ex.: .env se algum dia for usado)
  - arquivos temporários do SO/editor
- Não colar credenciais reais em issues, prints, logs ou exemplos.
- Ao compartilhar configuração, usar sempre valores fictícios.
- Links e conteúdos cadastrados devem apontar para fontes oficiais/identificáveis (respeitar direitos autorais; não hospedar áudio sem autorização).
- No estado atual (dados fictícios), links externos podem ser placeholders claramente identificados como exemplo.
- Em formulários de login/cadastro da ETAPA 1, não coletar nem enviar dados reais; usar apenas demonstração visual.

## 4) Procedimento de testes (manual, MVP)

Como não há suíte automatizada nesta fase, usar este checklist manual.

### 4.1 Preparar ambiente
1. Iniciar **Apache** no XAMPP (MySQL será necessário somente na ETAPA 2).
2. Confirmar que o projeto está em C:\xampp\htdocs\geek music.
3. Quando o banco for implementado (ETAPA 2): criar/importar sql/schema.sql e sql/seed.sql.
4. Quando o banco for implementado (ETAPA 2): copiar config/db.example.php para includes/db.php e configurar credenciais locais.

### 4.2 Smoke test (toda mudança)
- Abrir http://localhost/geek%20music/.
- A página carrega sem erro fatal de PHP.
- O menu navega para as páginas principais.
- O console do navegador (F12) não mostra erro 404 de CSS/JS/imagens essenciais.

### 4.3 Testes por funcionalidade
- **Catálogo (pages/musicas.php):** lista músicas com título, artista, gênero e obra relacionada; busca/filtros por GET funcionam; limpar filtros funciona; estado vazio aparece quando não há resultado; "Carregar mais" mantém filtros.
- **Pesquisa/filtros:** buscar por nome de música/artista/obra; testar filtros e combinação de parâmetros; limpar filtro volta ao estado inicial.
- **Detalhe da música (pages/musica.php)**: *pendente* (quando existir, validar id válido/inválido).
- **Artistas (pages/artistas.php):** lista abre; busca/filtro por estilo funcionam; cards exibem informações e badge de independente; links de perfil apontam para artista.php?id=... (página ainda pendente).
- **Lançamentos/novos artistas (pages/lancamentos.php):** abas por tipo funcionam; busca/filtros funcionam; "Carregar mais" e estados vazios funcionam.
- **Eventos (pages/eventos.php):** busca, cidade, tipo (presencial/online) e ordenação funcionam; estado vazio funciona; links externos de exemplo/placeholder abrem em nova aba e estão identificados como placeholder.
- **Home/destaques:** seções renderizam e links internos/externos funcionam.
- **Login/Cadastro (ETAPA 1, quando implementados):** validar layout responsivo, navegação entre telas, validação visual, mensagens de erro/sucesso simuladas; confirmar que **não** há autenticação real nem gravação de dados.
- **Links externos:** abrem em nova aba e usam rel="noopener noreferrer".

### 4.4 Segurança básica (verificação rápida)
- Testar busca com caracteres especiais (' " < >) — não deve quebrar a página.
- Testar entrada como <script>alert(1)</script> em campos de busca — não deve executar.
- Confirmar que consultas com entrada do usuário usam prepared statements (quando houver banco, ETAPA 2).
- Confirmar que includes/db.php não está no git (git status) quando existir.
- Em ETAPA 1, conferir que formulários não enviam dados sensíveis para lugar algum e não criam sessão.

### 4.5 Antes de considerar uma tarefa pronta
- Executar o smoke test.
- Executar o teste da funcionalidade alterada.
- Verificar no mobile/viewport menor (layout não quebra totalmente).
- Registrar qualquer limitação conhecida no PR/nota da tarefa.
- Repassar os critérios de aceitação do MVP em PRODUCT.md (seção 8) quando a tarefa afetar o fluxo principal.
- Respeitar a etapa atual: se a tarefa for ETAPA 1, não avançar para autenticação/banco/perfil artista/admin.