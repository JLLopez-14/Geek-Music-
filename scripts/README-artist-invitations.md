# Convites individuais para artistas

## Regras implementadas

- Convite único, associado ao e-mail normalizado do destinatário, válido por sete dias.
- No máximo um convite ativo por e-mail. A reserva única é protegida por índice único no banco e por transação; convites expirados liberam a reserva quando um novo convite é solicitado, sem depender de cron.
- Admin ativo cria convites, consulta estados e revoga convites não utilizados. Após expiração ou revogação, pode emitir outro.
- Limite técnico: 20 convites criados por administrador em uma janela móvel de uma hora.
- O token tem 256 bits; somente SHA-256 é armazenado em `convites_artista.token_hash`. O link é retornado uma vez na resposta de criação; o token não pode ser recuperado pelo painel.
- O admin pode marcar “Registrar mensagem no simulador”. Isso só grava um arquivo fora da raiz pública quando `GEEK_MUSIC_ENV=development`; não existe transporte real.

## Resgate e conversão de conta

1. O token vem no fragmento `#token=...`. JavaScript local remove fragmento e query antes de enviar POST/CSRF; scripts de terceiros são bloqueados por CSP na página de resgate.
2. O POST de preparação não consome o convite. Guarda somente o hash na sessão do servidor por até 30 minutos, permitindo login, cadastro e confirmação de e-mail.
3. O resgate final exige usuário autenticado, conta ativa, e-mail verificado igual ao destinatário e confirmação explícita por POST/CSRF.
4. A conversão de conta comum, criação/reuso do perfil e consumo do convite são uma única transação. Perfil novo começa em `nao_solicitado`; perfil existente não é sobrescrito. Após o commit, o ID da sessão é regenerado e seu tipo autenticado atualizado.
5. Conta administrativa nunca é convertida. Cadastro de artista sem convite continua permitido, mas não libera elegibilidade para solicitar aprovação.

Usar convite não aprova o perfil, não altera aprovação existente e não concede permissão para publicar músicas. O formulário e a análise administrativa de solicitações continuam fora desta missão.

## Migration e validação

- Para nova instalação, use `sql/schema.sql`.
- Para bancos existentes, faça backup e valide restauração antes de avaliar `sql/migrations/20261230_002_artist_invitations.sql`.
- A migration desta missão foi aplicada ao `geek_music` local em MariaDB 10.4.32 após validação de backup e restauração. Outros ambientes devem seguir seu próprio backup, validação e autorização antes de aplicar a migration.
- Não registrar tokens, não copiar o token para query string ou logs, e não colocar arquivos simulados dentro da raiz pública ou do repositório.
