-- Preferencias, favoritos, historias guardadas y actividad para el panel del cliente.
-- Importar DESPUÉS de 02_revista.sql dentro de la misma base de datos.

CREATE TABLE IF NOT EXISTS `preferencias_cliente` (
    `usuario_id` INT NOT NULL,
    `tipo` ENUM('artista', 'genero') NOT NULL,
    `valor` VARCHAR(100) NOT NULL,
    `fecha_actualizacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`usuario_id`, `tipo`, `valor`),
    CONSTRAINT `fk_preferencias_cliente_usuario`
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `actividad_cliente` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NOT NULL,
    `seccion` VARCHAR(100) NOT NULL,
    `titulo` VARCHAR(200) NOT NULL,
    `fecha_actividad` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_actividad_cliente_fecha` (`usuario_id`, `fecha_actividad`),
    CONSTRAINT `fk_actividad_cliente_usuario`
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
