<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: AdminFotografiaController (Sección 17.F: Fotografías)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Fotografia.php';
require_once APP_PATH . '/models/Animal.php';

class AdminFotografiaController extends Controller
{
    /**
     * Muestra la galería de fotografías y el formulario de carga segura
     */
    public function index(): void
    {
        SessionHelper::requireAdmin();

        $animalIdFiltro = !empty($_GET['animal_id']) ? (int)$_GET['animal_id'] : null;

        $fotoModel = new Fotografia();
        $animalModel = new Animal();

        $fotografias = $fotoModel->getTodasConAnimal($animalIdFiltro);
        $animales = $animalModel->getTodosAdmin();

        $this->render('admin/fotografias/index', [
            'titulo'         => 'Administración de Fotografías — Panel Administrativo',
            'menuActivo'     => 'fotografias',
            'fotografias'    => $fotografias,
            'animales'       => $animales,
            'animalIdFiltro' => $animalIdFiltro
        ], 'admin');
    }

    /**
     * Valida y guarda una nueva fotografía relacionándola con un animal
     */
    public function subir(): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/fotografias');

        $animalId = (int)($_POST['animal_id'] ?? 0);
        $titulo = SecurityHelper::sanitizeString($_POST['titulo'] ?? '');
        $autor = SecurityHelper::sanitizeString($_POST['autor'] ?? '');
        $fuente = SecurityHelper::sanitizeString($_POST['fuente'] ?? '');
        $licencia = SecurityHelper::sanitizeString($_POST['licencia'] ?? 'CC BY 4.0');
        $esPrincipal = !empty($_POST['es_principal']) ? 1 : 0;

        if ($animalId <= 0 || $autor === '' || $fuente === '' || $licencia === '') {
            SessionHelper::setFlash('warning', 'El animal, autor, fuente y licencia de la fotografía son obligatorios.');
            $this->redirect('/admin/fotografias');
        }

        if (empty($_FILES['archivo']['name'])) {
            SessionHelper::setFlash('warning', 'Debes seleccionar un archivo de imagen (JPG, PNG o WebP).');
            $this->redirect('/admin/fotografias');
        }

        $subida = SecurityHelper::uploadSafeImage($_FILES['archivo'], 'fotografias');
        if (!$subida['ok']) {
            SessionHelper::setFlash('danger', $subida['error']);
            $this->redirect('/admin/fotografias');
        }

        $fotoModel = new Fotografia();
        $fotoModel->crear([
            'animal_id'    => $animalId,
            'ruta_archivo' => $subida['ruta'],
            'titulo'       => $titulo ?: 'Fotografía de especie potosina',
            'autor'        => $autor,
            'fuente'       => $fuente,
            'licencia'     => $licencia,
            'es_principal' => $esPrincipal,
            'orden'        => 1,
            'activo'       => 1
        ]);

        SessionHelper::setFlash('success', 'La fotografía se subió y asoció correctamente al animal.');
        $this->redirect('/admin/fotografias?animal_id=' . $animalId);
    }

    /**
     * Establece una fotografía existente como la principal de su especie
     */
    public function principal(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/fotografias');

        $fotoModel = new Fotografia();
        if ($fotoModel->marcarComoPrincipal((int)$id)) {
            SessionHelper::setFlash('success', 'Se actualizó la fotografía principal del animal.');
        }

        $this->redirect('/admin/fotografias');
    }

    /**
     * Activa o desactiva una fotografía
     */
    public function estado(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/fotografias');

        $fotoId = (int)$id;
        $nuevoEstado = (int)($_POST['activo'] ?? 1) === 1 ? 1 : 0;

        $fotoModel = new Fotografia();
        $fotoModel->cambiarEstado($fotoId, $nuevoEstado);

        SessionHelper::setFlash('info', 'Estado de la fotografía actualizado.');
        $this->redirect('/admin/fotografias');
    }

    /**
     * Elimina el registro de una fotografía (y su archivo si fue subido a uploads/)
     */
    public function eliminar(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/fotografias');

        $fotoId = (int)$id;
        $fotoModel = new Fotografia();
        $foto = $fotoModel->getPorId($fotoId);

        if ($foto) {
            // Si el archivo físico está en uploads/, eliminarlo del disco
            if (str_starts_with($foto['ruta_archivo'], 'uploads/')) {
                $archivoFisico = PUBLIC_PATH . DS . str_replace('/', DS, $foto['ruta_archivo']);
                if (is_file($archivoFisico)) {
                    @unlink($archivoFisico);
                }
            }
            $fotoModel->eliminar($fotoId);
            SessionHelper::setFlash('success', 'Fotografía eliminada correctamente.');
        }

        $this->redirect('/admin/fotografias');
    }
}
