<?php
session_start();
require_once __DIR__ . '/../config/seguridad.php';
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Visita.php';
require_once __DIR__ . '/../models/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validar_csrf()) {
        $_SESSION['error'] = 'La solicitud expiró. Intenta iniciar sesión de nuevo.';
        header('Location: ../views/login.php');
        exit;
    }

    $emailInput = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_string($emailInput) || !is_string($password)) {
        $_SESSION['error'] = 'Los datos enviados no son válidos.';
        header('Location: ../views/login.php');
        exit;
    }

    $email = trim($emailInput);

    if ($email === '' || $password === '') {
        $_SESSION['error'] = 'Por favor, completa todos los campos.';
        header('Location: ../views/login.php');
        exit;
    }

    try {
        // Consultar el usuario por email usando la conexión segura (PDO + prepared statement)
        $usuario = Usuario::buscarPorEmail($email);

        // Verificar si existe y si la contraseña coincide con el hash
        if ($usuario && password_verify($password, $usuario['password'])) {
            Visita::registrar((int) $usuario['id'], $usuario['nombre'], $usuario['email']);

            // Regenerar ID de sesión para prevenir Session Fixation
            session_regenerate_id(true);

            // Guardar datos en la sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_rol'] = $usuario['rol'];

            header('Location: ' . ($usuario['rol'] === 'administrador'
                ? 'admin.php'
                : '../index.php'));
            exit;
        } else {
            $_SESSION['error'] = 'Credenciales incorrectas. Verifica tu correo y contraseña.';
            header('Location: ../views/login.php');
            exit;
        }
    } catch (Throwable $e) {
        // No exponemos el mensaje real: puede contener detalles de la BD.
        error_log('Error en login: ' . $e->getMessage());
        $_SESSION['error'] = 'Ocurrió un error en el servidor. Intenta de nuevo más tarde.';
        header('Location: ../views/login.php');
        exit;
    }
} else {
    // Si entran por método distinto a POST
    header('Location: ../views/login.php');
    exit;
}
