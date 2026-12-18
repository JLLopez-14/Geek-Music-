# PLANO.md - Geek Music (MVP / Evolução)

Plano simples para um iniciante, com tarefas pequenas e verificáveis.
**Status:** documentação atualizada para refletir o andamento real do projeto e a nova sequência de desenvolvimento (UI primeiro, banco depois).

## 1) Estrutura de arquivos (estado atual + previsto)

Estrutura pensada para XAMPP + PHP + MySQL, sem frameworks:

```text
geek-music/
├── index.php                  # Página inicial (implementada)
├── pages/                     # Páginas do site
│   ├── musicas.php            # Catálogo com lista de músicas (implementada)
│   ├── musica.php             # Detalhe de uma música (PENDENTE)
│   ├── artistas.php           # Lista de artistas (implementada)
│   ├── artista.php            # Perfil do artista (PENDENTE)
│   ├── lancamentos.php        # Lançamentos e novos artistas (implementada)
│   ├── eventos.php            # Shows e eventos (implementada)
│   ├── login.php              # Login (PENDENTE - ETAPA 1: interface)
│   └── cadastro.php           # Cadastro (PENDENTE - ETAPA 1: interface)
├── includes/                  # Trechos reaproveitados
│   ├── header.php             # <head>, topo e menu de navegação (implementado)
│   ├── footer.php             # Rodapé (implementado)
│   └── db.php                 # Conexão com o banco (PENDENTE - ETAPA 2; arquivo local, NÃO versionar)
├── config/
│   └── db.example.php         # Exemplo de configuração (PENDENTE - ETAPA 2; sem senha real)
├── assets/
│   ├── css/
│   │   └── style.css          # Estilos principais (implementado)
│   ├── js/
│   │   └── main.js            # JS simples (menu/carrossel/carregar mais) (implementado)
│   └── images/                # Logo e imagens locais
│       └── logo-geek-music.webp
└── sql/                       # Scripts de banco (PENDENTE - ETAPA 2)
    ├── schema.sql             # Criação das tabelas
    └── seed.sql               # Dados de exemplo
```

**Pastas/arquivos ainda não criados (previstos):** pages/musica.php, pages/artista.php, pages/login.php, pages/cadastro.php, includes/db.php, config/db.example.php, sql/schema.sql, sql/seed.sql, .gitignore, README.md.

## 2) Sequência de desenvolvimento (atualizada)

### Concluído (base pública atual)
- [x] Home (index.php) com layout base e destaques.
- [x] Catálogo de músicas (pages/musicas.php) com busca/filtros/estado vazio/carregar mais (dados fictícios).
- [x] Diretório de artistas (pages/artistas.php).
- [x] Lançamentos e novos artistas (pages/lancamentos.php).
- [x] Eventos (pages/eventos.php).
- [x] Componentes globais reutilizáveis (includes/header.php, includes/footer.php).
- [x] Estilo base/responsivo e JS simples (assets/css/style.css, assets/js/main.js).

### ETAPA 1 — Área de usuários (PRÓXIMA implementação, interface apenas)
**Objetivo:** criar as telas de acesso com foco em UI/UX, sem autenticação real.

- [ ] 1.1 Criar página de login (pages/login.php) — interface visual.
- [ ] 1.2 Criar página de cadastro (pages/cadastro.php) — interface visual.
- [ ] 1.3 Implementar navegação entre login e cadastro.
- [ ] 1.4 Criar formulários com validação visual (campos obrigatórios, formato de e-mail, confirmação de senha, etc.).
- [ ] 1.5 Exibir mensagens de erro e sucesso (estado visual/simulado, sem backend real).
- [ ] 1.6 Garantir layout responsivo seguindo a identidade visual atual.
- [ ] 1.7 Revisar acessibilidade básica dos formulários (labels, foco, mensagens).
- [ ] 1.8 Revisar/adicionar wireframes das telas de login/cadastro quando a ETAPA 1 for iniciada (`wireframes.html` já possui **A2 - Login** e **A1 - Cadastro de artista**; falta uma tela específica para `pages/cadastro.php` de usuário comum).

**Fora desta etapa (não fazer):** autenticação real, armazenamento de usuários, sessão/login funcional, integração com banco de dados, recuperação real de senha, permissões.

### ETAPA 2 — Banco de dados e autenticação (somente após aprovação visual da ETAPA 1)
- [ ] 2.1 Confirmar Apache e MySQL no XAMPP.
- [ ] 2.2 Criar estrutura sql/ e config/ (quando iniciar).
- [ ] 2.3 Criar sql/schema.sql com tabelas necessárias (incluindo usuários).
- [ ] 2.4 Criar tabela de usuários (usuário comum e artista, com campos mínimos planejados).
- [ ] 2.5 Criar config/db.example.php (sem senha real) e includes/db.php (local).
- [ ] 2.6 Configurar conexão PHP com banco (PDO/mysqli) com prepared statements.
- [ ] 2.7 Implementar cadastro real (validação no servidor + persistência).
- [ ] 2.8 Implementar login e autenticação real.
- [ ] 2.9 Utilizar hash seguro para senhas e sessões adequadas.
- [ ] 2.10 Integrar páginas existentes ao banco quando aplicável (catálogo/artistas/eventos etc.).

### ETAPA 3 — Área do artista (planejamento futuro)
**Manter como futuro (não iniciar agora).** Preservar regras de aprovação já documentadas no PRODUCT.md.

- [ ] 3.1 Painel do artista (somente após autenticação/banco da ETAPA 2).
- [ ] 3.2 Acompanhamento de inscrição e aprovação (pendente/aprovado/rejeitado).
- [ ] 3.3 Edição de perfil do artista.
- [ ] 3.4 Publicação de músicas pelo artista aprovado.
- [ ] 3.5 Demais recursos relacionados à conta do artista.

### ETAPA 4 — Administração (futuro, fora do escopo atual)
**Não implementar nem iniciar nesta fase.**

- [ ] 4.1 Painel administrativo (futuro).
- [ ] 4.2 Análise de inscrições de artistas (futuro).
- [ ] 4.3 Moderação/gestão de denúncias e remoções (futuro).

## 3) Pendências do MVP público (backlog técnico)

- [ ] P1. Criar pages/musica.php (detalhe por id) com tratamento de id inválido.
- [ ] P2. Criar pages/artista.php (perfil por id) com tratamento de id inválido.
- [ ] P3. Revisar textos/encoding visual em navegador (garantir exibição correta em pt-BR).
- [ ] P4. Testar responsividade e acessibilidade em todas as páginas implementadas.
- [ ] P5. Validar links externos (nova aba + rel="noopener noreferrer") e tratar links ausentes.
- [ ] P6. Criar .gitignore quando iniciar fase com arquivos locais/sensíveis.

## 4) Definição de "pronto"

Uma tarefa está pronta quando:
- funciona no XAMPP local;
- não quebra as páginas já existentes;
- está simples de entender (código legível);
- foi testada pelo checklist do AGENTS.md;
- atende ao escopo do PRODUCT.md;
- respeita a etapa atual (ex.: ETAPA 1 = interface, sem autenticação real).

## 5) Fora do escopo imediato (não fazer agora)
- Autenticação real/login funcional antes da ETAPA 2.
- Banco de dados/SQL/conexão antes da conclusão e aprovação visual da ETAPA 1.
- Painel do artista antes da ETAPA 2.
- Painel administrativo, análise de inscrições e moderação (ETAPA 4/futuro).
- Favoritos, ranking automático, player próprio, upload/streaming de áudio próprio.