<?php
if (!isset($usuarios, $visitas, $totalClientes, $totalVisitas, $suscriptoresBoletin, $totalSuscriptores, $suscriptoresRecientes)) {
    http_response_code(404);
    exit;
}

$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error'], $_SESSION['success']);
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
    <title>PULSO. | Administración</title>
</head>
<body class="dashboard-page">
    <header>
        <a class="logo" href="../index.php">PULSO.</a>
        <nav class="user-nav" aria-label="Administración">
            <span>Administrador: <strong><?= htmlspecialchars($_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?></strong></span>
            <a href="../controllers/logout.php" class="btn-logout">Cerrar sesión</a>
        </nav>
    </header>

    <main class="admin-content">
        <p class="eyebrow">PANEL DE CONTROL</p>
        <h1 class="page-title">Administración</h1>
        <p class="page-intro">Gestiona las cuentas de clientes y consulta el historial de inicios de sesión.</p>

        <?php if (!empty($error)): ?>
            <div class="alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <section class="stats-grid" aria-label="Resumen">
            <article class="stat-card">
                <span>Clientes registrados</span>
                <strong><?= $totalClientes ?></strong>
            </article>
            <article class="stat-card">
                <span>Inicios de sesión registrados</span>
                <strong><?= $totalVisitas ?></strong>
            </article>
            <article class="stat-card">
                <span>Suscriptores al boletín</span>
                <strong><?= $totalSuscriptores ?></strong>
            </article>
        </section>

        <section class="admin-section" id="suscriptores">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">BOLETÍN PULSO</p>
                    <h2>Suscripciones</h2>
                </div>
                <span class="subscription-notice" role="status">
                    <?= $suscriptoresRecientes ?> nuevas en los últimos 7 días
                </span>
            </div>

            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr><th>Correo electrónico</th><th>Fecha de suscripción</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($suscriptoresBoletin as $suscriptor): ?>
                        <tr>
                            <td data-label="Correo electrónico"><?= htmlspecialchars($suscriptor['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Fecha de suscripción"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($suscriptor['fecha_suscripcion'])), ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$suscriptoresBoletin): ?>
                        <tr><td colspan="2" class="empty-state">Todavía no hay suscripciones al boletín.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($totalSuscriptores > count($suscriptoresBoletin)): ?>
                <p class="table-footnote">Se muestran las 100 suscripciones más recientes de <?= $totalSuscriptores ?>.</p>
            <?php endif; ?>
        </section>

        <section class="admin-section">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">CUENTAS</p>
                    <h2>Usuarios registrados</h2>
                </div>
                <span class="section-count"><?= count($usuarios) ?> cuentas</span>
            </div>

            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Tipo</th>
                            <th>Registro</th>
                            <th>Editar cuenta de cliente</th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td data-label="Usuario">
                                <strong><?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <small><?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?></small>
                            </td>
                            <td data-label="Tipo">
                                <span class="role-badge <?= $usuario['rol'] === 'administrador' ? 'role-admin' : '' ?>">
                                    <?= $usuario['rol'] === 'administrador' ? 'Administrador' : 'Cliente' ?>
                                </span>
                            </td>
                            <td data-label="Registro"><?= htmlspecialchars(date('d/m/Y', strtotime($usuario['fecha_registro'])), ENT_QUOTES, 'UTF-8') ?></td>
                            <?php if ($usuario['rol'] === 'cliente'): ?>
                                <td data-label="Editar cuenta">
                                    <form class="edit-user-form" action="../controllers/admin_users.php" method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="accion" value="actualizar">
                                        <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
                                        <label>
                                            <span>Nombre</span>
                                            <input type="text" name="nombre" maxlength="100" value="<?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?>" required>
                                        </label>
                                        <label>
                                            <span>Correo</span>
                                            <input type="email" name="email" maxlength="150" value="<?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?>" required>
                                        </label>
                                        <label>
                                            <span>Nueva contraseña (opcional)</span>
                                            <input type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Dejar vacía para conservarla">
                                        </label>
                                        <button class="small-button" type="submit">Guardar cambios</button>
                                    </form>
                                </td>
                                <td data-label="Eliminar">
                                    <form action="../controllers/admin_users.php" method="POST" data-confirm="¿Eliminar esta cuenta de cliente?">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
                                        <button class="small-button danger-button" type="submit">Eliminar</button>
                                    </form>
                                </td>
                            <?php else: ?>
                                <td data-label="Editar cuenta">Cuenta protegida</td>
                                <td data-label="Eliminar">No disponible</td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$usuarios): ?>
                        <tr><td colspan="5" class="empty-state">Todavía no hay cuentas registradas.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-section">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">ACTIVIDAD</p>
                    <h2>Últimos inicios de sesión</h2>
                </div>
                <span class="section-count">Últimos <?= count($visitas) ?> de <?= $totalVisitas ?></span>
            </div>

            <div class="table-wrap">
                <table class="admin-table visits-table">
                    <thead>
                        <tr><th>Usuario</th><th>Correo</th><th>Fecha y hora</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($visitas as $visita): ?>
                        <tr>
                            <td data-label="Usuario"><?= htmlspecialchars($visita['nombre_usuario'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Correo"><?= htmlspecialchars($visita['email_usuario'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Fecha y hora"><?= htmlspecialchars(date('d/m/Y H:i:s', strtotime($visita['fecha_visita'])), ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$visitas): ?>
                        <tr><td colspan="3" class="empty-state">Aún no hay inicios de sesión registrados.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
