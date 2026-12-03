<?php
require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Visita.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/IntentoLogin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validar_csrf()) {
        $_SESSION['error'] = 'La solicitud expiró. Intenta iniciar sesión de nuevo.';
        header('Location: ../views/login.php');
        exit;
    }

    $ahora = time();
    $ventanaSegundos = 600;
    $maxIntentos = 5;
    $registroIntentos = $_SESSION['login_attempts'] ?? ['count' => 0, 'first_at' => $ahora];

    if (!is_array($registroIntentos) || ($ahora - (int) ($registroIntentos['first_at'] ?? 0)) > $ventanaSegundos) {
        $registroIntentos = ['count' => 0, 'first_at' => $ahora];
    }

    $emailInput = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_string($emailInput) || !is_string($password)) {
        $_SESSION['error'] = 'Los datos enviados no son válidos.';
        header('Location: ../views/login.php');
        exit;
    }

    $email = strtolower(trim($emailInput));

    if ($email === '' || $password === '') {
        $_SESSION['error'] = 'Por favor, completa todos los campos.';
        header('Location: ../views/login.php');
        exit;
    }

    $ipCliente = IntentoLogin::obtenerIpCliente();

    try {
        if ((int) ($registroIntentos['count'] ?? 0) >= $maxIntentos || IntentoLogin::estaBloqueado($ipCliente, $email)) {
            $_SESSION['error'] = 'Demasiados intentos fallidos. Espera unos minutos antes de intentarlo de nuevo.';
            header('Location: ../views/login.php');
            exit;
        }

        // Consultar el usuario por email usando la conexión segura (PDO + prepared statement)
        $usuario = Usuario::buscarPorEmail($email);

        // Verificar si existe y si la contraseña coincide con el hash
        if ($usuario && password_verify($password, $usuario['password'])) {
            Visita::registrar((int) $usuario['id'], $usuario['nombre'], $usuario['email']);
            IntentoLogin::limpiar($ipCliente, $email);
            unset($_SESSION['login_attempts']);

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
            $registroIntentos['count'] = (int) ($registroIntentos['count'] ?? 0) + 1;
            $_SESSION['login_attempts'] = $registroIntentos;
            IntentoLogin::registrarFallo($ipCliente, $email);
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
