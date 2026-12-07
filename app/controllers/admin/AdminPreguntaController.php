<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: AdminPreguntaController (Sección 17.G: Preguntas)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Pregunta.php';
require_once APP_PATH . '/models/Animal.php';

class AdminPreguntaController extends Controller
{
    /**
     * Lista y filtra el banco de preguntas educativas
     */
    public function index(): void
    {
        SessionHelper::requireAdmin();

        $modalidad = SecurityHelper::sanitizeString($_GET['modalidad'] ?? '');
        $dificultad = SecurityHelper::sanitizeString($_GET['dificultad'] ?? '');
        $animalId = !empty($_GET['animal_id']) ? (int)$_GET['animal_id'] : null;
        $estado = (isset($_GET['estado']) && $_GET['estado'] !== '') ? (int)$_GET['estado'] : null;

        $preguntaModel = new Pregunta();
        $animalModel = new Animal();

        $preguntas = $preguntaModel->getTodasAdmin($modalidad, $dificultad, $animalId, $estado);
        $animales = $animalModel->getTodosAdmin();
        $stats = $preguntaModel->getEstadisticasResumen();

        $this->render('admin/preguntas/index', [
            'titulo'     => 'Administración de Preguntas — Panel Administrativo',
            'menuActivo' => 'preguntas',
            'preguntas'  => $preguntas,
            'animales'   => $animales,
            'stats'      => $stats,
            'filtros'    => [
                'modalidad'  => $modalidad,
                'dificultad' => $dificultad,
                'animal_id'  => $animalId,
                'estado'     => $estado
            ]
        ], 'admin');
    }

    /**
     * Formulario para crear una nueva pregunta con sus opciones
     */
    public function crear(): void
    {
        SessionHelper::requireAdmin();

        $animalModel = new Animal();

        $this->render('admin/preguntas/formulario', [
            'titulo'     => 'Registrar Nueva Pregunta',
            'menuActivo' => 'preguntas',
            'modo'       => 'crear',
            'pregunta'   => null,
            'animales'   => $animalModel->getTodosAdmin()
        ], 'admin');
    }

    /**
     * Valida y guarda una nueva pregunta y sus opciones de respuesta
     */
    public function guardar(): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/preguntas/crear');

        $validacion = $this->procesarFormularioPregunta();
        if (!$validacion['ok']) {
            SessionHelper::setFlash('danger', $validacion['error']);
            $this->redirect('/admin/preguntas/crear');
        }

        $preguntaModel = new Pregunta();
        $preguntaModel->crearConOpciones($validacion['pregunta'], $validacion['opciones']);

