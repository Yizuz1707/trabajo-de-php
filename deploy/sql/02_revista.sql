-- Contenido de la revista PULSO (versión para hosting)
-- Importar DESPUÉS de 01_base.sql, dentro de la misma base de datos.

CREATE TABLE IF NOT EXISTS `articulos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `numero` VARCHAR(10) NOT NULL,
    `categoria` VARCHAR(50) NOT NULL,
    `tiempo_lectura` VARCHAR(20) NOT NULL,
    `color_cabecera` VARCHAR(20) DEFAULT 'lime',
    `titulo` VARCHAR(200) NOT NULL,
    `resumen` TEXT NOT NULL,
    `contenido` LONGTEXT NULL,
    `fecha_publicacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `artistas` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `numero` VARCHAR(10) NOT NULL,
    `genero` VARCHAR(100) NOT NULL,
    `origen` VARCHAR(100) NOT NULL,
    `nombre` VARCHAR(150) NOT NULL,
    `enlace_texto` VARCHAR(150) NOT NULL,
    `arte_tipo` VARCHAR(50) DEFAULT 'waves',
    `imagen` VARCHAR(255) NOT NULL DEFAULT '',
    `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `boletin_suscriptores` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `fecha_suscripcion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Control de suscripciones al boletín por IP (anti spam).
CREATE TABLE IF NOT EXISTS `boletin_intentos` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `ip` VARCHAR(45) NOT NULL,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_boletin_intentos_ip_fecha` (`ip`, `creado_en`)
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO `articulos` (`numero`, `categoria`, `tiempo_lectura`, `color_cabecera`, `titulo`, `resumen`) VALUES
('01', 'CRÓNICA', '8 MIN', 'lime', 'Bailar cuando todo arde', 'De Iztapalapa a Ecatepec: espacios autogestivos donde bailar también es defender el derecho a la ciudad.'),
('02', 'POLÍTICA CULTURAL', '12 MIN', 'blue', '¿Quién puede hacer ruido?', 'Presupuesto, censura y acceso: la música independiente frente a las instituciones que deciden qué cultura importa.'),
('03', 'ESCENA', '6 MIN', 'coral', 'El club de los que no piden permiso', 'Monterrey, Guadalajara y Tijuana: nuevos foros y sellos que operan bajo sus propias reglas.')
ON DUPLICATE KEY UPDATE `titulo` = VALUES(`titulo`);

INSERT INTO `artistas` (`numero`, `genero`, `origen`, `nombre`, `enlace_texto`, `arte_tipo`, `imagen`)
SELECT '01', 'CORRIDOS TUMBADOS', 'SAN BERNARDINO, CALIFORNIA', 'FUERZA REGIDA', 'EL NUEVO SONIDO DEL CORRIDO →', 'waves', 'assets/img/fuerza-regida.png'
WHERE NOT EXISTS (SELECT 1 FROM `artistas` WHERE `numero` = '01')
UNION ALL
SELECT '02', 'NORTEÑO-BANDA', 'MAZATLÁN, SINALOA', 'CALIBRE 50', 'CLÁSICOS QUE SIGUEN SONANDO →', 'stripes', 'assets/img/calibre-50.png'
WHERE NOT EXISTS (SELECT 1 FROM `artistas` WHERE `numero` = '02')
UNION ALL
SELECT '03', 'CUMBIA NORTEÑA', 'EDINBURG, TEXAS', 'GRUPO FRONTERA', 'RITMOS QUE CRUZAN FRONTERAS →', 'radial', 'assets/img/grupo-frontera.png'
WHERE NOT EXISTS (SELECT 1 FROM `artistas` WHERE `numero` = '03');
