<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: DashboardController (Resumen General y Configuración)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Animal.php';
require_once APP_PATH . '/models/Region.php';
require_once APP_PATH . '/models/Categoria.php';
require_once APP_PATH . '/models/Habitat.php';
require_once APP_PATH . '/models/Fotografia.php';
require_once APP_PATH . '/models/Pregunta.php';
require_once APP_PATH . '/models/Administrador.php';

class DashboardController extends Controller
{
    /**
     * Sección 17.A: Resumen general del sistema
     */
    public function index(): void
    {
        SessionHelper::requireAdmin();

        $animalModel = new Animal();
        $regionModel = new Region();
        $categoriaModel = new Categoria();
        $habitatModel = new Habitat();
        $fotoModel = new Fotografia();
        $preguntaModel = new Pregunta();

        $conteosAnimales = $animalModel->getConteosResumen();
        $regiones = $regionModel->getTodasAdmin();
        $categorias = $categoriaModel->getTodasAdmin();
        $habitats = $habitatModel->getTodosAdmin();
        $totalFotos = $fotoModel->contarTotal();
        $statsPreguntas = $preguntaModel->getEstadisticasResumen();

        $this->render('admin/dashboard', [
            'titulo'          => 'Resumen General — Panel Administrativo',
            'menuActivo'      => 'dashboard',
            'conteosAnimales' => $conteosAnimales,
            'regiones'        => $regiones,
            'categorias'      => $categorias,
            'totalCategorias' => count($categorias),
            'totalHabitats'   => count($habitats),
            'totalFotos'      => $totalFotos,
            'statsPreguntas'  => $statsPreguntas
        ], 'admin');
    }

    /**
     * Sección 17.H: Configuración del administrador (cambio seguro de contraseña)
     */
    public function configuracion(): void
    {
        SessionHelper::requireAdmin();

        $adminSession = SessionHelper::getAdminData();
        $adminModel = new Administrador();
        $admin = $adminModel->getPorId((int)$adminSession['id']);

        $this->render('admin/configuracion', [
            'titulo'     => 'Configuración del Administrador',
            'menuActivo' => 'configuracion',
            'admin'      => $admin
        ], 'admin');
    }

    /**
     * Procesa el cambio seguro de contraseña mediante password_verify y password_hash
     */
    public function cambiarPassword(): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/configuracion');

        $adminSession = SessionHelper::getAdminData();
        $adminId = (int)$adminSession['id'];

        $passwordActual = (string)($_POST['password_actual'] ?? '');
        $passwordNueva = (string)($_POST['password_nueva'] ?? '');
        $passwordConfirmar = (string)($_POST['password_confirmar'] ?? '');

        if ($passwordActual === '' || $passwordNueva === '' || $passwordConfirmar === '') {
            SessionHelper::setFlash('warning', 'Todos los campos de contraseña son obligatorios.');
            $this->redirect('/admin/configuracion');
        }

        if (strlen($passwordNueva) < 8) {
            SessionHelper::setFlash('warning', 'La nueva contraseña debe tener al menos 8 caracteres.');
            $this->redirect('/admin/configuracion');
        }

        if ($passwordNueva !== $passwordConfirmar) {
            SessionHelper::setFlash('danger', 'La confirmación de la nueva contraseña no coincide.');
            $this->redirect('/admin/configuracion');
        }

        $adminModel = new Administrador();
        $admin = $adminModel->getPorId($adminId);

        if (!$admin || !SecurityHelper::verifyPassword($passwordActual, $admin['password_hash'])) {
            SessionHelper::setFlash('danger', 'La contraseña actual ingresada es incorrecta.');
            $this->redirect('/admin/configuracion');
        }

        $nuevoHash = SecurityHelper::hashPassword($passwordNueva);
        $adminModel->cambiarPassword($adminId, $nuevoHash);

        // Regenerar ID de sesión tras cambio de credenciales
        session_regenerate_id(true);

        SessionHelper::setFlash('success', 'La contraseña del administrador se actualizó de manera segura.');
        $this->redirect('/admin/configuracion');
    }
}
