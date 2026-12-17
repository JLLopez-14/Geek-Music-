# DESIGN.md - Geek Music (MVP)

Guia visual e de interface do Geek Music, alinhado ao que está **implementado no código atual**.
Base de referência: index.php, includes/header.php, includes/footer.php, pages/musicas.php, pages/artistas.php, pages/lancamentos.php, pages/eventos.php, ssets/css/style.css, ssets/js/main.js, PRODUCT.md, NAVEGACAO.md, wireframes.html.

**Escopo deste documento:** identidade visual e padrões implementados nas páginas públicas atuais (Home + páginas internas de listagem). Não documentar recursos fora do MVP (login, favoritos, player próprio, admin) nem padrões não implementados.

**Última atualização:** 17/05/2026 - documentação sincronizada com a implementação atual (Home + Músicas + Artistas + Lançamentos + Eventos).

---

## 1. Princípios de design (aplicados)

1. **Música em primeiro lugar** - capa/título/artista/evento são o foco; CTAs apoiam descoberta e acesso a links externos (placeholders/oficiais quando configurados).
2. **Identidade preto/vermelho/branco** - preto/cinza escuro como base, vermelho como ação/destaque, branco para leitura/contraste.
3. **Curadoria visível** - destaques e seções apresentados como seleção editorial (conteúdo fictício no estado atual).
4. **Clareza antes de efeito** - animações discretas; transições curtas; sem autoplay.
5. **Mobile-first / responsivo** - layout funciona de 360px até desktop largo.
6. **Consistência** - páginas internas reutilizam header/footer e os mesmos tokens/componentes da Home.

---

## 2. Identidade visual

### 2.1 Cores (tokens implementados em :root)

| Token | Valor | Uso |
|---|---|---|
| --bg | #080808 | Fundo da página |
| --surface | #121212 | Superfície/cards |
| --surface-2 | #1c1c1c | Superfície elevada/hover |
| --surface-3 | #262626 | Estados/apoio |
| --border | #2e2e2e | Bordas e divisores |
| --text | #ffffff | Texto principal |
| --text-muted | #b3b3b3 | Texto secundário |
| --primary | #d90429 | Cor de marca/CTA primário |
| --primary-hover | #ef233c | Hover/ativo do primário |
| --on-primary | #ffffff | Texto sobre primário |
| --accent | #ff6b7a | Acento técnico |
| --focus | #ff6b7a | Foco visível |
| --overlay | gba(0, 0, 0, 0.82) | Overlay |

Tokens de apoio também usados: --shadow-1, --shadow-2, --glow-primary, --radius-*, --space-*, --container: 1120px, --transition: 160ms ease-out.

### 2.2 Tipografia

- Família: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif.
- Base: 16px, line-height 1.6.
- Títulos de seção/página: peso forte (800), sem serif.
- eyebrow: pequeno, uppercase, vermelho (--primary), usado em hero da Home e cabeçalhos de páginas.

### 2.3 Logo

- **Asset oficial:** ssets/images/logo-geek-music.webp (uso obrigatório no header e no rodapé).
- **Header:** logo + wordmark Geek (branco) + Music (vermelho). Logo dimensionada por CSS (.brand-logo) para destaque visual sem aumentar a altura do header.
- **Rodapé:** mesma logo oficial em imagem (.footer-brand-logo) + wordmark Geek Music. Não há ícone SVG de nota musical no rodapé atual.
- O asset original não deve ser substituído por recriação CSS/SVG.

### 2.4 Iconografia e imagens

- Ícones: SVG inline simples (busca, setas, menu, calendário, local, externo etc.), currentColor/traço leve.
- Imagens: capas/fotos/banners com object-fit: cover; cantos arredondados conforme componente.
- Estado atual usa imagens externas (Unsplash) e links de exemplo; isso é conteúdo fictício/placeholder de protótipo.

---

## 3. Layout global (reutilizado em todas as páginas)

### 3.1 Header (includes/header.php)

- Sticky, fundo escuro com blur (ackdrop-filter), borda inferior.
- Conteúdo: marca (logo + texto), menu principal, busca (desktop) e botão hambúrguer (mobile).
- Menu: Início, Músicas, Artistas, Lançamentos, Eventos. Link ativo com classe is-active e ria-current="page".
- Busca global (header e versão mobile): GET para pages/musicas.php?q=..., label acessível, minlength=2, maxlength=60.
- Mobile: hambúrguer abre/fecha navegação; busca aparece em bloco mobile (.mobile-search).

### 3.2 Rodapé (includes/footer.php)

- Bloco de marca: **logo oficial** (ssets/images/logo-geek-music.webp) + Geek Music + tagline/descrição.
- Navegação do rodapé com links para as 5 páginas públicas.
- Bloco de avisos (divulgação de terceiros/sem venda de ingressos; sem hospedagem de áudio sem autorização; links para plataformas oficiais).
- Linha inferior com copyright e nota.

### 3.3 Padrões de página interna

- **Breadcrumb**: Início / Página atual (.breadcrumb).
- **Hero de página** (.page-hero): eyebrow, h1 (.page-title), descrição (.page-description).
- **Container**: largura máxima --container com padding lateral responsivo.

---

## 4. Padrões de interação e componentes

### 4.1 Botões e links

