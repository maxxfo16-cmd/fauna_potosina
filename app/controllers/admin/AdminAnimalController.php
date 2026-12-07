<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Controlador: AdminAnimalController (Sección 17.B: Animales)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Animal.php';
require_once APP_PATH . '/models/Region.php';
require_once APP_PATH . '/models/Categoria.php';
require_once APP_PATH . '/models/Habitat.php';
require_once APP_PATH . '/models/TipoAlimentacion.php';

class AdminAnimalController extends Controller
{
    /**
     * Lista, busca y filtra el catálogo de animales
     */
    public function index(): void
    {
        SessionHelper::requireAdmin();

        $busqueda = SecurityHelper::sanitizeString($_GET['q'] ?? '');
        $categoriaId = !empty($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : null;
        $regionId = !empty($_GET['region_id']) ? (int)$_GET['region_id'] : null;
        $estado = (isset($_GET['estado']) && $_GET['estado'] !== '') ? (int)$_GET['estado'] : null;

        $animalModel = new Animal();
        $categoriaModel = new Categoria();
        $regionModel = new Region();

        $animales = $animalModel->getTodosAdmin($busqueda, $categoriaId, $regionId, $estado);
        $categorias = $categoriaModel->getTodasAdmin();
        $regiones = $regionModel->getTodasAdmin();

        $this->render('admin/animales/index', [
            'titulo'       => 'Administración de Animales — Panel Administrativo',
            'menuActivo'   => 'animales',
            'animales'     => $animales,
            'categorias'   => $categorias,
            'regiones'     => $regiones,
            'filtros'      => [
                'q'            => $busqueda,
                'categoria_id' => $categoriaId,
                'region_id'    => $regionId,
                'estado'       => $estado
            ]
        ], 'admin');
    }

    /**
     * Muestra el formulario para registrar una nueva especie
     */
    public function crear(): void
    {
        SessionHelper::requireAdmin();

        $regionModel = new Region();
        $categoriaModel = new Categoria();
        $habitatModel = new Habitat();
        $alimModel = new TipoAlimentacion();

        $this->render('admin/animales/formulario', [
            'titulo'            => 'Registrar Nuevo Animal',
            'menuActivo'        => 'animales',
            'modo'              => 'crear',
            'animal'            => null,
            'regiones'          => $regionModel->getTodasAdmin(),
            'categorias'        => $categoriaModel->getTodasAdmin(),
            'habitats'          => $habitatModel->getTodosAdmin(),
            'tiposAlimentacion' => $alimModel->getTodos()
        ], 'admin');
    }

    /**
     * Valida y guarda un nuevo animal con sus regiones, hábitats y fotografía
     */
    public function guardar(): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/animales/crear');

        $validacion = $this->validarDatosFormulario();
        if (!$validacion['ok']) {
            SessionHelper::setFlash('danger', $validacion['error']);
            $this->redirect('/admin/animales/crear');
        }

        $animalModel = new Animal();
        if ($animalModel->existeNombreCientifico($validacion['datos']['nombre_cientifico'])) {
            SessionHelper::setFlash('danger', 'Ya existe una especie registrada con el nombre científico "' . $validacion['datos']['nombre_cientifico'] . '".');
            $this->redirect('/admin/animales/crear');
        }

        // Subir fotografía principal si fue enviada
        $rutaFoto = 'img/animales/default_animal.jpg';
        if (!empty($_FILES['fotografia']['name']) && $_FILES['fotografia']['error'] !== UPLOAD_ERR_NO_FILE) {
            $subida = SecurityHelper::uploadSafeImage($_FILES['fotografia'], 'fotografias');
            if (!$subida['ok']) {
                SessionHelper::setFlash('danger', $subida['error']);
                $this->redirect('/admin/animales/crear');
            }
            $rutaFoto = $subida['ruta'];
        }
        $validacion['datos']['fotografia_principal'] = $rutaFoto;

        $animalModel->crearConRelaciones(
            $validacion['datos'],
            $validacion['regiones'],
            $validacion['habitats'],
            $validacion['habitat_principal_id']
        );

        SessionHelper::setFlash('success', 'El animal "' . $validacion['datos']['nombre_comun'] . '" se registró correctamente.');
        $this->redirect('/admin/animales');
    }

