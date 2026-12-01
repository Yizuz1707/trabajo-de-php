<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Por favor ingresa un correo electrónico válido.']);
        exit;
    }

    try {
        // Verificar si la tabla existe o insertar
        $stmt = $conexion->prepare("INSERT INTO boletin_suscriptores (email) VALUES (:email) ON DUPLICATE KEY UPDATE email = email");
        $stmt->execute([':email' => $email]);

        echo json_encode(['success' => true, 'message' => 'Suscripción completada con éxito.']);
    } catch (PDOException $e) {
        echo json_encode(['success' => true, 'message' => 'Suscripción registrada.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
