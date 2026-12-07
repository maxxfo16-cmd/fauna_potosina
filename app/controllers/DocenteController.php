<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: DocenteController (Portal del Profesor, Códigos de Clase y Progreso de Alumnos)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Docente.php';
require_once APP_PATH . '/models/Clase.php';
require_once APP_PATH . '/models/Alumno.php';
require_once APP_PATH . '/models/Animal.php';
require_once APP_PATH . '/helpers/SecurityHelper.php';
require_once APP_PATH . '/helpers/SessionHelper.php';
require_once APP_PATH . '/helpers/PdfReconocimientoHelper.php';

class DocenteController extends Controller
{
    /**
     * Muestra la pantalla de inicio de sesión para docentes
     */
    public function showLogin(): void
    {
        if (SessionHelper::isDocenteLoggedIn()) {
            $this->redirect('/docente/dashboard');
        }

        $this->render('docente/login', [
            'titulo' => 'Ingreso de Docente — Exploradores de la Fauna Potosina'
        ], 'docente');
    }

    /**
     * Procesa el inicio de sesión del docente
     */
    public function login(): void
    {
        if (!SecurityHelper::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            SessionHelper::setFlash('danger', 'Token de seguridad inválido. Intenta de nuevo.');
            $this->redirect('/docente/login');
        }

        $usuario = SecurityHelper::sanitizeString($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($usuario === '' || $password === '') {
            SessionHelper::setFlash('warning', 'Por favor ingresa tu correo electrónico y tu contraseña.');
            $this->redirect('/docente/login');
        }

        // Permitir cuenta demo 'docente' o exigir estructura formal de correo electrónico
        if (strtolower($usuario) !== 'docente' && !SecurityHelper::validarEmail($usuario)) {
            SessionHelper::setFlash('danger', 'Por favor ingresa un correo electrónico válido (ejemplo: nombre@escuela.edu.mx).');
            $this->redirect('/docente/login');
        }

        $docenteModel = new Docente();
        $docente = $docenteModel->getPorUsuario($usuario);

        if (!$docente || (int)$docente['activo'] !== 1 || !SecurityHelper::verifyPassword($password, $docente['password_hash'])) {
            SessionHelper::setFlash('danger', 'Usuario o contraseña incorrectos.');
            $this->redirect('/docente/login');
        }

        $docenteModel->actualizarUltimoAcceso((int)$docente['id']);
        SessionHelper::loginDocente($docente);
        SessionHelper::setFlash('success', '¡Bienvenido(a), ' . $docente['nombre_completo'] . '!');
        $this->redirect('/docente/dashboard');
    }

    /**
     * Muestra el formulario de registro para nuevos docentes
     */
    public function showRegistro(): void
    {
        if (SessionHelper::isDocenteLoggedIn()) {
            $this->redirect('/docente/dashboard');
        }

        $this->render('docente/registro', [
            'titulo' => 'Registro de Docente — Exploradores de la Fauna Potosina'
        ], 'docente');
    }

    /**
     * Procesa el registro de un nuevo docente
     */
    public function registrar(): void
    {
        if (!SecurityHelper::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            SessionHelper::setFlash('danger', 'Token de seguridad inválido. Intenta nuevamente.');
            $this->redirect('/docente/registro');
        }

        $nombreCompleto = SecurityHelper::sanitizeString($_POST['nombre_completo'] ?? '');
        $usuario = SecurityHelper::sanitizeString($_POST['usuario'] ?? '');
        $escuela = SecurityHelper::sanitizeString($_POST['escuela'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        if (mb_strlen($nombreCompleto) < 3) {
            SessionHelper::setFlash('warning', 'Por favor escribe tu nombre completo (mínimo 3 letras).');
            $this->redirect('/docente/registro');
        }

        if (!SecurityHelper::validarNombreSinNumeros($nombreCompleto, true)) {
            SessionHelper::setFlash('danger', 'El nombre del docente no puede contener números ni símbolos inválidos (solo letras, espacios y punto).');
            $this->redirect('/docente/registro');
        }

        if (!SecurityHelper::validarEmail($usuario)) {
            SessionHelper::setFlash('danger', 'Debes ingresar un correo electrónico con estructura válida (ejemplo: profesor@escuela.edu.mx).');
            $this->redirect('/docente/registro');
        }

        $checkPass = SecurityHelper::validarPasswordDocente($password);
        if (!$checkPass['ok']) {
            SessionHelper::setFlash('warning', $checkPass['error']);
            $this->redirect('/docente/registro');
        }

        if ($password !== $passwordConfirm) {
            SessionHelper::setFlash('warning', 'Las contraseñas no coinciden.');
            $this->redirect('/docente/registro');
        }

        $docenteModel = new Docente();
        if ($docenteModel->getPorUsuario($usuario)) {
            SessionHelper::setFlash('danger', 'Ese usuario o correo ya está registrado. Elige otro o inicia sesión.');
            $this->redirect('/docente/registro');
        }

        $nuevoId = $docenteModel->crear([
            'nombre_completo' => $nombreCompleto,
            'usuario'         => $usuario,
            'escuela'         => $escuela,
            'password'        => $password
        ]);

        $docente = $docenteModel->getPorId($nuevoId);
        SessionHelper::loginDocente($docente);
        SessionHelper::setFlash('success', '¡Cuenta de docente creada con éxito! Ahora puedes generar tu primer código de clase.');
        $this->redirect('/docente/dashboard');
    }

    /**
     * Cierra la sesión del docente
     */
    public function logout(): void
    {
        SessionHelper::logoutDocente();
        SessionHelper::setFlash('info', 'Has cerrado tu sesión de docente.');
        $this->redirect('/');
    }

    /**
     * Panel principal del docente: Mis clases, creación de códigos de clase y métricas
     */
    public function dashboard(): void
    {
        SessionHelper::requireDocente();
        $docente = SessionHelper::getDocenteData();
        $docenteId = (int)$docente['id'];

        $docenteModel = new Docente();
        $claseModel = new Clase();

        $estadisticas = $docenteModel->getResumenEstadisticas($docenteId);
        $clases = $claseModel->getPorDocente($docenteId);
        $codigoSugerido = $claseModel->generarCodigoUnico();

        $this->render('docente/dashboard', [
            'titulo'         => 'Panel del Docente — Mis Clases y Códigos',
            'docente'        => $docente,
            'estadisticas'   => $estadisticas,
            'clases'         => $clases,
            'codigoSugerido' => $codigoSugerido
        ], 'docente');
    }

    /**
     * Crea una nueva clase con código de clase único para el docente
     */
    public function crearClase(): void
    {
        SessionHelper::requireDocente();
        if (!SecurityHelper::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            SessionHelper::setFlash('danger', 'Token CSRF inválido.');
            $this->redirect('/docente/dashboard');
        }

        $docente = SessionHelper::getDocenteData();
        $nombreClase = SecurityHelper::sanitizeString($_POST['nombre_clase'] ?? '');
        $gradoGrupo = SecurityHelper::sanitizeString($_POST['grado_grupo'] ?? '');
        $descripcion = SecurityHelper::sanitizeString($_POST['descripcion'] ?? '');
        $codigoPersonalizado = SecurityHelper::sanitizeString($_POST['codigo_clase'] ?? '');

        if (mb_strlen($nombreClase) < 2) {
            SessionHelper::setFlash('warning', 'Por favor indica el nombre de la clase o materia.');
            $this->redirect('/docente/dashboard');
        }

        $claseModel = new Clase();
        if ($codigoPersonalizado !== '' && $claseModel->existeCodigo($codigoPersonalizado)) {
            SessionHelper::setFlash('warning', 'El código "' . strtoupper($codigoPersonalizado) . '" ya está en uso. Se generó un código único automáticamente.');
            $codigoPersonalizado = '';
        }

        $creada = $claseModel->crear((int)$docente['id'], [
            'nombre_clase' => $nombreClase,
            'grado_grupo'  => $gradoGrupo,
            'descripcion'  => $descripcion,
            'codigo_clase' => $codigoPersonalizado
        ]);

        SessionHelper::setFlash(
            'success',
            '¡Clase creada! Comparte el código de clase "' . $creada['codigo_clase'] . '" con tus alumnos para que ingresen.'
        );
        $this->redirect('/docente/clase/' . $creada['id']);
    }

    /**
     * Muestra la lista de alumnos que han ingresado a una clase, sus puntos, progreso y calificación del Desafío Final
     */
    public function verClase(string $id): void
    {
        SessionHelper::requireDocente();
        $docente = SessionHelper::getDocenteData();
        $claseId = (int)$id;

        $claseModel = new Clase();
        $clase = $claseModel->getPorIdYDocente($claseId, (int)$docente['id']);

        if (!$clase) {
            SessionHelper::setFlash('danger', 'No se encontró la clase solicitada.');
            $this->redirect('/docente/dashboard');
        }

        $alumnoModel = new Alumno();
        $animalModel = new Animal();

        $alumnos = $alumnoModel->getPorClase($claseId);
        $conteosAnimales = $animalModel->getConteosResumen();

        // Cargar el historial de partidas de cada alumno para consulta del profesor
        foreach ($alumnos as &$al) {
            $al['partidas'] = $alumnoModel->getHistorialPartidas((int)$al['id'], 20);
        }
        unset($al);

        $this->render('docente/clase_detalle', [
            'titulo'        => 'Progreso de Alumnos — ' . $clase['nombre_clase'] . ' (' . $clase['codigo_clase'] . ')',
            'docente'       => $docente,
            'clase'         => $clase,
            'alumnos'       => $alumnos,
            'totalAnimales' => $conteosAnimales['activos']
        ], 'docente');
    }

    /**
     * Activa o desactiva una clase del docente
     */
    public function cambiarEstadoClase(string $id): void
    {
        SessionHelper::requireDocente();
        if (!SecurityHelper::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            SessionHelper::setFlash('danger', 'Token CSRF inválido.');
            $this->redirect('/docente/dashboard');
        }

        $docente = SessionHelper::getDocenteData();
        $nuevoEstado = (int)($_POST['activo'] ?? 1);

        $claseModel = new Clase();
        $claseModel->cambiarEstado((int)$id, (int)$docente['id'], $nuevoEstado);

        SessionHelper::setFlash('info', 'Estado del código de clase actualizado.');
        $this->redirect('/docente/dashboard');
    }

    /**
     * Elimina una clase y sus registros asociados
     */
    public function eliminarClase(string $id): void
    {
        SessionHelper::requireDocente();
        if (!SecurityHelper::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            SessionHelper::setFlash('danger', 'Token CSRF inválido.');
            $this->redirect('/docente/dashboard');
        }

        $docente = SessionHelper::getDocenteData();
        $claseModel = new Clase();
        $claseModel->eliminar((int)$id, (int)$docente['id']);

        SessionHelper::setFlash('success', 'La clase fue eliminada correctamente.');
        $this->redirect('/docente/dashboard');
    }

    /**
     * Descarga el reconocimiento PDF de un alumno de la clase del docente que haya aprobado el Desafío Final Experto
     */
    public function descargarReconocimiento(string $claseId, string $alumnoId): void
    {
        SessionHelper::requireDocente();
        $docente = SessionHelper::getDocenteData();

        $claseModel = new Clase();
        $clase = $claseModel->getPorIdYDocente((int)$claseId, (int)$docente['id']);
        if (!$clase) {
            SessionHelper::setFlash('danger', 'No tienes permiso para acceder a esta clase.');
            $this->redirect('/docente/dashboard');
        }

        $alumnoModel = new Alumno();
        $alumno = $alumnoModel->getConDetalleClase((int)$alumnoId);

        if (!$alumno || (int)$alumno['clase_id'] !== (int)$claseId || (int)($alumno['aprobado_desafio_final'] ?? 0) !== 1) {
            SessionHelper::setFlash('warning', 'El alumno aún no ha aprobado el Desafío Final Nivel Experto (mínimo 80%) para emitir su reconocimiento.');
            $this->redirect('/docente/clase/' . (int)$claseId);
        }

        $alumno['nombre_completo'] = trim($alumno['nombre'] . ' ' . $alumno['apellidos']);
        PdfReconocimientoHelper::descargarDiploma($alumno);
    }
}
