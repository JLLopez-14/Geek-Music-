# PLANO.md - Geek Music (MVP / Evolução)

Plano simples para um iniciante, com tarefas pequenas e verificáveis.

**Estado acadêmico:** páginas públicas de música, artista e lançamento consultam o banco em modo somente leitura; eventos e os fallbacks ainda são demonstrativos. Cadastro/login, verificação de e-mail e convites individuais de artista (transporte simulado em desenvolvimento) e dashboard existem; recuperação de senha, solicitação/análise de aprovação e publicação ainda não estão implementadas. A migration de convites foi aplicada ao `geek_music` local após backup/restauração validados.

## 1) Estrutura de arquivos (estado atual)

Estrutura usada no XAMPP, sem frameworks:

```text
geek-music/
├── index.php                       # Home (implementada)
├── pages/
│   ├── musicas.php                 # Catálogo: busca, filtros, estado vazio e carregar mais
│   ├── musica.php                  # Detalhe real ou demonstrativo, preservando a origem
│   ├── artistas.php                # Diretório de artistas
│   ├── artista.php                 # Perfil real ou demonstrativo, com músicas relacionadas
│   ├── lancamentos.php             # Lançamentos e novos artistas (abas)
│   ├── eventos.php                 # Shows e eventos
│   ├── verificar-email.php         # Confirmação por POST/CSRF
│   ├── convite-artista.php         # Preparação e resgate de convite por POST/CSRF
│   ├── dados-musicas.php           # Fonte canônica de fallback das músicas demonstrativas
│   ├── dados-artistas.php          # Fonte canônica de fallback dos artistas demonstrativos
│   ├── login.php                   # Login real (PDO + password_verify)
│   ├── cadastro.php                # Cadastro real (comum/artista)
│   ├── logout.php                  # Logout por POST com CSRF
│   ├── minha-conta.php             # Dashboard com dados reais do banco
│   └── admin/
│       ├── index.php               # Visão geral administrativa
│       └── convites-artista.php    # Gerenciamento administrativo de convites
├── includes/
│   ├── header.php                  # Cabeçalho, menu e ação Entrar/Minha conta
│   ├── footer.php                  # Rodapé
│   ├── auth.php                    # Sessão, autenticação e CSRF
│   ├── db.php                      # Conexão PDO (credenciais fora do Git)
│   ├── catalogo-musicas.php        # Consultas públicas de músicas e lançamentos
│   ├── catalogo-artistas.php       # Consultas públicas de artistas
│   ├── demo-conteudo.php           # Adaptadores e fallback dos dados demonstrativos
│   ├── email-verification.php      # Tokens, consumo e rate limit
│   ├── email-transport.php         # Transporte simulado exclusivo de desenvolvimento
│   └── artist-invitations.php      # Emissão, resgate, conversão e elegibilidade
├── config/
│   ├── database.example.php        # Modelo versionável, sem senha real
│   └── database.local.php          # Configuração local, ignorada pelo Git
├── assets/
│   ├── css/style.css               # Tema escuro preto/vermelho/branco e responsividade
│   ├── js/
│   │   ├── main.js                 # JavaScript simples
│   │   ├── email-verification.js   # Confirmação segura sem script externo
│   │   └── artist-invitation.js    # Resgate seguro e cópia local de link admin
│   └── images/logo-geek-music.webp # Logo oficial
├── sql/
│   ├── schema.sql                  # Estrutura MySQL/MariaDB para novas instalações
│   └── migrations/                 # Migrações versionadas para bancos existentes
│       ├── 20261230_001_email_verification.sql
│       └── 20261230_002_artist_invitations.sql
├── scripts/
│   ├── README-admin.md
│   ├── README-email-verification.md
│   ├── README-artist-invitations.md
│   └── create_admin_user.php
├── .gitignore                      # Protege configuração local e arquivos temporários
├── AGENTS.md
├── DESIGN.md
├── NAVEGACAO.md
├── PRODUCT.md
├── ROADMAP.md                     # Plano aprovado de pré-lançamento
└── wireframes.html
```

**Observações de arquivo:**

