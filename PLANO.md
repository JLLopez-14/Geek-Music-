# PLANO.md - Geek Music (MVP / Evolução)

Plano simples para um iniciante, com tarefas pequenas e verificáveis.

**Status (23/12/2026):** a base pública consulta o banco em modo somente leitura para músicas, artistas e lançamentos, com fallback demonstrativo independente por seção. Eventos continuam demonstrativos porque o schema não possui tabela de eventos. Autenticação real, Minha Conta e painel admin somente leitura também estão implementados. Permanecem pendentes ações desabilitadas, fluxo administrativo de gestão e recursos futuros de produto.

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
│   ├── dados-musicas.php           # Fonte canônica de fallback das músicas demonstrativas
│   ├── dados-artistas.php          # Fonte canônica de fallback dos artistas demonstrativos
│   ├── login.php                   # Login real (PDO + password_verify)
│   ├── cadastro.php                # Cadastro real (comum/artista)
│   ├── logout.php                  # Logout por POST com CSRF
│   └── minha-conta.php             # Dashboard com dados reais do banco
├── includes/
│   ├── header.php                  # Cabeçalho, menu e ação Entrar/Minha conta
│   ├── footer.php                  # Rodapé
│   ├── auth.php                    # Sessão, autenticação e CSRF
│   ├── db.php                      # Conexão PDO (credenciais fora do Git)
│   ├── catalogo-musicas.php        # Consultas públicas de músicas e lançamentos
│   ├── catalogo-artistas.php       # Consultas públicas de artistas
│   └── demo-conteudo.php           # Adaptadores e fallback dos dados demonstrativos
├── config/
│   ├── database.example.php        # Modelo versionável, sem senha real
│   └── database.local.php          # Configuração local, ignorada pelo Git
├── assets/
│   ├── css/style.css               # Tema escuro preto/vermelho/branco e responsividade
│   ├── js/main.js                  # JavaScript simples
│   └── images/logo-geek-music.webp # Logo oficial
├── sql/
│   └── schema.sql                  # Estrutura MySQL/MariaDB (usuários, artistas, músicas etc.)
├── .gitignore                      # Protege configuração local e arquivos temporários
├── AGENTS.md
├── DESIGN.md
├── NAVEGACAO.md
├── PRODUCT.md
└── wireframes.html
```

**Observações de arquivo:**

- Não há `sql/seed.sql` neste momento.
- `config/database.local.php` existe localmente, mas é ignorado pelo Git.
- `pages/dados-musicas.php` e `pages/dados-artistas.php` são fontes canônicas do fallback demonstrativo; links de conteúdo demo usam `origem=demo` e resolvem IDs por esses arquivos.
- As consultas públicas estão em modo somente leitura. Busca sem resultados não ativa fallback; falha de conexão/SQL também não é tratada como banco vazio.
- `pages/eventos.php` e o bloco de eventos da Home continuam demonstrativos, pois não há tabela de eventos no schema.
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
| Minha Conta e separação comum/artista | **Implementado** | Dashboard de consulta com dados reais |
| Perfil/gêneros/links/solicitação/músicas próprias do artista | **Implementado** | Exibição em Minha Conta |
| Edição de perfil, adicionar/editar/excluir música, enviar solicitação | **Parcial** | Botões desabilitados na interface |
| Aprovação de artista com fluxo administrativo de gestão | **Futuro** | Status consultável; painel admin atual é só visão geral/leitura |
| Favoritos e configurações de conta | **Futuro** | Cards “Em breve” em Minha Conta |
| Player interno e contagem de reproduções | **Futuro** | Reprodução atual por links externos |
| Recuperação de senha e verificação de e-mail | **Futuro** | Não implementados |
| Administração (visão geral) | **Implementado (parcial)** | `pages/admin/index.php` protegido por perfil admin; contagens reais; sem ações de gestão |
| Administração, moderação e denúncias (ações) | **Futuro** | Fora do escopo atual |

## 4) Backlog real (próximos trabalhos possíveis)

- [ ] Avaliar futura integração de eventos ao banco, após definição de tabela e regras próprias.
- [ ] Habilitar o envio da solicitação de aprovação de artista e registrar a declaração sobre uso de IA.
- [ ] Criar fluxo administrativo de avaliação de artistas, com motivo de rejeição e observações internas (ações reais no painel).
- [ ] Habilitar cadastro de músicas pelo artista aprovado, com gêneros, obra, capa, links e declaração de IA.
- [ ] Habilitar edição de perfil e edição/exclusão de músicas no dashboard.
- [ ] Implementar favoritos e configurações de conta.
- [ ] Avaliar player interno somente com autorização e viabilidade técnica.
- [ ] Implementar ranking automático após existir contagem de reproduções confiável.
- [ ] Revisar textos e encoding visual em navegador (pt-BR, sem BOM).
- [ ] Testar responsividade e acessibilidade das telas existentes, incluindo Minha Conta.
- [ ] Validar links externos (nova aba e `rel="noopener noreferrer"`) e manter placeholders identificados.

## 5) Definição de “pronto”

Uma tarefa está pronta quando:

- funciona no XAMPP local;
- não quebra as páginas já existentes;
- mantém o código simples e legível para iniciantes;
- passa pelo checklist do `AGENTS.md`;
- atende ao escopo do `PRODUCT.md`;
- usa prepared statements para qualquer consulta com entrada do usuário;
- preserva credenciais locais fora do Git;
- não descreve como implementado algo que ainda está desabilitado ou apenas planejado.

## 6) Fora do escopo imediato (não fazer agora)

- Criar funcionalidades administrativas de gestão sem o fluxo de aprovação definido. (O painel admin atual é somente leitura.)
- Habilitar publicação de músicas antes do painel do artista e das validações de IA.
- Favoritos, ranking automático, player próprio, upload/streaming de áudio.
- Recuperação de senha real ou verificação de e-mail.
- Substituir o tema preto/vermelho/branco ou adicionar frameworks sem necessidade real.
