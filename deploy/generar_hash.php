<?php

/**
 * Generador de administrador seguro para PULSO.
 *
 * Uso (desde la carpeta del proyecto, en tu PC):
 *   C:\xampp\php\php.exe deploy\generar_hash.php
 *
 * Pide nombre, correo y contraseña, y muestra un SQL listo para pegar
 * en phpMyAdmin. No se ejecuta desde el navegador ni modifica la base
 * de datos por sí solo.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

/** Lee una línea de la consola, sin espacios sobrantes. */
function leer(string $mensaje): string
{
    fwrite(STDOUT, $mensaje);
    $linea = fgets(STDIN);

    return $linea === false ? '' : trim($linea);
}

/** Escapa un texto para usarlo dentro de una cadena SQL con comillas simples. */
function escaparSql(string $texto): string
{
    return str_replace(["\\", "'"], ["\\\\", "''"], $texto);
}

fwrite(STDOUT, "=== PULSO: crear administrador seguro ===\n\n");
fwrite(STDOUT, "Este script se ejecuta solo en la consola. No lo subas al hosting.\n");
fwrite(STDOUT, "La contraseña se verá mientras la escribes: procura que nadie mire la pantalla.\n\n");

$nombre = leer('Nombre del administrador [Administrador]: ');
if ($nombre === '') {
    $nombre = 'Administrador';
}

$email = leer('Correo del administrador: ');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    fwrite(STDERR, "\nERROR: el correo no es válido.\n");
    exit(1);
}

$password = leer('Contraseña (mínimo 8 caracteres): ');
if (strlen($password) < 8) {
    fwrite(STDERR, "\nERROR: la contraseña debe tener al menos 8 caracteres.\n");
    exit(1);
}

$confirmacion = leer('Repite la contraseña: ');
if ($password !== $confirmacion) {
    fwrite(STDERR, "\nERROR: las contraseñas no coinciden.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
if ($hash === false) {
    fwrite(STDERR, "\nERROR: no se pudo generar el hash.\n");
    exit(1);
}

$sql = sprintf(
    "INSERT INTO `usuarios` (`nombre`, `email`, `password`, `rol`)\n"
    . "VALUES ('%s', '%s', '%s', 'administrador')\n"
    . "ON DUPLICATE KEY UPDATE\n"
    . "    `nombre` = VALUES(`nombre`),\n"
    . "    `password` = VALUES(`password`),\n"
    . "    `rol` = 'administrador';",
    escaparSql($nombre),
    escaparSql($email),
    escaparSql($hash)
);

fwrite(STDOUT, "\n--- Copia este SQL en phpMyAdmin (pestaña SQL) ---\n\n");
fwrite(STDOUT, $sql . "\n\n");
fwrite(STDOUT, "--- Fin ---\n\n");
fwrite(STDOUT, "También puedes guardar la contraseña en un gestor de contraseñas.\n");
