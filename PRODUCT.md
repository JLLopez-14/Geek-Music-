# PRODUCT.md - Geek Music

## 1. Visão geral

**Geek Music** é uma plataforma digital dedicada à descoberta e divulgação de músicas do universo geek. O objetivo é reunir, em um só lugar, músicas, artistas e novidades relacionadas a esse cenário, facilitando a descoberta de conteúdos pelo público e dando mais visibilidade a artistas independentes.

A plataforma é apresentada como um site PHP e pode evoluir conforme o projeto crescer.

### Estado atual resumido (23/12/2026)

Legenda usada neste documento: **Implementado** (existe e funciona no estado atual), **Parcial** (existe apenas para consulta ou em parte, com ações pendentes) e **Futuro** (regra/ideia documentada, ainda sem implementação).

| Área | Estado atual |
|---|---|
| Home, catálogo, detalhe da música, diretório de artistas, perfil do artista e lançamentos/novos artistas | **Implementado** com leitura do banco e fallback demonstrativo independente por seção |
| Eventos | **Implementado** com conteúdo demonstrativo; não há tabela de eventos no schema |
| Cadastro real de usuário comum e artista, login com PDO, hash de senha, sessões reais, CSRF, logout via POST, validação de conta ativa e bloqueio de contas bloqueadas/excluídas | **Implementado** |
| Minha Conta com dados reais do banco, separação usuário comum/artista e exibição de perfil, gêneros, links, solicitação e músicas próprias para artistas | **Implementado** como dashboard de consulta |
| Painel admin em `/pages/admin/index.php` protegido por `tipo_conta = admin`, com contagens reais (usuários/artistas/músicas) e eventos indisponíveis por falta de tabela | **Implementado** como visão geral somente leitura (sem ações administrativas) |
| Edição de perfil, publicação de músicas, edição/exclusão de músicas e envio de solicitação de aprovação | **Parcial**: ações desabilitadas na interface |
| Aprovação de artistas com fluxo administrativo de gestão, favoritos, ranking automático, player interno e ações administrativas (CRUD/moderação/publicação) | **Futuro** |

> O banco MySQL (`sql/schema.sql`) também é consultado em modo somente leitura pelas páginas públicas de músicas, artistas e lançamentos. Quando uma seção não tem conteúdo público elegível, ela usa seus dados demonstrativos originais. Eventos continuam demonstrativos por falta de tabela no schema.

## 2. Problema que o produto resolve

Músicas do universo geek e seus artistas estão espalhados por diferentes plataformas e canais. Isso pode dificultar tanto a descoberta de novas músicas quanto o acompanhamento de artistas menores, lançamentos e apresentações.

O Geek Music busca centralizar essas informações em um ambiente organizado e fácil de explorar.

## 3. Público-alvo

- Pessoas que gostam de músicas relacionadas a animes, jogos e outros temas da cultura geek.
- Ouvintes que desejam descobrir músicas, gêneros e artistas novos.
- Artistas independentes que produzem música geek e procuram mais visibilidade.
- Pessoas interessadas em acompanhar lançamentos, shows e eventos ligados à música geek.

## 4. Proposta de valor

O Geek Music oferece um espaço especializado para encontrar músicas geek, conhecer artistas e acompanhar novidades do cenário musical geek, incluindo lançamentos e shows.

Seu diferencial é manter o foco nesse segmento, em vez de funcionar como uma plataforma de música ou portal de notícias gerais.

## 5. Escopo e funcionalidades

### 5.1 Catálogo de músicas — **Implementado**

O sistema apresenta músicas com título, artista, gênero e obra ou tema relacionado, quando aplicável. Catálogo, busca, filtros e carregamento progressivo usam músicas públicas elegíveis do banco; se não houver músicas públicas, a seção usa os dados demonstrativos originais. Busca sem resultados permanece na fonte escolhida.

Os links demonstrativos identificam sua origem com `origem=demo` e reutilizam os IDs canônicos de `pages/dados-musicas.php` e `pages/dados-artistas.php`. As consultas públicas são somente leitura.

### 5.2 Pesquisa e filtros — **Implementado**

O usuário pode localizar conteúdos por meio de pesquisa e filtros, como:

- Nome da música;
- Nome do artista;
- Gênero musical (por exemplo: rap, funk, rock, metal e eletrônico);
- Anime, jogo ou outra obra relacionada.

