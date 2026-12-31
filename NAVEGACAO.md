# NAVEGACAO.md - Geek Music

Documento de navegação e telas do Geek Music.
Base: PRODUCT.md, PLANO.md, DESIGN.md, wireframes.html e implementação atual.

**Escopo deste documento:** rotas públicas, rotas de conta, campos, botões, mensagens e estados de interface. Favoritos, ranking automático, player integrado, solicitação de aprovação e publicação de músicas pelo artista **não** estão implementados. O painel admin inclui gerenciamento de convites, mas ainda não administra solicitações de aprovação/moderação.

**Estado acadêmico e direção aprovada de pré-lançamento:**

- **Implementadas:** Home, catálogo, detalhe da música, diretório de artistas, perfil do artista, lançamentos/novos artistas, eventos, cadastro, login, logout, Minha Conta, visão geral administrativa e gerenciamento de convites do beta.
- **Dados públicos:** páginas de músicas, artistas e lançamentos consultam o banco em modo somente leitura e usam fallback demonstrativo independente por seção; eventos continuam demonstrativos porque não há tabela no schema.
- **Dados de conta:** MySQL/PDO em cadastro, login, autenticação e Minha Conta.
- **Verificação de e-mail:** token único de 24 horas, confirmação POST/CSRF e simulador de desenvolvimento. Não bloqueia login e não há entrega real configurada.
- **Convites de artista:** individuais e vinculados ao e-mail, sete dias, uso único; o resgate exige login, e-mail verificado correspondente e confirmação POST/CSRF. O convite habilita elegibilidade, não aprovação ou publicação. Migration aplicada ao banco local após backup/restauração.
- **Parcial:** ações de edição de perfil, publicação, edição/exclusão de músicas e envio de solicitação estão desabilitadas; aprovação/moderação continuam futuras. O painel inclui apenas a gestão de convites como operação administrativa.
- **Direção aprovada:** beta fechado com artistas convidados; convites individuais estão implementados. Dados demonstrativos somente no desenvolvimento, publicação direta por artistas aprovados/moderação e eventos manuais ainda exigem outras etapas. Cadastro público aguarda segurança e privacidade.
- A implementação atual ainda não separa ambientes e pode exibir fallback demonstrativo quando não há dados públicos. O estado desejado para produção está descrito em `ROADMAP.md`.

---

## 1. Mapa de telas

| # | Tela | Arquivo/rota | Status | Acesso | Objetivo |
|---|---|---|---|---|---|
| 1 | Início (Home) | `index.php` | Implementada | Menu: **Início** | Apresentar a plataforma e conduzir à descoberta por destaques, recomendações, artistas, populares, lançamentos e eventos |
| 2 | Catálogo de músicas | `pages/musicas.php` | Implementada | Menu: **Músicas** / busca / links “Ver catálogo” | Listar, buscar e filtrar músicas |
| 3 | Detalhe da música | `pages/musica.php?id=...` | Implementada | Cards da Home, Catálogo e Lançamentos | Mostrar dados da música e link externo para ouvir |
| 4 | Artistas | `pages/artistas.php` | Implementada | Menu: **Artistas** / link “Ver artistas” | Listar e filtrar artistas |
| 5 | Perfil do artista | `pages/artista.php?id=...` | Implementada | Cards da Home, Artistas e Lançamentos | Mostrar perfil e músicas relacionadas |
| 6 | Lançamentos / Novos Artistas | `pages/lancamentos.php` | Implementada | Menu: **Lançamentos** | Mostrar lançamentos e novos artistas em abas |
| 7 | Shows e Eventos | `pages/eventos.php` | Implementada | Menu: **Eventos** | Divulgar eventos com filtros e links de informação/ingresso (placeholders) |
| 8 | Cadastro | `pages/cadastro.php` | Implementada no código acadêmico; disponibilidade pública futura condicionada | Link “Criar conta” no login e no header | Criar conta comum ou de artista no banco |
| 9 | Login | `pages/login.php` | Implementada | Header (“Entrar”) / redirect após cadastro | Autenticar usuário ativo e abrir sessão; redirecionar por perfil (admin -> painel, comum/artista -> Minha Conta) |
| 10 | Logout | `pages/logout.php` | Implementada | Formulário em Minha Conta (POST) | Encerrar sessão com token CSRF válido |
| 11 | Minha Conta | `pages/minha-conta.php` | Implementada (ações parciais) | Header (“Minha conta”) / redirect do login | Exibir dados reais e separar usuário comum/artista |
| 12 | Painel admin (visão geral) | `pages/admin/index.php` | Implementada (somente leitura) | Header (ícone admin) / redirect do login admin | Exibir resumo administrativo real sem ações de gestão |
| 13 | Confirmar e-mail | `pages/verificar-email.php#token=...` | Implementada | Link enviado pelo simulador local | Confirmar o endereço com POST/CSRF; o fragmento não é enviado na requisição GET |
| 14 | Gerenciar convites | `pages/admin/convites-artista.php` | Implementada | Menu do painel admin | Criar, copiar, simular envio, consultar e revogar convites |
| 15 | Resgatar convite | `pages/convite-artista.php#token=...` | Implementada | Link individual de convite | Preparar sem consumir por GET; após login e verificação, confirmar utilização por POST/CSRF |

