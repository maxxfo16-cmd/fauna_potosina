<?php
$totalAlumnos = count($alumnos);
$sumaPuntos = 0;
$totalPartidasGrupo = 0;
$aprobadosFinal = 0;
foreach ($alumnos as $a) {
    $sumaPuntos += (int)$a['puntos_totales'];
    $totalPartidasGrupo += (int)$a['partidas_jugadas'];
    if ((int)$a['aprobado_desafio_final'] === 1) {
        $aprobadosFinal++;
    }
}
$promedioPuntos = $totalAlumnos > 0 ? round($sumaPuntos / $totalAlumnos) : 0;
?>

<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <a href="<?= BASE_URL ?>/docente/dashboard" class="btn btn-outline-primary rounded-pill fw-bold bg-white">
        <i class="bi bi-arrow-left me-1"></i> Volver a Mis Clases
    </a>
    <button type="button" class="btn btn-outline-secondary rounded-pill bg-white fw-semibold" onclick="window.location.reload()">
        <i class="bi bi-arrow-clockwise me-1"></i> Actualizar progreso en vivo
    </button>
</div>

<!-- Encabezado de la Clase con Código Destacado -->
<div class="p-4 p-md-5 rounded-4 text-white mb-4 shadow" style="background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 100%);">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
                    <i class="bi bi-mortarboard-fill me-1"></i> <?= SecurityHelper::e($clase['grado_grupo'] ?: 'Educación Primaria') ?>
                </span>
                <?php if ((int)$clase['activo'] === 1): ?>
                    <span class="badge bg-success rounded-pill px-3 py-2">Código Activo</span>
                <?php else: ?>
                    <span class="badge bg-secondary rounded-pill px-3 py-2">Código Pausado</span>
                <?php endif; ?>
            </div>
            <h1 class="display-6 fw-bold mb-1"><?= SecurityHelper::e($clase['nombre_clase']) ?></h1>
            <?php if (!empty($clase['descripcion'])): ?>
                <p class="mb-2 opacity-90 fs-5"><?= SecurityHelper::e($clase['descripcion']) ?></p>
            <?php endif; ?>
            <div class="small opacity-90">
                <i class="bi bi-person-workspace me-1"></i>Docente: <strong><?= SecurityHelper::e($clase['docente_nombre']) ?></strong>
            </div>
        </div>

        <div class="col-lg-4 text-lg-end">
            <div class="bg-white text-dark rounded-4 p-3 p-md-4 d-inline-block text-center shadow">
                <div class="small text-muted fw-bold text-uppercase">Código para que ingresen tus alumnos</div>
                <div class="display-6 fw-bold text-primary font-monospace my-1">
                    <?= SecurityHelper::e($clase['codigo_clase']) ?>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                        onclick="navigator.clipboard.writeText('<?= SecurityHelper::e($clase['codigo_clase']) ?>'); this.innerHTML='<i class=\'bi bi-check2\'></i> Código copiado';">
                    <i class="bi bi-clipboard me-1"></i> Copiar código
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Métricas del Grupo -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card card-aventura p-3 text-center h-100">
            <div class="small text-muted fw-bold text-uppercase">Alumnos en la Clase</div>
            <div class="display-6 fw-bold text-primary my-1"><?= $totalAlumnos ?></div>
            <small class="text-muted">Han ingresado con el código</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-aventura p-3 text-center h-100">
            <div class="small text-muted fw-bold text-uppercase">Promedio de Puntos</div>
            <div class="display-6 fw-bold text-warning-emphasis my-1"><?= $promedioPuntos ?> pts</div>
            <small class="text-muted">Total acumulado: <?= $sumaPuntos ?> pts</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-aventura p-3 text-center h-100">
            <div class="small text-muted fw-bold text-uppercase">Partidas Completadas</div>
            <div class="display-6 fw-bold text-success my-1"><?= $totalPartidasGrupo ?></div>
            <small class="text-muted">Por todos los alumnos del grupo</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-aventura p-3 text-center h-100">
            <div class="small text-muted fw-bold text-uppercase">Aprobados Desafío Final</div>
            <div class="display-6 fw-bold text-info-emphasis my-1"><?= $aprobadosFinal ?> / <?= $totalAlumnos ?></div>
            <small class="text-muted">Nivel Experto (Mínimo 80% / 8.0)</small>
        </div>
    </div>
