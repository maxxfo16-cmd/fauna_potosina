<!-- Encabezado de Bienvenida del Docente -->
<div class="p-4 p-md-5 rounded-4 text-white mb-4 shadow" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold mb-2">
                <i class="bi bi-easel2-fill me-1"></i> Gestión de Clases y Seguimiento Escolar
            </span>
            <h1 class="display-6 fw-bold mb-1">
                ¡Hola, <?= SecurityHelper::e($docente['nombre_completo']) ?>!
            </h1>
            <p class="mb-0 opacity-90 fs-5">
                <?php if (!empty($docente['escuela'])): ?>
                    <i class="bi bi-building me-1"></i><?= SecurityHelper::e($docente['escuela']) ?> &bull;
                <?php endif; ?>
                Crea códigos de clase para tus grupos y consulta en tiempo real qué alumnos han ingresado, sus puntos y su calificación en el Desafío Final (Nivel Experto).
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <button type="button" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark shadow" data-bs-toggle="modal" data-bs-target="#modalCrearClase">
                <i class="bi bi-plus-circle-fill me-1"></i> Crear Nuevo Código de Clase
            </button>
        </div>
    </div>
</div>

<!-- Tarjetas de Resumen del Docente -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-aventura p-3 text-center h-100 border-primary border-opacity-25">
            <div class="fs-2 mb-1">🏫</div>
            <div class="small text-muted fw-bold text-uppercase">Clases Creadas</div>
            <div class="display-6 fw-bold text-primary"><?= (int)$estadisticas['total_clases'] ?></div>
            <small class="text-muted">Códigos de clase</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-aventura p-3 text-center h-100 border-success border-opacity-25">
            <div class="fs-2 mb-1">👧👦</div>
            <div class="small text-muted fw-bold text-uppercase">Alumnos Inscritos</div>
            <div class="display-6 fw-bold text-success"><?= (int)$estadisticas['total_alumnos'] ?></div>
            <small class="text-muted">En todas tus clases</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-aventura p-3 text-center h-100 border-warning border-opacity-50">
            <div class="fs-2 mb-1">🎮</div>
            <div class="small text-muted fw-bold text-uppercase">Partidas Jugadas</div>
            <div class="display-6 fw-bold text-warning-emphasis"><?= (int)$estadisticas['total_partidas'] ?></div>
            <small class="text-muted">Desafíos completados</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-aventura p-3 text-center h-100 border-info border-opacity-50">
            <div class="fs-2 mb-1">🎓</div>
            <div class="small text-muted fw-bold text-uppercase">Aprobados Desafío Final</div>
            <div class="display-6 fw-bold text-info-emphasis"><?= (int)$estadisticas['alumnos_aprobados'] ?></div>
            <small class="text-muted">Nivel Experto (&ge; 80% / 8.0)</small>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Columna Izquierda: Formulario Rápido para Crear Código de Clase -->
    <div class="col-lg-4">
        <div class="card card-aventura p-4 h-100">
            <h2 class="h5 fw-bold text-primary mb-2">
                <i class="bi bi-key-fill me-1"></i> Generar Nuevo Código de Clase
            </h2>
            <p class="small text-muted mb-3">
                Crea un código para tu grupo de primaria. Los alumnos lo escribirán en la pantalla de bienvenida junto con su nombre y apellidos.
            </p>

            <form action="<?= BASE_URL ?>/docente/clases/crear" method="POST">
                <?= SecurityHelper::csrfField() ?>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Nombre de la clase o materia *</label>
                    <input type="text" name="nombre_clase" class="form-control" placeholder="Ej. Ciencias Naturales 4° A" maxlength="120" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Grado y Grupo</label>
                    <input type="text" name="grado_grupo" class="form-control" placeholder="Ej. 4° A Primaria" maxlength="60">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Código de Clase (Automático o personalizado)</label>
                    <input type="text" name="codigo_clase" class="form-control fw-bold text-uppercase text-primary"
                           value="<?= SecurityHelper::e($codigoSugerido) ?>" maxlength="20">
                    <div class="form-text">Puedes usar el código sugerido o escribir uno propio (ej. <code>4A-SLP</code>).</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Descripción breve (Opcional)</label>
                    <textarea name="descripcion" class="form-control" rows="2" placeholder="Ej. Exploración de las 4 regiones de San Luis Potosí"></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-aventura">
                        <i class="bi bi-plus-circle-fill me-1"></i> Crear Clase y Código
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Columna Derecha: Listado de Clases del Docente -->
    <div class="col-lg-8">
        <div class="card card-aventura p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold text-dark mb-0">
                    <i class="bi bi-collection-fill text-primary me-2"></i>Mis Clases y Códigos Activos
                </h2>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                    <?= count($clases) ?> clase(s)
                </span>
            </div>

            <?php if (empty($clases)): ?>
                <div class="text-center py-5">
                    <div class="fs-1 mb-2">📋</div>
                    <h3 class="h5 fw-bold">Aún no has creado ningún código de clase</h3>
                    <p class="text-muted">Usa el formulario de la izquierda para generar tu primer código y compartirlo con tus alumnos.</p>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($clases as $cl): ?>
                        <div class="col-12">
                            <div class="p-3 p-md-4 rounded-4 border bg-white shadow-sm">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                                    <div>
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <h3 class="h5 fw-bold text-dark mb-0"><?= SecurityHelper::e($cl['nombre_clase']) ?></h3>
                                            <?php if (!empty($cl['grado_grupo'])): ?>
                                                <span class="badge bg-info-subtle text-info-emphasis rounded-pill">
                                                    <?= SecurityHelper::e($cl['grado_grupo']) ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php if ((int)$cl['activo'] === 1): ?>
                                                <span class="badge bg-success-subtle text-success rounded-pill">Activa</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary rounded-pill">Inactiva</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($cl['descripcion'])): ?>
                                            <p class="small text-muted mb-2"><?= SecurityHelper::e($cl['descripcion']) ?></p>
                                        <?php endif; ?>

                                        <!-- Resumen rápido de la clase -->
                                        <div class="d-flex flex-wrap gap-3 small mt-2">
                                            <span>
                                                <i class="bi bi-people-fill text-primary me-1"></i>
                                                <strong><?= (int)$cl['total_alumnos'] ?></strong> alumno(s) inscritos
                                            </span>
                                            <span>
                                                <i class="bi bi-star-fill text-warning me-1"></i>
                                                Promedio: <strong><?= (int)$cl['promedio_puntos'] ?> pts</strong>
                                            </span>
                                            <span>
                                                <i class="bi bi-controller text-success me-1"></i>
                                                <strong><?= (int)$cl['total_partidas_clase'] ?></strong> partidas
                                            </span>
                                            <span>
                                                <i class="bi bi-award-fill text-info me-1"></i>
                                                Aprobados Desafío Final (&ge;80%): <strong><?= (int)$cl['total_aprobados_final'] ?></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Bloque del Código de Clase -->
                                    <div class="text-md-end">
                                        <div class="small text-muted fw-bold text-uppercase mb-1">Código de Clase:</div>
                                        <div class="d-inline-flex align-items-center gap-2 bg-primary-subtle border border-primary rounded-4 px-3 py-2">
                                            <span class="fs-4 fw-bold text-primary font-monospace"><?= SecurityHelper::e($cl['codigo_clase']) ?></span>
                                            <button type="button"
                                                    class="btn btn-sm btn-light rounded-pill border"
                                                    title="Copiar código"
                                                    onclick="copiarCodigoClase('<?= SecurityHelper::e($cl['codigo_clase']) ?>', this)">
                                                <i class="bi bi-clipboard"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <a href="<?= BASE_URL ?>/docente/clase/<?= (int)$cl['id'] ?>" class="btn btn-primary rounded-pill fw-bold px-4">
                                        <i class="bi bi-bar-chart-line-fill me-1"></i> Ver alumnos y su progreso (<?= (int)$cl['total_alumnos'] ?>)
                                    </a>

                                    <div class="d-flex gap-2">
                                        <form action="<?= BASE_URL ?>/docente/clases/estado/<?= (int)$cl['id'] ?>" method="POST" class="d-inline">
                                            <?= SecurityHelper::csrfField() ?>
                                            <input type="hidden" name="activo" value="<?= (int)$cl['activo'] === 1 ? 0 : 1 ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill">
                                                <?= (int)$cl['activo'] === 1 ? 'Pausar código' : 'Activar código' ?>
                                            </button>
                                        </form>

                                        <form action="<?= BASE_URL ?>/docente/clases/eliminar/<?= (int)$cl['id'] ?>" method="POST" class="d-inline"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar esta clase y el registro de sus alumnos?');">
                                            <?= SecurityHelper::csrfField() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal para Crear Clase -->
<div class="modal fade" id="modalCrearClase" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle-fill me-1"></i> Crear Nueva Clase</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASE_URL ?>/docente/clases/crear" method="POST">
                <?= SecurityHelper::csrfField() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre de la clase *</label>
                        <input type="text" name="nombre_clase" class="form-control" placeholder="Ej. Ciencias Naturales 5° B" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Grado y Grupo</label>
                        <input type="text" name="grado_grupo" class="form-control" placeholder="Ej. 5° B Primaria">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Código de Clase</label>
                        <input type="text" name="codigo_clase" class="form-control fw-bold text-uppercase" value="<?= SecurityHelper::e($codigoSugerido) ?>">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4">Crear Código de Clase</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function copiarCodigoClase(codigo, btn) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(codigo);
    }
    var original = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-check2 text-success fw-bold"></i> Copiado';
    setTimeout(function () {
        btn.innerHTML = original;
    }, 1800);
}
</script>
