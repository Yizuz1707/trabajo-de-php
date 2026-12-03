<?php
require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/SuscriptorBoletin.php';
require_once __DIR__ . '/../models/PreferenciasCliente.php';
require_once __DIR__ . '/../models/BibliotecaCliente.php';
require_once __DIR__ . '/../models/ActividadCliente.php';
require_once __DIR__ . '/../models/CatalogoRevista.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

try {
    $usuarioId = (int) $_SESSION['usuario_id'];
    $rolActual = Usuario::buscarRolPorId($usuarioId);
} catch (Throwable $e) {
    error_log('Error al verificar el rol del cliente: ' . $e->getMessage());
    http_response_code(503);
    exit('Tu cuenta no está disponible en este momento. Intenta de nuevo más tarde.');
}

if ($rolActual === false) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($rolActual === 'administrador') {
    header('Location: ../controllers/admin.php');
    exit;
}

try {
    $usuario = Usuario::buscarClientePorId($usuarioId);
} catch (Throwable $e) {
    error_log('Error al cargar el perfil del cliente: ' . $e->getMessage());
    http_response_code(503);
    exit('Tu cuenta no está disponible en este momento. Intenta de nuevo más tarde.');
}

if ($usuario === false) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

$_SESSION['usuario_rol'] = 'cliente';
$_SESSION['usuario_nombre'] = $usuario['nombre'];
$_SESSION['usuario_email'] = $usuario['email'];

try {
    $preferenciasCliente = PreferenciasCliente::listar($usuarioId);
    $cancionesGuardadas = BibliotecaCliente::listar($usuarioId, 'cancion');
    $historiasGuardadas = BibliotecaCliente::listar($usuarioId, 'historia');
    $actividadReciente = ActividadCliente::listarRecientes($usuarioId);
    $estaSuscrito = SuscriptorBoletin::estaSuscrito($usuario['email']);
} catch (Throwable $e) {
    error_log('Error al cargar los datos personales del cliente: ' . $e->getMessage());
    http_response_code(503);
    exit('No se pudo cargar tu cuenta. Intenta de nuevo más tarde.');
}

$csrfToken = csrf_token();
$mensajeCuenta = $_SESSION['cuenta_mensaje'] ?? null;
$errorCuenta = $_SESSION['cuenta_error'] ?? null;
unset($_SESSION['cuenta_mensaje'], $_SESSION['cuenta_error']);

$opcionesPreferencias = CatalogoRevista::preferenciasDisponibles();
$todasLasCanciones = CatalogoRevista::canciones();
$cancionesRecomendadas = array_filter(
    $todasLasCanciones,
    static function (array $cancion) use ($preferenciasCliente): bool {
        if (!$preferenciasCliente['artista'] && !$preferenciasCliente['genero']) {
            return true;
        }

        foreach ($preferenciasCliente['artista'] as $artista) {
            if (str_contains($cancion['artista'], $artista)) {
                return true;
            }
        }

        return in_array($cancion['genero'], $preferenciasCliente['genero'], true);
    }
);

