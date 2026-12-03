<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/IntentoBoletin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

if (!validar_csrf()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'La solicitud expiró. Recarga la página e inténtalo de nuevo.']);
    exit;
}

$aceptaTerminos = $_POST['acepta_terminos'] ?? '';
if ($aceptaTerminos !== '1') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Debes aceptar el aviso de privacidad para suscribirte.']);
    exit;
}

$emailInput = $_POST['email'] ?? '';
$email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';

if ($email === '' || strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Por favor ingresa un correo electrónico válido (máximo 150 caracteres).']);
    exit;
}

try {
    $pdo = Database::getConexion();
    $ipCliente = IntentoBoletin::obtenerIpCliente();

    // Espera corta en la misma sesión (evita dobles clics y envíos seguidos).
    $espera = IntentoBoletin::esperaSesion();
    if ($espera > 0) {
        header('Retry-After: ' . $espera);
        http_response_code(429);
        echo json_encode(['success' => false, 'message' => 'Espera unos segundos antes de volver a enviar el formulario.']);
        exit;
    }

    // Límite por IP: frena el spam de suscripciones falsas.
    if (IntentoBoletin::estaLimitado($ipCliente)) {
        header('Retry-After: 3600');
        http_response_code(429);
        echo json_encode(['success' => false, 'message' => 'Se alcanzó el límite de suscripciones desde esta conexión. Intenta más tarde.']);
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO boletin_suscriptores (email) VALUES (:email) ON DUPLICATE KEY UPDATE email = email');
    $stmt->execute([':email' => $email]);

    IntentoBoletin::registrarExito($ipCliente);

    echo json_encode(['success' => true, 'message' => '¡Gracias por entrar en frecuencia! Tu suscripción quedó registrada.']);
} catch (RuntimeException $e) {
    http_response_code(503);
    echo json_encode(['success' => false, 'message' => 'No se pudo guardar la suscripción. Intenta de nuevo más tarde.']);
} catch (Throwable $e) {
    error_log('Error al registrar suscripción al boletín: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'No se pudo guardar la suscripción. Intenta de nuevo más tarde.']);
}
