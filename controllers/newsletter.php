<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
require_once __DIR__ . '/../config/conexion.php';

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
    $stmt = $pdo->prepare('INSERT INTO boletin_suscriptores (email) VALUES (:email) ON DUPLICATE KEY UPDATE email = email');
    $stmt->execute([':email' => $email]);

    echo json_encode(['success' => true, 'message' => '¡Gracias por entrar en frecuencia! Tu suscripción quedó registrada.']);
} catch (RuntimeException $e) {
    http_response_code(503);
    echo json_encode(['success' => false, 'message' => 'No se pudo guardar la suscripción. Intenta de nuevo más tarde.']);
} catch (Throwable $e) {
    error_log('Error al registrar suscripción al boletín: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'No se pudo guardar la suscripción. Intenta de nuevo más tarde.']);
}
