# NAVEGACAO.md - Geek Music (MVP)

Documento de navegação e telas da primeira versão do Geek Music.
Base: PRODUCT.md, PLANO.md, DESIGN.md, wireframes.html e implementação atual.

**Escopo deste documento:** telas públicas do MVP, rotas, campos, botões, mensagens e estados de interface. Login, favoritos, ranking automático, player integrado e área administrativa **não** fazem parte do MVP.

**Status (atualizado em 17/05/2026):** Home, Catálogo de Músicas, Diretório de Artistas, Lançamentos e Novos Artistas e Eventos estão **implementadas** com dados fictícios em PHP (sem banco). As páginas de detalhe da música e perfil individual do artista estão **pendentes**.

---

## 1. Mapa de telas

| # | Tela | Arquivo | Status | Acesso | Objetivo |
|---|------|---------|--------|--------|----------|
| 1 | Início (Home) | index.php | Implementada | Menu: **Início** | Apresentar a plataforma e conduzir à descoberta por destaques, recomendações, artistas, populares, lançamentos e eventos |
| 2 | Catálogo de músicas | pages/musicas.php | Implementada | Menu: **Músicas** / busca / links "Ver catálogo" | Listar, buscar e filtrar músicas |
| 3 | Detalhe da música | pages/musica.php?id=... | Pendente | Cards/links de música (já apontam para esta rota) | Mostrar dados da música e links para ouvir |
| 4 | Artistas | pages/artistas.php | Implementada | Menu: **Artistas** / link "Ver artistas" | Listar artistas cadastrados |
| 5 | Perfil do artista | pages/artista.php?id=... | Pendente | Cards/links de artista (já apontam para esta rota) | Mostrar perfil e músicas relacionadas |
| 6 | Lançamentos / Novos Artistas | pages/lancamentos.php | Implementada | Menu: **Lançamentos** | Mostrar lançamentos recentes e novos artistas (abas) |
| 7 | Shows e Eventos | pages/eventos.php | Implementada | Menu: **Eventos** | Divulgar eventos com filtros e links de informação/ingresso (placeholders) |

---

## 2. Componentes globais (todas as telas)

### 2.1 Header (includes/header.php)
- **Logo/Marca:** imagem oficial ssets/images/logo-geek-music.webp + texto "Geek Music" (link para Home).
- **Menu:** Início, Músicas, Artistas, Lançamentos, Eventos.
- **Item ativo:** classe is-active + ria-current="page".
- **Busca global:** campo "Buscar música, artista ou obra" + botão "Buscar". Envia por GET para pages/musicas.php?q=... (também na versão mobile). minlength=2, maxlength=60.
- **Mobile:** botão hambúrguer abre/fecha menu (ria-expanded/ria-controls).

### 2.2 Footer (includes/footer.php)
- Logo oficial em imagem + "Geek Music" + tagline/descrição.
- Links: Início, Músicas, Artistas, Lançamentos, Eventos.
- Avisos: divulgação de eventos de terceiros (sem venda/responsabilidade por ingressos); sem hospedagem de áudio sem autorização; links para plataformas oficiais.

