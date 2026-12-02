-- Base de datos - PULSO (versión para hosting)
-- Importar DENTRO de la base de datos creada en el panel de hosting.
-- NO incluye CREATE DATABASE: el hosting ya crea la base de datos.

CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `rol` ENUM('administrador', 'cliente') NOT NULL DEFAULT 'cliente',
    `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `intentos_login` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `clave` VARCHAR(64) NOT NULL,
    `intentado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_intentos_clave_fecha` (`clave`, `intentado_en`)
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usuarios de prueba (cámbialos después de publicar):
--   admin@test.com    / admin123
--   cliente@test.com  / cliente123
INSERT INTO `usuarios` (`nombre`, `email`, `password`, `rol`) VALUES
('Administrador', 'admin@test.com', '$2y$12$NLqn1xdpM40gV50uLh8jWuy9SBLKrDpV7Qnn.74zQo5ft5lEhcG1q', 'administrador'),
('Cliente de prueba', 'cliente@test.com', '$2y$12$1JIP9/1If8FC0mjWsG.MmeL8kl2Ayuvw8PP6GQx0T6bSkpkyxIW/2', 'cliente')
ON DUPLICATE KEY UPDATE `email` = `email`;
