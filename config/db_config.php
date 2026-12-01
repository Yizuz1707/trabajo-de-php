<?php

// Evitar que el archivo se ejecute directamente desde el navegador.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(403);
    exit('Acceso denegado.');
}

return [
    'host'     => getenv('DB_HOST')    ?: '127.0.0.1',
    'port'     => getenv('DB_PORT')    ?: '3306',
    'dbname'   => getenv('DB_NAME')    ?: 'sistema_login',
    'usuario'  => getenv('DB_USER')    ?: 'root',
    // DB_PASS puede ser una cadena vacía, por eso se compara con false.
    'password' => getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '',
    'charset'  => getenv('DB_CHARSET') ?: 'utf8mb4',
];
