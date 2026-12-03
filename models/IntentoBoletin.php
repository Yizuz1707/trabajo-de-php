<?php

// Bloquea el acceso directo por URL; este archivo solo debe incluirse desde PHP.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('No encontrado.');
}

/**
 * Limita el número de suscripciones al boletín para evitar spam.
 * Usa una ventana por IP en la base de datos y una espera corta en sesión.
 */
final class IntentoBoletin
{
    private const MAX_POR_IP        = 10; // suscripciones por IP en la ventana
    private const VENTANA_MINUTOS   = 60; // duración de la ventana
    private const SEGUNDOS_ESPERA   = 10; // espera entre envíos de la misma sesión

    /**
     * IP del cliente, limitada a 45 caracteres (tamaño máximo de IPv6).
     */
    public static function obtenerIpCliente(): string
    {
        return substr((string) ($_SERVER['REMOTE_ADDR'] ?? 'desconocida'), 0, 45);
    }

    /**
     * Comprueba si la IP ya alcanzó el máximo de suscripciones.
     */
    public static function estaLimitado(string $ip): bool
    {
        $stmt = Database::getConexion()->prepare(
            'SELECT COUNT(*)
             FROM boletin_intentos
             WHERE ip = :ip
               AND creado_en >= DATE_SUB(NOW(), INTERVAL ' . self::VENTANA_MINUTOS . ' MINUTE)'
        );
        $stmt->execute([':ip' => $ip]);

        return (int) $stmt->fetchColumn() >= self::MAX_POR_IP;
    }

    /**
     * Segundos que debe esperar la sesión antes de volver a enviar (0 si puede).
     */
    public static function esperaSesion(): int
    {
        $ultimo = (int) ($_SESSION['boletin_ultimo_envio'] ?? 0);
        $restante = self::SEGUNDOS_ESPERA - (time() - $ultimo);

        return max(0, $restante);
    }

    /**
     * Guarda el envío correcto y limpia registros antiguos.
     */
    public static function registrarExito(string $ip): void
    {
        $pdo = Database::getConexion();

        $pdo->prepare('INSERT INTO boletin_intentos (ip) VALUES (:ip)')
            ->execute([':ip' => $ip]);

        $_SESSION['boletin_ultimo_envio'] = time();

        // Limpieza barata: los registros de más de 2 días ya no se usan.
        $pdo->exec('DELETE FROM boletin_intentos WHERE creado_en < DATE_SUB(NOW(), INTERVAL 2 DAY)');
    }
}
