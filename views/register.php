<?php
require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();

if (isset($_SESSION['usuario_id'])) {
    header('Location: ' . (($_SESSION['usuario_rol'] ?? '') === 'administrador'
        ? '../controllers/admin.php'
        : 'dashboard.php'));
    exit;
}

$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4efe6">
    <link rel="stylesheet" href="../assets/styles.css">
    <title>PULSO. | Crear cuenta</title>
</head>
<body class="login-page">
    <main class="login-card">
        <a class="brand-mark" href="../index.php" aria-label="PULSO, volver a la portada">PULSO.</a>
        <p class="eyebrow">REVISTA MUSICAL INDEPENDIENTE</p>
        <h2>Únete a la comunidad</h2>
        <p class="subtitle">Crea tu cuenta de lector para continuar.</p>

        <?php if (!empty($error)): ?>
            <div class="alert-error" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="../controllers/register.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" maxlength="100" required autocomplete="name">
            </div>
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" maxlength="150" required autocomplete="email">
            </div>
            <div class="form-group">
                <label for="password">Contraseña (mínimo 8 caracteres)</label>
                <input type="password" id="password" name="password" minlength="8" required autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="confirmacion">Confirma tu contraseña</label>
                <input type="password" id="confirmacion" name="confirmacion" minlength="8" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn-submit">CREAR CUENTA</button>
        </form>

        <p class="register-prompt"><a href="login.php">Volver a iniciar sesión</a></p>
    </main>
</body>
</html>
