<?php

// Bloquea el acceso directo por URL; este archivo solo debe incluirse desde PHP.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('No encontrado.');
}

final class Usuario
{
    /**
     * @return array{id:int|string,nombre:string,email:string,password:string,rol:string}|false
     */
    public static function buscarPorEmail(string $email): array|false
    {
        $email = strtolower(trim($email));
        $stmt = Database::getConexion()->prepare(
            'SELECT id, nombre, email, password, rol FROM usuarios WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }

    public static function buscarRolPorId(int $id): string|false
    {
        $stmt = Database::getConexion()->prepare('SELECT rol FROM usuarios WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $rol = $stmt->fetchColumn();

        return is_string($rol) ? $rol : false;
    }

    /**
     * @return array{id:int|string,nombre:string,email:string,rol:string}|false
     */
    public static function buscarClientePorId(int $id): array|false
    {
        $stmt = Database::getConexion()->prepare(
            "SELECT id, nombre, email, rol FROM usuarios WHERE id = :id AND rol = 'cliente' LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        $usuario = $stmt->fetch();

        return is_array($usuario) ? $usuario : false;
    }

    public static function crearCliente(string $nombre, string $email, string $password): void
    {
        $email = strtolower(trim($email));
        $stmt = Database::getConexion()->prepare(
            'INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nombre, :email, :password, :rol)'
        );
        $stmt->execute([
            ':nombre' => $nombre,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':rol' => 'cliente',
        ]);
    }

    /**
     * @return list<array{id:int|string,nombre:string,email:string,rol:string,fecha_registro:string}>
     */
    public static function listarTodos(): array
    {
        $stmt = Database::getConexion()->query(
            'SELECT id, nombre, email, rol, fecha_registro FROM usuarios ORDER BY fecha_registro DESC, id DESC'
        );

        return $stmt->fetchAll();
    }

    public static function contarClientes(): int
    {
        return (int) Database::getConexion()
            ->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'cliente'")
            ->fetchColumn();
    }

    public static function actualizarCliente(int $id, string $nombre, string $email, ?string $password): bool
    {
        $email = strtolower(trim($email));
        if ($password !== null) {
            $stmt = Database::getConexion()->prepare(
                "UPDATE usuarios SET nombre = :nombre, email = :email, password = :password WHERE id = :id AND rol = 'cliente'"
            );
            $stmt->execute([
                ':nombre' => $nombre,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':id' => $id,
            ]);
        } else {
            $stmt = Database::getConexion()->prepare(
                "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id AND rol = 'cliente'"
            );
            $stmt->execute([
                ':nombre' => $nombre,
                ':email' => $email,
                ':id' => $id,
            ]);
        }

        if ($stmt->rowCount() > 0) {
            return true;
        }

        $check = Database::getConexion()->prepare(
            "SELECT 1 FROM usuarios WHERE id = :id AND rol = 'cliente'"
        );
        $check->execute([':id' => $id]);

        return (bool) $check->fetchColumn();
    }

    public static function eliminarCliente(int $id): bool
    {
        $stmt = Database::getConexion()->prepare(
            "DELETE FROM usuarios WHERE id = :id AND rol = 'cliente'"
        );
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() === 1;
    }
}
