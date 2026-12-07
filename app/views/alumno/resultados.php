<?php
$tieneAlumnoBD = !empty($alumnoActual);
$tieneEvalFinal = $tieneAlumnoBD && $alumnoActual['mejor_porcentaje_final'] !== null;
$aprobadoFinal = $tieneAlumnoBD && (int)$alumnoActual['aprobado_desafio_final'] === 1;
?>

<!-- Encabezado de Resultados del Alumno y su Clase -->
<div class="hero-aventura p-4 p-md-5 mb-4 text-center">
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
            <i class="bi bi-trophy-fill me-1"></i> Progreso y Calificaciones del Explorador
        </span>
        <?php if ($tieneAlumnoBD): ?>
            <span class="badge bg-white text-success rounded-pill px-3 py-2 fw-bold">
                <i class="bi bi-key-fill me-1"></i> Clase: <?= SecurityHelper::e($alumnoActual['nombre_clase']) ?> (<?= SecurityHelper::e($alumnoActual['codigo_clase']) ?>)
            </span>
        <?php endif; ?>
    </div>
    <h1 class="display-6 fw-bold mb-2">
        Resultados de <span id="resultadosNombreAlumno" class="text-warning"><?= $tieneAlumnoBD ? SecurityHelper::e($alumnoActual['nombre_completo']) : 'Explorador(a)' ?></span>
    </h1>
    <p class="fs-5 mb-0 mx-auto opacity-95" style="max-width: 740px;">
        Aquí puedes consultar tus puntos acumulados en tu clase, los animales que has explorado y tu calificación oficial en el <strong>Desafío Final (Nivel Experto)</strong>.
    </p>
</div>

