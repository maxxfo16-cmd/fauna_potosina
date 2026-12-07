<?php
$seccionActiva = $seccionActiva ?? 'inicio';
$alumnoSesion = SessionHelper::getAlumnoData();
$flashes = SessionHelper::getFlashes();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SecurityHelper::e($titulo ?? 'Exploradores de la Fauna Potosina') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/estilos.css">
    <script src="<?= BASE_URL ?>/public/js/alumno-session.js"></script>
    <?php if ($alumnoSesion): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            FaunaSession.sincronizarDesdeServidor({
                nombre_completo: <?= json_encode($alumnoSesion['nombre_completo']) ?>,
                codigo_clase: <?= json_encode($alumnoSesion['codigo_clase']) ?>,
                puntos_totales: <?= (int)$alumnoSesion['puntos_totales'] ?>
            });
        });
    </script>
    <?php elseif (isset($_GET['aventura']) && $_GET['aventura'] === 'terminada'): ?>
    <script>
        sessionStorage.clear();
    </script>
    <?php endif; ?>
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Barra de Navegación Infantil Siempre Visible -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-explorador py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= BASE_URL ?>/">
            <span class="brand-badge">🐾</span>
            <div>
                <div class="lh-1 fs-5">Exploradores de la Fauna</div>
                <small class="text-warning fw-semibold" style="font-size: 0.78rem;">San Luis Potosí, México</small>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuAlumno" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuAlumno">
            <ul class="navbar-nav mx-auto gap-1 my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill fw-bold <?= $seccionActiva === 'inicio' ? 'bg-white text-success' : 'text-white' ?>" href="<?= BASE_URL ?>/">
                        <i class="bi bi-house-heart-fill me-1"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill fw-bold <?= $seccionActiva === 'regiones' ? 'bg-white text-success' : 'text-white' ?>" href="<?= BASE_URL ?>/regiones">
                        <i class="bi bi-map-fill me-1"></i> Explorar regiones
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill fw-bold <?= $seccionActiva === 'animales' ? 'bg-white text-success' : 'text-white' ?>" href="<?= BASE_URL ?>/animales">
                        <i class="bi bi-binoculars-fill me-1"></i> Catálogo
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill fw-bold <?= $seccionActiva === 'desafios' ? 'bg-warning text-dark' : 'text-white' ?>" href="<?= BASE_URL ?>/desafios">
                        <i class="bi bi-controller me-1"></i> Jugar y aprender
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill fw-bold <?= $seccionActiva === 'resultados' ? 'bg-white text-success' : 'text-white' ?>" href="<?= BASE_URL ?>/resultados">
                        <i class="bi bi-trophy-fill me-1"></i> Mis resultados
                    </a>
                </li>
            </ul>

            <!-- Estado visible del Alumno: Nombre, Código de Clase, Puntos y Botón Salir -->
            <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                <div id="navBloqueExplorador" class="explorador-status-pill d-inline-flex align-items-center gap-2">
                    <i class="bi bi-person-smile text-warning"></i>
                    <span id="navAlumnoNombre"><?= $alumnoSesion ? SecurityHelper::e($alumnoSesion['nombre_completo']) : 'Explorador(a)' ?></span>
                    <span id="navAlumnoCodigoClase" class="badge bg-info text-dark rounded-pill" style="<?= !empty($alumnoSesion['codigo_clase']) ? '' : 'display:none;' ?>">
                        <?= SecurityHelper::e($alumnoSesion['codigo_clase'] ?? '') ?>
                    </span>
                    <span class="puntos-badge">
                        <i class="bi bi-star-fill me-1"></i><span id="navAlumnoPuntos"><?= (int)($alumnoSesion['puntos_totales'] ?? 0) ?></span> pts
                    </span>
                </div>

                <button type="button" id="navBtnTerminar" class="btn btn-sm btn-danger rounded-pill fw-bold px-3"
                        style="<?= $alumnoSesion ? '' : 'display: none;' ?>"
                        onclick="if(confirm('¿Deseas salir de tu sesión actual? Tu progreso y tus puntos quedan guardados en tu clase.')) { FaunaSession.terminarAventura('<?= BASE_URL ?>'); }">
                    <i class="bi bi-box-arrow-right me-1"></i> Cambiar usuario
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- Contenido Principal Educativo -->
<main class="flex-grow-1 py-4">
    <div class="container">
        <?php if (!empty($flashes)): ?>
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= SecurityHelper::e($f['type']) ?> alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                    <?= SecurityHelper::e($f['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </div>
</main>

<!-- Pie de Página Infantil -->
<footer class="bg-white border-top py-4 mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <strong class="text-success"><i class="bi bi-compass-fill me-1"></i>Exploradores de la Fauna Potosina</strong>
            <div class="small text-muted">Conoce, aprende y protege a los animales de las 4 regiones de San Luis Potosí.</div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2 small">
            <a href="<?= BASE_URL ?>/docente" class="btn btn-outline-primary btn-sm rounded-pill fw-bold">
                <i class="bi bi-easel2-fill me-1"></i>Portal del Docente
            </a>
            <a href="<?= BASE_URL ?>/admin" class="btn btn-outline-secondary btn-sm rounded-pill">
                <i class="bi bi-shield-lock me-1"></i>Administrador
            </a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
