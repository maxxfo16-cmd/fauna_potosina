<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Front Controller Principal (Enrutamiento MVC Completo)
 * ====================================================================
 */

// 1. Cargar configuración global y conexión a base de datos
require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/Database.php';

// 2. Cargar clases del núcleo MVC
require_once CORE_PATH . '/Router.php';
require_once CORE_PATH . '/Controller.php';
require_once CORE_PATH . '/Model.php';

// 3. Cargar Helpers de Seguridad y Sesiones
require_once APP_PATH . '/helpers/SecurityHelper.php';
require_once APP_PATH . '/helpers/SessionHelper.php';

// 4. Cargar Controladores del Portal del Alumno y Docente
require_once APP_PATH . '/controllers/HomeController.php';
require_once APP_PATH . '/controllers/RegionController.php';
require_once APP_PATH . '/controllers/AnimalController.php';
require_once APP_PATH . '/controllers/DesafioController.php';
require_once APP_PATH . '/controllers/DocenteController.php';

// 5. Cargar Controladores del Panel de Administrador
require_once APP_PATH . '/controllers/admin/AuthController.php';
require_once APP_PATH . '/controllers/admin/DashboardController.php';
require_once APP_PATH . '/controllers/admin/AdminAnimalController.php';
require_once APP_PATH . '/controllers/admin/AdminRegionController.php';
require_once APP_PATH . '/controllers/admin/AdminCategoriaController.php';
require_once APP_PATH . '/controllers/admin/AdminHabitatController.php';
require_once APP_PATH . '/controllers/admin/AdminFotografiaController.php';
require_once APP_PATH . '/controllers/admin/AdminPreguntaController.php';

// Inicializar el enrutador
$router = new Router();

// ====================================================================
// A. RUTAS DE LA APLICACIÓN EDUCATIVA PARA ALUMNOS Y DOCENTES
// ====================================================================
$router->get('/', [HomeController::class, 'index']);
$router->get('/bienvenida', [HomeController::class, 'index']);
$router->post('/alumno/ingresar', [HomeController::class, 'ingresarAlumno']);
$router->get('/alumno/salir', [HomeController::class, 'salirAlumno']);
$router->get('/alumno/reconocimiento', [HomeController::class, 'descargarReconocimiento']);
$router->get('/resultados', [HomeController::class, 'resultados']);

// Exploración de las 4 Regiones de San Luis Potosí
$router->get('/regiones', [RegionController::class, 'index']);
$router->get('/region/{slug}', [RegionController::class, 'ver']);

// Catálogo y Fichas Educativas de Animales
$router->get('/animales', [AnimalController::class, 'index']);
$router->get('/animal/{id}', [AnimalController::class, 'ficha']);

// Apartado "Jugar y aprender" (5 modalidades de desafíos y API Fetch)
$router->get('/desafios', [DesafioController::class, 'index']);
$router->get('/desafios/jugar', [DesafioController::class, 'jugar']);
$router->get('/api/preguntas', [DesafioController::class, 'apiPreguntas']);
$router->post('/api/desafio/guardar', [DesafioController::class, 'apiGuardarResultado']);

// ====================================================================
// A2. RUTAS DEL PORTAL DEL DOCENTE (CÓDIGOS DE CLASE Y PROGRESO)
// ====================================================================
$router->get('/docente', function () {
    if (SessionHelper::isDocenteLoggedIn()) {
        header('Location: ' . BASE_URL . '/docente/dashboard');
    } else {
        header('Location: ' . BASE_URL . '/docente/login');
    }
    exit;
});
$router->get('/docente/login', [DocenteController::class, 'showLogin']);
$router->post('/docente/login', [DocenteController::class, 'login']);
$router->get('/docente/registro', [DocenteController::class, 'showRegistro']);
$router->post('/docente/registro', [DocenteController::class, 'registrar']);
$router->get('/docente/logout', [DocenteController::class, 'logout']);
$router->get('/docente/dashboard', [DocenteController::class, 'dashboard']);
$router->post('/docente/clases/crear', [DocenteController::class, 'crearClase']);
$router->get('/docente/clase/{id}', [DocenteController::class, 'verClase']);
$router->get('/docente/clase/{claseId}/reconocimiento/{alumnoId}', [DocenteController::class, 'descargarReconocimiento']);
$router->post('/docente/clases/estado/{id}', [DocenteController::class, 'cambiarEstadoClase']);
$router->post('/docente/clases/eliminar/{id}', [DocenteController::class, 'eliminarClase']);

