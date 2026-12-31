# DESIGN.md - Geek Music

Guia visual e de interface do Geek Music, alinhado ao que está **implementado no código atual**.
Base: `index.php`, `includes/header.php`, `includes/footer.php`, `pages/musicas.php`, `pages/musica.php`, `pages/artistas.php`, `pages/artista.php`, `pages/lancamentos.php`, `pages/eventos.php`, `pages/cadastro.php`, `pages/login.php`, `pages/logout.php`, `pages/minha-conta.php`, `assets/css/style.css`, `assets/js/main.js`, `PRODUCT.md`, `NAVEGACAO.md` e `wireframes.html`.

**Escopo:** identidade visual, componentes e padrões de interação das telas existentes. Funcionalidades futuras são descritas apenas como regra/intenção, nunca como implementado. **Legenda:** Implementado (existe e funciona), Parcial (consulta/exibição existem, ações pendentes), Futuro (regra documentada, sem implementação).

**Última atualização:** 23/12/2026 - documentação sincronizada com a integração pública somente leitura e o fallback demonstrativo por seção.

---

## 1. Princípios de design (aplicados)

1. **Música em primeiro lugar** - capa/título/artista/evento são o foco; CTAs apoiam descoberta e acesso a links externos (oficiais ou placeholders identificados).
2. **Identidade preto/vermelho/branco** - preto/cinza escuro como base, vermelho como ação/destaque, branco para leitura/contraste.
3. **Curadoria visível** - blocos da Home usam dados públicos do banco por tipo quando disponíveis e preservam a curadoria demonstrativa como fallback independente por seção.
4. **Clareza antes de efeito** - animações discretas; transições curtas; sem autoplay.
5. **Mobile-first / responsivo** - layout funciona de 360px até desktop largo.
6. **Consistência** - páginas reutilizam header/footer e os mesmos tokens/componentes.
7. **Segurança visível** - formulários protegidos por CSRF e sessão real; erros não expõem detalhes técnicos nem senhas.

---

## 2. Identidade visual

### 2.1 Cores (tokens implementados em `:root`)

| Token | Valor | Uso |
|---|---|---|
| `--bg` | `#080808` | Fundo da página |
| `--surface` | `#121212` | Superfície/cards |
| `--surface-2` | `#1c1c1c` | Superfície elevada/hover |
| `--surface-3` | `#262626` | Estados/apoio |
| `--border` | `#2e2e2e` | Bordas e divisores |
| `--text` | `#ffffff` | Texto principal |
| `--text-muted` | `#b3b3b3` | Texto secundário |
| `--primary` | `#d90429` | Cor de marca/CTA primário |
| `--primary-hover` | `#ef233c` | Hover/ativo do primário |
| `--on-primary` | `#ffffff` | Texto sobre primário |
| `--accent` | `#ff6b7a` | Acento técnico |
| `--focus` | `#ff6b7a` | Foco visível |
| `--overlay` | `rgba(0, 0, 0, 0.82)` | Overlay |

Tokens de apoio também usados: `--shadow-1`, `--shadow-2`, `--glow-primary`, `--radius-*`, `--space-*`, `--container: 1120px`, `--transition: 160ms ease-out`.

### 2.2 Tipografia

- Família: `system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif`.
- Base: 16px, `line-height: 1.6`.
- Títulos de seção/página: peso forte (800), sem serif.
- `eyebrow`: pequeno, uppercase, vermelho (`--primary`), usado em hero da Home, páginas internas e painel da conta.

### 2.3 Logo

- **Asset oficial:** `assets/images/logo-geek-music.webp` (uso obrigatório no header e no rodapé).
- **Header:** logo + wordmark Geek (branco) + Music (vermelho). Logo dimensionada por CSS (`.brand-logo`) sem aumentar a altura do header.
- **Rodapé:** mesma logo oficial (`.footer-brand-logo`) + wordmark Geek Music.
- O asset original não deve ser substituído por recriação CSS/SVG.

### 2.4 Iconografia e imagens

