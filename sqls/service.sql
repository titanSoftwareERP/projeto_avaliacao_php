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