// ====================================================================
// B. RUTAS DEL PANEL DE ADMINISTRADOR (PROTEGIDAS POR SESIÓN)
// ====================================================================
$router->get('/admin', function () {
    if (SessionHelper::isAdminLoggedIn()) {
        header('Location: ' . BASE_URL . '/admin/dashboard');
    } else {
        header('Location: ' . BASE_URL . '/admin/login');
    }
    exit;
});

// Autenticación y cierre de sesión (I)
$router->get('/admin/login', [AuthController::class, 'showLogin']);
$router->post('/admin/login', [AuthController::class, 'login']);
$router->get('/admin/logout', [AuthController::class, 'logout']);

// Resumen general (A) y Configuración del administrador (H)
$router->get('/admin/dashboard', [DashboardController::class, 'index']);
$router->get('/admin/configuracion', [DashboardController::class, 'configuracion']);
$router->post('/admin/configuracion/password', [DashboardController::class, 'cambiarPassword']);

// Administración de animales (B)
$router->get('/admin/animales', [AdminAnimalController::class, 'index']);
$router->get('/admin/animales/crear', [AdminAnimalController::class, 'crear']);
$router->post('/admin/animales/guardar', [AdminAnimalController::class, 'guardar']);
$router->get('/admin/animales/editar/{id}', [AdminAnimalController::class, 'editar']);
$router->post('/admin/animales/actualizar/{id}', [AdminAnimalController::class, 'actualizar']);
$router->post('/admin/animales/estado/{id}', [AdminAnimalController::class, 'estado']);
$router->post('/admin/animales/eliminar/{id}', [AdminAnimalController::class, 'eliminar']);

// Administración de regiones (C)
$router->get('/admin/regiones', [AdminRegionController::class, 'index']);
$router->get('/admin/regiones/editar/{id}', [AdminRegionController::class, 'editar']);
$router->post('/admin/regiones/actualizar/{id}', [AdminRegionController::class, 'actualizar']);

// Administración de categorías (D)
$router->get('/admin/categorias', [AdminCategoriaController::class, 'index']);
$router->post('/admin/categorias/guardar', [AdminCategoriaController::class, 'guardar']);
$router->post('/admin/categorias/actualizar/{id}', [AdminCategoriaController::class, 'actualizar']);
$router->post('/admin/categorias/estado/{id}', [AdminCategoriaController::class, 'estado']);
$router->post('/admin/categorias/eliminar/{id}', [AdminCategoriaController::class, 'eliminar']);

// Administración de hábitats (E)
$router->get('/admin/habitats', [AdminHabitatController::class, 'index']);
$router->post('/admin/habitats/guardar', [AdminHabitatController::class, 'guardar']);
$router->post('/admin/habitats/actualizar/{id}', [AdminHabitatController::class, 'actualizar']);
$router->post('/admin/habitats/estado/{id}', [AdminHabitatController::class, 'estado']);
$router->post('/admin/habitats/eliminar/{id}', [AdminHabitatController::class, 'eliminar']);

// Administración de fotografías (F)
$router->get('/admin/fotografias', [AdminFotografiaController::class, 'index']);
$router->post('/admin/fotografias/subir', [AdminFotografiaController::class, 'subir']);
$router->post('/admin/fotografias/principal/{id}', [AdminFotografiaController::class, 'principal']);
$router->post('/admin/fotografias/estado/{id}', [AdminFotografiaController::class, 'estado']);
$router->post('/admin/fotografias/eliminar/{id}', [AdminFotografiaController::class, 'eliminar']);

// Administración de preguntas (G)
$router->get('/admin/preguntas', [AdminPreguntaController::class, 'index']);
$router->get('/admin/preguntas/crear', [AdminPreguntaController::class, 'crear']);
$router->post('/admin/preguntas/guardar', [AdminPreguntaController::class, 'guardar']);
$router->get('/admin/preguntas/editar/{id}', [AdminPreguntaController::class, 'editar']);
$router->post('/admin/preguntas/actualizar/{id}', [AdminPreguntaController::class, 'actualizar']);
$router->post('/admin/preguntas/estado/{id}', [AdminPreguntaController::class, 'estado']);
$router->post('/admin/preguntas/eliminar/{id}', [AdminPreguntaController::class, 'eliminar']);

// ====================================================================
// C. RUTAS DE DIAGNÓSTICO Y SALUD DEL SISTEMA
// ====================================================================
$router->get('/test_conexion.php', function () {
    require_once ROOT_PATH . '/test_conexion.php';
});
$router->get('/test', function () {
    require_once ROOT_PATH . '/test_conexion.php';
});
$router->get('/health', function () {
    $health = Database::checkHealth();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($health, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
});

// Despachar la solicitud HTTP actual
$router->dispatch();
