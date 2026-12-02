-- Ejecutar sobre la base existente sistema_login para habilitar roles e historial.
-- Es seguro volver a ejecutarlo en MariaDB 10.11.
USE `sistema_login`;

ALTER TABLE `usuarios`
    ADD COLUMN IF NOT EXISTS `rol` ENUM('administrador', 'cliente') NOT NULL DEFAULT 'cliente' AFTER `password`;

UPDATE `usuarios`
SET `rol` = 'administrador'
WHERE `email` = 'admin@test.com';

CREATE TABLE IF NOT EXISTS `visitas` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NULL,
    `nombre_usuario` VARCHAR(100) NOT NULL,
    `email_usuario` VARCHAR(150) NOT NULL,
    `fecha_visita` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_visitas_fecha` (`fecha_visita`),
    INDEX `idx_visitas_usuario` (`usuario_id`),
    CONSTRAINT `fk_visitas_usuario` FOREIGN KEY (`usuario_id`)
        REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `intentos_login` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `clave` VARCHAR(64) NOT NULL,
    `intentado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_intentos_clave_fecha` (`clave`, `intentado_en`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
