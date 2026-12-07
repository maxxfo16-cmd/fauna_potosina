<?php
$adminData = SessionHelper::getAdminData();
$flashes = SessionHelper::getFlashes();
$menuActivo = $menuActivo ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SecurityHelper::e($titulo ?? 'Panel Administrativo — Exploradores de la Fauna Potosina') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/estilos.css">
</head>
<body class="admin-body bg-light">

<div class="d-flex min-vh-100">
    <!-- Menú Lateral Administrativo (Sección 17) -->
    <aside class="admin-sidebar bg-dark text-white d-flex flex-column flex-shrink-0 p-3" id="adminSidebar">
        <a href="<?= BASE_URL ?>/admin/dashboard" class="d-flex align-items-center mb-3 text-white text-decoration-none border-bottom border-secondary pb-3">
            <span class="fs-3 me-2">🐾</span>
            <div>
                <div class="fw-bold lh-sm">Fauna Potosina</div>
                <small class="text-warning">Panel Administrativo</small>
            </div>
        </a>

        <ul class="nav nav-pills flex-column mb-auto gap-1">
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/dashboard" class="nav-link text-white <?= $menuActivo === 'dashboard' ? 'active bg-success' : '' ?>">
                    <i class="bi bi-speedometer2 me-2"></i> A. Resumen general
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/animales" class="nav-link text-white <?= $menuActivo === 'animales' ? 'active bg-success' : '' ?>">
                    <i class="bi bi-Journals me-2"></i> B. Animales
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/regiones" class="nav-link text-white <?= $menuActivo === 'regiones' ? 'active bg-success' : '' ?>">
                    <i class="bi bi-geo-alt-fill me-2"></i> C. Regiones de SLP
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/categorias" class="nav-link text-white <?= $menuActivo === 'categorias' ? 'active bg-success' : '' ?>">
                    <i class="bi bi-tags-fill me-2"></i> D. Categorías
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/habitats" class="nav-link text-white <?= $menuActivo === 'habitats' ? 'active bg-success' : '' ?>">
                    <i class="bi bi-tree-fill me-2"></i> E. Hábitats
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/fotografias" class="nav-link text-white <?= $menuActivo === 'fotografias' ? 'active bg-success' : '' ?>">
                    <i class="bi bi-camera-fill me-2"></i> F. Fotografías
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/preguntas" class="nav-link text-white <?= $menuActivo === 'preguntas' ? 'active bg-success' : '' ?>">
                    <i class="bi bi-patch-question-fill me-2"></i> G. Preguntas y Retos
                </a>
            </li>
            <li class="nav-item mt-2 border-top border-secondary pt-2">
                <a href="<?= BASE_URL ?>/admin/configuracion" class="nav-link text-white <?= $menuActivo === 'configuracion' ? 'active bg-success' : '' ?>">
                    <i class="bi bi-gear-fill me-2"></i> H. Configuración
                </a>
            </li>
        </ul>

        <div class="border-top border-secondary pt-3 mt-3">
            <div class="small text-secondary mb-2">
                <i class="bi bi-person-check-fill text-success me-1"></i>
                Conectado como: <strong class="text-white"><?= SecurityHelper::e($adminData['usuario'] ?? 'admin') ?></strong>
            </div>
            <div class="d-grid gap-2">
                <a href="<?= BASE_URL ?>/" target="_blank" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Ver Portal del Alumno
                </a>
                <a href="<?= BASE_URL ?>/admin/logout" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> I. Cerrar sesión
                </a>
            </div>
        </div>
    </aside>

    <!-- Contenido Principal -->
    <div class="flex-grow-1 d-flex flex-column" style="min-width: 0;">
        <!-- Barra Superior Móvil / Escritorio -->
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center shadow-sm">
            <div class="d-flex align-items-center">
                <button class="btn btn-outline-dark d-lg-none me-3" type="button" onclick="document.getElementById('adminSidebar').classList.toggle('show-mobile')">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="h5 fw-bold mb-0 text-dark"><?= SecurityHelper::e($titulo ?? 'Panel Administrativo') ?></h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill d-none d-md-inline-block">
                    <i class="bi bi-shield-lock-fill me-1"></i> Sesión Administrativa Activa
                </span>
                <a href="<?= BASE_URL ?>/admin/logout" class="btn btn-outline-danger btn-sm rounded-pill">
                    <i class="bi bi-power me-1"></i> Salir
                </a>
            </div>
        </header>

        <!-- Área de Trabajo -->
        <main class="p-4 flex-grow-1">
            <?php if (!empty($flashes)): ?>
                <?php foreach ($flashes as $flash): ?>
                    <div class="alert alert-<?= SecurityHelper::e($flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                        <?php if ($flash['type'] === 'success'): ?>
                            <i class="bi bi-check-circle-fill me-2"></i>
                        <?php elseif ($flash['type'] === 'danger'): ?>
                            <i class="bi bi-exclamation-octagon-fill me-2"></i>
                        <?php else: ?>
                            <i class="bi bi-info-circle-fill me-2"></i>
                        <?php endif; ?>
                        <?= SecurityHelper::e($flash['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </main>

        <footer class="bg-white border-top text-center py-3 text-muted small">
            <strong>Exploradores de la Fauna Potosina</strong> &bull; Panel de Administración Educativa &bull; San Luis Potosí, México
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
