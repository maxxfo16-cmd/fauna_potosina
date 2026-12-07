<!-- Sección 10: Ficha Educativa Completa del Animal -->
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <a href="<?= BASE_URL ?>/animales" class="btn btn-outline-success rounded-pill fw-bold">
        <i class="bi bi-arrow-left me-1"></i> Volver al catálogo de animales
    </a>
    <a href="<?= BASE_URL ?>/desafios" class="btn btn-warning rounded-pill fw-bold text-dark">
        <i class="bi bi-controller me-1"></i> ¡Poner a prueba lo que aprendí!
    </a>
</div>

<!-- Encabezado y Fotografía Principal del Animal -->
<div class="card card-aventura overflow-hidden mb-4">
    <div class="row g-0">
        <!-- Columna Fotografía Real y Créditos -->
        <div class="col-lg-5 bg-light d-flex flex-column justify-content-between p-3 p-md-4 border-end">
            <div>
                <img id="fichaFotoPrincipal"
                     src="<?= BASE_URL ?>/public/<?= SecurityHelper::e($animal['fotografia_principal']) ?>"
                     alt="Fotografía de <?= SecurityHelper::e($animal['nombre_comun']) ?>"
                     class="w-100 rounded-4 border shadow-sm object-fit-cover mb-3"
                     style="max-height: 340px;"
                     onerror="this.src='<?= BASE_URL ?>/public/img/animales/default_animal.jpg'">

                <!-- Miniaturas si el administrador registró varias fotografías -->
                <?php if (!empty($animal['fotografias']) && count($animal['fotografias']) > 1): ?>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <?php foreach ($animal['fotografias'] as $foto): ?>
                            <img src="<?= BASE_URL ?>/public/<?= SecurityHelper::e($foto['ruta_archivo']) ?>"
                                 alt="<?= SecurityHelper::e($foto['titulo']) ?>"
                                 class="rounded-3 border cursor-pointer"
                                 style="width: 68px; height: 54px; object-fit: cover; cursor: pointer;"
                                 onclick="document.getElementById('fichaFotoPrincipal').src = this.src;"
                                 onerror="this.src='<?= BASE_URL ?>/public/img/animales/default_animal.jpg'">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Créditos y Licencia de la Fotografía (Obligatorio Sección 10 y 12) -->
            <div class="bg-white rounded-3 p-2 border small text-muted">
                <div><i class="bi bi-camera-fill text-success me-1"></i><strong>Crédito fotográfico:</strong> <?= SecurityHelper::e($animal['autor_fotografia']) ?></div>
                <div><i class="bi bi-award-fill text-warning me-1"></i><strong>Licencia:</strong> <?= SecurityHelper::e($animal['licencia_fotografia']) ?></div>
                <?php if ($animal['fotografia_principal'] === 'img/animales/default_animal.jpg'): ?>
                    <div class="text-secondary mt-1">
                        <i class="bi bi-info-circle me-1"></i>Imagen representativa predeterminada (puedes subir fotografías adicionales desde el panel administrativo).
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Columna Identidad Taxonómica y Regiones -->
        <div class="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-success fs-6 rounded-pill px-3 py-2">
                    <i class="bi <?= SecurityHelper::e($animal['categoria_icono'] ?? 'bi-feather') ?> me-1"></i>
                    <?= SecurityHelper::e($animal['categoria_nombre']) ?>
                </span>
                <span class="badge bg-warning text-dark fs-6 rounded-pill px-3 py-2">
                    Especie <?= SecurityHelper::e($animal['condicion_especie']) ?>
                </span>
                <?php if (!empty($animal['alimentacion_nombre'])): ?>
                    <span class="badge bg-info text-dark fs-6 rounded-pill px-3 py-2">
                        <?= SecurityHelper::e($animal['alimentacion_nombre']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <h1 class="display-5 fw-bold text-dark mb-1"><?= SecurityHelper::e($animal['nombre_comun']) ?></h1>
            <p class="fs-5 text-muted fst-italic mb-4">
                Nombre científico: <strong><?= SecurityHelper::e($animal['nombre_cientifico']) ?></strong>
            </p>

            <!-- Región o Regiones donde vive en San Luis Potosí -->
            <div class="mb-3">
                <h2 class="h6 fw-bold text-uppercase text-muted mb-2">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>Regiones de San Luis Potosí donde vive:
                </h2>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($animal['regiones'] as $reg): ?>
                        <a href="<?= BASE_URL ?>/region/<?= SecurityHelper::e($reg['slug']) ?>"
                           class="btn btn-sm text-white rounded-pill fw-bold px-3 py-2 shadow-sm"
                           style="background-color: <?= SecurityHelper::e($reg['color_tema']) ?>;">
                            <i class="bi bi-compass me-1"></i> Región <?= SecurityHelper::e($reg['nombre']) ?>
                            <span class="badge bg-white text-dark ms-1"><?= SecurityHelper::e($reg['tipo_presencia']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Estado de conservación verificado -->
            <div class="p-3 rounded-4 bg-light border mt-2">
                <div class="small fw-bold text-uppercase text-muted">Estado de Conservación Verificado:</div>
                <div class="fw-bold text-dark fs-6">
                    <i class="bi bi-shield-fill-exclamation text-danger me-1"></i>
                    <?= SecurityHelper::e($animal['estado_conservacion'] ?: 'Sin categoría de riesgo registrada') ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Secciones Educativas con Iconos y Textos Cortos (Sección 10) -->
<div class="row g-4 mb-4">
    <!-- 1. ¿Cómo soy? (Descripción física y características principales) -->
    <div class="col-md-6">
        <div class="ficha-seccion ficha-como-soy shadow-sm">
            <h2 class="h4 fw-bold text-success mb-3">
                <span class="fs-3 me-2">🔎</span>¿Cómo soy?
            </h2>
            <p class="fs-6 text-dark mb-3">
                <strong>Mi apariencia física:</strong><br>
                <?= SecurityHelper::e($animal['descripcion_fisica']) ?>
            </p>
            <p class="fs-6 text-dark mb-0">
                <strong>Mis características principales:</strong><br>
                <?= SecurityHelper::e($animal['caracteristicas']) ?>
            </p>
        </div>
    </div>

    <!-- 2. ¿Qué como? (Tipo de alimentación y descripción) -->
    <div class="col-md-6">
        <div class="ficha-seccion ficha-que-como shadow-sm">
            <h2 class="h4 fw-bold text-warning-emphasis mb-3">
                <span class="fs-3 me-2">🍎</span>¿Qué como?
            </h2>
            <div class="mb-2">
                <span class="badge bg-warning text-dark fs-6 rounded-pill px-3 py-1">
                    Soy <?= SecurityHelper::e($animal['alimentacion_nombre'] ?? 'de dieta variada') ?>
                </span>
            </div>
            <?php if (!empty($animal['alimentacion_infantil'])): ?>
                <p class="small text-muted mb-2"><?= SecurityHelper::e($animal['alimentacion_infantil']) ?></p>
            <?php endif; ?>
            <p class="fs-6 text-dark mb-0">
                <?= SecurityHelper::e($animal['descripcion_alimentacion']) ?>
            </p>
        </div>
    </div>

    <!-- 3. ¿Dónde vivo? (Hábitat o hábitats y regiones) -->
    <div class="col-md-6">
        <div class="ficha-seccion ficha-donde-vivo shadow-sm">
            <h2 class="h4 fw-bold text-primary mb-3">
                <span class="fs-3 me-2">🏞️</span>¿Dónde vivo?
            </h2>
            <p class="small text-muted fw-bold mb-2">Mis hábitats naturales en San Luis Potosí:</p>
            <ul class="list-unstyled mb-3">
                <?php foreach ($animal['habitats'] as $hab): ?>
                    <li class="mb-2 p-2 rounded-3 bg-white border">
                        <strong class="text-primary">
                            <i class="bi bi-tree-fill text-success me-1"></i><?= SecurityHelper::e($hab['nombre']) ?>
                        </strong>
                        <?php if ((int)$hab['es_principal'] === 1): ?>
                            <span class="badge bg-primary-subtle text-primary ms-1">Hábitat principal</span>
                        <?php endif; ?>
                        <div class="small text-muted"><?= SecurityHelper::e($hab['descripcion']) ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php foreach ($animal['regiones'] as $reg): ?>
                <?php if (!empty($reg['notas'])): ?>
                    <div class="small text-dark mb-1">
                        <i class="bi bi-pin-map-fill text-danger me-1"></i>
                        <strong><?= SecurityHelper::e($reg['nombre']) ?>:</strong> <?= SecurityHelper::e($reg['notas']) ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 4. ¿Sabías que...? (Dato curioso) -->
    <div class="col-md-6">
        <div class="ficha-seccion ficha-sabias-que shadow-sm">
            <h2 class="h4 fw-bold text-danger-emphasis mb-3">
                <span class="fs-3 me-2">💡</span>¿Sabías que...?
            </h2>
            <p class="fs-5 text-dark fw-semibold mb-0">
                <?= SecurityHelper::e($animal['dato_curioso']) ?>
            </p>
        </div>
    </div>

    <!-- 5. ¿Cómo puedes cuidarme? (Consejo de protección y fuente de información) -->
    <div class="col-12">
        <div class="ficha-seccion ficha-cuidarme shadow-sm">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <h2 class="h4 fw-bold text-success mb-2">
                        <span class="fs-3 me-2">💚</span>¿Cómo puedes cuidarme?
                    </h2>
                    <p class="fs-5 text-dark mb-0">
                        <?= SecurityHelper::e($animal['consejo_proteccion']) ?>
                    </p>
                </div>
                <div class="col-md-4 border-start ps-md-4">
                    <div class="small text-muted">
                        <strong><i class="bi bi-journal-check text-success me-1"></i>Fuente científica verificada:</strong><br>
                        <?= SecurityHelper::e($animal['fuente_informacion']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    FaunaSession.registrarAnimalVisto(<?= (int)$animal['id'] ?>);
});
</script>
