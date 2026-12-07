<!-- Secciones 13, 14, 15, 16 y 21: Motor Interactivo de los 5 Desafíos -->
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <a href="<?= BASE_URL ?>/desafios" class="btn btn-outline-secondary rounded-pill fw-bold bg-white">
        <i class="bi bi-arrow-left me-1"></i> Cambiar de juego o dificultad
    </a>
    <div class="d-flex flex-wrap gap-2">
        <span class="badge bg-success fs-6 rounded-pill px-3 py-2"><?= SecurityHelper::e($nombreModalidad) ?></span>
        <span class="badge bg-warning text-dark fs-6 rounded-pill px-3 py-2">Nivel <?= ucfirst(SecurityHelper::e($nivel)) ?></span>
        <span class="badge bg-info text-dark fs-6 rounded-pill px-3 py-2">Modo: <?= (int)$modo ?> reactivos</span>
    </div>
</div>

<?php if ($modalidad === 'desafio_final' && $nivel === 'experto'): ?>
    <div class="alert alert-primary rounded-4 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <i class="bi bi-mortarboard-fill me-2 fs-5"></i>
            <strong>Evaluación Calificada: Desafío Final (Nivel Experto)</strong> &bull;
            Responde correctamente al primer intento para obtener tu calificación.
        </div>
        <span class="badge bg-primary rounded-pill px-3 py-2 fs-6">
            Calificación mínima aprobatoria: 80% (8.0 / 10)
        </span>
    </div>
<?php endif; ?>

<!-- Aviso cuando existen menos preguntas verificadas que el modo elegido (Sección 15) -->
<div id="avisoCantidadReactivos" class="alert alert-warning rounded-4 shadow-sm d-none mb-3" role="alert">
    <i class="bi bi-info-circle-fill me-2"></i>
    <span id="textoAvisoCantidad"></span>
</div>

<!-- Barra de Progreso y Puntuación de la Partida Actual (Sección 15 y 16) -->
<div id="contenedorBarraProgreso" class="card card-aventura p-3 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
        <div class="fw-bold text-success">
            <i class="bi bi-flag-fill me-1"></i> Reactivos completados:
            <span id="contadorActual">0</span> de <span id="contadorTotal"><?= (int)$modo ?></span>
        </div>
        <div class="fw-bold text-dark">
            Puntos en esta partida:
            <span class="badge bg-warning text-dark fs-6 rounded-pill px-3" id="puntosPartidaActual">0 pts</span>
        </div>
    </div>
    <div class="progress rounded-pill" style="height: 18px;">
        <div id="barraProgresoJuego"
             class="progress-bar progress-bar-striped progress-bar-animated bg-success fw-bold"
             role="progressbar"
             style="width: 0%;"
             aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
    </div>
</div>

