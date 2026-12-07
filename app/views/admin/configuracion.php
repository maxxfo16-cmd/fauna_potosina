<!-- Sección 17.H: Configuración del Administrador -->
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-person-badge-fill text-success me-2"></i>Información de la Cuenta</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Usuario:</span>
                    <strong><?= SecurityHelper::e($admin['usuario'] ?? 'admin') ?></strong>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Nombre:</span>
                    <strong><?= SecurityHelper::e($admin['nombre'] ?? '') ?></strong>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Correo:</span>
                    <span><?= SecurityHelper::e($admin['email'] ?? 'N/D') ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Último acceso:</span>
                    <span><?= SecurityHelper::e($admin['ultimo_acceso'] ?? 'Sesión actual') ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Cifrado de contraseña:</span>
                    <span class="badge bg-success">Bcrypt (password_hash)</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-key-fill text-warning me-2"></i>Cambiar Contraseña de Manera Segura</h5>
            <p class="text-muted small">
                Por seguridad, ingresa tu contraseña actual para verificar tu identidad. La nueva contraseña se almacenará cifrada mediante <code>password_hash()</code>.
            </p>

            <form action="<?= BASE_URL ?>/admin/configuracion/password" method="POST">
                <?= SecurityHelper::csrfField() ?>

                <div class="mb-3">
                    <label for="password_actual" class="form-label fw-semibold">Contraseña actual *</label>
                    <input type="password" class="form-control" id="password_actual" name="password_actual" required autocomplete="current-password">
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password_nueva" class="form-label fw-semibold">Nueva contraseña (mín. 8 caracteres) *</label>
                        <input type="password" class="form-control" id="password_nueva" name="password_nueva" required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmar" class="form-label fw-semibold">Confirmar nueva contraseña *</label>
                        <input type="password" class="form-control" id="password_confirmar" name="password_confirmar" required minlength="8" autocomplete="new-password">
                    </div>
                </div>

                <button type="submit" class="btn btn-success rounded-pill px-4">
                    <i class="bi bi-shield-check me-1"></i> Actualizar Contraseña
                </button>
            </form>
        </div>
    </div>
</div>