- Ícones: SVG inline simples (busca, setas, menu, calendário, local, externo, conta etc.), `currentColor`/traço leve.
- Imagens: capas/fotos/banners com `object-fit: cover`; cantos arredondados conforme componente.
- Fallbacks visuais implementados para imagem ausente/quebrada (`data-image-frame`, `data-image-fallback`) em detalhe, perfil e Minha Conta.
- Estado atual usa imagens externas (Unsplash) e links de exemplo; isso é conteúdo fictício/placeholder de protótipo. Links externos usam `target="_blank"` e `rel="noopener noreferrer"`.

---

## 3. Layout global (reutilizado em todas as páginas)

### 3.1 Header (`includes/header.php`)

- Sticky, fundo escuro com blur (`backdrop-filter`), borda inferior.
- Conteúdo: marca (logo + texto), menu principal, busca (desktop), botão de conta e botão hambúrguer (mobile).
- Menu: Início, Músicas, Artistas, Lançamentos, Eventos. Link ativo usa classe `is-active` e `aria-current="page"`.
- Busca global (header e versão mobile): GET para `pages/musicas.php?q=...`, label acessível “Buscar música, artista ou obra”, `minlength=2`, `maxlength=60`.
- Estado da conta: botão `.account-button` com ícone de usuário. Visitante vai para `pages/login.php` com `aria-label="Entrar na conta"`; usuário autenticado vai para `pages/minha-conta.php` com `aria-label="Minha conta"`. O header não exibe nome/foto nem botão de logout.
- Mobile: hambúrguer abre/fecha navegação; busca aparece em bloco mobile (`.mobile-search`).
- FlyonUI é carregado por CDN; o CSS próprio fica em `assets/css/style.css`.

### 3.2 Rodapé (`includes/footer.php`)

- Bloco de marca: logo oficial + Geek Music + tagline/descrição.
- Navegação do rodapé com links para as cinco páginas públicas.
- Bloco de avisos: divulgação de terceiros/sem venda de ingressos; sem hospedagem de áudio sem autorização; links para plataformas oficiais.
- Linha inferior com copyright e nota.

### 3.3 Padrão de página interna

- **Breadcrumb:** Início / Página atual (`.breadcrumb`).
- **Hero de página:** `.page-hero` com eyebrow, título (`.page-title`) e descrição (`.page-description`).
- **Container:** largura máxima `--container` com padding lateral responsivo.
- Páginas de detalhe e perfil adicionam `.music-detail-section` / `.artist-profile-section` abaixo do hero.

---

## 4. Padrões de interação e componentes

### 4.1 Botões e links

- `.btn-geek` base (altura mínima 44px, foco visível).
- Primário: `.btn-primary-geek` (vermelho sólido); secundário: `.btn-secondary-geek` (borda/superfície escura); menor: `.btn-sm-geek`.
- Links de seção: `.section-link` (texto + seta).
- Links externos: ícone de saída + `target="_blank"` + `rel="noopener noreferrer"` + aviso `sr-only` quando aplicável.
- Botões desabilitados em Minha Conta usam `disabled` e `aria-disabled="true"`, com texto “(em breve)” e `title` explicativo.

### 4.2 Filtros, busca e estados (padrão das páginas internas)

- Painel `.filters-panel` + formulário `.filters-form`.
- Campos: `.filter-group`, `.filter-label`, `.filter-input`, `.filter-select`.
- Ações: botão **Filtrar** (submit GET) e link **Limpar** (remove/ajusta filtros da página).
- Chips de filtros ativos: `.active-filters` / `.filter-chip`.
- Contagem de resultados com `aria-live="polite"` (ex.: “Mostrando X de Y...”).
- Estado vazio: `.empty-state` com título, texto e ações (limpar filtros / voltar).
- **Carregar mais:** `.load-more-wrap` incrementa `mostrar` via query string. Não há paginação numerada.

### 4.3 Cards e badges

