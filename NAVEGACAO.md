# NAVEGACAO.md — Geek Music (MVP)

Documento de navegação e telas da primeira versão do Geek Music.
Base: `PRODUCT.md` (seção 7 — MVP), `PLANO.md` (Fases 1 a 4) e `DESIGN.md` (identidade visual e estrutura da home).

**Escopo deste documento:** telas públicas do MVP, campos, botões, mensagens e estados de interface. Login, favoritos, ranking automático, player integrado e área do artista **não** fazem parte do MVP (ver seção 16).

---

## 1. Mapa de telas

| # | Tela | Arquivo | Acesso | Objetivo |
|---|------|---------|--------|----------|
| 1 | Início (Home) | `index.php` | Menu: **Início** | Apresentar a plataforma e conduzir à descoberta por destaques, recomendações, artistas, populares, lançamentos e eventos |
| 2 | Catálogo de músicas | `pages/musicas.php` | Menu: **Músicas** / busca / links "Ver catálogo" | Listar, buscar e filtrar músicas |
| 3 | Detalhe da música | `pages/musica.php?id=...` | Cards de música / carrossel / perfil | Mostrar dados da música e links oficiais para ouvir |
| 4 | Artistas | `pages/artistas.php` | Menu: **Artistas** / link "Ver artistas" | Listar artistas cadastrados |
| 5 | Perfil do artista | `pages/artista.php?id=...` | Card de artista / carrossel / detalhe da música | Mostrar dados do artista e suas músicas |
| 6 | Lançamentos e novos artistas | `pages/lancamentos.php` | Menu: **Lançamentos** / carrossel / seção da home | Divulgar lançamentos e novos artistas |
| 7 | Shows e eventos | `pages/eventos.php` | Menu: **Eventos** / carrossel / seção da home | Divulgar eventos com data, local e link oficial |
| 8 | Página não encontrada / erro | `includes/` (bloco reutilizável) | Qualquer URL inválida | Explicar o problema e oferecer saída |

> **Fora do MVP:** cadastro/login, favoritos, painel administrativo público, ranking automático por reproduções, player de áudio próprio, recomendações personalizadas e páginas de "notícia" editorial.

---

## 2. Fluxo principal de navegação

```text
                         ┌──────────────────────────┐
                         │  1. Home                 │
                         │  carrossel + seções      │
                         └────────────┬─────────────┘
      ┌─────────────┬────────────┬────────┴─────────┬──────────────┐
      ▼             ▼            ▼                  ▼              ▼
┌───────────┐ ┌───────────┐ ┌──────────┐ ┌────────────────┐ ┌──────────┐
│2. Catálogo│ │4. Artistas│ │6. Lançam.│ │7. Eventos      │ │Link ext. │
│(busca/    │ │           │ │+ novos   │ │(shows)         │ │oficial   │
│filtros)   │ │           │ │artistas  │ │                │ │(nova aba)│
└─────┬─────┘ └─────┬─────┘ └────┬─────┘ └────────────────┘ └──────────┘
      │             │            │
      ▼             ▼            ▼
┌───────────┐ ┌────────────┐
│3. Detalhe │ │5. Perfil do│
│ da música │◄┤  artista   │
└─────┬─────┘ └────────────┘
      │
      ▼
Link externo oficial (Spotify, YouTube, Deezer...)
abre em nova aba — usuário permanece no Geek Music
```

### Caminho principal (jornada feliz)

1. Usuário abre a **Home** e vê o carrossel de destaques.
2. No carrossel, identifica a categoria (Lançamento, Novo artista ou Show) e clica em **Ver detalhe**.
3. O destino depende da categoria: **Detalhe da música**, **Perfil do artista** ou **Eventos**.
4. Se chegou a um detalhe/perfil, clica em **Ouvir em [plataforma]** (link externo) ou navega para o artista/música relacionada.
5. Volta à Home pelo menu e explora a seção **Recomendações** ou **Músicas populares**.
6. Clica em **Ver catálogo** (ou menu **Músicas**), busca por nome e aplica filtros.
7. Abre um card, vê o detalhe e segue para o perfil do artista.
8. Em qualquer página, o menu e o rodapé permitem recomeçar o fluxo.

### Caminhos alternativos

- Home → seção **Artistas em destaque** → **Ver todos** → Perfil do artista → Músicas.
- Home → seção **Lançamentos recentes** → **Ver todos** → Lançamentos.
- Home → seção **Shows e eventos** → **Ver todos** → Eventos → link oficial do evento.
- Home → busca no cabeçalho → Catálogo com termo preenchido.
- Catálogo com filtro sem resultado → mensagem de vazio → **Limpar filtros**.
- URL com `id` inválido → tela de erro amigável → **Voltar ao catálogo** / **Ir para a Home**.

---

## 3. Elementos globais (todas as telas)

### 3.1 Cabeçalho

| Elemento | Descrição | Comportamento |
|----------|-----------|---------------|
| Logo / nome | "Geek Music", link para a Home | Sempre visível; no mobile fica à esquerda |
| Menu | Início, Músicas, Artistas, Lançamentos, Eventos | Página atual destacada (`aria-current="page"`) |
| Menu mobile | Botão hambúrguer | Abre/fecha o menu; sem dependência de framework; fecha com `Esc`, clique fora ou ao navegar |
| Pesquisa | Campo de busca com rótulo acessível | No desktop fica no cabeçalho; no mobile pode abrir abaixo do cabeçalho. Ao enviar, leva para `musicas.php?q=termo` |

**Regras**
- Cabeçalho pode ser fixo no topo (`sticky`) com fundo escuro e borda inferior discreta.
- O campo de pesquisa busca música, artista ou obra relacionada (conforme suporte do catálogo no MVP).
- O menu não inclui itens de recursos fora do MVP (login, favoritos, player).

