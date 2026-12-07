<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="card card-aventura p-4 p-md-5 shadow">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle mb-3" style="width: 72px; height: 72px; font-size: 2.2rem;">
                    👩‍🏫
                </div>
                <h1 class="h3 fw-bold text-dark mb-1">Acceso para Docentes</h1>
                <p class="text-muted small mb-0">
                    Inicia sesión para crear tus <strong>códigos de clase</strong> y supervisar los puntos, progreso y calificaciones de tus alumnos.
                </p>
            </div>

            <form action="<?= BASE_URL ?>/docente/login" method="POST" novalidate>
                <?= SecurityHelper::csrfField() ?>

                <div class="mb-3">
                    <label for="usuario" class="form-label fw-bold">Usuario o correo electrónico *</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-person-fill text-primary"></i></span>
                        <input type="text" id="usuario" name="usuario" class="form-control form-control-lg" placeholder="Ej. docente" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-bold">Contraseña *</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-lock-fill text-primary"></i></span>
                        <input type="password" id="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg btn-aventura">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Ingresar como Docente
                    </button>
                </div>
            </form>

            <div class="p-3 rounded-4 bg-light border small text-muted mb-3">
                <strong><i class="bi bi-info-circle-fill text-primary me-1"></i>Cuenta docente de demostración:</strong><br>
                Usuario: <code>docente</code> &bull; Contraseña: <code>DocenteSLP2025!</code>
            </div>

            <div class="text-center pt-2 border-top">
                <span class="small text-muted">¿Aún no tienes cuenta de profesor?</span>
                <a href="<?= BASE_URL ?>/docente/registro" class="fw-bold text-primary text-decoration-none ms-1">
                    Crear cuenta docente aquí
                </a>
                <div class="mt-2">
                    <a href="<?= BASE_URL ?>/" class="small text-secondary text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i> Volver a la pantalla de selección Alumno / Docente
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