<!-- Área Interactiva del Juego -->
<div id="contenedorJuegoActivo" class="card card-aventura p-4 p-md-5 mb-4">
    <div class="text-center py-5" id="estadoCargando">
        <div class="spinner-border text-success mb-3" role="status"></div>
        <h2 class="h5 fw-bold">Preparando tu desafío de la fauna potosina...</h2>
    </div>

    <!-- Vista para Modalidades 1, 2, 3 y 5 (Opción Múltiple) -->
    <div id="vistaPreguntaMultiple" style="display: none;">
        <div class="row g-4 align-items-center">
            <div class="col-md-5 text-center" id="columnaImagenPregunta">
                <img id="imgApoyoPregunta"
                     src="<?= BASE_URL ?>/public/img/animales/default_animal.jpg"
                     alt="Animal del desafío"
                     class="w-100 rounded-4 border shadow-sm object-fit-cover"
                     style="max-height: 270px;"
                     onerror="this.src='<?= BASE_URL ?>/public/img/animales/default_animal.jpg'">
                <div id="etiquetaAnimalPista" class="small text-muted mt-2 fw-semibold"></div>
            </div>
            <div class="col-md-7" id="columnaTextoPregunta">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 mb-2" id="subtituloModalidadReactivo">Pregunta</span>
                <h2 class="h4 fw-bold text-dark mb-4" id="textoEnunciadoPregunta"></h2>

                <!-- Opciones de respuesta accesibles por clic, toque o teclado -->
                <div id="listaOpcionesRespuesta" class="d-grid gap-3"></div>
            </div>
        </div>

        <!-- Cuadro de Retroalimentación y Explicación Educativa (Sección 16 y 21) -->
        <div id="cajaRetroalimentacion" class="mt-4 p-4 rounded-4 border" style="display: none;">
            <div class="d-flex align-items-start gap-3">
                <div id="iconoRetroalimentacion" class="fs-2"></div>
                <div class="flex-grow-1">
                    <h3 class="h5 fw-bold mb-1" id="tituloRetroalimentacion"></h3>
                    <p class="mb-2 text-dark" id="textoExplicacionEducativa"></p>
                    <button type="button" id="btnSiguienteReactivo" class="btn btn-success btn-aventura mt-1" onclick="avanzarSiguientePregunta()">
                        Siguiente pregunta <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Vista para Modalidad 4: Relaciona las parejas (Clics, Toques y Arrastrar/Soltar) -->
    <div id="vistaRelacionaParejas" style="display: none;">
        <div class="text-center mb-4">
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 mb-2">Juego 4: Relaciona las parejas</span>
            <h2 class="h4 fw-bold text-dark mb-1">Une cada animal potosino con su alimento o su hábitat</h2>
            <p class="text-muted small mb-0">
                Haz clic o toca primero un animal de la columna izquierda y luego su pareja en la columna derecha (o arrastra el animal hacia su pareja).
            </p>
        </div>

        <div id="retroParejas" class="alert rounded-4 mb-3" style="display: none;"></div>

        <div class="row g-4">
            <div class="col-md-6">
                <h3 class="h6 fw-bold text-uppercase text-success mb-3"><i class="bi bi-paw me-1">🐾</i> 1. Animales de San Luis Potosí</h3>
                <div id="columnaParejasIzq" class="d-grid gap-2"></div>
            </div>
            <div class="col-md-6">
                <h3 class="h6 fw-bold text-uppercase text-primary mb-3"><i class="bi bi-check2-square me-1"></i> 2. Alimento o Hábitat Correspondiente</h3>
                <div id="columnaParejasDer" class="d-grid gap-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Pantalla de Resultados al Finalizar el Desafío (Sección 16) -->
