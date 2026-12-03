<?php
require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/CatalogoRevista.php';
require_once __DIR__ . '/../models/BibliotecaCliente.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../views/login.php');
    exit;
}

try {
    $rol = Usuario::buscarRolPorId((int) $_SESSION['usuario_id']);
} catch (Throwable $e) {
    error_log('Error al verificar el rol para guardar contenido: ' . $e->getMessage());
    http_response_code(503);
    exit('No se pudo guardar el contenido. Intenta de nuevo más tarde.');
}

if ($rol === false) {
    $_SESSION = [];
    session_destroy();
    header('Location: ../views/login.php');
    exit;
}

if ($rol !== 'cliente') {
    http_response_code(403);
    exit('Esta acción solo está disponible para cuentas de cliente.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/dashboard.php');
    exit;
}

$destinos = [
    'dashboard' => '../views/dashboard.php',
    'escucha' => '../index.php?pagina=escucha#recomendaciones',
    'historias' => '../index.php?pagina=historias#historias'
];
$destinoInput = $_POST['volver_a'] ?? 'dashboard';
$destino = is_string($destinoInput) && isset($destinos[$destinoInput])
    ? $destinos[$destinoInput]
    : $destinos['dashboard'];

if (!validar_csrf()) {
    $_SESSION['cuenta_error'] = 'La solicitud expiró. Recarga la página e inténtalo otra vez.';
    header('Location: ' . $destino);
    exit;
}

$accionInput = $_POST['accion'] ?? '';
$accion = is_string($accionInput) ? $accionInput : '';
$usuarioId = (int) $_SESSION['usuario_id'];

try {
    if ($accion === 'guardar') {
        $tipoInput = $_POST['tipo'] ?? '';
        $claveInput = $_POST['clave'] ?? '';
        $tipo = is_string($tipoInput) ? $tipoInput : '';
        $clave = is_string($claveInput) ? $claveInput : '';
        $elemento = null;

        if ($tipo === 'cancion') {
            $elemento = CatalogoRevista::buscarCancion($clave);
        } elseif ($tipo === 'historia') {
            $elemento = CatalogoRevista::buscarArticulo($clave, Database::getConexion());
        }

        if ($elemento === null) {
            $_SESSION['cuenta_error'] = 'No encontramos ese contenido para guardarlo.';
        } else {
            BibliotecaCliente::guardar($usuarioId, $tipo, $elemento);
            $_SESSION['cuenta_mensaje'] = $tipo === 'cancion'
                ? 'La canción se guardó en tus favoritos.'
                : 'La historia se guardó para leer después.';
        }
    } elseif ($accion === 'eliminar') {
        $idInput = $_POST['id'] ?? '';
        $id = is_string($idInput) ? filter_var($idInput, FILTER_VALIDATE_INT) : false;
        if (!$id || $id < 1 || !BibliotecaCliente::eliminar($usuarioId, $id)) {
            $_SESSION['cuenta_error'] = 'No se encontró ese elemento en tus guardados.';
        } else {
            $_SESSION['cuenta_mensaje'] = 'Se quitó el elemento de tus guardados.';
        }
    } else {
        $_SESSION['cuenta_error'] = 'La acción solicitada no es válida.';
    }
} catch (Throwable $e) {
    error_log('Error al actualizar la biblioteca del cliente: ' . $e->getMessage());
    $_SESSION['cuenta_error'] = 'No se pudo guardar el cambio. Intenta de nuevo más tarde.';
}

header('Location: ' . $destino);
exit;
