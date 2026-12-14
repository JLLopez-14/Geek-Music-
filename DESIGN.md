# DESIGN.md — Geek Music (MVP)

Guia visual e de interface do Geek Music, derivado de `PRODUCT (1).md`, `PLANO.md`, `NAVEGACAO.md` e `AGENTS.md`.
Objetivo: manter o MVP **simples, consistente e responsivo**, usando apenas HTML, CSS e JS mínimo (sem frameworks).

**Arquivo de estilos:** `assets/css/style.css`
**Imagens/placeholders:** `assets/img/`
**JS opcional:** `assets/js/main.js` (menu mobile, setas/indicadores do carrossel e pequenas melhorias)

**Última atualização:** 14/12/2026 — nova identidade preto/vermelho/branco e nova página inicial.

---

## 1. Princípios de design

1. **Música em primeiro lugar** — capa, título e artista são sempre o foco do card.
2. **Identidade forte e própria** — preto predominante, vermelho como ação e branco como contraste. O Geek Music deve ser reconhecível sem depender de logotipo.
3. **Curadoria visível** — o conteúdo da home é selecionado editorialmente pela administração, não por algoritmo.
4. **Clareza antes de efeito** — sem animações chamativas; interface previsível.
5. **Mobile-first** — projetar para 360 px e expandir para telas maiores.
6. **Contraste e legibilidade** — texto confortável, alvos de toque generosos.
7. **Sem armadilhas** — nenhum botão "morto"; recursos futuros aparecem como "Em breve" ou não aparecem.
8. **Respeito a direitos autorais** — o visual nunca sugere player próprio; sempre indica a plataforma oficial.
9. **Consistência** — mesmos componentes, espaçamentos e textos em todo o site.
10. **Inspiração, não cópia** — a organização de conteúdo pode lembrar serviços de streaming, mas cores, tipografia, ícones e layout são do Geek Music.

---

## 2. Identidade visual

### 2.1 Conceito e referências

O Geek Music adota uma identidade **tricolor: preto, vermelho e branco**.

- **Preto** é a base: fundos, cabeçalho, carrossel e áreas de respiro.
- **Vermelho** é a ação: botões, links, indicadores ativos, detalhes e destaques importantes.
- **Branco** é a leitura: títulos, textos, ícones e contraste.

A referência de atitude visual é o **LZG_YB**: estética moderna, urbana e ligada à música e à cultura geek, com alto contraste, tipografia forte e uso disciplinado do vermelho. A referência é de **personalidade visual**, não de reprodução: não copiar logotipo, símbolos, peças gráficas, textos ou layout do LZG_YB.

A organização da experiência é inspirada no **Spotify** apenas no que diz respeito a **hierarquia e descoberta de conteúdo**:

- carrossel editorial no topo;
- seções horizontais com cards de leitura rápida;
- títulos curtos com ação "Ver todos";
- capa + nome + metadados como unidade básica.

**Não copiar do Spotify:** verde, tipografia, ícones, barra lateral, player, proporções de layout ou qualquer elemento de interface identificável.

**Sensação desejada:** moderna, musical, jovem, confiante e com personalidade geek.
**Evitar:** visual infantil, excesso de efeitos, vermelho em grandes áreas, poluição de badges, imagens sem crédito, aparência de portal de notícias gerais.

**Limite editorial:** o carrossel e as seções da home só podem divulgar **lançamentos, novos artistas, músicas e shows/eventos de música geek**. Não criar editorias de animes, jogos, filmes ou cultura pop em geral.

### 2.2 Paleta de cores

| Token | Uso | Hex | Observação |
|-------|-----|-----|------------|
| `--bg` | Fundo da página | `#080808` | Preto principal |
| `--surface` | Cards, cabeçalho, rodapé | `#121212` | Preto elevado, quase neutro |
| `--surface-2` | Campos, chips, hover | `#1C1C1C` | Um nível acima |
| `--surface-3` | Skeleton, overlays | `#262626` | Uso pontual |
| `--border` | Bordas e divisores | `#2E2E2E` | Sutil; não competir com o conteúdo |
| `--text` | Texto principal | `#FFFFFF` | Branco puro |
| `--text-muted` | Texto secundário | `#B3B3B3` | Metadados, legendas, descrições |
| `--primary` | Botões, selos, ações | `#D90429` | Vermelho de ação |
| `--primary-hover` | Hover de botão | `#EF233C` | Vermelho mais claro |
| `--on-primary` | Texto sobre vermelho | `#FFFFFF` | Contraste de 5,3:1 |
| `--accent` | Links e destaques de texto | `#FF6B7A` | Vermelho claro para texto sobre preto |
| `--focus` | Anel de foco | `#FF6B7A` | Visível em fundo preto e vermelho |
| `--overlay` | Sobreposição do carrossel | `rgba(0, 0, 0, 0.82)` | Garante leitura sobre a imagem |

**Contraste verificado**

| Combinação | Proporção | Uso |
|------------|-----------|-----|
| Branco sobre `#080808` | ~20:1 | Texto principal |
| `#B3B3B3` sobre `#121212` | ~9:1 | Texto secundário |
| Branco sobre `#D90429` | ~5,3:1 | Botão primário |
| Branco sobre `#EF233C` | ~4,8:1 | Hover do botão |
| `#FF6B7A` sobre `#080808` | ~7,2:1 | Links no corpo do texto |
| `#D90429` sobre `#080808` | ~3,8:1 | Bordas e detalhes (não texto pequeno) |

**Regras de uso**

- O vermelho **não** é cor de fundo de páginas ou seções inteiras; é acento e ação.
- Cor nunca é o único indicador de estado: sempre acompanhar com texto ou ícone.
- Máximo de **uma ação vermelha por bloco**; não competir com a capa.
- Links no corpo do texto usam `--accent` **com sublinhado**, nunca apenas cor.
- Contraste mínimo: **4,5:1** para texto normal e **3:1** para textos grandes e componentes interativos.
- Não introduzir verde, azul, ciano, violeta ou amarelo. Estados semânticos usam vermelho, branco e neutros (ver 2.2.1).

