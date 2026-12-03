<?php
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    header('Location: ../index.php');
    exit;
}

require_once __DIR__ . '/../config/seguridad.php';
iniciar_sesion();
$csrfToken = csrf_token();
require_once __DIR__ . '/../models/CatalogoRevista.php';

$titulosPagina = [
    'historias' => 'Historias',
    'artistas' => 'Artistas',
    'escucha' => 'Escucha',
    'suscribete' => 'Suscríbete',
    'terminos' => 'Términos y condiciones',
    'privacidad' => 'Aviso de privacidad',
    'artista' => 'Artista'
];
$paginasDisponibles = array_keys($titulosPagina);
$paginaActual = $_GET['pagina'] ?? 'inicio';

if (!is_string($paginaActual) || $paginaActual !== 'inicio' && !in_array($paginaActual, $paginasDisponibles, true)) {
    http_response_code(404);
    exit('Página no encontrada.');
}

$esInicio = $paginaActual === 'inicio';
$perfilesArtistas = [
    'fuerza-regida' => [
        'nombre' => 'FUERZA REGIDA',
        'genero' => 'CORRIDOS TUMBADOS',
        'origen' => 'SAN BERNARDINO, CALIFORNIA',
        'imagen' => 'assets/img/fuerza-regida.png',
        'descripcion' => 'Su propuesta mezcla elementos del regional mexicano y sonidos urbanos. En sus corridos aparecen historias de ambición, vida cotidiana e identidad.',
        'temas' => [
            [
                'titulo' => 'Identidad y pertenencia',
                'descripcion' => 'Referencias a sus raíces y a la experiencia de la comunidad mexicana en Estados Unidos.',
                'artistas' => ['Eslabón Armado', 'Xavi', 'DannyLux']
            ],
            [
                'titulo' => 'Aspiraciones y vida cotidiana',
                'descripcion' => 'Relatos sobre metas, trabajo, amistades y las decisiones que marcan el camino.',
                'artistas' => ['Natanael Cano', 'Junior H', 'Gabito Ballesteros']
            ],
            [
                'titulo' => 'Corridos con sonido urbano',
                'descripcion' => 'Instrumentación y narrativas del corrido se encuentran con una producción contemporánea.',
                'artistas' => ['Peso Pluma', 'Natanael Cano', 'Tito Double P']
            ]
        ]
    ],
    'calibre-50' => [
        'nombre' => 'CALIBRE 50',
        'genero' => 'NORTEÑO-BANDA',
        'origen' => 'MAZATLÁN, SINALOA',
        'imagen' => 'assets/img/calibre-50.png',
        'descripcion' => 'Su música combina el sonido norteño-banda con letras directas y melodías pensadas para cantar en grupo.',
        'temas' => [
            [
                'titulo' => 'Amor y desamor',
                'descripcion' => 'Relatos de enamoramiento, despedidas y reconciliaciones que conectan con experiencias personales.',
                'artistas' => ['Banda MS', 'Edén Muñoz', 'La Arrolladora Banda El Limón']
            ],
            [
                'titulo' => 'Historias de vida',
                'descripcion' => 'Canciones que narran decisiones, retos y momentos cotidianos con un lenguaje cercano.',
                'artistas' => ['Los Dos Carnales', 'El Fantasma', 'Los Cardenales de Nuevo León']
            ],
            [
                'titulo' => 'Tradición regional',
                'descripcion' => 'El acordeón y los metales acompañan una propuesta arraigada en los sonidos del noroeste de México.',
                'artistas' => ['Banda El Recodo', 'La Adictiva', 'El Coyote y su Banda Tierra Santa']
            ]
        ]
    ],
    'grupo-frontera' => [
        'nombre' => 'GRUPO FRONTERA',
        'genero' => 'CUMBIA NORTEÑA',
        'origen' => 'EDINBURG, TEXAS',
        'imagen' => 'assets/img/grupo-frontera.png',
        'descripcion' => 'El grupo cruza la cumbia y la música norteña en canciones bailables, con una sensibilidad marcada por la vida entre culturas.',
        'temas' => [
            [
                'titulo' => 'Amor y nostalgia',
                'descripcion' => 'Letras sobre extrañar a alguien, las rupturas y el deseo de recuperar una relación.',
                'artistas' => ['Carin León', 'Edén Muñoz', 'Christian Nodal']
            ],
            [
                'titulo' => 'Raíces y frontera',
                'descripcion' => 'Su sonido refleja el intercambio cultural y musical entre el norte de México y el sur de Texas.',
                'artistas' => ['Intocable', 'La Mafia', 'Duelo']
            ],
            [
                'titulo' => 'Cumbia para compartir',
                'descripcion' => 'Ritmos accesibles y bailables que convierten historias sentimentales en momentos colectivos.',
                'artistas' => ['Los Ángeles Azules', 'Grupo Cañaveral', 'Kumbia Kings']
            ]
        ]
    ]
];
$slugsArtistasPorNombre = [
    'FUERZA REGIDA' => 'fuerza-regida',
    'CALIBRE 50' => 'calibre-50',
    'GRUPO FRONTERA' => 'grupo-frontera'
];
$artistaSeleccionado = null;

