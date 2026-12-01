<?php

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