---

## 2. Componentes globais

### 2.1 Header (`includes/header.php`)

- Logo oficial `assets/images/logo-geek-music.webp` + texto “Geek Music”, com link para a Home.
- Menu principal: Início, Músicas, Artistas, Lançamentos, Eventos. Item ativo usa `is-active` e `aria-current="page"`.
- Busca global (desktop e mobile): campo “Buscar música, artista ou obra”, enviado por GET para `pages/musicas.php?q=...`; `minlength=2`, `maxlength=60`.
- Estado da conta:
  - Visitante: link com `aria-label="Entrar na conta"`, destino `pages/login.php`.
  - Autenticado: link com `aria-label="Minha conta"`, destino `pages/minha-conta.php`.
  - Admin autenticado: atalho adicional com `aria-label="Painel administrativo"`, destino `pages/admin/index.php` (exibição condicionada à sessão; proteção real no servidor).
- O header usa a sessão para decidir os atalhos; não exibe nome/foto nem botão de logout.
- FlyonUI é carregado por CDN; o CSS próprio fica em `assets/css/style.css`.

### 2.2 Footer (`includes/footer.php`)

- Logo oficial + “Geek Music” + descrição.
- Links para as cinco páginas públicas principais.
- Avisos: divulgação de eventos de terceiros; sem venda/responsabilidade por ingressos; sem hospedagem de áudio sem autorização; links para plataformas oficiais.

### 2.3 Padrão de links externos

- Abrem em nova aba (`target="_blank"`), com `rel="noopener noreferrer"` e aviso acessível quando aplicável.
- Muitos links são placeholders identificados como exemplo, principalmente em Eventos e nos dados fictícios.

---

## 3. Rotas de conta (implementadas)

| Rota | Método/entrada | Comportamento |
|---|---|---|
| `pages/cadastro.php` | GET/POST | Formulário real. Cria usuário comum ou artista, valida campos, usa CSRF, `password_hash()` e prepared statements. Não faz login automático; mensagem orienta a entrar pelo login. |
| `pages/login.php` | GET/POST | Formulário real. Consulta por e-mail, verifica senha com `password_verify()`, valida CSRF e cria sessão apenas para conta ativa. Usuário já autenticado é redirecionado por perfil (`admin` -> `pages/admin/index.php`; comum/artista -> `pages/minha-conta.php`). |
| `pages/logout.php` | **Somente POST** | Exige usuário autenticado e token CSRF. GET não encerra a sessão. Token inválido responde 403. Sucesso redireciona para `login.php?logout=1`. |
| `pages/admin/index.php` | GET | Área administrativa protegida por `geek_music_require_admin()`. Sem sessão/conta inválida: redireciona para login. Usuário comum/artista autenticado: recebe 403 com redirecionamento automático para Minha Conta (mensagem de acesso restrito). Admin vê visão geral somente leitura. |
| `pages/minha-conta.php` | GET | Área protegida. Revalida a conta no banco; bloqueados/excluídos têm a sessão encerrada. Exibe dados reais por tipo de conta. |

