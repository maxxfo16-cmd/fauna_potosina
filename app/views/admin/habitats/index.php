<!-- Sección 17.E: Administración de Hábitats -->
<div class="row g-4">
    <!-- Formulario Agregar / Editar Hábitat -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">
                <?php if ($habitatEditar): ?>
                    <i class="bi bi-pencil-square text-primary me-2"></i>Editar Hábitat
                <?php else: ?>
                    <i class="bi bi-plus-circle-fill text-success me-2"></i>Nuevo Hábitat
                <?php endif; ?>
            </h5>

            <form action="<?= $habitatEditar ? BASE_URL . '/admin/habitats/actualizar/' . (int)$habitatEditar['id'] : BASE_URL . '/admin/habitats/guardar' ?>" method="POST" enctype="multipart/form-data">
                <?= SecurityHelper::csrfField() ?>

                <div class="mb-3">
                    <label for="nombre" class="form-label fw-semibold">Nombre del hábitat *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required maxlength="100"
                           value="<?= SecurityHelper::e($habitatEditar['nombre'] ?? '') ?>" placeholder="Ej. Bosque de niebla">
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label fw-semibold">Descripción del ecosistema *</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required
                              placeholder="Describe cómo es este ecosistema en San Luis Potosí..."><?= SecurityHelper::e($habitatEditar['descripcion'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="imagen" class="form-label fw-semibold">Imagen representativa (opcional)</label>
                    <input type="file" class="form-control" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-<?= $habitatEditar ? 'primary' : 'success' ?> rounded-pill">
                        <i class="bi bi-check2-circle me-1"></i> <?= $habitatEditar ? 'Actualizar Hábitat' : 'Guardar Hábitat' ?>
                    </button>
                    <?php if ($habitatEditar): ?>
                        <a href="<?= BASE_URL ?>/admin/habitats" class="btn btn-light border rounded-pill">Cancelar edición</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Listado de Hábitats -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-tree-fill text-success me-2"></i>Hábitats y Ecosistemas Registrados</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Hábitat</th>
                            <th>Descripción</th>
                            <th class="text-center">Especies</th>
                            <th class="text-center">Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($habitats as $hab): ?>
                            <tr>
                                <td>
                                    <strong><?= SecurityHelper::e($hab['nombre']) ?></strong>
                                    <div class="small text-muted"><code><?= SecurityHelper::e($hab['slug']) ?></code></div>
                                </td>
                                <td class="small text-muted"><?= SecurityHelper::e($hab['descripcion']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success-subtle text-success rounded-pill"><?= (int)$hab['total_especies'] ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ((int)$hab['activo'] === 1): ?>
                                        <span class="badge bg-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="<?= BASE_URL ?>/admin/habitats?editar=<?= (int)$hab['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="<?= BASE_URL ?>/admin/habitats/estado/<?= (int)$hab['id'] ?>" method="POST" class="d-inline">
                                            <?= SecurityHelper::csrfField() ?>
                                            <input type="hidden" name="activo" value="<?= (int)$hab['activo'] === 1 ? 0 : 1 ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-<?= (int)$hab['activo'] === 1 ? 'warning' : 'success' ?>" title="Activar/Desactivar">
                                                <i class="bi bi-<?= (int)$hab['activo'] === 1 ? 'pause-fill' : 'play-fill' ?>"></i>
                                            </button>
                                        </form>
                                        <?php if ((int)$hab['total_especies'] === 0): ?>
                                            <form action="<?= BASE_URL ?>/admin/habitats/eliminar/<?= (int)$hab['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este hábitat?');">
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