- Não há `sql/seed.sql` neste momento.
- `config/database.local.php` existe localmente, mas é ignorado pelo Git.
- `pages/dados-musicas.php` e `pages/dados-artistas.php` são fontes canônicas do fallback demonstrativo; links de conteúdo demo usam `origem=demo` e resolvem IDs por esses arquivos.
- As consultas públicas estão em modo somente leitura. Busca sem resultados não ativa fallback; falha de conexão/SQL também não é tratada como banco vazio.
- `pages/eventos.php` e o bloco de eventos da Home continuam demonstrativos, pois não há tabela de eventos no schema.
- No código atual o fallback demonstrativo não distingue ambiente. A decisão aprovada é mantê-lo somente no desenvolvimento; a separação ainda precisa ser implementada.
- O tema visual usa FlyonUI por CDN e CSS próprio; não há framework front-end instalado.

## 2) Etapas concluídas

### Base pública

- [x] Home (`index.php`) com layout, destaques e seções de descoberta.
- [x] Catálogo de músicas (`pages/musicas.php`) com busca, filtros, estado vazio e carregamento progressivo.
- [x] Detalhe da música (`pages/musica.php`) com tratamento de id ausente/inválido.
- [x] Diretório de artistas (`pages/artistas.php`) com busca, filtro e badge de independente.
- [x] Perfil do artista (`pages/artista.php`) com tratamento de id inválido e músicas relacionadas.
- [x] Lançamentos e novos artistas (`pages/lancamentos.php`) com abas, filtros e estados vazios.
- [x] Eventos (`pages/eventos.php`) com busca, cidade, tipo, ordenação e links placeholder.
- [x] Integração pública somente leitura de músicas, artistas e lançamentos, com fallback demonstrativo independente por tipo/seção e preservação dos relacionamentos/IDs canônicos.
- [x] Componentes globais (`includes/header.php`, `includes/footer.php`).
- [x] Estilo base/responsivo e JavaScript simples (`assets/css/style.css`, `assets/js/main.js`).

### Infraestrutura de banco

- [x] Criar `sql/schema.sql` com `usuarios`, `perfis_artistas`, `artista_links`, `solicitacoes_aprovacao_artista`, `generos`, `artista_generos`, `musicas`, `musica_generos`, `obras` e `musica_obras`.
- [x] Criar `config/database.example.php` com placeholders e sem senha real.
- [x] Criar `config/database.local.php` localmente e protegê-lo via `.gitignore`.
- [x] Implementar conexão PDO centralizada em `includes/db.php`, com prepared statements e `EMULATE_PREPARES = false`.
- [x] Criar e aplicar migration aditiva de verificação de e-mail ao banco local `geek_music`; backup e restauração pré-migration validados.
- [x] Criar e aplicar migration aditiva para convites individuais ao `geek_music` local; backup atual e restauração foram validados antes da aplicação.

### Contas e autenticação

- [x] Cadastro real de usuário comum e artista com validação no servidor.
- [x] Senha armazenada com `password_hash()` e verificada com `password_verify()`.
- [x] Login real por e-mail/senha com prepared statements.
- [x] Sessão própria (`geekmusic_session`), regeneração de ID e cookie `httponly`/`SameSite=Lax`.
- [x] Tokens CSRF por formulário em cadastro, login e logout.
- [x] Logout somente por POST com CSRF válido.
- [x] Bloqueio de contas `bloqueado` e `excluido` no login.
- [x] Revalidação da conta ativa no banco ao acessar Minha Conta.
- [x] Header alternando entre “Entrar” e “Minha conta”.
- [x] Verificação de e-mail com token hashado de uso único, validade de 24 horas, CSRF, reenvio e simulador local; login permanece permitido sem confirmação.
- [x] Convites individuais de artista: administração protegida, resgate POST/CSRF, conversão transacional e controle de elegibilidade.

### Minha Conta

- [x] Dashboard protegido com dados reais do banco.
- [x] Separação visual entre usuário comum e artista.
- [x] Exibição de perfil do artista, biografia, gêneros, links externos, status de aprovação e músicas próprias.
- [x] Exibição de solicitação de aprovação quando existe registro no banco.
- [x] Ações indisponíveis sinalizadas como “em breve” ou desabilitadas.

## 3) Estado atual: implementado, parcial e futuro

