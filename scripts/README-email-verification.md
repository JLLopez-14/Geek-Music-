# Verificação de e-mail em desenvolvimento

O transporte desta etapa é **somente simulado**. Ele não chama `mail()`, SMTP ou serviços externos. Nenhuma mensagem real é enviada.

## Configuração local

Configure no processo que inicia o Apache/PHP:

- `GEEK_MUSIC_ENV=development`
- `GEEK_MUSIC_BASE_URL=http://localhost/geek%20music`
- `GEEK_MUSIC_EMAIL_RATE_LIMIT_KEY` com uma chave aleatória local de pelo menos 32 caracteres
- Opcional: `GEEK_MUSIC_DEV_MAIL_DIR` apontando para um diretório fora da raiz pública

Não versionar valores secretos. Para localizar a mensagem simulada, use `%TEMP%\geek-music-dev-mail` ou o diretório configurado. O arquivo contém e-mail e link com token; use somente contas sintéticas e apague mensagens locais quando não forem mais necessárias.

## Fluxo de validação manual

1. Use um banco local de teste com o schema atual/migration aplicada; não aplique a migration no banco principal sem autorização.
2. Crie uma conta com endereço sintético. Cadastro e login continuam permitidos antes da confirmação.
3. Abra o arquivo `.json` da caixa simulada e use o link de verificação.
4. O GET apresenta uma confirmação, mas não consome o token. Envie o formulário POST com CSRF para confirmar.
5. Recarregue Minha Conta e confira o estado confirmado. Teste também token expirado/reutilizado e o reenvio, que invalida o token anterior.
6. Para testar falha de transporte, configure `GEEK_MUSIC_DEV_MAIL_DIR` para um caminho local indisponível. A conta deve permanecer criada e a falha não pode exibir token.

## Limites

- Token aleatório de 32 bytes; somente SHA-256 hexadecimal fica no banco; validade de 24 horas.
- O envio está limitado a 60 segundos entre envios, 5 por conta/hora e 10 por IP/hora.
- Contagens de IP saturam em 11 (10 envios permitidos e bloqueio a partir da 11ª tentativa); tentativas bloqueadas não renovam `atualizado_em`. A limpeza é oportunista durante novos envios e remove HMACs sem envio aceito há mais de 48 horas.
- A página de confirmação não carrega JavaScript de terceiros; CSP restringe scripts à origem local. O script local remove fragmento/query antes de colocar o token somente no campo POST em memória.
- Reenvio exige usuário autenticado e CSRF válido. Login não é condicionado à verificação nesta missão.
- Sem `GEEK_MUSIC_ENV=development`, o simulador falha fechado. Não existe transporte real configurado.