- **Card mídia base:** `.card-media` (capa, corpo, título, meta).
- **Card artista (Home):** `.card-artist` circular.
- **Card artista (diretório):** `.artist-directory-card` com foto, nome, estilo, descrição e CTA “Ver perfil”; badge `.badge-indie` para independentes.
- **Card lançamento/música:** capa, tipo/data (quando houver), título, artista, obra/gênero, ação externa “Ouvir” e link “Detalhes”.
- **Card evento (Home):** badge de data, título, atração, local/hora, ação externa.
- **Card evento (página Eventos):** imagem/banner, badge de data, tipo (Presencial/Online), status (Próximo evento/Evento passado), local/cidade, descrição e botão de informação/ingresso (placeholder identificado).
- **Badges:** `.badge-style`, `.badge-anime`, `.badge-game`, `.badge-muted`, `.badge-indie`, labels de evento e badges `.gm-badge` da conta.

---

## 5. Padrões por página

### 5.1 Home (`index.php`) — Implementada

- Carrossel de destaques (`data-carousel`) com prev/next, indicadores, swipe/scroll e status acessível; sem autoplay.
- Seções em ordem fixa: Recomendações (rail de cards), Artistas em destaque (rail circular), Músicas populares (lista numerada), Lançamentos recentes (grid), Shows e eventos (grid).
- CTAs para páginas internas e links externos com aviso de nova aba.
- Recomendações/populares usam músicas públicas do banco; artistas em destaque usam artistas públicos; carrossel e lançamentos recentes usam músicas públicas com data. Cada bloco usa seus dados demonstrativos canônicos quando não há conteúdo elegível daquele tipo.
- Eventos continuam demonstrativos porque não há tabela correspondente no schema. Falhas de conexão exibem aviso genérico e não ativam o fallback das seções integradas.
- Direção aprovada: conteúdo demonstrativo não deve aparecer no ambiente público. O código atual ainda não separa ambientes; a regra depende da etapa descrita em `ROADMAP.md`.

### 5.2 Catálogo de Músicas (`pages/musicas.php`) — Implementada

- Filtros GET: `q` (texto), `estilo`, `anime`, `jogo`, `mostrar`.
- Busca normaliza acentos/maiúsculas; filtros são combinados e preservados na URL.
- Grid de cards com capa, título, artista, badges de gênero/obra, “Ouvir” (externo) e “Detalhes”.
- “Carregar mais músicas” quando há mais resultados; estado vazio com limpar filtros/voltar.
- Fonte: consultas somente leitura ao banco quando há músicas públicas elegíveis; caso contrário, fallback de `pages/dados-musicas.php` (14 músicas demonstrativas). Busca vazia não troca a fonte.

### 5.3 Detalhe da Música (`pages/musica.php?id=...`) — Implementada

- Breadcrumb + `.music-detail-layout`: capa em `.music-cover-frame`, painel em `.music-detail-panel`.
- Título, artista com link ao perfil, badges de gênero/obra, `.music-facts`, descrição e `.music-actions`.
- Ação “Ouvir música” é um único link externo; quando não há link de ouvir, o botão não aparece.
- Cartão `.music-artist-card` com avatar, nome e bio, levando ao perfil do artista.
- ID ausente/inválido/inexistente mostra estado amigável na própria página, sem redirect e sem status HTTP 404.
- `origem=demo` validado no servidor seleciona os dados demonstrativos mesmo em caso de colisão de ID; links reais não recebem esse parâmetro.

### 5.4 Diretório de Artistas (`pages/artistas.php`) — Implementada

- Filtros GET: `q` (nome/estilo/descrição), `estilo`, `mostrar`.
- Bloco textual de apoio ao destaque de artistas independentes.
- Grid de artistas com badge “Independente” quando aplicável e CTA “Ver perfil”.
- “Carregar mais artistas” e estado vazio. Usa artistas aprovados e contas ativas do banco; sem artistas públicos, usa `pages/dados-artistas.php` (10 artistas demonstrativos).

### 5.5 Perfil do Artista (`pages/artista.php?id=...`) — Implementada