### 3.2 Rodapé

- Nome do projeto e frase curta ("Música geek em um só lugar").
- Links do menu principal.
- Aviso: "O Geek Music divulga conteúdos e eventos de terceiros. Não somos organizadores nem responsáveis pela venda de ingressos."
- Aviso de direitos: "Não hospedamos áudio sem autorização. Os links levam às plataformas oficiais."

### 3.3 Mensagens padrão do sistema

| Tipo | Uso | Tom / exemplo |
|------|-----|----------------|
| Carregando | Enquanto o conteúdo é carregado | "Carregando músicas..." / skeleton nos cards |
| Lista vazia (sem dados) | Banco sem registros | "Ainda não há músicas cadastradas. Volte em breve." |
| Busca vazia | Filtro sem resultado | "Nenhuma música encontrada para "termo". Tente outro termo ou limpe os filtros." |
| Sucesso | Ação concluída (ex.: filtro aplicado) | "Filtros aplicados." |
| Erro de validação | Entrada inválida | "Informe um termo com pelo menos 2 caracteres." |
| Erro de sistema | Falha de conexão/consulta | "Não foi possível carregar o conteúdo agora. Tente novamente." |
| Não encontrado | `id` inexistente/inválido | "Não encontramos esta música." + botão de saída |
| Atenção | Situação que exige cuidado, sem ser erro | "Evento passado." / "Link oficial ainda não disponível." |

**Regras de mensagem**

- Sempre em português (pt-BR), sem termos técnicos ("erro 500", "SQL").
- Escapar todo texto vindo do usuário/busca com `htmlspecialchars` (evita XSS na mensagem).
- Mensagens de erro de sistema nunca expõem detalhes do banco.
- Erros de sistema têm sempre um botão de ação: **Tentar novamente** ou **Voltar**.
- Estados semânticos são comunicados por texto/ícone, não apenas por cor (alinhado ao DESIGN.md).

---

## 4. Tela 1 — Início (Home)

**Objetivo:** apresentar a plataforma e levar rapidamente à descoberta de músicas, artistas, lançamentos e eventos.

### 4.1 Ordem das seções

| # | Seção | Função principal | Limite sugerido |
|---|-------|------------------|-----------------|
| 1 | Cabeçalho e navegação | Acesso global e busca | — |
| 2 | Carrossel de destaques | Curadoria editorial da semana/mês | 3–6 cards |
| 3 | Recomendações | Descoberta de músicas selecionadas pela curadoria | até 8 cards |
| 4 | Artistas em destaque | Visibilidade para artistas, priorizando independentes | até 6 cards |
| 5 | Músicas populares | Descoberta rápida por ordem editorial manual | até 8 itens |
| 6 | Lançamentos recentes | Atualidade de singles/EPs/álbuns | até 6 cards |
| 7 | Shows e eventos | Divulgação informativa de eventos | até 3 cards |
| 8 | Rodapé | Links e avisos legais | — |

**Regras de escopo**
- Apenas conteúdos previstos no PRODUCT: músicas, artistas, lançamentos/novos artistas e eventos.
- "Recomendações" e "Músicas populares" são **curadoria editorial/manual** no MVP — sem personalização por usuário e sem ranking automático por reproduções.
- Não exibir contadores de reprodução nem posição automática enquanto não houver métrica.
- O carrossel não cria editoria de notícias gerais.
- Máximo de 6 blocos de conteúdo após o carrossel.

### 4.2 Carrossel de destaques

#### Conteúdo de cada card

| Elemento | Regra |
|----------|-------|
| Imagem de fundo | Imagem do destaque com sobreposição escura para legibilidade |
| Categoria | Exatamente uma: **Lançamento**, **Novo artista** ou **Show** |
| Título | Curto, informativo, até 2 linhas |
| Descrição | Curta, até 2 linhas |
| CTA | Um único botão: "Ver lançamento", "Ver artista" ou "Ver evento" |
| Destino | Conteúdo existente: detalhe da música, perfil do artista ou página de eventos. Não criar página de artigo no MVP |
| Prioridade | Definida pela administração; priorizar novidades da semana/mês |

#### Comportamento

| Recurso | Mobile | Desktop |
|---------|--------|---------|
| Navegação | Toque horizontal (scroll-snap) | Setas laterais |
| Setas | Ocultas | Visíveis; desabilitadas nos extremos |
| Indicadores | Pontos/barras abaixo do card | Pontos/barras abaixo do card |
| Teclado | `Tab` alcança indicadores e CTA | `Tab` alcança setas, indicadores e CTA |
| Autoplay | Não | Não |

**Regras**
- Mostrar 1 card por vez.
- Indicadores mostram a posição atual (ex.: "2 de 5").
- Sem loop obrigatório no MVP.
- Sem autoplay.
- Com 1 destaque: mostrar card estático sem setas e sem indicadores.

#### Estados do carrossel

| Estado | Comportamento | Mensagem / ação |
|--------|---------------|-----------------|
| Carregando | Skeleton de um card grande + placeholders de indicadores | — |
| Vazio | Bloco compacto no lugar do carrossel | "Nenhum destaque publicado ainda." + **Ver catálogo** |
| Sucesso | Cards navegáveis com CTA | — |
| Erro | Bloco compacto com aviso | "Não foi possível carregar os destaques." + **Tentar novamente** |

### 4.3 Seções de conteúdo

#### Recomendações

| Elemento | Detalhe |
|----------|---------|
| Conteúdo | Músicas selecionadas manualmente pela administração |
| Card | Capa, título, artista, gênero; clique abre detalhe |
| CTA da seção | **Ver catálogo** |
| Link "Ver todos" | Não usar nome enganoso; usar **Ver catálogo** |

#### Artistas em destaque

