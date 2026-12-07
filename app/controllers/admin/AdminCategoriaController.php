<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: AdminCategoriaController (Sección 17.D: Categorías)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Categoria.php';

class AdminCategoriaController extends Controller
{
    /**
     * Lista y administra las categorías de animales
     */
    public function index(): void
    {
        SessionHelper::requireAdmin();

        $categoriaModel = new Categoria();
        $categorias = $categoriaModel->getTodasAdmin();

        $categoriaEditar = null;
        if (!empty($_GET['editar'])) {
            $categoriaEditar = $categoriaModel->getPorId((int)$_GET['editar']);
        }

        $this->render('admin/categorias/index', [
            'titulo'          => 'Administración de Categorías — Panel Administrativo',
            'menuActivo'      => 'categorias',
            'categorias'      => $categorias,
            'categoriaEditar' => $categoriaEditar
        ], 'admin');
    }

    /**
     * Registra una nueva categoría zoológica
     */
    public function guardar(): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/categorias');

        $nombre = SecurityHelper::sanitizeString($_POST['nombre'] ?? '');
        $descripcion = SecurityHelper::sanitizeString($_POST['descripcion'] ?? '');
        $icono = SecurityHelper::sanitizeString($_POST['icono'] ?? 'bi-feather');
        $orden = max(1, (int)($_POST['orden'] ?? 1));

        if ($nombre === '') {
            SessionHelper::setFlash('warning', 'El nombre de la categoría es obligatorio.');
            $this->redirect('/admin/categorias');
        }

        $slug = SecurityHelper::slugify($nombre);
        $categoriaModel = new Categoria();

        if ($categoriaModel->existeDuplicado($nombre, $slug)) {
            SessionHelper::setFlash('danger', 'Ya existe una categoría con ese nombre.');
            $this->redirect('/admin/categorias');
        }

        $categoriaModel->crear([
            'slug'        => $slug,
            'nombre'      => $nombre,
            'descripcion' => $descripcion,
            'icono'       => $icono ?: 'bi-feather',
            'orden'       => $orden,
            'activo'      => 1
        ]);

        SessionHelper::setFlash('success', 'Categoría "' . $nombre . '" registrada con éxito.');
        $this->redirect('/admin/categorias');
    }

    /**
     * Actualiza una categoría existente
     */
    public function actualizar(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/categorias');

        $categoriaId = (int)$id;
        $nombre = SecurityHelper::sanitizeString($_POST['nombre'] ?? '');
        $descripcion = SecurityHelper::sanitizeString($_POST['descripcion'] ?? '');
        $icono = SecurityHelper::sanitizeString($_POST['icono'] ?? 'bi-feather');
        $orden = max(1, (int)($_POST['orden'] ?? 1));

        if ($nombre === '') {
            SessionHelper::setFlash('warning', 'El nombre de la categoría no puede estar vacío.');
            $this->redirect('/admin/categorias?editar=' . $categoriaId);
        }

        $slug = SecurityHelper::slugify($nombre);
        $categoriaModel = new Categoria();

        if ($categoriaModel->existeDuplicado($nombre, $slug, $categoriaId)) {
            SessionHelper::setFlash('danger', 'Otra categoría ya utiliza ese nombre.');
            $this->redirect('/admin/categorias?editar=' . $categoriaId);
        }

        $categoriaModel->actualizar($categoriaId, [
            'slug'        => $slug,
            'nombre'      => $nombre,
            'descripcion' => $descripcion,
            'icono'       => $icono ?: 'bi-feather',
            'orden'       => $orden
        ]);

        SessionHelper::setFlash('success', 'Categoría actualizada correctamente.');
        $this->redirect('/admin/categorias');
    }

    /**
     * Activa o desactiva una categoría
     */
    public function estado(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/categorias');

        $categoriaId = (int)$id;
        $nuevoEstado = (int)($_POST['activo'] ?? 1) === 1 ? 1 : 0;

        $categoriaModel = new Categoria();
        $categoriaModel->cambiarEstado($categoriaId, $nuevoEstado);

        SessionHelper::setFlash('info', 'Se actualizó el estado de la categoría.');
        $this->redirect('/admin/categorias');
    }

    /**
     * Elimina una categoría si no tiene especies asociadas
     */
    public function eliminar(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/categorias');

        $categoriaId = (int)$id;
        $categoriaModel = new Categoria();

        if ($categoriaModel->contarAnimalesAsociados($categoriaId) > 0) {
            SessionHelper::setFlash('warning', 'No se puede eliminar esta categoría porque tiene animales registrados. Puedes desactivarla o reasignar sus animales primero.');
            $this->redirect('/admin/categorias');
        }

        $categoriaModel->eliminar($categoriaId);
        SessionHelper::setFlash('success', 'Categoría eliminada correctamente.');
        $this->redirect('/admin/categorias');
    }
}