#### 2.2.1 Estados semânticos sem novas cores

| Estado | Tratamento visual | Exemplo |
|--------|-------------------|---------|
| Sucesso | Ícone ✓ branco + borda neutra `--border` + texto branco | "Filtros aplicados." |
| Erro | Ícone de alerta `--primary` + borda esquerda `--primary` + texto branco | "Não foi possível carregar o catálogo." |
| Atenção | Borda esquerda branca + rótulo "Atenção" em `--accent` | "Evento passado." |
| Informação | Borda esquerda `--border` + texto `--text-muted` | Avisos legais do rodapé |

> A distinção depende de **ícone + texto + posição**, não de uma nova cor. Isso preserva a identidade tricolor e mantém a acessibilidade para daltonismo.

### 2.3 Tipografia

**Fonte:** pilha de fontes do sistema (sem dependência externa).

```css
font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
```

| Estilo | Tamanho | Peso | Line-height | Uso |
|--------|---------|------|-------------|-----|
| Display / H1 | `clamp(2rem, 5vw, 3.25rem)` | 800 | 1.05 | Título do carrossel e hero de página |
| H2 | `clamp(1.35rem, 2.5vw, 1.75rem)` | 700 | 1.2 | Títulos de seção da home |
| H3 | `1.125rem` | 600 | 1.35 | Título de card |
| Corpo | `1rem` | 400 | 1.6 | Texto geral |
| Pequeno | `0.875rem` | 400 | 1.5 | Metadados, contadores |
| Legenda / eyebrow | `0.75rem` | 700 | 1.4 | Badges, categorias e rótulos em caixa alta |

- Tamanho base: **16 px**; não usar textos menores que 12 px.
- Largura máxima de leitura: **65–75 caracteres** (~`70ch`).
- Títulos com `text-wrap: balance` quando suportado.
- **Eyebrow de seção:** pequeno, em caixa alta, `letter-spacing: 0.08em`, cor `--accent`, acima do H2 (ex.: "NOVIDADES DA SEMANA", "LANÇAMENTOS").
- Títulos do carrossel: peso 800, no máximo **2 linhas** no mobile e **2 linhas** no desktop.
- Não usar caixa alta em frases longas; reservar para badges curtos e eyebrows.

### 2.4 Espaçamento, raio e sombra

**Escala de espaçamento (base 4 px):**

| Token | Valor |
|-------|-------|
| `--space-1` | 4 px |
| `--space-2` | 8 px |
| `--space-3` | 12 px |
| `--space-4` | 16 px |
| `--space-5` | 24 px |
| `--space-6` | 32 px |
| `--space-7` | 48 px |
| `--space-8` | 64 px |
| `--space-9` | 80 px |

- Padding de página no mobile: `16 px`; no desktop: `24–32 px`.
- Espaço entre seções da home: `40 px` (mobile) / `64 px` (desktop).
- Espaço entre cards na grade: `16 px`.

**Raios**

| Token | Valor | Uso |
|-------|-------|-----|
| `--radius-sm` | 8 px | Badges, campos |
| `--radius-md` | 12 px | Botões, cards |
| `--radius-lg` | 16 px | Carrossel, imagens e blocos de destaque |
| `--radius-full` | 999 px | Chips, indicadores, setas |

**Sombras** (sobre preto, priorizar borda em vez de sombra):

```css
--shadow-1: 0 1px 2px rgba(0, 0, 0, 0.5);
--shadow-2: 0 12px 32px rgba(0, 0, 0, 0.6);
--glow-primary: 0 0 0 1px var(--primary), 0 0 24px rgba(217, 4, 41, 0.25);
```

**Bordas:** `1px solid var(--border)`. Hover de card: borda `--primary` + `--shadow-2` (sem deslocar o layout).

### 2.5 Organização inspirada em streaming

A home usa três padrões de descoberta, sem copiar a interface de nenhum serviço:

1. **Carrossel editorial** — um bloco grande no topo, com 3 a 6 destaques e navegação horizontal.
2. **Trilhos (rails)** — fileiras horizontais com rolagem por toque no celular e setas no computador, para recomendações, artistas e populares.
3. **Blocos de lista** — lançamentos e eventos em cards com data/local, priorizando leitura rápida.

Regras:

- Um trilho nunca mostra menos de 4 cards no desktop; se houver menos, usar grade estática.
- Cada seção tem título curto, eyebrow opcional e link **Ver todos →**.
- A home tem no máximo **6 blocos de conteúdo** além do carrossel; não transformar em feed infinito.
- Conteúdo sempre escaneável por capa, título e um metadado.

---

## 3. Layout e grade

### 3.1 Estrutura da página

```text
<body>
  header.site-header   → logo + menu + pesquisa
  main.site-main       → conteúdo da página (1 <h1> por tela)
  footer.site-footer   → links, avisos legais
</body>
```

- Container central: `max-width: 1120px`, `margin-inline: auto`, padding lateral responsivo.
- Na home, o carrossel ocupa a largura do container (não a tela inteira) e pode exibir uma "espiada" do próximo slide no desktop.
- Conteúdo principal começa com breadcrumb (telas internas) e `<h1>`.
- Na home, o `<h1>` é o título do carrossel ou um título visualmente oculto ("Geek Music — música geek em um só lugar").
- Cabeçalho `position: sticky; top: 0` com fundo `--bg` e borda inferior `--border`; não cobrir âncoras.
- Rodapé sempre no fim, mesmo com pouco conteúdo (layout flex + `min-height` no `main`).

### 3.2 Breakpoints