### 3.1 Cadastro

Campos: e-mail, nome, data de nascimento, “Você é artista?” (`sim`/`nao`), senha, confirmação de senha e token CSRF.

Validações no servidor:

- e-mail obrigatório, válido e com até 190 caracteres;
- nome obrigatório e com até 120 caracteres;
- nascimento válido, não futuro e idade mínima de 13 anos;
- senha com 8 a 72 caracteres e confirmação idêntica;
- e-mail duplicado é recusado;
- CSRF inválido é recusado.

Conta criada com `status_conta = ativo`. Para artistas, é criado perfil com `status_aprovacao = nao_solicitado`, sem solicitação enviada e sem permissão de publicação. Cadastro como artista sem convite continua permitido, mas não libera elegibilidade para solicitar aprovação no beta.

A página de cadastro está disponível no código acadêmico; a abertura do cadastro público aguarda a implementação e validação dos requisitos essenciais de segurança e privacidade.

Após cadastro, a mensagem é gravada no simulador local quando o ambiente está explicitamente configurado como desenvolvimento. A confirmação não faz login automático nem é exigida para login.

### 3.2 Login

- Contas `bloqueado` recebem mensagem específica.
- Contas `excluido` recebem mensagem neutra (“E-mail ou senha inválidos.”) para não expor detalhes.
- Outros status diferentes de `ativo` não entram.
- Falhas genéricas não expõem detalhes técnicos.
- “Recuperação de senha em breve” é texto estático; o fluxo está planejado como requisito P0 antes da abertura do cadastro público.
- A autenticação continua permitida para contas não verificadas, conforme o escopo desta missão.

### 3.3 Minha Conta

**Usuário comum**

- Abas: **Visão geral** e **Dados da conta**.
- Exibe nome, e-mail, tipo de conta, status da conta e data de nascimento.
- Cards “Em breve”: Favoritos e Configurações (P2).
- Correção/retificação e exclusão de dados pessoais, além do atendimento aos direitos dos titulares, são requisitos P0 pré-cadastro público; procedimentos e revisão jurídica ainda precisam ser definidos.
- O status de verificação é mostrado em Minha Conta; contas pendentes podem pedir reenvio protegido por CSRF e rate limit.
- Artistas sem convite utilizado veem que ainda não podem solicitar aprovação; artistas com convite utilizado, conta ativa e e-mail correspondente verificado veem a elegibilidade. O formulário de solicitação segue futuro.

### 3.4 Verificação de e-mail

- `pages/verificar-email.php#token=...` apresenta confirmação; o fragmento não é enviado no GET e somente POST válido com CSRF consome o token.
- Na confirmação, CSP limita scripts à própria origem, o JavaScript externo do FlyonUI é omitido e um script local remove fragmento/query antes de transferir o token apenas ao campo POST em memória.
- O token é guardado como hash, dura 24 horas e é de uso único. Reenvio invalida o token anterior.
- O transporte grava mensagens fora da raiz pública apenas com `GEEK_MUSIC_ENV=development`; mensagens reais não são enviadas.

**Artista**

