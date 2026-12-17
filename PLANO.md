# PLANO.md - Geek Music (MVP)

Plano simples para um iniciante, com tarefas pequenas e verificáveis.
**Status:** documentação atualizada para refletir o andamento real do projeto (UI com dados fictícios em PHP; sem banco nesta fase).

## 1) Estrutura de arquivos (estado atual + previsto)

Estrutura pensada para XAMPP + PHP + MySQL, sem frameworks:

`	ext
geek-music/
├── index.php                  # Página inicial (implementada)
├── pages/                     # Páginas do site
│   ├── musicas.php            # Catálogo com lista de músicas (implementada)
│   ├── musica.php             # Detalhe de uma música (PENDENTE)
│   ├── artistas.php           # Lista de artistas (implementada)
│   ├── artista.php            # Perfil do artista (PENDENTE)
│   ├── lancamentos.php        # Lançamentos e novos artistas (implementada)
│   └── eventos.php            # Shows e eventos (implementada)
├── includes/                  # Trechos reaproveitados
│   ├── header.php             # <head>, topo e menu de navegação (implementado)
│   ├── footer.php             # Rodapé (implementado)
│   └── db.php                 # Conexão com o banco (PENDENTE; arquivo local, NÃO versionar)
├── config/
│   └── db.example.php         # Exemplo de configuração (PENDENTE; sem senha real)
├── assets/
│   ├── css/
│   │   └── style.css          # Estilos principais (implementado)
│   ├── js/
│   │   └── main.js            # JS simples (menu mobile/carrossel/carregar mais) (implementado)
│   └── images/                # Logo e imagens locais
│       └── logo-geek-music.webp
└── sql/                       # Scripts de banco (PENDENTE)
    ├── schema.sql             # Criação das tabelas
    └── seed.sql               # Dados de exemplo
`

**Pastas/arquivos ainda não criados (previstos):** pages/musica.php, pages/artista.php, includes/db.php, config/db.example.php, sql/schema.sql, sql/seed.sql, .gitignore, README.md.

## 2) Fases do MVP (checklist)

### Fase 0 - Preparação
- [ ] 0.1 Confirmar que o Apache e o MySQL sobem pelo XAMPP.
- [ ] 0.2 Criar a estrutura de pastas/arquivos do item 1 (ainda incompleta: faltam sql/, config/, db.php, páginas de detalhe).
- [ ] 0.3 Definir o nome do banco (sugestão: geek_music) e a collation (utf8mb4_unicode_ci).
- [x] 0.4 Criar includes/header.php e includes/footer.php com o menu básico.

### Fase 1 - Banco de dados (MySQL) (PENDENTE)
- [ ] 1.1 Criar sql/schema.sql com as tabelas (artistas, músicas, eventos e tabelas de apoio, se necessário).
- [ ] 1.2 Criar sql/seed.sql com poucos dados de exemplo (2-3 artistas, 5-8 músicas, 2 eventos).
- [ ] 1.3 Criar o banco no phpMyAdmin (ou MySQL) e importar o schema.sql.
- [ ] 1.4 Importar o seed.sql e conferir se os dados aparecem.
- [ ] 1.5 Criar config/db.example.php (exemplo) e includes/db.php (local) com a conexão PDO/mysqli.

### Fase 2 - Layout base e página inicial
- [x] 2.1 Montar o index.php usando header.php e ooter.php.
- [x] 2.2 Criar a seção de destaques na home (conteúdo fictício, com carrossel manual).
- [x] 2.3 Criar o ssets/css/style.css com estilo simples, identidade preto/vermelho/branco e layout responsivo base (Home + páginas internas implementadas).
- [ ] 2.4 Garantir que a home funciona sem banco (para teste de layout). **Observação:** a home atual funciona sem banco usando arrays fictícios em PHP.

### Fase 3 - Catálogo de músicas (PENDENTE integração com banco)
- [ ] 3.1 Fazer a home listar destaques/lançamentos vindos do banco (atualmente usa dados fictícios).
- [x] 3.2 Criar pages/musicas.php com a listagem de músicas (dados fictícios).
- [x] 3.3 Exibir em cada música: título, artista, gênero e anime/jogo (obra relacionada).
- [x] 3.4 Tratar o caso de lista vazia ("Nenhuma música encontrada" + ação para limpar filtros).

### Fase 4 - Busca, filtros e páginas de detalhe
- [x] 4.1 Adicionar busca por nome da música/artista/obra em musicas.php (GET q).
- [ ] 4.2 Criar pages/musica.php (detalhe por id) com informações completas e link para ouvir. **PENDENTE** (links atuais apontam para esta rota).
- [x] 4.3 Criar pages/artistas.php (lista de artistas). **Pendente:** pages/artista.php (perfil por id).
- [x] 4.4 Criar pages/lancamentos.php (lançamentos e novos artistas) com abas/filtros.
- [x] 4.5 Criar pages/eventos.php (lista simples de shows/eventos).
- [x] 4.6 Adicionar filtros (por gênero/estilo/anime/jogo/cidade/tipo/ordem conforme a página) e manter a navegação simples.

### Fase 5 - Ajustes finais do MVP (PENDENTE validação completa)
- [ ] 5.1 Revisar textos e rótulos (português claro).
- [ ] 5.2 Testar em tela pequena (celular) e ajustar o que quebrar.
- [ ] 5.3 Revisar acessibilidade básica: contraste, foco visível, textos alternativos, labels.
- [ ] 5.4 Validar links externos (abrir em nova aba) e tratar link ausente.
- [ ] 5.5 Conferir o checklist de testes do AGENTS.md (smoke test + funcionalidade + segurança básica).

### Fase 6 - Revisão para concluir
- [x] 6.1 Confirmar que todas as páginas implementadas usam o mesmo cabeçalho/rodapé.
- [ ] 6.2 Confirmar que os critérios de aceite do MVP (PRODUCT.md) foram atendidos.
- [ ] 6.3 Limpar arquivos temporários e anotar o que ficou para a versão 2.

## 3) Definição de "pronto" (MVP)

Uma tarefa está pronta quando:
- funciona no XAMPP local;
- não quebra as páginas já existentes;
- está simples de entender (código legível);
- foi testada pelo checklist do AGENTS.md;
- atende ao escopo do PRODUCT.md.

## 4) Fora do escopo (não fazer agora)
- Login/cadastro de usuário.
- Favoritos e ranking automático.
- Upload/streaming de áudio próprio.
- Área administrativa completa.
- Player próprio.