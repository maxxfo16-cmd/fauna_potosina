<?php
$tieneAlumnoBD = !empty($alumnoActual);
?>

<!-- 1. PANTALLA DE SELECCIÓN DE ROL: ALUMNO (CON CÓDIGO DE CLASE) O DOCENTE -->
<section id="vistaBienvenida" class="py-2" style="<?= $tieneAlumnoBD ? 'display: none;' : '' ?>">
    <div class="hero-aventura p-4 p-md-5 text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow mb-3" style="width: 86px; height: 86px; font-size: 2.7rem;">
            🦁
        </div>
        <h1 class="display-5 fw-bold mb-2">EXPLORADORES DE LA FAUNA POTOSINA</h1>
        <p class="fs-5 mb-3 mx-auto opacity-95" style="max-width: 740px;">
            ¡Bienvenido a la expedición por la naturaleza de <strong>San Luis Potosí</strong>! Elige cómo deseas ingresar a la plataforma:
        </p>

        <!-- Selector visual Alumno vs Docente -->
        <div class="d-inline-flex bg-white p-2 rounded-pill shadow-sm gap-2 mb-4">
            <button type="button" id="btnTabAlumno" class="btn btn-warning rounded-pill fw-bold px-4 py-2 text-dark" onclick="cambiarModoIngreso('alumno')">
                <i class="bi bi-backpack2-fill me-1"></i> Ingresar como Alumno(a)
            </button>
            <button type="button" id="btnTabDocente" class="btn btn-light rounded-pill fw-bold px-4 py-2 text-primary" onclick="cambiarModoIngreso('docente')">
                <i class="bi bi-easel2-fill me-1"></i> Ingresar como Docente
            </button>
        </div>

        <div class="row justify-content-center g-4 text-start">
            <!-- PANEL A: INGRESO DE ALUMNO CON SUS DATOS Y CÓDIGO DE CLASE -->
            <div class="col-lg-6" id="panelIngresoAlumno">
                <div class="card card-aventura text-dark p-4 p-md-5 shadow-lg h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="bg-warning-subtle text-warning-emphasis rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 56px; height: 56px; font-size: 1.8rem;">
                            🎒
                        </span>
                        <div>
                            <h2 class="h4 fw-bold text-success mb-0">Ingreso para Alumnos</h2>
                            <small class="text-muted">Escribe tus datos y el código de clase de tu profesor(a)</small>
                        </div>
                    </div>

                    <form id="formIngresoAlumno" action="<?= BASE_URL ?>/alumno/ingresar" method="POST" onsubmit="return validarFormularioAlumno(event)">
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="inputNombreAlumno" class="form-label fw-bold text-dark">Nombre(s) *</label>
                                <input type="text"
                                       id="inputNombreAlumno"
                                       name="nombre"
                                       class="form-control form-control-lg border-2 rounded-3"
                                       placeholder="Ej. Sofía"
                                       maxlength="80"
                                       pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ\s'-]{2,80}"
                                       title="Solo letras y espacios, sin números ni símbolos"
                                       oninput="limpiarNumerosEnNombre(this, 'errNombreAlumno')"
                                       required>
                                <div id="errNombreAlumno" class="text-danger small fw-semibold mt-1" style="display: none;">
                                    Solo se permiten letras (sin números).
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label for="inputApellidosAlumno" class="form-label fw-bold text-dark">Apellidos *</label>
                                <input type="text"
                                       id="inputApellidosAlumno"
                                       name="apellidos"
                                       class="form-control form-control-lg border-2 rounded-3"
                                       placeholder="Ej. Ramírez López"
                                       maxlength="100"
                                       pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ\s'-]{2,100}"
                                       title="Solo letras y espacios, sin números ni símbolos"
                                       oninput="limpiarNumerosEnNombre(this, 'errApellidosAlumno')"
                                       required>
                                <div id="errApellidosAlumno" class="text-danger small fw-semibold mt-1" style="display: none;">
                                    Solo se permiten letras (sin números).
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="inputCodigoClase" class="form-label fw-bold text-primary">
                                <i class="bi bi-key-fill me-1"></i> Código de Clase *
                            </label>
                            <input type="text"
                                   id="inputCodigoClase"
                                   name="codigo_clase"
                                   class="form-control form-control-lg border-2 border-primary rounded-3 text-center fw-bold text-uppercase font-monospace fs-4"
                                   placeholder="Ej. SLP-2025"
                                   value="SLP-2025"
                                   maxlength="20"
                                   required>
                            <div class="form-text text-muted mt-1">
                                <i class="bi bi-info-circle me-1"></i>Si ya habías entrado antes a esta clase con tu mismo nombre y apellidos, recuperarás tus puntos y progreso automáticamente.
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-lg btn-aventura text-dark fs-5">
                                <i class="bi bi-rocket-takeoff-fill me-2"></i> ¡Entrar a mi Clase y Comenzar!
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- PANEL B: INGRESO DE DOCENTE (CREAR CÓDIGOS DE CLASE Y VER PROGRESO) -->
            <div class="col-lg-6" id="panelIngresoDocente" style="display: none;">
                <div class="card card-aventura text-dark p-4 p-md-5 shadow-lg h-100 border-primary border-2">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 56px; height: 56px; font-size: 1.8rem;">
                            👩‍🏫
                        </span>
                        <div>
                            <h2 class="h4 fw-bold text-primary mb-0">Ingreso para Docentes</h2>
                            <small class="text-muted">Crea códigos de clase y supervisa el progreso y calificación de tus alumnos</small>
                        </div>
                    </div>

                    <form action="<?= BASE_URL ?>/docente/login" method="POST" class="mb-3">
                        <?= SecurityHelper::csrfField() ?>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Usuario o Correo del Docente *</label>
                            <input type="text" name="usuario" class="form-control form-control-lg rounded-3" placeholder="Ej. docente" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Contraseña *</label>
                            <input type="password" name="password" class="form-control form-control-lg rounded-3" placeholder="••••••••" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg btn-aventura">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar Sesión como Docente
                            </button>
                        </div>
                    </form>

                    <div class="p-3 rounded-4 bg-light border small text-muted mb-3">
                        <strong><i class="bi bi-key-fill text-primary me-1"></i>Acceso rápido docente de prueba:</strong><br>
                        Usuario: <code>docente</code> &bull; Contraseña: <code>DocenteSLP2025!</code>
                    </div>

                    <div class="text-center pt-2 border-top">
                        <span class="small text-muted">¿Eres un nuevo profesor(a)?</span>
                        <a href="<?= BASE_URL ?>/docente/registro" class="btn btn-outline-primary btn-sm rounded-pill fw-bold ms-2">
                            <i class="bi bi-person-plus-fill me-1"></i> Crear cuenta docente
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. PANTALLA PRINCIPAL DEL ALUMNO (Visible cuando ingresó con su nombre y código de clase) -->
<section id="vistaPantallaPrincipal" style="<?= $tieneAlumnoBD ? '' : 'display: none;' ?>">
    <!-- Saludo Personalizado, Datos de su Clase y Resumen de Puntos -->
    <div class="hero-aventura p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
                        <i class="bi bi-key-fill me-1"></i> Código de Clase: <?= SecurityHelper::e($alumnoActual['codigo_clase'] ?? 'SLP-2025') ?>
                    </span>
                    <?php if (!empty($alumnoActual['nombre_clase'])): ?>
                        <span class="badge bg-white text-success rounded-pill px-3 py-2 fw-bold">
                            <i class="bi bi-easel2-fill me-1"></i> <?= SecurityHelper::e($alumnoActual['nombre_clase']) ?>
                        </span>
                    <?php endif; ?>
                    <?php if (!empty($alumnoActual['docente_nombre'])): ?>
                        <span class="badge bg-info text-dark rounded-pill px-3 py-2 fw-semibold">
                            Docente: <?= SecurityHelper::e($alumnoActual['docente_nombre']) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="display-6 fw-bold mb-2">
                    ¡Hola, <span id="saludoNombreAlumno" class="text-warning"><?= SecurityHelper::e($alumnoActual['nombre_completo'] ?? 'Explorador') ?></span>! 👋
                </h1>
                <p class="fs-5 mb-0 opacity-95">
                    Tu progreso y tus puntos se guardan automáticamente en la clase de tu profesor(a). ¡Explora las 4 regiones de San Luis Potosí y supera el <strong>Desafío Final en Nivel Experto</strong> con al menos <strong>80%</strong> para aprobar!
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="bg-white text-dark rounded-4 p-3 d-inline-block text-center shadow" style="min-width: 240px;">
                    <div class="small text-muted fw-bold text-uppercase">Tus Puntos en la Clase</div>
                    <div class="display-5 fw-bold text-success my-1">
                        <i class="bi bi-star-fill text-warning me-1"></i><span id="panelPuntosAcumulados"><?= (int)($alumnoActual['puntos_totales'] ?? 0) ?></span>
                    </div>
                    <div class="small text-muted mb-1">
                        Animales conocidos: <strong id="panelAnimalesVistos"><?= (int)($alumnoActual['animales_vistos'] ?? 0) ?></strong> / <?= (int)$totalAnimales ?>
                    </div>
                    <?php if (isset($alumnoActual['mejor_porcentaje_final']) && $alumnoActual['mejor_porcentaje_final'] !== null): ?>
                        <div class="mt-2 pt-2 border-top small">
                            <div><strong>Desafío Final (Experto):</strong> <?= number_format((float)$alumnoActual['mejor_calificacion_final'], 1) ?> / 10 (<?= (int)$alumnoActual['mejor_porcentaje_final'] ?>%)</div>
                            <?php if ((int)$alumnoActual['aprobado_desafio_final'] === 1): ?>
                                <span class="badge bg-success rounded-pill mt-1">✓ APROBADO (&ge;80%)</span>
                            <?php else: ?>
                                <span class="badge bg-danger rounded-pill mt-1">NO APROBADO (&lt;80%)</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Cuatro Botones Principales de Navegación Libre -->
    <div class="row g-4 mb-5">
        <div class="col-sm-6 col-lg-3">
            <div class="card card-aventura h-100 p-4 text-center border-success border-opacity-50">
                <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center bg-success-subtle text-success" style="width: 72px; height: 72px; font-size: 2rem;">
                    🗺️
                </div>
                <h3 class="h5 fw-bold">Explorar regiones</h3>
                <p class="small text-muted mb-3">Viaja por el Altiplano, Centro, Media y Huasteca para conocer sus especies.</p>
                <a href="<?= BASE_URL ?>/regiones" class="btn btn-success btn-aventura mt-auto w-100">
                    <i class="bi bi-compass me-1"></i> Explorar regiones
                </a>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card card-aventura h-100 p-4 text-center border-warning">
                <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center bg-warning-subtle text-warning-emphasis" style="width: 72px; height: 72px; font-size: 2rem;">
                    🎮
                </div>
                <h3 class="h5 fw-bold">Jugar y aprender</h3>
                <p class="small text-muted mb-3">Participa en los 5 desafíos interactivos y presenta el Desafío Final Experto.</p>
                <a href="<?= BASE_URL ?>/desafios" class="btn btn-warning btn-aventura text-dark mt-auto w-100">
                    <i class="bi bi-controller me-1"></i> Jugar y aprender
                </a>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card card-aventura h-100 p-4 text-center border-info">
                <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center bg-info-subtle text-info-emphasis" style="width: 72px; height: 72px; font-size: 2rem;">
                    🏆
                </div>
                <h3 class="h5 fw-bold">Mis resultados</h3>
                <p class="small text-muted mb-3">Consulta tus puntos en la clase, tu historial y tu calificación del Desafío Final.</p>
                <a href="<?= BASE_URL ?>/resultados" class="btn btn-info btn-aventura text-white mt-auto w-100" style="background-color: #0284c7;">
                    <i class="bi bi-trophy-fill me-1"></i> Mis resultados
                </a>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card card-aventura h-100 p-4 text-center border-danger border-opacity-25">
                <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center bg-danger-subtle text-danger" style="width: 72px; height: 72px; font-size: 2rem;">
                    🏕️
                </div>
                <h3 class="h5 fw-bold">Cambiar usuario</h3>
                <p class="small text-muted mb-3">Tu progreso queda guardado en tu clase. Sal para que entre otro compañero o el docente.</p>
                <button type="button" class="btn btn-outline-danger btn-aventura mt-auto w-100"
                        onclick="if(confirm('¿Deseas salir de tu sesión actual? Tus puntos y calificaciones ya quedaron guardados en la clase de tu profesor(a).')) { FaunaSession.terminarAventura('<?= BASE_URL ?>'); }">
                    <i class="bi bi-box-arrow-right me-1"></i> Salir / Cambiar usuario
                </button>
            </div>
        </div>
    </div>

    <!-- Acceso Rápido a las 4 Regiones Tradicionales -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold text-success mb-0">
            <i class="bi bi-pin-map-fill text-danger me-2"></i>Las 4 Regiones de San Luis Potosí
        </h2>
        <a href="<?= BASE_URL ?>/animales" class="btn btn-outline-success rounded-pill btn-sm fw-bold">
            <i class="bi bi-binoculars me-1"></i> Ver los <?= (int)$totalAnimales ?> animales del catálogo
        </a>
    </div>

    <div class="row g-4">
        <?php
        $emojisRegion = [
            'altiplano' => '🌵',
            'centro'    => '🌲',
            'media'     => '💧',
            'huasteca'  => '🦜'
        ];
        foreach ($regiones as $reg):
            $emoji = $emojisRegion[$reg['slug']] ?? '🐾';
        ?>
            <div class="col-md-6 col-xl-3">
                <div class="card card-aventura h-100 overflow-hidden">
                    <div class="p-3 text-white d-flex justify-content-between align-items-center" style="background-color: <?= SecurityHelper::e($reg['color_tema']) ?>;">
                        <span class="fs-3"><?= $emoji ?></span>
                        <span class="badge bg-white text-dark rounded-pill fw-bold">
                            <?= (int)$reg['total_animales'] ?> animales
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 fw-bold text-dark"><?= SecurityHelper::e($reg['nombre']) ?></h3>
                        <p class="small text-muted flex-grow-1"><?= SecurityHelper::e($reg['descripcion']) ?></p>
                        <a href="<?= BASE_URL ?>/region/<?= SecurityHelper::e($reg['slug']) ?>" class="btn btn-outline-success rounded-pill fw-bold w-100 mt-2">
                            Explorar <?= SecurityHelper::e($reg['nombre']) ?> <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