- Abas: **Perfil do artista**, **Minhas músicas**, **Aprovação** e **Dados da conta**.
- Perfil: foto ou iniciais, nome artístico, biografia, gêneros, links externos e status de aprovação.
- Músicas: título, status de publicação, gêneros, obra e data; ações Editar/Excluir desabilitadas.
- Aprovação: badge de status (`nao_solicitado`, `pendente`, `aprovado`, `rejeitado`), critérios de 10 mil visualizações e 5 mil inscritos, links e resposta administrativa quando registrados. Botão “Enviar solicitação (em breve)” desabilitado.
- “Editar perfil (em breve)” (P2 estético) e “Adicionar música (em breve)” (fluxo de publicação P0) estão desabilitados.
- Mesmo artista aprovado não publica músicas nesta etapa.
- Na direção aprovada, artista aprovado poderá publicar sem aprovação administrativa individual da música; a administração será responsável pela moderação. Esse fluxo ainda não está implementado.

Logout é feito por formulário POST com token CSRF próprio.

### 3.5 Convites individuais para artistas

- Admin cria convite para e-mail validado. Há um convite ativo por e-mail; validade de sete dias, uso único e limite técnico de 20 criações por admin/hora.
- Admin pode copiar o link recém-gerado e, somente em desenvolvimento, registrar a mensagem no simulador. O token puro aparece uma vez na resposta e no arquivo privado simulado, nunca no banco.
- Revogação é POST/CSRF e somente para convite não utilizado. Após expiração ou revogação, o admin pode emitir outro; a expiração é liberada sob demanda, sem tarefa agendada.
- O fragmento não é enviado no GET. A página usa JavaScript local, CSP sem scripts de terceiros, `no-referrer` e `no-store`.
- Preparação do resgate exige POST/CSRF e guarda somente o hash temporariamente na sessão do servidor. Login e verificação podem ocorrer antes da confirmação explícita.
- E-mail da conta precisa corresponder ao destinatário e estar verificado. A conversão comum→artista, criação/reuso do perfil e consumo ocorrem numa transação. Admin nunca é convertido.
- Perfil novo inicia `nao_solicitado`; perfil existente não é sobrescrito. Convite utilizado não aprova nem concede publicação.

### 3.6 Painel administrativo

- Acesso exclusivo para `tipo_conta = admin` autenticado e ativo (revalidação no banco).
- Mostra identificação do admin, atalho para Minha Conta e logout por POST+CSRF.
- Cards de totais reais: usuários (`usuarios`), artistas (`perfis_artistas`) e músicas (`musicas`).
- Eventos: exibidos como **Indisponível** porque não há tabela de eventos no schema atual; a página pública de eventos usa dados fictícios.
- A direção aprovada prevê publicação manual pela administração com fontes verificadas; esse fluxo está planejado, não implementado.
- O painel principal continua somente leitura. Gerenciamento de convites está em `pages/admin/convites-artista.php`; aprovação, moderação, publicação e gerenciamento de usuários continuam indisponíveis.

---

## 4. Tela: Início (Home) — `index.php` (Implementada)

### Seções renderizadas (ordem)

1. **Carrossel de destaques:** categoria, título, descrição, imagem e CTA. Controles prev/next, indicadores, status acessível e swipe/scroll; sem autoplay.
2. **Recomendações (músicas):** cards com capa, título, artista, gênero/obra e link para `musica.php?id=...`.
3. **Artistas em destaque:** cards com foto, nome, gêneros, badge de independente quando aplicável e link para `artista.php?id=...`.
4. **Músicas populares:** lista com posição, capa, título, artista, botão “Ouvir” externo e link para detalhe.
5. **Lançamentos recentes:** cards com capa, tipo, data, título, artista, “Ouvir” externo e “Ver detalhes”.
6. **Shows e eventos:** cards com data, nome, atração, local/cidade, hora, status e ação externa/indisponível.
7. Rodapé.

### Observações

- Recomendações/populares consultam músicas públicas; artistas em destaque consultam artistas públicos; carrossel e lançamentos recentes consultam músicas públicas com data. Cada bloco usa sua seleção demonstrativa original quando não há registros elegíveis daquele tipo.
- Eventos continuam demonstrativos. Falha de banco mostra aviso genérico e não converte erro em fallback nas seções integradas.
- Links demonstrativos da Home resolvem o ID canônico pelo título/nome nas fontes compartilhadas e usam `origem=demo`.

