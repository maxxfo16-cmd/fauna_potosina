<!-- Animales de una Región Específica de San Luis Potosí (Sección 8) -->
<div class="p-4 p-md-5 rounded-4 text-white mb-4 shadow" style="background-color: <?= SecurityHelper::e($region['color_tema']) ?>;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <a href="<?= BASE_URL ?>/regiones" class="btn btn-sm btn-light rounded-pill fw-bold mb-2">
                <i class="bi bi-arrow-left me-1"></i> Todas las regiones
            </a>
            <h1 class="display-6 fw-bold mb-2">Fauna de la Región <?= SecurityHelper::e($region['nombre']) ?></h1>
            <p class="mb-2 fs-5 opacity-95"><?= SecurityHelper::e($region['descripcion']) ?></p>
            <div class="small opacity-90">
                <i class="bi bi-thermometer-half me-1"></i><strong>Clima:</strong> <?= SecurityHelper::e($region['clima_predominante']) ?>
                &bull; <i class="bi bi-geo-alt-fill ms-2 me-1"></i><?= SecurityHelper::e($region['caracteristicas_geograficas']) ?>
            </div>
        </div>
        <div class="bg-white text-dark rounded-4 p-3 text-center shadow-sm" style="min-width: 170px;">
            <div class="display-6 fw-bold text-success"><?= count($animales) ?></div>
            <div class="small fw-bold text-muted">Animales en esta vista</div>
        </div>
    </div>
</div>

<!-- Selector Rápido entre las 4 Regiones -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <?php foreach ($todasLasRegiones as $r): ?>
        <a href="<?= BASE_URL ?>/region/<?= SecurityHelper::e($r['slug']) ?>"
           class="btn rounded-pill fw-bold <?= $r['slug'] === $region['slug'] ? 'btn-success' : 'btn-outline-secondary bg-white' ?>">
            Región <?= SecurityHelper::e($r['nombre']) ?> (<?= (int)$r['total_animales'] ?>)
        </a>
    <?php endforeach; ?>
</div>

<!-- Buscador por Nombre y Filtro por Categoría dentro de la Región -->
<div class="card card-aventura p-3 mb-4">
    <form action="<?= BASE_URL ?>/region/<?= SecurityHelper::e($region['slug']) ?>" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-success"></i></span>
                <input type="text" name="q" class="form-control" placeholder="Buscar animal en <?= SecurityHelper::e($region['nombre']) ?>..."
                       value="<?= SecurityHelper::e($filtros['q'] ?? '') ?>">
            </div>
        </div>
        <div class="col-md-4">
            <select name="categoria_id" class="form-select" onchange="this.form.submit()">
                <option value="">Todas las categorías de animales</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= ($filtros['categoria_id'] === (int)$cat['id']) ? 'selected' : '' ?>>
                        <?= SecurityHelper::e($cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-success rounded-pill flex-grow-1 fw-bold">Buscar</button>
            <?php if (!empty($filtros['q']) || !empty($filtros['categoria_id'])): ?>
                <a href="<?= BASE_URL ?>/region/<?= SecurityHelper::e($region['slug']) ?>" class="btn btn-outline-secondary rounded-pill">Limpiar</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Tarjetas de Animales de la Región -->
<?php if (empty($animales)): ?>
    <div class="card card-aventura p-5 text-center">
        <div class="fs-1 mb-2">🔍</div>
        <h3 class="h5 fw-bold">No encontramos animales con ese filtro en esta región</h3>
        <p class="text-muted mb-3">Intenta buscar otro nombre o mostrar todas las categorías.</p>
        <div>
            <a href="<?= BASE_URL ?>/region/<?= SecurityHelper::e($region['slug']) ?>" class="btn btn-success rounded-pill px-4">Ver todos los animales de la región</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($animales as $an): ?>
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card card-aventura h-100 d-flex flex-column">
                    <div class="position-relative">
                        <img src="<?= BASE_URL ?>/public/<?= SecurityHelper::e($an['fotografia_principal']) ?>"
                             alt="<?= SecurityHelper::e($an['nombre_comun']) ?>"
                             class="animal-card-img"
                             onerror="this.src='<?= BASE_URL ?>/public/img/animales/default_animal.jpg'">
                        <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark rounded-pill shadow-sm">
                            <?= SecurityHelper::e($an['tipo_presencia']) ?>
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column p-3">
                        <div class="mb-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                <i class="bi <?= SecurityHelper::e($an['categoria_icono'] ?? 'bi-feather') ?> me-1"></i>
                                <?= SecurityHelper::e($an['categoria']) ?>
                            </span>
                        </div>
                        <h3 class="h5 fw-bold text-dark mb-1"><?= SecurityHelper::e($an['nombre_comun']) ?></h3>
                        <p class="small text-muted fst-italic mb-2"><?= SecurityHelper::e($an['nombre_cientifico']) ?></p>
                        <?php if (!empty($an['notas_regionales'])): ?>
                            <p class="small text-secondary mb-3">
                                <i class="bi bi-pin-map-fill text-danger me-1"></i><?= SecurityHelper::e($an['notas_regionales']) ?>
                            </p>
                        <?php endif; ?>

                        <a href="<?= BASE_URL ?>/animal/<?= (int)$an['id'] ?>" class="btn btn-success btn-aventura mt-auto w-100">
                            <i class="bi bi-book-half me-1"></i> Conocer animal
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