</div>

<!-- Tabla de Alumnos y su Progreso -->
<div class="card card-aventura p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h4 fw-bold text-dark mb-0">
                <i class="bi bi-people-fill text-primary me-2"></i>Alumnos que han ingresado a esta clase y su progreso
            </h2>
            <p class="small text-muted mb-0">
                La calificación aprobatoria del <strong>Desafío Final (Nivel Experto)</strong> es de <strong>80% (8.0 / 10)</strong>.
            </p>
        </div>
    </div>

    <?php if (empty($alumnos)): ?>
        <div class="text-center py-5">
            <div class="fs-1 mb-2">🧑‍🎓</div>
            <h3 class="h5 fw-bold">Aún no ha ingresado ningún alumno a esta clase</h3>
            <p class="text-muted mb-0">
                Pide a tus alumnos que entren a la pantalla inicial, elijan <strong>"Soy Alumno(a)"</strong>, escriban su nombre, apellidos y el código <code><?= SecurityHelper::e($clase['codigo_clase']) ?></code>.
            </p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Alumno(a)</th>
                        <th class="text-center">Puntos Acumulados</th>
                        <th>Progreso de Exploración</th>
                        <th class="text-center">Partidas Jugadas</th>
                        <th class="text-center">Calificación Desafío Final (Experto)</th>
                        <th class="text-center">Estatus (&ge;80%)</th>
                        <th class="text-end">Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $idx => $al):
                        $totalEsp = max(1, (int)$totalAnimales);
                        $vistos = (int)$al['animales_vistos'];
                        $porcExploracion = min(100, round(($vistos / $totalEsp) * 100));
                        $tieneEvalFinal = $al['mejor_porcentaje_final'] !== null;
                        $porcFinal = $tieneEvalFinal ? (int)$al['mejor_porcentaje_final'] : null;
                        $calif10 = $tieneEvalFinal ? number_format((float)$al['mejor_calificacion_final'], 1) : null;
                        $aprobado = (int)$al['aprobado_desafio_final'] === 1;
                    ?>
                        <tr>
                            <td class="fw-bold text-muted"><?= $idx + 1 ?></td>
                            <td>
                                <div class="fw-bold text-dark fs-6">
                                    <?= SecurityHelper::e($al['nombre'] . ' ' . $al['apellidos']) ?>
                                </div>
                                <div class="small text-muted">
                                    <i class="bi bi-clock me-1"></i>Último acceso:
                                    <?= !empty($al['ultimo_acceso']) ? date('d/m/Y H:i', strtotime($al['ultimo_acceso'])) : 'Reciente' ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning text-dark fs-6 rounded-pill px-3 py-2">
                                    <i class="bi bi-star-fill me-1"></i><?= (int)$al['puntos_totales'] ?> pts
                                </span>
                            </td>
                            <td style="min-width: 190px;">
                                <div class="d-flex justify-content-between small fw-semibold mb-1">
                                    <span><?= $vistos ?> de <?= $totalEsp ?> especies</span>
                                    <span class="text-success"><?= $porcExploracion ?>%</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 10px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: <?= $porcExploracion ?>%;"></div>
                                </div>
                            </td>
                            <td class="text-center fw-bold text-primary fs-5">
                                <?= (int)$al['partidas_jugadas'] ?>
                            </td>
                            <td class="text-center">
                                <?php if ($tieneEvalFinal): ?>
                                    <div class="fw-bold fs-5 <?= $aprobado ? 'text-success' : 'text-danger' ?>">
                                        <?= $calif10 ?> / 10
                                    </div>
                                    <div class="small text-muted fw-semibold">(<?= $porcFinal ?>%)</div>
                                <?php else: ?>
                                    <span class="text-muted small">Sin presentar</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($tieneEvalFinal): ?>
                                    <?php if ($aprobado): ?>
                                        <span class="badge bg-success rounded-pill px-3 py-2">
                                            <i class="bi bi-check-circle-fill me-1"></i> APROBADO
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger rounded-pill px-3 py-2">
                                            <i class="bi bi-x-circle-fill me-1"></i> NO APROBADO (&lt;80%)
                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">
                                        Pendiente
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                    <?php if ($aprobado): ?>
                                        <a href="<?= BASE_URL ?>/docente/clase/<?= (int)$clase['id'] ?>/reconocimiento/<?= (int)$al['id'] ?>"
                                           class="btn btn-sm btn-warning rounded-pill fw-bold text-dark"
                                           title="Descargar Reconocimiento en PDF">
                                            <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Reconocimiento PDF
                                        </a>
                                    <?php endif; ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary rounded-pill fw-bold"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalAlumno<?= (int)$al['id'] ?>">
                                        <i class="bi bi-list-check me-1"></i> Ver partidas (<?= count($al['partidas']) ?>)
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($alumnos)): ?>
    <!-- Modales con el Historial de Partidas de cada Alumno (fuera de .card-aventura para evitar stacking context / parpadeo) -->
    <?php foreach ($alumnos as $al): ?>
            <div class="modal fade" id="modalAlumno<?= (int)$al['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content rounded-4">
                        <div class="modal-header bg-primary text-white rounded-top-4">
                            <div>
                                <h5 class="modal-title fw-bold mb-0">
                                    <i class="bi bi-person-badge-fill me-1"></i>
                                    Historial de <?= SecurityHelper::e($al['nombre'] . ' ' . $al['apellidos']) ?>
                                </h5>
                                <small class="opacity-90">
                                    Puntos acumulados: <?= (int)$al['puntos_totales'] ?> pts &bull;
                                    Animales explorados: <?= (int)$al['animales_vistos'] ?> / <?= (int)$totalAnimales ?>
                                </small>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <?php if (empty($al['partidas'])): ?>
                                <div class="text-center py-4 text-muted">
                                    Este alumno aún no ha finalizado ninguna partida de desafíos.
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Fecha</th>
                                                <th>Desafío</th>
                                                <th>Nivel</th>
                                                <th class="text-center">Aciertos 1er Int.</th>
                                                <th class="text-center">Porcentaje</th>
                                                <th class="text-center">Calificación</th>
                                                <th class="text-end">Puntos</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($al['partidas'] as $p):
                                                $esEval = (int)$p['es_evaluacion_final'] === 1;
                                                $aprobPartida = (int)$p['aprobado'] === 1;
                                            ?>
                                                <tr class="<?= $esEval ? 'table-warning' : '' ?>">
                                                    <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($p['fecha_partida'])) ?></td>
                                                    <td>
                                                        <strong><?= SecurityHelper::e($p['nombre_modalidad']) ?></strong>
                                                        <?php if ($esEval): ?>
                                                            <span class="badge bg-dark text-warning ms-1">Evaluación Final</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge <?= $p['nivel_dificultad'] === 'experto' ? 'bg-primary' : 'bg-warning text-dark' ?> rounded-pill">
                                                            <?= ucfirst(SecurityHelper::e($p['nivel_dificultad'])) ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center fw-bold">
                                                        <?= (int)$p['aciertos_primer_intento'] ?> / <?= (int)$p['total_reactivos'] ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-light text-dark border"><?= (int)$p['porcentaje'] ?>%</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <strong><?= number_format((float)$p['calificacion_base10'], 1) ?> / 10</strong>
                                                        <?php if ($esEval): ?>
                                                            <div>
                                                                <?php if ($aprobPartida): ?>
                                                                    <span class="badge bg-success">Aprobado (&ge;80%)</span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-danger">No aprobado (&lt;80%)</span>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-end fw-bold text-success">+<?= (int)$p['puntos_obtenidos'] ?> pts</td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
<?php endif; ?>
