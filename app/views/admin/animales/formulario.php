<?php
$esEditar = ($modo === 'editar' && !empty($animal));
$actionUrl = $esEditar
    ? BASE_URL . '/admin/animales/actualizar/' . (int)$animal['id']
    : BASE_URL . '/admin/animales/guardar';
$regionesAsignadas = $animal['regiones_asignadas'] ?? [];
$habitatsIds = $animal['habitats_ids'] ?? [];
$habitatPrincipalId = $animal['habitat_principal_id'] ?? null;
?>
<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">
                <?= $esEditar ? 'Editar Ficha Educativa: ' . SecurityHelper::e($animal['nombre_comun']) : 'Registrar Nuevo Animal de San Luis Potosí' ?>
            </h5>
            <small class="text-muted">Completa todos los apartados obligatorios con lenguaje claro, verídico y amigable para niños de primaria.</small>
        </div>
        <a href="<?= BASE_URL ?>/admin/animales" class="btn btn-outline-secondary btn-sm rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Volver al listado
        </a>
    </div>

    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">
        <?= SecurityHelper::csrfField() ?>

        <!-- 1. Datos Taxonómicos y Clasificación -->
        <h6 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="bi bi-bookmark-star-fill me-1"></i>1. Identificación y Clasificación</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="nombre_comun" class="form-label fw-semibold">Nombre común *</label>
                <input type="text" class="form-control" id="nombre_comun" name="nombre_comun" required maxlength="150"
                       value="<?= SecurityHelper::e($animal['nombre_comun'] ?? '') ?>" placeholder="Ej. Perrito de la Pradera Mexicano">
            </div>
            <div class="col-md-4">
                <label for="nombre_cientifico" class="form-label fw-semibold">Nombre científico (Único) *</label>
                <input type="text" class="form-control fst-italic" id="nombre_cientifico" name="nombre_cientifico" required maxlength="150"
                       value="<?= SecurityHelper::e($animal['nombre_cientifico'] ?? '') ?>" placeholder="Ej. Cynomys mexicanus">
            </div>
            <div class="col-md-4">
                <label for="condicion_especie" class="form-label fw-semibold">Condición biogeográfica *</label>
                <select class="form-select" id="condicion_especie" name="condicion_especie" required>
                    <?php
                    $condActual = $animal['condicion_especie'] ?? 'Nativa';
                    foreach (['Nativa', 'Endémica', 'Representativa'] as $cond):
                    ?>
                        <option value="<?= $cond ?>" <?= $condActual === $cond ? 'selected' : '' ?>>Especie <?= $cond ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="categoria_id" class="form-label fw-semibold">Categoría del animal *</label>
                <select class="form-select" id="categoria_id" name="categoria_id" required>
                    <option value="">Selecciona categoría...</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= ((int)($animal['categoria_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
                            <?= SecurityHelper::e($cat['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="tipo_alimentacion_id" class="form-label fw-semibold">Tipo de alimentación *</label>
                <select class="form-select" id="tipo_alimentacion_id" name="tipo_alimentacion_id" required>
                    <option value="">Selecciona dieta...</option>
                    <?php foreach ($tiposAlimentacion as $ta): ?>
                        <option value="<?= (int)$ta['id'] ?>" <?= ((int)($animal['tipo_alimentacion_id'] ?? 0) === (int)$ta['id']) ? 'selected' : '' ?>>
                            <?= SecurityHelper::e($ta['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="estado_conservacion" class="form-label fw-semibold">Estado de conservación (NOM-059 / UICN)</label>
                <input type="text" class="form-control" id="estado_conservacion" name="estado_conservacion" maxlength="150"
                       value="<?= SecurityHelper::e($animal['estado_conservacion'] ?? '') ?>" placeholder="Ej. En Peligro de Extinción (P) - NOM-059">
            </div>
        </div>

        <!-- 2. Regiones de San Luis Potosí donde vive -->
        <h6 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="bi bi-geo-alt-fill me-1"></i>2. Región o Regiones donde Vive en San Luis Potosí *</h6>
        <div class="row g-3 mb-4">
            <?php foreach ($regiones as $reg): ?>
                <?php
                $rId = (int)$reg['id'];
                $marcada = isset($regionesAsignadas[$rId]);
                $presenciaReg = $regionesAsignadas[$rId]['tipo_presencia'] ?? 'Nativa';
                $notasReg = $regionesAsignadas[$rId]['notas'] ?? '';
                ?>
                <div class="col-md-6">
                    <div class="border rounded-3 p-3 bg-light">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="regiones[]" value="<?= $rId ?>" id="reg_<?= $rId ?>" <?= $marcada ? 'checked' : '' ?>>
                            <label class="form-check-label fw-bold" for="reg_<?= $rId ?>">
                                Región <?= SecurityHelper::e($reg['nombre']) ?>
                            </label>
                        </div>
                        <div class="row g-2">
                            <div class="col-5">
                                <select name="tipo_presencia[<?= $rId ?>]" class="form-select form-select-sm">
                                    <?php foreach (['Nativa', 'Endémica', 'Representativa'] as $tp): ?>
                                        <option value="<?= $tp ?>" <?= $presenciaReg === $tp ? 'selected' : '' ?>><?= $tp ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-7">
                                <input type="text" name="notas_region[<?= $rId ?>]" class="form-control form-control-sm"
                                       value="<?= SecurityHelper::e($notasReg) ?>" placeholder="Municipios o sierras (opcional)">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 3. Hábitats Asociados -->
        <h6 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="bi bi-tree-fill me-1"></i>3. Hábitat o Hábitats donde Habita *</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-8">
                <div class="row g-2">
                    <?php foreach ($habitats as $hab): ?>
                        <?php $hId = (int)$hab['id']; ?>
                        <div class="col-sm-6">
                            <div class="form-check border rounded-3 p-2 ps-4 bg-white">
                                <input class="form-check-input" type="checkbox" name="habitats[]" value="<?= $hId ?>" id="hab_<?= $hId ?>"
                                       <?= in_array($hId, $habitatsIds, true) ? 'checked' : '' ?>>
                                <label class="form-check-label small fw-semibold" for="hab_<?= $hId ?>">
                                    <?= SecurityHelper::e($hab['nombre']) ?>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-md-4">
                <label for="habitat_principal_id" class="form-label fw-semibold small">Hábitat principal (para juegos):</label>
                <select class="form-select" id="habitat_principal_id" name="habitat_principal_id">
                    <?php foreach ($habitats as $hab): ?>
                        <option value="<?= (int)$hab['id'] ?>" <?= ($habitatPrincipalId === (int)$hab['id']) ? 'selected' : '' ?>>
                            <?= SecurityHelper::e($hab['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- 4. Secciones Educativas de la Ficha (Sección 10) -->
        <h6 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="bi bi-card-text me-1"></i>4. Contenido Educativo de la Ficha</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="descripcion_fisica" class="form-label fw-semibold">¿Cómo soy? (Descripción física) *</label>
                <textarea class="form-control" id="descripcion_fisica" name="descripcion_fisica" rows="3" required
                          placeholder="Describe su tamaño, colores, pelaje, plumas o escamas con palabras sencillas..."><?= SecurityHelper::e($animal['descripcion_fisica'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="caracteristicas" class="form-label fw-semibold">Características principales y comportamiento *</label>
                <textarea class="form-control" id="caracteristicas" name="caracteristicas" rows="3" required
                          placeholder="Explica cómo vive, se mueve o se comporta en su entorno..."><?= SecurityHelper::e($animal['caracteristicas'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="descripcion_alimentacion" class="form-label fw-semibold">¿Qué como? (Descripción de su alimentación) *</label>
                <textarea class="form-control" id="descripcion_alimentacion" name="descripcion_alimentacion" rows="3" required
                          placeholder="Detalla qué alimentos consume en la naturaleza..."><?= SecurityHelper::e($animal['descripcion_alimentacion'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="dato_curioso" class="form-label fw-semibold">¿Sabías que...? (Dato curioso) *</label>
                <textarea class="form-control" id="dato_curioso" name="dato_curioso" rows="3" required
                          placeholder="Escribe un dato sorprendente y verdadero que despierte la curiosidad de los niños..."><?= SecurityHelper::e($animal['dato_curioso'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="consejo_proteccion" class="form-label fw-semibold">¿Cómo puedes cuidarme? (Consejo de protección) *</label>
                <textarea class="form-control" id="consejo_proteccion" name="consejo_proteccion" rows="2" required
                          placeholder="Acción concreta para que los niños y sus familias ayuden a protegerlo..."><?= SecurityHelper::e($animal['consejo_proteccion'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="fuente_informacion" class="form-label fw-semibold">Fuente de información verificada *</label>
                <textarea class="form-control" id="fuente_informacion" name="fuente_informacion" rows="2" required
                          placeholder="Ej. CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí / NOM-059-SEMARNAT"><?= SecurityHelper::e($animal['fuente_informacion'] ?? '') ?></textarea>
            </div>
        </div>

        <!-- 5. Fotografía Principal y Créditos -->
        <h6 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="bi bi-camera-fill me-1"></i>5. Fotografía Principal y Créditos</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="fotografia" class="form-label fw-semibold">Subir fotografía real (JPG, PNG, WebP)</label>
                <input type="file" class="form-control" id="fotografia" name="fotografia" accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted">Si no subes una imagen, se utilizará la fotografía actual o la predeterminada.</small>
            </div>
            <div class="col-md-4">
                <label for="autor_fotografia" class="form-label fw-semibold">Autor / Crédito de la fotografía *</label>
                <input type="text" class="form-control" id="autor_fotografia" name="autor_fotografia" required
                       value="<?= SecurityHelper::e($animal['autor_fotografia'] ?? 'Banco de Imágenes CONABIO / Naturalista México') ?>">
            </div>
            <div class="col-md-4">
                <label for="licencia_fotografia" class="form-label fw-semibold">Licencia de la fotografía *</label>
                <input type="text" class="form-control" id="licencia_fotografia" name="licencia_fotografia" required
                       value="<?= SecurityHelper::e($animal['licencia_fotografia'] ?? 'CC BY 4.0') ?>">
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center border-top pt-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1"
                       <?= ((int)($animal['activo'] ?? 1) === 1) ? 'checked' : '' ?>>
                <label class="form-check-label fw-semibold" for="activo">Animal visible para los alumnos</label>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= BASE_URL ?>/admin/animales" class="btn btn-light border rounded-pill px-4">Cancelar</a>
                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                    <i class="bi bi-check2-circle me-1"></i> <?= $esEditar ? 'Actualizar Animal' : 'Guardar Animal' ?>
                </button>
            </div>
        </div>
    </form>
</div>