### 2.3 Padrão de links externos
- Abrem em nova aba (	arget="_blank" + el="noopener noreferrer").
- Possuem indicação acessível de nova aba (sr-only) quando aplicável.
- **Estado atual:** muitos links externos são exemplos/placeholders (ex.: https://www.youtube.com/, https://open.spotify.com/, https://example.com/...) porque os dados são fictícios. Na página de Eventos, os links são explicitamente rotulados como "link de exemplo/placeholder".

---

## 3. Tela: Início (Home) — index.php (Implementada)

### Objetivo
Apresentar o Geek Music e direcionar o usuário para descoberta de conteúdos.

### Seções implementadas (ordem)
1. **Hero/Carrossel de destaques** (dados fictícios): categoria, título, descrição, imagem, CTA. Controles prev/next, indicadores, status acessível, swipe/scroll; sem autoplay.
2. **Recomendações (músicas):** cards com capa, título, artista, gênero/obra, link para musica.php?id=... (rota pendente).
3. **Artistas em destaque:** cards com foto, nome, gêneros, badge independente (quando aplicável), link para rtista.php?id=... (rota pendente).
4. **Músicas populares:** lista com posição, capa, título, artista, botão "Ouvir" (link externo placeholder) e link para detalhe (rota pendente).
5. **Lançamentos recentes:** cards com capa, tipo, data, título, artista, "Ouvir" (externo) e "Ver detalhes" (rota pendente).
6. **Shows e eventos:** cards com data, nome, atração, local/cidade, hora, status e ação externa/indisponível.
7. **Rodapé.**

### Estados
- Seções dependem dos arrays fictícios no index.php. Não há consulta a banco.

---

## 4. Tela: Catálogo de músicas — pages/musicas.php (Implementada)

### Objetivo
Permitir explorar o catálogo e encontrar músicas por busca/filtros.

### Campos e controles (GET)
- **Busca (q)**: texto (música, artista ou obra). maxlength=60.
- **Filtro Estilo (estilo)**: select com gêneros existentes.
- **Filtro Anime (nime)**: select com animes existentes.
- **Filtro Jogo (jogo)**: select com jogos existentes.
- **Paginação progressiva (mostrar)**: controla quantidade exibida (padrão 8, incremento 8, limite 50).
- **Botão "Filtrar"** (submit GET).
- **Link "Limpar"**: remove filtros (musicas.php).

### Comportamento real
- Filtros são combinados (AND) e preservados na URL.
- Busca normaliza texto (acentos/maiúsculas) para comparação simples.
- Exibe chips de **Filtros ativos** quando há filtros aplicados.
- Exibe contagem de resultados com ria-live="polite".
- **Carregar mais músicas**: link que incrementa mostrar mantendo filtros.
- Links "Ouvir" abrem destino externo (placeholder) em nova aba.
- Links "Detalhes"/capa/título apontam para musica.php?id=... (**rota pendente**).

### Estado vazio
- Título: "Nenhuma música encontrada".
- Mensagem orientando ajuste/limpeza de filtros.
- Ações: "Limpar filtros" e "Voltar ao início".

---

## 5. Tela: Detalhe da música — pages/musica.php (Pendente)

### Status
- **Não implementada.** Atualmente não existe arquivo pages/musica.php.
- Há links de entrada para esta rota na Home, no Catálogo e em Lançamentos.

### Comportamento esperado (planejado)
- Receber id por GET.
- Exibir capa, título, artista, gênero/estilo, anime/jogo/obra relacionada, tipo e link externo para ouvir.
- Tratar id ausente/inválido com estado amigável (sem erro fatal).

---

## 6. Tela: Artistas — pages/artistas.php (Implementada)

### Objetivo
Listar artistas e facilitar descoberta de novos nomes.

### Campos e controles (GET)
- **Busca (q)**: nome do artista. maxlength=60.
- **Filtro Estilo (estilo)**: select por gêneros/estilos.
- **Paginação progressiva (mostrar)**: padrão 8, incremento 8, limite 50.
- **Botão "Filtrar"** e link **"Limpar"**.

### Comportamento real
- Filtros combinados por GET, com chips de filtros ativos e contagem.
- Cards exibem foto, nome, estilo, descrição curta, badge **Independente** (quando aplicável) e botão **"Ver perfil"**.
- "Ver perfil"/foto/nome apontam para rtista.php?id=... (**rota pendente**).
- **Carregar mais artistas** mantém filtros.

### Estado vazio
- "Nenhum artista encontrado" + limpar filtros / voltar ao início.

---

## 7. Tela: Perfil do artista — pages/artista.php (Pendente)

### Status
- **Não implementada.** Atualmente não existe arquivo pages/artista.php.
- Há links de entrada para esta rota na Home, em Artistas e em Lançamentos.

### Comportamento esperado (planejado)
- Receber id por GET.
- Exibir nome, foto, bio/descrição, gêneros/estilos e músicas relacionadas.
- Tratar id inválido com estado amigável.

---

## 8. Tela: Lançamentos / Novos Artistas — pages/lancamentos.php (Implementada)

### Objetivo
Mostrar novidades de lançamentos e novos artistas em uma mesma página.

### Campos e controles (GET)
- **Aba (	ipo)**: lancamentos (padrão) ou 
ovos.
- **Busca (q)**: título/artista/obra ou nome/estilo do artista (conforme aba). maxlength=60.
- **Filtro Gênero (genero)**.
- **Filtro Obra relacionada (obra)** (aplicado aos lançamentos; o filtro é ignorado na aba de novos artistas quando não faz sentido).
- **Paginação progressiva (mostrar)**: padrão 6, incremento 6, limite 50.
- **Botão "Filtrar"** e link **"Limpar"** (preserva a aba atual).

### Comportamento real
- Abas implementadas com links ole="tablist"/"tab" e ria-selected, preservando filtros na URL.
- Aba **Lançamentos recentes**: cards com capa, tipo, data, título, artista, obra, gênero, "Ouvir" (externo placeholder) e "Detalhes" (musica.php?id=..., pendente).
- Aba **Novos artistas**: cards de artista com "Ver perfil" (rtista.php?id=..., pendente); prioriza independentes.
- Chips de filtros ativos, contagem de resultados e "Carregar mais" por contexto.

### Estados vazios
- Lançamentos: "Nenhum lançamento encontrado" + limpar filtros.
- Novos artistas: "Nenhum novo artista encontrado" + limpar filtros.

---

## 9. Tela: Shows e Eventos — pages/eventos.php (Implementada)

### Objetivo
Divulgar shows/eventos relacionados à música geek.

### Campos e controles (GET)
- **Busca (q)**: nome do evento (também compara descrição/local/cidade no filtro). maxlength=60.
- **Filtro Cidade (cidade)**: opções geradas a partir dos dados.
- **Filtro Tipo (	ipo)**: presencial ou online.
- **Ordenação (ordem)**: proximos (padrão, próximos primeiro) ou ecentes (mais recentes na lista/data desc).
- **Botão "Filtrar"** e link **"Limpar"**.

### Comportamento real
- Filtros combinados por GET, com chips de filtros ativos e contagem.
- **Destaques**: seção "Eventos em evidência" exibe até 2 eventos futuros marcados como destaque (respeitando filtros).
- **Lista**: cards com imagem, data (dia/mês + data BR), hora, tipo, status (Próximo evento/Evento passado), local, cidade/UF ou Online, descrição e ação externa.
- **Links externos:** são placeholders fictícios (example.com) rotulados como "link de exemplo" e acompanhados de nota de que não são páginas reais de compra.
- **Não implementado nesta página:** filtro por período "Próximos/Todos/Passados" (o que existe é ordenação) e paginação "carregar mais".

### Estado vazio
- "Nenhum evento encontrado" + limpar filtros / voltar ao início.

---

## 10. Rotas/arquivos pendentes (referenciados)

| Rota | Status | Observação |
|---|---|---|
| pages/musica.php?id=... | Pendente | Referenciada pela Home, Catálogo e Lançamentos |
| pages/artista.php?id=... | Pendente | Referenciada pela Home, Artistas e Lançamentos |

---

## 11. Fora do MVP (não implementar)

- Login/cadastro e área do usuário.
- Favoritos/salvos.
- Ranking automático.
- Player de áudio próprio.
- Cadastro público de artista.
- Área administrativa.
- Compra de ingressos.
- Banco de dados/integracao MySQL (planejado, ainda pendente).