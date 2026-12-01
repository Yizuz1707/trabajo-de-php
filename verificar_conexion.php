<?php


require_once __DIR__ . '/config/conexion.php';

header('Content-Type: text/plain; charset=utf-8');

if (Database::probarConexion()) {
    echo "OK: la conexión a la base de datos funciona correctamente.\n";
    $cfg = require __DIR__ . '/config/db_config.php';
    echo "Servidor: {$cfg['host']}:{$cfg['port']}\n";
    echo "Base de datos: {$cfg['dbname']}\n";
    echo "Usuario: {$cfg['usuario']}\n";
} else {
    echo "ERROR: no se pudo conectar.\n";
    echo "Revisa que MySQL esté activo en XAMPP y que la base de datos exista.\n";
    echo "Detalles en el log de errores de PHP/Apache.\n";
}
