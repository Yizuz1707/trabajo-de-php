<?php

if (is_file(__DIR__ . '/produccion.php')) {
    @ini_set('display_errors', '0');
    @ini_set('log_errors', '1');
}

/**
 * Inicia la sesión con una cookie endurecida.
 * Debe llamarse ANTES de session_start() y antes de enviar salida al navegador.
 */
function iniciar_sesion(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // En local (XAMPP, http) queda en false; con SSL en el hosting queda en true.
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $https,
        'httponly' => true,  // JavaScript no puede leer la cookie
        'samesite' => 'Lax', // mitiga CSRF
    ]);

    session_start();
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validar_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? null;

    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function exigir_administrador(): void
{
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ../views/login.php');
        exit;
    }

    $rolActual = Usuario::buscarRolPorId((int) $_SESSION['usuario_id']);

    if ($rolActual === false) {
        $_SESSION = [];
        session_destroy();
        header('Location: ../views/login.php');
        exit;
    }

    if ($rolActual !== 'administrador') {
        http_response_code(403);
        exit('Acceso restringido al administrador.');
    }

    $_SESSION['usuario_rol'] = $rolActual;
}
