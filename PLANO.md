# PLANO.md — Geek Music (MVP)

Plano simples para um iniciante, com tarefas pequenas e verificáveis.
**Regra desta etapa:** não implementar funcionalidades completas agora; seguir as tarefas em ordem.

## 1) Estrutura de arquivos proposta (simples)

Estrutura pensada para XAMPP + PHP + MySQL, sem frameworks:

```text
geek-music/
├── index.php                  # Página inicial (destaques / entrada do site)
├── pages/                     # Páginas do site (uma responsabilidade por arquivo)
│   ├── musicas.php            # Catálogo com lista de músicas
│   ├── musica.php             # Detalhe de uma música (por id)
│   ├── artistas.php           # Lista de artistas
│   ├── artista.php            # Perfil do artista (por id)
│   ├── lancamentos.php        # Lançamentos e novos artistas
│   └── eventos.php            # Shows e eventos
├── includes/                  # Trechos reaproveitados
│   ├── header.php             # <head>, topo e menu de navegação
│   ├── footer.php             # Rodapé
│   └── db.php                 # Conexão com o banco (arquivo local, NÃO versionar)
├── config/
│   └── db.example.php         # Exemplo de configuração (sem senha real)
├── assets/
│   ├── css/
│   │   └── style.css          # Estilos do site
│   ├── js/
│   │   └── main.js            # JS opcional (só se precisar)
│   └── img/                   # Imagens locais (logos/placeholders)
├── sql/
│   ├── schema.sql             # Criação do banco e tabelas
│   └── seed.sql               # Dados de exemplo para testes
├── admin/                     # (futuro) telas administrativas simples
├── .gitignore                 # Ignora arquivos locais/secretos
├── AGENTS.md                  # Regras para trabalhar no projeto
├── PLANO.md                   # Este plano
└── PRODUCT (1).md             # Especificação do produto
```

### Por que essa estrutura é boa para começar
- **Poucas pastas** e nomes óbvios.
- Cada página tem um arquivo claro.
- `includes/` evita repetir cabeçalho/rodapé.
- `config/db.example.php` mostra o formato sem expor senha.
- `sql/` guarda o banco versionado (estrutura e dados de teste).

> Observação: já existem `index.php` e `PRODUCT (1).md` na pasta. Não sobrescrever sem necessidade.

---

## 2) Tarefas pequenas e verificáveis

Marque cada item ao concluir: `[x]`.

### Fase 0 — Preparação (ambiente)
- [ ] **P0.1 Confirmar ambiente local**
  - Ação: abrir o projeto no XAMPP (pasta `htdocs/geek music`) e iniciar Apache e MySQL.
  - Verificação: acessar `http://localhost/geek%20music/` no navegador e ver a página carregar sem erro 404.

- [ ] **P0.2 Criar o `.gitignore`**
  - Ação: criar `.gitignore` ignorando `includes/db.php`, arquivos de SO/editor (ex.: `.DS_Store`, `Thumbs.db`, `.vscode/` se desejado) e uploads locais futuros.
  - Verificação: `git status` não mostra `includes/db.php` nem arquivos temporários.

- [ ] **P0.3 Criar `config/db.example.php`**
  - Ação: criar arquivo de exemplo com placeholders (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) sem credenciais reais.
  - Verificação: o arquivo existe, não contém senha real e pode ser copiado para `includes/db.php`.

### Fase 1 — Base do site (estrutura visual)
- [ ] **P1.1 Criar pastas base**
  - Ação: criar `pages/`, `includes/`, `config/`, `assets/css/`, `assets/js/`, `assets/img/`, `sql/`.
  - Verificação: as pastas existem e o projeto continua abrindo no navegador.

- [ ] **P1.2 Criar `includes/header.php` e `includes/footer.php`**
  - Ação: montar cabeçalho (HTML básico, `<meta charset="UTF-8">`, link do CSS, menu) e rodapé simples.
  - Verificação: uma página de teste que inclui header/footer mostra menu e rodapé corretamente.

- [ ] **P1.3 Criar `assets/css/style.css` com estilo básico**
  - Ação: definir estilos mínimos (fonte, cores, layout, menu, cards simples).
  - Verificação: a página de teste aparece estilizada (CSS carregado, sem 404 no DevTools).

- [ ] **P1.4 Ajustar `index.php` para usar header/footer**
  - Ação: fazer `index.php` incluir `includes/header.php` e `includes/footer.php`.
  - Verificação: `index.php` abre com o layout comum; não há duplicação de `<html>`/`<body>`.