<div id="vistaResumenFinal" class="card card-aventura p-4 p-md-5 text-center" style="display: none;">
    <div class="mb-2">
        <span class="badge bg-success rounded-pill px-3 py-2">¡Desafío Completado!</span>
    </div>
    <h2 class="display-6 fw-bold text-dark mb-1">
        ¡Excelente trabajo, <span id="resumenNombreAlumno" class="text-success">Explorador</span>!
    </h2>
    <p class="fs-5 text-muted mb-3" id="resumenMensajeMotivador"></p>

    <!-- Estrellas Obtenidas (1 a 3 estrellas según porcentaje al primer intento) -->
    <div class="my-3" id="contenedorEstrellasFinal" aria-label="Estrellas obtenidas">
        <i class="bi bi-star-fill estrella-icono" id="estrella1"></i>
        <i class="bi bi-star-fill estrella-icono" id="estrella2"></i>
        <i class="bi bi-star-fill estrella-icono" id="estrella3"></i>
        <div class="fw-bold text-warning-emphasis mt-1" id="textoEstrellasObtenidas"></div>
    </div>

    <!-- Boleta de Calificación Especial cuando es Desafío Final en Nivel Experto (Mínimo Aprobatorio 80%) -->
    <div id="bloqueCalificacionFinalExperto" class="my-4 mx-auto p-4 rounded-4 border-2 shadow-sm" style="max-width: 680px; display: none;">
        <div class="small fw-bold text-uppercase mb-1" id="subtituloBoletaExperto">
            <i class="bi bi-mortarboard-fill me-1"></i> Boleta de Calificación — Desafío Final (Nivel Experto)
        </div>
        <div class="display-4 fw-bold my-2" id="calificacionNumeroExperto">0.0 / 10</div>
        <div class="fs-4 fw-bold mb-2" id="calificacionPorcentajeExperto">(0% de aciertos)</div>
        <div id="insigniaEstatusAprobacion" class="my-2"></div>
        <div id="contenedorBtnReconocimientoJuego" class="mt-3" style="display: none;">
            <a href="<?= BASE_URL ?>/alumno/reconocimiento" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark shadow-sm">
                <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Descargar Reconocimiento en PDF
            </a>
        </div>
        <div class="small text-muted mt-2">
            Calificación mínima aprobatoria establecida: <strong>80% (8.0 / 10)</strong> &bull;
            <span id="avisoSincronizacionDocente">Registrado en el panel de tu profesor(a).</span>
        </div>
    </div>

    <!-- Tarjetas de Estadísticas del Desafío (Obligatorios Sección 16) -->
    <div class="row g-3 justify-content-center my-3" style="max-width: 780px; margin: 0 auto;">
        <div class="col-6 col-md-4">
            <div class="p-3 rounded-4 bg-warning-subtle border border-warning">
                <div class="small text-muted fw-bold">Puntos Obtenidos</div>
                <div class="fs-2 fw-bold text-dark" id="resumenPuntos">0</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-3 rounded-4 bg-success-subtle border border-success">
                <div class="small text-muted fw-bold">Aciertos al 1er Intento</div>
                <div class="fs-2 fw-bold text-success" id="resumenAciertosPrimero">0</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-3 rounded-4 bg-info-subtle border border-info">
                <div class="small text-muted fw-bold">Requirieron Reintentos</div>
                <div class="fs-2 fw-bold text-primary" id="resumenConReintento">0</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-3 rounded-4 bg-light border">
                <div class="small text-muted fw-bold">Total de Reactivos</div>
                <div class="fs-3 fw-bold text-dark" id="resumenTotalReactivos">0</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-3 rounded-4 bg-light border">
                <div class="small text-muted fw-bold">% al Primer Intento</div>
                <div class="fs-3 fw-bold text-success" id="resumenPorcentaje">0%</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-3 rounded-4 bg-light border">
                <div class="small text-muted fw-bold">Total Acumulado Sesión</div>
                <div class="fs-3 fw-bold text-warning-emphasis" id="resumenAcumuladoSesion">0 pts</div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-success btn-lg btn-aventura" onclick="window.location.reload()">
            <i class="bi bi-arrow-repeat me-1"></i> Jugar otra partida
        </button>
        <a href="<?= BASE_URL ?>/desafios" class="btn btn-warning btn-lg btn-aventura text-dark">
            <i class="bi bi-controller me-1"></i> Elegir otro desafío
        </a>
        <a href="<?= BASE_URL ?>/resultados" class="btn btn-outline-primary btn-lg btn-aventura">
            <i class="bi bi-trophy-fill me-1"></i> Ver mis resultados
        </a>
    </div>
</div>

<script>
const CONFIG_JUEGO = {
    baseUrl: '<?= BASE_URL ?>',
    modalidad: '<?= SecurityHelper::e($modalidad) ?>',
    nombreModalidad: '<?= SecurityHelper::e($nombreModalidad) ?>',
    nivel: '<?= SecurityHelper::e($nivel) ?>',
    modo: <?= (int)$modo ?>
};

let estadoPartida = {
    tipo: 'multiple',
    reactivos: [],
    indiceActual: 0,
    totalReactivos: 0,
    completados: 0,
    puntosPartida: 0,
    aciertosPrimerIntento: 0,
    conReintentos: 0,
    erroresEnReactivoActual: 0,
    reactivoResuelto: false,
    // Para relaciona_parejas:
    seleccionIzq: null,
    erroresPorPar: {},
    paresResueltos: {}
};

document.addEventListener('DOMContentLoaded', cargarPartidaDesdeServidor);

