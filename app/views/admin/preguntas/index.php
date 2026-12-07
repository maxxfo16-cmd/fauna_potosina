<!-- Sección 17.G: Administración de Preguntas y Reactivos -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1"><i class="bi bi-patch-question-fill text-primary me-2"></i>Banco de Preguntas para los Desafíos</h5>
            <p class="text-muted small mb-0">
                Total: <strong><?= (int)$stats['total'] ?></strong> preguntas (Explorador: <strong><?= (int)$stats['explorador'] ?></strong> | Experto: <strong><?= (int)$stats['experto'] ?></strong> | Activas: <strong><?= (int)$stats['activas'] ?></strong>).
            </p>
        </div>
        <a href="<?= BASE_URL ?>/admin/preguntas/crear" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle-fill me-1"></i> Crear Nueva Pregunta
        </a>
    </div>

    <!-- Filtros -->
    <form action="<?= BASE_URL ?>/admin/preguntas" method="GET" class="row g-2 mb-4 bg-light p-3 rounded-3 border">
        <div class="col-md-3">
            <select name="modalidad" class="form-select">
                <option value="">Todas las modalidades</option>
                <option value="adivina_animal" <?= ($filtros['modalidad'] === 'adivina_animal') ? 'selected' : '' ?>>Juego 1: Adivina el animal</option>
                <option value="que_come" <?= ($filtros['modalidad'] === 'que_come') ? 'selected' : '' ?>>Juego 2: ¿Qué come?</option>
                <option value="encuentra_habitat" <?= ($filtros['modalidad'] === 'encuentra_habitat') ? 'selected' : '' ?>>Juego 3: Encuentra su hábitat</option>
                <option value="relaciona_parejas" <?= ($filtros['modalidad'] === 'relaciona_parejas') ? 'selected' : '' ?>>Juego 4: Relaciona las parejas</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="dificultad" class="form-select">
                <option value="">Todos los niveles</option>
                <option value="explorador" <?= ($filtros['dificultad'] === 'explorador') ? 'selected' : '' ?>>Nivel Explorador (1º a 3º)</option>
                <option value="experto" <?= ($filtros['dificultad'] === 'experto') ? 'selected' : '' ?>>Nivel Experto (4º a 6º)</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="animal_id" class="form-select">
                <option value="">Todos los animales</option>
                <?php foreach ($animales as $an): ?>
                    <option value="<?= (int)$an['id'] ?>" <?= ($filtros['animal_id'] === (int)$an['id']) ? 'selected' : '' ?>>
                        <?= SecurityHelper::e($an['nombre_comun']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="estado" class="form-select">
                <option value="">Todos los estados</option>
                <option value="1" <?= ($filtros['estado'] === 1) ? 'selected' : '' ?>>Activas</option>
                <option value="0" <?= ($filtros['estado'] === 0) ? 'selected' : '' ?>>Inactivas</option>
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-primary"><i class="bi bi-funnel-fill"></i></button>
        </div>
    </form>

    <!-- Listado de Preguntas -->
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Modalidad / Nivel</th>
                    <th>Animal</th>
                    <th>Enunciado y Explicación Educativa</th>
                    <th class="text-center">Opciones</th>
                    <th class="text-center">Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $etiquetasModalidad = [
                    'adivina_animal'    => '1. Adivina el animal',
                    'que_come'          => '2. ¿Qué come?',
                    'encuentra_habitat' => '3. Encuentra su hábitat',
                    'relaciona_parejas' => '4. Relaciona las parejas'
                ];
                ?>
                <?php foreach ($preguntas as $p): ?>
                    <tr>
                        <td class="text-muted small">#<?= (int)$p['id'] ?></td>
                        <td>
                            <div class="fw-bold small text-dark"><?= SecurityHelper::e($etiquetasModalidad[$p['modalidad']] ?? $p['modalidad']) ?></div>
                            <?php if ($p['nivel_dificultad'] === 'explorador'): ?>
                                <span class="badge bg-warning text-dark">Explorador</span>
                            <?php else: ?>
                                <span class="badge bg-primary">Experto</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="small fw-semibold"><?= SecurityHelper::e($p['animal_nombre'] ?? 'Varios (Parejas)') ?></span>
                        </td>
                        <td>
                            <div class="fw-semibold small text-dark mb-1"><?= SecurityHelper::e($p['enunciado']) ?></div>
                            <div class="small text-muted"><i class="bi bi-lightbulb text-warning me-1"></i><?= SecurityHelper::e($p['explicacion_educativa']) ?></div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border"><?= (int)$p['total_opciones'] ?></span>
                        </td>
                        <td class="text-center">
                            <?php if ((int)$p['activo'] === 1): ?>
                                <span class="badge bg-success">Activa</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactiva</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= BASE_URL ?>/admin/preguntas/editar/<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?= BASE_URL ?>/admin/preguntas/estado/<?= (int)$p['id'] ?>" method="POST" class="d-inline">
                                    <?= SecurityHelper::csrfField() ?>
                                    <input type="hidden" name="activo" value="<?= (int)$p['activo'] === 1 ? 0 : 1 ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-<?= (int)$p['activo'] === 1 ? 'warning' : 'success' ?>" title="Activar/Desactivar">
                                        <i class="bi bi-<?= (int)$p['activo'] === 1 ? 'pause-fill' : 'play-fill' ?>"></i>
                                    </button>
                                </form>
                                <form action="<?= BASE_URL ?>/admin/preguntas/eliminar/<?= (int)$p['id'] ?>" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar esta pregunta y sus opciones?');">
                                    <?= SecurityHelper::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
