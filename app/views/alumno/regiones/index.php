<!-- Sección 8: Regiones de San Luis Potosí -->
<div class="hero-aventura p-4 p-md-5 mb-4 text-center">
    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold mb-2">
        <i class="bi bi-compass-fill me-1"></i> Geografía y Biodiversidad
    </span>
    <h1 class="display-6 fw-bold mb-2">Las Cuatro Regiones de San Luis Potosí</h1>
    <p class="fs-5 mb-0 mx-auto opacity-95" style="max-width: 750px;">
        Nuestro estado se divide en cuatro grandes regiones tradicionales: desde los desiertos del <strong>Altiplano</strong> hasta las selvas y cascadas de la <strong>Huasteca</strong>. ¡Selecciona una región para conocer los animales que viven en ella!
    </p>
</div>

<!-- Orientación Geográfica de las 4 Regiones (Oeste a Este) -->
<div class="card card-aventura p-4 mb-4 bg-white">
    <h2 class="h5 fw-bold text-success mb-3 text-center">
        <i class="bi bi-map-fill me-2"></i>Recorrido Geográfico por San Luis Potosí (De Poniente a Oriente)
    </h2>
    <div class="row g-3 text-center align-items-stretch">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 h-100" style="background-color: #fef3c7; border: 2px solid #f59e0b;">
                <div class="fs-2">🌵</div>
                <strong class="d-block">1. Altiplano</strong>
                <small class="text-muted">Norte y Poniente &bull; Clima seco y semidesierto</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 h-100" style="background-color: #e0f2fe; border: 2px solid #3b82f6;">
                <div class="fs-2">🌲</div>
                <strong class="d-block">2. Centro</strong>
                <small class="text-muted">Valles centrales y sierras de pino-encino</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 h-100" style="background-color: #dcfce7; border: 2px solid #10b981;">
                <div class="fs-2">💧</div>
                <strong class="d-block">3. Media</strong>
                <small class="text-muted">Cuenca central, manantiales y Media Luna</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 h-100" style="background-color: #d1fae5; border: 2px solid #059669;">
                <div class="fs-2">🦜</div>
                <strong class="d-block">4. Huasteca</strong>
                <small class="text-muted">Oriente &bull; Selvas húmedas, ríos y sótanos</small>
            </div>
        </div>
    </div>
</div>

<!-- Tarjetas Grandes de las 4 Regiones -->
<div class="row g-4">
    <?php
    $iconosRegion = [
        'altiplano' => '🌵',
        'centro'    => '🌲',
        'media'     => '💧',
        'huasteca'  => '🦜'
    ];
    foreach ($regiones as $reg):
        $icono = $iconosRegion[$reg['slug']] ?? '🐾';
    ?>
        <div class="col-md-6">
            <div class="card card-aventura h-100 overflow-hidden">
                <div class="p-4 text-white d-flex justify-content-between align-items-center" style="background-color: <?= SecurityHelper::e($reg['color_tema']) ?>;">
                    <div class="d-flex align-items-center gap-3">
                        <span class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 58px; height: 58px; font-size: 2rem;">
                            <?= $icono ?>
                        </span>
                        <div>
                            <h2 class="h3 fw-bold mb-0">Región <?= SecurityHelper::e($reg['nombre']) ?></h2>
                            <small class="opacity-90"><i class="bi bi-cloud-sun me-1"></i><?= SecurityHelper::e($reg['clima_predominante']) ?></small>
                        </div>
                    </div>
                    <span class="badge bg-white text-dark fs-6 rounded-pill px-3 py-2 shadow-sm">
                        <i class="bi bi-paw me-1">🐾</i> <?= (int)$reg['total_animales'] ?> animales
                    </span>
                </div>

                <div class="card-body p-4 d-flex flex-column">
                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-sm-4">
                            <img src="<?= BASE_URL ?>/public/<?= SecurityHelper::e($reg['imagen']) ?>"
                                 alt="Región <?= SecurityHelper::e($reg['nombre']) ?>"
                                 class="w-100 rounded-4 border shadow-sm object-fit-cover"
                                 style="height: 120px;"
                                 onerror="this.src='<?= BASE_URL ?>/public/img/regiones/default_region.jpg'">
                        </div>
                        <div class="col-sm-8">
                            <p class="mb-2 text-dark fw-semibold"><?= SecurityHelper::e($reg['descripcion']) ?></p>
                            <p class="small text-muted mb-0">
                                <i class="bi bi-geo-fill text-success me-1"></i><?= SecurityHelper::e($reg['caracteristicas_geograficas']) ?>
                            </p>
                        </div>
                    </div>

                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-bold text-success">
                            <?= (int)$reg['total_animales'] ?> especies disponibles para explorar
                        </span>
                        <a href="<?= BASE_URL ?>/region/<?= SecurityHelper::e($reg['slug']) ?>" class="btn btn-success btn-aventura">
                            Explorar región <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
