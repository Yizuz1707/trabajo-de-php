<?php

final class Visita
{
    public static function registrar(int $usuarioId, string $nombre, string $email): void
    {
        $stmt = Database::getConexion()->prepare(
            'INSERT INTO visitas (usuario_id, nombre_usuario, email_usuario) VALUES (:usuario_id, :nombre, :email)'
        );
        $stmt->execute([
            ':usuario_id' => $usuarioId,
            ':nombre' => $nombre,
            ':email' => $email,
        ]);
    }

    public static function contarTodas(): int
    {
        return (int) Database::getConexion()->query('SELECT COUNT(*) FROM visitas')->fetchColumn();
    }

    /**
     * @return list<array{id:int|string,nombre_usuario:string,email_usuario:string,fecha_visita:string}>
     */
    public static function listarRecientes(): array
    {
        $stmt = Database::getConexion()->query(
            'SELECT id, nombre_usuario, email_usuario, fecha_visita FROM visitas ORDER BY fecha_visita DESC, id DESC LIMIT 100'
        );

        return $stmt->fetchAll();
    }
}