| Nome | Largura | Ajustes principais |
|------|---------|--------------------|
| Mobile | `< 600px` | 1 coluna; menu hambúrguer; pesquisa em linha própria; carrossel 1 card com toque; trilhos com rolagem |
| Tablet | `600–1023px` | 2 colunas em grades; menu compacto; carrossel 1 card + espiada; setas opcionais |
| Desktop | `≥ 1024px` | 3 colunas; menu horizontal; carrossel com setas laterais e indicadores |
| Largo | `≥ 1366px` | Catálogo em 4 colunas; container continua 1120 px; carrossel com mais respiro lateral |

**Grade de cards (páginas internas):** `display: grid; gap: 16px;`
- Mobile: `grid-template-columns: 1fr;`
- Tablet: `repeat(2, minmax(0, 1fr));`
- Desktop: `repeat(3, minmax(0, 1fr));`
- Catálogo largo: `repeat(4, minmax(0, 1fr));`

**Trilhos da home:**

```css
.trilho {
  display: grid;
  grid-auto-flow: column;
  grid-auto-columns: minmax(156px, 1fr);
  gap: var(--space-4);
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  padding-bottom: var(--space-2);
}
```

- Card de trilho: 156–180 px no mobile, 180–220 px no desktop.
- `scroll-snap-align: start` em cada card.
- Esconder a barra de rolagem visual, mantendo a rolagem por teclado/toque.
- Nunca usar larguras fixas em px para cards de grade; usar `minmax(0, 1fr)` para evitar overflow.

---

## 4. Componentes

### 4.1 Cabeçalho e menu

**Estrutura:** logotipo à esquerda, navegação ao centro/direita e pesquisa à direita.

**Desktop**
- Logo em branco com um detalhe em vermelho (ponto, barra ou palavra "Music" em vermelho — ver decisão pendente).
- Menu horizontal: Início, Músicas, Artistas, Lançamentos, Eventos.
- Item ativo: texto branco + sublinhado de 3 px em `--primary` + `aria-current="page"`.
- Pesquisa com ícone de lupa, largura de 280–360 px, borda `--border`, fundo `--surface-2`; placeholder "Buscar música, artista ou obra".
- Ao enviar, vai para `pages/musicas.php?q=termo`.

**Mobile**
- Logo à esquerda; botão hambúrguer (44 × 44 px) à direita.
- Ícone de pesquisa ao lado do hambúrguer abre um campo em linha cheia abaixo do cabeçalho.
- Menu abre em painel vertical; itens com 48 px de altura.
- Implementação sem framework: `<button aria-expanded>` + classe `.is-open` em `main.js` (ou `<details>` para zero JS).
- Fechar ao clicar em um link, ao pressionar `Esc` e ao tocar fora.

**Acessibilidade:** `aria-label="Menu principal"`, `aria-controls`, foco visível; a pesquisa tem `label` visualmente oculto.

### 4.2 Botões

| Variante | Aparência | Uso |
|----------|-----------|-----|
| Primário | Fundo `--primary`, texto `--on-primary` | Ação principal: Filtrar, Ouvir, Ver detalhe |
| Secundário | Fundo transparente, borda `--border`, texto `--text` | Ação alternativa: Limpar filtros, Ver artista |
| Terciário / link | Texto `--accent` + seta, sublinhado no hover | "Ver todos →", "Detalhes →" |
| Externo | Secundário + ícone ↗ | Ouvir em plataforma, ingressos |

**Especificação**
- Altura mínima: 44 px; padding `12px 20px`; raio `--radius-md`; peso 600.
- Hover: fundo `--primary-hover` no primário; borda `--primary` no secundário.
- Foco: `outline: 2px solid var(--focus); outline-offset: 2px`.
- Desabilitado: opacidade 0.5, `cursor: not-allowed`, `aria-disabled="true"`.
- Mobile: botões de ação principal podem ocupar `width: 100%`.
- Rótulos com verbo: "Filtrar", "Ouvir no Spotify", "Ver perfil" — evitar "Clique aqui".
- Não usar botão vermelho para "Voltar" ou ações destrutivas sem confirmação.

### 4.3 Campos de formulário

- `input`, `select`: fundo `--surface-2`, borda `--border`, raio `--radius-sm`, altura mínima 44 px, padding `10px 12px`, texto `--text`.
- Placeholder com `--text-muted`, nunca como único rótulo.
- **Label sempre visível** acima do campo (não usar apenas placeholder).
- Foco: borda `--primary` + anel `--focus`.
- Erro: borda `--primary` + mensagem branca com ícone vermelho e `role="alert"`.
- `input[type="search"]`: `appearance: none`, ícone de lupa e botão de limpar nativo quando possível.
- Agrupar busca + filtros em `<form method="get">` com `<fieldset>` e `<legend>` visualmente oculto se necessário.

### 4.4 Cards

**Card de música**
```text
┌──────────────────────────┐
│ imagem 1:1 (cover)       │
│ Título (H3)              │
│ Artista · Gênero         │
│ Obra relacionada         │
│ [Ouvir ↗] [Detalhes →]   │
└──────────────────────────┘
```
- Capa em `aspect-ratio: 1 / 1`, `object-fit: cover`, raio `--radius-md` na imagem.
- Card inteiro com `position: relative`; link do título cobre o card (`.card-link::after`) — botões internos ficam acima (`z-index`) para serem clicáveis.
- Hover: borda `--primary`, `--shadow-2`, transição 150 ms.
- Foco por teclado: mesmo anel de foco do card.
- Na home, versão compacta: capa + título + artista, sem botões visíveis; o card inteiro leva ao detalhe.

**Card de artista**
- Foto circular ou quadrada com raio `--radius-lg`; placeholder com inicial do nome sobre `--surface-2`.
- Nome, quantidade de músicas, gêneros e "Ver perfil →".
- Selo **Independente** (branco sobre preto) quando o artista for marcado como independente; sem selo quando o dado não existir.
- Na home, artistas em destaque recebem prioridade para independentes na curadoria.

