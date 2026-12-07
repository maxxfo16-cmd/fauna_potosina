<!-- Secciones 13, 14 y 15: Apartado "Jugar y aprender" -->
<div class="hero-aventura p-4 p-md-5 mb-4 text-center">
    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold mb-2">
        <i class="bi bi-stars me-1"></i> Desafíos Educativos de San Luis Potosí
    </span>
    <h1 class="display-6 fw-bold mb-2">¡Jugar y Aprender!</h1>
    <p class="fs-5 mb-0 mx-auto opacity-95" style="max-width: 740px;">
        Elige tu <strong>nivel de dificultad</strong>, la <strong>duración de la partida</strong> y cualquiera de los <strong>5 desafíos</strong> sobre los animales de todo San Luis Potosí.
    </p>
</div>

<!-- Paso 1 y 2: Selector de Nivel de Dificultad y Duración del Desafío -->
<div class="card card-aventura p-4 mb-4">
    <div class="row g-4 align-items-center">
        <!-- Nivel de Dificultad (Sección 14) -->
        <div class="col-md-6">
            <h2 class="h5 fw-bold text-success mb-2">
                <i class="bi bi-bar-chart-steps me-2"></i>1. Elige tu nivel de dificultad:
            </h2>
            <div class="row g-2">
                <div class="col-6">
                    <input type="radio" class="btn-check" name="selectorNivel" id="nivelExplorador" value="explorador" checked onchange="actualizarEnlacesJuegos()">
                    <label class="btn btn-outline-warning text-dark w-100 p-3 rounded-4 text-start border-2 fw-bold" for="nivelExplorador">
                        <div class="fs-4 mb-1">🧭 Nivel Explorador</div>
                        <small class="d-block fw-normal text-muted">Primeros grados de primaria: identificar animales, alimentos y hábitats.</small>
                    </label>
                </div>
                <div class="col-6">
                    <input type="radio" class="btn-check" name="selectorNivel" id="nivelExperto" value="experto" onchange="actualizarEnlacesJuegos()">
                    <label class="btn btn-outline-primary w-100 p-3 rounded-4 text-start border-2 fw-bold" for="nivelExperto">
                        <div class="fs-4 mb-1">🎓 Nivel Experto</div>
                        <small class="d-block fw-normal text-muted">Últimos grados de primaria: regiones, conservación y datos curiosos.</small>
                    </label>
                </div>
            </div>
        </div>

        <!-- Duración de los Desafíos (Sección 15) -->
        <div class="col-md-6">
            <h2 class="h5 fw-bold text-success mb-2">
                <i class="bi bi-stopwatch-fill me-2"></i>2. Elige la duración del desafío:
            </h2>
            <div class="row g-2">
                <div class="col-6">
                    <input type="radio" class="btn-check" name="selectorModo" id="modoRapido" value="10" checked onchange="actualizarEnlacesJuegos()">
                    <label class="btn btn-outline-success w-100 p-3 rounded-4 text-start border-2 fw-bold" for="modoRapido">
                        <div class="fs-4 mb-1">⚡ Modo rápido</div>
                        <small class="d-block fw-normal text-muted"><strong>10 preguntas</strong> o reactivos por partida.</small>
                    </label>
                </div>
                <div class="col-6">
                    <input type="radio" class="btn-check" name="selectorModo" id="modoCompleto" value="20" onchange="actualizarEnlacesJuegos()">
                    <label class="btn btn-outline-success w-100 p-3 rounded-4 text-start border-2 fw-bold" for="modoCompleto">
                        <div class="fs-4 mb-1">🌟 Modo completo</div>
                        <small class="d-block fw-normal text-muted"><strong>20 preguntas</strong> o reactivos por partida.</small>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Paso 3: Las Cinco Modalidades de Juegos (Sección 13) -->
<h2 class="h4 fw-bold text-success mb-3">
    <i class="bi bi-controller me-2"></i>3. Selecciona una modalidad para comenzar:
</h2>