| Elemento | Detalhe |
|----------|---------|
| Conteúdo | Artistas selecionados pela administração, priorizando independentes |
| Card | Foto/placeholder, nome, gêneros, selo "Independente" quando aplicável |
| CTA da seção | **Ver todos os artistas** → `pages/artistas.php` |

#### Músicas populares

| Elemento | Detalhe |
|----------|---------|
| Conteúdo | Músicas em ordem editorial manual (sem contagem de plays no MVP) |
| Card | Capa, título, artista; ação **Ouvir ↗** e/ou abrir detalhe |
| CTA da seção | **Ver catálogo** |
| Observação | Não mostrar número de reproduções nem "ranking automático" |

#### Lançamentos recentes

| Elemento | Detalhe |
|----------|---------|
| Conteúdo | Singles, EPs e álbuns mais recentes |
| Card | Capa, título, artista, tipo, data, **Ouvir ↗** / **Ver detalhes** |
| CTA da seção | **Ver todos os lançamentos** → `pages/lancamentos.php` |

#### Shows e eventos

| Elemento | Detalhe |
|----------|---------|
| Conteúdo | Próximos eventos, ordenados por data crescente |
| Card | Data, nome, atração, local, link oficial quando houver |
| CTA da seção | **Ver todos os eventos** → `pages/eventos.php` |
| Aviso | "O Geek Music apenas divulga eventos. Não somos organizadores nem responsáveis pela venda de ingressos." |

### 4.4 Botões e links da Home

- CTA do carrossel → destino do destaque (música/artista/eventos).
- **Ver catálogo** → `pages/musicas.php`.
- **Ver todos os artistas** → `pages/artistas.php`.
- **Ver todos os lançamentos** → `pages/lancamentos.php`.
- **Ver todos os eventos** → `pages/eventos.php`.
- Cards de música → `pages/musica.php?id=...`.
- Cards de artista → `pages/artista.php?id=...`.
- Links externos (ouvir/ingresso) → nova aba.

### 4.5 Estados da Home

| Estado | Comportamento | Mensagem / ação |
|--------|---------------|-----------------|
| Carregando | Cabeçalho visível; carrossel e seções com skeleton próprio | — |
| Vazio (destaques) | Carrossel compacto com aviso; demais seções continuam | "Nenhum destaque publicado ainda." + **Ver catálogo** |
| Vazio (seção opcional) | Recomendações / Artistas em destaque / Populares sem dados podem ser ocultadas | — |
| Vazio (seção informativa) | Lançamentos e Eventos mostram mensagem curta quando vazios | "Nenhum lançamento recente." / "Nenhum evento divulgado no momento." |
| Sucesso | Seções na ordem definida, com limites respeitados | — |
| Erro parcial | Falha afeta apenas a seção correspondente | "Não foi possível carregar esta seção." + **Tentar novamente** |
| Erro total | Mensagem geral no conteúdo principal | "Não foi possível carregar a página agora." + **Tentar novamente** |

### 4.6 Desenho simples da Home

**Mobile (≤ 599 px)**

```text
┌───────────────────────────┐
│ Geek Music      🔍   ☰    │
├───────────────────────────┤
│ NOVIDADES DA SEMANA       │
│ Destaques                 │
│ ┌───────────────────────┐ │
│ │ [imagem de fundo]     │ │
│ │ [LANÇAMENTO]          │ │
│ │ Título da notícia     │ │
│ │ Descrição curta...    │ │
│ │ [Ver lançamento →]    │ │
│ └───────────────────────┘ │
│      ●  ○  ○  ○           │
├───────────────────────────┤
│ Recomendações  Ver catálogo│
│ ┌────┐ ┌────┐ ┌────┐     │
│ │capa│ │capa│ │capa│ →   │
│ └────┘ └────┘ └────┘     │
├───────────────────────────┤
│ Artistas em destaque      │
│ Ver todos →               │
│ ┌────┐ ┌────┐ ┌────┐     │
│ │foto│ │foto│ │foto│ →   │
│ └────┘ └────┘ └────┘     │
├───────────────────────────┤
│ Músicas populares         │
│ ┌───────────────────────┐ │
│ │ [capa] Título         │ │
│ │ Artista      [Ouvir ↗]│ │
│ └───────────────────────┘ │
├───────────────────────────┤
│ Lançamentos recentes      │
│ Ver todos →               │
│ ┌────────┐ ┌────────┐     │
│ │ [capa] │ │ [capa] │     │
│ └────────┘ └────────┘     │
├───────────────────────────┤
│ Shows e eventos           │
│ ┌───────────────────────┐ │
│ │ 20/01  Evento         │ │
│ │ Local · Atração       │ │
│ └───────────────────────┘ │
├───────────────────────────┤
│ Rodapé                    │
└───────────────────────────┘
```

**Desktop (≥ 1024 px)**

```text
┌──────────────────────────────────────────────────────────────────┐
│ Geek Music   Início  Músicas  Artistas  Lançamentos  Eventos 🔍  │
├──────────────────────────────────────────────────────────────────┤
│ Destaques                                            Ver todos → │
│ ┌──────────────────────────────────────────────────────────────┐ │
│ │ [imagem de fundo + overlay]                                  │ │
│ │ [SHOW]                                                       │ │
│ │ Título grande da notícia                                     │ │
│ │ Descrição curta                                              │ │
│ │ [Ver evento →]                                       ‹   ›   │ │
│ └──────────────────────────────────────────────────────────────┘ │
│                        ●   ○   ○   ○                             │
├──────────────────────────────────────────────────────────────────┤
│ Recomendações                                        Ver catálogo │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐          │
│ │ capa   │ │ capa   │ │ capa   │ │ capa   │ │ capa   │   →      │
│ └────────┘ └────────┘ └────────┘ └────────┘ └────────┘          │
├──────────────────────────────────────────────────────────────────┤
│ Artistas em destaque                                Ver todos →  │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐                      │
│ │ foto   │ │ foto   │ │ foto   │ │ foto   │   →                  │
│ └────────┘ └────────┘ └────────┘ └────────┘                      │
├──────────────────────────────────────────────────────────────────┤
│ Músicas populares                                    Ver catálogo │
│ [capa] Título · Artista                                  [Ouvir] │
├──────────────────────────────────────────────────────────────────┤
│ Lançamentos recentes                                Ver todos →  │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐                      │
│ └────────┘ └────────┘ └────────┘ └────────┘                      │
├──────────────────────────────────────────────────────────────────┤
│ Shows e eventos                                     Ver todos →  │
│ ┌─────────────────────────┐ ┌─────────────────────────┐          │
│ └─────────────────────────┘ └─────────────────────────┘          │
├──────────────────────────────────────────────────────────────────┤
│ Rodapé + avisos legais                                           │
└──────────────────────────────────────────────────────────────────┘
```