Os parâmetros são enviados por GET, combinados e preservados na URL nas páginas que implementam filtros.

### 5.3 Perfis de artistas — **Implementado; parcial no painel**

O diretório usa artistas aprovados e com conta ativa no banco, ou os dados demonstrativos originais quando ainda não há artistas públicos. O perfil respeita a origem do link e lista músicas públicas reais ou músicas demonstrativas relacionadas ao artista demonstrativo.

Na conta do artista, o dashboard **Minha Conta** exibe dados reais do banco: perfil, biografia, gêneros, links externos, solicitação de aprovação e músicas próprias. A edição desse perfil ainda está desabilitada.

### 5.4 Lançamentos e novos artistas — **Implementado**

A área de novidades apresenta lançamentos de músicas e álbuns e divulga novos artistas do cenário geek em abas separadas. Os lançamentos usam a mesma fonte de dados do catálogo para manter os links de detalhe consistentes.

### 5.5 Shows e eventos — **Implementado**

O Geek Music divulga shows e eventos relacionados à música geek. Cada publicação pode apresentar nome do evento, artista ou atração, data, local e link oficial para mais informações ou ingressos, quando disponível.

A plataforma tem caráter informativo: a divulgação de um evento não significa que o Geek Music seja seu organizador ou responsável pela venda de ingressos. Os links atuais são identificados como exemplos/placeholders.

### 5.6 Favoritos — **Futuro**

Usuários com conta poderão salvar músicas e artistas em uma lista de favoritos. A funcionalidade ainda não foi implementada.

### 5.7 Destaques e ranking — **Destaques implementados; ranking futuro**

A página inicial apresenta músicas e artistas em destaque. A seleção editorial demonstrativa do carrossel permanece definida no código quando não há lançamentos públicos elegíveis; com conteúdo público, os blocos correspondentes usam registros do banco. A seleção administrativa de destaques ainda não tem ferramenta implementada.

Os blocos da Home escolhem sua fonte independentemente: músicas, artistas e lançamentos públicos usam o banco quando disponíveis; sem conteúdo elegível para aquele bloco, é usado o conteúdo demonstrativo original. Eventos permanecem demonstrativos. Um ranking automático de músicas mais ouvidas depende de contagem de reproduções e será desenvolvido em etapa futura.

### 5.8 Reprodução e acesso às músicas — **Links externos implementados; player futuro**

O acesso às músicas ocorre por links externos oficiais ou de exemplo, exibidos nos cards e nas páginas de detalhe. Não há player interno nem hospedagem de áudio.

A reprodução interna completa não é requisito obrigatório da primeira versão. O sistema deve respeitar direitos autorais e não disponibilizar arquivos de áudio sem autorização.

### 5.9 Área de usuários, login e cadastro — **Implementado**

A área de usuários usa MySQL, PDO e prepared statements:

- **Cadastro real:** cria conta comum ou artista, valida os dados no servidor e armazena a senha com `password_hash()`. Não faz login automático; após o cadastro, o usuário entra pela página de login.
- **Login real:** consulta o usuário por e-mail com prepared statement, verifica a senha com `password_verify()` e cria a sessão autenticada somente para contas ativas.
- **Contas bloqueadas ou excluídas:** não entram; mensagens específicas evitam expor informações sensíveis.
- **Sessão:** usada para autenticação e proteção CSRF, com regeneração de ID no login.
- **CSRF:** tokens por formulário em cadastro, login e logout.
- **Logout:** aceito apenas por POST com token CSRF válido.
- **Minha Conta:** dashboard protegido, com revalidação da conta ativa no banco e dados reais do usuário.
- **Painel admin:** `pages/admin/index.php` protegido por `geek_music_require_admin()` (sessão + conta ativa no banco + perfil `admin`), somente leitura, com contagens reais de usuários/artistas/músicas; eventos indisponíveis por ausência de tabela no schema atual.
- **Redirecionamento por perfil:** login/usuário já autenticado admin vai para o painel admin; comum/artista vai para Minha Conta.
- **Header:** alterna entre “Entrar” (visitante) e “Minha conta” (autenticado); admin autenticado também vê atalho para o painel admin.

Tipos de conta:

- **Usuário comum:** conta padrão para explorar a plataforma e acompanhar seus dados.
- **Artista:** conta voltada ao perfil artístico e ao futuro fluxo de solicitação/publicação, sujeita às regras de aprovação da seção 5.10.

