-- Script SQL para la Revista Musical Independiente PULSO
-- Ejecutar en phpMyAdmin dentro de la base de datos `sistema_login`

USE `sistema_login`;

-- Tabla de artículos / historias
CREATE TABLE IF NOT EXISTS `articulos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `numero` VARCHAR(10) NOT NULL,
    `categoria` VARCHAR(50) NOT NULL,
    `tiempo_lectura` VARCHAR(20) NOT NULL,
    `color_cabecera` VARCHAR(20) DEFAULT 'lime', -- lime, blue, coral
    `titulo` VARCHAR(200) NOT NULL,
    `resumen` TEXT NOT NULL,
    `contenido` LONGTEXT NULL,
    `fecha_publicacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de artistas / bandas (Radar Mexicano)
CREATE TABLE IF NOT EXISTS `artistas` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `numero` VARCHAR(10) NOT NULL,
    `genero` VARCHAR(100) NOT NULL,
    `origen` VARCHAR(100) NOT NULL,
    `nombre` VARCHAR(150) NOT NULL,
    `enlace_texto` VARCHAR(150) NOT NULL,
    `arte_tipo` VARCHAR(50) DEFAULT 'waves', -- waves, stripes, radial
    `imagen` VARCHAR(255) NOT NULL DEFAULT '',
    `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `artistas`
    ADD COLUMN IF NOT EXISTS `imagen` VARCHAR(255) NOT NULL DEFAULT '' AFTER `arte_tipo`;

-- Tabla de suscriptores al boletín (Newsletter)
CREATE TABLE IF NOT EXISTS `boletin_suscriptores` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `fecha_suscripcion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Control de suscripciones al boletín por IP (anti spam).
CREATE TABLE IF NOT EXISTS `boletin_intentos` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `ip` VARCHAR(45) NOT NULL,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_boletin_intentos_ip_fecha` (`ip`, `creado_en`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `preferencias_cliente` (
    `usuario_id` INT NOT NULL,
    `tipo` ENUM('artista', 'genero') NOT NULL,
    `valor` VARCHAR(100) NOT NULL,
    `fecha_actualizacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`usuario_id`, `tipo`, `valor`),
    CONSTRAINT `fk_preferencias_cliente_usuario`
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `guardados_cliente` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NOT NULL,
    `tipo` ENUM('cancion', 'historia') NOT NULL,
    `clave` VARCHAR(100) NOT NULL,
    `titulo` VARCHAR(200) NOT NULL,
    `artista` VARCHAR(150) NULL,
    `resumen` TEXT NULL,
    `imagen` VARCHAR(255) NULL,
    `enlace` VARCHAR(500) NOT NULL,
    `fecha_guardado` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_guardados_cliente_elemento` (`usuario_id`, `tipo`, `clave`),
    INDEX `idx_guardados_cliente_tipo_fecha` (`usuario_id`, `tipo`, `fecha_guardado`),
    CONSTRAINT `fk_guardados_cliente_usuario`
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `actividad_cliente` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NOT NULL,
    `seccion` VARCHAR(100) NOT NULL,
    `titulo` VARCHAR(200) NOT NULL,
    `fecha_actividad` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_actividad_cliente_fecha` (`usuario_id`, `fecha_actividad`),
    CONSTRAINT `fk_actividad_cliente_usuario`
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar Historias del diseño de Figma
INSERT INTO `articulos` (`numero`, `categoria`, `tiempo_lectura`, `color_cabecera`, `titulo`, `resumen`) VALUES
('01', 'CRÓNICA', '8 MIN', 'lime', 'Bailar cuando todo arde', 'De Iztapalapa a Ecatepec: espacios autogestivos donde bailar también es defender el derecho a la ciudad.'),
('02', 'POLÍTICA CULTURAL', '12 MIN', 'blue', '¿Quién puede hacer ruido?', 'Presupuesto, censura y acceso: la música independiente frente a las instituciones que deciden qué cultura importa.'),
('03', 'ESCENA', '6 MIN', 'coral', 'El club de los que no piden permiso', 'Monterrey, Guadalajara y Tijuana: nuevos foros y sellos que operan bajo sus propias reglas.')
ON DUPLICATE KEY UPDATE `titulo` = VALUES(`titulo`);

-- Actualizar los tres espacios de artistas si ya existen.
UPDATE `artistas`
SET `genero` = 'CORRIDOS TUMBADOS',
    `origen` = 'SAN BERNARDINO, CALIFORNIA',
    `nombre` = 'FUERZA REGIDA',
    `enlace_texto` = 'EL NUEVO SONIDO DEL CORRIDO →',
    `arte_tipo` = 'waves',
    `imagen` = 'assets/img/fuerza-regida.png'
WHERE `numero` = '01';

UPDATE `artistas`
SET `genero` = 'NORTEÑO-BANDA',
    `origen` = 'MAZATLÁN, SINALOA',
    `nombre` = 'CALIBRE 50',
    `enlace_texto` = 'CLÁSICOS QUE SIGUEN SONANDO →',
    `arte_tipo` = 'stripes',
    `imagen` = 'assets/img/calibre-50.png'
WHERE `numero` = '02';

UPDATE `artistas`
SET `genero` = 'CUMBIA NORTEÑA',
    `origen` = 'EDINBURG, TEXAS',
    `nombre` = 'GRUPO FRONTERA',
    `enlace_texto` = 'RITMOS QUE CRUZAN FRONTERAS →',
    `arte_tipo` = 'radial',
    `imagen` = 'assets/img/grupo-frontera.png'
WHERE `numero` = '03';

-- Insertar solo los espacios que todavía no existan para evitar duplicados.
INSERT INTO `artistas` (`numero`, `genero`, `origen`, `nombre`, `enlace_texto`, `arte_tipo`, `imagen`)
SELECT '01', 'CORRIDOS TUMBADOS', 'SAN BERNARDINO, CALIFORNIA', 'FUERZA REGIDA', 'EL NUEVO SONIDO DEL CORRIDO →', 'waves', 'assets/img/fuerza-regida.png'
WHERE NOT EXISTS (SELECT 1 FROM `artistas` WHERE `numero` = '01')
UNION ALL
SELECT '02', 'NORTEÑO-BANDA', 'MAZATLÁN, SINALOA', 'CALIBRE 50', 'CLÁSICOS QUE SIGUEN SONANDO →', 'stripes', 'assets/img/calibre-50.png'
WHERE NOT EXISTS (SELECT 1 FROM `artistas` WHERE `numero` = '02')
UNION ALL
SELECT '03', 'CUMBIA NORTEÑA', 'EDINBURG, TEXAS', 'GRUPO FRONTERA', 'RITMOS QUE CRUZAN FRONTERAS →', 'radial', 'assets/img/grupo-frontera.png'
WHERE NOT EXISTS (SELECT 1 FROM `artistas` WHERE `numero` = '03');