<div class="row g-4">
    <!-- Juego 1: Adivina el animal -->
    <div class="col-md-6 col-lg-4">
        <div class="card card-aventura h-100 p-4 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fs-1">📸</span>
                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-bold">Juego 1</span>
            </div>
            <h3 class="h4 fw-bold">Adivina el animal</h3>
            <p class="text-muted flex-grow-1">
                Observa la fotografía real y las pistas del animal potosino y selecciona su nombre correcto entre cuatro opciones.
            </p>
            <div class="small text-muted mb-3">
                Reactivos verificados:
                <strong>Explorador (<?= (int)($disponibilidad['adivina_animal']['explorador'] ?? 0) ?>)</strong> &bull;
                <strong>Experto (<?= (int)($disponibilidad['adivina_animal']['experto'] ?? 0) ?>)</strong>
            </div>
            <a href="<?= BASE_URL ?>/desafios/jugar?modalidad=adivina_animal&nivel=explorador&modo=10"
               data-modalidad="adivina_animal"
               class="btn btn-success btn-aventura w-100 link-juego">
                <i class="bi bi-play-circle-fill me-1"></i> Jugar Adivina el animal
            </a>
        </div>
    </div>

    <!-- Juego 2: ¿Qué come? -->
    <div class="col-md-6 col-lg-4">
        <div class="card card-aventura h-100 p-4 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fs-1">🍓</span>
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2 fw-bold">Juego 2</span>
            </div>
            <h3 class="h4 fw-bold">¿Qué come?</h3>
            <p class="text-muted flex-grow-1">
                Descubre cómo se alimentan los animales de San Luis Potosí: quién es carnívoro, herbívoro, omnívoro, insectívoro o frugívoro.
            </p>
            <div class="small text-muted mb-3">
                Reactivos verificados:
                <strong>Explorador (<?= (int)($disponibilidad['que_come']['explorador'] ?? 0) ?>)</strong> &bull;
                <strong>Experto (<?= (int)($disponibilidad['que_come']['experto'] ?? 0) ?>)</strong>
            </div>
            <a href="<?= BASE_URL ?>/desafios/jugar?modalidad=que_come&nivel=explorador&modo=10"
               data-modalidad="que_come"
               class="btn btn-warning btn-aventura text-dark w-100 link-juego">
                <i class="bi bi-play-circle-fill me-1"></i> Jugar ¿Qué come?
            </a>
        </div>
    </div>

    <!-- Juego 3: Encuentra su hábitat -->
    <div class="col-md-6 col-lg-4">
        <div class="card card-aventura h-100 p-4 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fs-1">🏞️</span>
                <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2 fw-bold">Juego 3</span>
            </div>
            <h3 class="h4 fw-bold">Encuentra su hábitat</h3>
            <p class="text-muted flex-grow-1">
                Identifica en qué ecosistema o región de San Luis Potosí vive cada especie: desierto, bosque, selva, manantiales o sótanos.
            </p>
            <div class="small text-muted mb-3">
                Reactivos verificados:
                <strong>Explorador (<?= (int)($disponibilidad['encuentra_habitat']['explorador'] ?? 0) ?>)</strong> &bull;
                <strong>Experto (<?= (int)($disponibilidad['encuentra_habitat']['experto'] ?? 0) ?>)</strong>
            </div>
            <a href="<?= BASE_URL ?>/desafios/jugar?modalidad=encuentra_habitat&nivel=explorador&modo=10"
               data-modalidad="encuentra_habitat"
               class="btn btn-info btn-aventura text-white w-100 link-juego" style="background-color: #0284c7;">
                <i class="bi bi-play-circle-fill me-1"></i> Jugar Encuentra su hábitat
            </a>
        </div>
    </div>

    <!-- Juego 4: Relaciona las parejas -->
    <div class="col-md-6">
        <div class="card card-aventura h-100 p-4 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fs-1">🧩</span>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold">Juego 4</span>
            </div>
            <h3 class="h4 fw-bold">Relaciona las parejas</h3>
            <p class="text-muted flex-grow-1">
                Une cada animal con su alimento o su hábitat mediante clics, toques en pantalla táctil o arrastrando y soltando. Cada pareja cuenta como un reactivo.
            </p>
            <div class="small text-muted mb-3">
                Parejas verificadas:
                <strong>Explorador (<?= (int)($disponibilidad['relaciona_parejas']['explorador'] ?? 0) ?>)</strong> &bull;
                <strong>Experto (<?= (int)($disponibilidad['relaciona_parejas']['experto'] ?? 0) ?>)</strong>
            </div>
            <a href="<?= BASE_URL ?>/desafios/jugar?modalidad=relaciona_parejas&nivel=explorador&modo=10"
               data-modalidad="relaciona_parejas"
               class="btn btn-primary btn-aventura w-100 link-juego">
                <i class="bi bi-play-circle-fill me-1"></i> Jugar Relaciona las parejas
            </a>
        </div>
    </div>

    <!-- Juego 5: Desafío final -->
    <div class="col-md-6">
        <div class="card card-aventura h-100 p-4 d-flex flex-column border-warning border-2">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fs-1">🏆</span>
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">Juego 5 &bull; Evaluación Final</span>
            </div>
            <h3 class="h4 fw-bold">Desafío final</h3>
            <p class="text-muted mb-2">
                ¡La prueba maestra del explorador potosino! Combina preguntas aleatorias de identificación, alimentación, hábitats y conservación en una sola partida.
            </p>
            <div class="p-3 rounded-4 bg-warning-subtle border border-warning small text-dark mb-3">
                <i class="bi bi-mortarboard-fill text-danger me-1"></i>
                <strong>Evaluación en Nivel Experto:</strong> Al jugar el <strong>Desafío Final en Nivel Experto</strong> obtendrás una <strong>calificación oficial (0 a 10 y %)</strong>. La calificación mínima aprobatoria es de <strong>80% (8.0 / 10)</strong>.
            </div>
            <div class="small text-muted mb-3 mt-auto">
                Reactivos disponibles:
                <strong>Explorador (<?= (int)($disponibilidad['desafio_final']['explorador'] ?? 0) ?>)</strong> &bull;
                <strong>Experto (<?= (int)($disponibilidad['desafio_final']['experto'] ?? 0) ?>)</strong>
            </div>
            <div class="d-grid gap-2">
                <a href="<?= BASE_URL ?>/desafios/jugar?modalidad=desafio_final&nivel=explorador&modo=10"
                   data-modalidad="desafio_final"
                   class="btn btn-danger btn-aventura w-100 link-juego" style="background-color: #ea580c;">
                    <i class="bi bi-lightning-charge-fill me-1"></i> Iniciar Desafío Final (Nivel seleccionado)
                </a>
                <a href="<?= BASE_URL ?>/desafios/jugar?modalidad=desafio_final&nivel=experto&modo=10"
                   class="btn btn-outline-primary rounded-pill fw-bold w-100">
                    <i class="bi bi-award-fill me-1"></i> Presentar Evaluación Nivel Experto (Mín. 80%)
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function actualizarEnlacesJuegos() {
    var nivelEl = document.querySelector('input[name="selectorNivel"]:checked');
    var modoEl = document.querySelector('input[name="selectorModo"]:checked');
    var nivel = nivelEl ? nivelEl.value : 'explorador';
    var modo = modoEl ? modoEl.value : '10';

    var enlaces = document.querySelectorAll('.link-juego');
    enlaces.forEach(function (a) {
        var mod = a.getAttribute('data-modalidad');
        a.href = '<?= BASE_URL ?>/desafios/jugar?modalidad=' + encodeURIComponent(mod) +
                 '&nivel=' + encodeURIComponent(nivel) +
                 '&modo=' + encodeURIComponent(modo);
    });
}
document.addEventListener('DOMContentLoaded', actualizarEnlacesJuegos);
</script>
