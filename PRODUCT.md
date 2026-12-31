# PRODUCT.md - Geek Music

## 1. Visão geral

**Geek Music** é uma plataforma digital dedicada à descoberta e divulgação de músicas do universo geek. O objetivo é reunir, em um só lugar, músicas, artistas e novidades relacionadas a esse cenário, facilitando a descoberta de conteúdos pelo público e dando mais visibilidade a artistas independentes.

A plataforma é apresentada como um site PHP e pode evoluir conforme o projeto crescer.

### Estado atual resumido (23/12/2026)

Legenda usada neste documento: **Implementado** (existe e funciona no estado atual), **Parcial** (existe apenas para consulta ou em parte, com ações pendentes) e **Futuro** (regra/ideia documentada, ainda sem implementação).

| Área | Estado atual |
|---|---|
| Home, catálogo, detalhe da música, diretório de artistas, perfil do artista e lançamentos/novos artistas | **Implementado** com consultas somente leitura; fallback demo ainda não está restrito por ambiente |
| Eventos | **Demonstrativo**; não há tabela no schema. Publicação manual verificada está aprovada, mas não implementada |
| Cadastro, login, sessão, CSRF, logout e validação de contas | **Implementado no código acadêmico**; cadastro público aguarda os requisitos essenciais de segurança e privacidade |
| Verificação de e-mail | **Implementada para desenvolvimento**, com token de 24 horas e simulador local; login continua permitido e entrega real não está configurada |
| Convites individuais para artistas | **Implementados**; migration aditiva aplicada ao banco local `geek_music` após validação de backup/restauração |
| Painel admin de convites | **Implementado** para criar, copiar, consultar e revogar convites; o restante do painel permanece somente leitura |
| Minha Conta com dados reais do banco, separação usuário comum/artista e exibição de perfil, gêneros, links, solicitação e músicas próprias para artistas | **Implementado** como dashboard de consulta |
| Painel admin em `/pages/admin/index.php` protegido por `tipo_conta = admin`, com contagens reais e área de convites | **Implementado parcialmente**: convites são gerenciáveis; aprovação, publicação e moderação não estão disponíveis |
| Correção/retificação e exclusão de dados pessoais; atendimento aos direitos dos titulares | **P0 antes da abertura do cadastro público**; procedimentos e revisão jurídica pendentes |
| Edição estética de perfil | **P2 planejado**; botão desabilitado no código atual |
| Aprovação de artistas, publicação direta por artistas aprovados e moderação administrativa | **P0 aprovado; fluxo ainda não implementado** |
| Favoritos | **P2 planejado** |
| Ranking automático e player interno | **P3 não aprovado para este Roadmap** |

> O banco MySQL (`sql/schema.sql`) é consultado em modo somente leitura pelas páginas públicas de músicas, artistas e lançamentos. No código atual, se uma seção não tem conteúdo elegível, ela usa dados demonstrativos sem distinção de ambiente. A decisão aprovada é restringir esses dados ao desenvolvimento; essa separação ainda não foi implementada. Eventos permanecem demonstrativos até a publicação manual com fontes verificadas estar disponível.

### Direção aprovada para pré-lançamento