async function cargarPartidaDesdeServidor() {
    try {
        const url = `${CONFIG_JUEGO.baseUrl}/api/preguntas?modalidad=${encodeURIComponent(CONFIG_JUEGO.modalidad)}&nivel=${encodeURIComponent(CONFIG_JUEGO.nivel)}&modo=${CONFIG_JUEGO.modo}`;
        const resp = await fetch(url);
        const data = await resp.json();

        document.getElementById('estadoCargando').style.display = 'none';

        if (!data.ok || !data.reactivos || data.reactivos.length === 0) {
            mostrarAvisoSinReactivos();
            return;
        }

        estadoPartida.tipo = data.tipo;
        estadoPartida.reactivos = data.reactivos;
        estadoPartida.totalReactivos = data.reactivos.length;

        document.getElementById('contadorTotal').textContent = estadoPartida.totalReactivos;

        // Si hay menos preguntas verificadas que las 10 o 20 solicitadas, informar sin repetir preguntas (Sección 15)
        if (estadoPartida.totalReactivos < CONFIG_JUEGO.modo) {
            const aviso = document.getElementById('avisoCantidadReactivos');
            const textoAviso = document.getElementById('textoAvisoCantidad');
            textoAviso.textContent = `Para evitar repetir preguntas, esta partida se jugará con los ${estadoPartida.totalReactivos} reactivos verificados disponibles en este nivel.`;
            aviso.classList.remove('d-none');
        }

        if (estadoPartida.tipo === 'parejas') {
            iniciarJuegoParejas();
        } else {
            document.getElementById('vistaPreguntaMultiple').style.display = 'block';
            mostrarPreguntaMultiple(0);
        }
    } catch (err) {
        document.getElementById('estadoCargando').innerHTML =
            '<div class="alert alert-danger">No se pudieron cargar las preguntas. Verifica tu conexión local en XAMPP.</div>';
    }
}

function mostrarAvisoSinReactivos() {
    const cont = document.getElementById('contenedorJuegoActivo');
    cont.innerHTML = `
        <div class="text-center py-4">
            <div class="fs-1 mb-2">🦉</div>
            <h3 class="h4 fw-bold">Aún no hay suficientes preguntas activas en este nivel</h3>
            <p class="text-muted mb-3">Por favor selecciona otra modalidad o nivel de dificultad disponible.</p>
            <a href="${CONFIG_JUEGO.baseUrl}/desafios" class="btn btn-success btn-aventura">Elegir otra modalidad</a>
        </div>
    `;
}

/**
 * Renderiza una pregunta de opción múltiple (Modalidades 1, 2, 3 y 5)
 */
function mostrarPreguntaMultiple(indice) {
    estadoPartida.indiceActual = indice;
    estadoPartida.erroresEnReactivoActual = 0;
    estadoPartida.reactivoResuelto = false;

    const p = estadoPartida.reactivos[indice];
    const cajaRetro = document.getElementById('cajaRetroalimentacion');
    cajaRetro.style.display = 'none';

    const etiquetasMod = {
        'adivina_animal': 'Juego 1: Adivina el animal',
        'que_come': 'Juego 2: ¿Qué come?',
        'encuentra_habitat': 'Juego 3: Encuentra su hábitat'
    };
    document.getElementById('subtituloModalidadReactivo').textContent =
        etiquetasMod[p.modalidad] || CONFIG_JUEGO.nombreModalidad;

    document.getElementById('textoEnunciadoPregunta').textContent = p.enunciado;

    const imgEl = document.getElementById('imgApoyoPregunta');
    const rutaFoto = p.imagen_apoyo || p.animal_foto || 'img/animales/default_animal.jpg';
    imgEl.src = `${CONFIG_JUEGO.baseUrl}/public/${rutaFoto}`;

    const pistaEl = document.getElementById('etiquetaAnimalPista');
    if (p.modalidad === 'adivina_animal') {
        pistaEl.textContent = 'Observa con atención y elige el nombre correcto';
    } else {
        pistaEl.textContent = p.animal_nombre ? `Especie: ${p.animal_nombre}` : '';
    }

    const lista = document.getElementById('listaOpcionesRespuesta');
    lista.innerHTML = '';

    const letras = ['A', 'B', 'C', 'D', 'E'];
    p.opciones.forEach((op, idx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'opcion-juego-btn';
        btn.innerHTML = `
            <span class="badge bg-light text-dark border me-3 fs-6">${letras[idx] || (idx + 1)}</span>
            <span class="flex-grow-1">${escaparHtml(op.texto)}</span>
            <span class="icono-estado-opcion ms-2 fw-bold"></span>
        `;
        btn.addEventListener('click', () => evaluarOpcionMultiple(btn, op, p));
        lista.appendChild(btn);
    });
}