---

## 5. Tela: Catálogo de músicas — `pages/musicas.php` (Implementada)

### Campos e controles (GET)

- `q`: busca por música, artista ou obra; máximo 60 caracteres.
- `estilo`: filtro por gênero.
- `anime`: filtro por anime.
- `jogo`: filtro por jogo.
- `mostrar`: quantidade exibida; padrão 8, incremento 8, limite 50.
- Botão **Filtrar** e link **Limpar**.

### Comportamento real

- Filtros são combinados (AND) e preservados na URL.
- Busca normaliza acentos e maiúsculas.
- Chips de filtros ativos e contagem com `aria-live="polite"`.
- “Carregar mais músicas” incrementa `mostrar` mantendo os filtros. **Não há paginação numerada.**
- Fonte: banco quando existem músicas públicas elegíveis; caso contrário, `pages/dados-musicas.php` (14 músicas demonstrativas).
- Busca sem resultados permanece na fonte escolhida. Links demo usam `origem=demo`; links reais mantêm a rota sem esse parâmetro. “Ouvir” usa link externo.

### Estado vazio

- “Nenhuma música encontrada”, com variação para o termo buscado.
- Ações: **Limpar filtros** e **Voltar ao início**.

---

## 6. Tela: Detalhe da música — `pages/musica.php?id=...` (Implementada)

### Comportamento real

- `id` é validado com `ctype_digit`; valores inválidos viram `0`.
- Dados reais vêm do banco e respeitam visibilidade de publicação/aprovação/conta ativa. `origem=demo` seleciona os dados demonstrativos canônicos mesmo se houver colisão de ID.
- Exibe capa, título, artista (com link para o perfil), gêneros, obra, descrição, data e um link externo “Ouvir música”.
- Quando não há link de ouvir, o botão não aparece; não há mensagem específica para esse caso.
- ID ausente/inválido/inexistente mostra “Música não encontrada” com **Voltar ao catálogo** e **Ir para o início**. Não há redirect nem status HTTP 404.
- Falha de conexão/SQL mostra aviso genérico sem fallback demonstrativo.

---

## 7. Tela: Artistas — `pages/artistas.php` (Implementada)

### Campos e controles (GET)

- `q`: busca por nome, estilo ou descrição; máximo 60 caracteres.
- `estilo`: filtro por gênero/estilo.
- `mostrar`: padrão 8, incremento 8, limite 50.
- Botão **Filtrar** e link **Limpar**.

### Comportamento real

- Filtros combinados, chips de filtros ativos, contagem e carregamento progressivo.
- Cards com foto, nome, estilo, descrição curta, badge **Independente** quando aplicável e botão **Ver perfil**.
- Fonte: artistas aprovados e com conta ativa no banco; sem artistas públicos, usa `pages/dados-artistas.php` (10 artistas demonstrativos).
- Busca vazia não troca a fonte. Links demo levam `origem=demo`; links reais preservam a rota real.

### Estado vazio

- “Nenhum artista encontrado” + limpar filtros / voltar ao início.

---

## 8. Tela: Perfil do artista — `pages/artista.php?id=...` (Implementada)

### Comportamento real

- `id` validado com `ctype_digit`; inválido vira `0`.
- Perfil real consulta artista e músicas públicas relacionadas no banco. Perfil demo é selecionado por `origem=demo` e relaciona músicas com os IDs canônicos de `dados-artistas.php` e `dados-musicas.php`.
- Exibe nome, foto, descrição, gêneros/estilos, links oficiais externos e contagem dinâmica de músicas.
- Links das músicas demonstrativas preservam `origem=demo`; links reais não recebem o parâmetro.
- Não há seção “Outros artistas”.
- Artista inexistente: “Artista não encontrado”. Artista sem músicas: estado específico com link ao catálogo. Sem redirect e sem status HTTP 404.

