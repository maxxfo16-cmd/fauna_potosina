<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: AdminRegionController (Sección 17.C: Regiones de SLP)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Region.php';

class AdminRegionController extends Controller
{
    /**
     * Lista las cuatro regiones tradicionales de San Luis Potosí
     */
    public function index(): void
    {
        SessionHelper::requireAdmin();

        $regionModel = new Region();
        $regiones = $regionModel->getTodasAdmin();

        $this->render('admin/regiones/index', [
            'titulo'     => 'Administración de Regiones — Panel Administrativo',
            'menuActivo' => 'regiones',
            'regiones'   => $regiones
        ], 'admin');
    }

    /**
     * Muestra el formulario para modificar la descripción e imagen de una región
     */
    public function editar(string $id): void
    {
        SessionHelper::requireAdmin();

        $regionModel = new Region();
        $region = $regionModel->getPorId((int)$id);

        if (!$region) {
            SessionHelper::setFlash('danger', 'La región solicitada no existe.');
            $this->redirect('/admin/regiones');
        }

        $this->render('admin/regiones/editar', [
            'titulo'     => 'Editar Región: ' . $region['nombre'],
            'menuActivo' => 'regiones',
            'region'     => $region
        ], 'admin');
    }

    /**
     * Guarda los cambios en la descripción, clima, color e imagen de la región
     */
    public function actualizar(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/regiones');

        $regionId = (int)$id;
        $regionModel = new Region();
        $regionActual = $regionModel->getPorId($regionId);

        if (!$regionActual) {
            SessionHelper::setFlash('danger', 'La región no fue encontrada.');
            $this->redirect('/admin/regiones');
        }

        $descripcion = SecurityHelper::sanitizeString($_POST['descripcion'] ?? '');
        $caracteristicas = SecurityHelper::sanitizeString($_POST['caracteristicas_geograficas'] ?? '');
        $clima = SecurityHelper::sanitizeString($_POST['clima_predominante'] ?? '');
        $colorTema = SecurityHelper::sanitizeString($_POST['color_tema'] ?? '#2e7d32');

        if ($descripcion === '') {
            SessionHelper::setFlash('warning', 'La descripción educativa de la región es obligatoria.');
            $this->redirect('/admin/regiones/editar/' . $regionId);
        }

        $rutaImagen = $regionActual['imagen'];
        if (!empty($_FILES['imagen']['name']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
            $subida = SecurityHelper::uploadSafeImage($_FILES['imagen'], 'regiones');
            if (!$subida['ok']) {
                SessionHelper::setFlash('danger', $subida['error']);
                $this->redirect('/admin/regiones/editar/' . $regionId);
            }
            $rutaImagen = $subida['ruta'];
        }

        $regionModel->actualizarRegion($regionId, [
            'descripcion'                 => $descripcion,
            'caracteristicas_geograficas' => $caracteristicas,
            'clima_predominante'          => $clima,
            'color_tema'                  => $colorTema,
            'imagen'                      => $rutaImagen
        ]);

        SessionHelper::setFlash('success', 'La región "' . $regionActual['nombre'] . '" fue actualizada correctamente.');
        $this->redirect('/admin/regiones');
    }
}