- Breadcrumb + `.artist-profile-layout`: foto em `.artist-profile-photo`, painel em `.artist-profile-panel`.
- Nome, estilo, badge “Artista independente”, biografia, gêneros, obras e links oficiais externos.
- Seção `.artist-profile-music` com as músicas vinculadas por nome e contagem dinâmica.
- Estado para artista sem músicas; ID inválido/inexistente mostra “Artista não encontrado” na própria página.
- Perfis e músicas relacionadas respeitam a origem real/demonstrativa; IDs demo vêm das fontes canônicas e os links demo usam `origem=demo`.
- Não há seção “Outros artistas”.

### 5.6 Lançamentos e Novos Artistas (`pages/lancamentos.php`) — Implementada

- Abas por GET `tipo=lancamentos|novos`, com papéis `tablist`/`tab` e estado refletido na URL.
- Filtros GET: `q`, `genero`, `obra`, `mostrar`.
- Aba Lançamentos: banco quando há músicas públicas com data; caso contrário, fallback de `pages/dados-musicas.php`. Cards preservam IDs canônicos.
- Aba Novos artistas: banco quando há artistas aprovados e contas ativas; caso contrário, fallback de `pages/dados-artistas.php`, com independentes primeiro.
- “Carregar mais” por aba e estados vazios específicos.

### 5.7 Eventos (`pages/eventos.php`) — Implementada

- Filtros GET: `q`, `cidade`, `tipo` (`presencial|online`), `ordem` (`proximos|recentes`).
- Destaques: até 2 eventos futuros em “Eventos em evidência”, respeitando filtros.
- Lista/agenda: cards com imagem, data, hora, tipo, local/cidade/UF, descrição e ação externa.
- Eventos passados recebem selo e ficam ao final na ordem padrão; não são ocultos.
- Links de informação/ingresso são `example.com`, identificados como exemplo/placeholder.
- Sem paginação “carregar mais”; estado vazio com limpar filtros.

### 5.8 Cadastro (`pages/cadastro.php`) — Implementada

- Reutiliza header/footer; conteúdo central em `.auth-section` com `.auth-card`, `.auth-card-header`, `.auth-form`.
- Campos em `.auth-field`: e-mail, nome, nascimento, “Você é artista?” (`.auth-choice-options`), senha e confirmação.
- Inputs com `.auth-input`, labels `.auth-label`, dicas `.auth-hint`, erros por campo `.auth-field-error` e mensagem geral `.auth-message--info|--erro`.
- Botão de alternar visibilidade da senha (`.auth-password-toggle`) é progressivamente exibido pelo JS quando disponível.
- O formulário é real: CSRF, validação no servidor, `password_hash()` e banco. Não faz login automático; a mensagem orienta a entrar pelo login.
- A opção de artista cria perfil com `status_aprovacao = nao_solicitado`. Cadastro sem convite continua permitido, mas sem convite utilizado não há elegibilidade para solicitar aprovação no beta.

### 5.9 Login (`pages/login.php`) — Implementada

- Mesmo padrão `.auth-section`/`.auth-card` do cadastro, com e-mail e senha.
- Mensagens: sucesso (`?cadastro=1`), logout (`?logout=1`) e erro de autenticação, todas com `.auth-message` e `role`/`aria-live` adequados.
- Texto “Recuperação de senha em breve” é estático, sem link/fluxo ativo.
- Link “Cadastre-se” leva a `pages/cadastro.php`. Usuário já autenticado é redirecionado por perfil: admin -> `pages/admin/index.php`; comum/artista -> `pages/minha-conta.php`.

### 5.10 Logout (`pages/logout.php`) — Implementada

- Não há tela própria: é um POST com CSRF a partir do botão “Sair da conta” em Minha Conta.
- GET não encerra sessão; token inválido responde 403; sucesso retorna a `pages/login.php?logout=1`.

### 5.11 Minha Conta (`pages/minha-conta.php`) — Implementada com ações parciais

