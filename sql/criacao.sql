CREATE DATABASE IF NOT EXISTS `jm_informatica`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `jm_informatica`;

CREATE TABLE IF NOT EXISTS `user` (
    `id_user` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` DATETIME NOT NULL,
    `update_at` DATETIME NOT NULL,
    `ativo` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `uk_user_email` (`email`),
    KEY `idx_user_ativo` (`ativo`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `service` (
    `id_service` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `description` VARCHAR(45) NOT NULL,
    `price` DECIMAL(11, 3) NOT NULL,
    `created_at` DATETIME NOT NULL,
    `update_at` DATETIME NOT NULL,
    `finished_at` DATETIME NULL,
    `commission_user` DECIMAL(11, 3) NULL,
    `user_id_user` BIGINT(20) UNSIGNED NOT NULL,
    PRIMARY KEY (`id_service`),
    KEY `idx_service_created` (`created_at`),
    KEY `idx_service_finished` (`finished_at`),
    KEY `idx_service_user` (`user_id_user`),
    CONSTRAINT `fk_service_user`
        FOREIGN KEY (`user_id_user`)
        REFERENCES `user` (`id_user`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Senha do usuário inicial: password
INSERT IGNORE INTO `user` (
    `name`,
    `email`,
    `password`,
    `created_at`,
    `update_at`,
    `ativo`
) VALUES (
    'Administrador',
    'admin@jminformatica.com.br',
    '$2y$12$PymhJleMNpzW.A4CjgTv6OezWwyNBwuUc6YY7RHZU/LYeHFswQVYa',
    NOW(),
    NOW(),
    1
);
