<?php

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(403);
    exit('Acceso denegado.');
}

final class Database
{
    private static ?PDO $conexion = null;

     /**
      * @throws RuntimeException Si no se puede conectar.
      */
    public static function getConexion(): PDO
    {
        if (self::$conexion === null) {
            self::$conexion = self::crearConexion();
        }

        return self::$conexion;
    }

    private static function crearConexion(): PDO
    {
        /** @var array{host:string,port:string,dbname:string,usuario:string,password:string,charset:string} $cfg */
        $cfg = require __DIR__ . '/db_config.php';

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $cfg['host'],
            $cfg['port'],
            $cfg['dbname'],
            $cfg['charset']
        );

        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ];

        try {
            return new PDO($dsn, $cfg['usuario'], $cfg['password'], $opciones);
        } catch (PDOException $e) {
            // Guardamos el detalle técnico en el log del servidor.
            error_log('Error de conexión a la base de datos: ' . $e->getMessage());

            // Al usuario solo le mostramos un mensaje genérico y seguro.
            throw new RuntimeException(
                'No se pudo conectar con la base de datos. Comprueba que Apache y MySQL estén activos en XAMPP.'
            );
        }
    }

    /**
     * Comprueba que la conexión responda. Útil para diagnóstico.
     */
    public static function probarConexion(): bool
    {
        try {
            self::getConexion()->query('SELECT 1');
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }
}

// Compatibilidad con el código existente que utiliza la variable $conexion.
try {
    $conexion = Database::getConexion();
} catch (RuntimeException $e) {
    $conexion = null;
}
