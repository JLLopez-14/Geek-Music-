# ROADMAP — Geek Music

Plano oficial de pré-lançamento baseado na versão acadêmica `v0.1.0-academica` e nas decisões aprovadas pelo responsável. Este documento organiza dependências e prioridades; não substitui decisões de produto, regras de negócio ou revisão jurídica.

## Direção aprovada

- Lançamento inicial em beta fechado com artistas convidados.
- Conteúdo demonstrativo somente no desenvolvimento; não deve aparecer no ambiente público. A implementação atual ainda não separa ambientes.
- Artistas aprovados publicam músicas diretamente, sem aprovação administrativa individual da música. A administração é responsável pela moderação.
- Cadastro público de usuários somente após implementar e validar os requisitos essenciais de segurança e privacidade.
- A verificação de e-mail da Missão 03.4.1 está implementada com transporte simulado de desenvolvimento; não bloqueia o login nesta etapa e ainda não há entrega real de e-mail.
- Convites individuais para artistas da Missão 03.4.2 estão implementados e utilizáveis no beta fechado; a migration foi aplicada ao banco local após backup/restauração validados.
- Critérios de aprovação mantidos: pelo menos uma música com **10.000 visualizações** e canal no YouTube com **5.000 inscritos**, ambos obrigatórios. Músicas produzidas com IA não são aceitas.
- Eventos publicados manualmente pela administração, com informações e fontes verificadas.
- Contratação de hospedagem e outros investimentos somente após a conclusão dos requisitos essenciais.

## Prioridades

- **P0:** bloqueador para operar o beta fechado ou abrir ao público com segurança.
- **P1:** necessário para a primeira versão pública, mas pode não bloquear o beta fechado conforme o escopo aprovado.
- **P2:** melhoria após a estabilização inicial.
- **P3:** evolução futura sem escopo aprovado nesta etapa; nenhuma nova funcionalidade comercial está definida.

Segurança e privacidade são transversais: cada etapa revisa dados, permissões, entradas, logs e riscos envolvidos. Valores, procedimentos e políticas não definidos neste plano continuam sujeitos à aprovação do responsável.

## Etapas

### 1. Atualização da documentação — P0 — concluída nesta entrega

- **Objetivo:** alinhar o estado acadêmico, as decisões aprovadas e as pendências.
- **Dependências:** decisões estratégicas registradas pelo responsável.
- **Conclusão:** os cinco documentos do projeto apontam para este Roadmap e não descrevem itens futuros como implementados.

### 2. Sistema de aprovação de artistas — P0

- **Objetivo:** implementar solicitação e análise para artistas convidados, preservando os critérios aprovados e a regra sobre IA.
- **Dependências:** convites individuais implementados; definir apenas transições ainda não aprovadas e tratamento/comunicação de rejeições; requisitos P0 de segurança e privacidade antes do beta.
- **Conclusão:** atores autorizados registram/analisam solicitações; o sistema verifica os dois critérios cumulativos aprovados; nenhuma conta publica antes de estar aprovada.

#### Convites individuais — Missão 03.4.2 — concluída

- **Estado:** implementados e testados em MariaDB 10.4.32. Migration `20261230_002_artist_invitations.sql` aplicada ao banco local `geek_music` após validação do backup/restauração.
- Convites são associados a e-mail, expiram em sete dias, têm uso único e no máximo um fica ativo por e-mail. Admin pode revogar e reemitir após expiração/revogação.
- Resgate exige login, conta ativa, e-mail verificado correspondente e confirmação POST/CSRF. Conta comum é convertida em artista na mesma transação; perfil novo fica `nao_solicitado`.
- Uso do convite habilita somente elegibilidade futura; não aprova perfil nem permite publicar. Cadastro de artista sem convite continua aceito, sem elegibilidade para solicitar aprovação.
- Token puro não é persistido no banco; simulador de e-mail continua apenas em desenvolvimento.

### 3. Publicação e gerenciamento de músicas — P0

- **Objetivo:** permitir que artistas aprovados publiquem e gerenciem músicas diretamente, sem aprovação administrativa individual por publicação.
- **Dependências:** etapa 2; autorização por perfil, validação de dados/URLs e implementação da declaração de IA conforme regra existente.
- **Conclusão:** só o artista autorizado gerencia seu conteúdo; publicações válidas aparecem no catálogo/perfil; a publicação não passa por aprovação individual; regras de moderação seguem o procedimento aprovado.

### 4. Administração e moderação — P0

- **Objetivo:** ampliar o painel atual, somente leitura, para apoiar aprovação de artistas e moderação administrativa das publicações.
- **Dependências:** etapas 2 e 3; decisões sobre ações, responsáveis e procedimento de moderação.
- **Conclusão:** ações disponíveis apenas a administradores autorizados; administração consegue aplicar o procedimento aprovado sem criar aprovação prévia por música.

