<?php
$esEditar = ($modo === 'editar' && !empty($pregunta));
$actionUrl = $esEditar
    ? BASE_URL . '/admin/preguntas/actualizar/' . (int)$pregunta['id']
    : BASE_URL . '/admin/preguntas/guardar';
$modalidadActual = $pregunta['modalidad'] ?? 'adivina_animal';
$opcionesActuales = $pregunta['opciones'] ?? [];

// Preparar parejas si es relaciona_parejas
$parejasGuardadas = [];
if ($modalidadActual === 'relaciona_parejas' && !empty($opcionesActuales)) {
    $grupos = [];
    foreach ($opcionesActuales as $op) {
        $clave = $op['pareja_clave'] ?? 'P1';
        $grupos[$clave][] = $op['texto'];
    }
    foreach ($grupos as $items) {
        if (count($items) >= 2) {
            $parejasGuardadas[] = ['izq' => $items[0], 'der' => $items[1]];
        }
    }
}
?>
<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1"><?= $esEditar ? 'Editar Pregunta #' . (int)$pregunta['id'] : 'Crear Nueva Pregunta Educativa' ?></h5>
            <small class="text-muted">Recuerda que el Juego 5 (Desafío Final) integra automáticamente las preguntas activas de las modalidades 1, 2 y 3.</small>
        </div>
        <a href="<?= BASE_URL ?>/admin/preguntas" class="btn btn-outline-secondary btn-sm rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Volver a preguntas
        </a>
    </div>

    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">
        <?= SecurityHelper::csrfField() ?>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="modalidad" class="form-label fw-semibold">Modalidad del juego *</label>
                <select class="form-select" id="modalidad" name="modalidad" required onchange="alternarTipoOpciones()">
                    <option value="adivina_animal" <?= $modalidadActual === 'adivina_animal' ? 'selected' : '' ?>>Juego 1: Adivina el animal</option>
                    <option value="que_come" <?= $modalidadActual === 'que_come' ? 'selected' : '' ?>>Juego 2: ¿Qué come?</option>
                    <option value="encuentra_habitat" <?= $modalidadActual === 'encuentra_habitat' ? 'selected' : '' ?>>Juego 3: Encuentra su hábitat</option>
                    <option value="relaciona_parejas" <?= $modalidadActual === 'relaciona_parejas' ? 'selected' : '' ?>>Juego 4: Relaciona las parejas</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="nivel_dificultad" class="form-label fw-semibold">Nivel de dificultad *</label>
                <select class="form-select" id="nivel_dificultad" name="nivel_dificultad" required>
                    <option value="explorador" <?= ($pregunta['nivel_dificultad'] ?? 'explorador') === 'explorador' ? 'selected' : '' ?>>Nivel Explorador (1º a 3º de primaria)</option>
                    <option value="experto" <?= ($pregunta['nivel_dificultad'] ?? '') === 'experto' ? 'selected' : '' ?>>Nivel Experto (4º a 6º de primaria)</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="animal_id" class="form-label fw-semibold">Animal relacionado</label>
                <select class="form-select" id="animal_id" name="animal_id">
                    <option value="">-- Sin animal específico (o grupal) --</option>
                    <?php foreach ($animales as $an): ?>
                        <option value="<?= (int)$an['id'] ?>" <?= ((int)($pregunta['animal_id'] ?? 0) === (int)$an['id']) ? 'selected' : '' ?>>
                            <?= SecurityHelper::e($an['nombre_comun']) ?> (<?= SecurityHelper::e($an['nombre_cientifico']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12">
                <label for="enunciado" class="form-label fw-semibold">Enunciado de la pregunta *</label>
                <textarea class="form-control" id="enunciado" name="enunciado" rows="2" required
                          placeholder="Escribe una pregunta clara y comprensible para alumnos de primaria..."><?= SecurityHelper::e($pregunta['enunciado'] ?? '') ?></textarea>
            </div>

            <div class="col-md-8">
                <label for="explicacion_educativa" class="form-label fw-semibold">Explicación educativa (se muestra al responder o equivocarse) *</label>
                <textarea class="form-control" id="explicacion_educativa" name="explicacion_educativa" rows="2" required
                          placeholder="Ej. El jaguar se alimenta de otros animales; por eso es carnívoro."><?= SecurityHelper::e($pregunta['explicacion_educativa'] ?? '') ?></textarea>
            </div>

            <div class="col-md-4">
                <label for="imagen_apoyo" class="form-label fw-semibold">Imagen de apoyo (opcional)</label>
                <input type="file" class="form-control" id="imagen_apoyo" name="imagen_apoyo" accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted">Si eliges un animal, se usará automáticamente su foto principal.</small>
            </div>
        </div>

        <!-- Bloque A: Opciones Múltiples (Modalidades 1, 2 y 3) -->
        <div id="bloqueOpcionMultiple" class="border rounded-4 p-4 bg-light mb-4">
            <h6 class="fw-bold text-primary mb-2"><i class="bi bi-list-check me-2"></i>Opciones de Respuesta Múltiple</h6>
            <p class="small text-muted mb-3">Ingresa las 4 opciones y marca con el botón circular cuál es la <strong>respuesta correcta</strong>.</p>

            <?php for ($i = 0; $i < 4; $i++): ?>
                <?php
                $textoOp = ($modalidadActual !== 'relaciona_parejas' && isset($opcionesActuales[$i])) ? $opcionesActuales[$i]['texto'] : '';
                $esCorr = ($modalidadActual !== 'relaciona_parejas' && isset($opcionesActuales[$i])) ? ((int)$opcionesActuales[$i]['es_correcta'] === 1) : ($i === 0);
                ?>
                <div class="input-group mb-2">
                    <div class="input-group-text bg-white">
                        <input class="form-check-input mt-0 me-2" type="radio" name="opcion_correcta" value="<?= $i ?>" id="radio_op_<?= $i ?>" <?= $esCorr ? 'checked' : '' ?>>
                        <label class="small fw-semibold mb-0" for="radio_op_<?= $i ?>">Correcta</label>
                    </div>
                    <input type="text" class="form-control" name="opciones_texto[<?= $i ?>]"
                           value="<?= SecurityHelper::e($textoOp) ?>"
                           placeholder="Opción <?= $i + 1 ?>...">
                </div>
            <?php endfor; ?>
        </div>

        <!-- Bloque B: Parejas de Asociación (Modalidad 4: Relaciona las parejas) -->
        <div id="bloqueParejas" class="border rounded-4 p-4 bg-light mb-4" style="display: none;">
            <h6 class="fw-bold text-success mb-2"><i class="bi bi-arrows-angle-contract me-2"></i>Conjunto de Parejas a Relacionar</h6>
            <p class="small text-muted mb-3">Registra cada pareja verificada (Animal &harr; Alimento o Hábitat). Cada pareja evaluada cuenta como 1 reactivo.</p>

            <?php for ($p = 0; $p < 4; $p++): ?>
                <?php
                $valIzq = $parejasGuardadas[$p]['izq'] ?? '';
                $valDer = $parejasGuardadas[$p]['der'] ?? '';
                ?>
                <div class="row g-2 align-items-center mb-2">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="pareja_izq[]" value="<?= SecurityHelper::e($valIzq) ?>"
                               placeholder="Pareja <?= $p + 1 ?> — Animal (ej. Jaguar)">
                    </div>
                    <div class="col-md-1 text-center fw-bold text-success">&harr;</div>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="pareja_der[]" value="<?= SecurityHelper::e($valDer) ?>"
                               placeholder="Correspondencia (ej. Carne de venado y pecarí)">
                    </div>
                </div>
            <?php endfor; ?>
        </div>

        <div class="d-flex justify-content-between align-items-center border-top pt-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1"
                       <?= ((int)($pregunta['activo'] ?? 1) === 1) ? 'checked' : '' ?>>
                <label class="form-check-label fw-semibold" for="activo">Pregunta activa para los desafíos</label>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= BASE_URL ?>/admin/preguntas" class="btn btn-light border rounded-pill px-4">Cancelar</a>
                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                    <i class="bi bi-check2-circle me-1"></i> <?= $esEditar ? 'Actualizar Pregunta' : 'Guardar Pregunta' ?>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function alternarTipoOpciones() {
    var modalidad = document.getElementById('modalidad').value;
    var bloqueMultiple = document.getElementById('bloqueOpcionMultiple');
    var bloqueParejas = document.getElementById('bloqueParejas');
    if (modalidad === 'relaciona_parejas') {
        bloqueMultiple.style.display = 'none';
        bloqueParejas.style.display = 'block';
    } else {
        bloqueMultiple.style.display = 'block';
        bloqueParejas.style.display = 'none';
    }
}
document.addEventListener('DOMContentLoaded', alternarTipoOpciones);
</script>
