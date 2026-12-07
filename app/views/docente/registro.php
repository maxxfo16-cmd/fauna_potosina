<div class="row justify-content-center py-3">
    <div class="col-md-8 col-lg-6">
        <div class="card card-aventura p-4 p-md-5 shadow">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-success-subtle text-success rounded-circle mb-3" style="width: 72px; height: 72px; font-size: 2.2rem;">
                    📝
                </div>
                <h1 class="h3 fw-bold text-dark mb-1">Registro de Nuevo Docente</h1>
                <p class="text-muted small mb-0">
                    Crea tu cuenta gratuita de profesor(a) para generar códigos de clase y dar seguimiento a tus grupos de primaria.
                </p>
            </div>

            <form id="formRegistroDocente" action="<?= BASE_URL ?>/docente/registro" method="POST" onsubmit="return validarRegistroDocente(event)">
                <?= SecurityHelper::csrfField() ?>

                <div class="mb-3">
                    <label for="nombre_completo" class="form-label fw-bold">Nombre completo del Docente (sin números) *</label>
                    <input type="text"
                           id="nombre_completo"
                           name="nombre_completo"
                           class="form-control"
                           placeholder="Ej. Profra. María Guadalupe Hernández"
                           maxlength="120"
                           pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ\s\.]{3,120}"
                           title="Solo letras, espacios y punto (sin números ni símbolos)"
                           oninput="limpiarNumerosDocente(this)"
                           required>
                    <div id="errNombreDocente" class="text-danger small fw-semibold mt-1" style="display: none;">
                        El nombre no debe contener números ni símbolos inválidos.
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="usuario" class="form-label fw-bold">Correo Electrónico *</label>
                        <input type="email"
                               id="usuario"
                               name="usuario"
                               class="form-control"
                               placeholder="profesor@escuela.edu.mx"
                               maxlength="80"
                               required>
                        <div class="form-text">Debe tener estructura válida de correo (ej. <code>nombre@dominio.com</code>).</div>
                    </div>
                    <div class="col-md-6">
                        <label for="escuela" class="form-label fw-bold">Escuela Primaria (Opcional)</label>
                        <input type="text" id="escuela" name="escuela" class="form-control" placeholder="Ej. Esc. Primaria Benito Juárez" maxlength="150">
                    </div>
                </div>

                <div class="row g-3 mb-2">
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-bold">Contraseña Segura *</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               minlength="8"
                               placeholder="Mín. 8 caracteres"
                               oninput="verificarRequisitosPassword()"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirm" class="form-label fw-bold">Confirmar contraseña *</label>
                        <input type="password"
                               id="password_confirm"
                               name="password_confirm"
                               class="form-control"
                               minlength="8"
                               placeholder="Repite tu contraseña"
                               oninput="verificarRequisitosPassword()"
                               required>
                    </div>
                </div>

                <!-- Indicadores visuales de requisitos de contraseña -->
                <div class="p-3 rounded-4 bg-light border small mb-4">
                    <div class="fw-bold text-dark mb-1">Requisitos de contraseña del docente:</div>
                    <div class="row g-1">
                        <div class="col-6" id="reqLen">⚪ Mínimo 8 caracteres</div>
                        <div class="col-6" id="reqUpper">⚪ Al menos 1 mayúscula (A-Z)</div>
                        <div class="col-6" id="reqLower">⚪ Al menos 1 minúscula (a-z)</div>
                        <div class="col-6" id="reqNum">⚪ Al menos 1 número (0-9)</div>
                        <div class="col-12 mt-1" id="reqMatch">⚪ Las contraseñas deben coincidir</div>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-success btn-lg btn-aventura">
                        <i class="bi bi-person-plus-fill me-1"></i> Registrarme y Crear Mis Clases
                    </button>
                </div>
            </form>

            <div class="text-center pt-3 border-top">
                <span class="small text-muted">¿Ya tienes una cuenta docente?</span>
                <a href="<?= BASE_URL ?>/docente/login" class="fw-bold text-primary text-decoration-none ms-1">
                    Iniciar sesión
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function limpiarNumerosDocente(input) {
    var orig = input.value;
    var limpio = orig.replace(/[0-9]/g, '');
    var err = document.getElementById('errNombreDocente');
    if (orig !== limpio) {
        input.value = limpio;
        err.style.display = 'block';
    } else {
        err.style.display = 'none';
    }
}

function marcarReq(id, ok, texto) {
    var el = document.getElementById(id);
    if (!el) return;
    el.textContent = (ok ? '✅ ' : '⚪ ') + texto;
    el.className = el.className.replace(/text-success|text-muted/g, '').trim() + (ok ? ' text-success fw-semibold' : ' text-muted');
}

function verificarRequisitosPassword() {
    var p = document.getElementById('password').value || '';
    var c = document.getElementById('password_confirm').value || '';

    var okLen = p.length >= 8;
    var okUpper = /[A-Z]/.test(p);
    var okLower = /[a-z]/.test(p);
    var okNum = /[0-9]/.test(p);
    var okMatch = p.length > 0 && p === c;

    marcarReq('reqLen', okLen, 'Mínimo 8 caracteres');
    marcarReq('reqUpper', okUpper, 'Al menos 1 mayúscula (A-Z)');
    marcarReq('reqLower', okLower, 'Al menos 1 minúscula (a-z)');
    marcarReq('reqNum', okNum, 'Al menos 1 número (0-9)');
    marcarReq('reqMatch', okMatch, 'Las contraseñas deben coincidir');

    return okLen && okUpper && okLower && okNum && okMatch;
}

function validarRegistroDocente(e) {
    var nombre = document.getElementById('nombre_completo');
    var email = document.getElementById('usuario');
    var regexNombre = /^[A-Za-zÁÉÍÓÚáéíóúÜüÑñ\s\.]{3,120}$/;
    var regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    if (!regexNombre.test((nombre.value || '').trim())) {
        e.preventDefault();
        document.getElementById('errNombreDocente').style.display = 'block';
        nombre.focus();
        return false;
    }

    if (!regexEmail.test((email.value || '').trim())) {
        e.preventDefault();
        alert('Por favor ingresa un correo electrónico válido (ejemplo: profesor@escuela.edu.mx).');
        email.focus();
        return false;
    }

    if (!verificarRequisitosPassword()) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y coincidir en ambos campos.');
        document.getElementById('password').focus();
        return false;
    }

    return true;
}
</script>