<!-- Resumen General del Alumno (4 Tarjetas incluyendo Calificación Desafío Final Experto) -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-aventura p-4 text-center h-100">
            <div class="fs-1 mb-1">⭐</div>
            <div class="text-muted small fw-bold text-uppercase">Puntos Totales</div>
            <div class="display-5 fw-bold text-success my-1" id="resTotalPuntos">
                <?= $tieneAlumnoBD ? (int)$alumnoActual['puntos_totales'] . ' pts' : '0 pts' ?>
            </div>
            <small class="text-muted">Guardados en tu clase</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-aventura p-4 text-center h-100">
            <div class="fs-1 mb-1">🎮</div>
            <div class="text-muted small fw-bold text-uppercase">Desafíos Completados</div>
            <div class="display-5 fw-bold text-primary my-1" id="resTotalPartidas">
                <?= $tieneAlumnoBD ? (int)$alumnoActual['partidas_jugadas'] : 0 ?>
            </div>
            <small class="text-muted">Partidas finalizadas</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-aventura p-4 text-center h-100">
            <div class="fs-1 mb-1">🦁</div>
            <div class="text-muted small fw-bold text-uppercase">Animales Explorados</div>
            <div class="display-5 fw-bold text-warning-emphasis my-1" id="resTotalFichas">
                <?= $tieneAlumnoBD ? (int)$alumnoActual['animales_vistos'] : 0 ?>
            </div>
            <small class="text-muted">Fichas consultadas</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-aventura p-4 text-center h-100 <?= $tieneEvalFinal ? ($aprobadoFinal ? 'border-success border-2' : 'border-danger border-2') : '' ?>">
            <div class="fs-1 mb-1">🎓</div>
            <div class="text-muted small fw-bold text-uppercase">Desafío Final (Experto)</div>
            <?php if ($tieneEvalFinal): ?>
                <div class="display-6 fw-bold my-1 <?= $aprobadoFinal ? 'text-success' : 'text-danger' ?>">
                    <?= number_format((float)$alumnoActual['mejor_calificacion_final'], 1) ?> / 10
                    <span class="fs-5">(<?= (int)$alumnoActual['mejor_porcentaje_final'] ?>%)</span>
                </div>
                <?php if ($aprobadoFinal): ?>
                    <span class="badge bg-success rounded-pill px-3 py-1 mx-auto mb-2">✓ APROBADO (&ge;80%)</span>
                    <div>
                        <a href="<?= BASE_URL ?>/alumno/reconocimiento" class="btn btn-sm btn-warning rounded-pill fw-bold text-dark shadow-sm">
                            <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Descargar Reconocimiento PDF
                        </a>
                    </div>
                <?php else: ?>
                    <span class="badge bg-danger rounded-pill px-3 py-1 mx-auto">NO APROBADO (&lt;80%)</span>
                <?php endif; ?>
            <?php else: ?>
                <div class="fs-5 fw-bold text-muted my-2">Sin presentar</div>
                <a href="<?= BASE_URL ?>/desafios/jugar?modalidad=desafio_final&nivel=experto&modo=10" class="btn btn-sm btn-outline-primary rounded-pill fw-bold">
                    Presentar ahora (Mín. 80%)
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Historial de Partidas del Alumno -->
<div class="card card-aventura p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h4 fw-bold text-success mb-0">
            <i class="bi bi-clock-history me-2"></i>Historial de Desafíos y Calificaciones
        </h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= BASE_URL ?>/desafios/jugar?modalidad=desafio_final&nivel=experto&modo=10" class="btn btn-primary btn-sm rounded-pill fw-bold px-3">
                <i class="bi bi-mortarboard-fill me-1"></i> Desafío Final Experto (Calificado)
            </a>
            <a href="<?= BASE_URL ?>/desafios" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark px-3">
                <i class="bi bi-controller me-1"></i> Jugar otro desafío
            </a>
        </div>
    </div>

    <?php if ($tieneAlumnoBD && !empty($partidasBD)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Modalidad del Desafío</th>
                        <th>Dificultad</th>
                        <th class="text-center">Aciertos 1er Intento</th>
                        <th class="text-center">Reintentos</th>
                        <th class="text-center">Calificación / %</th>
                        <th class="text-center">Estrellas</th>
                        <th class="text-end">Puntos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($partidasBD as $idx => $p):
                        $esEval = (int)$p['es_evaluacion_final'] === 1;
                        $aprob = (int)$p['aprobado'] === 1;
                        $estrellasHtml = str_repeat('⭐', max(1, (int)$p['estrellas']));
                    ?>
                        <tr class="<?= $esEval ? 'table-warning' : '' ?>">
                            <td class="fw-bold">#<?= count($partidasBD) - $idx ?></td>
                            <td>
                                <strong><?= SecurityHelper::e($p['nombre_modalidad']) ?></strong>
                                <?php if ($esEval): ?>
                                    <span class="badge bg-dark text-warning ms-1">Evaluación Final</span>
                                <?php endif; ?>
                                <div class="small text-muted"><?= date('d/m/Y H:i', strtotime($p['fecha_partida'])) ?></div>
                            </td>
                            <td>
                                <span class="badge <?= $p['nivel_dificultad'] === 'experto' ? 'bg-primary' : 'bg-warning text-dark' ?> rounded-pill">
                                    Nivel <?= ucfirst(SecurityHelper::e($p['nivel_dificultad'])) ?>
                                </span>
                            </td>
                            <td class="text-center fw-bold text-success">
                                <?= (int)$p['aciertos_primer_intento'] ?> / <?= (int)$p['total_reactivos'] ?>
                            </td>
                            <td class="text-center text-muted"><?= (int)$p['reintentos'] ?></td>
                            <td class="text-center">
                                <span class="fw-bold"><?= number_format((float)$p['calificacion_base10'], 1) ?> / 10</span>
                                <span class="badge bg-light text-dark border ms-1"><?= (int)$p['porcentaje'] ?>%</span>
                                <?php if ($esEval): ?>
                                    <div class="mt-1 d-flex flex-column align-items-center gap-1">
                                        <?php if ($aprob): ?>
                                            <span class="badge bg-success">APROBADO (&ge;80%)</span>
                                            <a href="<?= BASE_URL ?>/alumno/reconocimiento" class="btn btn-xs btn-warning rounded-pill fw-bold text-dark py-0 px-2" style="font-size: 0.75rem;">
                                                <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>Reconocimiento PDF
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-danger">NO APROBADO (&lt;80%)</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center fs-5"><?= $estrellasHtml ?></td>
                            <td class="text-end fw-bold text-dark">+<?= (int)$p['puntos_obtenidos'] ?> pts</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div id="contenedorTablaResultados">
            <div class="text-center py-5">
                <div class="fs-1 mb-2">🧭</div>
                <h3 class="h5 fw-bold">Todavía no has completado ningún desafío</h3>
                <p class="text-muted mb-3">¡Entra a la sección "Jugar y aprender" para ganar tus primeras estrellas y presentar el Desafío Final!</p>
                <a href="<?= BASE_URL ?>/desafios" class="btn btn-success btn-aventura">Ir a Jugar y aprender</a>
            </div>
        </div>
    <?php endif; ?>
</div>