- O primeiro lançamento será um beta fechado com artistas convidados.
- Os convites são individuais e associados ao e-mail do destinatário; expiram em sete dias, são de uso único e há no máximo um convite ativo por e-mail. Admins podem revogar convites não utilizados e emitir novos após expiração ou revogação.
- Convites podem ser resgatados por contas existentes; uma conta comum pode ser convertida em artista. O resgate exige login, conta ativa, e-mail verificado correspondente e confirmação explícita por POST/CSRF. A conversão renova o ID da sessão e atualiza o tipo autenticado; conta admin nunca é convertida.
- Cadastro como artista sem convite continua permitido, mas a conta não fica elegível para solicitar aprovação até utilizar um convite.
- Utilizar convite cria/reutiliza o perfil como `nao_solicitado`; não aprova o artista nem permite publicar músicas.
- O admin pode copiar o link de uso único e pedir o registro no simulador local em desenvolvimento. Não há envio real; o token puro só aparece na resposta da geração e, quando escolhido, no arquivo privado da mensagem simulada.
- Conteúdo demonstrativo é permitido no desenvolvimento; a implementação atual ainda não separa ambientes e pode exibir fallback demo. A etapa de ambiente deverá impedir sua exibição pública.
- Artistas aprovados poderão publicar músicas diretamente, sem aprovação individual da publicação; a administração será responsável pela moderação.
- Cadastro público de usuários só será disponibilizado após os requisitos essenciais de segurança e privacidade serem implementados e validados.
- Correção/retificação, exclusão de conta e atendimento aos direitos dos titulares são requisitos P0 antes da abertura do cadastro público; procedimentos dependem de aprovação e revisão jurídica.
- Personalização estética de perfil e favoritos são P2 e não substituem os direitos essenciais sobre dados pessoais.
- Eventos serão publicados manualmente pela administração, com informações e fontes verificadas.
- Contratação de hospedagem e outros investimentos ocorrerá após a conclusão dos requisitos essenciais.
- O planejamento e as dependências estão em `ROADMAP.md`; detalhes operacionais ainda pendentes não são regras de negócio definidas.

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

Na conta do artista, o dashboard **Minha Conta** exibe dados reais do banco: perfil, biografia, gêneros, links externos, solicitação de aprovação e músicas próprias. A edição estética do perfil está desabilitada e é P2; correção/exclusão de dados pessoais e direitos dos titulares são requisitos P0 descritos no Roadmap.

### 5.4 Lançamentos e novos artistas — **Implementado**

A área apresenta lançamentos e novos artistas em abas. No código atual, lançamentos consultam músicas públicas com data e novos artistas consultam artistas aprovados/ativos, cada seção com fallback demonstrativo. Os dados demonstrativos usam IDs canônicos. A separação entre desenvolvimento e ambiente público ainda está pendente.

### 5.5 Shows e eventos — **Implementado**

O código atual exibe eventos demonstrativos e links de exemplo. A direção aprovada é que a administração publique eventos manualmente com informações e fontes verificadas; essa operação ainda não está implementada.

A plataforma tem caráter informativo: a divulgação de um evento não significa que o Geek Music seja seu organizador ou responsável pela venda de ingressos. Os links atuais são identificados como exemplos/placeholders.

### 5.6 Favoritos — **Futuro**

Usuários com conta poderão salvar músicas e artistas em uma lista de favoritos. A funcionalidade ainda não foi implementada.

### 5.7 Destaques e ranking — **Destaques implementados; ranking futuro**

A página inicial escolhe a fonte por bloco. O fallback demonstrativo ainda pode aparecer quando o banco não tem conteúdo elegível; a decisão aprovada é restringi-lo ao desenvolvimento, mas a separação de ambientes ainda não está implementada.

Os blocos da Home escolhem sua fonte independentemente: músicas, artistas e lançamentos públicos usam o banco quando disponíveis; sem conteúdo elegível para aquele bloco, é usado o conteúdo demonstrativo original. Eventos permanecem demonstrativos. Um ranking automático de músicas mais ouvidas depende de contagem de reproduções e será desenvolvido em etapa futura.

### 5.8 Reprodução e acesso às músicas — **Links externos implementados; player futuro**

O acesso às músicas ocorre por links externos oficiais ou de exemplo, exibidos nos cards e nas páginas de detalhe. Não há player interno nem hospedagem de áudio.

A reprodução interna completa não é requisito obrigatório da primeira versão. O sistema deve respeitar direitos autorais e não disponibilizar arquivos de áudio sem autorização.

### 5.9 Área de usuários, login e cadastro — **Implementado no código acadêmico; abertura pública condicionada**

