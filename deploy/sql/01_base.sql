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

-- IMPORTANTE: aquí NO se crean usuarios con contraseñas conocidas.
-- Crea tu administrador con:  php deploy/generar_hash.php
-- y pega el SQL que genera en phpMyAdmin (pestaña SQL).

-- Control de intentos fallidos de inicio de sesión (anti fuerza bruta).
CREATE TABLE IF NOT EXISTS `login_intentos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ip` VARCHAR(45) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `intentos` INT NOT NULL DEFAULT 0,
    `bloqueado_hasta` DATETIME NULL,
    `actualizado` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_login_ip_email` (`ip`, `email`),
    KEY `idx_login_actualizado` (`actualizado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
