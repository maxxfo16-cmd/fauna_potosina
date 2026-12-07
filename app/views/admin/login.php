<?php
$flashes = SessionHelper::getFlashes();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SecurityHelper::e($titulo ?? 'Acceso Administrativo') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/estilos.css">
</head>
<body class="bg-nature-pattern d-flex align-items-center justify-content-center min-vh-100 py-4">

<div class="container" style="max-width: 460px;">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #14532d 0%, #15803d 100%);">
            <div class="bg-white text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 64px; height: 64px;">
                <i class="bi bi-shield-lock-fill fs-2"></i>
            </div>
            <h1 class="h4 fw-bold mb-1">Panel de Administrador</h1>
            <p class="small mb-0 opacity-75">Exploradores de la Fauna Potosina</p>
        </div>

        <div class="card-body p-4 p-md-5 bg-white">
            <?php if (!empty($flashes)): ?>
                <?php foreach ($flashes as $flash): ?>
                    <div class="alert alert-<?= SecurityHelper::e($flash['type']) ?> small py-2">
                        <?= SecurityHelper::e($flash['message']) ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/admin/login" method="POST" id="formAdminLogin" novalidate>
                <?= SecurityHelper::csrfField() ?>

                <div class="mb-3">
                    <label for="usuario" class="form-label fw-semibold">Nombre de usuario</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person-fill text-success"></i></span>
                        <input type="text" class="form-control form-control-lg" id="usuario" name="usuario" placeholder="Ej. admin" required maxlength="50" autocomplete="username">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-key-fill text-success"></i></span>
                        <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Ingresa tu contraseña" required autocomplete="current-password">
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-success btn-lg fw-bold rounded-pill">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar Sesión
                    </button>
                </div>
            </form>

            <div class="text-center border-top pt-3">
                <a href="<?= BASE_URL ?>/" class="text-decoration-none text-muted small">
                    <i class="bi bi-arrow-left me-1"></i> Volver a la aplicación educativa para alumnos
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