---
## 5. Tela 2 — Catálogo de músicas

**Objetivo:** listar, buscar e filtrar músicas.

### Filtros e campos

| Campo | Tipo | Regras |
|-------|------|--------|
| Busca | `input type="search"` | Nome da música ou do artista; 2–60 caracteres; ignora espaços extras |
| Gênero | `<select>` | Opções vindas da tabela `generos` + "Todos" |
| Obra relacionada | `<select>` ou `<input>` | Anime, jogo, filme, série etc. + "Todas" |
| Ordem (opcional) | `<select>` | "Mais recentes" (padrão), "A–Z" |

> Consulta ao banco **sempre** com prepared statements. Os filtros combinam com `AND`; campos vazios não restringem a busca.

### Botões

- **Filtrar** (submit) — aplica os filtros via GET.
- **Limpar filtros** — volta para `musicas.php` sem parâmetros.
- **Ouvir** (no card) — link externo, nova aba.
- Card / título — abre o detalhe.

### Card de música

```text
┌─────────────────────────────┐
│ [capa / placeholder]        │
│ Título da música            │
│ Artista · Gênero            │
│ Obra relacionada (se houver)│
│ [Ouvir ↗]   [Detalhes →]    │
└─────────────────────────────┘
```

### Estados

| Estado | Comportamento | Mensagem |
|--------|---------------|----------|
| Carregando | Skeleton de 6 cards + "Carregando músicas..." | "Carregando músicas..." |
| Lista vazia (sem registros) | Área de resultado com ícone e CTA | "Ainda não há músicas cadastradas. Volte em breve." |
| Busca vazia (sem resultado) | Mantém os filtros preenchidos e mostra CTA **Limpar filtros** | "Nenhuma música encontrada para “termo”. Tente outro termo ou limpe os filtros." |
| Sucesso | Grade de cards + contador | "Mostrando 12 músicas" |
| Sucesso com filtro | Contador reflete o filtro | "3 músicas encontradas para “anime”" |
| Erro de consulta | Aviso no topo, filtros continuam visíveis | "Não foi possível carregar o catálogo. Tente novamente." + **Tentar novamente** |
| Erro de validação | Aviso junto ao campo de busca | "Digite um termo com pelo menos 2 caracteres." |

### Regras de URL

- Filtros persistem na URL: `musicas.php?q=naruto&genero=rock&obra=Naruto&pagina=2`.
- Recarregar a página mantém os filtros.
- Paginação: 12 itens por página; links **Anterior / Próxima**; se só houver uma página, não mostrar paginação.

---

## 6. Tela 3 — Detalhe da música

**Objetivo:** mostrar todos os dados da música e o caminho para ouvi-la legalmente.

### Conteúdo / campos (somente leitura)

| Campo | Obrigatório | Observação |
|-------|-------------|------------|
| Capa | Não | Placeholder quando ausente |
| Título | Sim | `<h1>` |
| Artista | Sim | Link para o perfil |
| Gênero | Sim | Badge |
| Obra relacionada | Não | Ex.: "Anime: Naruto" |
| Álbum / ano | Não | Quando houver |
| Descrição | Não | Texto curto (até ~600 caracteres) |
| Links para ouvir | Não* | Spotify, YouTube, Deezer etc. |

\* Se não houver link, exibir aviso: "Link para ouvir ainda não disponível."

### Botões

- **Ouvir em [plataforma]** — externo, `target="_blank"` + `rel="noopener noreferrer"`.
- **Ver artista** → perfil.
- **Voltar ao catálogo** → `musicas.php`.
- *(Futuro)* **Favoritar** — fora do MVP.

### Estados

| Estado | Comportamento | Mensagem |
|--------|---------------|----------|
| Carregando | Skeleton do cabeçalho + blocos | "Carregando música..." |
| Sucesso | Todos os dados e links | — |
| Sem link externo | Botão desabilitado/oculto + nota | "Link para ouvir ainda não disponível." |
| `id` ausente | Redireciona para o catálogo com aviso | "Escolha uma música no catálogo." |
| `id` inválido/não numérico | Tela de não encontrado (sem erro fatal) | "Não encontramos esta música." + **Ir para o catálogo** |
| `id` inexistente | Tela de não encontrado | "Esta música pode ter sido removida." + **Ir para o catálogo** |
| Erro de sistema | Aviso no lugar do conteúdo | "Não foi possível carregar esta música. Tente novamente." |

---

## 7. Tela 4 — Artistas

**Objetivo:** listar artistas cadastrados.

### Campos e botões

| Campo | Tipo | Regras |
|-------|------|--------|
| Buscar artista (opcional) | `input type="search"` | Filtra por nome; 2–60 caracteres |
| Botão **Buscar** | submit | Atualiza a lista |
| Botão **Limpar** | link | Volta à lista completa |
| Card do artista | link | Abre o perfil |

### Card de artista

