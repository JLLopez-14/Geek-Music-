# AGENTS.md — Geek Music

Guia rápido para trabalhar neste projeto com segurança e consistência.
O produto está descrito em PRODUCT.md; o plano técnico está em PLANO.md e a evolução de pré-lançamento em ROADMAP.md.

## 1) Tecnologias permitidas

### Permitidas (estado atual)

- **PHP** (lado do servidor, sem framework).
- **MySQL / MariaDB** (banco de dados) — integrado em cadastro, login, autenticação, Minha Conta e consultas públicas de conteúdo (somente leitura).
- **PDO** com prepared statements para acesso ao banco.
- **HTML5** (estrutura).
- **CSS3** (estilos próprios, responsivos).
- **JavaScript simples** (opcional, apenas quando necessário; sem framework).
- **FlyonUI por CDN** — biblioteca visual já adotada para componentes/abas; evitar trocar ou adicionar outra sem necessidade real.
- **XAMPP** (Apache + MySQL) para ambiente local.
- **SQL** (scripts em `sql/`).

### Evitar (para manter simples)

- Frameworks PHP (Laravel, Symfony etc.) e CMS.
- Outros frameworks front-end (React, Vue etc.) ou dependências de build complexas sem pedido explícito.
- ORMs pesados ou camadas de abstração desnecessárias.

> Se uma nova tecnologia parecer necessária, registrar o motivo antes de adotar.

## 2) Convenções do projeto

### Estrutura e nomes

- Usar a estrutura do projeto como referência (ver PLANO.md para o estado atual).
- Nomes de arquivos em **minúsculas**, sem espaços (ex.: `musicas.php`, `database.example.php`).
- Uma responsabilidade por arquivo (ex.: `header.php` só para cabeçalho/menu).
- Páginas públicas em `pages/`; trechos reutilizáveis em `includes/`; estilos em `assets/css/`; JS em `assets/js/`.
- Assets locais de imagem em `assets/images/`; não duplicar assets sem necessidade.
- Configuração versionável em `config/database.example.php`; configuração real local em `config/database.local.php`, ignorada pelo Git.

### Estado atual (importante)

- **Páginas públicas integradas ao banco (somente leitura):** Home, catálogo/detalhe de músicas, diretório/perfil de artistas e lançamentos/novos artistas. Cada seção escolhe banco ou fallback demonstrativo independentemente, somente por ausência de conteúdo público elegível.
- `pages/dados-musicas.php` e `pages/dados-artistas.php` são as fontes canônicas do fallback; links demonstrativos usam `origem=demo` para preservar a origem e os relacionamentos/IDs.
- `pages/eventos.php` e eventos da Home continuam demonstrativos; não existe tabela de eventos no schema.
- **Direção aprovada:** beta fechado com artistas convidados; convites individuais estão implementados. Dados demonstrativos somente no desenvolvimento, publicação por artistas aprovados/moderação administrativa e eventos manuais ainda exigem outras etapas.
- O código atual ainda pode exibir fallback demonstrativo em qualquer ambiente. A separação desenvolvimento/produção é requisito planejado, não presumir que já existe.
- Cadastro público permanece presente no código acadêmico, mas sua disponibilização pública está aprovada somente depois dos requisitos essenciais de segurança e privacidade.
- **Implementadas com banco de dados:** `pages/cadastro.php`, `pages/login.php`, `pages/logout.php`, `pages/minha-conta.php`, `pages/admin/index.php` e `pages/admin/convites-artista.php` (gestão de convites protegida por perfil).
- Convites individuais para artistas estão implementados: e-mail vinculado, validade de sete dias, uso único, resgate explícito por POST/CSRF e conversão transacional. Convite não concede aprovação ou publicação.
- Verificação de e-mail implementada para cadastro e Minha Conta: token hashado de uso único, validade de 24 horas e reenvio com rotação. **Login continua permitido antes da confirmação**, conforme escopo da Missão 03.4.1.
- O transporte de e-mail disponível nesta missão é simulado e só grava mensagens fora da raiz pública quando `GEEK_MUSIC_ENV=development`; não existe envio real configurado.
- Convites individuais para artistas estão implementados. `sql/migrations/20261230_002_artist_invitations.sql` foi aplicada ao `geek_music` local após backup/restauração validados; outros ambientes exigem seu próprio procedimento autorizado de backup/migração.
- `pages/minha-conta.php` é um dashboard de consulta com dados reais: separa usuário comum/artista e exibe perfil, gêneros, links, solicitação de aprovação e músicas próprias do artista.
- Edição estética de perfil está desabilitada (P2); publicação/gerenciamento de músicas e fluxo de aprovação/moderação aprovados ainda não estão implementados (P0 para o beta).
- Correção/retificação e exclusão de dados pessoais e atendimento aos direitos dos titulares são P0 antes da abertura do cadastro público; procedimentos dependem de aprovação e revisão jurídica.
- Painel admin (`pages/admin/index.php`) é visão geral **somente leitura**; `pages/admin/convites-artista.php` gerencia convites. Aprovação, moderação, publicação e edição/exclusão de usuários ainda não estão implementadas.
- Favoritos e configurações não essenciais aparecem como “Em breve” (P2); não há player interno, nem contagem de reproduções/ranking automático.
- A integração pública é somente leitura: músicas exigem publicação, artista aprovado e conta ativa; artistas exigem aprovação e conta ativa. Falha de conexão/SQL não deve acionar fallback.
- Os critérios aprovados de artista permanecem cumulativos: uma música com pelo menos 10.000 visualizações e canal do YouTube com pelo menos 5.000 inscritos; músicas produzidas com IA não são aceitas. Não acrescentar critérios sem aprovação.
- Não há `sql/seed.sql` neste momento.
- O tema visual é preto/vermelho/branco, com CSS próprio responsivo e FlyonUI por CDN.