    /**
     * Muestra el formulario para editar una especie existente
     */
    public function editar(string $id): void
    {
        SessionHelper::requireAdmin();

        $animalModel = new Animal();
        $animal = $animalModel->getPorIdAdmin((int)$id);

        if (!$animal) {
            SessionHelper::setFlash('danger', 'El animal solicitado no existe.');
            $this->redirect('/admin/animales');
        }

        $regionModel = new Region();
        $categoriaModel = new Categoria();
        $habitatModel = new Habitat();
        $alimModel = new TipoAlimentacion();

        $this->render('admin/animales/formulario', [
            'titulo'            => 'Editar Animal: ' . $animal['nombre_comun'],
            'menuActivo'        => 'animales',
            'modo'              => 'editar',
            'animal'            => $animal,
            'regiones'          => $regionModel->getTodasAdmin(),
            'categorias'        => $categoriaModel->getTodasAdmin(),
            'habitats'          => $habitatModel->getTodosAdmin(),
            'tiposAlimentacion' => $alimModel->getTodos()
        ], 'admin');
    }

    /**
     * Valida y actualiza un animal existente y sus relaciones N:M
     */
    public function actualizar(string $id): void
    {
        SessionHelper::requireAdmin();
        $animalId = (int)$id;
        SecurityHelper::verifyCsrfOrRedirect('/admin/animales/editar/' . $animalId);

        $animalModel = new Animal();
        $actual = $animalModel->getPorIdAdmin($animalId);
        if (!$actual) {
            SessionHelper::setFlash('danger', 'El animal no fue encontrado.');
            $this->redirect('/admin/animales');
        }

        $validacion = $this->validarDatosFormulario();
        if (!$validacion['ok']) {
            SessionHelper::setFlash('danger', $validacion['error']);
            $this->redirect('/admin/animales/editar/' . $animalId);
        }

        if ($animalModel->existeNombreCientifico($validacion['datos']['nombre_cientifico'], $animalId)) {
            SessionHelper::setFlash('danger', 'Otro registro ya utiliza el nombre científico "' . $validacion['datos']['nombre_cientifico'] . '".');
            $this->redirect('/admin/animales/editar/' . $animalId);
        }

        $rutaFoto = $actual['fotografia_principal'] ?: 'img/animales/default_animal.jpg';
        if (!empty($_FILES['fotografia']['name']) && $_FILES['fotografia']['error'] !== UPLOAD_ERR_NO_FILE) {
            $subida = SecurityHelper::uploadSafeImage($_FILES['fotografia'], 'fotografias');
            if (!$subida['ok']) {
                SessionHelper::setFlash('danger', $subida['error']);
                $this->redirect('/admin/animales/editar/' . $animalId);
            }
            $rutaFoto = $subida['ruta'];
        }
        $validacion['datos']['fotografia_principal'] = $rutaFoto;

        $animalModel->actualizarConRelaciones(
            $animalId,
            $validacion['datos'],
            $validacion['regiones'],
            $validacion['habitats'],
            $validacion['habitat_principal_id']
        );

        SessionHelper::setFlash('success', 'La ficha de "' . $validacion['datos']['nombre_comun'] . '" fue actualizada.');
        $this->redirect('/admin/animales');
    }

    /**
     * Activa o desactiva un animal del catálogo
     */
    public function estado(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/animales');

        $animalId = (int)$id;
        $nuevoEstado = (int)($_POST['activo'] ?? 1) === 1 ? 1 : 0;

        $animalModel = new Animal();
        $animalModel->cambiarEstado($animalId, $nuevoEstado);

        SessionHelper::setFlash('info', 'Se actualizó el estado de visibilidad del animal.');
        $this->redirect('/admin/animales');
    }

    /**
     * Elimina un animal previa confirmación y verificación CSRF
     */
    public function eliminar(string $id): void
    {
        SessionHelper::requireAdmin();
        SecurityHelper::verifyCsrfOrRedirect('/admin/animales');

        $animalId = (int)$id;
        $animalModel = new Animal();
        $animal = $animalModel->getPorIdAdmin($animalId);

        if ($animal) {
            $animalModel->eliminar($animalId);
            SessionHelper::setFlash('success', 'El animal "' . $animal['nombre_comun'] . '" fue eliminado del catálogo.');
        }

        $this->redirect('/admin/animales');
    }

