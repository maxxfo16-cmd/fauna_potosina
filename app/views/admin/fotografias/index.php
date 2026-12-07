<!-- Sección 17.F: Administración de Fotografías Reales -->
<div class="row g-4">
    <!-- Formulario de Subida Segura -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-2"><i class="bi bi-cloud-arrow-up-fill text-success me-2"></i>Cargar Fotografía Real</h5>
            <p class="text-muted small mb-3">
                Formatos permitidos: <strong>JPG, PNG o WebP</strong> (máx. 5 MB). Se valida el tipo real de archivo y se asigna un nombre único seguro.
            </p>

            <form action="<?= BASE_URL ?>/admin/fotografias/subir" method="POST" enctype="multipart/form-data">
                <?= SecurityHelper::csrfField() ?>

                <div class="mb-3">
                    <label for="animal_id" class="form-label fw-semibold">Animal relacionado *</label>
                    <select class="form-select" id="animal_id" name="animal_id" required>
                        <option value="">Selecciona una especie...</option>
                        <?php foreach ($animales as $an): ?>
                            <option value="<?= (int)$an['id'] ?>" <?= ($animalIdFiltro === (int)$an['id']) ? 'selected' : '' ?>>
                                <?= SecurityHelper::e($an['nombre_comun']) ?> (<?= SecurityHelper::e($an['nombre_cientifico']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="archivo" class="form-label fw-semibold">Archivo de imagen *</label>
                    <input type="file" class="form-control" id="archivo" name="archivo" accept=".jpg,.jpeg,.png,.webp" required>
                </div>

                <div class="mb-3">
                    <label for="titulo" class="form-label fw-semibold">Título o pie de foto</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" maxlength="150" placeholder="Ej. Ejemplar adulto en la Huasteca">
                </div>

                <div class="mb-3">
                    <label for="autor" class="form-label fw-semibold">Autor o fotógrafo *</label>
                    <input type="text" class="form-control" id="autor" name="autor" required maxlength="150" placeholder="Ej. Banco de Imágenes CONABIO">
                </div>

                <div class="mb-3">
                    <label for="fuente" class="form-label fw-semibold">Fuente o repositorio *</label>
                    <input type="text" class="form-control" id="fuente" name="fuente" required maxlength="255" placeholder="Ej. https://www.naturalista.mx/">
                </div>

                <div class="mb-3">
                    <label for="licencia" class="form-label fw-semibold">Licencia de uso *</label>
                    <select class="form-select" id="licencia" name="licencia" required>
                        <option value="CC BY 4.0">Creative Commons Atribución (CC BY 4.0)</option>
                        <option value="CC BY-SA 4.0">Creative Commons CompartirIgual (CC BY-SA 4.0)</option>
                        <option value="CC BY-NC 4.0">Creative Commons NoComercial (CC BY-NC 4.0)</option>
                        <option value="Dominio Público">Dominio Público (CC0 / PD)</option>
                        <option value="Fotografía Propia">Fotografía Propia / Autorizada</option>
                    </select>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="es_principal" name="es_principal" value="1" checked>
                    <label class="form-check-label small fw-semibold" for="es_principal">
                        Establecer como fotografía principal de la ficha del animal
                    </label>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success rounded-pill">
                        <i class="bi bi-upload me-1"></i> Subir y Asociar Fotografía
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Galería de Fotografías Registradas -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-images text-primary me-2"></i>Fotografías Registradas (<?= count($fotografias) ?>)</h5>
                <form action="<?= BASE_URL ?>/admin/fotografias" method="GET" class="d-flex gap-2">
                    <select name="animal_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todos los animales</option>
                        <?php foreach ($animales as $an): ?>
                            <option value="<?= (int)$an['id'] ?>" <?= ($animalIdFiltro === (int)$an['id']) ? 'selected' : '' ?>>
                                <?= SecurityHelper::e($an['nombre_comun']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($animalIdFiltro): ?>
                        <a href="<?= BASE_URL ?>/admin/fotografias" class="btn btn-sm btn-outline-secondary">Limpiar</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="row g-3">
                <?php foreach ($fotografias as $foto): ?>
                    <div class="col-md-6">
                        <div class="card h-100 border rounded-3 p-2">
                            <div class="d-flex gap-3">
                                <img src="<?= BASE_URL ?>/public/<?= SecurityHelper::e($foto['ruta_archivo']) ?>"
                                     alt="<?= SecurityHelper::e($foto['titulo']) ?>"
                                     class="rounded-2 border object-fit-cover flex-shrink-0"
                                     style="width: 100px; height: 90px;"
                                     onerror="this.src='<?= BASE_URL ?>/public/img/animales/default_animal.jpg'">
                                <div class="flex-grow-1 small">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <strong><?= SecurityHelper::e($foto['animal_nombre']) ?></strong>
                                        <?php if ((int)$foto['es_principal'] === 1): ?>
                                            <span class="badge bg-warning text-dark">Principal</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-muted"><?= SecurityHelper::e($foto['titulo']) ?></div>
                                    <div><strong>Autor:</strong> <?= SecurityHelper::e($foto['autor']) ?></div>
                                    <div><strong>Licencia:</strong> <span class="badge bg-light text-dark border"><?= SecurityHelper::e($foto['licencia']) ?></span></div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center border-top mt-2 pt-2">
                                <small class="text-muted text-truncate" style="max-width: 170px;" title="<?= SecurityHelper::e($foto['ruta_archivo']) ?>">
                                    <code><?= SecurityHelper::e($foto['ruta_archivo']) ?></code>
                                </small>
                                <div class="d-flex gap-1">
                                    <?php if ((int)$foto['es_principal'] === 0): ?>
                                        <form action="<?= BASE_URL ?>/admin/fotografias/principal/<?= (int)$foto['id'] ?>" method="POST">
                                            <?= SecurityHelper::csrfField() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-warning" title="Marcar como principal">
                                                <i class="bi bi-star-fill"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form action="<?= BASE_URL ?>/admin/fotografias/eliminar/<?= (int)$foto['id'] ?>" method="POST" onsubmit="return confirm('¿Eliminar esta fotografía?');">
                                        <?= SecurityHelper::csrfField() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar fotografía">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
