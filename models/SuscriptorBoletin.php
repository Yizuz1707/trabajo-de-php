<?php

final class SuscriptorBoletin
{
    public static function contarTodos(): int
    {
        return (int) Database::getConexion()
            ->query('SELECT COUNT(*) FROM boletin_suscriptores')
            ->fetchColumn();
    }

    public static function contarRecientes(): int
    {
        return (int) Database::getConexion()
            ->query(
                'SELECT COUNT(*) FROM boletin_suscriptores
                 WHERE fecha_suscripcion >= DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 7 DAY)'
            )
            ->fetchColumn();
    }

    /**
     * @return list<array{id:int|string,email:string,fecha_suscripcion:string}>
     */
    public static function listarRecientes(): array
    {
        $stmt = Database::getConexion()->query(
            'SELECT id, email, fecha_suscripcion
             FROM boletin_suscriptores
             ORDER BY fecha_suscripcion DESC, id DESC
             LIMIT 100'
        );

        return $stmt->fetchAll();
    }
}