    /**
     * Valida todos los campos obligatorios de la ficha educativa (Sección 10 y 17.B)
     */
    private function validarDatosFormulario(): array
    {
        $nombreComun = SecurityHelper::sanitizeString($_POST['nombre_comun'] ?? '');
        $nombreCientifico = SecurityHelper::sanitizeString($_POST['nombre_cientifico'] ?? '');
        $categoriaId = (int)($_POST['categoria_id'] ?? 0);
        $tipoAlimentacionId = !empty($_POST['tipo_alimentacion_id']) ? (int)$_POST['tipo_alimentacion_id'] : null;
        $condicionEspecie = $_POST['condicion_especie'] ?? 'Nativa';
        if (!in_array($condicionEspecie, ['Nativa', 'Endémica', 'Representativa'], true)) {
            $condicionEspecie = 'Nativa';
        }

        $descAlimentacion = SecurityHelper::sanitizeString($_POST['descripcion_alimentacion'] ?? '');
        $descFisica = SecurityHelper::sanitizeString($_POST['descripcion_fisica'] ?? '');
        $caracteristicas = SecurityHelper::sanitizeString($_POST['caracteristicas'] ?? '');
        $datoCurioso = SecurityHelper::sanitizeString($_POST['dato_curioso'] ?? '');
        $estadoConservacion = SecurityHelper::sanitizeString($_POST['estado_conservacion'] ?? '');
        $consejoProteccion = SecurityHelper::sanitizeString($_POST['consejo_proteccion'] ?? '');
        $fuenteInformacion = SecurityHelper::sanitizeString($_POST['fuente_informacion'] ?? '');
        $autorFoto = SecurityHelper::sanitizeString($_POST['autor_fotografia'] ?? 'CONABIO / Naturalista México');
        $licenciaFoto = SecurityHelper::sanitizeString($_POST['licencia_fotografia'] ?? 'CC BY 4.0');
        $activo = isset($_POST['activo']) ? ((int)$_POST['activo'] === 1 ? 1 : 0) : 1;

        if (
            $nombreComun === '' ||
            $nombreCientifico === '' ||
            $categoriaId <= 0 ||
            $descAlimentacion === '' ||
            $descFisica === '' ||
            $caracteristicas === '' ||
            $datoCurioso === '' ||
            $consejoProteccion === '' ||
            $fuenteInformacion === ''
        ) {
            return [
                'ok'    => false,
                'error' => 'Por favor completa todos los campos obligatorios de la ficha educativa del animal.'
            ];
        }

        // Regiones seleccionadas
        $regionesIds = $_POST['regiones'] ?? [];
        if (empty($regionesIds) || !is_array($regionesIds)) {
            return [
                'ok'    => false,
                'error' => 'Debes seleccionar al menos una región de San Luis Potosí donde habita el animal.'
            ];
        }

        $regionesAsignadas = [];
        foreach ($regionesIds as $rId) {
            $rIdInt = (int)$rId;
            if ($rIdInt > 0) {
                $presencia = $_POST['tipo_presencia'][$rIdInt] ?? $condicionEspecie;
                if (!in_array($presencia, ['Nativa', 'Endémica', 'Representativa'], true)) {
                    $presencia = 'Nativa';
                }
                $notas = SecurityHelper::sanitizeString($_POST['notas_region'][$rIdInt] ?? '');
                $regionesAsignadas[$rIdInt] = [
                    'tipo_presencia' => $presencia,
                    'notas'          => $notas
                ];
            }
        }

        // Hábitats seleccionados
        $habitatsSeleccionados = $_POST['habitats'] ?? [];
        if (empty($habitatsSeleccionados) || !is_array($habitatsSeleccionados)) {
            return [
                'ok'    => false,
                'error' => 'Debes asociar al menos un hábitat al animal.'
            ];
        }

        $habitatsIds = array_map('intval', $habitatsSeleccionados);
        $habitatPrincipalId = !empty($_POST['habitat_principal_id'])
            ? (int)$_POST['habitat_principal_id']
            : ($habitatsIds[0] ?? null);

        return [
            'ok'                   => true,
            'datos'                => [
                'nombre_comun'             => $nombreComun,
                'nombre_cientifico'        => $nombreCientifico,
                'categoria_id'             => $categoriaId,
                'tipo_alimentacion_id'     => $tipoAlimentacionId,
                'condicion_especie'        => $condicionEspecie,
                'descripcion_alimentacion' => $descAlimentacion,
                'descripcion_fisica'       => $descFisica,
                'caracteristicas'          => $caracteristicas,
                'dato_curioso'             => $datoCurioso,
                'estado_conservacion'      => $estadoConservacion ?: 'No evaluado / Sin datos verificados',
                'consejo_proteccion'       => $consejoProteccion,
                'fuente_informacion'       => $fuenteInformacion,
                'autor_fotografia'         => $autorFoto ?: 'CONABIO / Naturalista México',
                'licencia_fotografia'      => $licenciaFoto ?: 'CC BY 4.0',
                'activo'                   => $activo
            ],
            'regiones'             => $regionesAsignadas,
            'habitats'             => $habitatsIds,
            'habitat_principal_id' => $habitatPrincipalId
        ];
    }
}