Não há cadastro público de administrador. O admin padrão local é criado de forma idempotente pelo script `scripts/create_admin_user.php` (senha via variável de ambiente local; apenas hash no banco; sem credencial hardcoded). O controle de acesso administrativo implementado é centralizado em `includes/auth.php` (`geek_music_require_admin()`), protegendo apenas o painel admin somente leitura. Recuperação de senha e verificação de e-mail são funcionalidades futuras.

### 5.10 Cadastro, avaliação e aprovação de artistas — **Parcial (regras definidas; fluxo administrativo futuro)**

As regras abaixo permanecem válidas. O cadastro já cria a conta e o perfil inicial do artista com status `nao_solicitado`; o envio da solicitação, a análise administrativa e a publicação pelo painel ainda não estão disponíveis.

#### 5.10.1 Conta do artista

- O artista pode criar uma conta e fazer login na plataforma.
- A conta permite acompanhar os dados do perfil e o status da solicitação quando houver registro no banco.
- O cadastro não concede permissão de publicação automática.

#### 5.10.2 Solicitação de aprovação

Para se tornar um artista aprovado, o artista deverá passar por uma avaliação da administração. A solicitação deverá incluir, no mínimo:

- Nome artístico;
- Contato/e-mail da conta;
- Link do canal no YouTube;
- Link(s) de música(s) que permitam verificar as visualizações;
- Links de plataformas externas relevantes (quando houver);
- Declaração sobre uso de IA na produção musical;
- Aceite das regras da plataforma.

**Parcial:** a tela de aprovação exibe o que já estiver registrado, mas o botão de envio está desabilitado.

#### 5.10.3 Critérios obrigatórios de alcance

Os dois critérios abaixo são obrigatórios e devem ser atendidos ao mesmo tempo:

- Ter pelo menos **uma música com 10.000 (10 mil) visualizações**;
- Ter um canal no YouTube com pelo menos **5.000 (5 mil) inscritos**.

O artista deverá fornecer links que permitam à administração verificar esses números (ex.: vídeo/música e canal no YouTube). A administração poderá solicitar complemento de informação quando o link não for suficiente para comprovação.

#### 5.10.4 Regra sobre uso de IA

- Músicas produzidas com IA **não serão aceitas** na plataforma.
- A declaração sobre uso de IA faz parte das regras de solicitação e de publicação de músicas.
- A declaração falsa ou omissão de uso de IA poderá levar à rejeição do cadastro, remoção do conteúdo e/ou suspensão do acesso, conforme análise administrativa.

**Parcial:** o formulário atual de cadastro não coleta a declaração de IA; o campo aparece apenas quando há solicitação registrada para exibição em Minha Conta.

#### 5.10.5 Avaliação administrativa (do cadastro do artista)

- A administração é responsável por avaliar as informações, verificar os links e decidir pela **aprovação** ou **rejeição** do **cadastro do artista**.
- O status da solicitação deverá ser visível ao artista: **pendente**, **aprovado** ou **rejeitado**.
- Em caso de rejeição, o artista deverá receber o motivo da decisão.
- A administração poderá registrar observações internas e solicitar correção/reenvio, quando essa opção for habilitada.
- A avaliação administrativa acontece **apenas no cadastro do artista**. Não há aprovação individual por música.

**Futuro:** não há fluxo administrativo de gestão/análise implementado. Existe apenas painel admin de visão geral somente leitura (contagens), sem ações de aprovação/rejeição.

#### 5.10.6 Painel do artista aprovado

Após a aprovação, o artista terá acesso a um painel próprio, onde poderá:

- Cadastrar músicas;
- Informar título e descrição;
- Selecionar gênero e obra relacionada (anime, jogo ou outra obra);
- Enviar a arte de capa da música;
- Adicionar links de plataformas externas onde a música está disponível;
- Declarar se houve uso de IA na produção musical.

Após o envio, a música deverá ficar **disponível publicamente** no catálogo/perfil do artista, sem precisar aguardar autorização da administração.

**Parcial:** o dashboard atual exibe as músicas do artista, mas os botões de adicionar, editar e excluir estão desabilitados. Mesmo perfis aprovados não publicam músicas nesta etapa.

#### 5.10.7 Publicação de músicas e responsabilidades após aprovação