**Card de lançamento**
- Capa, selo de tipo (Single/EP/Álbum), título, artista, data `dd/mm/aaaa`.
- CTA "Ouvir ↗" (quando houver link) e link para o detalhe da música, se aplicável.

**Card de evento**
- Data em destaque (bloco dia/mês) ou badge de data.
- Nome do evento, atração, local, botão externo.
- Selo "Evento passado" em estilo neutro (branco/cinza), não em vermelho.

### 4.5 Carrossel editorial (destaques da home)

Componente principal da nova home. Ver regras completas na seção 5.2.

**Anatomia**

```text
┌──────────────────────────────────────────────────────────────┐
│ [imagem de fundo com overlay escuro]                         │
│                                                              │
│  [LANÇAMENTO]                                                │
│                                                              │
│  Título grande da notícia em até 2 linhas                    │
│  Descrição curta em até 2 linhas                             │
│                                                              │
│  [ Ver detalhe → ]                                           │
│                                                       ‹   ›  │
└──────────────────────────────────────────────────────────────┘
                    ●  ○  ○  ○  ○
```

- Card com `border-radius: var(--radius-lg)`, `overflow: hidden`, altura `clamp(380px, 38vw, 460px)`.
- Imagem em `object-fit: cover` com `object-position` ajustável; overlay em gradiente do topo (transparente) para a base (`--overlay`).
- Conteúdo alinhado à base esquerda, com largura máxima de 620 px.
- Badge de categoria no topo esquerdo; texto sempre branco sobre o overlay.
- Setas laterais circulares (44 × 44 px), fundo `rgba(0,0,0,0.6)`, borda branca translúcida, ícone branco; hover com fundo `--primary`.
- Indicadores abaixo do card, centralizados: pontos de 8 px; ativo vira uma barra de 24 px em `--primary`.
- Sem autoplay por padrão.
- O componente é um `scroll-snap` horizontal nativo; as setas e os indicadores são melhoria progressiva via JS.

### 4.6 Badges e chips

Categorias do carrossel (sempre com texto, nunca apenas cor):

| Categoria | Estilo |
|-----------|--------|
| **Lançamento** | Fundo `--primary`, texto branco, caixa alta |
| **Novo artista** | Fundo branco, texto preto, caixa alta |
| **Show** | Fundo transparente, borda branca, texto branco, caixa alta |

- Badge de gênero: fundo `color-mix(in srgb, var(--primary) 14%, transparent)`, texto `--accent`, raio `999px`, padding `4px 10px`, fonte 12 px.
- Badge de obra: neutro (`--surface-2` + `--text-muted`) para não competir com gênero.
- Selos "Novo"/"Independente": branco/preto; "Evento passado": neutro; "Em breve": neutro.
- Nunca usar mais de 3 badges por card; o restante vai para o detalhe.

### 4.7 Navegação e paginação

- Breadcrumb: `Início › Músicas › Título`, separador `›`, item atual sem link.
- Paginação: botões **Anterior / Próxima** + indicador "Página 2 de 5"; desabilitar quando não aplicável.
- Não usar números de página no MVP, a menos que a lista cresça muito.
- Trilhos da home não têm paginação; usam rolagem horizontal e setas.

### 4.8 Mensagens e estados

| Componente | Aparência | Conteúdo |
|------------|-----------|----------|
| `.alert--success` | Borda esquerda `--border`, ícone ✓ branco | Texto curto |
| `.alert--error` | Borda esquerda `--primary`, ícone vermelho | Texto + ação "Tentar novamente" |
| `.alert--warning` | Borda esquerda branca, rótulo "Atenção" | Avisos (evento passado, sem link) |
| `.empty-state` | Ícone/ilustração simples, título, texto e CTA | Lista vazia |
| `.skeleton` | Bloco `--surface-3` com brilho suave | Carregamento |

**Skeleton:** `border-radius: var(--radius-sm)`, animação de opacidade 1 → 0.55 → 1 em 1,4 s; respeitar `prefers-reduced-motion` (sem animação).

**Empty state:** centralizado, largura máxima 480 px, título em H2/H3, texto em `--text-muted`, botão de ação. Sempre oferecer saída (ex.: "Limpar filtros", "Ver catálogo").

### 4.9 Links externos

- Sempre com ícone ↗ (SVG inline ou caractere) e texto acessível "(abre em nova aba)".
- `target="_blank" rel="noopener noreferrer"`.
- Mesmo estilo de botão secundário; nunca parecer ação interna.

### 4.10 Imagens e placeholders

- Formato: WebP/JPEG otimizados; capas até 800 px de largura; imagens do carrossel até 1600 px.
- `alt` descritivo: "Capa do single X, de Y" ou `alt=""` se a imagem for puramente decorativa e o título já estiver ao lado.
- Imagem do carrossel é **fundo decorativo**: o texto do card carrega a informação; usar `alt=""` e garantir contraste com overlay.
- Placeholder padrão: bloco `--surface-2` com ícone de nota musical e texto "Sem capa".
- Placeholder do carrossel: gradiente preto → vermelho escuro com o título em branco.
- `loading="lazy"` em imagens abaixo da dobra; `width`/`height` ou `aspect-ratio` definidos para evitar layout shift.
- Toda imagem de notícia/evento deve ter crédito ou fonte quando exigido.

### 4.11 Rodapé

- Fundo `--surface`, borda superior `--border`, padding `32px 16px`.
- Colunas no desktop (sobre, menu, avisos), empilhadas no mobile.
- Avisos legais em `--text-muted`, fonte pequena, mas com contraste ≥ 4,5:1.
- Ano atual dinâmico com `date('Y')`.

---

## 5. Página inicial

A home é a vitrine do produto e deve comunicar em poucos segundos: **é música geek, é atual, é para descobrir**.

