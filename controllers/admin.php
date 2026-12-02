<?php
session_start();
require_once __DIR__ . '/../config/seguridad.php';
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Visita.php';
require_once __DIR__ . '/../models/SuscriptorBoletin.php';

exigir_administrador();

$usuarios = Usuario::listarTodos();
$visitas = Visita::listarRecientes();
$totalClientes = Usuario::contarClientes();
$totalVisitas = Visita::contarTodas();
$suscriptoresBoletin = SuscriptorBoletin::listarRecientes();
$totalSuscriptores = SuscriptorBoletin::contarTodos();
$suscriptoresRecientes = SuscriptorBoletin::contarRecientes();

require __DIR__ . '/../views/admin.php';