/**
 * Evalúa la respuesta seleccionada aplicando las reglas de la Sección 16 y 21:
 * - Primer intento correcto: +10 puntos.
 * - Error: 0 puntos, muestra explicación sencilla y permite reintentar.
 * - Correcto después de un error: permite avanzar pero otorga 0 puntos.
 */
function evaluarOpcionMultiple(botonSeleccionado, opcion, pregunta) {
    // Evitar puntos repetidos si ya fue resuelta esta pregunta
    if (estadoPartida.reactivoResuelto) {
        return;
    }

    const esCorrecta = parseInt(opcion.es_correcta, 10) === 1;
    const cajaRetro = document.getElementById('cajaRetroalimentacion');
    const iconoRetro = document.getElementById('iconoRetroalimentacion');
    const tituloRetro = document.getElementById('tituloRetroalimentacion');
    const textoExplicacion = document.getElementById('textoExplicacionEducativa');
    const btnSiguiente = document.getElementById('btnSiguienteReactivo');
    const spanEstado = botonSeleccionado.querySelector('.icono-estado-opcion');

    if (esCorrecta) {
        estadoPartida.reactivoResuelto = true;
        estadoPartida.completados++;

        botonSeleccionado.classList.add('opcion-correcta');
        if (spanEstado) spanEstado.innerHTML = '✓ Correcto';

        // Deshabilitar todos los botones de opciones para evitar clics adicionales
        document.querySelectorAll('#listaOpcionesRespuesta .opcion-juego-btn').forEach(b => {
            b.disabled = true;
        });

        if (estadoPartida.erroresEnReactivoActual === 0) {
            estadoPartida.puntosPartida += 10;
            estadoPartida.aciertosPrimerIntento++;
            tituloRetro.textContent = '¡Respuesta correcta al primer intento! (+10 puntos)';
            tituloRetro.className = 'h5 fw-bold mb-1 text-success';
            iconoRetro.textContent = '🌟';
        } else {
            estadoPartida.conReintentos++;
            tituloRetro.textContent = '¡Muy bien! Encontraste la respuesta correcta (0 puntos por reintento)';
            tituloRetro.className = 'h5 fw-bold mb-1 text-primary';
            iconoRetro.textContent = '👍';
        }

        textoExplicacion.textContent = pregunta.explicacion_educativa;
        cajaRetro.className = 'mt-4 p-4 rounded-4 border bg-success-subtle border-success';
        cajaRetro.style.display = 'block';
        btnSiguiente.style.display = 'inline-block';
        btnSiguiente.textContent = (estadoPartida.indiceActual + 1 < estadoPartida.totalReactivos)
            ? 'Siguiente pregunta'
            : 'Ver mis resultados del desafío';

        actualizarBarraProgresoUI();
    } else {
        // Se equivocó: registrar error, deshabilitar solo esa opción incorrecta y permitir volver a intentar
        estadoPartida.erroresEnReactivoActual++;
        botonSeleccionado.classList.add('opcion-incorrecta');
        botonSeleccionado.disabled = true;
        if (spanEstado) spanEstado.innerHTML = '✗ Intenta otra opción';

        iconoRetro.textContent = '💡';
        tituloRetro.textContent = '¡Casi! Lee esta pista educativa e inténtalo de nuevo:';
        tituloRetro.className = 'h5 fw-bold mb-1 text-warning-emphasis';
        textoExplicacion.textContent = pregunta.explicacion_educativa;

        cajaRetro.className = 'mt-4 p-4 rounded-4 border bg-warning-subtle border-warning';
        cajaRetro.style.display = 'block';
        btnSiguiente.style.display = 'none';
    }
}

function avanzarSiguientePregunta() {
    const siguiente = estadoPartida.indiceActual + 1;
    if (siguiente < estadoPartida.totalReactivos) {
        mostrarPreguntaMultiple(siguiente);
    } else {
        mostrarResumenFinalPartida();
    }
}

