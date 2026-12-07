<!-- Sección 17.C: Administración de Regiones de San Luis Potosí -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Las Cuatro Regiones Tradicionales de San Luis Potosí</h5>
            <p class="text-muted small mb-0">
                Las cuatro regiones constituyen la configuración geográfica base del estado. Puedes modificar su descripción educativa, clima, color e imagen representativa.
            </p>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach ($regiones as $reg): ?>
            <div class="col-md-6">
                <div class="card h-100 border rounded-4 overflow-hidden">
                    <div class="p-3 text-white d-flex justify-content-between align-items-center" style="background-color: <?= SecurityHelper::e($reg['color_tema']) ?>;">
                        <h5 class="fw-bold mb-0"><?= SecurityHelper::e($reg['nombre']) ?></h5>
                        <span class="badge bg-white text-dark rounded-pill"><?= (int)$reg['total_animales'] ?> especies</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-3 mb-3 align-items-center">
                            <img src="<?= BASE_URL ?>/public/<?= SecurityHelper::e($reg['imagen']) ?>"
                                 alt="<?= SecurityHelper::e($reg['nombre']) ?>"
                                 class="rounded-3 border object-fit-cover"
                                 style="width: 96px; height: 72px;"
                                 onerror="this.src='<?= BASE_URL ?>/public/img/regiones/default_region.jpg'">
                            <div class="small">
                                <div><strong>Slug URL:</strong> <code><?= SecurityHelper::e($reg['slug']) ?></code></div>
                                <div><strong>Clima:</strong> <?= SecurityHelper::e($reg['clima_predominante']) ?></div>
                            </div>
                        </div>
                        <p class="small text-dark mb-2"><?= SecurityHelper::e($reg['descripcion']) ?></p>
                        <p class="small text-muted mb-3"><strong>Geografía:</strong> <?= SecurityHelper::e($reg['caracteristicas_geograficas']) ?></p>

                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                            <a href="<?= BASE_URL ?>/region/<?= SecurityHelper::e($reg['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
                                <i class="bi bi-eye me-1"></i> Ver en portal
                            </a>
                            <a href="<?= BASE_URL ?>/admin/regiones/editar/<?= (int)$reg['id'] ?>" class="btn btn-sm btn-success rounded-pill px-3">
                                <i class="bi bi-pencil-square me-1"></i> Modificar región
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
