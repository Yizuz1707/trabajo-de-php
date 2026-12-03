<?php

// Bloquea el acceso directo por URL; este archivo solo debe incluirse desde PHP.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('No encontrado.');
}

final class PreferenciasCliente
{
    /**
     * @return array{artista:list<string>,genero:list<string>}
     */
    public static function listar(int $usuarioId): array
    {
        $stmt = Database::getConexion()->prepare(
            'SELECT tipo, valor FROM preferencias_cliente WHERE usuario_id = :usuario_id ORDER BY tipo, valor'
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        $preferencias = ['artista' => [], 'genero' => []];

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $preferencia) {
            $tipo = (string) $preferencia['tipo'];
            if (isset($preferencias[$tipo])) {
                $preferencias[$tipo][] = (string) $preferencia['valor'];
            }
        }

        return $preferencias;
    }

    /**
     * @param list<string> $artistas
     * @param list<string> $generos
     */
    public static function guardar(int $usuarioId, array $artistas, array $generos): void
    {
        $conexion = Database::getConexion();
        $conexion->beginTransaction();

        try {
            $delete = $conexion->prepare('DELETE FROM preferencias_cliente WHERE usuario_id = :usuario_id');
            $delete->execute([':usuario_id' => $usuarioId]);
            $insert = $conexion->prepare(
                'INSERT INTO preferencias_cliente (usuario_id, tipo, valor) VALUES (:usuario_id, :tipo, :valor)'
            );

            foreach ($artistas as $artista) {
                $insert->execute([':usuario_id' => $usuarioId, ':tipo' => 'artista', ':valor' => $artista]);
            }
            foreach ($generos as $genero) {
                $insert->execute([':usuario_id' => $usuarioId, ':tipo' => 'genero', ':valor' => $genero]);
            }

            $conexion->commit();
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            throw $e;
        }
    }
}
