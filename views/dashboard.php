<?php
require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

try {
    $_SESSION['usuario_rol'] = Usuario::buscarRolPorId((int) $_SESSION['usuario_id']);
} catch (Throwable $e) {
    error_log('Error al verificar rol en dashboard: ' . $e->getMessage());
    http_response_code(503);
    exit('Tu cuenta no está disponible en este momento. Intenta de nuevo más tarde.');
}

if ($_SESSION['usuario_rol'] === false) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($_SESSION['usuario_rol'] === 'administrador') {
    header('Location: ../controllers/admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4efe6">
    <link rel="stylesheet" href="../assets/styles.css">
    <title>PULSO. | Mi cuenta</title>
</head>
<body class="dashboard-page">
    <header>
        <a class="logo" href="../index.php">PULSO.</a>
        <nav class="user-nav" aria-label="Cuenta de usuario">
            <span>Hola, <strong><?= htmlspecialchars($_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?></strong></span>
            <a href="../controllers/logout.php" class="btn-logout">Cerrar sesión</a>
        </nav>
    </header>

    <main>
        <section class="welcome-card">
            <p class="eyebrow">PULSO. / MI CUENTA</p>
            <h1>¡Qué bueno verte, <?= htmlspecialchars($_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?>!</h1>
            <p>Tu espacio para seguir explorando historias, escenas y sonidos que se mueven lejos del centro.</p>
            <div class="badge">
                Usuario activo: <?= htmlspecialchars($_SESSION['usuario_email'], ENT_QUOTES, 'UTF-8') ?>
                (ID: <?= htmlspecialchars((string) $_SESSION['usuario_id'], ENT_QUOTES, 'UTF-8') ?>)
            </div>
        </section>
    </main>
</body>
</html>
