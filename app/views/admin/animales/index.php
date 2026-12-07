<!-- Sección 17.B: Administración de Animales -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1"><i class="bi bi-journals text-success me-2"></i>Catálogo de Animales de San Luis Potosí</h5>
            <p class="text-muted small mb-0">Registra, consulta, busca, filtra, edita, activa/desactiva o elimina especies verificadas.</p>
        </div>
        <a href="<?= BASE_URL ?>/admin/animales/crear" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle-fill me-1"></i> Registrar Nuevo Animal
        </a>
    </div>

    <!-- Buscador y Filtros -->
    <form action="<?= BASE_URL ?>/admin/animales" method="GET" class="row g-2 mb-4 bg-light p-3 rounded-3 border">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control" placeholder="Buscar por nombre común o científico..."
                   value="<?= SecurityHelper::e($filtros['q'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <select name="region_id" class="form-select">
                <option value="">Todas las regiones</option>
                <?php foreach ($regiones as $reg): ?>
                    <option value="<?= (int)$reg['id'] ?>" <?= ($filtros['region_id'] === (int)$reg['id']) ? 'selected' : '' ?>>
                        Región <?= SecurityHelper::e($reg['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="categoria_id" class="form-select">
                <option value="">Todas las categorías</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= ($filtros['categoria_id'] === (int)$cat['id']) ? 'selected' : '' ?>>
                        <?= SecurityHelper::e($cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="estado" class="form-select">
                <option value="">Todos los estados</option>
                <option value="1" <?= ($filtros['estado'] === 1) ? 'selected' : '' ?>>Activos</option>
                <option value="0" <?= ($filtros['estado'] === 0) ? 'selected' : '' ?>>Inactivos</option>
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-primary" title="Filtrar"><i class="bi bi-search"></i></button>
        </div>
    </form>

    <!-- Tabla de Especies -->
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Fotografía</th>
                    <th>Nombre Común y Científico</th>
                    <th>Categoría / Dieta</th>
                    <th>Regiones en SLP</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($animales)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No se encontraron animales con los criterios seleccionados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($animales as $an): ?>
                        <tr>
                            <td class="text-muted small">#<?= (int)$an['id'] ?></td>
                            <td>
                                <img src="<?= BASE_URL ?>/public/<?= SecurityHelper::e($an['fotografia_principal']) ?>"
                                     alt="<?= SecurityHelper::e($an['nombre_comun']) ?>"
                                     class="rounded-3 border object-fit-cover"
                                     style="width: 58px; height: 48px;"
                                     onerror="this.src='<?= BASE_URL ?>/public/img/animales/default_animal.jpg'">
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= SecurityHelper::e($an['nombre_comun']) ?></div>
                                <div class="small text-muted fst-italic"><?= SecurityHelper::e($an['nombre_cientifico']) ?></div>
                                <span class="badge bg-light text-secondary border small"><?= SecurityHelper::e($an['condicion_especie']) ?></span>
                            </td>
                            <td>
                                <div class="small fw-semibold"><?= SecurityHelper::e($an['categoria_nombre']) ?></div>
                                <small class="text-muted"><?= SecurityHelper::e($an['alimentacion_nombre'] ?? 'N/D') ?></small>
                            </td>
                            <td>
                                <small class="text-dark"><?= SecurityHelper::e($an['regiones_nombres'] ?: 'Sin región') ?></small>
                            </td>
                            <td>
                                <?php if ((int)$an['activo'] === 1): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= BASE_URL ?>/animal/<?= (int)$an['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Ver ficha pública">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/admin/animales/editar/<?= (int)$an['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar ficha">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= BASE_URL ?>/admin/animales/estado/<?= (int)$an['id'] ?>" method="POST" class="d-inline">
                                        <?= SecurityHelper::csrfField() ?>
                                        <input type="hidden" name="activo" value="<?= (int)$an['activo'] === 1 ? 0 : 1 ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-<?= (int)$an['activo'] === 1 ? 'warning' : 'success' ?>" title="Activar/Desactivar">
                                            <i class="bi bi-<?= (int)$an['activo'] === 1 ? 'pause-fill' : 'play-fill' ?>"></i>
                                        </button>
                                    </form>
                                    <form action="<?= BASE_URL ?>/admin/animales/eliminar/<?= (int)$an['id'] ?>" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Estás seguro de eliminar a <?= SecurityHelper::e(addslashes($an['nombre_comun'])) ?>? Esta acción no se puede deshacer.');">
                                        <?= SecurityHelper::csrfField() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar animal">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
