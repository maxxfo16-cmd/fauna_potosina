<!-- Formulario de Edición de Región -->
<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Modificar Región: <?= SecurityHelper::e($region['nombre']) ?></h5>
            <small class="text-muted">El nombre y identificador geográfico base se conservan para mantener la estructura oficial de las 4 regiones de SLP.</small>
        </div>
        <a href="<?= BASE_URL ?>/admin/regiones" class="btn btn-outline-secondary btn-sm rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Volver a regiones
        </a>
    </div>

    <form action="<?= BASE_URL ?>/admin/regiones/actualizar/<?= (int)$region['id'] ?>" method="POST" enctype="multipart/form-data">
        <?= SecurityHelper::csrfField() ?>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nombre de la región (Base geográfica)</label>
                <input type="text" class="form-control bg-light" value="<?= SecurityHelper::e($region['nombre']) ?>" readonly>
            </div>
            <div class="col-md-3">
                <label for="color_tema" class="form-label fw-semibold">Color distintivo</label>
                <input type="color" class="form-control form-control-color w-100" id="color_tema" name="color_tema" value="<?= SecurityHelper::e($region['color_tema']) ?>">
            </div>
            <div class="col-md-3">
                <label for="clima_predominante" class="form-label fw-semibold">Clima predominante</label>
                <input type="text" class="form-control" id="clima_predominante" name="clima_predominante" value="<?= SecurityHelper::e($region['clima_predominante']) ?>" maxlength="150">
            </div>

            <div class="col-12">
                <label for="descripcion" class="form-label fw-semibold">Descripción educativa para niños de primaria *</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?= SecurityHelper::e($region['descripcion']) ?></textarea>
            </div>

            <div class="col-12">
                <label for="caracteristicas_geograficas" class="form-label fw-semibold">Características geográficas y municipios representativos</label>
                <textarea class="form-control" id="caracteristicas_geograficas" name="caracteristicas_geograficas" rows="2"><?= SecurityHelper::e($region['caracteristicas_geograficas']) ?></textarea>
            </div>

            <div class="col-md-6">
                <label for="imagen" class="form-label fw-semibold">Actualizar imagen representativa (JPG, PNG o WebP, máx. 5 MB)</label>
                <input type="file" class="form-control" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp">
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <img src="<?= BASE_URL ?>/public/<?= SecurityHelper::e($region['imagen']) ?>"
                     alt="Imagen actual"
                     class="rounded-3 border me-3"
                     style="width: 110px; height: 75px; object-fit: cover;"
                     onerror="this.src='<?= BASE_URL ?>/public/img/regiones/default_region.jpg'">
                <small class="text-muted">Ruta actual:<br><code><?= SecurityHelper::e($region['imagen']) ?></code></small>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top d-flex gap-2">
            <button type="submit" class="btn btn-success rounded-pill px-4">
                <i class="bi bi-check-lg me-1"></i> Guardar Cambios
            </button>
            <a href="<?= BASE_URL ?>/admin/regiones" class="btn btn-light border rounded-pill px-4">Cancelar</a>
        </div>
    </form>
</div>