### Fase 2 — Banco de dados
- [ ] **P2.1 Definir o esquema em `sql/schema.sql`**
  - Ação: criar tabelas mínimas do MVP: `artistas`, `musicas`, `eventos` (e tabelas auxiliares simples se necessário, ex.: `generos`). Incluir chaves primárias e estrangeiras.
  - Verificação: o script roda no phpMyAdmin (ou MySQL) sem erro e as tabelas aparecem no banco.

- [ ] **P2.2 Criar `sql/seed.sql` com dados de exemplo**
  - Ação: inserir alguns artistas, músicas, lançamentos e eventos fictícios (conteúdo geek).
  - Verificação: `SELECT` em cada tabela retorna os registros de exemplo.

- [ ] **P2.3 Criar conexão em `includes/db.php` (local)**
  - Ação: copiar `config/db.example.php` para `includes/db.php` e preencher dados locais; conectar com PDO (ou mysqli) e charset `utf8mb4`.
  - Verificação: uma página simples que faz `SELECT 1` (ou lista 1 registro) funciona sem erro de conexão.

### Fase 3 — Páginas do MVP (uma de cada vez)
- [ ] **P3.1 Catálogo (`pages/musicas.php`)**
  - Ação: listar músicas do banco com título, artista, gênero e obra relacionada.
  - Verificação: a página mostra os registros do `seed.sql`; links/IDs abrem o detalhe correto.

- [ ] **P3.2 Detalhe da música (`pages/musica.php?id=...`)**
  - Ação: exibir dados de uma música pelo `id` (com tratamento para id inválido).
  - Verificação: id válido mostra a música; id inexistente mostra mensagem amigável (sem erro fatal).

- [ ] **P3.3 Lista e perfil de artistas (`pages/artistas.php`, `pages/artista.php?id=...`)**
  - Ação: listar artistas e mostrar perfil com as músicas do artista.
  - Verificação: clicar em um artista leva ao perfil; o perfil lista apenas músicas daquele artista.

- [ ] **P3.4 Lançamentos/novos artistas (`pages/lancamentos.php`)**
  - Ação: exibir lançamentos e novos artistas (dados do banco).
  - Verificação: a página carrega e mostra apenas conteúdo relacionado a música geek cadastrado.

- [ ] **P3.5 Shows e eventos (`pages/eventos.php`)**
  - Ação: listar eventos com nome, artista/atração, data, local e link oficial.
  - Verificação: cada evento mostra fonte/link oficial quando existir; datas e locais aparecem corretamente.

- [ ] **P3.6 Pesquisa e filtros básicos (no catálogo)**
  - Ação: adicionar formulário de busca (nome da música/artista) e filtros (gênero, obra relacionada) usando consulta parametrizada.
  - Verificação: buscar um termo conhecido retorna o item esperado; filtro reduz a lista; busca vazia volta a listar tudo.

- [ ] **P3.7 Destaques na página inicial (`index.php`)**
  - Ação: mostrar uma seção de destaques (selecionados por campo no banco, ex.: `destaque = 1`).
  - Verificação: alterar o campo de destaque no banco reflete na home após recarregar.

### Fase 4 — Qualidade e acabamento do MVP
- [ ] **P4.1 Navegação completa**
  - Ação: garantir que o menu leve a todas as páginas principais.
  - Verificação: clicar em cada item do menu abre a página correta, sem link quebrado.

- [ ] **P4.2 Validação básica e segurança mínima**
  - Ação: usar prepared statements em todas as consultas com entrada do usuário; escapar saída com `htmlspecialchars`.
  - Verificação: busca com `'` ou `<script>` não quebra a página nem executa script.

- [ ] **P4.3 Revisar conteúdo e links**
  - Ação: conferir textos, links externos (`target="_blank"` + `rel="noopener noreferrer"`) e dados obrigatórios.
  - Verificação: checklist manual passa (ver AGENTS.md, seção “Procedimento de testes”).

- [ ] **P4.4 Revisão final do MVP**
  - Ação: comparar o site com os critérios de aceitação do `PRODUCT (1).md` (seção 8).
  - Verificação: todos os critérios da seção 8 estão atendidos ou têm observação registrada.

---

## 3) Definição de “pronto” para cada tarefa
Uma tarefa só está concluída quando:
1. O código foi salvo.
2. A verificação descrita foi executada.
3. Não há erro visível na página nem erro fatal de PHP para o caso testado.
4. Nenhum segredo (senha real) foi colocado em arquivo de exemplo/versionado.
