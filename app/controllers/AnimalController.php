<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: AnimalController (Secciones 9 y 10: Catálogo y Fichas)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Animal.php';
require_once APP_PATH . '/models/Categoria.php';
require_once APP_PATH . '/models/Region.php';
require_once APP_PATH . '/models/Alumno.php';
require_once APP_PATH . '/helpers/SessionHelper.php';

class AnimalController extends Controller
{
    /**
     * Muestra el catálogo de animales con buscador por nombre y filtros por categoría y región
     */
    public function index(): void
    {
        $busqueda = SecurityHelper::sanitizeString($_GET['q'] ?? '');
        $categoriaId = !empty($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : null;
        $regionId = !empty($_GET['region_id']) ? (int)$_GET['region_id'] : null;

        $animalModel = new Animal();
        $categoriaModel = new Categoria();
        $regionModel = new Region();

        $animales = $animalModel->getActivos($busqueda, $categoriaId, $regionId);
        $categorias = $categoriaModel->getTodas();
        $regiones = $regionModel->getTodas();

        $this->render('alumno/animales/index', [
            'titulo'        => 'Catálogo de Animales de San Luis Potosí',
            'seccionActiva' => 'animales',
            'animales'      => $animales,
            'categorias'    => $categorias,
            'regiones'      => $regiones,
            'filtros'       => [
                'q'            => $busqueda,
                'categoria_id' => $categoriaId,
                'region_id'    => $regionId
            ]
        ], 'alumno');
    }

    /**
     * Muestra la ficha educativa completa de un animal
     */
    public function ficha(string $id): void
    {
        $animalModel = new Animal();
        $animal = $animalModel->getFichaCompleta((int)$id);

        if (!$animal) {
            $this->redirect('/animales');
        }

        if (SessionHelper::isAlumnoLoggedIn()) {
            $alumnoSesion = SessionHelper::getAlumnoData();
            $alumnoModel = new Alumno();
            $totalVistos = $alumnoModel->registrarAnimalVisto((int)$alumnoSesion['id'], (int)$animal['id']);
            SessionHelper::updateAlumnoData(['animales_vistos' => $totalVistos]);
        }

        $this->render('alumno/animales/ficha', [
            'titulo'        => $animal['nombre_comun'] . ' — Ficha Educativa',
            'seccionActiva' => 'animales',
            'animal'        => $animal
        ], 'alumno');
    }
}
