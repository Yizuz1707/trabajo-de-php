<?php

// Bloquea el acceso directo por URL; este archivo solo debe incluirse desde PHP.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('No encontrado.');
}

final class ActividadCliente
{
    public static function registrar(int $usuarioId, string $seccion, string $titulo): void
    {
        $stmt = Database::getConexion()->prepare(
            'INSERT INTO actividad_cliente (usuario_id, seccion, titulo) VALUES (:usuario_id, :seccion, :titulo)'
        );
        $stmt->execute([
            ':usuario_id' => $usuarioId,
            ':seccion' => $seccion,
            ':titulo' => $titulo
        ]);

        $cleanup = Database::getConexion()->prepare(
            'DELETE FROM actividad_cliente
             WHERE usuario_id = :usuario_id_outer
               AND id NOT IN (
                   SELECT id FROM (
                       SELECT id FROM actividad_cliente
                       WHERE usuario_id = :usuario_id_inner
                       ORDER BY fecha_actividad DESC, id DESC
                       LIMIT 100
                   ) AS ultimas_actividades
               )'
        );
        $cleanup->execute([
            ':usuario_id_outer' => $usuarioId,
            ':usuario_id_inner' => $usuarioId
        ]);
    }

    /**
     * @return list<array{id:int|string,seccion:string,titulo:string,fecha_actividad:string}>
     */
    public static function listarRecientes(int $usuarioId, int $limite = 10): array
    {
        $limite = max(1, min($limite, 50));
        $stmt = Database::getConexion()->prepare(
            'SELECT id, seccion, titulo, fecha_actividad
             FROM actividad_cliente
             WHERE usuario_id = :usuario_id
             ORDER BY fecha_actividad DESC, id DESC
             LIMIT ' . $limite
        );
        $stmt->execute([':usuario_id' => $usuarioId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
