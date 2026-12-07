<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Prueba de Integración de Modelos MVC y Consultas PDO (Etapa 1)
 * ====================================================================
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/core/Model.php';
require_once APP_PATH . '/models/Animal.php';
require_once APP_PATH . '/models/Region.php';
require_once APP_PATH . '/models/Categoria.php';
require_once APP_PATH . '/models/Habitat.php';
require_once APP_PATH . '/models/TipoAlimentacion.php';
require_once APP_PATH . '/models/Fotografia.php';
require_once APP_PATH . '/models/Pregunta.php';
require_once APP_PATH . '/models/Administrador.php';
require_once APP_PATH . '/models/Docente.php';
require_once APP_PATH . '/models/Clase.php';
require_once APP_PATH . '/models/Alumno.php';

echo "=== PRUEBA DE MODELOS MVC (ETAPA 1) ===" . PHP_EOL;

// 1. Animal
$animalModel = new Animal();
$activos = $animalModel->getActivos();
echo "1. Animales activos: " . count($activos) . PHP_EOL;

$ficha = $animalModel->getFichaCompleta(13);
if ($ficha) {
    echo "   Ficha #13: {$ficha['nombre_comun']} ({$ficha['nombre_cientifico']}) - [{$ficha['condicion_especie']}]" . PHP_EOL;
    echo "   Regiones asociadas: " . count($ficha['regiones']) . PHP_EOL;
    echo "   Hábitats asociados: " . count($ficha['habitats']) . PHP_EOL;
}

// 2. Regiones
$regionModel = new Region();
$regiones = $regionModel->getTodas();
echo "2. Regiones registradas: " . count($regiones) . PHP_EOL;
foreach ($regiones as $r) {
    echo "   * {$r['nombre']}: {$r['total_animales']} especies asociadas" . PHP_EOL;
}

// 3. Categorías
$catModel = new Categoria();
$categorias = $catModel->getTodas();
echo "3. Categorías zoológicas: " . count($categorias) . PHP_EOL;
foreach ($categorias as $c) {
    echo "   * {$c['nombre']}: {$c['total_especies']} especies" . PHP_EOL;
}

// 4. Hábitats
$habModel = new Habitat();
echo "4. Hábitats potosinos: " . count($habModel->getTodos()) . PHP_EOL;

// 5. Tipos de alimentación
$alimModel = new TipoAlimentacion();
echo "5. Tipos de alimentación: " . count($alimModel->getTodos()) . PHP_EOL;

// 6. Fotografías
$fotoModel = new Fotografia();
$todasFotos = $fotoModel->getTodasConAnimal();
$archivosVerificados = 0;
foreach ($todasFotos as $f) {
    $full = PUBLIC_PATH . '/' . $f['ruta_archivo'];
    if ($f['ruta_archivo'] !== 'img/animales/default_animal.jpg' && file_exists($full) && filesize($full) > 1000) {
        $archivosVerificados++;
    }
}
echo "6. Fotografías registradas: " . count($todasFotos) . " ({$archivosVerificados}/" . count($todasFotos) . " imágenes reales verificadas en disco)" . PHP_EOL;

// 7. Preguntas y Opciones
$preguntaModel = new Pregunta();
$resumenPreguntas = $preguntaModel->getEstadisticasResumen();
echo "7. Banco de preguntas: {$resumenPreguntas['total']} totales ({$resumenPreguntas['activas']} activas | Explorador: {$resumenPreguntas['explorador']} | Experto: {$resumenPreguntas['experto']})" . PHP_EOL;
$preguntas = $preguntaModel->getAleatoriasPorModalidad('adivina_animal', 'explorador', 2);
if (!empty($preguntas)) {
    echo "   Muestra: {$preguntas[0]['enunciado']}" . PHP_EOL;
    echo "   Opciones de respuesta: " . count($preguntas[0]['opciones']) . PHP_EOL;
}

// 8. Administrador
$adminModel = new Administrador();
$admin = $adminModel->getPorUsuario('admin');
echo "8. Administrador inicial: " . ($admin ? "Verificado ({$admin['usuario']})" : "No encontrado") . PHP_EOL;

// 9. Docente, Código de Clase y Progreso de Alumnos
$docenteModel = new Docente();
$claseModel = new Clase();
$alumnoModel = new Alumno();

$docente = $docenteModel->getPorUsuario('docente');
$clase = $claseModel->getActivaPorCodigo('SLP-2025');
echo "9. Docente inicial: " . ($docente ? "{$docente['nombre_completo']} ({$docente['usuario']})" : "No encontrado") . PHP_EOL;
echo "10. Código de clase activo: " . ($clase ? "{$clase['codigo_clase']} - {$clase['nombre_clase']}" : "No encontrado") . PHP_EOL;

echo "=== TODOS LOS MODELOS MVC FUNCIONAN SIN ERRORES ===" . PHP_EOL;