### 5.1 Ordem das seções

| # | Seção | Conteúdo | Fonte no MVP | Limite |
|---|-------|----------|--------------|--------|
| 1 | Cabeçalho | Logo, menu, pesquisa | Global | — |
| 2 | Carrossel de destaques | Notícias da semana/mês | Curadoria: lançamento, novo artista ou show | 3–6 cards |
| 3 | Recomendações | Músicas selecionadas pela curadoria | Campo de destaque/ordem editorial | 8 músicas |
| 4 | Artistas em destaque | Perfis, priorizando independentes | Curadoria de artistas | 6 artistas |
| 5 | Músicas populares | Músicas em alta no Geek Music | Ordem editorial manual | 5–8 músicas |
| 6 | Lançamentos recentes | Singles, EPs e álbuns | Data de lançamento (mais recente primeiro) | 6 itens |
| 7 | Shows e eventos | Próximos eventos | Data crescente (futuros primeiro) | 3 itens |
| 8 | Rodapé | Links e avisos legais | Global | — |

**Regras de escopo**

- As seções usam apenas conteúdos previstos no PRODUCT: músicas, artistas, lançamentos/novos artistas e eventos.
- **Recomendações** são curadoria editorial, não personalização por usuário. Não prometer "feito para você" enquanto não houver login/histórico.
- **Músicas populares** usam ordem manual no MVP. Não exibir contagem de reproduções nem "rank" automático enquanto a contagem não existir (PRODUCT 5.7).
- O carrossel não cria uma editoria de notícias gerais: apenas lançamentos, novos artistas e shows.
- Nenhuma seção usa rolagem infinita ou feed cronológico aberto.

### 5.2 Carrossel de destaques

#### Conteúdo de cada card

| Elemento | Regra |
|----------|-------|
| Imagem de fundo | 16:9 ou 16:10, mínimo 1280 × 720 px, com ponto focal definido |
| Categoria | Exatamente uma: **Lançamento**, **Novo artista** ou **Show** |
| Título | Até 70 caracteres, no máximo 2 linhas |
| Descrição | Até 140 caracteres, no máximo 2 linhas |
| CTA | Um único botão: "Ver detalhe" (o destino depende da categoria) |
| Destino | Conteúdo existente: detalhe da música, perfil do artista ou página de eventos. **Não criar página de artigo no MVP.** |
| Prioridade | Destaques da semana ou do mês, definidos pela administração |

**Variação de CTA por categoria**

- Lançamento → "Ver lançamento" (detalhe da música ou âncora em `lancamentos.php`).
- Novo artista → "Ver artista" (perfil).
- Show → "Ver evento" (página de eventos ou link oficial, quando o card for o próprio evento).

#### Comportamento

| Recurso | Mobile | Desktop |
|---------|--------|---------|
| Rolagem | Toque horizontal com `scroll-snap` | Setas laterais + rolagem por trackpad |
| Setas | Ocultas (espaço escasso) | Visíveis nas laterais, desabilitadas nos extremos |
| Indicadores | Pontos abaixo do card, tocáveis | Pontos abaixo do card, clicáveis |
| Teclado | `Tab` alcança os indicadores e o CTA | `Tab` alcança setas, indicadores e CTA; `←`/`→` opcional |
| Autoplay | Nunca | Nunca (se adotado no futuro, com pausa e ≥ 7 s) |

- Mostrar **1 card por vez**, com uma espiada de 32–48 px do próximo no desktop para indicar rolagem.
- Loop infinito não é necessário no MVP; ao chegar ao fim, a seta "Próxima" fica desabilitada.
- Indicadores refletem a posição real: `aria-label="Ir para destaque 2 de 5"` e `aria-current="true"` no ativo.
- O container recebe `role="region"`, `aria-roledescription="carrossel"` e `aria-label="Destaques do Geek Music"`.
- Cada slide recebe `aria-roledescription="slide"` e `aria-label="2 de 5"`.
- Sem `aria-live` agressivo: o carrossel não troca sozinho.

#### Estados

| Estado | Comportamento | Mensagem |
|--------|---------------|----------|
| Carregando | Skeleton de um card grande + placeholders de indicadores | — |
| Vazio | Bloco compacto no lugar do carrossel, sem altura gigante | "Nenhum destaque publicado ainda. Explore o catálogo." + CTA |
| Erro | Card reduzido com aviso; restante da home continua carregando | "Não foi possível carregar os destaques." + **Tentar novamente** |
| Um único destaque | Card normal, sem setas e sem indicadores | — |
| Dois ou mais | Setas e indicadores conforme a faixa | — |

#### Regras editoriais e visuais

- Até 6 cards; priorizar novidades da semana e, depois, do mês.
- Não repetir o mesmo conteúdo em mais de um card.
- Não usar título sensacionalista, caixa alta em frases inteiras ou emojis no título.
- A imagem nunca pode comprometer a leitura: overlay mínimo de 60% na área do texto.
- Se a imagem não tiver qualidade, usar o placeholder gráfico em vez de esticar/borrar.
- O carrossel é o único bloco com imagem de fundo em tela cheia do container; o restante usa cards sobre preto.

### 5.3 Seções de conteúdo

**Padrão de cabeçalho de seção**

```text
NOVIDADES DA SEMANA            (eyebrow, vermelho claro)
Destaques                       (H2, branco)         Ver todos →
```

No mobile, o link "Ver todos →" pode ir para a linha abaixo do título, alinhado à esquerda.