A área de usuários usa MySQL, PDO e prepared statements:

- **Cadastro real:** cria conta comum ou artista, valida os dados no servidor e armazena a senha com `password_hash()`. Não faz login automático; após o cadastro, o usuário entra pela página de login.
- **Login real:** consulta o usuário por e-mail com prepared statement, verifica a senha com `password_verify()` e cria a sessão autenticada somente para contas ativas.
- **Contas bloqueadas ou excluídas:** não entram; mensagens específicas evitam expor informações sensíveis.
- **Sessão:** usada para autenticação e proteção CSRF, com regeneração de ID no login.
- **CSRF:** tokens por formulário em cadastro, login e logout.
- **Logout:** aceito apenas por POST com token CSRF válido.
- **Verificação de e-mail:** token hashado de uso único, validade de 24 horas, reenvio com invalidação do anterior e proteção contra abuso; confirmação é POST com CSRF. O transporte é simulado somente em desenvolvimento. Contas não verificadas continuam podendo fazer login.
- **Convites de artista:** gerenciamento administrativo em `pages/admin/convites-artista.php`; destinatário, hash do token, admin responsável, validade, revogação e uso ficam registrados no banco. O token de 256 bits aparece uma única vez no link de resposta; o banco guarda somente SHA-256.
- **Resgate:** `pages/convite-artista.php` não consome por GET. O fragmento é removido por JavaScript local; somente seu hash fica temporariamente na sessão do servidor. O resgate é POST/CSRF após autenticação e confirmação do e-mail correspondente.
- **Conversão:** conta comum passa a artista e ganha/reutiliza perfil em uma transação. O perfil novo inicia `nao_solicitado`; convites não concedem aprovação nem publicação. O cadastro de artista sem convite segue aceito, mas não libera elegibilidade para solicitar aprovação.
- **Abuso e estados:** índice único sobre e-mail ativo protege concorrência; convites expirados liberam a reserva ao reemitir, sem tarefa agendada. A criação administrativa tem limite técnico de 20 por admin/hora.
- **Minha Conta:** dashboard protegido, com revalidação da conta ativa no banco e dados reais do usuário.
- **Elegibilidade para aprovação:** artistas veem se o e-mail está pendente, se falta convite utilizado ou se já estão elegíveis. O formulário e a análise continuam futuros.
- **Painel admin:** `pages/admin/index.php` protegido por `geek_music_require_admin()` (sessão + conta ativa no banco + perfil `admin`), somente leitura, com contagens reais de usuários/artistas/músicas; eventos indisponíveis por ausência de tabela no schema atual.
- **Redirecionamento por perfil:** login/usuário já autenticado admin vai para o painel admin; comum/artista vai para Minha Conta.
- **Header:** alterna entre “Entrar” (visitante) e “Minha conta” (autenticado); admin autenticado também vê atalho para o painel admin.

O cadastro existe no código atual, mas sua disponibilização pública está aprovada somente após implementar e validar os requisitos essenciais de segurança e privacidade. O beta inicial será fechado com artistas convidados. A confirmação de e-mail está implementada para desenvolvimento, sem envio real e sem bloquear login nesta etapa.

Como parte desses requisitos P0, correção/retificação de dados pessoais, exclusão de conta e atendimento aos direitos dos titulares devem estar disponíveis antes da abertura do cadastro público. Procedimentos e aplicação dependem de aprovação e revisão jurídica adequada, inclusive quanto a dados de menores.

Tipos de conta:

- **Usuário comum:** conta padrão para explorar a plataforma e acompanhar seus dados.
- **Artista:** conta voltada ao perfil artístico e ao futuro fluxo de solicitação/publicação, sujeita às regras de aprovação da seção 5.10.