### PHP / HTML / CSS

- Indentação consistente (4 espaços ou o padrão já usado no arquivo; não misturar).
- Incluir `header.php`/`footer.php` nas páginas para evitar duplicação.
- Usar `htmlspecialchars(...)` ao imprimir dados vindos de array, GET, POST, banco ou sessão.
- Usar **prepared statements** em qualquer consulta com entrada do usuário.
- Senhas devem usar `password_hash()`/`password_verify()`; nunca armazenar senha em texto puro.
- Sessões e tokens CSRF são reais; usar os helpers de `includes/auth.php` em vez de recriá-los:
  - `geek_music_session_start()`
  - `geek_music_csrf_token()`
  - `geek_music_csrf_validate()`
  - `geek_music_csrf_rotate()`
  - `geek_music_require_active_account()` para áreas protegidas que consultam banco.
  - `geek_music_require_admin()` para rotas administrativas (revalida conta ativa no banco e exige perfil admin).
  - `geek_music_require_authenticated()` / `geek_music_is_admin_user()` como helpers de apoio.
- Logout deve continuar aceitando apenas POST com CSRF válido.
- Manter o código legível para iniciante: funções pequenas, nomes claros, comentários curtos quando necessários.
- Textos da interface em **português (pt-BR)**, coerentes com o produto.
- Preservar encoding UTF-8 (sem BOM).

### Banco de dados

- Schema em `sql/schema.sql`; charset `utf8mb4`.
- Nomes de tabelas/colunas em minúsculas e descritivos (ex.: `artistas`, `musica_id`, `usuario_id`).
- Chaves primárias e estrangeiras definidas no schema.
- Guardar alterações de estrutura no SQL, não apenas no phpMyAdmin.
- Tabela de usuários prevê `comum`, `artista` e `admin`; **não existe cadastro público de admin**. O admin padrão local é criado de forma idempotente por `scripts/create_admin_user.php` (senha via variável de ambiente, apenas hash no banco, sem credencial hardcoded). O controle de acesso protege o painel e a área de convites.
- Perfil de artista começa com `status_aprovacao = nao_solicitado` e não concede publicação automática.
- Regras de aprovação: uma música com 10 mil visualizações **e** canal no YouTube com 5 mil inscritos, simultaneamente.
- Músicas produzidas com IA não são aceitas.
- Não inventar permissões ou funcionalidades além das regras documentadas.

### Git / mudanças

- Commits pequenos e descritivos (quando houver git).
- Não misturar refatoração grande com mudança funcional no mesmo commit.
- Não apagar arquivos existentes sem confirmar (ex.: `PRODUCT.md`, `index.php`).
- Não versionar `config/database.local.php` nem credenciais reais.
- Não versionar senha de admin em script/docs; seguir `scripts/README-admin.md` para criação local.

## 3) Cuidados com segredos e dados sensíveis

- **Nunca** versionar senha real de banco, tokens ou chaves.
- `config/database.local.php` contém credenciais locais e **não deve ser commitado**.
- Manter `config/database.example.php` com placeholders (ex.: senha vazia ou `SUA_SENHA_AQUI`).
- `.gitignore` protege `config/database.local.php`, `config/database.local.php.*`, `.env*`, `vendor/` e arquivos temporários do SO/editor.
- Não colar credenciais reais em issues, prints, logs ou exemplos.
- Ao compartilhar configuração, usar sempre valores fictícios.
- Links e conteúdos cadastrados devem apontar para fontes oficiais/identificáveis e respeitar direitos autorais.
- Nos dados fictícios atuais, links externos podem ser placeholders claramente identificados como exemplo.
- Formulários de cadastro/login coletam dados reais de demonstração local; não expor senhas nem dados de usuários em logs, telas de erro ou documentação.

## 4) Procedimento de testes (manual, MVP)

Como não há suíte automatizada nesta fase, usar este checklist manual.

### 4.1 Preparar ambiente

1. Iniciar **Apache** e **MySQL** no XAMPP.
2. Confirmar que o projeto está em `C:\xampp\htdocs\geek music`.
3. Criar/importar `sql/schema.sql` no banco `geek_music` (ou ajustar a configuração local).
4. Copiar `config/database.example.php` para `config/database.local.php` e ajustar as credenciais locais quando necessário.
5. Confirmar que `config/database.local.php` continua ignorado pelo Git.

### 4.2 Smoke test (toda mudança)