- .btn-geek base (altura mínima 44px, foco visível).
- Primário: .btn-primary-geek (vermelho sólido).
- Secundário: .btn-secondary-geek (borda/superfície escura).
- Tamanho menor: .btn-sm-geek.
- Links de seção: .section-link (texto + seta).
- Links externos: ícone de saída + 	arget="_blank" + el="noopener noreferrer" + aviso sr-only quando aplicável.

### 4.2 Filtros, busca e estados (padrão das páginas internas)

- **Painel de filtros**: .filters-panel + formulário .filters-form.
- Campos: .filter-group, .filter-label, .filter-input, .filter-select.
- Ações: botão **Filtrar** (submit GET) e link **Limpar** (remove filtros da página).
- **Chips de filtros ativos**: .active-filters / .filter-chip exibidos quando há filtros ativos; mostram os valores aplicados.
- **Contagem de resultados**: texto com ria-live="polite" (ex.: “Mostrando X de Y...” ou “X resultados...”).
- **Estado vazio**: .empty-state com ícone, título, texto explicativo e ações (limpar filtros / voltar).
- **Carregar mais**: .load-more-wrap com botão/link que incrementa mostrar via query string (progressivo, sem JS obrigatório; JS apenas melhora o comportamento quando usado).

### 4.3 Cards e badges

- **Card mídia base**: .card-media (capa, corpo, título, meta).
- **Card artista (Home)**: .card-artist circular.
- **Card artista (diretório/listagem)**: .artist-directory-card com foto, nome, estilo, descrição e CTA “Ver perfil”; badge Independente.
- **Card lançamento/música**: capa, tipo/data (quando houver), título, artista, obra/gênero, ação externa “Ouvir” e link “Detalhes”.
- **Card evento (Home)**: badge de data, título, atração, local/hora, ação externa.
- **Card evento (página Eventos)**: imagem/banner, badge de data, tipo (Presencial/Online), status (Próximo evento/Evento passado), local/cidade, descrição e botão de informação/ingresso (placeholder).
- **Badges**: .badge-style, .badge-cat, .badge-indie, labels de evento.

---

## 5. Padrões por página (implementado)

### 5.1 Home (index.php)

- Carrossel de destaques (data-carousel) com prev/next, indicadores, swipe/scroll e status acessível; sem autoplay.
- Seções: Recomendações (rail de cards), Artistas em destaque (rail circular), Músicas populares (lista numerada), Lançamentos recentes (grid), Shows e eventos (grid).
- CTAs para páginas internas e links externos com aviso de nova aba.

### 5.2 Catálogo de Músicas (pages/musicas.php)

- Filtros GET: q (texto), estilo, nime, jogo, mostrar.
- Listagem em grid de cards com capa, título, artista, badges de gênero/obra, “Ouvir” (externo) e “Detalhes”.
- “Carregar mais músicas” quando há mais resultados.
- Estado vazio com limpar filtros.

### 5.3 Diretório de Artistas (pages/artistas.php)

- Filtros GET: q, estilo, mostrar.
- Bloco textual de apoio ao destaque de artistas independentes.
- Grid de artistas com badge “Independente” quando aplicável e CTA “Ver perfil”.
- “Carregar mais artistas” e estado vazio.

### 5.4 Lançamentos e Novos Artistas (pages/lancamentos.php)

- Abas por URL/GET 	ipo=lancamentos|novos (ole="tablist"/	ab).
- Filtros GET: q, genero, obra, 	ipo, mostrar.
- Aba Lançamentos: cards de lançamentos (capa, tipo, data BR, obra, gênero, ouvir, detalhes).
- Aba Novos artistas: cards de artistas.
- “Carregar mais” e estados vazios por aba.

### 5.5 Eventos (pages/eventos.php)

- Filtros GET: q, cidade, 	ipo (presencial|online), ordem (proximos|recentes).
- Sem paginação “carregar mais” no estado atual; lista renderizada conforme filtro.
- Destaques: eventos futuros marcados como destaque (seção “Eventos em evidência”).
- Lista/agenda: cards com imagem, data, hora, tipo, local/cidade/UF, descrição e ação externa.
- Links de informação/ingresso são **placeholders fictícios** (example.com) e devem ser exibidos como exemplo/placeholder.
- Estado vazio com limpar filtros.

---

## 6. Responsividade (implementado)

- Breakpoints principais usados no CSS: 560px, 700px, 900px, 980px, 1100px (além de ajustes específicos de componentes).
- Mobile: menu hambúrguer, busca mobile, grids em 1 coluna, carrossel por swipe/setas.
- Tablet/desktop: grids multi-coluna (músicas/artistas/lançamentos/eventos), filtros em colunas, busca no header.

---

## 7. Acessibilidade (implementado)

- Skip link “Pular para o conteúdo”.
- lang="pt-BR", meta viewport e charset UTF-8 no layout.
- Labels em inputs/selects; ria-label em ações icon-only.
- Foco visível com :focus-visible.
- Estados de menu/carrossel com ARIA (ria-expanded, ria-controls, ria-current, status do carrossel).
- ria-live="polite" em contagens/status quando aplicável.
- Links externos com aviso de nova aba (sr-only).

---

## 8. Fora do escopo visual (não implementado)

- Login/cadastro/perfil de usuário.
- Favoritos, ranking automático, comentários.
- Player interno.
- Página de detalhes da música (pages/musica.php).
- Perfil individual do artista (pages/artista.php).
- Área administrativa.
- Integração visual com dados reais do banco (estado atual: dados fictícios em PHP).