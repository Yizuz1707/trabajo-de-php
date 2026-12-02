<?php
require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';

try {
    exigir_administrador();
} catch (Throwable $e) {
    error_log('Error de conexión al verificar administrador: ' . $e->getMessage());
    http_response_code(503);
    exit('El servicio no está disponible en este momento. Intenta de nuevo más tarde.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

if (!validar_csrf()) {
    $_SESSION['error'] = 'La solicitud expiró. Vuelve a cargar el panel e inténtalo otra vez.';
    header('Location: admin.php');
    exit;
}

$accionInput = $_POST['accion'] ?? '';
$idInput = $_POST['id'] ?? '';
$accion = is_string($accionInput) ? $accionInput : '';
$id = is_string($idInput) ? filter_var($idInput, FILTER_VALIDATE_INT) : false;

if (!$id || $id < 1) {
    $_SESSION['error'] = 'No se encontró la cuenta seleccionada.';
    header('Location: admin.php');
    exit;
}

try {
    if ($accion === 'actualizar') {
        $nombreInput = $_POST['nombre'] ?? '';
        $emailInput = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $nombre = is_string($nombreInput) ? trim($nombreInput) : '';
        $email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';

        if ($nombre === '' || strlen($nombre) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $_SESSION['error'] = 'Revisa el nombre y el correo electrónico.';
        } elseif (!is_string($password) || ($password !== '' && strlen($password) < 8)) {
            $_SESSION['error'] = 'La contraseña nueva debe tener al menos 8 caracteres.';
        } elseif (Usuario::actualizarCliente($id, $nombre, $email, $password === '' ? null : $password)) {
            $_SESSION['success'] = 'La cuenta del cliente se actualizó correctamente.';
        } else {
            $_SESSION['error'] = 'No se pudo actualizar: solo se pueden editar cuentas de cliente existentes.';
        }
    } elseif ($accion === 'eliminar') {
        if (Usuario::eliminarCliente($id)) {
            $_SESSION['success'] = 'La cuenta del cliente se eliminó.';
        } else {
            $_SESSION['error'] = 'No se pudo eliminar: solo se pueden eliminar cuentas de cliente.';
        }
    } else {
        $_SESSION['error'] = 'La acción solicitada no es válida.';
    }
} catch (PDOException $e) {
    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
        $_SESSION['error'] = 'Ese correo ya está asociado a otra cuenta.';
    } else {
        error_log('Error al administrar cliente: ' . $e->getMessage());
        $_SESSION['error'] = 'No se pudo completar el cambio. Intenta de nuevo más tarde.';
    }
} catch (Throwable $e) {
    error_log('Error inesperado al administrar cliente: ' . $e->getMessage());
    $_SESSION['error'] = 'No se pudo completar el cambio. Intenta de nuevo más tarde.';
}

header('Location: admin.php');
exit;