- `.account-dashboard` com layout em duas colunas: `.gm-account-sidebar` e `.gm-account-main`.
- Sidebar: resumo com avatar/fallback, nome, estilo, e-mail, badges de tipo/status, links externos e formulário `.account-logout-form`.
- Painel: `.gm-tabs-nav` com abas por tipo de conta. Usuário comum vê “Visão geral” e “Dados da conta”; artista vê “Perfil do artista”, “Minhas músicas”, “Aprovação” e “Dados da conta”.
- Cartões de perfil: `.gm-artist-profile-grid`, `.gm-definitions`, `.gm-badge-list`, `.gm-links-list`.
- Músicas do artista: `.gm-music-list` com capa/fallback, título, badge de publicação, gênero, obra e data; ações Editar/Excluir desabilitadas.
- Aprovação: badge de status, critérios cumulativos (10 mil visualizações **e** 5 mil inscritos), links/resposta quando registrados e avisos `.gm-alert`. Envio de solicitação está desabilitado.
- Favoritos e Configurações aparecem como “Em breve”.
- Mesmo perfil aprovado não publica músicas nesta etapa; botões “Editar perfil (em breve)” e “Adicionar música (em breve)” permanecem desabilitados.

### 5.12 Verificação de e-mail (`pages/verificar-email.php`) — Implementada para desenvolvimento

- Usa formulário de confirmação por POST/CSRF; o acesso GET ao link não consome o token.
- Token hashado, de uso único e validade de 24 horas; reenvio invalida o anterior.
- Minha Conta apresenta o estado e um controle de reenvio.
- O transporte grava mensagens em arquivo fora da raiz pública somente no ambiente `development`; não há envio real. A verificação não bloqueia login nesta missão.
- A página não carrega o JavaScript FlyonUI externo. CSP permite scripts somente da própria origem; um script local no `<head>` remove fragmento e query antes de preencher o campo POST em memória.
- `Referrer-Policy: no-referrer` e `Cache-Control: no-store, private` são definidos na resposta. O token não é gravado em `localStorage` ou `sessionStorage`.

---

### 5.13 Painel admin (`pages/admin/index.php`) — Implementada (somente leitura)

- Página protegida por `geek_music_require_admin()` (sessão + conta ativa no banco + perfil admin).
- Layout `.admin-shell` com hero (`.admin-hero`), barra de ações (Minha Conta + logout POST/CSRF), grid de cards de resumo (`.admin-summary-grid`) e bloco de observações.
- Cards reais via PDO/prepared-safe counts: usuários (`usuarios`), artistas (`perfis_artistas`), músicas (`musicas`).
- Eventos: card/status “Indisponível” + nota explicando ausência de tabela de eventos no schema atual (eventos públicos são fictícios).
- Sem botões/ações de CRUD, aprovação, publicação, moderação ou edição. Visual dark red/black/white alinhado ao `DESIGN.md` e FlyonUI 2.4.1.
- Responsivo: grid 4/2/1 colunas; ações e hero empilham em 360px.

### 5.14 Administração de convites (`pages/admin/convites-artista.php`)

- Área adicional ao painel somente leitura, protegida por `geek_music_require_admin()` e POST/CSRF em criação e revogação.
- Formulário associa convite a um e-mail; listagem paginada mostra destinatário, responsável, datas e estados Ativo/Utilizado/Expirado/Revogado.
- Link recém-gerado aparece uma única vez na resposta, com botão de cópia local. Nenhum token puro é salvo para reconsulta.
- Simulador opcional só registra mensagem em desenvolvimento; fora desse ambiente, o admin ainda pode copiar e entregar o link manualmente.
- A área usa CSP com scripts locais somente e `Cache-Control: no-store`; não carrega JavaScript FlyonUI externo enquanto o link secreto está visível.

### 5.15 Resgate de convite (`pages/convite-artista.php`)