if ($paginaActual === 'artista') {
    $slugArtista = $_GET['artista'] ?? null;
    if (is_string($slugArtista) && isset($perfilesArtistas[$slugArtista])) {
        $artistaSeleccionado = $perfilesArtistas[$slugArtista];
    } else {
        http_response_code(404);
        exit('Artista no encontrado.');
    }
}

$registroSuccess = $_SESSION['registro_success'] ?? null;
unset($_SESSION['registro_success']);
$mensajeCuenta = $_SESSION['cuenta_mensaje'] ?? null;
$errorCuenta = $_SESSION['cuenta_error'] ?? null;
unset($_SESSION['cuenta_mensaje'], $_SESSION['cuenta_error']);

// Intentar consultar base de datos si existe conexión
$articulos = [];
$artistas = [];

if (file_exists(__DIR__ . '/../config/conexion.php')) {
    try {
        require_once __DIR__ . '/../config/conexion.php';
        if (isset($conexion)) {
            $stmtArt = $conexion->query("SELECT * FROM articulos ORDER BY id ASC LIMIT 3");
            $articulos = $stmtArt->fetchAll(PDO::FETCH_ASSOC);

            $stmtArtis = $conexion->query("SELECT * FROM artistas ORDER BY id ASC LIMIT 3");
            $artistas = $stmtArtis->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (Exception $e) {
        // En caso de que aún no hayan importado las tablas, usamos los datos por defecto
    }
}

if (empty($articulos)) {
    $articulos = CatalogoRevista::articulosPorDefecto();
}

if (empty($artistas)) {
    $artistas = [
        [
            'numero' => '01',
            'genero' => 'CORRIDOS TUMBADOS',
            'origen' => 'SAN BERNARDINO, CALIFORNIA',
            'nombre' => 'FUERZA REGIDA',
            'enlace_texto' => 'EL NUEVO SONIDO DEL CORRIDO →',
            'arte_tipo' => 'waves',
            'imagen' => 'assets/img/fuerza-regida.png'
        ],
        [
            'numero' => '02',
            'genero' => 'NORTEÑO-BANDA',
            'origen' => 'MAZATLÁN, SINALOA',
            'nombre' => 'CALIBRE 50',
            'enlace_texto' => 'CLÁSICOS QUE SIGUEN SONANDO →',
            'arte_tipo' => 'stripes',
            'imagen' => 'assets/img/calibre-50.png'
        ],
        [
            'numero' => '03',
            'genero' => 'CUMBIA NORTEÑA',
            'origen' => 'EDINBURG, TEXAS',
            'nombre' => 'GRUPO FRONTERA',
            'enlace_texto' => 'RITMOS QUE CRUZAN FRONTERAS →',
            'arte_tipo' => 'radial',
            'imagen' => 'assets/img/grupo-frontera.png'
        ]
    ];
}

$cancionesRecomendadas = CatalogoRevista::canciones();
$cancionesGuardadas = [];
$historiasGuardadas = [];

if (($_SESSION['usuario_rol'] ?? '') === 'cliente' && isset($_SESSION['usuario_id'])) {
    require_once __DIR__ . '/../models/BibliotecaCliente.php';
    require_once __DIR__ . '/../models/ActividadCliente.php';

    try {
        $usuarioId = (int) $_SESSION['usuario_id'];
        if ($paginaActual === 'escucha') {
            $cancionesGuardadas = array_column(
                BibliotecaCliente::listar($usuarioId, 'cancion'),
                'clave'
            );
        } elseif ($paginaActual === 'historias') {
            $historiasGuardadas = array_column(
                BibliotecaCliente::listar($usuarioId, 'historia'),
                'clave'
            );
        }

        $titulosActividad = [
            'inicio' => ['Portada', 'Inicio'],
            'historias' => ['Historias', 'Historias'],
            'artistas' => ['Artistas', 'Artistas'],
            'escucha' => ['Escucha', 'Escucha'],
            'suscribete' => ['Suscríbete', 'Suscripción']
        ];
        if (isset($titulosActividad[$paginaActual])) {
            ActividadCliente::registrar(
                $usuarioId,
                $titulosActividad[$paginaActual][1],
                $titulosActividad[$paginaActual][0]
            );
        } elseif ($paginaActual === 'artista' && $artistaSeleccionado !== null) {
            ActividadCliente::registrar(
                $usuarioId,
                'Artistas',
                'Perfil: ' . $artistaSeleccionado['nombre']
            );
        }
    } catch (Throwable $e) {
        error_log('Error al actualizar la actividad o biblioteca del cliente: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $esInicio ? 'PULSO. — Revista Musical Independiente' : htmlspecialchars($artistaSeleccionado['nombre'] ?? $titulosPagina[$paginaActual], ENT_QUOTES, 'UTF-8') . ' — PULSO.' ?></title>
    <link rel="stylesheet" href="assets/css/pulso.css">
</head>
<body>

    <!-- 1. Ticker continuo superior -->
    <div class="ticker-wrap">
        <div class="ticker-content">
            FRECUENCIAS AL MARGEN • MÚSICA, TERRITORIO Y PODER • SONIDOS FUERA DEL ALGORITMO • FRECUENCIAS AL MARGEN • MÚSICA, TERRITORIO Y PODER • SONIDOS FUERA DEL ALGORITMO • FRECUENCIAS AL MARGEN • MÚSICA, TERRITORIO Y PODER • 
        </div>
    </div>

    <!-- 2. Encabezado / Navbar -->
    <header class="main-header">
        <div class="nav-container">
            <a href="index.php" class="logo">PULSO.</a>
            <ul class="nav-links" id="primaryNav">
                <li><a href="index.php"<?= $esInicio ? ' aria-current="page"' : '' ?>>INICIO</a></li>
                <li><a href="index.php?pagina=historias#historias"<?= $paginaActual === 'historias' ? ' aria-current="page"' : '' ?>>HISTORIAS</a></li>
                <li><a href="index.php?pagina=artistas#radar"<?= $paginaActual === 'artistas' ? ' aria-current="page"' : '' ?>>ARTISTAS</a></li>
                <li><a href="index.php?pagina=escucha#recomendaciones"<?= $paginaActual === 'escucha' ? ' aria-current="page"' : '' ?>>ESCUCHA</a></li>
                <li><a href="index.php?pagina=suscribete#newsletter"<?= $paginaActual === 'suscribete' ? ' aria-current="page"' : '' ?>>SUSCRÍBETE</a></li>
            </ul>
            <div class="nav-actions">
                <button class="nav-toggle" type="button" aria-label="Abrir o cerrar navegación" aria-expanded="false" aria-controls="primaryNav">
                    <span aria-hidden="true">☰</span>
                </button>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="views/dashboard.php" class="btn-nav-login">MI CUENTA</a>
                <?php else: ?>
                    <a href="views/login.php" class="btn-nav-login">INGRESAR</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <?php if (is_string($registroSuccess) && $registroSuccess !== ''): ?>
        <div class="registration-notice" role="status">
            <?= htmlspecialchars($registroSuccess, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
    <?php if (is_string($mensajeCuenta) && $mensajeCuenta !== ''): ?>
        <div class="registration-notice" role="status"><?= htmlspecialchars($mensajeCuenta, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if (is_string($errorCuenta) && $errorCuenta !== ''): ?>
        <div class="registration-notice" role="alert"><?= htmlspecialchars($errorCuenta, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <main>
        <?php if ($esInicio): ?>
        <!-- 3. Hero / Portada (México Suena) -->
        <section class="hero-section">
            <div class="hero-left">
                <div class="hero-tags">
                    <span>PORTADA</span>
                    <span>ED. 07 / MÉXICO</span>
                </div>
                <div class="hero-title">
                    <span class="hero-title-sans">MÉXICO</span>
                    <span class="hero-title-serif">SUENA</span>
                </div>
                <div class="hero-footer">
                    <p class="hero-quote">“Lo que no se escucha también importa.”</p>
                    <a href="#manifiesto" class="btn-circle-arrow" title="Ir al manifiesto">→</a>
                </div>
            </div>
            <div class="hero-right">
                <div class="hero-badge-neon">ESPECIAL MÉXICO</div>
                <div class="hero-vinyl">
                    <img class="hero-vinyl-record" src="assets/img/vinilo-pulso.png" alt="Disco de vinilo negro girando">
                    <div class="hero-vinyl-label" aria-hidden="true">
                        <strong>REVISTA</strong>
                        <span>INDIE 2026</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Manifiesto Editorial [ 01 ] -->
        <section id="manifiesto" class="manifesto-section">
            <div class="manifesto-container">
                <div>
                    <div class="manifesto-tag">[ 01 ] &nbsp; MANIFIESTO EDITORIAL</div>
                    <h2 class="manifesto-title">ESCUCHAR<br>TAMBIÉN<br>ES TOMAR<br>POSTURA</h2>
                </div>
                <div>
                    <p class="manifesto-desc">Una edición sobre bandas mexicanas que convierten el territorio, la memoria y la inconformidad en canciones que no caben en el algoritmo.</p>
                    <a href="index.php?pagina=historias#historias" class="btn-editorial-arrow">LEER LA HISTORIA &nbsp; →</a>
                </div>
            </div>
        </section>

        <!-- 5. Sección Frecuencias "¿Qué te mueve?" -->
        <section class="frequency-section">
            <div class="frequency-tabs">
                <button class="freq-tab active" data-id="01">01 — RABIA</button>
                <button class="freq-tab" data-id="02">02 — MEMORIA</button>
                <button class="freq-tab" data-id="03">03 — ESPERANZA</button>
            </div>
            <div class="frequency-grid">
                <div>
                    <div class="freq-tag">ELIGE UNA FRECUENCIA</div>
                    <h2 class="freq-headline">¿QUÉ<br>TE<br><span class="accent-lime">MUEVE?</span></h2>
                </div>
                <div class="freq-quote-box">
                    <span class="freq-quote-mark">“</span>
                    <p class="freq-quote-text">El ruido aparece cuando la conversación dejó a demasiadas personas fuera.</p>
                    <div class="freq-quote-foot">DERECHO A LA CIUDAD, VIOLENCIA Y ESPACIOS PARA EXISTIR.</div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- 6. Selección de la Redacción / Últimas Historias -->
        <?php if ($paginaActual === 'historias'): ?>
        <section id="historias" class="stories-section">
            <div class="stories-header">
                <div>
                    <div class="stories-tag">SELECCIÓN DE LA REDACCIÓN</div>
                    <h2 class="stories-main-title">ÚLTIMAS <span class="serif">HISTORIAS</span></h2>
                </div>
                <p class="stories-subtitle">Música, escenas y personas que se mueven lejos del centro.</p>
            </div>

            <div class="stories-grid">
                <?php foreach ($articulos as $art): ?>
                    <article class="story-card">
                        <div class="card-top-bar <?= htmlspecialchars($art['color_cabecera'], ENT_QUOTES, 'UTF-8') ?>">
                            <span><?= htmlspecialchars($art['categoria'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span><?= htmlspecialchars($art['tiempo_lectura'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="card-visual-header <?= htmlspecialchars($art['color_cabecera'], ENT_QUOTES, 'UTF-8') ?>">
                            <span class="card-num"><?= htmlspecialchars($art['numero'], ENT_QUOTES, 'UTF-8') ?></span>
                            <div class="card-soundwaves">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><?= htmlspecialchars($art['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="card-excerpt"><?= htmlspecialchars($art['resumen'], ENT_QUOTES, 'UTF-8') ?></p>
                            <?php if (($_SESSION['usuario_rol'] ?? '') === 'cliente'): ?>
                                <?php
                                $claveHistoria = is_numeric($art['id'] ?? null)
                                    ? 'articulo-' . (int) $art['id']
                                    : (string) ($art['id'] ?? '');
                                $historiaYaGuardada = in_array($claveHistoria, $historiasGuardadas, true);
                                ?>
                                <form class="save-item-form" action="controllers/guardados.php" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="accion" value="guardar">
                                    <input type="hidden" name="tipo" value="historia">
                                    <input type="hidden" name="clave" value="<?= htmlspecialchars($claveHistoria, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="volver_a" value="historias">
                                    <button class="save-item-button" type="submit"<?= $historiaYaGuardada ? ' disabled' : '' ?>>
                                        <?= $historiaYaGuardada ? 'GUARDADA PARA DESPUÉS' : 'GUARDAR PARA LEER DESPUÉS →' ?>
                                    </button>
                                </form>
                            <?php elseif (!isset($_SESSION['usuario_id'])): ?>
                                <a class="save-item-button save-item-login" href="views/login.php">INGRESA PARA GUARDAR →</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- 7. Radar Mexicano (Tres Bandas que Resisten) -->
        <?php if ($paginaActual === 'artistas'): ?>
        <section id="radar" class="radar-section">
            <div class="radar-header">
                <div>
                    <div class="radar-tag">RADAR MEXICANO</div>
                    <h2 class="radar-title">TRES BANDAS<br><span class="serif">QUE RESISTEN</span></h2>
                </div>
                <div class="radar-arrow">↘</div>
            </div>

            <div class="radar-grid">
                <?php foreach ($artistas as $artista): ?>
                    <div class="band-card">
                        <div class="band-artwork">
                            <div class="band-badges">
                                <span class="badge-num"><?= htmlspecialchars($artista['numero'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="badge-mx">MX</span>
                            </div>
                            <img
                                class="band-photo"
                                src="<?= htmlspecialchars($artista['imagen'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars('Integrantes de ' . $artista['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy"
                            >
                        </div>
                        <div class="band-meta"><?= htmlspecialchars($artista['genero'], ENT_QUOTES, 'UTF-8') ?> / <?= htmlspecialchars($artista['origen'], ENT_QUOTES, 'UTF-8') ?></div>
                        <h3 class="band-name"><?= htmlspecialchars($artista['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <?php $slugArtista = $slugsArtistasPorNombre[$artista['nombre']] ?? null; ?>
                        <?php if ($slugArtista !== null): ?>
                            <a href="index.php?pagina=artista&amp;artista=<?= rawurlencode($slugArtista) ?>" class="band-link" target="_blank" rel="noopener noreferrer" aria-label="Ver los temas musicales de <?= htmlspecialchars($artista['nombre'], ENT_QUOTES, 'UTF-8') ?> en una nueva pestaña">EXPLORAR SU SONIDO ↗</a>
                        <?php else: ?>
                            <span class="band-link"><?= htmlspecialchars($artista['enlace_texto'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if ($paginaActual === 'artista' && $artistaSeleccionado !== null): ?>
        <section class="artist-profile-section">
            <div class="artist-profile-container">
                <a class="artist-profile-back" href="index.php?pagina=artistas#radar">← VOLVER A ARTISTAS</a>
                <div class="artist-profile-grid">
                    <div class="artist-profile-copy">
                        <div class="artist-profile-kicker">TEMA SELECCIONADO / <?= htmlspecialchars($artistaSeleccionado['nombre'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="artist-profile-meta"><?= htmlspecialchars($artistaSeleccionado['genero'], ENT_QUOTES, 'UTF-8') ?> / <?= htmlspecialchars($artistaSeleccionado['origen'], ENT_QUOTES, 'UTF-8') ?></div>
                        <h1 class="artist-profile-title"><?= htmlspecialchars($artistaSeleccionado['nombre'], ENT_QUOTES, 'UTF-8') ?></h1>
                        <p class="artist-profile-description"><?= htmlspecialchars($artistaSeleccionado['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                        <h2 class="artist-themes-title">TEMAS QUE ENCONTRARÁS EN SU MÚSICA</h2>
                        <p class="artist-theme-note">Artistas sugeridos por afinidad musical o temática. No implica colaboraciones ni afiliación.</p>
                        <div class="artist-themes-list">
                            <?php foreach ($artistaSeleccionado['temas'] as $indice => $tema): ?>
                                <article class="artist-theme-card">
                                    <span class="artist-theme-number"><?= sprintf('%02d', $indice + 1) ?></span>
                                    <div>
                                        <h3><?= htmlspecialchars($tema['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
                                        <p><?= htmlspecialchars($tema['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <div class="artist-related-links" aria-label="Artistas relacionados con <?= htmlspecialchars($tema['titulo'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?php foreach ($tema['artistas'] as $artistaRelacionado): ?>
                                                <a href="https://music.youtube.com/search?q=<?= rawurlencode($artistaRelacionado) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($artistaRelacionado, ENT_QUOTES, 'UTF-8') ?> ↗</a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="artist-profile-artwork">
                        <img src="<?= htmlspecialchars($artistaSeleccionado['imagen'], ENT_QUOTES, 'UTF-8') ?>" alt="Imagen de <?= htmlspecialchars($artistaSeleccionado['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                        <span>PULSO / RADAR MEXICANO</span>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- 8. Recomendaciones musicales -->
        <?php if ($paginaActual === 'escucha'): ?>
        <section id="recomendaciones" class="recommendations-section">
            <div class="recommendations-header">
                <div>
                    <div class="recommendations-tag">SELECCIÓN PULSO / 09</div>
                    <h2 class="recommendations-title">PARA TU LISTA<br><span class="serif">ESTA SEMANA</span></h2>
                </div>
                <p class="recommendations-intro">Nueve canciones para descubrir sonidos actuales de Fuerza Regida, Calibre 50 y Grupo Frontera.</p>
            </div>
            <div class="recommendation-grid">
                <?php $numeroRecomendacion = 0; ?>
                <?php foreach ($cancionesRecomendadas as $claveCancion => $recomendacion): ?>
                    <?php $numeroRecomendacion++; ?>
                    <article class="recommendation-card">
                        <div class="recommendation-artwork">
                            <img
                                class="recommendation-photo <?= htmlspecialchars($recomendacion['clase_imagen'], ENT_QUOTES, 'UTF-8') ?>"
                                src="<?= htmlspecialchars($recomendacion['imagen'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($recomendacion['artista'], ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy"
                            >
                            <span class="recommendation-number"><?= sprintf('%02d', $numeroRecomendacion) ?> / <?= htmlspecialchars($recomendacion['genero'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="recommendation-content">
                            <div class="recommendation-genre"><?= htmlspecialchars($recomendacion['genero'], ENT_QUOTES, 'UTF-8') ?></div>
                            <h3 class="recommendation-track"><?= htmlspecialchars($recomendacion['cancion'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <div class="recommendation-artist"><?= htmlspecialchars($recomendacion['artista'], ENT_QUOTES, 'UTF-8') ?></div>
                            <p class="recommendation-note"><?= htmlspecialchars($recomendacion['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                            <a class="recommendation-link" href="https://music.youtube.com/search?q=<?= rawurlencode($recomendacion['busqueda']) ?>" target="_blank" rel="noopener noreferrer">ESCUCHAR EN YOUTUBE MUSIC ↗</a>
                            <?php if (($_SESSION['usuario_rol'] ?? '') === 'cliente'): ?>
                                <?php $cancionYaGuardada = in_array($claveCancion, $cancionesGuardadas, true); ?>
                                <form class="save-item-form" action="controllers/guardados.php" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="accion" value="guardar">
                                    <input type="hidden" name="tipo" value="cancion">
                                    <input type="hidden" name="clave" value="<?= htmlspecialchars($claveCancion, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="volver_a" value="escucha">
                                    <button class="save-item-button" type="submit"<?= $cancionYaGuardada ? ' disabled' : '' ?>>
                                        <?= $cancionYaGuardada ? 'EN TUS FAVORITOS' : 'GUARDAR EN MIS FAVORITAS +' ?>
                                    </button>
                                </form>
                            <?php elseif (!isset($_SESSION['usuario_id'])): ?>
                                <a class="save-item-button save-item-login" href="views/login.php">INGRESA PARA GUARDAR →</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- 9. Newsletter (Entra en frecuencia) -->
        <?php if ($paginaActual === 'suscribete'): ?>
        <section id="newsletter" class="newsletter-section">
            <div class="newsletter-grid">
                <div>
                    <div class="nl-tag">CORREO SIN RELLENO</div>
                    <h2 class="nl-title">ENTRA EN<br><span class="serif">FRECUENCIA</span></h2>
                </div>
                <div>
                    <p class="nl-desc">Una selección semanal de canciones, historias y hallazgos. Directo a tu bandeja. Sin algoritmos.</p>
                    <form id="newsletterForm">
                        <input type="hidden" name="csrf_token" id="nlCsrfToken" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <label class="nl-input-label" for="nlEmail">TU CORREO ELECTRÓNICO</label>
                        <div class="nl-input-group">
                            <input type="email" id="nlEmail" class="nl-input" maxlength="150" placeholder="nombre@correo.com" required>
                            <button type="submit" class="nl-submit-btn" aria-label="Enviar suscripción">→</button>
                        </div>
                        <div class="nl-checkbox-wrapper">
                            <input type="checkbox" id="nlTerms" required>
                            <label for="nlTerms">Acepto que PULSO guarde mi correo para enviarme el boletín. Leí el <a href="index.php?pagina=privacidad#privacidad">Aviso de privacidad</a> y sé cómo retirar mi consentimiento.</label>
                        </div>
                        <p class="nl-feedback" id="nlFeedback" role="status" aria-live="polite" hidden></p>
                        <p class="nl-disclaimer">Guardamos solo lo necesario. No vendemos datos ni creamos perfiles políticos.</p>
                    </form>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <?php if ($paginaActual === 'terminos'): ?>
        <section id="terminos" class="terms-section">
            <div class="terms-container">
                <div class="terms-heading">
                    <div class="terms-kicker">PULSO / INFORMACIÓN LEGAL</div>
                    <h1 class="terms-title">TÉRMINOS Y <span class="serif">CONDICIONES</span></h1>
                    <p class="terms-intro">Estas condiciones describen las reglas básicas para navegar y utilizar la revista musical PULSO.</p>
                    <p class="terms-updated">Última actualización: 2 de diciembre de 2026</p>
                </div>

                <div class="terms-content">
                    <section>
                        <h2>1. Aceptación y alcance</h2>
                        <p>Al acceder a PULSO o crear una cuenta, aceptas estas condiciones. Si no estás de acuerdo, deja de utilizar el sitio. PULSO es una revista digital sobre música y cultura; sus artículos y recomendaciones tienen fines editoriales e informativos.</p>
                    </section>
                    <section>
                        <h2>2. Uso adecuado del sitio</h2>
                        <p>Te comprometes a utilizar el sitio de forma lícita y respetuosa. No intentes acceder sin autorización a cuentas o sistemas, interferir con el funcionamiento del sitio, introducir código malicioso ni suplantar a otras personas.</p>
                    </section>
                    <section>
                        <h2>3. Cuentas de usuario</h2>
                        <p>Al crear una cuenta, proporciona información correcta y mantén la confidencialidad de tus credenciales. Eres responsable de la actividad realizada desde tu cuenta y debes avisar al responsable del sitio si sospechas que alguien más la está utilizando. PULSO puede limitar el acceso cuando detecte un uso indebido o un riesgo para la seguridad.</p>
                    </section>
                    <section>
                        <h2>4. Contenido y propiedad intelectual</h2>
                        <p>Los textos, el diseño y la identidad de PULSO pertenecen a sus respectivos titulares y no pueden copiarse, publicarse o explotarse comercialmente sin autorización. Los nombres, logotipos, fotografías y artes de artistas o terceros pertenecen a sus propietarios; su aparición en la revista no implica afiliación ni respaldo.</p>
                    </section>
                    <section>
                        <h2>5. Enlaces externos</h2>
                        <p>El sitio puede enlazar a plataformas de terceros, como YouTube Music. Esos servicios tienen sus propias condiciones y políticas; PULSO no controla su disponibilidad, contenido ni tratamiento de datos.</p>
                    </section>
                    <section>
                        <h2>6. Boletín y datos personales</h2>
                        <p>El formulario del boletín solicita tu correo electrónico para gestionar la suscripción. El tratamiento de este dato y de la información asociada a una cuenta se explica en el <a href="index.php?pagina=privacidad#privacidad">Aviso de Privacidad de PULSO</a>.</p>
                    </section>
                    <section>
                        <h2>7. Disponibilidad y cambios</h2>
                        <p>PULSO puede corregir, actualizar o retirar contenido y modificar estas condiciones. La versión vigente se publicará en esta página con su fecha de actualización. Nada de lo indicado limita derechos que la ley aplicable no permita excluir.</p>
                    </section>
                    <section>
                        <h2>8. Contacto y legislación aplicable</h2>
                        <p>Responsable del sitio: yizuz_luna. Para consultas: <a href="mailto:luna1707jesus@gmail.com">luna1707jesus@gmail.com</a>. Estas condiciones se interpretarán conforme a las leyes de Colombia, sin afectar los derechos que te correspondan según la normativa aplicable.</p>
                    </section>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <?php if ($paginaActual === 'privacidad'): ?>
        <section id="privacidad" class="terms-section">
            <div class="terms-container">
                <div class="terms-heading">
                    <div class="terms-kicker">PULSO / INFORMACIÓN LEGAL</div>
                    <h1 class="terms-title">AVISO DE <span class="serif">PRIVACIDAD</span></h1>
                    <p class="terms-intro">Aquí explicamos qué información puede tratar PULSO cuando creas una cuenta o te suscribes al boletín.</p>
                    <p class="terms-updated">Última actualización: 2 de diciembre de 2026</p>
                </div>

                <div class="terms-content">
                    <section>
                        <h2>1. Responsable y contacto</h2>
                        <p>El responsable del sitio y del tratamiento de datos es yizuz_luna, con domicilio en Colombia. Para consultas o solicitudes sobre tus datos, escribe a <a href="mailto:luna1707jesus@gmail.com">luna1707jesus@gmail.com</a>.</p>
                    </section>
                    <section>
                        <h2>2. Información que recopilamos</h2>
                        <p>Al crear una cuenta, solicitamos nombre, correo electrónico y contraseña; esta última se guarda como un hash, no en texto legible. Si usas las funciones de cuenta, también guardamos tus artistas y géneros preferidos, tus canciones favoritas y las historias que marques para leer después. Mientras tienes una sesión iniciada, registramos las secciones de la revista que visitas y la fecha de acceso. Si te suscribes al boletín, guardamos el correo y la fecha de suscripción. El sitio también utiliza una sesión técnica para mantener el inicio de sesión.</p>
                    </section>
                    <section>
                        <h2>3. Para qué usamos la información</h2>
                        <p>Utilizamos estos datos para administrar tu cuenta, guardar el contenido que eliges, personalizar recomendaciones, mostrar tu actividad reciente, gestionar el boletín y mantener la seguridad del sitio. No solicitamos datos de pago en las funciones descritas aquí.</p>
                    </section>
                    <section>
                        <h2>4. Conservación y solicitudes</h2>
                        <p>Las preferencias y los elementos guardados permanecen en tu cuenta hasta que los elimines o solicites la eliminación de la cuenta. Conservamos como máximo tus 100 actividades más recientes dentro de la revista. La información del boletín se mantiene hasta que solicites la baja. Puedes actualizar tus datos o ejercer tus derechos escribiendo a <a href="mailto:luna1707jesus@gmail.com">luna1707jesus@gmail.com</a>.</p>
                    </section>
                    <section>
                        <h2>5. Compartición y servicios externos</h2>
                        <p>PULSO no vende tus datos personales. El proveedor de alojamiento y los servicios técnicos necesarios para operar el sitio pueden procesar información para prestar esos servicios; este sitio se aloja en InfinityFree. Si sigues enlaces a servicios externos como YouTube Music, esos servicios aplican sus propias políticas.</p>
                    </section>
                    <section>
                        <h2>6. Seguridad</h2>
                        <p>Las contraseñas de las cuentas se procesan con hash. PULSO aplica medidas razonables para proteger la información, aunque ningún sistema conectado a Internet puede garantizar seguridad absoluta.</p>
                    </section>
                    <section>
                        <h2>7. Tus derechos</h2>
                        <p>Puedes solicitar acceso, corrección o eliminación de tus datos y ejercer los demás derechos que reconozca la ley de tu país. Para hacerlo, contacta a <a href="mailto:luna1707jesus@gmail.com">luna1707jesus@gmail.com</a>. También puedes acudir a la autoridad de protección de datos competente en tu jurisdicción.</p>
                    </section>
                    <section>
                        <h2>8. Cambios a este aviso</h2>
                        <p>Podemos actualizar este aviso cuando cambien el sitio, sus funciones o las normas aplicables. Publicaremos aquí la versión vigente y su fecha de actualización.</p>
                    </section>
                </div>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <!-- 10. Footer -->
    <footer class="main-footer">
        <div class="footer-top">
            <div class="footer-brand">
                <div class="logo">PULSO.</div>
                <div class="footer-tagline">Revista independiente de música y cultura.</div>
            </div>
            <div class="footer-links">
                <a href="index.php?pagina=privacidad#privacidad"<?= $paginaActual === 'privacidad' ? ' aria-current="page"' : '' ?>>PRIVACIDAD</a>
                <a href="index.php?pagina=terminos#terminos"<?= $paginaActual === 'terminos' ? ' aria-current="page"' : '' ?>>TÉRMINOS</a>
                <a href="mailto:luna1707jesus@gmail.com">CONTACTO</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 PULSO EDITORIAL</span>
            <span>PROYECTO FINAL PHP</span>
        </div>
    </footer>

    <script src="assets/js/pulso.js"></script>
</body>
</html>