### 5. Segurança e privacidade — P0, transversal

- **Objetivo:** preparar cadastro, autenticação e tratamento de dados para o beta e decidir quando abrir cadastro público.
- **Abrangência planejada:** entrega de verificação de e-mail, recuperação de senha, proteção contra abuso, validação de URLs, segurança de sessão, privacidade, retenção, correção/retificação de dados pessoais, exclusão de conta e atendimento aos direitos dos titulares.
- **Estado da verificação de e-mail:** token e confirmação estão implementados para teste local; a entrega usa simulador de desenvolvimento. Configurar e validar uma entrega real continua pendente antes do uso público.
- **Dependências:** decisões do responsável e revisão jurídica adequada, inclusive sobre dados de menores.
- **Conclusão:** controles implementados e testados; entrega de e-mail de produção configurada e validada; procedimentos definidos e revisão jurídica registrada; correção, exclusão e atendimento a direitos dos titulares disponíveis antes da abertura do cadastro público; cadastro permanece fechado até aprovação explícita.

### 6. Separação dos ambientes de desenvolvimento e produção — P0

- **Objetivo:** garantir que registros demonstrativos sejam usados somente no desenvolvimento.
- **Dependências:** configuração explícita de ambiente e testes de implantação.
- **Conclusão:** desenvolvimento conserva o fallback; produção não mostra demo, inclusive quando banco/configuração falham; falhas não se confundem com banco vazio.

### 7. Gerenciamento de eventos — P1

- **Objetivo:** permitir publicação manual pela administração, usando informações e fontes verificadas.
- **Dependências:** decisões sobre armazenamento, operação de publicação e fontes de verificação; não há tabela de eventos no schema acadêmico.
- **Conclusão:** a administração consegue manter eventos verificados e a interface não apresenta placeholders como eventos reais. O método de armazenamento ainda será definido.

### 8. Personalização estética do perfil e favoritos — P2

- **Objetivo:** oferecer edição estética não essencial do perfil e favoritos. Correção de dados pessoais, exclusão de conta e atendimento aos direitos dos titulares pertencem à etapa 5 (P0), não a esta etapa.
- **Dependências:** controles P0 da etapa 5 e definição aprovada dos campos de perfil editáveis.
- **Conclusão:** personalizações autorizadas e validadas no servidor; não permitem alterar status de aprovação ou permissões de publicação.

### 9. Testes, infraestrutura e conteúdo autorizado — P0

- **Objetivo:** comprovar os fluxos em ambiente de produção e preparar conteúdo autorizado para o beta.
- **Dependências:** etapas 2–6; requisitos essenciais concluídos antes de contratar hospedagem ou assumir custos.
- **Conclusão:** testes automatizados e smoke tests para fluxos críticos; backup e restauração verificados; configuração, logs e operação seguros; músicas, capas, links e eventos com origem e autorização verificadas.

### 10. Beta fechado — P0

- **Objetivo:** validar a plataforma com artistas convidados antes da abertura pública.
- **Dependências:** etapas P0 necessárias, conteúdo autorizado e convites individuais implementados.
- **Conclusão:** convidados completam os fluxos liberados; demo não aparece; problemas de segurança, privacidade, publicação e moderação são tratados conforme critérios aprovados.

### 11. Abertura ao público — P0

- **Objetivo:** abrir a plataforma após avaliação do beta e aprovação do responsável.
- **Dependências:** bloqueadores P0 concluídos, revisão jurídica e operacional, conteúdo autorizado e decisão explícita sobre cadastro público.
- **Conclusão:** implantação validada, suporte e operação definidos, sem dados demonstrativos em produção; cadastro público habilitado apenas se os requisitos essenciais de segurança e privacidade estiverem implementados e validados.

### P3. Expansões futuras — sem escopo aprovado

- Não há funcionalidades adicionais aprovadas para além das etapas deste Roadmap.
- Qualquer expansão deverá ser proposta separadamente e aprovada antes de entrar no planejamento.
- O produto mantém o modelo de links externos para ouvir músicas; hospedagem própria de áudio não faz parte deste plano.

## Decisões ainda pendentes

- Transições do fluxo de aprovação e tratamento/comunicação de rejeições, reenvios e revisões.
- Procedimentos de moderação após publicação, incluindo responsáveis, registro, denúncias e comunicação.
- Como registrar e verificar a declaração sobre IA e a comprovação dos critérios já aprovados.
- Método de recuperação/verificação de conta e requisitos do cadastro público, conforme revisão de segurança e jurídica.
- Armazenamento, ferramenta e fontes usadas na publicação manual de eventos.
- Configuração concreta dos ambientes, prontidão operacional e hospedagem; contratação permanece posterior aos requisitos essenciais.
- Escopo de edição de conta e favoritos.

Até essas decisões serem aprovadas, não presumir estados, prazos, penalidades, políticas de recurso ou critérios comerciais adicionais.