- Link usa fragmento `#token=...`; GET não altera o convite. Script local remove fragmento/query e transfere o token apenas por POST/CSRF para preparar contexto.
- A sessão guarda somente o hash do token por até 30 minutos, permitindo login e verificação de e-mail antes da confirmação explícita.
- Resgate exige conta ativa, e-mail verificado correspondente e confirmação POST/CSRF; token é consumido uma única vez.
- Conversão de conta comum, criação/reuso do perfil e consumo ocorrem na mesma transação. Perfil novo fica `nao_solicitado`; estado existente nunca é sobrescrito.
- Após conversão, o ID da sessão é regenerado e o tipo autenticado é atualizado; o contexto armazena somente o hash por até 30 minutos.
- CSP permite scripts somente da origem local; `Referrer-Policy: no-referrer` e `Cache-Control: no-store, private` protegem a página.

### Pendência técnica observada — FlyonUI na Home

- No navegador, `flyonui.js` 2.4.1 reportou três `TypeError` na linha 89 (`parentElement` e `classList` nulos).
- O erro já era reproduzido antes do isolamento da página de confirmação e vem do script CDN; a Home continua carregando FlyonUI.
- O carrossel local da Home avançou normalmente no teste. Investigar o impacto nos componentes FlyonUI separadamente; nenhuma correção foi feita nesta missão.

## 6. Responsividade (implementado)

- Breakpoints principais usados no CSS: 560px, 700px, 900px, 980px, 1100px (além de ajustes específicos de componentes).
- Mobile: menu hambúrguer, busca mobile, grids em 1 coluna, carrossel por swipe/setas, formulários e dashboard em coluna.
- Tablet/desktop: grids multi-coluna (músicas/artistas/lançamentos/eventos), filtros em colunas, busca no header, dashboard em duas colunas.

---

## 7. Acessibilidade (implementado)

- Skip link “Pular para o conteúdo”; `lang="pt-BR"`, viewport e charset UTF-8 no layout.
- Labels em inputs/selects; `aria-label` em ações icon-only; campos obrigatórios marcados visualmente e para leitores de tela.
- Foco visível com `:focus-visible`; alvos de toque com altura mínima de 44px.
- ARIA em menu, carrossel, abas, contagens (`aria-live="polite"`) e mensagens (`role="alert"`/`role="status"`).
- Erros de formulário associados aos campos; mensagens gerais com `aria-live` e ícone, sem depender apenas de cor.
- Links externos com aviso de nova aba (`sr-only`).

---

## 8. Fora do escopo visual implementado (Futuro/Parcial)

Não desenhar como implementado:

- Ranking automático, contagem de reproduções e recomendações personalizadas.
- Player de áudio interno; reprodução ocorre por links externos.
- Edição estética de perfil (P2), favoritos e configurações não essenciais.
- Correção/retificação e exclusão de dados pessoais e atendimento aos direitos dos titulares (P0 antes do cadastro público; procedimentos e revisão jurídica pendentes).
- Envio de solicitação, aprovação de artistas, publicação direta por aprovados e moderação administrativa (P0 planejado).
- A direção aprovada permitirá publicação direta por artistas aprovados, sem aprovação individual da música, com moderação administrativa; permanece planejada e não deve ser desenhada como ativa.
- Beta fechado com artistas convidados; cadastro público somente após validar requisitos de segurança e privacidade.
- Eventos serão administrados manualmente com fontes verificadas; a interface atual ainda contém dados e links demonstrativos.
- Recuperação de senha e proteção contra abuso (P0 antes da abertura do cadastro público); entrega de e-mail real ainda não configurada.
- Cadastro público permanece condicionado à validação de segurança e privacidade; beta inicial fechado com artistas convidados.
- Permissões administrativas avançadas (admin padrão é criado por script local).
- Compra de ingressos; links de eventos são placeholders.
- Integração de eventos ao banco (não há tabela de eventos no schema; eventos permanecem demonstrativos).
- Bloco reutilizável de 404/500 e status HTTP 404 para IDs inválidos (hoje há estados inline com status 200).

Os wireframes A1–A7 em `wireframes.html` seguem a mesma distinção: A1/A2 implementados, A3/A4 parciais e A5/A6/A7 futuros.
