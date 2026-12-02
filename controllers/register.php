<?php
require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/register.php');
    exit;
}

if (!validar_csrf()) {
    $_SESSION['error'] = 'La solicitud expiró. Intenta registrarte de nuevo.';
    header('Location: ../views/register.php');
    exit;
}

$nombreInput = $_POST['nombre'] ?? '';
$emailInput = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirmacion = $_POST['confirmacion'] ?? '';

$nombre = is_string($nombreInput) ? trim($nombreInput) : '';
$email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';

if ($nombre === '' || strlen($nombre) > 100) {
    $_SESSION['error'] = 'Escribe un nombre válido de hasta 100 caracteres.';
    header('Location: ../views/register.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    $_SESSION['error'] = 'Escribe un correo electrónico válido.';
    header('Location: ../views/register.php');
    exit;
}

if (!is_string($password) || !is_string($confirmacion) || strlen($password) < 8 || $password !== $confirmacion) {
    $_SESSION['error'] = 'La contraseña debe tener al menos 8 caracteres y coincidir con su confirmación.';
    header('Location: ../views/register.php');
    exit;
}

try {
    Usuario::crearCliente($nombre, $email, $password);
    $_SESSION['registro_success'] = 'Tu cuenta de cliente quedó creada. Ya puedes iniciar sesión.';
    header('Location: ../index.php');
    exit;
} catch (PDOException $e) {
    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
        $_SESSION['error'] = 'Ya existe una cuenta con ese correo electrónico.';
    } else {
        error_log('Error al registrar cliente: ' . $e->getMessage());
        $_SESSION['error'] = 'No se pudo crear la cuenta. Intenta de nuevo más tarde.';
    }

    header('Location: ../views/register.php');
    exit;
}
