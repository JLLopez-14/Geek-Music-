-- Geek Music — Missão 03.4.2
-- Migration aditiva para convites individuais de artistas.
-- Fazer backup e validar restauração antes de aplicar; executar uma única vez.

CREATE TABLE `convites_artista` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `destinatario_email` VARCHAR(190) NOT NULL,
    `token_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `administrador_usuario_id` BIGINT UNSIGNED NOT NULL,
    `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `expira_em` DATETIME NOT NULL,
    `revogado_em` DATETIME DEFAULT NULL,
    `utilizado_em` DATETIME DEFAULT NULL,
    `usuario_associado_id` BIGINT UNSIGNED DEFAULT NULL,
    `reserva_ativa` TINYINT(1) NOT NULL DEFAULT 1,
    `email_ativo` VARCHAR(190) GENERATED ALWAYS AS (
        CASE WHEN `reserva_ativa` = 1 THEN `destinatario_email` ELSE NULL END
    ) PERSISTENT,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_convites_artista_token_hash` (`token_hash`),
    UNIQUE KEY `uq_convites_artista_email_ativo` (`email_ativo`),
    KEY `ix_convites_artista_email_criado` (`destinatario_email`, `criado_em`),
    KEY `ix_convites_artista_admin_criado` (`administrador_usuario_id`, `criado_em`),
    KEY `ix_convites_artista_reserva_expira` (`reserva_ativa`, `expira_em`),
    CONSTRAINT `fk_convites_artista_administrador`
        FOREIGN KEY (`administrador_usuario_id`) REFERENCES `usuarios` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_convites_artista_usuario_associado`
        FOREIGN KEY (`usuario_associado_id`) REFERENCES `usuarios` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