| Seção | Layout | Card | CTA da seção | Estado vazio |
|-------|--------|------|--------------|--------------|
| Recomendações | Trilho horizontal | Capa, título, artista, gênero | "Ver catálogo" | Ocultar a seção |
| Artistas em destaque | Trilho horizontal | Foto, nome, nº de músicas, selo Independente | "Ver artistas" | Ocultar a seção |
| Músicas populares | Trilho horizontal ou lista compacta | Capa, título, artista, botão Ouvir | "Ver catálogo" | Ocultar a seção |
| Lançamentos recentes | Grade de 2/3/6 cards | Capa, tipo, título, artista, data | "Ver lançamentos" | "Nenhum lançamento recente." |
| Shows e eventos | Grade ou lista | Data, nome, atração, local | "Ver eventos" | "Nenhum evento divulgado no momento." |

**Observações**

- "Músicas populares" não exibe números de posição nem contadores no MVP; a ordem é editorial.
- A seção de artistas deve destacar independentes na curadoria, sem criar um filtro "só independentes" que não existe no PRODUCT.
- Cada seção carrega de forma independente: falha em uma não derruba a home.
- Usar no máximo 8 cards por trilho; o restante fica nas páginas completas.

### 5.4 Wireframes

**Home — celular**

```text
┌───────────────────────────┐
│ Geek Music      🔍   ☰    │
├───────────────────────────┤
│ NOVIDADES DA SEMANA       │
│ Destaques                 │
│ ┌───────────────────────┐ │
│ │ [imagem de fundo]     │ │
│ │ [LANÇAMENTO]          │ │
│ │                       │ │
│ │ Título da notícia     │ │
│ │ em até duas linhas    │ │
│ │ Descrição curta...    │ │
│ │ [ Ver lançamento → ]  │ │
│ └───────────────────────┘ │
│      ●  ○  ○  ○           │
├───────────────────────────┤
│ NOSSAS ESCOLHAS           │
│ Recomendações   Ver todos │
│ ┌────┐ ┌────┐ ┌────┐     │
│ │capa│ │capa│ │capa│ →   │
│ │Tít.│ │Tít.│ │Tít.│     │
│ └────┘ └────┘ └────┘     │
├───────────────────────────┤
│ ARTISTAS                  │
│ Em destaque     Ver todos │
│ ┌────┐ ┌────┐ ┌────┐     │
│ │foto│ │foto│ │foto│ →   │
│ └────┘ └────┘ └────┘     │
├───────────────────────────┤
│ POPULARES    Ver catálogo │
│ ┌───────────────────────┐ │
│ │ [capa] Título         │ │
│ │ Artista      [Ouvir ↗]│ │
│ └───────────────────────┘ │
│ ...                       │
├───────────────────────────┤
│ LANÇAMENTOS   Ver todos → │
│ ┌────────┐ ┌────────┐     │
│ │ [capa] │ │ [capa] │     │
│ │ Single │ │ EP     │     │
│ └────────┘ └────────┘     │
├───────────────────────────┤
│ SHOWS E EVENTOS           │
│ ┌───────────────────────┐ │
│ │ 20/01  Evento         │ │
│ │ Local · Atração       │ │
│ └───────────────────────┘ │
├───────────────────────────┤
│ Rodapé + avisos legais    │
└───────────────────────────┘
```

**Home — computador (≥ 1024 px)**

```text
┌──────────────────────────────────────────────────────────────────┐
│ Geek Music   Início  Músicas  Artistas  Lançamentos  Eventos 🔍  │
├──────────────────────────────────────────────────────────────────┤
│ NOVIDADES DA SEMANA                                              │
│ Destaques                                            Ver todos → │
│ ┌──────────────────────────────────────────────────────────────┐ │
│ │ [imagem de fundo + overlay]                                  │ │
│ │  [SHOW]                                                      │ │
│ │  Título grande da notícia em até duas linhas                 │ │
│ │  Descrição curta em até duas linhas                          │ │
│ │  [ Ver evento → ]                                    ‹    ›   │ │
│ └──────────────────────────────────────────────────────────────┘ │
│                        ●   ○   ○   ○                             │
├──────────────────────────────────────────────────────────────────┤
│ Recomendações                                        Ver todos → │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐           │
│ │ capa   │ │ capa   │ │ capa   │ │ capa   │ │ capa   │  →        │
│ │ Título │ │ Título │ │ Título │ │ Título │ │ Título │           │
│ │ Artista│ │ Artista│ │ Artista│ │ Artista│ │ Artista│           │
│ └────────┘ └────────┘ └────────┘ └────────┘ └────────┘           │
├──────────────────────────────────────────────────────────────────┤
│ Artistas em destaque                                 Ver todos → │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐                       │
│ │ foto   │ │ foto   │ │ foto   │ │ foto   │  →                    │
│ └────────┘ └────────┘ └────────┘ └────────┘                       │
├──────────────────────────────────────────────────────────────────┤
│ Populares                                            Ver todos → │
│ ┌──────────────────────────────────────────────────────────────┐ │
│ │ [capa] Título · Artista                          [Ouvir ↗]   │ │
│ └──────────────────────────────────────────────────────────────┘ │
│ ...                                                              │
├──────────────────────────────────────────────────────────────────┤
│ Lançamentos recentes                                 Ver todos → │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐                       │
│ │ Single │ │ EP     │ │ Álbum  │ │ Single │                       │
│ └────────┘ └────────┘ └────────┘ └────────┘                       │
├──────────────────────────────────────────────────────────────────┤
│ Shows e eventos                                      Ver todos → │
│ ┌─────────────────────────┐ ┌─────────────────────────┐           │
│ │ 20/01 · Evento          │ │ 02/02 · Evento          │           │
│ │ Local · Atração         │ │ Local · Atração         │           │
│ └─────────────────────────┘ └─────────────────────────┘           │
├──────────────────────────────────────────────────────────────────┤
│ Rodapé + avisos legais                                           │
└──────────────────────────────────────────────────────────────────┘
```

### 5.5 Estados da home