```text
┌─────────────────────────────┐
│ [foto / inicial do nome]    │
│ Nome do artista             │
│ 4 músicas · rock, metal     │
│ [Ver perfil →]              │
└─────────────────────────────┘
```

### Estados

| Estado | Comportamento | Mensagem |
|--------|---------------|----------|
| Carregando | Skeleton de cards | "Carregando artistas..." |
| Lista vazia | Aviso + CTA para o catálogo | "Ainda não há artistas cadastrados." |
| Busca vazia | Mantém termo digitado | "Nenhum artista encontrado para “termo”." |
| Sucesso | Grade de cards + contador | "8 artistas" |
| Erro | Aviso no topo | "Não foi possível carregar os artistas. Tente novamente." |

---

## 8. Tela 5 — Perfil do artista

**Objetivo:** apresentar o artista e reunir suas músicas.

### Conteúdo

| Área | Conteúdo |
|------|----------|
| Cabeçalho do perfil | Foto/placeholder, nome, gêneros, bio curta |
| Links oficiais | Site, Instagram, YouTube, Spotify (externos, nova aba) |
| Seção "Músicas" | Cards das músicas do artista (`WHERE artista_id = ?`) |
| Seção "Outros artistas" (opcional) | Até 3 sugestões para continuar navegando |

### Botões

- **Ouvir em [plataforma]** — externo.
- **Ver detalhes** (card) — detalhe da música.
- **Voltar aos artistas**.
- **Ver todas as músicas do artista** (se houver paginação).

### Estados

| Estado | Comportamento | Mensagem |
|--------|---------------|----------|
| Carregando | Skeleton do cabeçalho + cards | "Carregando artista..." |
| Sucesso | Perfil completo + músicas | — |
| Sem músicas | Seção vazia com CTA | "Este artista ainda não tem músicas cadastradas." |
| Sem links oficiais | Bloco de links oculto | "Links oficiais ainda não cadastrados." |
| `id` inválido/inexistente | Tela de não encontrado | "Não encontramos este artista." + **Ver todos os artistas** |
| Erro de sistema | Aviso no topo | "Não foi possível carregar este artista. Tente novamente." |

---

## 9. Tela 6 — Lançamentos e novos artistas

**Objetivo:** mostrar novidades de música geek.

### Estrutura

- **Abas ou seções:** "Lançamentos" | "Novos artistas".
- **Lançamento:** capa, título, artista, tipo (single/álbum/EP), data de lançamento, link para ouvir.
- **Novo artista:** foto, nome, gênero, frase curta de apresentação, link do perfil.

### Campos e botões

| Elemento | Tipo | Regras |
|----------|------|--------|
| Aba/seção | link/aba | Mantém o estado na URL (`lancamentos.php?tipo=novos`) |
| **Ver perfil** | link | Perfil do artista |
| **Ouvir** | link externo | Nova aba, `rel="noopener noreferrer"` |
| **Ver detalhes** | link | Detalhe da música (quando for música) |

### Estados

| Estado | Comportamento | Mensagem |
|--------|---------------|----------|
| Carregando | Skeleton das duas seções | "Carregando novidades..." |
| Lista vazia | Aviso único na seção ativa | "Nenhum lançamento divulgado no momento." |
| Sucesso | Lista ordenada por data (mais recente primeiro) | — |
| Erro | Aviso no topo | "Não foi possível carregar os lançamentos. Tente novamente." |

---

## 10. Tela 7 — Shows e eventos

**Objetivo:** divulgar eventos com informações verificáveis.

### Card de evento

| Campo | Obrigatório | Observação |
|-------|-------------|------------|
| Nome do evento | Sim | — |
| Artista / atração | Sim | Pode ter vários |
| Data e hora | Sim | Formato pt-BR: `dd/mm/aaaa · hh:mm` |
| Local / cidade | Sim | Nome do local + cidade/UF |
| Link oficial | Não | Ingressos/informações; externo |
| Descrição curta | Não | Até ~300 caracteres |
| Selo "Evento passado" | — | Aplicado automaticamente pela data |

### Ordenação e filtros

- Ordem padrão: **data crescente** (próximos primeiro).
- Eventos passados: ocultos por padrão ou agrupados ao final, com selo.
- Filtro opcional por mês/cidade — somente se implementado na Fase 3; caso contrário, não exibir.

### Botões

- **Mais informações** / **Ingressos** (externo).
- **Ver artista** (quando aplicável).
- **Ver todos os eventos** (na home).

### Estados

| Estado | Comportamento | Mensagem |
|--------|---------------|----------|
| Carregando | Skeleton de cards | "Carregando eventos..." |
| Lista vazia | Aviso + CTA para o catálogo | "Nenhum evento divulgado no momento. Volte em breve." |
| Sucesso | Cards ordenados por data | — |
| Evento sem link | Selo "Informações em breve" | "Link oficial ainda não disponível." |
| Erro | Aviso no topo | "Não foi possível carregar os eventos. Tente novamente." |

> **Aviso obrigatório na página:** "O Geek Music apenas divulga eventos. Não somos organizadores nem responsáveis pela venda de ingressos."

---

## 11. Tela 8 — Não encontrado / erro

Usada para `id` inválido, página inexistente ou falha de conexão.

| Elemento | Conteúdo |
|----------|----------|
| Título | "Página não encontrada" ou "Não encontramos esta música/artista" |
| Texto | Explicação curta, sem detalhes técnicos |
| Ações | **Ir para o catálogo**, **Voltar para a Home** |
| Código HTTP | `404` (não encontrado) / `500` (erro interno, sem detalhes) |

**Regra:** nenhum `id` inválido pode gerar erro fatal do PHP, página em branco ou stack trace visível.

---



## 12. Desenho simples das telas internas (mobile e desktop)