| Item | Estado | Observação |
|---|---|---|
| Home, catálogo, detalhe, artistas, perfil, lançamentos e novos artistas | **Implementado** | Banco somente leitura quando há conteúdo público elegível; fallback demo independente por seção |
| Eventos | **Implementado** | Conteúdo demonstrativo; sem tabela de eventos no schema |
| Cadastro comum/artista, login, hash, sessão, CSRF, logout, bloqueio de contas | **Implementado** | Base real com PDO |
| Verificação de e-mail | **Implementada para desenvolvimento** | Token hashado, CSRF e simulador local; sem transporte real e sem bloqueio de login |
| Convites individuais de artista | **Implementados** | Migração aplicada localmente em MariaDB 10.4.32; banco principal tem 12 tabelas e nenhum convite fictício |
| Minha Conta e separação comum/artista | **Implementado** | Dashboard de consulta com dados reais |
| Perfil/gêneros/links/solicitação/músicas próprias do artista | **Implementado** | Exibição em Minha Conta |
| Correção/retificação e exclusão de dados pessoais; atendimento aos direitos dos titulares | **P0 planejado antes do cadastro público** | Procedimentos e revisão jurídica ainda pendentes |
| Edição estética de perfil | **P2 planejado** | Ação desabilitada no código atual |
| Aprovação de artista, publicação direta por aprovados e moderação administrativa | **P0 aprovado, não implementado** | Critérios e regra sem aprovação individual da publicação preservados |
| Favoritos e configurações não essenciais | **P2 planejado** | Cards “Em breve” em Minha Conta |
| Player interno e contagem de reproduções | **Futuro** | Reprodução atual por links externos |
| Recuperação de senha e entrega real de e-mail | **P0 para abertura do cadastro público** | Não implementados/configurados |
| Administração (visão geral) | **Implementado (parcial)** | `pages/admin/index.php` protegido por perfil admin; contagens reais; sem ações de gestão |
| Administração, moderação e denúncias (ações) | **Futuro** | Fora do escopo atual |

## 4) Próximas etapas

O plano oficial, com prioridades, dependências e critérios de conclusão, fica em `ROADMAP.md`. Segurança e privacidade acompanham todas as etapas. O cadastro público só será aberto após a implementação e validação dos requisitos essenciais de segurança e privacidade.

- [ ] Executar as etapas aprovadas de pré-lançamento descritas em `ROADMAP.md`; não tratar itens planejados como implementados.

## 5) Definição de “pronto”

Uma tarefa está pronta quando:

- funciona no XAMPP local;
- não quebra as páginas já existentes;
- mantém o código simples e legível para iniciantes;
- passa pelo checklist do `AGENTS.md`;
- atende ao escopo do `PRODUCT.md`;
- usa prepared statements para qualquer consulta com entrada do usuário;
- preserva credenciais locais fora do Git;
- em ambientes públicos, não exibe conteúdo demonstrativo;
- não descreve como implementado algo que ainda está desabilitado ou apenas planejado.

## 6) Limites e direção aprovada

- Não alterar as regras de aprovação aprovadas: pelo menos 10.000 visualizações em uma música e 5.000 inscritos no YouTube, ambos obrigatórios; músicas produzidas com IA não são aceitas.
- Após aprovado, o artista poderá publicar sem aprovação administrativa individual da música; a administração será responsável pela moderação.
- O beta inicial é fechado, com artistas convidados. As regras de convites individuais estão aprovadas e implementadas; transições detalhadas de aprovação/rejeição permanecem futuras.
- Convites individuais agora seguem as decisões aprovadas em `PRODUCT.md`; elegibilidade não substitui aprovação manual futura.
- Conteúdo demonstrativo permanece disponível somente no ambiente de desenvolvimento, após a etapa de separação de ambientes.
- Cadastro público de usuários somente após requisitos de segurança e privacidade implementados e validados.
- Eventos serão publicados manualmente pela administração com fontes verificadas; a operação concreta permanece a definir no Roadmap.
- Não contratar hospedagem nem iniciar despesas antes da conclusão dos requisitos essenciais.
- Substituir o tema preto/vermelho/branco ou adicionar frameworks sem necessidade real.
