CREATE TABLE IF NOT EXISTS `user` (
    `id_user` BIGINT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(45) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `update_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ativo` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `uk_user_email` (`email`)
);

CREATE TABLE IF NOT EXISTS `service` (
    `id_service` BIGINT NOT NULL AUTO_INCREMENT,
    `description` VARCHAR(45) NOT NULL,
    `price` DECIMAL(11,3) NOT NULL,
    `created_at` DATETIME NOT NULL,
    `update_at` DATETIME DEFAULT NULL,
    `finished_at` DATETIME DEFAULT NULL,
    `commission_user` DECIMAL(11,3) DEFAULT NULL,
    `user_id_user` BIGINT NOT NULL,
    PRIMARY KEY (`id_service`),
    KEY `fk_service_user_idx` (`user_id_user`),
    CONSTRAINT `fk_service_user`
        FOREIGN KEY (`user_id_user`)
        REFERENCES `user` (`id_user`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);