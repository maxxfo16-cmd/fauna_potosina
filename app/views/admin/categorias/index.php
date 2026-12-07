<!-- Sección 17.D: Administración de Categorías -->
<div class="row g-4">
    <!-- Formulario Agregar / Editar Categoría -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">
                <?php if ($categoriaEditar): ?>
                    <i class="bi bi-pencil-square text-primary me-2"></i>Editar Categoría
                <?php else: ?>
                    <i class="bi bi-plus-circle-fill text-success me-2"></i>Nueva Categoría
                <?php endif; ?>
            </h5>

            <form action="<?= $categoriaEditar ? BASE_URL . '/admin/categorias/actualizar/' . (int)$categoriaEditar['id'] : BASE_URL . '/admin/categorias/guardar' ?>" method="POST">
                <?= SecurityHelper::csrfField() ?>

                <div class="mb-3">
                    <label for="nombre" class="form-label fw-semibold">Nombre de la categoría *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required maxlength="100"
                           value="<?= SecurityHelper::e($categoriaEditar['nombre'] ?? '') ?>" placeholder="Ej. Mamíferos">
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label fw-semibold">Descripción sencilla para primaria</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"
                              placeholder="Explica brevemente qué caracteriza a estos animales..."><?= SecurityHelper::e($categoriaEditar['descripcion'] ?? '') ?></textarea>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-7">
                        <label for="icono" class="form-label fw-semibold">Icono Bootstrap</label>
                        <select class="form-select" id="icono" name="icono">
                            <?php
                            $iconosDisponibles = [
                                'bi-shield-shaded'   => 'Mamíferos (Escudo)',
                                'bi-feather'         => 'Aves (Pluma)',
                                'bi-brightness-high' => 'Reptiles (Sol)',
                                'bi-droplet-half'    => 'Anfibios (Gota)',
                                'bi-water'           => 'Peces (Agua)',
                                'bi-bug'             => 'Insectos (Bicho)',
                                'bi-star-fill'       => 'Estrella'
                            ];
                            $iconoActual = $categoriaEditar['icono'] ?? 'bi-feather';
                            foreach ($iconosDisponibles as $clase => $etiqueta):
                            ?>
                                <option value="<?= $clase ?>" <?= $iconoActual === $clase ? 'selected' : '' ?>><?= $etiqueta ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-5">
                        <label for="orden" class="form-label fw-semibold">Orden</label>
                        <input type="number" class="form-control" id="orden" name="orden" min="1" max="99"
                               value="<?= (int)($categoriaEditar['orden'] ?? 1) ?>">
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-<?= $categoriaEditar ? 'primary' : 'success' ?> rounded-pill">
                        <i class="bi bi-check2-circle me-1"></i> <?= $categoriaEditar ? 'Actualizar Categoría' : 'Guardar Categoría' ?>
                    </button>
                    <?php if ($categoriaEditar): ?>
                        <a href="<?= BASE_URL ?>/admin/categorias" class="btn btn-light border rounded-pill">Cancelar edición</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Categorías Registradas -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-tags-fill text-success me-2"></i>Categorías Registradas</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Orden</th>
                            <th>Categoría</th>
                            <th>Descripción</th>
                            <th class="text-center">Animales</th>
                            <th class="text-center">Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categorias as $cat): ?>
                            <tr>
                                <td><span class="badge bg-light text-dark border"><?= (int)$cat['orden'] ?></span></td>
                                <td>
                                    <i class="bi <?= SecurityHelper::e($cat['icono']) ?> text-success me-1"></i>
                                    <strong><?= SecurityHelper::e($cat['nombre']) ?></strong>
                                </td>
                                <td class="small text-muted"><?= SecurityHelper::e($cat['descripcion']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill"><?= (int)$cat['total_especies'] ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ((int)$cat['activo'] === 1): ?>
                                        <span class="badge bg-success">Activa</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactiva</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="<?= BASE_URL ?>/admin/categorias?editar=<?= (int)$cat['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="<?= BASE_URL ?>/admin/categorias/estado/<?= (int)$cat['id'] ?>" method="POST" class="d-inline">
                                            <?= SecurityHelper::csrfField() ?>
                                            <input type="hidden" name="activo" value="<?= (int)$cat['activo'] === 1 ? 0 : 1 ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-<?= (int)$cat['activo'] === 1 ? 'warning' : 'success' ?>" title="Activar/Desactivar">
                                                <i class="bi bi-<?= (int)$cat['activo'] === 1 ? 'pause-fill' : 'play-fill' ?>"></i>
                                            </button>
                                        </form>
                                        <?php if ((int)$cat['total_especies'] === 0): ?>
                                            <form action="<?= BASE_URL ?>/admin/categorias/eliminar/<?= (int)$cat['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta categoría?');">
                                                <?= SecurityHelper::csrfField() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