/**
 * Inicializa el Juego 4: Relaciona las parejas (Clics, Toques y Drag & Drop)
 */
function iniciarJuegoParejas() {
    document.getElementById('vistaRelacionaParejas').style.display = 'block';

    const colIzq = document.getElementById('columnaParejasIzq');
    const colDer = document.getElementById('columnaParejasDer');
    colIzq.innerHTML = '';
    colDer.innerHTML = '';

    const itemsIzq = estadoPartida.reactivos.map(r => ({
        par_id: r.par_id,
        texto: r.izquierda,
        explicacion: r.explicacion_educativa
    }));

    const itemsDer = estadoPartida.reactivos.map(r => ({
        par_id: r.par_id,
        texto: r.derecha,
        explicacion: r.explicacion_educativa
    }));

    // Mezclar columna derecha para que el alumno relacione
    itemsDer.sort(() => Math.random() - 0.5);

    itemsIzq.forEach(item => {
        const div = document.createElement('div');
        div.className = 'pareja-item d-flex justify-content-between align-items-center';
        div.setAttribute('tabindex', '0');
        div.setAttribute('draggable', 'true');
        div.dataset.parId = item.par_id;
        div.innerHTML = `<span>🐾 ${escaparHtml(item.texto)}</span><span class="estado-par small"></span>`;

        div.addEventListener('click', () => seleccionarIzquierdaPareja(div, item));
        div.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                seleccionarIzquierdaPareja(div, item);
            }
        });
        div.addEventListener('dragstart', (e) => {
            if (estadoPartida.paresResueltos[item.par_id]) {
                e.preventDefault();
                return;
            }
            seleccionarIzquierdaPareja(div, item);
            e.dataTransfer.setData('text/plain', item.par_id);
        });

        colIzq.appendChild(div);
    });

    itemsDer.forEach(item => {
        const div = document.createElement('div');
        div.className = 'pareja-item d-flex justify-content-between align-items-center';
        div.setAttribute('tabindex', '0');
        div.dataset.parId = item.par_id;
        div.innerHTML = `<span>${escaparHtml(item.texto)}</span><span class="estado-par small"></span>`;

        div.addEventListener('click', () => intentarEmparejarDerecha(div, item));
        div.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                intentarEmparejarDerecha(div, item);
            }
        });
        div.addEventListener('dragover', (e) => {
            if (!estadoPartida.paresResueltos[item.par_id]) {
                e.preventDefault();
            }
        });
        div.addEventListener('drop', (e) => {
            e.preventDefault();
            intentarEmparejarDerecha(div, item);
        });

        colDer.appendChild(div);
    });
}

function seleccionarIzquierdaPareja(elemento, item) {
    if (estadoPartida.paresResueltos[item.par_id]) return;

    document.querySelectorAll('#columnaParejasIzq .pareja-item').forEach(el => {
        el.classList.remove('pareja-seleccionada');
    });

    elemento.classList.add('pareja-seleccionada');
    estadoPartida.seleccionIzq = { elemento, item };
}