| Estado | Comportamento |
|--------|---------------|
| Carregando | Cabeçalho sempre visível; carrossel em skeleton; cada seção com skeleton próprio |
| Vazio | Carrossel mostra aviso compacto; seções sem conteúdo são ocultadas (exceto lançamentos e eventos, que mantêm mensagem curta) |
| Sucesso | Todas as seções na ordem definida, com no máximo os limites da tabela 5.1 |
| Erro parcial | Aviso apenas na seção afetada; demais seções continuam funcionando |
| Erro total (banco fora) | Página com mensagem amigável, sem detalhes técnicos, e botão **Tentar novamente** |

---

## 6. Páginas — orientações visuais

| Tela | Destaque visual | Cuidados |
|------|-----------------|----------|
| Home | Carrossel editorial + trilhos horizontais sobre preto | Máximo 6 blocos após o carrossel; não virar feed de notícias |
| Catálogo | Barra de filtros em bloco `--surface`, grade de cards | Filtros visíveis sem rolar no mobile; contador acima da grade |
| Detalhe da música | Capa grande à esquerda (desktop), dados à direita | Botões externos agrupados; links claramente identificados |
| Artistas | Grade de cards com foto | Placeholder consistente para artistas sem foto |
| Perfil | Cabeçalho com foto + bio, músicas abaixo | Bio com largura de leitura limitada; selo Independente discreto |
| Lançamentos | Abas "Lançamentos" / "Novos artistas" | Aba ativa com sublinhado `--primary`; estado na URL |
| Eventos | Data em destaque, cards em lista no mobile | Aviso legal sempre visível; eventos passados com selo neutro |
| Erro / 404 | Ilustração simples + mensagem + 2 botões | Nunca exibir detalhes técnicos |

---

## 7. Movimento e interação

- Transições curtas: **120–180 ms**, `ease-out`; apenas em cor, borda, sombra e opacidade.
- Não animar `width`, `height` ou `top` (evita reflow).
- Hover de card: elevação sutil, sem "pular" o layout.
- Menu mobile: abrir/fechar com fade + slide de 8–12 px, 150 ms.
- Carrossel: rolagem nativa com `scroll-behavior: smooth`; setas e indicadores movem um card por vez.
- Sem autoplay, sem parallax e sem zoom automático nas imagens.
- Respeitar `@media (prefers-reduced-motion: reduce)`: desativar animações, transições e rolagem suave.
- Feedback de clique: `:active` com leve redução de opacidade (0.9), sem escala exagerada.

---

## 8. Acessibilidade

| Requisito | Implementação |
|-----------|---------------|
| Contraste | Texto normal ≥ 4,5:1; títulos grandes ≥ 3:1; overlay obrigatório no carrossel |
| Foco | `outline` visível de 2 px com offset; nunca `outline: none` sem substituto |
| Teclado | Todos os controles acessíveis por `Tab`; ordem lógica; menu fecha com `Esc` |
| Alvos de toque | Mínimo 44 × 44 px (setas, indicadores e botões) |
| Semântica | `header`, `nav`, `main`, `section`, `footer`; um único `h1` por página; hierarquia correta |
| Formulários | `label` associado por `for`/`id`; erros com `aria-describedby` e `role="alert"` |
| Imagens | `alt` significativo ou vazio quando decorativa |
| Ícones | Acompanhados de texto ou `aria-label`; nunca dependem só da cor |
| Carrossel | Região rotulada, slides numerados, indicadores com `aria-label`, sem autoplay |
| Movimento | `prefers-reduced-motion` respeitado; nenhuma informação depende de animação |
| Zoom | Layout funcional com zoom de 200% e sem rolagem horizontal |
| Idioma | `<html lang="pt-BR">` |

---

## 9. Conteúdo e tom de voz

- **Idioma:** português (pt-BR), direto e amigável.
- **Títulos de página:** "Músicas", "Artistas", "Lançamentos", "Eventos" — curtos e previsíveis.
- **Home:** usar "Em destaque", "Recomendações", "Artistas em destaque", "Populares", "Lançamentos recentes", "Shows e eventos". Evitar "Últimas notícias" para não sugerir portal generalista.
- **Botões:** começam com verbo ("Ouvir", "Ver", "Filtrar", "Limpar").
- **Datas:** `dd/mm/aaaa`; horas `hh:mm`. Usar `date()`/`Intl` quando aplicável.
- **Contadores:** "12 músicas", "3 artistas", "Nenhum evento".
- **Erros:** explicar o que aconteceu e o que fazer, sem culpar o usuário.
  - ✅ "Não foi possível carregar o catálogo. Tente novamente."
  - ❌ "Erro 500: SQLSTATE[...]"
- **Links externos:** deixar claro o destino ("Ouvir no Spotify ↗").
- **Avisos legais:** eventos e direitos autorais sempre visíveis, em linguagem simples.
- **Notícias/destaques:** títulos informativos, sem clickbait; sempre indicar a categoria e o artista/evento envolvido.

---

## 10. Estrutura do CSS (`assets/css/style.css`)

Organizar em blocos comentados, na ordem abaixo:

