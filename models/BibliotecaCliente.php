<?php

// Bloquea el acceso directo por URL; este archivo solo debe incluirse desde PHP.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('No encontrado.');
}

final class BibliotecaCliente
{
    /**
     * @param array{id:string,titulo:string,resumen:string,artista:string,imagen:string,enlace:string} $elemento
     */
    public static function guardar(int $usuarioId, string $tipo, array $elemento): void
    {
        if (!in_array($tipo, ['cancion', 'historia'], true)) {
            throw new InvalidArgumentException('Tipo de elemento guardado inválido.');
        }

        $stmt = Database::getConexion()->prepare(
            'INSERT INTO guardados_cliente (usuario_id, tipo, clave, titulo, artista, resumen, imagen, enlace)
             VALUES (:usuario_id, :tipo, :clave, :titulo, :artista, :resumen, :imagen, :enlace)
             ON DUPLICATE KEY UPDATE fecha_guardado = CURRENT_TIMESTAMP'
        );
        $stmt->execute([
            ':usuario_id' => $usuarioId,
            ':tipo' => $tipo,
            ':clave' => $elemento['id'],
            ':titulo' => $elemento['titulo'],
            ':artista' => $elemento['artista'] !== '' ? $elemento['artista'] : null,
            ':resumen' => $elemento['resumen'],
            ':imagen' => $elemento['imagen'] !== '' ? $elemento['imagen'] : null,
            ':enlace' => $elemento['enlace']
        ]);
    }

    /**
     * @return list<array{id:int|string,tipo:string,clave:string,titulo:string,artista:?string,resumen:?string,imagen:?string,enlace:string,fecha_guardado:string}>
     */
    public static function listar(int $usuarioId, string $tipo): array
    {
        if (!in_array($tipo, ['cancion', 'historia'], true)) {
            throw new InvalidArgumentException('Tipo de elemento guardado inválido.');
        }

        $stmt = Database::getConexion()->prepare(
            'SELECT id, tipo, clave, titulo, artista, resumen, imagen, enlace, fecha_guardado
             FROM guardados_cliente
             WHERE usuario_id = :usuario_id AND tipo = :tipo
             ORDER BY fecha_guardado DESC, id DESC'
        );
        $stmt->execute([':usuario_id' => $usuarioId, ':tipo' => $tipo]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function eliminar(int $usuarioId, int $guardadoId): bool
    {
        $stmt = Database::getConexion()->prepare(
            'DELETE FROM guardados_cliente WHERE id = :id AND usuario_id = :usuario_id'
        );
        $stmt->execute([':id' => $guardadoId, ':usuario_id' => $usuarioId]);

        return $stmt->rowCount() === 1;
    }
}