function intentarEmparejarDerecha(elementoDer, itemDer) {
    if (estadoPartida.paresResueltos[itemDer.par_id]) return;
    if (!estadoPartida.seleccionIzq) {
        mostrarMensajeParejas('warning', 'Primero selecciona un animal de la columna izquierda.');
        return;
    }

    const selIzq = estadoPartida.seleccionIzq;
    const parIdIzq = selIzq.item.par_id;

    if (parIdIzq === itemDer.par_id) {
        // Pareja correcta
        estadoPartida.paresResueltos[parIdIzq] = true;
        estadoPartida.completados++;

        selIzq.elemento.classList.remove('pareja-seleccionada');
        selIzq.elemento.classList.add('pareja-resuelta');
        selIzq.elemento.querySelector('.estado-par').textContent = '✓';

        elementoDer.classList.add('pareja-resuelta');
        elementoDer.querySelector('.estado-par').textContent = '✓ Correcto';

        const tuvoErrorPrevio = (estadoPartida.erroresPorPar[parIdIzq] || 0) > 0;
        if (!tuvoErrorPrevio) {
            estadoPartida.puntosPartida += 10;
            estadoPartida.aciertosPrimerIntento++;
            mostrarMensajeParejas('success', `¡Pareja correcta al primer intento! (+10 puntos). ${selIzq.item.explicacion}`);
        } else {
            estadoPartida.conReintentos++;
            mostrarMensajeParejas('info', `¡Correcto! Aprendiste la relación (0 puntos por reintento). ${selIzq.item.explicacion}`);
        }

        estadoPartida.seleccionIzq = null;
        actualizarBarraProgresoUI();

        if (estadoPartida.completados >= estadoPartida.totalReactivos) {
            setTimeout(mostrarResumenFinalPartida, 900);
        }
    } else {
        // Error al relacionar
        estadoPartida.erroresPorPar[parIdIzq] = (estadoPartida.erroresPorPar[parIdIzq] || 0) + 1;
        elementoDer.classList.add('pareja-error');
        setTimeout(() => elementoDer.classList.remove('pareja-error'), 700);

        mostrarMensajeParejas('warning', `Esa no es la pareja de "${selIzq.item.texto}". Pista: ${selIzq.item.explicacion} ¡Intenta de nuevo!`);
    }
}

function mostrarMensajeParejas(tipo, texto) {
    const el = document.getElementById('retroParejas');
    el.className = `alert alert-${tipo} rounded-4 mb-3 fw-semibold`;
    el.textContent = texto;
    el.style.display = 'block';
}

function actualizarBarraProgresoUI() {
    document.getElementById('contadorActual').textContent = estadoPartida.completados;
    document.getElementById('puntosPartidaActual').textContent = estadoPartida.puntosPartida + ' pts';

    const porcentaje = estadoPartida.totalReactivos > 0
        ? Math.round((estadoPartida.completados / estadoPartida.totalReactivos) * 100)
        : 0;

    const barra = document.getElementById('barraProgresoJuego');
    barra.style.width = porcentaje + '%';
    barra.setAttribute('aria-valuenow', porcentaje);
    barra.textContent = porcentaje + '%';
}

/**
 * Calcula estrellas y muestra el resumen final de la partida (Sección 16)
 * Regla de estrellas:
 * - 0 a 49%: 1 estrella
 * - 50 a 79%: 2 estrellas
 * - 80 a 100%: 3 estrellas
 */
