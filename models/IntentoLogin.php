<?php

// Bloquea el acceso directo por URL; este archivo solo debe incluirse desde PHP.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('No encontrado.');
}

/**
 * Controla los intentos fallidos de inicio de sesión para frenar la fuerza bruta.
 * Guarda un registro por combinación IP + correo en la tabla login_intentos.
 */
final class IntentoLogin
{
    private const MAX_INTENTOS        = 5;   // fallos por IP + correo antes de bloquear
    private const MINUTOS_BLOQUEO     = 15;  // duración del bloqueo
    private const MAX_INTENTOS_POR_IP = 20;  // fallos totales por IP en 15 min

    /**
     * IP del cliente, saneada y limitada a 45 caracteres (tamaño máximo de IPv6).
     */
    public static function obtenerIpCliente(): string
    {
        return substr((string) ($_SERVER['REMOTE_ADDR'] ?? 'desconocida'), 0, 45);
    }

    /**
     * Devuelve los minutos que faltan para desbloquear, o 0 si puede intentar.
     */
    public static function estaBloqueado(string $ip, string $email): int
    {
        $pdo = Database::getConexion();

        // Bloqueo por combinación IP + correo.
        // La comparación se hace en MySQL para no mezclar zonas horarias con PHP.
        $stmt = $pdo->prepare(
            'SELECT TIMESTAMPDIFF(SECOND, NOW(), bloqueado_hasta)
             FROM login_intentos
             WHERE ip = :ip AND email = :email
             LIMIT 1'
        );
        $stmt->execute([':ip' => $ip, ':email' => $email]);
        $segundos = $stmt->fetchColumn();

        if ($segundos !== false && $segundos !== null && (int) $segundos > 0) {
            return max(1, (int) ceil((int) $segundos / 60));
        }

        // Bloqueo por IP: evita probar muchos correos distintos.
        $stmt = $pdo->prepare(
            'SELECT COALESCE(SUM(intentos), 0)
             FROM login_intentos
             WHERE ip = :ip AND actualizado >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)'
        );
        $stmt->execute([':ip' => $ip]);

        if ((int) $stmt->fetchColumn() >= self::MAX_INTENTOS_POR_IP) {
            return self::MINUTOS_BLOQUEO;
        }

        return 0;
    }

    /**
     * Suma un fallo y bloquea cuando se llega al máximo.
     */
    public static function registrarFallo(string $ip, string $email): void
    {
        $pdo = Database::getConexion();

        $stmt = $pdo->prepare(
            'INSERT INTO login_intentos (ip, email, intentos, bloqueado_hasta)
             VALUES (:ip, :email, 1, NULL)
             ON DUPLICATE KEY UPDATE
                 intentos = IF(bloqueado_hasta IS NOT NULL AND bloqueado_hasta <= NOW(),
                               1,
                               intentos + 1),
                 bloqueado_hasta = IF(intentos >= :max,
                                      DATE_ADD(NOW(), INTERVAL 15 MINUTE),
                                      NULL)'
        );
        $stmt->execute([
            ':ip'    => $ip,
            ':email' => $email,
            ':max'   => self::MAX_INTENTOS,
        ]);

        // Limpieza barata de registros viejos.
        $pdo->exec('DELETE FROM login_intentos WHERE actualizado < DATE_SUB(NOW(), INTERVAL 1 DAY)');
    }

    /**
     * Borra el registro tras un inicio de sesión correcto.
     */
    public static function limpiar(string $ip, string $email): void
    {
        $stmt = Database::getConexion()->prepare(
            'DELETE FROM login_intentos WHERE ip = :ip AND email = :email'
        );
        $stmt->execute([':ip' => $ip, ':email' => $email]);
    }
}
