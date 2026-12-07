<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador Principal (Selector Alumno / Docente, Ingreso con Código de Clase y Resultados)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Region.php';
require_once APP_PATH . '/models/Animal.php';
require_once APP_PATH . '/models/Clase.php';
require_once APP_PATH . '/models/Alumno.php';
require_once APP_PATH . '/helpers/SecurityHelper.php';
require_once APP_PATH . '/helpers/SessionHelper.php';
require_once APP_PATH . '/helpers/PdfReconocimientoHelper.php';

class HomeController extends Controller
{
    /**
     * Pantalla inicial: Selector Docente / Alumno (si no ha iniciado sesión)
     * o Panel Principal del Alumno (si ya ingresó con su código de clase)
     */
    public function index(): void
    {
        $regionModel = new Region();
        $animalModel = new Animal();

        $regiones = $regionModel->getTodas();
        $conteos = $animalModel->getConteosResumen();

        $alumnoActual = null;
        $animalesVistosIds = [];

        if (SessionHelper::isAlumnoLoggedIn()) {
            $sesion = SessionHelper::getAlumnoData();
            $alumnoModel = new Alumno();
            $fresco = $alumnoModel->getConDetalleClase((int)$sesion['id']);
            if ($fresco) {
                SessionHelper::loginAlumno($fresco);
                $alumnoActual = SessionHelper::getAlumnoData();
                $animalesVistosIds = $alumnoModel->getIdsAnimalesVistos((int)$fresco['id']);
            } else {
                SessionHelper::logoutAlumno();
            }
        }

        $this->render('alumno/bienvenida', [
            'titulo'            => 'Exploradores de la Fauna Potosina — ¡Bienvenido a la Aventura!',
            'seccionActiva'     => 'inicio',
            'regiones'          => $regiones,
            'totalAnimales'     => $conteos['activos'],
            'alumnoActual'      => $alumnoActual,
            'animalesVistosIds' => $animalesVistosIds
        ], 'alumno');
    }

    /**
     * Procesa el ingreso del alumno con sus datos (Nombre, Apellidos) y su Código de Clase
     */
    public function ingresarAlumno(): void
    {
        $nombre = SecurityHelper::sanitizeString($_POST['nombre'] ?? '');
        $apellidos = SecurityHelper::sanitizeString($_POST['apellidos'] ?? '');
        $codigoClase = strtoupper(SecurityHelper::sanitizeString($_POST['codigo_clase'] ?? ''));

        if (mb_strlen($nombre) < 2 || mb_strlen($apellidos) < 2) {
            SessionHelper::setFlash('warning', 'Por favor escribe tu nombre y tus apellidos completos para ingresar a la clase.');
            $this->redirect('/');
        }

        if (!SecurityHelper::validarNombreSinNumeros($nombre) || !SecurityHelper::validarNombreSinNumeros($apellidos)) {
            SessionHelper::setFlash('danger', 'Tu nombre y apellidos solo deben contener letras y espacios (no se permiten números ni símbolos).');
            $this->redirect('/');
        }

        if (mb_strlen($codigoClase) < 3) {
            SessionHelper::setFlash('warning', 'Por favor escribe el código de clase que te dio tu profesor(a).');
            $this->redirect('/');
        }

        $claseModel = new Clase();
        $clase = $claseModel->getActivaPorCodigo($codigoClase);

        if (!$clase) {
            SessionHelper::setFlash(
                'danger',
                'El código de clase "' . $codigoClase . '" no existe o no está activo. Verifica el código con tu profesor(a) (ej. SLP-2025).'
            );
            $this->redirect('/');
        }

        $alumnoModel = new Alumno();
        $alumno = $alumnoModel->ingresarEnClase((int)$clase['id'], $nombre, $apellidos);

        SessionHelper::loginAlumno($alumno);
        SessionHelper::setFlash(
            'success',
            '¡Bienvenido(a) a la clase "' . $clase['nombre_clase'] . '", ' . $alumno['nombre'] . '!'
        );
        $this->redirect('/');
    }

    /**
     * Cierra la sesión actual del alumno para cambiar de alumno o volver al selector Alumno / Docente
     */
    public function salirAlumno(): void
    {
        SessionHelper::logoutAlumno();
        $this->redirect('/?aventura=terminada');
    }

    /**
     * Pantalla "Mis resultados" (Progreso del alumno en su clase y calificación del Desafío Final)
     */
    public function resultados(): void
    {
        $alumnoActual = null;
        $partidasBD = [];

        if (SessionHelper::isAlumnoLoggedIn()) {
            $sesion = SessionHelper::getAlumnoData();
            $alumnoModel = new Alumno();
            $fresco = $alumnoModel->getConDetalleClase((int)$sesion['id']);
            if ($fresco) {
                SessionHelper::loginAlumno($fresco);
                $alumnoActual = SessionHelper::getAlumnoData();
                $partidasBD = $alumnoModel->getHistorialPartidas((int)$fresco['id'], 50);
            }
        }

        $this->render('alumno/resultados', [
            'titulo'        => 'Mis Resultados y Calificación — Exploradores de la Fauna Potosina',
            'seccionActiva' => 'resultados',
            'alumnoActual'  => $alumnoActual,
            'partidasBD'    => $partidasBD
        ], 'alumno');
    }

    /**
     * Descarga el reconocimiento en PDF del alumno cuando aprobó el Desafío Final Nivel Experto (>= 80%)
     */
    public function descargarReconocimiento(): void
    {
        if (!SessionHelper::isAlumnoLoggedIn()) {
            SessionHelper::setFlash('warning', 'Ingresa primero con tu nombre y código de clase para descargar tu reconocimiento.');
            $this->redirect('/');
        }

        $sesion = SessionHelper::getAlumnoData();
        $alumnoModel = new Alumno();
        $alumno = $alumnoModel->getConDetalleClase((int)$sesion['id']);

        if (!$alumno || (int)($alumno['aprobado_desafio_final'] ?? 0) !== 1) {
            SessionHelper::setFlash('warning', 'Aún no has aprobado el Desafío Final en Nivel Experto con al menos 80%. ¡Inténtalo para obtener tu reconocimiento!');
            $this->redirect('/resultados');
        }

        $alumno['nombre_completo'] = trim($alumno['nombre'] . ' ' . $alumno['apellidos']);
        PdfReconocimientoHelper::descargarDiploma($alumno);
    }
}