Não há cadastro público de administrador. O admin padrão local é criado de forma idempotente pelo script `scripts/create_admin_user.php` (senha via variável de ambiente local; apenas hash no banco; sem credencial hardcoded). O controle de acesso administrativo implementado é centralizado em `includes/auth.php` (`geek_music_require_admin()`), protegendo o painel e a gestão de convites. Recuperação de senha permanece futura; verificação de e-mail está implementada com simulador local, mas entrega real é P0 antes da abertura do cadastro.

### 5.10 Cadastro, avaliação e aprovação de artistas — **Parcial (regras definidas; fluxo aprovado, ainda não implementado)**

As regras abaixo permanecem válidas. O sistema de convites do beta está implementado; ele não substitui nem executa o fluxo de aprovação. O cadastro como artista continua disponível sem convite, mas somente artistas com convite utilizado, conta ativa e e-mail verificado correspondente ficam elegíveis para a futura solicitação. O envio da solicitação e a análise administrativa ainda não estão disponíveis.

#### 5.10.1 Conta do artista

- O artista pode criar uma conta e fazer login na plataforma.
- O artista pode usar um convite individual associado ao seu e-mail, inclusive em conta existente. Conta comum é convertida em artista preservando ID, credenciais e dados pessoais.
- O cadastro como artista continua permitido sem convite; nesse caso, Minha Conta informa que o artista não está elegível para solicitar aprovação durante o beta.
- Convite exige confirmação explícita após login e verificação do e-mail correspondente; tem validade de sete dias e uso único. Reutilização de perfil existente preserva seus dados e aprovação.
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

**Estado atual:** o formulário de cadastro não coleta a declaração de IA; ela aparece apenas quando há solicitação registrada para exibição em Minha Conta. A coleta/validação será planejada sem alterar a regra aprovada de não aceitar músicas produzidas com IA.

#### 5.10.5 Avaliação administrativa (do cadastro do artista)

- A administração é responsável por avaliar as informações, verificar os links e decidir pela **aprovação** ou **rejeição** do **cadastro do artista**.
- O status da solicitação deverá ser visível ao artista: **pendente**, **aprovado** ou **rejeitado**.
- Em caso de rejeição, o artista deverá receber o motivo da decisão.
- A administração poderá registrar observações internas e solicitar correção/reenvio, quando essa opção for habilitada.
- A avaliação administrativa acontece **apenas no cadastro do artista**. Não há aprovação individual por música.

**Estado atual:** aprovação/rejeição ainda não têm fluxo administrativo. O painel oferece visão geral somente leitura e gerenciamento de convites do beta; a implementação da análise faz parte do Roadmap aprovado.

#### 5.10.6 Painel do artista aprovado

Após a aprovação, o artista poderá publicar músicas diretamente, sem aprovação administrativa individual de cada publicação. O painel próprio planejado permitirá:

- Cadastrar músicas;
- Informar título e descrição;
- Selecionar gênero e obra relacionada (anime, jogo ou outra obra);
- Enviar a arte de capa da música;
- Adicionar links de plataformas externas onde a música está disponível;
- Declarar se houve uso de IA na produção musical.

Após o envio, a música deverá ficar **disponível publicamente** no catálogo/perfil do artista, sem precisar aguardar autorização da administração.

**Estado atual:** o dashboard exibe as músicas vinculadas ao artista, mas os botões de adicionar, editar e excluir estão desabilitados. Mesmo perfis aprovados ainda não publicam pelo produto. A administração será responsável pela moderação das publicações, conforme ferramentas e procedimentos a implementar.

#### 5.10.7 Publicação de músicas e responsabilidades após aprovação

- Depois que o artista for aprovado, ele terá liberdade para publicar suas músicas diretamente pelo próprio painel.
- Não haverá aprovação administrativa individual antes de cada publicação: após aprovado, o artista poderá publicar diretamente. A administração será responsável pela moderação posterior.
- O artista é responsável pela veracidade das informações, pelos links informados e pela declaração de não uso de IA.
- A administração continua responsável por:
  - avaliar e aprovar/rejeitar **novos cadastros de artistas**;
  - selecionar os destaques do carrossel da página inicial;
  - revisar denúncias, corrigir informações e remover conteúdos que violem as regras (ex.: uso de IA, direitos autorais, links inválidos ou conteúdo fora do foco geek).

