-- ============================================================
-- Usuario de base de datos con privilegios mínimos para la app
-- Ejecutar en phpMyAdmin o con:
--   mysql -u root -p < crear_usuario_bd.sql
-- ============================================================

-- 1) Crea el usuario (cambia la contraseña por una propia y fuerte).
CREATE USER IF NOT EXISTS 'sistema_login_user'@'localhost'
    IDENTIFIED BY 'CambiaEstaContraseña123!';

-- 2) Le da acceso SOLO a la base de datos del proyecto.
GRANT SELECT, INSERT, UPDATE, DELETE ON sistema_login.* TO 'sistema_login_user'@'localhost';

FLUSH PRIVILEGES;

-- ============================================================
-- Después, activa estos valores en db_config.php (o como variables
-- de entorno del servidor):
--   DB_USER = sistema_login_user
--   DB_PASS = CambiaEstaContraseña123!
-- ============================================================
