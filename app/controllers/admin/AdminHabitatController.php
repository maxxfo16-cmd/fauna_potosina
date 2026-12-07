<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: AdminHabitatController (Sección 17.E: Hábitats)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Habitat.php';

class AdminHabitatController extends Controller
{
    /**
     * Lista y administra los hábitats potosinos
     */
    public function index(): void
    {
        SessionHelper::requireAdmin();

        $habitatModel = new Habitat();
        $habitats = $habitatModel->getTodosAdmin();

        $habitatEditar = null;
        if (!empty($_GET['editar'])) {
            $habitatEditar = $habitatModel->getPorId((int)$_GET['editar']);
        }

        $this->render('admin/habitats/index', [
            'titulo'        => 'Administración de Hábitats — Panel Administrativo',
            'menuActivo'    => 'habitats',
            'habitats'      => $habitats,
            'habitatEditar' => $habitatEditar
        ], 'admin');
    }

    /**
     * Crea un nuevo hábitat
     */
    public function guardar(): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/habitats');

        $nombre = SecurityHelper::sanitizeString($_POST['nombre'] ?? '');
        $descripcion = SecurityHelper::sanitizeString($_POST['descripcion'] ?? '');

        if ($nombre === '') {
            SessionHelper::setFlash('warning', 'El nombre del hábitat es obligatorio.');
            $this->redirect('/admin/habitats');
        }

        $slug = SecurityHelper::slugify($nombre);
        $habitatModel = new Habitat();

        if ($habitatModel->existeDuplicado($nombre, $slug)) {
            SessionHelper::setFlash('danger', 'Ya existe un hábitat registrado con ese nombre.');
            $this->redirect('/admin/habitats');
        }

        $rutaImagen = 'img/habitats/default_habitat.jpg';
        if (!empty($_FILES['imagen']['name']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
            $subida = SecurityHelper::uploadSafeImage($_FILES['imagen'], 'habitats');
            if (!$subida['ok']) {
                SessionHelper::setFlash('danger', $subida['error']);
                $this->redirect('/admin/habitats');
            }
            $rutaImagen = $subida['ruta'];
        }

        $habitatModel->crear([
            'slug'        => $slug,
            'nombre'      => $nombre,
            'descripcion' => $descripcion,
            'imagen'      => $rutaImagen,
            'activo'      => 1
        ]);

        SessionHelper::setFlash('success', 'Hábitat "' . $nombre . '" agregado correctamente.');
        $this->redirect('/admin/habitats');
    }

    /**
     * Actualiza un hábitat existente
     */
    public function actualizar(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/habitats');

        $habitatId = (int)$id;
        $habitatModel = new Habitat();
        $actual = $habitatModel->getPorId($habitatId);

        if (!$actual) {
            SessionHelper::setFlash('danger', 'El hábitat no existe.');
            $this->redirect('/admin/habitats');
        }

        $nombre = SecurityHelper::sanitizeString($_POST['nombre'] ?? '');
        $descripcion = SecurityHelper::sanitizeString($_POST['descripcion'] ?? '');

        if ($nombre === '') {
            SessionHelper::setFlash('warning', 'El nombre del hábitat es obligatorio.');
            $this->redirect('/admin/habitats?editar=' . $habitatId);
        }

        $slug = SecurityHelper::slugify($nombre);
        if ($habitatModel->existeDuplicado($nombre, $slug, $habitatId)) {
            SessionHelper::setFlash('danger', 'Otro hábitat ya tiene ese nombre.');
            $this->redirect('/admin/habitats?editar=' . $habitatId);
        }

        $rutaImagen = $actual['imagen'] ?: 'img/habitats/default_habitat.jpg';
        if (!empty($_FILES['imagen']['name']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
            $subida = SecurityHelper::uploadSafeImage($_FILES['imagen'], 'habitats');
            if (!$subida['ok']) {
                SessionHelper::setFlash('danger', $subida['error']);
                $this->redirect('/admin/habitats?editar=' . $habitatId);
            }
            $rutaImagen = $subida['ruta'];
        }

        $habitatModel->actualizar($habitatId, [
            'slug'        => $slug,
            'nombre'      => $nombre,
            'descripcion' => $descripcion,
            'imagen'      => $rutaImagen
        ]);

        SessionHelper::setFlash('success', 'Hábitat actualizado con éxito.');
        $this->redirect('/admin/habitats');
    }

    /**
     * Cambia el estado activo/inactivo de un hábitat
     */
    public function estado(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/habitats');

        $habitatId = (int)$id;
        $nuevoEstado = (int)($_POST['activo'] ?? 1) === 1 ? 1 : 0;

        $habitatModel = new Habitat();
        $habitatModel->cambiarEstado($habitatId, $nuevoEstado);

        SessionHelper::setFlash('info', 'Estado del hábitat actualizado.');
        $this->redirect('/admin/habitats');
    }

    /**
     * Elimina un hábitat si no tiene especies vinculadas
     */
    public function eliminar(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/habitats');

        $habitatId = (int)$id;
        $habitatModel = new Habitat();

        if ($habitatModel->contarAnimalesAsociados($habitatId) > 0) {
            SessionHelper::setFlash('warning', 'No se puede eliminar este hábitat porque hay animales asociados a él.');
            $this->redirect('/admin/habitats');
        }

        $habitatModel->eliminar($habitatId);
        SessionHelper::setFlash('success', 'Hábitat eliminado correctamente.');
        $this->redirect('/admin/habitats');
    }
}