- Abrir `http://localhost/geek%20music/`.
- A página carrega sem erro fatal de PHP.
- O menu navega para as páginas principais.
- O console do navegador (F12) não mostra erro 404 de CSS/JS/imagens essenciais.
- O header mostra "Entrar" para visitante e "Minha conta" para usuário autenticado; admin autenticado também vê atalho para o painel admin (a proteção real é no servidor).

### 4.3 Testes por funcionalidade

- **Catálogo (`pages/musicas.php`):** busca, filtros combinados, limpar filtros, estado vazio e “Carregar mais” mantendo parâmetros.
- **Fallback público:** banco vazio por tipo mostra somente o fallback correspondente; busca sem resultados e falha de banco não trocam para dados demonstrativos.
- **Ambientes (quando implementado):** confirmar que o fallback só é visível em desenvolvimento e que produção não expõe registros demonstrativos.
- **Detalhe da música (`pages/musica.php`):** id válido abre a música; id ausente/inválido mostra estado amigável.
- **Artistas (`pages/artistas.php`):** lista abre; busca/filtro por estilo; badge de independente; links para `artista.php?id=...`.
- **Perfil do artista (`pages/artista.php`):** id válido mostra dados e músicas; id inválido mostra estado amigável.
- **Lançamentos (`pages/lancamentos.php`):** abas, busca/filtros, “Carregar mais”, estados vazios e links de detalhe coerentes com o catálogo.
- **Eventos (`pages/eventos.php`):** busca, cidade, tipo, ordenação, estado vazio e links de exemplo identificados.
- **Cadastro (`pages/cadastro.php`):** criar conta comum e de artista; mensagem orienta a entrar pelo login; login automático não acontece.
- **Login (`pages/login.php`):** entrar com conta ativa; conta bloqueada/excluída não entra; usuário já autenticado é redirecionado para Minha Conta (comum/artista) ou para `pages/admin/index.php` (admin).
- **Verificação de e-mail:** cadastro gera mensagem simulada em desenvolvimento; abrir o link, confirmar por POST/CSRF, rejeitar token expirado/reutilizado e testar reenvio. Conta não verificada ainda consegue fazer login.
- Confirmar no navegador que `pages/verificar-email.php` não carrega JavaScript de terceiros, remove o fragmento e não persiste o token no armazenamento do navegador.
- **Convites de artista:** testar em banco isolado admin/CSRF, unicidade de convite ativo, expiração/revogação/reemissão, resgate após login e e-mail correspondente verificado, conversão/perfil e rollback. Fazer backup/restauração e obter autorização antes de migrar qualquer outro ambiente.
- **Minha Conta (`pages/minha-conta.php`):** dados reais por tipo de conta; perfil/gêneros/links/solicitação/músicas do artista; ações desabilitadas; logout por POST.
- **Logout (pages/logout.php):** GET não encerra sessão; POST sem CSRF é recusado; POST válido retorna a login.php?logout=1.
- **Admin (pages/admin/index.php):** visitante/sem sessão é redirecionado para login; comum/artista autenticado recebe 403 e é redirecionado para Minha Conta; admin ativo vê painel somente leitura com contagens reais.
- **Convites (`pages/admin/convites-artista.php`, `pages/convite-artista.php`):** testar criação/revogação/reemissão, concorrência por e-mail, token apenas em hash, resgate após login e e-mail verificado, perfil reutilizado e rollback.
- **Links externos:** abrem em nova aba e usam `rel="noopener noreferrer"`.

### 4.4 Segurança básica (verificação rápida)

- Testar busca com caracteres especiais (`' " < >`) — não deve quebrar a página.
- Testar entrada como `<script>alert(1)</script>` em campos de busca — não deve executar.
- Confirmar que consultas com entrada do usuário usam prepared statements.
- Confirmar que `config/database.local.php` não aparece em `git status`.
- Testar CSRF inválido e reutilização de token em login/cadastro/logout.
- Testar token de verificação inválido, expirado, reutilizado, reenvio e rate limits usando somente banco isolado.
- Confirmar que nenhuma senha aparece em HTML, sessão, logs ou mensagens.
- Para trabalho de pré-lançamento, consultar `ROADMAP.md`; manter segurança e privacidade em todas as etapas e não iniciar serviços pagos antes do marco aprovado.
- Para o simulador local, configure `GEEK_MUSIC_ENV=development`, `GEEK_MUSIC_BASE_URL`, `GEEK_MUSIC_EMAIL_RATE_LIMIT_KEY` e, opcionalmente, `GEEK_MUSIC_DEV_MAIL_DIR`; não usar transportes reais nos testes desta missão.

### 4.5 Antes de considerar uma tarefa pronta

- Executar o smoke test.
- Executar o teste da funcionalidade alterada.
- Verificar no mobile/viewport menor (layout não quebra totalmente).
- Registrar qualquer limitação conhecida na PR/nota da tarefa.
- Repassar os critérios de aceitação em PRODUCT.md quando a tarefa afetar o fluxo principal.
- Não descrever como pronta uma ação que ainda está desabilitada ou apenas planejada.
- Não expor credenciais do admin padrão em páginas públicas ou arquivos versionados.