**Abordagem:** mobile-first, 1 coluna no celular, grade de 2–3 colunas no computador. Cabeçalho fixo opcional; menu vira botão hambúrguer no mobile. Sem dependências de framework.

### 12.1 Catálogo — celular

```text
┌───────────────────────────┐
│ Geek Music          ☰     │
├───────────────────────────┤
│ Músicas                   │
│ ┌───────────────────────┐ │
│ │ 🔍 Buscar música...   │ │
│ └───────────────────────┘ │
│ Gênero  [ Todos      ▾ ]  │
│ Obra    [ Todas      ▾ ]  │
│ [ Filtrar ] [ Limpar ]    │
├───────────────────────────┤
│ 12 músicas                │
│ ┌───────────────────────┐ │
│ │ [capa] Título         │ │
│ │ Artista · Gênero      │ │
│ │ Obra: Naruto          │ │
│ │ [Ouvir ↗] [Detalhes →]│ │
│ └───────────────────────┘ │
│ ...                       │
│ [ Anterior ]  [ Próxima ] │
└───────────────────────────┘
```

### 12.2 Detalhe da música — celular

```text
┌───────────────────────────┐
│ Geek Music          ☰     │
├───────────────────────────┤
│ Início › Músicas › Título │
│ ┌───────────────────────┐ │
│ │       [capa]          │ │
│ └───────────────────────┘ │
│ Título                    │
│ Artista (link)            │
│ [rock] [Anime: Naruto]    │
│ Descrição curta...        │
│                           │
│ [ Ouvir no Spotify ↗ ]    │
│ [ Ouvir no YouTube ↗ ]    │
│ [ Ver artista ]           │
│ [ ← Voltar ao catálogo ]  │
└───────────────────────────┘
```

### 12.3 Perfil do artista — celular

```text
┌───────────────────────────┐
│ Geek Music          ☰     │
├───────────────────────────┤
│ ┌─────┐ Nome do artista   │
│ │foto │ rock · metal      │
│ └─────┘ [Independente]    │
│ Bio curta do artista...   │
│ [Site ↗] [Instagram ↗]    │
├───────────────────────────┤
│ Músicas (4)               │
│ ┌───────────────────────┐ │
│ │ [capa] Título         │ │
│ │ [Ouvir ↗] [Detalhes →]│ │
│ └───────────────────────┘ │
│ ...                       │
└───────────────────────────┘
```

### 12.4 Regras de layout responsivo

| Faixa | Largura | Grade | Menu | Observações |
|-------|---------|-------|------|-------------|
| Celular | até 599 px | 1 coluna | Hambúrguer | Botões ocupam a largura; filtros empilhados; carrossel 1 card por vez |
| Tablet | 600–1023 px | 2 colunas | Hambúrguer ou menu compacto | Filtros em linha quando couber; carrossel com espiada do próximo |
| Desktop | ≥ 1024 px | 3 colunas | Menu horizontal | Conteúdo centralizado, largura máx. ~1120 px; carrossel com setas |
| Desktop amplo | ≥ 1366 px | 4 colunas (catálogo) | Menu horizontal | Mantém largura máxima para leitura |

- Área de toque mínima: **44 × 44 px**.
- Nunca usar rolagem horizontal na página (exceto trilhos/carrossel com `scroll-snap`).
- Imagens com `max-width: 100%` e proporção fixa (ex.: 1:1 ou 16:9) para evitar "pulos" de layout.
- Fontes em `rem`; texto base 16 px.

---

## 13. Matriz resumida de estados

| Tela / bloco | Carregando | Vazio | Sucesso | Erro |
|--------------|-----------|-------|---------|------|
| Home — carrossel | Skeleton de card grande | "Nenhum destaque publicado ainda." | Cards navegáveis | Aviso + tentar novamente |
| Home — recomendações | Skeleton de trilho | Oculta seção | Trilho com cards | Aviso na seção |
| Home — artistas em destaque | Skeleton de trilho | Oculta seção | Trilho com cards | Aviso na seção |
| Home — músicas populares | Skeleton de lista | Oculta seção | Lista/trilho | Aviso na seção |
| Home — lançamentos recentes | Skeleton | "Nenhum lançamento recente." | Cards por data | Aviso na seção |
| Home — eventos | Skeleton | "Nenhum evento divulgado no momento." | Cards por data | Aviso na seção |
| Catálogo | Skeleton + texto | "Nenhuma música encontrada" | Grade + contador | Aviso + tentar novamente |
| Detalhe da música | Skeleton | — | Dados + links | Não encontrado / aviso |
| Artistas | Skeleton | "Ainda não há artistas" | Grade + contador | Aviso + tentar novamente |
| Perfil do artista | Skeleton | "Sem músicas cadastradas" | Perfil + músicas | Não encontrado / aviso |
| Lançamentos | Skeleton | "Nenhum lançamento" | Lista por data | Aviso + tentar novamente |
| Eventos | Skeleton | "Nenhum evento no momento" | Cards por data | Aviso + tentar novamente |

> **Nota técnica:** as páginas são renderizadas no servidor (PHP). O estado "carregando" acontece durante a requisição; skeletons só são necessários se houver carregamento assíncrono (JS/AJAX) ou em conexões lentas. O carrossel e os trilhos usam rolagem nativa; setas/indicadores do carrossel são melhoria progressiva.

---

## 14. Regras de navegação e acessibilidade

- Todo item de menu leva a uma página existente (sem link quebrado) — critério P4.1.
- Página atual destacada visualmente e com `aria-current="page"`.
- Foco visível em links e botões; navegação completa por teclado.
- Links externos: `target="_blank"` + `rel="noopener noreferrer"` + indicador visual "↗" e texto acessível "(abre em nova aba)".
- Breadcrumb nas telas de detalhe: `Início › Músicas › Título`.
- Títulos de página únicos (`<title>` e `<h1>`) para orientar o usuário.
- Mensagens de erro associadas ao campo (`aria-describedby`) e anunciadas em `role="alert"`.
- Voltar sempre é possível: menu, breadcrumb ou botão explícito.
- Carrossel: região rotulada (`aria-roledescription="carrossel"`), slides numerados, indicadores com `aria-label`, sem autoplay.
- Trilhos: navegáveis por teclado, com rolagem horizontal controlada e sem depender de gesto de arrastar.

