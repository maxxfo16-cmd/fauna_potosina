<?php
$docenteLogueado = SessionHelper::isDocenteLoggedIn();
$docenteActual = SessionHelper::getDocenteData();
$flashes = SessionHelper::getFlashes();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SecurityHelper::e($titulo ?? 'Portal del Docente — Exploradores de la Fauna Potosina') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/estilos.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<nav class="navbar navbar-expand-lg navbar-dark py-3 shadow-sm" style="background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 100%);">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= $docenteLogueado ? BASE_URL . '/docente/dashboard' : BASE_URL . '/' ?>">
            <span class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; font-size: 1.4rem;">👩‍🏫</span>
            <div>
                <div class="lh-1 fs-5">Portal del Docente</div>
                <small class="text-warning fw-semibold" style="font-size: 0.78rem;">Exploradores de la Fauna Potosina</small>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuDocente">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuDocente">
            <ul class="navbar-nav me-auto ms-lg-4 gap-2">
                <?php if ($docenteLogueado): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white fw-bold px-3 rounded-pill bg-white bg-opacity-10" href="<?= BASE_URL ?>/docente/dashboard">
                            <i class="bi bi-easel2-fill me-1"></i> Mis Clases y Códigos
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link text-white opacity-90" href="<?= BASE_URL ?>/">
                        <i class="bi bi-compass me-1"></i> Ir a Pantalla Inicial / Portal Alumno
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <?php if ($docenteLogueado && $docenteActual): ?>
                    <span class="badge bg-white text-dark rounded-pill px-3 py-2 fw-semibold">
                        <i class="bi bi-person-workspace text-primary me-1"></i>
                        <?= SecurityHelper::e($docenteActual['nombre_completo']) ?>
                    </span>
                    <a href="<?= BASE_URL ?>/docente/logout" class="btn btn-sm btn-warning rounded-pill fw-bold text-dark px-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Salir
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/docente/login" class="btn btn-sm btn-light rounded-pill fw-bold px-3">Iniciar sesión</a>
                    <a href="<?= BASE_URL ?>/docente/registro" class="btn btn-sm btn-warning rounded-pill fw-bold text-dark px-3">Crear cuenta docente</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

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

<footer class="bg-white border-top py-3 mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center small text-muted">
        <div><strong>Exploradores de la Fauna Potosina</strong> &bull; Módulo de Seguimiento Docente y Evaluación Escolar</div>
        <div>
            <a href="<?= BASE_URL ?>/admin" class="text-decoration-none text-muted">
                <i class="bi bi-shield-lock me-1"></i>Administración General del Catálogo
            </a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
