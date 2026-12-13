# PRODUCT.md — Geek Music

## 1. Visão geral

**Geek Music** é uma plataforma digital dedicada à descoberta e divulgação de músicas do universo geek. O objetivo é reunir, em um só lugar, músicas, artistas e novidades relacionadas a esse cenário, facilitando a descoberta de conteúdos pelo público e dando mais visibilidade a artistas independentes.

A plataforma será apresentada inicialmente como um site, com possibilidade de evolução conforme o projeto crescer.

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

### 5.1 Catálogo de músicas

O sistema deverá apresentar músicas cadastradas na plataforma, com informações como título, artista, gênero e obra ou tema relacionado, quando aplicável.

### 5.2 Pesquisa e filtros

O usuário poderá localizar conteúdos por meio de pesquisa e filtros, como:

- Nome da música;
- Nome do artista;
- Gênero musical (por exemplo: rap, funk, rock, metal e eletrônico);
- Anime, jogo ou outra obra relacionada.

### 5.3 Perfis de artistas

Cada artista poderá ter uma página de perfil com informações básicas e suas músicas cadastradas. O objetivo é facilitar o conhecimento e a divulgação de artistas, especialmente os independentes.

Na primeira versão, o cadastro e a atualização dos perfis poderão ser feitos pela administração da plataforma. Uma área para os próprios artistas gerenciarem seus perfis poderá ser considerada futuramente.

### 5.4 Lançamentos e novos artistas

A plataforma terá uma área de novidades dedicada a:
- Lançamentos de músicas e álbuns;
- Apresentação e divulgação de novos artistas do cenário geek.

### 5.5 Shows e eventos

O Geek Music poderá divulgar shows e eventos relacionados à música geek. Cada publicação poderá apresentar informações como nome do evento, artista ou atração, data, local e link oficial para mais informações ou ingressos, quando disponíveis.

A plataforma terá caráter informativo: a divulgação de um evento não significa que o Geek Music seja seu organizador ou responsável pela venda de ingressos.

### 5.6 Favoritos

Usuários com conta poderão salvar músicas e artistas em uma lista de favoritos para encontrá-los com facilidade posteriormente.

### 5.7 Destaques e ranking

A página inicial poderá apresentar músicas e artistas em destaque. Também está prevista uma área de músicas mais ouvidas.

Na primeira versão, os destaques poderão ser selecionados manualmente pela administração. Um ranking automático dependerá da implementação de contagem de reproduções e será desenvolvido em uma etapa futura.

### 5.8 Reprodução e acesso às músicas

O projeto prevê duas possibilidades de acesso às músicas:
- Reprodução por meio de um serviço ou player integrado, quando houver autorização e viabilidade técnica;
- Acesso à música em plataformas externas, por meio de links oficiais.

A reprodução interna completa não é requisito obrigatório da primeira versão. O sistema deverá respeitar direitos autorais e não disponibilizar arquivos de áudio sem autorização.

## 6. Regras do produto

1. O foco principal do Geek Music é música geek.
2. As notícias devem se limitar a lançamentos, novos artistas e shows ou eventos relacionados à música geek.
3. O site não será um portal de notícias gerais sobre animes, jogos, filmes ou cultura pop.
4. As músicas e os links divulgados devem ter origem identificável e, sempre que possível, direcionar para fontes oficiais.
5. A divulgação de shows deve utilizar informações verificáveis e links oficiais quando disponíveis.
6. O cadastro de conteúdo deve manter informações organizadas para facilitar a pesquisa e a navegação.
7. A plataforma não deve disponibilizar conteúdo protegido por direitos autorais sem a devida autorização.
8. Na versão inicial, a administração poderá ser responsável por cadastrar e revisar músicas, artistas, lançamentos e eventos.

## 7. Primeira versão (MVP)

O MVP é a primeira versão funcional do Geek Music. Seu objetivo é demonstrar a proposta central do produto sem tentar implementar todos os recursos de uma plataforma musical completa.

### Incluído no MVP

- Catálogo de músicas;
- Pesquisa e filtros básicos;
- Páginas de artistas;
- Área de lançamentos e novos artistas;
- Área de divulgação de shows e eventos;
- Destaques selecionados pela administração;
- Links para ouvir músicas em plataformas externas.

### Planejado para etapas posteriores

- Cadastro e login de usuários;
- Lista de músicas e artistas favoritos;
- Reprodução de áudio integrada, conforme direitos e viabilidade;
- Ranking automático de músicas mais ouvidas;
- Área para artistas cadastrarem e atualizarem o próprio conteúdo;
- Recomendações personalizadas.

Os itens posteriores poderão ser priorizados conforme o andamento do desenvolvimento e o retorno dos usuários.

## 8. Critérios de aceitação iniciais

A primeira versão poderá ser considerada funcional quando:

- O usuário conseguir abrir o site e visualizar o catálogo;
- As músicas apresentarem informações básicas e links válidos;
- A pesquisa permitir localizar músicas ou artistas cadastrados;
- Os filtros permitirem explorar músicas por gênero e obra relacionada;
- O usuário conseguir abrir o perfil de um artista e visualizar suas músicas;
- As áreas de lançamentos, novos artistas e shows exibirem publicações relacionadas à música geek;
- A página inicial apresentar conteúdos em destaque;
- A navegação entre as páginas principais funcionar corretamente.

## 9. Conteúdo e administração

Para manter a qualidade e a organização do catálogo, a primeira versão poderá utilizar cadastro administrativo. Antes de publicar uma música, artista, lançamento ou evento, devem ser conferidas as informações essenciais e a origem dos links.

As publicações de shows devem informar claramente data, local e fonte oficial sempre que esses dados estiverem disponíveis. Informações desatualizadas devem ser corrigidas ou removidas.

## 10. Tecnologias e ambiente de desenvolvimento

Tecnologias previstas para o desenvolvimento inicial:

- **PHP:** lógica do lado do servidor;
- **MySQL:** armazenamento de dados;
- **HTML:** estrutura das páginas;
- **CSS:** apresentação visual;
- **XAMPP:** ambiente local de desenvolvimento;
- **Visual Studio Code:** editor de código.

A arquitetura poderá evoluir conforme as necessidades do projeto.

## 11. Indicadores de evolução

Para avaliar o desenvolvimento e a utilidade do Geek Music, poderão ser acompanhados:

- Quantidade de músicas e artistas cadastrados;
- Quantidade de artistas independentes apresentados;
- Quantidade de lançamentos e eventos divulgados;
- Acessos às páginas de músicas e artistas;
- Cliques nos links externos para ouvir músicas ou consultar eventos;
- Uso da pesquisa e dos filtros.

## 12. Resumo do produto

O Geek Music é uma plataforma de descoberta e divulgação musical voltada ao universo geek. Seu foco é reunir músicas e artistas, facilitar a busca por gênero e obra relacionada e manter o público atualizado sobre lançamentos, novos artistas e shows. A primeira versão prioriza um catálogo organizado, perfis de artistas, pesquisa, filtros e divulgação de novidades, deixando recursos mais complexos para etapas futuras.