```css
/* 1. Tokens (custom properties) */
:root {
  --bg: #080808;
  --surface: #121212;
  --surface-2: #1C1C1C;
  --surface-3: #262626;
  --border: #2E2E2E;
  --text: #FFFFFF;
  --text-muted: #B3B3B3;

  --primary: #D90429;
  --primary-hover: #EF233C;
  --on-primary: #FFFFFF;
  --accent: #FF6B7A;
  --focus: #FF6B7A;
  --overlay: rgba(0, 0, 0, 0.82);

  --space-1: 4px;  --space-2: 8px;  --space-3: 12px;
  --space-4: 16px; --space-5: 24px; --space-6: 32px;
  --space-7: 48px; --space-8: 64px; --space-9: 80px;

  --radius-sm: 8px; --radius-md: 12px; --radius-lg: 16px;
  --radius-full: 999px;

  --container: 1120px;
  --transition: 160ms ease-out;
  --shadow-1: 0 1px 2px rgba(0, 0, 0, 0.5);
  --shadow-2: 0 12px 32px rgba(0, 0, 0, 0.6);
  --glow-primary: 0 0 0 1px var(--primary), 0 0 24px rgba(217, 4, 41, 0.25);
}

/* 2. Reset leve e base */
/* 3. Layout (container, header, main, footer) */
/* 4. Tipografia */
/* 5. Componentes (botões, campos, cards, badges, alerts, skeleton) */
/* 6. Home (carrossel, trilhos, seções) */
/* 7. Páginas específicas (catálogo, detalhe, perfil, lançamentos, eventos) */
/* 8. Utilitários (visualmente oculto, centralizar, grid) */
/* 9. Media queries (mobile-first: 600px, 1024px, 1366px) */
/* 10. Preferências do usuário (prefers-reduced-motion) */
```

**Convenções**

- Classes em `kebab-case`, semânticas: `.card-musica`, `.carrossel`, `.carrossel__card`, `.trilho`, `.filtros`, `.empty-state`, `.btn`, `.btn--primario`.
- Um único arquivo `style.css` no MVP; dividir só se passar de ~600 linhas.
- Evitar `!important` e seletores por ID para estilização.
- Não usar estilos inline no HTML, exceto valores dinâmicos inevitáveis (evitar).
- Nomes de imagens/classes em minúsculas, sem espaços (padrão do projeto).
- Cores sempre via tokens; nenhum hex solto no restante do CSS.

---

## 11. Checklist visual antes de concluir uma tela

- [ ] Existe apenas um `<h1>` e a hierarquia de títulos está correta.
- [ ] Cabeçalho, menu e rodapé são os mesmos das outras páginas.
- [ ] A paleta usa apenas preto, vermelho e branco (com neutros), sem cores antigas (violeta/ciano).
- [ ] O vermelho aparece como ação/destaque, não como fundo de seção inteira.
- [ ] Estados de carregando, vazio, sucesso e erro foram previstos e testados.
- [ ] Mensagens em pt-BR, sem termos técnicos e com ação de saída.
- [ ] Textos e dados do banco usam `htmlspecialchars`.
- [ ] Contraste e foco visível conferidos (teclado e leitor de tela).
- [ ] Layout testado em 360 px, 768 px e 1280 px, sem rolagem horizontal.
- [ ] Botões com pelo menos 44 px de altura e rótulos claros.
- [ ] Carrossel: 1 card por vez, setas só no desktop, indicadores acessíveis, sem autoplay.
- [ ] Carrossel: texto legível sobre a imagem em todos os slides (overlay ≥ 60%).
- [ ] Trilhos: rolagem por toque no celular e setas/scroll no desktop; sem barra visual quebrando o layout.
- [ ] Seções da home têm "Ver todos" e carregam de forma independente.
- [ ] Nenhuma seção sugere ranking automático ou personalização inexistente.
- [ ] Links externos abrem em nova aba com `rel="noopener noreferrer"` e indicador ↗.
- [ ] Imagens com `alt`, proporção definida e placeholder quando ausentes.
- [ ] Nenhum botão de recurso futuro "morto" (usar "Em breve" ou remover).
- [ ] CSS carregado sem 404 no console do navegador.

---

## 12. Evolução visual (pós-MVP)

Itens previstos, mas **não implementar agora**:

- Tema de alto contraste ou alternância claro/escuro (tokens já preparados).
- Player fixo (barra inferior) com controles de áudio.
- Botão de favoritar (coração) em cards e detalhe.
- Ranking automático "Mais ouvidas" com contagem de reproduções.
- Personalização real de recomendações (depende de login/histórico).
- Filtros em chips removíveis e ordenação visual.
- Ilustrações próprias para empty states e 404.
- Autoplay opcional no carrossel, com botão de pausa e respeito a `prefers-reduced-motion`.
- Tipografia display própria (fonte self-hosted), se aprovada.

Qualquer adição deve respeitar as regras de `AGENTS.md`: sem frameworks e sem novas dependências sem justificativa registrada.

---

## 13. Decisões pendentes

Itens que precisam de definição antes da implementação:

1. **Elemento gráfico do LZG_YB a adotar** — a referência foi tratada como direção de atitude (preto/vermelho/branco, alto contraste). Confirmar se há símbolo, textura, recorte ou traço específico a incorporar sem copiar a marca.
2. **Logotipo do Geek Music** — definir wordmark (ex.: "Geek" branco + "Music" vermelho, ponto vermelho etc.) e versão para favicon.
3. **Tipografia display** — manter a pilha do sistema no MVP ou aprovar uma fonte self-hosted para títulos.
4. **Origem dos destaques do carrossel** — confirmar se será uma tabela de curadoria (`destaques_home`) apontando para música/artista/evento ou campos de destaque nas tabelas existentes.
5. **Vigência dos destaques** — se haverá data de início/fim para "semana/mês" ou apenas ordem manual.
6. **Como identificar artista independente** — campo booleano no cadastro, seleção manual ou ausência do selo no MVP.
7. **"Músicas populares" sem métrica** — confirmar se a seção entra no MVP com ordem editorial ou se só aparece quando houver contagem de reproduções.
8. **Nome da seção de notícias** — "Destaques", "Novidades da semana" ou outro rótulo que não sugira portal generalista.
9. **Comportamento do carrossel com 1 destaque** — confirmar se o bloco continua ocupando o topo ou se vira um card estático menor.
10. **Atualização do `NAVEGACAO.md`** — o documento ainda descreve a home antiga (hero + CTAs). Precisa ser alinhado à nova estrutura em uma tarefa separada, sem alterar código.

> Esta tarefa alterou **somente** a documentação de design. Nenhum arquivo PHP, CSS, HTML ou JavaScript foi modificado.
