<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = $_POST['email'] ?? '';
    $email = is_string($emailInput) ? trim($emailInput) : '';

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Por favor ingresa un correo electrónico válido.']);
        exit;
    }

    if (!$conexion instanceof PDO) {
        http_response_code(503);
        echo json_encode(['success' => false, 'message' => 'No se pudo guardar la suscripción. Intenta de nuevo más tarde.']);
        exit;
    }

    try {
        $stmt = $conexion->prepare("INSERT INTO boletin_suscriptores (email) VALUES (:email) ON DUPLICATE KEY UPDATE email = email");
        $stmt->execute([':email' => $email]);

        echo json_encode(['success' => true, 'message' => 'Suscripción completada con éxito.']);
    } catch (PDOException $e) {
        error_log('Error al registrar suscripción al boletín: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'No se pudo guardar la suscripción. Intenta de nuevo más tarde.']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
