<?php

// Bloquea el acceso directo por URL; este archivo solo debe incluirse desde PHP.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('No encontrado.');
}

if (is_file(__DIR__ . '/produccion.php')) {
    @ini_set('display_errors', '0');
    @ini_set('log_errors', '1');
}

/**
 * Indica si la petición llegó por HTTPS (directo o detrás de un proxy).
 */
function peticion_es_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
}

/**
 * Envía las cabeceras de seguridad en las respuestas PHP.
 * En Apache también están en .htaccess para cubrir archivos estáticos.
 */
function enviar_cabeceras_seguridad(): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

    // HSTS: solo se envía por HTTPS; el navegador recordará usarlo durante 30 días.
    if (peticion_es_https()) {
        header('Strict-Transport-Security: max-age=2592000');
    }

    header(
        "Content-Security-Policy: default-src 'self'; "
        . "script-src 'self'; "
        . "style-src 'self' https://fonts.googleapis.com; "
        . "font-src 'self' https://fonts.gstatic.com; "
        . "img-src 'self' data:; "
        . "connect-src 'self'; "
        . "form-action 'self'; "
        . "frame-ancestors 'self'; "
        . "base-uri 'self'; "
        . "object-src 'none'"
    );
}

/**
 * Inicia la sesión con una cookie endurecida.
 * Debe llamarse ANTES de session_start() y antes de enviar salida al navegador.
 */
function iniciar_sesion(): void
{
    enviar_cabeceras_seguridad();

    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // En local (XAMPP, http) queda en false; con SSL en el hosting queda en true.
    $https = peticion_es_https();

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
