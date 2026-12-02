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
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error']);
unset($_SESSION['success']);
$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4efe6">
    <link rel="stylesheet" href="../assets/styles.css">
    <script src="../assets/app.js" defer></script>
    <title>PULSO. | Iniciar sesión</title>
</head>
<body class="login-page">
    <main class="login-card">
        <a class="brand-mark" href="../index.php" aria-label="PULSO, volver a la portada">PULSO.</a>
        <p class="eyebrow">REVISTA MUSICAL INDEPENDIENTE</p>
        <h2>Qué bueno verte de nuevo</h2>
        <p class="subtitle">Inicia sesión para entrar a tu cuenta de PULSO.</p>

        <?php if (!empty($error)): ?>
            <div class="alert-error" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert-success" role="status">
                <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="../controllers/login.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" required autocomplete="email">
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="password-field">
                    <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                    <button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Mostrar contraseña" aria-pressed="false">Ver</button>
                </div>
            </div>

            <button type="submit" class="btn-submit">INGRESAR</button>
        </form>

        <p class="register-prompt">¿Aún no tienes cuenta? <a href="register.php">Regístrate aquí</a></p>

    </main>
</body>
</html>