---

## 15. Alinhamento com o DESIGN.md

| Decisão de design | Reflexo na navegação |
|-------------------|----------------------|
| Identidade preto/vermelho/branco | Cabeçalho, botões e indicadores devem seguir os tokens do DESIGN.md (sem violeta/ciano) |
| Home com 6 blocos após o carrossel | Seções e ordem fixadas na seção 4.1 |
| Carrossel sem autoplay | Sem troca automática; controle por toque, setas e indicadores |
| Carrossel sem página de artigo | CTA leva a música, artista ou eventos existentes |
| Recomendações e populares editoriais | Nenhum texto de "para você" ou contagem de plays |
| Artistas independentes em destaque | Selo "Independente" quando aplicável; prioridade editorial |
| Links externos claros | Botões "Ouvir em..." e "Ingressos" sempre identificados |

---


## 16. Telas e fluxos planejados - cadastro e aprovação de artistas (pós-MVP)

> **Status:** documentação de planejamento. Não implementar no MVP atual e não criar arquivos de código nesta etapa. As telas abaixo só devem ser desenvolvidas após a fase pública do MVP, conforme prioridade do PRODUCT.md.

### 16.1 Regras de navegação (obrigatórias)

- Artista **não aprovado** não publica conteúdo e não acessa ações de publicação.
- Após a aprovação do cadastro do artista, suas músicas podem ser publicadas diretamente pelo painel, **sem aprovação administrativa individual por música**.
- A administração continua responsável pela seleção dos destaques do carrossel da Home.
- Toda rejeição de **cadastro de artista** deve exibir motivo ao artista.
- A administração pode remover/ocultar conteúdos publicados que violem as regras (IA, direitos autorais, links inválidos, fora do foco geek).
- Links externos de comprovação devem abrir em nova aba (	arget="_blank" rel="noopener noreferrer").
### 16.2 Mapa das novas telas

| # | Tela | Acesso | Objetivo |
|---|------|--------|----------|
| A1 | Cadastro de artista | Cabeçalho (quando habilitado): **Criar conta** | Criar conta e enviar solicitação de avaliação |
| A2 | Login | Cabeçalho: **Entrar** | Autenticar artista/administrador |
| A3 | Área de avaliação do cadastro | Após login do artista | Mostrar status: pendente, aprovado ou rejeitado |
| A4 | Painel do artista aprovado | Após login + status aprovado | Gerenciar músicas publicadas e perfil |
| A5 | Formulário de cadastro de música | Painel do artista | Cadastrar música e metadados |
| A6 | Envio de capa e links externos | Etapa do formulário/cadastro | Anexar capa e informar plataformas oficiais |
| A7 | Painel administrativo — artistas | Login admin | Analisar solicitações de artistas |
| A8 | Aprovação/rejeição de artista com justificativa | Painel admin | Registrar decisão e motivo |

### 16.3 Fluxo - cadastro e avaliação do artista

`	ext
[Visitante] -> Cadastro de artista -> Envia solicitação
    -> Status: PENDENTE (aguardando administração)
        -> APROVADO  -> Acessa painel do artista
        -> REJEITADO -> Vê motivo -> (se habilitado) corrige e reenvia
`

#### A1 - Cadastro de artista

| Campo | Tipo | Obrigatório | Regras |
|-------|------|-------------|--------|
| Nome artístico | texto | Sim | 2-80 caracteres |
| E-mail | e-mail | Sim | Único; formato válido |
| Senha | senha | Sim | Mínimo 8 caracteres (definir política final) |
| Confirmar senha | senha | Sim | Deve coincidir |
| Link do canal no YouTube | URL | Sim | Deve permitir verificar inscritos |
| Link da música com 10 mil+ visualizações | URL | Sim | Deve permitir verificar visualizações |
| Links de plataformas externas | URL (lista) | Não | Spotify/YouTube/Deezer etc. |
| Usou IA na produção musical? | rádio (Sim/Não) | Sim | Se "Sim", bloqueia envio (IA não aceita) |
| Declaração de veracidade | checkbox | Sim | Obrigatória para enviar |
| Aceite das regras | checkbox | Sim | Obrigatório |

**Botões:** **Enviar para avaliação**, **Cancelar**.
**Mensagens:** sucesso ("Solicitação enviada. Aguarde a avaliação da administração."), erro de validação por campo, erro de sistema.
**Estados:** carregando (envio), validação, sucesso, erro. Usuário não aprovado permanece sem acesso de publicação.

#### A2 - Login

| Campo | Tipo | Obrigatório |
|-------|------|-------------|
| E-mail | e-mail | Sim |
| Senha | senha | Sim |

**Botões:** **Entrar**, **Criar conta**, **Esqueci minha senha** (se implementado).
**Estados:** erro de credencial ("E-mail ou senha inválidos." - sem indicar qual), conta pendente/rejeitada redireciona para A3, conta aprovada redireciona para A4, admin redireciona para A7.

#### A3 - Área de avaliação do cadastro

| Status | Exibição | Ações |
|--------|----------|-------|
| Pendente | "Sua solicitação está em análise." + data de envio | **Sair**; sem botão de publicar |
| Aprovado | "Seu cadastro foi aprovado." + data da decisão | **Ir para o painel do artista** |
| Rejeitado | "Seu cadastro foi rejeitado." + motivo da administração + data | **Ver motivo**; **Editar e reenviar** (se habilitado) |