- Depois que o artista for aprovado, ele terá liberdade para publicar suas músicas diretamente pelo próprio painel.
- Não há fila de moderação prévia por música. A publicação é imediata após o envio válido.
- O artista é responsável pela veracidade das informações, pelos links informados e pela declaração de não uso de IA.
- A administração continua responsável por:
  - avaliar e aprovar/rejeitar **novos cadastros de artistas**;
  - selecionar os destaques do carrossel da página inicial;
  - revisar denúncias, corrigir informações e remover conteúdos que violem as regras (ex.: uso de IA, direitos autorais, links inválidos ou conteúdo fora do foco geek).

**Futuro:** as ações descritas acima dependem do painel do artista e das ferramentas administrativas.

## 6. Regras do produto

1. O foco principal do Geek Music é música geek.
2. As notícias devem se limitar a lançamentos, novos artistas e shows ou eventos relacionados à música geek.
3. O site não será um portal de notícias gerais sobre animes, jogos, filmes ou cultura pop.
4. As músicas e os links divulgados devem ter origem identificável e, sempre que possível, direcionar para fontes oficiais.
5. A divulgação de shows deve utilizar informações verificáveis e links oficiais quando disponíveis.
6. O cadastro de conteúdo deve manter informações organizadas para facilitar a pesquisa e a navegação.
7. A plataforma não deve disponibilizar conteúdo protegido por direitos autorais sem a devida autorização.
8. Quando houver ferramentas administrativas de gestão, a administração poderá cadastrar e revisar músicas, artistas, lançamentos e eventos; hoje existe apenas painel admin de visão geral (somente leitura), sem ações de gestão.
9. Artistas não aprovados não podem publicar conteúdo no Geek Music.
10. Após a aprovação do artista, suas músicas podem ser publicadas diretamente pelo painel, sem aprovação administrativa individual por música.
11. A seleção dos destaques do carrossel da página inicial é responsabilidade da administração.
12. Músicas produzidas com IA não serão aceitas. O artista deve declarar o uso (ou não) de IA na produção musical ao se cadastrar e ao publicar músicas.
13. A aprovação de artista exige os dois critérios obrigatórios: pelo menos uma música com 10 mil visualizações e canal no YouTube com pelo menos 5 mil inscritos, comprováveis por links.
14. Em caso de rejeição do cadastro de artista, o artista deve receber o motivo da decisão.
15. A administração pode remover ou ocultar conteúdos publicados que violem as regras (uso de IA, direitos autorais, links inválidos ou fora do foco geek).

## 7. Primeira versão (MVP)

O MVP demonstra a proposta central do produto sem tentar implementar todos os recursos de uma plataforma musical completa.

### Incluído e implementado

- Home com destaques e seções de descoberta;
- Catálogo de músicas com busca, filtros, estado vazio e carregamento progressivo;
- Página de detalhe da música com tratamento de id inválido;
- Diretório de artistas e perfil individual do artista;
- Área de lançamentos e novos artistas;
- Divulgação de shows e eventos;
- Destaques e seções da Home com fonte independente por bloco (banco ou conteúdo demonstrativo original);
- Links para ouvir músicas em plataformas externas;
- Cadastro real de usuário comum e artista;
- Login real, sessões, CSRF e logout protegido;
- Minha Conta com dados reais e separação entre usuário comum e artista.

### Implementado parcialmente

- Exibição de perfil artístico, gêneros, links, solicitação e músicas próprias em Minha Conta;
- Fluxo de aprovação de artista: status consultável, mas sem envio de solicitação nem análise administrativa;
- Consultas públicas do catálogo, artistas e lançamentos ao banco, em modo somente leitura, com fallback demonstrativo independente por seção; eventos continuam demonstrativos por falta de tabela.

### Planejado para etapas futuras

- Favoritos e configurações de conta;
- Ranking automático de músicas mais ouvidas;
- Reprodução de áudio integrada, conforme direitos e viabilidade;
- Envio de solicitação de aprovação e fluxo administrativo de análise/gestão;
- Painel do artista com cadastro, edição, publicação e exclusão de músicas;
- Ferramentas administrativas de gestão para avaliação de artistas, denúncias e remoções (além do painel admin atual, que é somente leitura);
- Recuperação de senha, verificação de e-mail e recomendações personalizadas.

Os itens futuros poderão ser priorizados conforme o andamento do desenvolvimento e o retorno dos usuários.

