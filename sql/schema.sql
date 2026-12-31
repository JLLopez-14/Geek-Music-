-- Geek Music - Schema MySQL/MariaDB para novas instalações.
-- Alterações de bancos existentes são versionadas em sql/migrations/.
-- Banco recomendado: geek_music
-- Charset: utf8mb4 / InnoDB
--
-- Como executar no XAMPP (phpMyAdmin):
-- 1) Abra o phpMyAdmin.
-- 2) Crie um banco chamado `geek_music` (ou ajuste o nome abaixo).
-- 3) Importe este arquivo.
--
-- Como executar no MySQL CLI:
--   mysql -u root -p < sql/schema.sql

CREATE DATABASE IF NOT EXISTS `geek_music`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `geek_music`;

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- --------------------------------------------------------
-- Usuários (conta de acesso)
-- tipo_conta: comum | artista | admin
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(120) NOT NULL,
  `data_nascimento` DATE DEFAULT NULL,
  `email` VARCHAR(190) NOT NULL,
  `senha_hash` VARCHAR(255) NOT NULL,
  `tipo_conta` ENUM('comum', 'artista', 'admin') NOT NULL DEFAULT 'comum',
  `status_conta` ENUM('ativo', 'bloqueado', 'excluido') NOT NULL DEFAULT 'ativo',
  `email_verificado_em` DATETIME DEFAULT NULL,
  `email_verificacao_token_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
  `email_verificacao_token_expira_em` DATETIME DEFAULT NULL,
  `email_verificacao_ultimo_envio_em` DATETIME DEFAULT NULL,
  `email_verificacao_janela_em` DATETIME DEFAULT NULL,
  `email_verificacao_envios_janela` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuarios_email` (`email`),
  UNIQUE KEY `uq_usuarios_email_verificacao_token` (`email_verificacao_token_hash`),
  KEY `ix_usuarios_tipo_status` (`tipo_conta`, `status_conta`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Controle de envios de verificação por IP (guarda somente HMAC, com retenção curta).
CREATE TABLE IF NOT EXISTS `email_verificacao_rate_limits` (
  `ip_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `janela_inicio` DATETIME NOT NULL,
  `envios` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `atualizado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ip_hash`),
  KEY `ix_email_verificacao_rate_atualizado` (`atualizado_em`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Convites individuais para habilitar elegibilidade de artistas no beta.
-- O token original nunca é persistido; `email_ativo` reserva e-mail de forma única.
CREATE TABLE IF NOT EXISTS `convites_artista` (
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

-- --------------------------------------------------------
-- Perfis de artistas (1:1 com usuário artista)
-- status_aprovacao: nao_solicitado | pendente | aprovado | rejeitado
-- A permissão de publicar é determinada pela aplicação com base em:
-- - usuario.tipo_conta = 'artista'
-- - usuario.status_conta = 'ativo'
-- - perfis_artistas.status_aprovacao = 'aprovado'
-- (não há campo redundante "pode_publicar")
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `perfis_artistas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` BIGINT UNSIGNED NOT NULL,
  `nome_artistico` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) NOT NULL,
  `biografia` TEXT DEFAULT NULL,
  `foto_url` VARCHAR(500) DEFAULT NULL,
  `independente` TINYINT(1) NOT NULL DEFAULT 0,
  `status_aprovacao` ENUM('nao_solicitado', 'pendente', 'aprovado', 'rejeitado') NOT NULL DEFAULT 'nao_solicitado',
  `aprovado_em` DATETIME DEFAULT NULL,
  `aprovado_por_usuario_id` BIGINT UNSIGNED DEFAULT NULL,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_perfis_artistas_usuario_id` (`usuario_id`),
  UNIQUE KEY `uq_perfis_artistas_slug` (`slug`),
  KEY `ix_perfis_artistas_status_aprovacao` (`status_aprovacao`),
  KEY `ix_perfis_artistas_nome_artistico` (`nome_artistico`),
  KEY `ix_perfis_artistas_aprovado_por` (`aprovado_por_usuario_id`),
  CONSTRAINT `fk_perfis_artistas_usuario`
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_perfis_artistas_aprovado_por`
    FOREIGN KEY (`aprovado_por_usuario_id`) REFERENCES `usuarios` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Links externos do artista (YouTube, Spotify, redes, site etc.)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `artista_links` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `perfil_artista_id` BIGINT UNSIGNED NOT NULL,
  `tipo` VARCHAR(30) NOT NULL,
  `rotulo` VARCHAR(60) NOT NULL,
  `url` VARCHAR(500) NOT NULL,
  `ordem` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_artista_links_perfil_ordem` (`perfil_artista_id`, `ordem`),
  CONSTRAINT `fk_artista_links_perfil`
    FOREIGN KEY (`perfil_artista_id`) REFERENCES `perfis_artistas` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Solicitações de aprovação de artista
-- Critérios cumulativos (validados pela aplicação/admin):
-- - pelo menos 1 música com 10 mil visualizações
-- - canal no YouTube com 5 mil inscritos
-- - comprovação por links/informações
-- - músicas produzidas com IA não são aceitas
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `solicitacoes_aprovacao_artista` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `perfil_artista_id` BIGINT UNSIGNED NOT NULL,
  `status` ENUM('pendente', 'aprovada', 'rejeitada', 'cancelada') NOT NULL DEFAULT 'pendente',
  `canal_youtube_url` VARCHAR(500) NOT NULL,
  `musica_comprovacao_url` VARCHAR(500) NOT NULL,
  `comprovante_visualizacoes_url` VARCHAR(500) DEFAULT NULL,
  `inscritos_canal_declarados` INT UNSIGNED DEFAULT NULL,
  `visualizacoes_musica_declaradas` INT UNSIGNED DEFAULT NULL,
  `declaracao_sem_ia` TINYINT(1) NOT NULL DEFAULT 0,
  `observacoes` TEXT DEFAULT NULL,
  `resposta_admin` TEXT DEFAULT NULL,
  `avaliado_por_usuario_id` BIGINT UNSIGNED DEFAULT NULL,
  `enviado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `avaliado_em` DATETIME DEFAULT NULL,
  `atualizado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_solicitacoes_aprovacao_perfil_status` (`perfil_artista_id`, `status`),
  KEY `ix_solicitacoes_aprovacao_status_enviado` (`status`, `enviado_em`),
  KEY `ix_solicitacoes_aprovacao_avaliador` (`avaliado_por_usuario_id`),
  CONSTRAINT `fk_solicitacoes_aprovacao_perfil`
    FOREIGN KEY (`perfil_artista_id`) REFERENCES `perfis_artistas` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_solicitacoes_aprovacao_avaliador`
    FOREIGN KEY (`avaliado_por_usuario_id`) REFERENCES `usuarios` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Gêneros musicais
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `generos` (
  `id` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_generos_nome` (`nome`),
  UNIQUE KEY `uq_generos_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Relação N:N entre artistas e gêneros
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `artista_generos` (
  `perfil_artista_id` BIGINT UNSIGNED NOT NULL,
  `genero_id` SMALLINT UNSIGNED NOT NULL,
  `ordem` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`perfil_artista_id`, `genero_id`),
  KEY `ix_artista_generos_genero` (`genero_id`),
  CONSTRAINT `fk_artista_generos_perfil`
    FOREIGN KEY (`perfil_artista_id`) REFERENCES `perfis_artistas` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_artista_generos_genero`
    FOREIGN KEY (`genero_id`) REFERENCES `generos` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Músicas (vinculadas ao perfil do artista por ID)
-- Artista aprovado publica suas próprias músicas sem aprovação individual por música.
-- A permissão de publicação deve ser validada pela aplicação (status aprovado).
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `musicas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `perfil_artista_id` BIGINT UNSIGNED NOT NULL,
  `titulo` VARCHAR(160) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `descricao` TEXT DEFAULT NULL,
  `capa_url` VARCHAR(500) DEFAULT NULL,
  `link_ouvir` VARCHAR(500) NOT NULL,
  `data_lancamento` DATE DEFAULT NULL,
  `tipo_lancamento` ENUM('single', 'ep', 'album', 'trilha', 'outro') DEFAULT NULL,
  `extra_info` VARCHAR(120) DEFAULT NULL,
  `status_publicacao` ENUM('rascunho', 'publicada', 'oculta', 'bloqueada') NOT NULL DEFAULT 'rascunho',
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `publicado_em` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_musicas_perfil_slug` (`perfil_artista_id`, `slug`),
  KEY `ix_musicas_perfil_status` (`perfil_artista_id`, `status_publicacao`),
  KEY `ix_musicas_status_data` (`status_publicacao`, `data_lancamento`),
  KEY `ix_musicas_titulo` (`titulo`),
  CONSTRAINT `fk_musicas_perfil_artista`
    FOREIGN KEY (`perfil_artista_id`) REFERENCES `perfis_artistas` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Relação N:N entre músicas e gêneros
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `musica_generos` (
  `musica_id` BIGINT UNSIGNED NOT NULL,
  `genero_id` SMALLINT UNSIGNED NOT NULL,
  `ordem` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`musica_id`, `genero_id`),
  KEY `ix_musica_generos_genero` (`genero_id`),
  CONSTRAINT `fk_musica_generos_musica`
    FOREIGN KEY (`musica_id`) REFERENCES `musicas` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_musica_generos_genero`
    FOREIGN KEY (`genero_id`) REFERENCES `generos` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Obras relacionadas (animes, jogos, filmes, séries etc.)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `obras` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(160) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `tipo` ENUM('anime', 'jogo', 'filme', 'serie', 'outro') NOT NULL DEFAULT 'outro',
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_obras_slug_tipo` (`slug`, `tipo`),
  KEY `ix_obras_tipo_nome` (`tipo`, `nome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Relação N:N entre músicas e obras relacionadas
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `musica_obras` (
  `musica_id` BIGINT UNSIGNED NOT NULL,
  `obra_id` BIGINT UNSIGNED NOT NULL,
  `papel` ENUM('principal', 'relacionada') NOT NULL DEFAULT 'principal',
  PRIMARY KEY (`musica_id`, `obra_id`),
  KEY `ix_musica_obras_obra` (`obra_id`),
  CONSTRAINT `fk_musica_obras_musica`
    FOREIGN KEY (`musica_id`) REFERENCES `musicas` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_musica_obras_obra`
    FOREIGN KEY (`obra_id`) REFERENCES `obras` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
