-- Script para crear la base de datos y la tabla de usuarios en phpMyAdmin / MySQL

CREATE DATABASE IF NOT EXISTS `sistema_login` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sistema_login`;

CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `rol` ENUM('administrador', 'cliente') NOT NULL DEFAULT 'cliente',
    `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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

-- ⚠️ SOLO DESARROLLO LOCAL: estos usuarios tienen contraseñas conocidas.
-- Para el hosting NO uses este archivo: usa deploy/sql/ y crea tu propio
-- administrador con deploy/generar_hash.php.
INSERT INTO `usuarios` (`nombre`, `email`, `password`, `rol`) VALUES
('Administrador', 'admin@test.com', '$2y$12$NLqn1xdpM40gV50uLh8jWuy9SBLKrDpV7Qnn.74zQo5ft5lEhcG1q', 'administrador'),
('Cliente de prueba', 'cliente@test.com', '$2y$12$1JIP9/1If8FC0mjWsG.MmeL8kl2Ayuvw8PP6GQx0T6bSkpkyxIW/2', 'cliente')
ON DUPLICATE KEY UPDATE `email` = `email`;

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
