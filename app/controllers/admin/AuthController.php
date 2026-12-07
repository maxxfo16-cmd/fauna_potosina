<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: AuthController (Inicio y Cierre de Sesión Administrativo)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Administrador.php';

class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión del administrador
     */
    public function showLogin(): void
    {
        if (SessionHelper::isAdminLoggedIn()) {
            $this->redirect('/admin/dashboard');
        }

        $this->render('admin/login', [
            'titulo' => 'Acceso Administrativo — Exploradores de la Fauna Potosina'
        ], null);
    }

    /**
     * Procesa las credenciales de inicio de sesión con password_verify y CSRF
     */
    public function login(): void
    {
        if (SessionHelper::isAdminLoggedIn()) {
            $this->redirect('/admin/dashboard');
        }

        $csrfToken = $_POST['csrf_token'] ?? null;
        if (!SecurityHelper::validateCsrfToken($csrfToken)) {
            SessionHelper::setFlash('danger', 'La sesión del formulario expiró. Por favor intenta iniciar sesión nuevamente.');
            $this->redirect('/admin/login');
        }

        $usuario = SecurityHelper::sanitizeString($_POST['usuario'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($usuario === '' || $password === '') {
            SessionHelper::setFlash('warning', 'Por favor ingresa tu nombre de usuario y contraseña.');
            $this->redirect('/admin/login');
        }

        $adminModel = new Administrador();
        $admin = $adminModel->getPorUsuario($usuario);

        if (!$admin || !SecurityHelper::verifyPassword($password, $admin['password_hash'])) {
            SessionHelper::setFlash('danger', 'Usuario o contraseña incorrectos. Verifica tus datos de acceso.');
            $this->redirect('/admin/login');
        }

        // Autenticación exitosa: regenerar ID de sesión y registrar último acceso
        SessionHelper::loginAdmin($admin);
        $adminModel->registrarAcceso((int)$admin['id']);

        SessionHelper::setFlash('success', '¡Bienvenido, ' . $admin['nombre'] . '! Sesión iniciada de forma segura.');
        $this->redirect('/admin/dashboard');
    }

    /**
     * Cierra la sesión administrativa e impide el acceso a rutas protegidas
     */
    public function logout(): void
    {
        SessionHelper::logoutAdmin();
        SessionHelper::setFlash('info', 'Has cerrado la sesión administrativa correctamente.');
        $this->redirect('/admin/login');
    }
}
