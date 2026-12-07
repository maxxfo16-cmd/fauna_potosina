<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: RegionController (Sección 8: Las 4 Regiones de SLP)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Region.php';
require_once APP_PATH . '/models/Animal.php';
require_once APP_PATH . '/models/Categoria.php';

class RegionController extends Controller
{
    /**
     * Muestra las cuatro regiones tradicionales de San Luis Potosí
     */
    public function index(): void
    {
        $regionModel = new Region();
        $regiones = $regionModel->getTodas();

        $this->render('alumno/regiones/index', [
            'titulo'        => 'Explorar Regiones de San Luis Potosí',
            'seccionActiva' => 'regiones',
            'regiones'      => $regiones
        ], 'alumno');
    }

    /**
     * Muestra exclusivamente los animales asociados a la región seleccionada
     */
    public function ver(string $slug): void
    {
        $regionModel = new Region();
        $region = $regionModel->getPorSlug($slug);

        if (!$region) {
            $this->redirect('/regiones');
        }

        $busqueda = SecurityHelper::sanitizeString($_GET['q'] ?? '');
        $categoriaId = !empty($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : null;

        $animalModel = new Animal();
        $categoriaModel = new Categoria();

        $animales = $animalModel->getPorRegion((int)$region['id'], $busqueda, $categoriaId);
        $categorias = $categoriaModel->getTodas();
        $todasLasRegiones = $regionModel->getTodas();

        $this->render('alumno/regiones/detalle', [
            'titulo'           => 'Fauna de la Región ' . $region['nombre'] . ' — San Luis Potosí',
            'seccionActiva'    => 'regiones',
            'region'           => $region,
            'animales'         => $animales,
            'categorias'       => $categorias,
            'todasLasRegiones' => $todasLasRegiones,
            'filtros'          => [
                'q'            => $busqueda,
                'categoria_id' => $categoriaId
            ]
        ], 'alumno');
    }
}
