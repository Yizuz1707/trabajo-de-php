<?php

final class IntentoLogin
{
    private const VENTANA_SEGUNDOS = 600;
    private const MAX_INTENTOS = 5;

    private static function generarClave(string $ip, string $email): string
    {
        return hash('sha256', $ip . '|' . strtolower(trim($email)));
    }

    public static function obtenerIpCliente(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        return is_string($ip) && $ip !== '' ? $ip : '0.0.0.0';
    }

    public static function estaBloqueado(string $ip, string $email): bool
    {
        try {
            $stmt = Database::getConexion()->prepare(
                'SELECT COUNT(*) FROM intentos_login
                 WHERE clave = :clave
                   AND intentado_en >= DATE_SUB(CURRENT_TIMESTAMP, INTERVAL :segundos SECOND)'
            );
            $stmt->bindValue(':clave', self::generarClave($ip, $email), PDO::PARAM_STR);
            $stmt->bindValue(':segundos', self::VENTANA_SEGUNDOS, PDO::PARAM_INT);
            $stmt->execute();

            return (int) $stmt->fetchColumn() >= self::MAX_INTENTOS;
        } catch (PDOException $e) {
            // Si la tabla aún no se ha migrado, delega al límite por sesión sin romper el login.
            if ($e->getCode() !== '42S02') {
                error_log('Error al consultar intentos de login: ' . $e->getMessage());
            }
            return false;
        }
    }

    public static function registrarFallo(string $ip, string $email): void
    {
        try {
            $pdo = Database::getConexion();
            $stmt = $pdo->prepare('INSERT INTO intentos_login (clave) VALUES (:clave)');
            $stmt->execute([':clave' => self::generarClave($ip, $email)]);
        } catch (PDOException $e) {
            if ($e->getCode() !== '42S02') {
                error_log('Error al registrar intento fallido de login: ' . $e->getMessage());
            }
        }
    }

    public static function limpiar(string $ip, string $email): void
    {
        try {
            $pdo = Database::getConexion();
            $stmt = $pdo->prepare(
                'DELETE FROM intentos_login
                 WHERE clave = :clave
                    OR intentado_en < DATE_SUB(CURRENT_TIMESTAMP, INTERVAL :segundos SECOND)'
            );
            $stmt->bindValue(':clave', self::generarClave($ip, $email), PDO::PARAM_STR);
            $stmt->bindValue(':segundos', self::VENTANA_SEGUNDOS, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() !== '42S02') {
                error_log('Error al limpiar intentos de login: ' . $e->getMessage());
            }
        }
    }
}
