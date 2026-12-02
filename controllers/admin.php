<?php
require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Visita.php';
require_once __DIR__ . '/../models/SuscriptorBoletin.php';

try {
    exigir_administrador();

    $usuarios = Usuario::listarTodos();
    $visitas = Visita::listarRecientes();
    $totalClientes = Usuario::contarClientes();
    $totalVisitas = Visita::contarTodas();
    $suscriptoresBoletin = SuscriptorBoletin::listarRecientes();
    $totalSuscriptores = SuscriptorBoletin::contarTodos();
    $suscriptoresRecientes = SuscriptorBoletin::contarRecientes();
} catch (Throwable $e) {
    error_log('Error al cargar el panel de administración: ' . $e->getMessage());
    http_response_code(503);
    exit('El panel de administración no está disponible en este momento. Intenta de nuevo más tarde.');
}

require __DIR__ . '/../views/admin.php';
