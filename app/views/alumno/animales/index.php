<!-- Sección 9: Catálogo General de Animales con Buscador y Filtros -->
<div class="hero-aventura p-4 p-md-5 mb-4 text-center">
    <h1 class="display-6 fw-bold mb-2"><i class="bi bi-binoculars-fill me-2"></i>Catálogo de Animales de San Luis Potosí</h1>
    <p class="fs-5 mb-0 mx-auto opacity-95" style="max-width: 720px;">
        Busca tu animal favorito por su nombre o utiliza los botones de categorías para descubrir mamíferos, aves, reptiles, anfibios, peces e insectos potosinos.
    </p>
</div>

<!-- Filtros Rápidos por Categoría con Botones Grandes -->
<div class="d-flex flex-wrap gap-2 justify-content-center mb-4">
    <a href="<?= BASE_URL ?>/animales<?= !empty($filtros['region_id']) ? '?region_id=' . (int)$filtros['region_id'] : '' ?>"
       class="btn rounded-pill fw-bold <?= empty($filtros['categoria_id']) ? 'btn-success' : 'btn-outline-success bg-white' ?>">
        🐾 Todas las categorías
    </a>
    <?php foreach ($categorias as $cat): ?>
        <a href="<?= BASE_URL ?>/animales?categoria_id=<?= (int)$cat['id'] ?><?= !empty($filtros['region_id']) ? '&region_id=' . (int)$filtros['region_id'] : '' ?>"
           class="btn rounded-pill fw-bold <?= ($filtros['categoria_id'] === (int)$cat['id']) ? 'btn-success' : 'btn-outline-success bg-white' ?>">
            <i class="bi <?= SecurityHelper::e($cat['icono']) ?> me-1"></i> <?= SecurityHelper::e($cat['nombre']) ?> (<?= (int)$cat['total_especies'] ?>)
        </a>
    <?php endforeach; ?>
</div>

<!-- Barra de Búsqueda por Nombre y Región -->
<div class="card card-aventura p-3 mb-4">
    <form action="<?= BASE_URL ?>/animales" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-success"></i></span>
                <input type="text" name="q" class="form-control" placeholder="Escribe el nombre del animal (ej. Jaguar, Águila, Tortuga)..."
                       value="<?= SecurityHelper::e($filtros['q'] ?? '') ?>">
            </div>
        </div>
        <div class="col-md-3">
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
            <select name="region_id" class="form-select">
                <option value="">Todas las regiones</option>
                <?php foreach ($regiones as $reg): ?>
                    <option value="<?= (int)$reg['id'] ?>" <?= ($filtros['region_id'] === (int)$reg['id']) ? 'selected' : '' ?>>
                        <?= SecurityHelper::e($reg['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-success rounded-pill flex-grow-1 fw-bold">Buscar</button>
            <?php if (!empty($filtros['q']) || !empty($filtros['categoria_id']) || !empty($filtros['region_id'])): ?>
                <a href="<?= BASE_URL ?>/animales" class="btn btn-outline-secondary rounded-pill" title="Ver todos"><i class="bi bi-arrow-counterclockwise"></i></a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Cuadrícula de Tarjetas de Animales -->
<?php if (empty($animales)): ?>
    <div class="card card-aventura p-5 text-center">
        <div class="fs-1 mb-2">🦉</div>
        <h3 class="h5 fw-bold">No se encontraron animales con esa búsqueda</h3>
        <p class="text-muted mb-3">Prueba con otra palabra o explora el catálogo completo.</p>
        <div>
            <a href="<?= BASE_URL ?>/animales" class="btn btn-success rounded-pill px-4">Mostrar todos los animales</a>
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
                            <?= SecurityHelper::e($an['condicion_especie']) ?>
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                <i class="bi <?= SecurityHelper::e($an['categoria_icono'] ?? 'bi-feather') ?> me-1"></i>
                                <?= SecurityHelper::e($an['categoria']) ?>
                            </span>
                            <small class="text-muted fw-semibold"><?= SecurityHelper::e($an['tipo_alimentacion'] ?? '') ?></small>
                        </div>

                        <h2 class="h5 fw-bold text-dark mb-1"><?= SecurityHelper::e($an['nombre_comun']) ?></h2>
                        <p class="small text-muted fst-italic mb-2"><?= SecurityHelper::e($an['nombre_cientifico']) ?></p>

                        <p class="small text-secondary mb-3">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                            <strong>Regiones:</strong> <?= SecurityHelper::e($an['regiones_nombres'] ?: 'San Luis Potosí') ?>
                        </p>

                        <a href="<?= BASE_URL ?>/animal/<?= (int)$an['id'] ?>" class="btn btn-success btn-aventura mt-auto w-100">
                            <i class="bi bi-eye-fill me-1"></i> Conocer animal
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