function cambiarModoIngreso(modo) {
    var panelAlumno = document.getElementById('panelIngresoAlumno');
    var panelDocente = document.getElementById('panelIngresoDocente');
    var btnAlumno = document.getElementById('btnTabAlumno');
    var btnDocente = document.getElementById('btnTabDocente');

    if (modo === 'docente') {
        panelAlumno.style.display = 'none';
        panelDocente.style.display = 'block';
        btnDocente.className = 'btn btn-primary rounded-pill fw-bold px-4 py-2 text-white';
        btnAlumno.className = 'btn btn-light rounded-pill fw-bold px-4 py-2 text-dark';
    } else {
        panelAlumno.style.display = 'block';
        panelDocente.style.display = 'none';
        btnAlumno.className = 'btn btn-warning rounded-pill fw-bold px-4 py-2 text-dark';
        btnDocente.className = 'btn btn-light rounded-pill fw-bold px-4 py-2 text-primary';
    }
}

function limpiarNumerosEnNombre(input, idError) {
    var original = input.value;
    var limpio = original.replace(/[0-9]/g, '');
    var errEl = document.getElementById(idError);
    if (original !== limpio) {
        input.value = limpio;
        if (errEl) errEl.style.display = 'block';
    } else if (errEl) {
        errEl.style.display = 'none';
    }
}

function validarFormularioAlumno(e) {
    var nombre = document.getElementById('inputNombreAlumno');
    var apellidos = document.getElementById('inputApellidosAlumno');
    var regexSoloLetras = /^[A-Za-zÁÉÍÓÚáéíóúÜüÑñ\s'-]{2,}$/;

    if (!regexSoloLetras.test((nombre.value || '').trim())) {
        e.preventDefault();
        document.getElementById('errNombreAlumno').style.display = 'block';
        nombre.focus();
        return false;
    }
    if (!regexSoloLetras.test((apellidos.value || '').trim())) {
        e.preventDefault();
        document.getElementById('errApellidosAlumno').style.display = 'block';
        apellidos.focus();
        return false;
    }
    return true;
}
</script>
