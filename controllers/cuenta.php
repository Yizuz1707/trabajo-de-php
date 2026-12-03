<?php
require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/CatalogoRevista.php';
require_once __DIR__ . '/../models/PreferenciasCliente.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../views/login.php');
    exit;
}

try {
    $rol = Usuario::buscarRolPorId((int) $_SESSION['usuario_id']);
} catch (Throwable $e) {
    error_log('Error al verificar el rol para actualizar la cuenta: ' . $e->getMessage());
    http_response_code(503);
    exit('No se pudo actualizar la cuenta. Intenta de nuevo más tarde.');
}

if ($rol === false) {
    $_SESSION = [];
    session_destroy();
    header('Location: ../views/login.php');
    exit;
}

if ($rol !== 'cliente') {
    http_response_code(403);
    exit('Esta acción solo está disponible para cuentas de cliente.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/dashboard.php');
    exit;
}

if (!validar_csrf()) {
    $_SESSION['cuenta_error'] = 'La solicitud expiró. Recarga la página e inténtalo otra vez.';
    header('Location: ../views/dashboard.php');
    exit;
}

$usuarioId = (int) $_SESSION['usuario_id'];
$accionInput = $_POST['accion'] ?? '';
$accion = is_string($accionInput) ? $accionInput : '';

try {
    if ($accion === 'actualizar_perfil') {
        $nombreInput = $_POST['nombre'] ?? '';
        $emailInput = $_POST['email'] ?? '';
        $nombre = is_string($nombreInput) ? trim($nombreInput) : '';
        $email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';

        if ($nombre === '' || strlen($nombre) > 100) {
            $_SESSION['cuenta_error'] = 'El nombre debe tener entre 1 y 100 caracteres.';
        } elseif ($email === '' || strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['cuenta_error'] = 'Escribe un correo electrónico válido de máximo 150 caracteres.';
        } elseif (!Usuario::actualizarCliente($usuarioId, $nombre, $email, null)) {
            $_SESSION['cuenta_error'] = 'No se encontró la cuenta de cliente para actualizar.';
        } else {
            $_SESSION['usuario_nombre'] = $nombre;
            $_SESSION['usuario_email'] = $email;
            $_SESSION['cuenta_mensaje'] = 'Tu perfil se actualizó correctamente.';
        }
    } elseif ($accion === 'guardar_preferencias') {
        $disponibles = CatalogoRevista::preferenciasDisponibles();
        $artistasInput = $_POST['artistas'] ?? [];
        $generosInput = $_POST['generos'] ?? [];

        if (!is_array($artistasInput) || !is_array($generosInput)) {
            $_SESSION['cuenta_error'] = 'Las preferencias enviadas no son válidas.';
        } else {
            $artistas = array_values(array_unique(array_filter(
                $artistasInput,
                static fn ($value): bool => is_string($value) && in_array($value, $disponibles['artistas'], true)
            )));
            $generos = array_values(array_unique(array_filter(
                $generosInput,
                static fn ($value): bool => is_string($value) && in_array($value, $disponibles['generos'], true)
            )));

            PreferenciasCliente::guardar($usuarioId, $artistas, $generos);
            $_SESSION['cuenta_mensaje'] = 'Tus gustos musicales quedaron guardados.';
        }
    } else {
        $_SESSION['cuenta_error'] = 'La acción solicitada no es válida.';
    }
} catch (PDOException $e) {
    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
        $_SESSION['cuenta_error'] = 'Ese correo ya está asociado a otra cuenta.';
    } else {
        error_log('Error al actualizar la cuenta del cliente: ' . $e->getMessage());
        $_SESSION['cuenta_error'] = 'No se pudo guardar el cambio. Intenta de nuevo más tarde.';
    }
} catch (Throwable $e) {
    error_log('Error inesperado en la cuenta del cliente: ' . $e->getMessage());
    $_SESSION['cuenta_error'] = 'No se pudo guardar el cambio. Intenta de nuevo más tarde.';
}

header('Location: ../views/dashboard.php');
exit;