if (!$cancionesRecomendadas) {
    $cancionesRecomendadas = $todasLasCanciones;
}
$cancionesRecomendadas = array_slice($cancionesRecomendadas, 0, 3, true);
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
            <a href="../index.php?pagina=escucha">Explorar música</a>
            <a href="../controllers/logout.php" class="btn-logout">Cerrar sesión</a>
        </nav>
    </header>

    <main class="account-content">
        <section class="welcome-card">
            <p class="eyebrow">PULSO. / MI CUENTA</p>
            <h1>¡Qué bueno verte, <?= htmlspecialchars($_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?>!</h1>
            <p>Tu espacio para seguir explorando historias, escenas y sonidos que se mueven lejos del centro.</p>
        </section>

        <?php if (is_string($mensajeCuenta) && $mensajeCuenta !== ''): ?>
            <div class="alert-success account-notice" role="status"><?= htmlspecialchars($mensajeCuenta, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if (is_string($errorCuenta) && $errorCuenta !== ''): ?>
            <div class="alert-error account-notice" role="alert"><?= htmlspecialchars($errorCuenta, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="account-grid">
            <section class="account-section">
                <p class="eyebrow">TUS DATOS</p>
                <h2>Editar perfil</h2>
                <form action="../controllers/cuenta.php" method="POST" class="account-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="accion" value="actualizar_perfil">
                    <label for="accountName">Nombre</label>
                    <input id="accountName" name="nombre" type="text" maxlength="100" value="<?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?>" autocomplete="name" required>
                    <label for="accountEmail">Correo electrónico</label>
                    <input id="accountEmail" name="email" type="email" maxlength="150" value="<?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?>" autocomplete="email" required>
                    <button class="small-button" type="submit">Guardar perfil</button>
                </form>
            </section>

            <section class="account-section newsletter-status">
                <p class="eyebrow">BOLETÍN PULSO</p>
                <h2>Tu suscripción</h2>
                <?php if ($estaSuscrito): ?>
                    <p class="subscription-state"><span aria-hidden="true">●</span> Suscripción activa</p>
                    <p>Recibirás las novedades en el correo asociado a tu suscripción.</p>
                <?php else: ?>
                    <p>Aún no hay una suscripción asociada al correo de tu cuenta.</p>
                    <a class="account-action-link" href="../index.php?pagina=suscribete#newsletter">Suscribirme al boletín →</a>
                <?php endif; ?>
            </section>
        </div>

        <section class="account-section account-preferences">
            <p class="eyebrow">PERSONALIZA TU ESPACIO</p>
            <h2>¿Qué te gusta escuchar?</h2>
            <p>Elige artistas y sonidos para recibir recomendaciones más cercanas a tus gustos.</p>
            <form action="../controllers/cuenta.php" method="POST" class="preferences-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="accion" value="guardar_preferencias">
                <fieldset>
                    <legend>Artistas</legend>
                    <div class="preference-options">
                        <?php foreach ($opcionesPreferencias['artistas'] as $artista): ?>
                            <label class="preference-option">
                                <input type="checkbox" name="artistas[]" value="<?= htmlspecialchars($artista, ENT_QUOTES, 'UTF-8') ?>"<?= in_array($artista, $preferenciasCliente['artista'], true) ? ' checked' : '' ?>>
                                <span><?= htmlspecialchars($artista, ENT_QUOTES, 'UTF-8') ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <fieldset>
                    <legend>Géneros</legend>
                    <div class="preference-options">
                        <?php foreach ($opcionesPreferencias['generos'] as $genero): ?>
                            <label class="preference-option">
                                <input type="checkbox" name="generos[]" value="<?= htmlspecialchars($genero, ENT_QUOTES, 'UTF-8') ?>"<?= in_array($genero, $preferenciasCliente['genero'], true) ? ' checked' : '' ?>>
                                <span><?= htmlspecialchars($genero, ENT_QUOTES, 'UTF-8') ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <button class="small-button" type="submit">Guardar mis gustos</button>
            </form>
        </section>

        <section class="account-section">
            <div class="account-section-heading">
                <div>
                    <p class="eyebrow">PARA TI</p>
                    <h2>Recomendaciones musicales</h2>
                </div>
                <a class="account-action-link" href="../index.php?pagina=escucha">Ver toda la selección →</a>
            </div>
            <div class="account-recommendations">
                <?php foreach ($cancionesRecomendadas as $cancion): ?>
                    <article class="account-recommendation">
                        <img src="../<?= htmlspecialchars($cancion['imagen'], ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy">
                        <div>
                            <span><?= htmlspecialchars($cancion['genero'], ENT_QUOTES, 'UTF-8') ?></span>
                            <h3><?= htmlspecialchars($cancion['cancion'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($cancion['artista'], ENT_QUOTES, 'UTF-8') ?></p>
                            <a href="https://music.youtube.com/search?q=<?= rawurlencode($cancion['busqueda']) ?>" target="_blank" rel="noopener noreferrer">Escuchar ↗</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="account-grid">
            <section class="account-section">
                <p class="eyebrow">TU COLECCIÓN</p>
                <h2>Canciones favoritas</h2>
                <?php if ($cancionesGuardadas): ?>
                    <ul class="saved-list">
                        <?php foreach ($cancionesGuardadas as $guardado): ?>
                            <li>
                                <div>
                                    <a href="<?= htmlspecialchars($guardado['enlace'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($guardado['titulo'], ENT_QUOTES, 'UTF-8') ?></a>
                                    <span><?= htmlspecialchars((string) $guardado['artista'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <form action="../controllers/guardados.php" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?= (int) $guardado['id'] ?>">
                                    <input type="hidden" name="volver_a" value="dashboard">
                                    <button class="remove-saved" type="submit" aria-label="Quitar <?= htmlspecialchars($guardado['titulo'], ENT_QUOTES, 'UTF-8') ?> de favoritos">Quitar</button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="empty-account-state">Aún no guardas canciones. Encuentra una en <a href="../index.php?pagina=escucha">Escucha</a>.</p>
                <?php endif; ?>
            </section>

            <section class="account-section">
                <p class="eyebrow">PARA LEER DESPUÉS</p>
                <h2>Historias guardadas</h2>
                <?php if ($historiasGuardadas): ?>
                    <ul class="saved-list">
                        <?php foreach ($historiasGuardadas as $guardado): ?>
                            <li>
                                <div>
                                    <a href="../<?= htmlspecialchars($guardado['enlace'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($guardado['titulo'], ENT_QUOTES, 'UTF-8') ?></a>
                                    <span><?= htmlspecialchars(mb_strimwidth((string) $guardado['resumen'], 0, 115, '…', 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <form action="../controllers/guardados.php" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?= (int) $guardado['id'] ?>">
                                    <input type="hidden" name="volver_a" value="dashboard">
                                    <button class="remove-saved" type="submit" aria-label="Quitar <?= htmlspecialchars($guardado['titulo'], ENT_QUOTES, 'UTF-8') ?> de historias guardadas">Quitar</button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="empty-account-state">Aún no guardas historias. Explora la sección de <a href="../index.php?pagina=historias">Historias</a>.</p>
                <?php endif; ?>
            </section>
        </div>

        <section class="account-section">
            <p class="eyebrow">TU RECORRIDO</p>
            <h2>Actividad reciente</h2>
            <?php if ($actividadReciente): ?>
                <ul class="activity-list">
                    <?php foreach ($actividadReciente as $actividad): ?>
                        <li>
                            <span><?= htmlspecialchars($actividad['seccion'], ENT_QUOTES, 'UTF-8') ?></span>
                            <strong><?= htmlspecialchars($actividad['titulo'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <time datetime="<?= htmlspecialchars($actividad['fecha_actividad'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($actividad['fecha_actividad'])), ENT_QUOTES, 'UTF-8') ?></time>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="empty-account-state">Tu actividad en la revista aparecerá aquí cuando explores las secciones.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