**Estado atual:** as ações descritas acima ainda dependem do painel do artista e das ferramentas de aprovação/moderação, que não estão implementados. O gerenciamento de convites do beta já está disponível.

## 6. Regras do produto

1. O foco principal do Geek Music é música geek.
2. As notícias devem se limitar a lançamentos, novos artistas e shows ou eventos relacionados à música geek.
3. O site não será um portal de notícias gerais sobre animes, jogos, filmes ou cultura pop.
4. As músicas e os links divulgados devem ter origem identificável e, sempre que possível, direcionar para fontes oficiais.
5. A divulgação de shows deve utilizar informações verificáveis e links oficiais quando disponíveis.
6. O cadastro de conteúdo deve manter informações organizadas para facilitar a pesquisa e a navegação.
7. A plataforma não deve disponibilizar conteúdo protegido por direitos autorais sem a devida autorização.
8. Quando houver ferramentas administrativas de gestão, a administração poderá cadastrar e revisar músicas, artistas, lançamentos e eventos; hoje o painel de visão geral é somente leitura e a única ação de gestão disponível é administrar convites do beta.
9. Artistas não aprovados não podem publicar conteúdo no Geek Music.
10. Após a aprovação do artista, suas músicas podem ser publicadas diretamente pelo painel, sem aprovação administrativa individual por música.
11. A seleção dos destaques do carrossel da página inicial é responsabilidade da administração.
12. Músicas produzidas com IA não serão aceitas. O artista deve declarar o uso (ou não) de IA na produção musical ao se cadastrar e ao publicar músicas.
13. A aprovação de artista exige os dois critérios obrigatórios: pelo menos uma música com 10 mil visualizações e canal no YouTube com pelo menos 5 mil inscritos, comprováveis por links.
14. Em caso de rejeição do cadastro de artista, o artista deve receber o motivo da decisão.
15. A administração pode remover ou ocultar conteúdos publicados que violem as regras (uso de IA, direitos autorais, links inválidos ou fora do foco geek).
16. Convites do beta são individuais, associados ao e-mail e válidos por sete dias; apenas um fica ativo por e-mail e cada convite pode ser utilizado uma vez.
17. A administração pode revogar convite não utilizado e emitir outro após expiração ou revogação; não se cria convite duplicado enquanto houver um ativo.
18. O resgate exige conta ativa, login, e-mail verificado correspondente e POST explícito com CSRF. GET não consome convite.
19. Utilizar convite converte conta comum ou reutiliza conta/perfil artista, mantendo aprovação atual; conta admin não pode ser convertida.
20. Convite utilizado habilita somente elegibilidade futura para solicitação de aprovação; não aprova artista nem habilita publicação.

## 7. Primeira versão (MVP)

O MVP demonstra a proposta central do produto sem tentar implementar todos os recursos de uma plataforma musical completa.

### Incluído e implementado

- Home com destaques e seções de descoberta;
- Catálogo de músicas com busca, filtros, estado vazio e carregamento progressivo;
- Página de detalhe da música com tratamento de id inválido;
- Diretório de artistas e perfil individual do artista;
- Área de lançamentos e novos artistas;
- Interface demonstrativa de eventos com filtros; ainda não há publicações reais nem gerenciamento administrativo;
- Destaques e seções da Home com fonte independente por bloco (banco ou conteúdo demonstrativo original);
- Links para ouvir músicas em plataformas externas;
- Cadastro real de usuário comum e artista;
- Convites individuais para o beta de artistas, com resgate e elegibilidade controlados no servidor;
- Login real, sessões, CSRF e logout protegido;
- Minha Conta com dados reais e separação entre usuário comum e artista.

