CREATE DATABASE IF NOT EXISTS gameshelf_code
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gameshelf_code;

CREATE TABLE IF NOT EXISTS usuarios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    data_cadastro DATE NOT NULL,
    biografia TEXT NULL,
    jogo_favorito_id BIGINT UNSIGNED NULL,
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS generos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL UNIQUE,
    descricao TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS plataformas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL UNIQUE,
    fabricante VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jogos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    capa VARCHAR(500) NULL,
    descricao TEXT NULL,
    ano_lancamento SMALLINT UNSIGNED NULL,
    desenvolvedora VARCHAR(255) NULL,
    genero_id BIGINT UNSIGNED NOT NULL,
    loja_origem VARCHAR(60) NULL,
    fonte_externa VARCHAR(40) NULL,
    external_id VARCHAR(80) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_jogos_nome (nome),
    INDEX idx_jogos_external (external_id),
    CONSTRAINT fk_jogos_genero FOREIGN KEY (genero_id) REFERENCES generos(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

ALTER TABLE usuarios
    ADD CONSTRAINT fk_usuarios_jogo_favorito FOREIGN KEY (jogo_favorito_id) REFERENCES jogos(id) ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS jogos_biblioteca (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id BIGINT UNSIGNED NOT NULL,
    jogo_id BIGINT UNSIGNED NOT NULL,
    plataforma_id BIGINT UNSIGNED NOT NULL,
    status TINYINT UNSIGNED NOT NULL DEFAULT 1,
    nota DECIMAL(3,1) NULL,
    horas_jogadas INT UNSIGNED NOT NULL DEFAULT 0,
    comentario TEXT NULL,
    data_inicio DATE NULL,
    data_conclusao DATE NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY uk_usuario_jogo (usuario_id, jogo_id),
    CONSTRAINT fk_biblioteca_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_biblioteca_jogo FOREIGN KEY (jogo_id) REFERENCES jogos(id) ON DELETE CASCADE,
    CONSTRAINT fk_biblioteca_plataforma FOREIGN KEY (plataforma_id) REFERENCES plataformas(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id BIGINT UNSIGNED NOT NULL,
    jogo_biblioteca_id BIGINT UNSIGNED NULL,
    tipo VARCHAR(30) NOT NULL,
    motivo VARCHAR(120) NOT NULL,
    descricao TEXT NOT NULL,
    pagina_url VARCHAR(255) NULL,
    status VARCHAR(25) NOT NULL DEFAULT 'pendente',
    resposta_admin TEXT NULL,
    admin_id BIGINT UNSIGNED NULL,
    resolvido_em TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_reports_tipo_status (tipo, status),
    CONSTRAINT fk_reports_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_reports_review FOREIGN KEY (jogo_biblioteca_id) REFERENCES jogos_biblioteca(id) ON DELETE SET NULL,
    CONSTRAINT fk_reports_admin FOREIGN KEY (admin_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS review_reacoes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jogo_biblioteca_id BIGINT UNSIGNED NOT NULL,
    usuario_id BIGINT UNSIGNED NOT NULL,
    tipo VARCHAR(15) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY uk_review_reacao_usuario (jogo_biblioteca_id, usuario_id),
    INDEX idx_review_reacao_tipo (jogo_biblioteca_id, tipo),
    CONSTRAINT fk_review_reacao_review FOREIGN KEY (jogo_biblioteca_id) REFERENCES jogos_biblioteca(id) ON DELETE CASCADE,
    CONSTRAINT fk_review_reacao_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notificacoes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id BIGINT UNSIGNED NOT NULL,
    admin_id BIGINT UNSIGNED NULL,
    jogo_nome VARCHAR(255) NOT NULL,
    tipo VARCHAR(40) NOT NULL DEFAULT 'review_removida',
    titulo VARCHAR(160) NOT NULL,
    motivo TEXT NOT NULL,
    trecho_review TEXT NULL,
    lida_em TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_notificacoes_usuario_lida (usuario_id, lida_em),
    CONSTRAINT fk_notificacoes_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_notificacoes_admin FOREIGN KEY (admin_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;