function mostrarResumenFinalPartida() {
    document.getElementById('contenedorJuegoActivo').style.display = 'none';

    const total = estadoPartida.totalReactivos;
    const aciertos1 = estadoPartida.aciertosPrimerIntento;
    const reintentos = estadoPartida.conReintentos;
    const porcentaje = total > 0 ? Math.round((aciertos1 / total) * 100) : 0;

    let estrellas = 1;
    let mensaje = '¡Buen esfuerzo! Sigue explorando las fichas de los animales potosinos para ganar más estrellas.';

    if (porcentaje >= 80) {
        estrellas = 3;
        mensaje = '¡Increíble! Eres un verdadero guardián y experto de la fauna de San Luis Potosí.';
    } else if (porcentaje >= 50) {
        estrellas = 2;
        mensaje = '¡Muy buen trabajo! Conoces a muchos animales de San Luis Potosí y cada vez aprendes más.';
    }

    // Sumar puntos al acumulado en sessionStorage y guardar en el historial temporal
    const totalSesion = FaunaSession.sumarPuntos(estadoPartida.puntosPartida);
    const datosPartida = {
        modalidad: CONFIG_JUEGO.nombreModalidad,
        modalidadClave: CONFIG_JUEGO.modalidad,
        nivel: CONFIG_JUEGO.nivel,
        modo: total,
        puntos: estadoPartida.puntosPartida,
        aciertosPrimerIntento: aciertos1,
        reintentos: reintentos,
        totalReactivos: total,
        porcentaje: porcentaje,
        estrellas: estrellas
    };
    FaunaSession.registrarResultadoPartida(datosPartida);

    // Si es el Desafío Final en Nivel Experto, mostrar la Calificación y Estatus Aprobatorio (mínimo 80%)
    const esDesafioFinalExperto = (CONFIG_JUEGO.modalidad === 'desafio_final' && CONFIG_JUEGO.nivel === 'experto');
    const bloqueBoleta = document.getElementById('bloqueCalificacionFinalExperto');
    if (esDesafioFinalExperto && bloqueBoleta) {
        const calif10 = (porcentaje / 10).toFixed(1);
        const aprobado = porcentaje >= 80;

        bloqueBoleta.style.display = 'block';
        bloqueBoleta.className = 'my-4 mx-auto p-4 rounded-4 border border-2 shadow-sm ' +
            (aprobado ? 'bg-success-subtle border-success' : 'bg-danger-subtle border-danger');

        document.getElementById('calificacionNumeroExperto').textContent = `${calif10} / 10`;
        document.getElementById('calificacionNumeroExperto').className = 'display-4 fw-bold my-2 ' +
            (aprobado ? 'text-success' : 'text-danger');
        document.getElementById('calificacionPorcentajeExperto').textContent = `Calificación: ${porcentaje}%`;

        const insigniaEl = document.getElementById('insigniaEstatusAprobacion');
        if (aprobado) {
            insigniaEl.innerHTML = `
                <span class="badge bg-success fs-5 rounded-pill px-4 py-2 shadow-sm">
                    <i class="bi bi-check-circle-fill me-1"></i> ¡APROBADO! (Obtuviste ${porcentaje}% &bull; Mínimo: 80%)
                </span>
            `;
            mensaje = '¡Felicidades! Has APROBADO el Desafío Final en Nivel Experto con una calificación sobresaliente.';
        } else {
            insigniaEl.innerHTML = `
                <span class="badge bg-danger fs-5 rounded-pill px-4 py-2 shadow-sm">
                    <i class="bi bi-x-circle-fill me-1"></i> NO APROBADO (Obtuviste ${porcentaje}% &bull; Se requiere mínimo 80%)
                </span>
            `;
            mensaje = 'No alcanzaste el 80% mínimo aprobatorio en el Desafío Final Experto. ¡Repasa las fichas de los animales e inténtalo de nuevo!';
        }
    }

    // Enviar resultado a la base de datos para que el profesor vea el progreso y calificación en su clase
    fetch(`${CONFIG_JUEGO.baseUrl}/api/desafio/guardar`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(datosPartida)
    })
    .then(r => r.json())
    .then(res => {
        if (res && res.ok && res.guardado_en_bd) {
            if (typeof res.puntos_totales_bd === 'number') {
                FaunaSession.setPuntos(res.puntos_totales_bd);
                document.getElementById('resumenAcumuladoSesion').textContent = res.puntos_totales_bd + ' pts';
            }
            if (res.es_evaluacion_final && res.aprobado) {
                const btnRec = document.getElementById('contenedorBtnReconocimientoJuego');
                if (btnRec) btnRec.style.display = 'block';
            }
        }
    })
    .catch(() => {});

    const nombreAlumno = FaunaSession.getNombre() || 'Explorador(a)';
    document.getElementById('resumenNombreAlumno').textContent = nombreAlumno;
    document.getElementById('resumenMensajeMotivador').textContent = mensaje;
    document.getElementById('resumenPuntos').textContent = estadoPartida.puntosPartida + ' pts';
    document.getElementById('resumenAciertosPrimero').textContent = aciertos1;
    document.getElementById('resumenConReintento').textContent = reintentos;
    document.getElementById('resumenTotalReactivos').textContent = total;
    document.getElementById('resumenPorcentaje').textContent = porcentaje + '%';
    document.getElementById('resumenAcumuladoSesion').textContent = totalSesion + ' pts';

    // Encender estrellas obtenidas
    for (let i = 1; i <= 3; i++) {
        const elEstrella = document.getElementById('estrella' + i);
        if (i <= estrellas) {
            elEstrella.classList.add('activa');
        } else {
            elEstrella.classList.remove('activa');
        }
    }
    document.getElementById('textoEstrellasObtenidas').textContent =
        `Obtuviste ${estrellas} de 3 estrellas (${porcentaje}% de aciertos al primer intento)`;

    document.getElementById('vistaResumenFinal').style.display = 'block';
}

function escaparHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}
</script>