## 8. Critérios de aceitação iniciais

A primeira versão pode ser considerada funcional quando:

- O usuário consegue abrir o site e visualizar o catálogo;
- As músicas apresentam informações básicas e links válidos ou identificados como exemplo;
- A pesquisa permite localizar músicas ou artistas cadastrados;
- Os filtros permitem explorar músicas por gênero e obra relacionada;
- O usuário consegue abrir o perfil de um artista e visualizar suas músicas;
- As áreas de lançamentos, novos artistas e shows exibem publicações relacionadas à música geek;
- A página inicial apresenta conteúdos em destaque;
- A navegação entre as páginas principais funciona corretamente;
- Um visitante consegue criar conta comum ou de artista e entrar com e-mail e senha;
- Contas bloqueadas/excluídas não conseguem entrar;
- A página Minha Conta exibe os dados reais do usuário e encerra a sessão somente por POST com CSRF válido.

## 9. Conteúdo e administração

Para manter a qualidade e a organização do catálogo, a primeira versão conserva conteúdo demonstrativo selecionado manualmente como fallback das seções públicas sem conteúdo elegível no banco. Eventos também usam conteúdo demonstrativo. Antes de divulgar uma música, artista, lançamento ou evento, devem ser conferidas as informações essenciais e a origem dos links.

As publicações de shows devem informar claramente data, local e fonte oficial sempre que esses dados estiverem disponíveis. Informações desatualizadas devem ser corrigidas ou removidas.

Com a implementação do fluxo administrativo (seção 5.10), a administração passará a ter também as responsabilidades de:

- Avaliar solicitações de cadastro de artistas;
- Verificar links de comprovação de alcance (visualizações e inscritos);
- Aprovar ou rejeitar cadastros, sempre com motivo em caso de rejeição;
- Revisar músicas, capas, descrições e links já publicados por artistas, sem criar aprovação individual prévia por música;
- Garantir que conteúdos com uso de IA não sejam publicados.

**Estado atual:** existe painel admin somente leitura (`pages/admin/index.php`) com contagens reais e acesso protegido por perfil; não existe fluxo de moderação/gestão administrativa implementado.

## 10. Tecnologias e ambiente de desenvolvimento

Tecnologias usadas no desenvolvimento atual:

- **PHP:** lógica do servidor, autenticação e renderização das páginas;
- **MySQL/MariaDB:** banco de dados com schema em `sql/schema.sql`;
- **PDO:** acesso ao banco com prepared statements;
- **HTML5:** estrutura das páginas;
- **CSS3:** estilos próprios e responsivos;
- **JavaScript simples:** interações locais, sem framework;
- **FlyonUI por CDN:** componentes visuais e de abas;
- **XAMPP:** ambiente local de desenvolvimento;
- **Visual Studio Code:** editor de código.

A configuração local de banco fica em `config/database.local.php`, fora do Git. O modelo versionável é `config/database.example.php`, sem credenciais reais.

## 11. Indicadores de evolução

Para avaliar o desenvolvimento e a utilidade do Geek Music, poderão ser acompanhados:

- Quantidade de músicas e artistas cadastrados;
- Quantidade de artistas independentes apresentados;
- Quantidade de lançamentos e eventos divulgados;
- Acessos às páginas de músicas e artistas;
- Cliques nos links externos para ouvir músicas ou consultar eventos;
- Uso da pesquisa e dos filtros;
- Quantidade de contas comuns e de artistas criadas.

## 12. Resumo do produto

O Geek Music é uma plataforma de descoberta e divulgação musical voltada ao universo geek. Seu foco é reunir músicas e artistas, facilitar a busca por gênero e obra relacionada e manter o público atualizado sobre lançamentos, novos artistas e shows.

As páginas públicas de músicas, artistas e lançamentos consultam o banco em modo somente leitura e usam fallback demonstrativo independente quando não há conteúdo público elegível daquele tipo; eventos continuam demonstrativos. A base de contas também está implementada: cadastro comum e de artista, login com PDO e hash de senha, sessões reais, CSRF, logout por POST e Minha Conta com dados reais. Permanecem parciais as ações de edição, publicação, exclusão e envio de solicitação. Favoritos, player interno, ranking automático e ações administrativas permanecem futuras, preservando as regras de aprovação de artistas, os critérios de alcance e a proibição de músicas produzidas com IA.