**Campos exibidos:** nome artístico, e-mail, links enviados, declaração de IA, status, motivo (quando rejeitado).

### 16.4 Fluxo - painel e publicação de música (artista aprovado)

`	ext
Artista aprovado -> Painel -> Nova música
    -> Preenche dados + capa + links + declaração de IA
    -> Clica em Publicar
    -> Música fica disponível publicamente no catálogo/perfil
`

#### A4 - Painel do artista aprovado

- Resumo: status da conta (Aprovado), total de músicas publicadas.
- Lista de músicas publicadas (título, data, links, capa).
- **Botões:** **Cadastrar nova música**, **Editar** (quando permitido), **Remover/ocultar** (quando permitido), **Sair**.
- Estado vazio: "Você ainda não publicou músicas." + **Cadastrar nova música**.
- Não há status de moderação por música.

#### A5 - Formulário de cadastro de música

| Campo | Tipo | Obrigatório | Regras |
|-------|------|-------------|--------|
| Título | texto | Sim | 2-120 caracteres |
| Descrição | textarea | Não | Até 600 caracteres |
| Gênero | select | Sim | Lista cadastrada |
| Obra relacionada (anime/jogo/etc.) | texto/select | Não | Facilita filtro do catálogo |
| Tipo | select | Não | Single/EP/Álbum/faixa |
| Usou IA na produção? | rádio (Sim/Não) | Sim | "Sim" bloqueia publicação; não aceitar música com IA |
| Declaração de autoria/direitos | checkbox | Sim | Confirma permissão de divulgação |

**Botões:** **Salvar rascunho** (se habilitado), **Continuar para capa e links**, **Cancelar**.

#### A6 - Envio de capa e links externos

| Campo | Tipo | Obrigatório | Regras |
|-------|------|-------------|--------|
| Capa da música | upload de imagem | Sim (recomendado) | Formatos aceitos/limite a definir; preview antes do envio |
| Link Spotify | URL | Não | URL válida |
| Link YouTube | URL | Não | URL válida |
| Link Deezer/outro | URL | Não | URL válida |
| Link principal para ouvir | URL | Sim (ao menos 1) | Deve ser plataforma oficial |

**Botões:** **Voltar**, **Publicar música**.
**Mensagens:** "Música publicada com sucesso." (disponível publicamente sem aguardar autorização da administração).

### 16.5 Fluxo - avaliação administrativa (apenas cadastro de artista)

`	ext
Admin -> Painel admin -> Avalia artistas pendentes
    -> Aprovar (com registro)
    -> Rejeitar (motivo obrigatório)
    -> Solicitar ajustes (opcional, com observação)
`

#### A7 - Área administrativa: análise de artistas

- Lista com filtros por status (Pendente/Aprovado/Rejeitado).
- Exibe: nome artístico, e-mail, data, links de comprovação (canal + música), declaração de IA, status.
- Ações: **Abrir links**, **Aprovar**, **Rejeitar**, **Solicitar ajuste** (opcional).
- Ao rejeitar/solicitar ajuste: campo **Motivo/observação** obrigatório.

#### A8 - Aprovação ou rejeição de artista com justificativa

| Campo | Tipo | Obrigatório |
|-------|------|-------------|
| Decisão | Aprovar / Rejeitar / Solicitar ajustes | Sim |
| Motivo/justificativa | textarea | Sim para rejeitar/ajustes; opcional para aprovar |
| Observação interna | textarea | Não |

**Regras:** motivo fica visível ao artista; histórico de decisões deve ser registrado (auditoria).

### 16.6 Estados e permissões (resumo)

| Situação | Pode publicar música? | Pode ver painel? | Vê motivo de rejeição do cadastro? |
|----------|-----------------------|------------------|------------------------------------|
| Visitante não logado | Não | Não | - |
| Artista pendente | Não | Sim (A3) | - |
| Artista aprovado | Sim, publicação direta | Sim (A4) | - |
| Artista rejeitado | Não | Sim (A3) | Sim |
| Admin | Não publica como artista; gerencia cadastros e destaques | Sim (A7) | Registra |
## 17. Fora do MVP (demais itens)

1. **Origem dos destaques do carrossel** — tabela de curadoria (`destaques_home`) ou campos de destaque nas tabelas existentes.
2. **Vigência dos destaques** — data de início/fim para semana/mês ou apenas ordem manual.
3. **Destino do card "Lançamento"** — detalhe da música (`musica.php`) ou seção em `lancamentos.php` quando não houver página de detalhe específica.
4. **Critério de "artista independente"** — campo no cadastro, curadoria manual ou selo oculto até definição.
5. **"Músicas populares" no MVP** — manter seção com ordem editorial manual ou ocultar até existir métrica.
6. **Rótulo final do carrossel** — "Destaques", "Novidades da semana" ou outro nome que não sugira portal generalista.
7. **Comportamento com 1 destaque** — card estático no topo (recomendado) ou bloco reduzido.
8. **Busca do cabeçalho** — cobrir só música/artista (como no catálogo) ou também obra/gênero no MVP.
9. **Recuperação de senha** - incluir "Esqueci minha senha" na primeira versão do login de artista ou adiar.
10. **Reenvio após rejeição** - permitir correção/reenvio na própria solicitação ou exigir nova solicitação.
11. **Comprovação de 10 mil visualizações** - aceitar apenas YouTube ou permitir outras plataformas oficiais.
12. **Política de upload de capa** - formatos (JPG/PNG/WebP), tamanho máximo e dimensões mínimas.
13. **Edição de música após publicação** - se artista pode editar livremente ou se haverá fluxo de revisão em casos específicos.
14. **Limite/anti-spam de envios** - quantidade máxima de músicas pendentes por artista.
15. **Conta de administrador** - criação manual no banco/seed inicial ou tela interna de gestão de admins.


