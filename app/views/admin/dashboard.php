<!-- Sección 17.A: Resumen General del Sistema -->
<div class="row g-3 mb-4">
    <!-- Total de animales únicos -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="bg-success-subtle text-success rounded-3 p-3 me-3">
                    <i class="bi bi-paw fs-3">🐾</i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Total Animales Únicos</div>
                    <div class="fs-3 fw-bold text-dark"><?= (int)$conteosAnimales['total'] ?></div>
                    <small class="text-success"><?= (int)$conteosAnimales['activos'] ?> activos</small>
                    <?php if ($conteosAnimales['inactivos'] > 0): ?>
                        <small class="text-secondary"> &bull; <?= (int)$conteosAnimales['inactivos'] ?> inactivos</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Total de fotografías -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary-subtle text-primary rounded-3 p-3 me-3">
                    <i class="bi bi-camera-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Total Fotografías</div>
                    <div class="fs-3 fw-bold text-dark"><?= (int)$totalFotos ?></div>
                    <small class="text-muted">Con autoría y licencia</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Categorías y Hábitats -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="bg-warning-subtle text-warning-emphasis rounded-3 p-3 me-3">
                    <i class="bi bi-tags-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Categorías y Hábitats</div>
                    <div class="fs-3 fw-bold text-dark"><?= (int)$totalCategorias ?> / <?= (int)$totalHabitats ?></div>
                    <small class="text-muted"><?= (int)$totalCategorias ?> categorías &bull; <?= (int)$totalHabitats ?> hábitats</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Total de preguntas -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="bg-info-subtle text-info-emphasis rounded-3 p-3 me-3">
                    <i class="bi bi-patch-question-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Total de Preguntas</div>
                    <div class="fs-3 fw-bold text-dark"><?= (int)$statsPreguntas['total'] ?></div>
                    <small class="text-success"><?= (int)$statsPreguntas['activas'] ?> activas</small>
                    <small class="text-muted"> &bull; <?= (int)$statsPreguntas['inactivas'] ?> inactivas</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Animales asociados a cada región -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Animales Asociados por Región</h5>
                <a href="<?= BASE_URL ?>/admin/regiones" class="btn btn-outline-success btn-sm rounded-pill">Gestionar regiones</a>
            </div>
            <p class="text-muted small mb-3">
                Un mismo animal puede habitar en varias regiones de San Luis Potosí sin duplicarse en el catálogo principal (Total de asignaciones regionales: <strong><?= (int)$conteosAnimales['asignaciones'] ?></strong>).
            </p>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Región Tradicional</th>
                            <th>Clima Predominante</th>
                            <th class="text-center">Especies Asociadas</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($regiones as $reg): ?>
                            <tr>
                                <td>
                                    <span class="d-inline-block rounded-circle me-2" style="width:12px;height:12px;background:<?= SecurityHelper::e($reg['color_tema']) ?>;"></span>
                                    <strong><?= SecurityHelper::e($reg['nombre']) ?></strong>
                                </td>
                                <td class="small text-muted"><?= SecurityHelper::e($reg['clima_predominante']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success rounded-pill px-3 py-2"><?= (int)$reg['total_animales'] ?> especies</span>
                                </td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>/admin/animales?region_id=<?= (int)$reg['id'] ?>" class="btn btn-sm btn-light border">Ver animales</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Desglose de preguntas por nivel y estado -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-controller text-primary me-2"></i>Banco de Preguntas por Nivel</h5>
                <a href="<?= BASE_URL ?>/admin/preguntas" class="btn btn-outline-primary btn-sm rounded-pill">Administrar</a>
            </div>
            <ul class="list-group list-group-flush mb-3">
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <div>
                        <span class="badge bg-warning text-dark me-2">Nivel Explorador</span>
                        <small class="text-muted">Primeros grados de primaria</small>
                    </div>
                    <span class="fw-bold fs-5"><?= (int)$statsPreguntas['explorador'] ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <div>
                        <span class="badge bg-primary me-2">Nivel Experto</span>
                        <small class="text-muted">Últimos grados de primaria</small>
                    </div>
                    <span class="fw-bold fs-5"><?= (int)$statsPreguntas['experto'] ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Preguntas Activas</span>
                    <span class="badge bg-success rounded-pill"><?= (int)$statsPreguntas['activas'] ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span class="text-secondary fw-semibold"><i class="bi bi-pause-circle-fill me-1"></i>Preguntas Inactivas</span>
                    <span class="badge bg-secondary rounded-pill"><?= (int)$statsPreguntas['inactivas'] ?></span>
                </li>
            </ul>

            <h6 class="fw-bold text-muted small text-uppercase mb-2">Accesos Rápidos</h6>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= BASE_URL ?>/admin/animales/crear" class="btn btn-success btn-sm rounded-pill">
                    <i class="bi bi-plus-circle me-1"></i> Nuevo Animal
                </a>
                <a href="<?= BASE_URL ?>/admin/preguntas/crear" class="btn btn-primary btn-sm rounded-pill">
                    <i class="bi bi-plus-circle me-1"></i> Nueva Pregunta
                </a>
                <a href="<?= BASE_URL ?>/admin/fotografias" class="btn btn-warning btn-sm rounded-pill">
                    <i class="bi bi-upload me-1"></i> Subir Fotografía
                </a>
            </div>
        </div>
    </div>
</div>