### Implementado parcialmente

- Exibição de perfil artístico, gêneros, links, elegibilidade para solicitação e músicas próprias em Minha Conta;
- Fluxo de aprovação: convite pode habilitar elegibilidade, mas ainda não há envio de solicitação nem análise administrativa;
- Separação de ambiente: o fallback está no código, mas ainda pode aparecer fora do desenvolvimento.

### Planejado para etapas futuras

- P0: aprovação de artistas, publicação direta por artistas aprovados, moderação administrativa e separação de ambientes;
- P0 antes da abertura do cadastro público: entrega real de verificação de e-mail, recuperação de senha, proteção contra abuso, correção/retificação e exclusão de dados pessoais e atendimento aos direitos dos titulares; procedimentos sujeitos à revisão jurídica;
- P1: publicação manual de eventos verificados pela administração;
- P2: edição estética de perfil, favoritos e configurações não essenciais;
- P3: ranking automático, recomendações personalizadas e outras expansões não aprovadas;
- Testes, infraestrutura e conteúdo autorizado para o beta fechado e, depois, eventual abertura pública;
- Beta fechado com artistas convidados e, depois, eventual abertura pública;
- O modelo aprovado mantém ouvir músicas por links externos; hospedagem própria de áudio não está neste plano.

As dependências, prioridades e critérios de conclusão das etapas estão descritos em `ROADMAP.md`. Segurança e privacidade acompanham todas as etapas.

## 8. Critérios de aceitação da base acadêmica

A primeira versão pode ser considerada funcional quando:

- O usuário consegue abrir o site e visualizar o catálogo;
- As músicas apresentam informações básicas e links válidos ou identificados como exemplo;
- A pesquisa permite localizar músicas ou artistas cadastrados;
- Os filtros permitem explorar músicas por gênero e obra relacionada;
- O usuário consegue abrir o perfil de um artista e visualizar suas músicas;
- As áreas de lançamentos, novos artistas e shows exibem publicações relacionadas à música geek;
- A página inicial apresenta conteúdos em destaque;
- A navegação entre as páginas principais funciona corretamente;
- O código acadêmico permite criar conta comum ou de artista e entrar com e-mail e senha; a disponibilização pública está condicionada aos requisitos essenciais de segurança e privacidade;
- Contas bloqueadas/excluídas não conseguem entrar;
- A página Minha Conta exibe os dados reais do usuário e encerra a sessão somente por POST com CSRF válido.

## 9. Conteúdo e administração

Para manter a qualidade e a organização do catálogo, o código acadêmico conserva conteúdo demonstrativo como fallback. A decisão aprovada restringe esse conteúdo ao desenvolvimento; a separação ainda precisa ser implementada antes da versão pública. Eventos também são demonstrativos no estado atual. O beta e a versão pública devem usar conteúdo autorizado e informações verificadas.

As publicações de shows devem informar claramente data, local e fonte oficial sempre que esses dados estiverem disponíveis. Informações desatualizadas devem ser corrigidas ou removidas.

Com a implementação do fluxo administrativo (seção 5.10), a administração passará a ter também as responsabilidades de:

- Avaliar solicitações de cadastro de artistas;
- Verificar links de comprovação de alcance (visualizações e inscritos);
- Aprovar ou rejeitar cadastros, sempre com motivo em caso de rejeição;
- Revisar músicas, capas, descrições e links já publicados por artistas, sem criar aprovação individual prévia por música;
- Garantir que conteúdos com uso de IA não sejam publicados.

**Estado atual:** existe painel admin somente leitura (`pages/admin/index.php`) com contagens reais e acesso protegido por perfil; não existe fluxo de aprovação/moderação/gestão implementado. A direção aprovada prevê publicação direta por artistas aprovados e moderação administrativa posterior, sem aprovação individual da música.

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
