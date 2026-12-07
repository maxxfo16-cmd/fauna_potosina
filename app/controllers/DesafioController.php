<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: DesafioController (Juegos, Desafíos y Evaluación Final con mínimo 80%)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Pregunta.php';
require_once APP_PATH . '/models/Alumno.php';
require_once APP_PATH . '/helpers/SessionHelper.php';

class DesafioController extends Controller
{
    /**
     * Pantalla de selección de modalidad, nivel de dificultad y duración ("Jugar y aprender")
     */
    public function index(): void
    {
        $preguntaModel = new Pregunta();
        $disponibilidad = $preguntaModel->getDisponibilidadReactivos();
        $alumnoActual = SessionHelper::getAlumnoData();

        $this->render('alumno/desafios/index', [
            'titulo'         => 'Jugar y Aprender — Desafíos de la Fauna Potosina',
            'seccionActiva'  => 'desafios',
            'disponibilidad' => $disponibilidad,
            'alumnoActual'   => $alumnoActual
        ], 'alumno');
    }

    /**
     * Pantalla interactiva del desafío seleccionado
     */
    public function jugar(): void
    {
        $modalidad = $_GET['modalidad'] ?? 'adivina_animal';
        $modalidadesValidas = [
            'adivina_animal'    => 'Juego 1: Adivina el animal',
            'que_come'          => 'Juego 2: ¿Qué come?',
            'encuentra_habitat' => 'Juego 3: Encuentra su hábitat',
            'relaciona_parejas' => 'Juego 4: Relaciona las parejas',
            'desafio_final'     => 'Juego 5: Desafío final'
        ];

        if (!isset($modalidadesValidas[$modalidad])) {
            $modalidad = 'adivina_animal';
        }

        $nivel = ($_GET['nivel'] ?? 'explorador') === 'experto' ? 'experto' : 'explorador';
        $modo = ((int)($_GET['modo'] ?? 10) === 20) ? 20 : 10;

        $this->render('alumno/desafios/juego', [
            'titulo'          => $modalidadesValidas[$modalidad] . ' — Nivel ' . ucfirst($nivel),
            'seccionActiva'   => 'desafios',
            'modalidad'       => $modalidad,
            'nombreModalidad' => $modalidadesValidas[$modalidad],
            'nivel'           => $nivel,
            'modo'            => $modo,
            'alumnoActual'    => SessionHelper::getAlumnoData()
        ], 'alumno');
    }

    /**
     * Endpoint AJAX (Fetch API) que devuelve preguntas u opciones verificadas sin repetir
     */
    public function apiPreguntas(): void
    {
        $modalidad = $_GET['modalidad'] ?? 'adivina_animal';
        $nivel = ($_GET['nivel'] ?? 'explorador') === 'experto' ? 'experto' : 'explorador';
        $limite = ((int)($_GET['modo'] ?? 10) === 20) ? 20 : 10;

        $preguntaModel = new Pregunta();

        if ($modalidad === 'relaciona_parejas') {
            $parejas = $preguntaModel->getParejasAleatorias($nivel, $limite);
            $this->json([
                'ok'               => true,
                'tipo'             => 'parejas',
                'modalidad'        => $modalidad,
                'nivel'            => $nivel,
                'meta_solicitada'  => $limite,
                'total_disponible' => count($parejas),
                'reactivos'        => $parejas
            ]);
        }

        if ($modalidad === 'desafio_final') {
            $preguntas = $preguntaModel->getAleatoriasDesafioFinal($nivel, $limite);
        } else {
            $preguntas = $preguntaModel->getAleatoriasPorModalidad($modalidad, $nivel, $limite);
        }

        foreach ($preguntas as &$p) {
            if (!empty($p['opciones']) && is_array($p['opciones'])) {
                shuffle($p['opciones']);
            }
        }

        $this->json([
            'ok'               => true,
            'tipo'             => 'multiple',
            'modalidad'        => $modalidad,
            'nivel'            => $nivel,
            'meta_solicitada'  => $limite,
            'total_disponible' => count($preguntas),
            'reactivos'        => $preguntas
        ]);
    }

    /**
     * Endpoint AJAX (POST /api/desafio/guardar) que guarda el resultado de la partida en MySQL
     * para que el profesor vea el progreso y calificación (aprobatoria >= 80% en Desafío Final Experto)
     */
    public function apiGuardarResultado(): void
    {
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);

        if (!is_array($payload)) {
            $this->json(['ok' => false, 'error' => 'Datos de partida inválidos'], 400);
        }

        $totalReactivos = max(1, (int)($payload['totalReactivos'] ?? 10));
        $aciertos1 = max(0, (int)($payload['aciertosPrimerIntento'] ?? 0));
        $porcentaje = min(100, max(0, (int)round(($aciertos1 / $totalReactivos) * 100)));
        $calificacionBase10 = round($porcentaje / 10, 1);
        $modalidad = $payload['modalidadClave'] ?? 'adivina_animal';
        $nivel = ($payload['nivel'] ?? 'explorador') === 'experto' ? 'experto' : 'explorador';
        $esEvaluacionFinal = ($modalidad === 'desafio_final' && $nivel === 'experto');
        $aprobado = $porcentaje >= 80;

        // Si el alumno inició sesión con código de clase, persistir en MySQL
        if (SessionHelper::isAlumnoLoggedIn()) {
            $alumnoSesion = SessionHelper::getAlumnoData();
            $alumnoModel = new Alumno();

            $guardado = $alumnoModel->registrarPartida(
                (int)$alumnoSesion['id'],
                (int)$alumnoSesion['clase_id'],
                [
                    'modalidad'               => $modalidad,
                    'nombre_modalidad'        => $payload['modalidad'] ?? 'Desafío',
                    'nivel'                   => $nivel,
                    'total_reactivos'         => $totalReactivos,
                    'aciertos_primer_intento' => $aciertos1,
                    'reintentos'              => (int)($payload['reintentos'] ?? 0),
                    'puntos'                  => (int)($payload['puntos'] ?? 0),
                    'estrellas'               => (int)($payload['estrellas'] ?? 1)
                ]
            );

            if (!empty($guardado['alumno'])) {
                SessionHelper::loginAlumno($guardado['alumno']);
            }

            $this->json([
                'ok'                  => true,
                'guardado_en_bd'      => true,
                'es_evaluacion_final' => $esEvaluacionFinal,
                'porcentaje'          => $porcentaje,
                'calificacion_base10' => $calificacionBase10,
                'aprobado'            => $aprobado,
                'minimo_aprobatorio'  => 80,
                'puntos_totales_bd'   => (int)($guardado['alumno']['puntos_totales'] ?? 0)
            ]);
        }

        // Si juega sin sesión en BD, devolver de todas formas la calificación calculada
        $this->json([
            'ok'                  => true,
            'guardado_en_bd'      => false,
            'es_evaluacion_final' => $esEvaluacionFinal,
            'porcentaje'          => $porcentaje,
            'calificacion_base10' => $calificacionBase10,
            'aprobado'            => $aprobado,
            'minimo_aprobatorio'  => 80
        ]);
    }
}
