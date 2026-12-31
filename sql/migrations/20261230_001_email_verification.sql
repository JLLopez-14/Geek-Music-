-- Geek Music — Missão 03.4.1
-- Migração aditiva para verificação de e-mail e controle de abuso.
-- Antes de aplicar, faça backup e confirme o procedimento de restauração.
-- Esta migração é executada uma única vez e operações DDL podem realizar commits implícitos.

ALTER TABLE `usuarios`
    ADD COLUMN `email_verificacao_token_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL AFTER `email_verificado_em`,
    ADD COLUMN `email_verificacao_token_expira_em` DATETIME DEFAULT NULL AFTER `email_verificacao_token_hash`,
    ADD COLUMN `email_verificacao_ultimo_envio_em` DATETIME DEFAULT NULL AFTER `email_verificacao_token_expira_em`,
    ADD COLUMN `email_verificacao_janela_em` DATETIME DEFAULT NULL AFTER `email_verificacao_ultimo_envio_em`,
    ADD COLUMN `email_verificacao_envios_janela` SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER `email_verificacao_janela_em`,
    ADD UNIQUE KEY `uq_usuarios_email_verificacao_token` (`email_verificacao_token_hash`);

CREATE TABLE `email_verificacao_rate_limits` (
    `ip_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `janela_inicio` DATETIME NOT NULL,
    `envios` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `atualizado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`ip_hash`),
    KEY `ix_email_verificacao_rate_atualizado` (`atualizado_em`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