        SessionHelper::setFlash('success', 'La pregunta y sus opciones educativas fueron registradas correctamente.');
        $this->redirect('/admin/preguntas');
    }

    /**
     * Formulario para editar una pregunta existente y sus opciones
     */
    public function editar(string $id): void
    {
        SessionHelper::requireAdmin();

        $preguntaModel = new Pregunta();
        $pregunta = $preguntaModel->getPorIdConOpciones((int)$id);

        if (!$pregunta) {
            SessionHelper::setFlash('danger', 'La pregunta solicitada no existe.');
            $this->redirect('/admin/preguntas');
        }

        $animalModel = new Animal();

        $this->render('admin/preguntas/formulario', [
            'titulo'     => 'Editar Pregunta #' . $pregunta['id'],
            'menuActivo' => 'preguntas',
            'modo'       => 'editar',
            'pregunta'   => $pregunta,
            'animales'   => $animalModel->getTodosAdmin()
        ], 'admin');
    }

    /**
     * Valida y actualiza una pregunta existente y sus opciones
     */
    public function actualizar(string $id): void
    {
        SessionHelper::requireAdmin();
        $preguntaId = (int)$id;
        SecurityHelper::verifyCsrfOrRedirect('/admin/preguntas/editar/' . $preguntaId);

        $preguntaModel = new Pregunta();
        $actual = $preguntaModel->getPorIdConOpciones($preguntaId);

        if (!$actual) {
            SessionHelper::setFlash('danger', 'La pregunta no existe.');
            $this->redirect('/admin/preguntas');
        }

        $validacion = $this->procesarFormularioPregunta($actual['imagen_apoyo']);
        if (!$validacion['ok']) {
            SessionHelper::setFlash('danger', $validacion['error']);
            $this->redirect('/admin/preguntas/editar/' . $preguntaId);
        }

        $preguntaModel->actualizarConOpciones($preguntaId, $validacion['pregunta'], $validacion['opciones']);

        SessionHelper::setFlash('success', 'La pregunta #' . $preguntaId . ' fue actualizada correctamente.');
        $this->redirect('/admin/preguntas');
    }

    /**
     * Activa o desactiva una pregunta
     */
    public function estado(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/preguntas');

        $preguntaId = (int)$id;
        $nuevoEstado = (int)($_POST['activo'] ?? 1) === 1 ? 1 : 0;

        $preguntaModel = new Pregunta();
        $preguntaModel->cambiarEstado($preguntaId, $nuevoEstado);

        SessionHelper::setFlash('info', 'Estado de la pregunta actualizado.');
        $this->redirect('/admin/preguntas');
    }

    /**
     * Elimina una pregunta y sus opciones
     */
    public function eliminar(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/preguntas');

        $preguntaId = (int)$id;
        $preguntaModel = new Pregunta();
        $preguntaModel->eliminar($preguntaId);

        SessionHelper::setFlash('success', 'La pregunta fue eliminada del banco de reactivos.');
        $this->redirect('/admin/preguntas');
    }

    /**
     * Valida que la pregunta tenga enunciado, explicación, modalidad, dificultad y opciones válidas
     */
    private function procesarFormularioPregunta(?string $imagenActual = null): array
    {
        $modalidad = $_POST['modalidad'] ?? '';
        $modalidadesPermitidas = ['adivina_animal', 'que_come', 'encuentra_habitat', 'relaciona_parejas'];
        if (!in_array($modalidad, $modalidadesPermitidas, true)) {
            return ['ok' => false, 'error' => 'Selecciona una modalidad de desafío válida.'];
        }

        $dificultad = $_POST['nivel_dificultad'] ?? 'explorador';
        if (!in_array($dificultad, ['explorador', 'experto'], true)) {
            $dificultad = 'explorador';
        }

        $animalId = !empty($_POST['animal_id']) ? (int)$_POST['animal_id'] : null;
        $enunciado = SecurityHelper::sanitizeString($_POST['enunciado'] ?? '');
        $explicacion = SecurityHelper::sanitizeString($_POST['explicacion_educativa'] ?? '');
        $activo = isset($_POST['activo']) ? ((int)$_POST['activo'] === 1 ? 1 : 0) : 1;

        if ($enunciado === '' || $explicacion === '') {
            return ['ok' => false, 'error' => 'El enunciado de la pregunta y la explicación educativa son obligatorios.'];
        }

        // Imagen de apoyo: si no se subió archivo pero hay animal seleccionado, usar la foto del animal
        $rutaImagen = $imagenActual;
        if (!empty($_FILES['imagen_apoyo']['name']) && $_FILES['imagen_apoyo']['error'] !== UPLOAD_ERR_NO_FILE) {
            $subida = SecurityHelper::uploadSafeImage($_FILES['imagen_apoyo'], 'fotografias');
            if (!$subida['ok']) {
                return ['ok' => false, 'error' => $subida['error']];
            }
            $rutaImagen = $subida['ruta'];
        } elseif (!$rutaImagen && $animalId) {
            $animalModel = new Animal();
            $animal = $animalModel->getPorIdAdmin($animalId);
            if ($animal && !empty($animal['fotografia_principal'])) {
                $rutaImagen = $animal['fotografia_principal'];
            }
        }

        $opcionesFinales = [];

        if ($modalidad === 'relaciona_parejas') {
            $izquierdas = $_POST['pareja_izq'] ?? [];
            $derechas = $_POST['pareja_der'] ?? [];

            $parIndex = 1;
            foreach ($izquierdas as $idx => $txtIzq) {
                $limpioIzq = SecurityHelper::sanitizeString($txtIzq);
                $limpioDer = SecurityHelper::sanitizeString($derechas[$idx] ?? '');

                if ($limpioIzq !== '' && $limpioDer !== '') {
                    $clave = 'P' . $parIndex;
                    $opcionesFinales[] = [
                        'texto'        => $limpioIzq,
                        'es_correcta'  => 1,
                        'pareja_clave' => $clave,
                        'imagen'       => null
                    ];
                    $opcionesFinales[] = [
                        'texto'        => $limpioDer,
                        'es_correcta'  => 1,
                        'pareja_clave' => $clave,
                        'imagen'       => null
                    ];
                    $parIndex++;
                }
            }

            if ($parIndex <= 2) {
                return ['ok' => false, 'error' => 'Para el juego de relacionar parejas debes registrar al menos 2 parejas completas.'];
            }
        } else {
            $textosOpciones = $_POST['opciones_texto'] ?? [];
            $indiceCorrecta = isset($_POST['opcion_correcta']) ? (int)$_POST['opcion_correcta'] : -1;

            $tieneCorrecta = false;
            foreach ($textosOpciones as $idx => $txtOp) {
                $limpio = SecurityHelper::sanitizeString($txtOp);
                if ($limpio !== '') {
                    $esCorrecta = ((int)$idx === $indiceCorrecta) ? 1 : 0;
                    if ($esCorrecta === 1) {
                        $tieneCorrecta = true;
                    }
                    $opcionesFinales[] = [
                        'texto'        => $limpio,
                        'es_correcta'  => $esCorrecta,
                        'pareja_clave' => null,
                        'imagen'       => null
                    ];
                }
            }

            if (count($opcionesFinales) < 2) {
                return ['ok' => false, 'error' => 'La pregunta debe contar con al menos 2 opciones de respuesta (se recomiendan 4).'];
            }

            if (!$tieneCorrecta) {
                return ['ok' => false, 'error' => 'Debes marcar cuál de las opciones registradas es la respuesta correcta.'];
            }
        }

        return [
            'ok'       => true,
            'pregunta' => [
                'animal_id'             => $animalId,
                'modalidad'             => $modalidad,
                'nivel_dificultad'      => $dificultad,
                'enunciado'             => $enunciado,
                'imagen_apoyo'          => $rutaImagen,
                'explicacion_educativa' => $explicacion,
                'activo'                => $activo
            ],
            'opciones' => $opcionesFinales
        ];
    }
}