---

## 9. Tela: Lançamentos / Novos Artistas — `pages/lancamentos.php` (Implementada)

### Campos e controles (GET)

- `tipo`: `lancamentos` (padrão) ou `novos`.
- `q`: busca por título/artista/obra ou nome/estilo do artista.
- `genero`: filtro de gênero.
- `obra`: filtro de obra aplicado aos lançamentos.
- `mostrar`: padrão 6, incremento 6, limite 50.
- Botão **Filtrar** e link **Limpar** (preserva a aba).

### Comportamento real

- Abas com `role="tablist"`/`tab` e estado refletido na URL.
- Lançamentos usam músicas públicas com `data_lancamento`; sem lançamentos públicos, usam `pages/dados-musicas.php`.
- Novos artistas usam artistas públicos aprovados/ativos; sem artistas públicos, usam `pages/dados-artistas.php`, com independentes primeiro.
- Links demonstrativos carregam `origem=demo`; os reais mantêm as rotas reais. A busca sem resultado não ativa fallback.
- “Carregar mais” por aba e estados vazios específicos.

---

## 10. Tela: Shows e Eventos — `pages/eventos.php` (Implementada)

### Campos e controles (GET)

- `q`: nome, descrição, local ou cidade.
- `cidade`: opções geradas a partir dos dados.
- `tipo`: `presencial` ou `online`.
- `ordem`: `proximos` (padrão) ou `recentes`.
- Botão **Filtrar** e link **Limpar**.

### Comportamento real

- Filtros combinados, chips de filtros ativos e contagem.
- “Eventos em evidência”: até 2 eventos futuros marcados como destaque, respeitando filtros.
- Cards com imagem, data, hora, tipo, status, local/cidade/UF, descrição e ação externa.
- Eventos passados recebem selo e ficam ao final na ordem padrão; não são ocultos.
- Links de informação/ingresso são `example.com`, identificados como exemplo/placeholder.
- Na direção aprovada, eventos serão publicados manualmente pela administração com informações e fontes verificadas; hoje permanecem demonstrativos.
- **Não implementado:** filtro de período “Próximos/Todos/Passados” e “carregar mais”.

### Estado vazio

- “Nenhum evento encontrado” + limpar filtros / voltar ao início.

---

## 11. Wireframes (`wireframes.html`)

- Telas 1–7: correspondem às rotas públicas implementadas, com anotações de status e ajustes de texto.
- Tela 8: estados de erro/não encontrado são parciais (inline), sem bloco reutilizável nem status HTTP 404.
- A1 (cadastro) e A2 (login): implementados; o A1 mantém campos de solicitação/IA como regra futura, não como fluxo ativo.
- A3 (aprovação) e A4 (Minha Conta/recursos do artista): parciais.
- A7 (administração): parcial — visão geral somente leitura implementada em `pages/admin/index.php`; ações administrativas continuam futuras.
- A5 (publicar música) e A6 (editar perfil): futuros, sem implementação.

---

## 12. Fora do escopo implementado

- Personalização estética do perfil, favoritos e configurações não essenciais (P2).
- Correção/retificação e exclusão de dados pessoais e atendimento aos direitos dos titulares (P0 antes do cadastro público, sujeitos a procedimentos definidos e revisão jurídica).
- Ranking automático e contagem de reproduções.
- Player de áudio próprio.
- Envio de solicitação, fluxo de aprovação e publicação direta por artista aprovado, além da moderação administrativa (P0; ainda não implementados).
- Recuperação de senha e entrega real de verificação por e-mail (P0 antes do cadastro público); o fluxo de token atual usa somente o simulador de desenvolvimento.
- Cadastro público/permissões administrativas avançadas (o admin padrão é técnico/local via script).
- Compra de ingressos.
- Integração futura de eventos ao banco, após definição de tabela e regras próprias.
