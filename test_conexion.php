<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Script de Diagnóstico y Verificación de Conexión a Base de Datos
 * Ejecutable desde línea de comandos (CLI) o navegador web.
 * ====================================================================
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';

$isCli = (php_sapi_name() === 'cli');

$results = [
    'php_version' => PHP_VERSION,
    'pdo_loaded'  => extension_loaded('pdo') && extension_loaded('pdo_mysql'),
    'db_status'   => false,
    'db_info'     => [],
    'tables'      => [],
    'admin_test'  => false,
    'join_test'   => false,
    'errors'      => []
];

// 1. Probar conexión
try {
    $pdo = Database::getConnection();
    $results['db_status'] = true;

    // Obtener información del servidor
    $results['db_info'] = [
        'database'   => $pdo->query("SELECT DATABASE()")->fetchColumn(),
        'version'    => $pdo->query("SELECT VERSION()")->fetchColumn(),
        'port'       => Database::getActivePort(),
        'host'       => DB_HOST,
        'user'       => DB_USER,
        'charset'    => $pdo->query("SELECT @@character_set_connection")->fetchColumn(),
        'collation'  => $pdo->query("SELECT @@collation_connection")->fetchColumn()
    ];

    // 2. Verificar tablas requeridas y conteo de filas
    $expectedTables = [
        'administradores',
        'regiones',
        'categorias',
        'habitats',
        'tipos_alimentacion',
        'animales',
        'animales_regiones',
        'animales_habitats',
        'fotografias',
        'preguntas',
        'opciones_respuesta'
    ];

    foreach ($expectedTables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM `{$table}`");
            $count = $stmt->fetchColumn();
            $results['tables'][$table] = [
                'exists' => true,
                'rows'   => (int)$count
            ];
        } catch (PDOException $e) {
            $results['tables'][$table] = [
                'exists' => false,
                'rows'   => 0,
                'error'  => $e->getMessage()
            ];
        }
    }

    // 3. Probar autenticación del administrador inicial
    $stmtAdmin = $pdo->prepare("SELECT usuario, password_hash FROM administradores WHERE usuario = ? LIMIT 1");
    $stmtAdmin->execute(['admin']);
    $adminRow = $stmtAdmin->fetch();
    if ($adminRow && password_verify('AdminFauna2026!', $adminRow['password_hash'])) {
        $results['admin_test'] = true;
    }

    // 4. Probar consulta relacional muchos a muchos (animales con regiones)
    $stmtJoin = $pdo->query("
        SELECT a.nombre_comun, GROUP_CONCAT(r.nombre SEPARATOR ', ') AS regiones
        FROM animales a
        JOIN animales_regiones ar ON a.id = ar.animal_id
        JOIN regiones r ON ar.region_id = r.id
        GROUP BY a.id
        LIMIT 5
    ");
    $joinRows = $stmtJoin->fetchAll();
    if (!empty($joinRows)) {
        $results['join_test'] = true;
        $results['sample_species'] = $joinRows;
    }

} catch (Throwable $e) {
    $results['errors'][] = $e->getMessage();
}

// --------------------------------------------------------------------
// Salida en modo Consola / CLI
// --------------------------------------------------------------------
if ($isCli) {
    echo "================================================================" . PHP_EOL;
    echo "  EXPLORADORES DE LA FAUNA POTOSINA - DIAGNOSTICO DE CONEXION   " . PHP_EOL;
    echo "================================================================" . PHP_EOL;
    echo "PHP Version:        " . $results['php_version'] . PHP_EOL;
    echo "Extensiones PDO:    " . ($results['pdo_loaded'] ? 'OK (pdo, pdo_mysql)' : 'ERROR (faltan extensiones)') . PHP_EOL;
    echo "Estado de MySQL:    " . ($results['db_status'] ? 'CONECTADO CON EXITO' : 'FALLO LA CONEXION') . PHP_EOL;

    if ($results['db_status']) {
        $info = $results['db_info'];
        echo "Base de Datos:      " . $info['database'] . PHP_EOL;
        echo "Servidor / Puerto:  " . $info['host'] . ':' . $info['port'] . PHP_EOL;
        echo "Version MySQL:      " . $info['version'] . PHP_EOL;
        echo "Charset/Collation:  " . $info['charset'] . ' / ' . $info['collation'] . PHP_EOL;
        echo "----------------------------------------------------------------" . PHP_EOL;
        echo "TABLAS DETECTADAS Y REGISTROS:" . PHP_EOL;
        foreach ($results['tables'] as $name => $data) {
            $status = $data['exists'] ? "[OK] {$data['rows']} registros" : "[FALTA]";
            printf("  %-22s : %s\n", $name, $status);
        }
        echo "----------------------------------------------------------------" . PHP_EOL;
        echo "Verificación Admin: " . ($results['admin_test'] ? 'OK (Usuario admin y hash verificados)' : 'FALLO') . PHP_EOL;
        echo "Relaciones N:M:     " . ($results['join_test'] ? 'OK (animales_regiones funcionando)' : 'FALLO') . PHP_EOL;
    }

    if (!empty($results['errors'])) {
        echo "----------------------------------------------------------------" . PHP_EOL;
        echo "ERRORES DETECTADOS:" . PHP_EOL;
        foreach ($results['errors'] as $err) {
            echo "  [!] " . $err . PHP_EOL;
        }
    }
    echo "================================================================" . PHP_EOL;
    exit($results['db_status'] ? 0 : 1);
}

// --------------------------------------------------------------------
// Salida en modo Navegador Web (HTML con Bootstrap)
// --------------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico de Conexión - Exploradores de la Fauna Potosina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f0fdf4; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero-banner { background: linear-gradient(135deg, #15803d, #047857); color: white; border-radius: 1rem; }
        .card-custom { border-radius: 1rem; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .badge-table { font-size: 0.9rem; }
    </style>
</head>
<body class="py-4">
    <div class="container" style="max-width: 900px;">
        
        <div class="hero-banner p-4 mb-4 text-center">
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-compass me-2"></i>Exploradores de la Fauna Potosina</h1>
            <p class="mb-0 text-light opacity-90">Etapa 1: Diagnóstico de Conexión a Base de Datos MySQL y Arquitectura MVC</p>
        </div>

        <?php if (!empty($results['errors'])): ?>
            <div class="alert alert-danger card-custom p-4 mb-4">
                <h4 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i>Error de Conexión</h4>
                <?php foreach ($results['errors'] as $error): ?>
                    <p class="mb-1"><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
                <hr>
                <p class="mb-0 small">Asegúrate de haber iniciado MySQL en XAMPP e importado el archivo <code>database/fauna_potosina.sql</code> en phpMyAdmin.</p>
            </div>
        <?php else: ?>
            <div class="alert alert-success card-custom p-4 mb-4 d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-1 text-success me-3"></i>
                <div>
                    <h4 class="alert-heading mb-1">¡Conexión Exitosa a MySQL!</h4>
                    <p class="mb-0 text-muted">La base de datos <strong><?= htmlspecialchars($results['db_info']['database']) ?></strong> está correctamente conectada en el puerto <strong><?= htmlspecialchars($results['db_info']['port']) ?></strong>.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4 mb-4">
            <!-- Tarjeta Info Servidor -->
            <div class="col-md-6">
                <div class="card card-custom h-100 p-4">
                    <h5 class="card-title fw-bold text-success mb-3"><i class="bi bi-hdd-network me-2"></i>Servidor y Entorno</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Versión PHP</span>
                            <span class="badge bg-secondary"><?= htmlspecialchars($results['php_version']) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Driver PDO MySQL</span>
                            <span class="badge bg-success">Habilitado</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Motor Base de Datos</span>
                            <span class="badge bg-dark"><?= htmlspecialchars($results['db_info']['version'] ?? 'N/D') ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Host y Puerto</span>
                            <span class="badge bg-primary"><?= htmlspecialchars($results['db_info']['host'] ?? '') ?>:<?= htmlspecialchars($results['db_info']['port'] ?? '') ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Codificación</span>
                            <span class="badge bg-info text-dark"><?= htmlspecialchars($results['db_info']['charset'] ?? '') ?> (<?= htmlspecialchars($results['db_info']['collation'] ?? '') ?>)</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Tarjeta Verificaciones Lógicas -->
            <div class="col-md-6">
                <div class="card card-custom h-100 p-4">
                    <h5 class="card-title fw-bold text-success mb-3"><i class="bi bi-shield-check me-2"></i>Integridad del Sistema</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Cuenta Administrador Inicial</span>
                            <?php if ($results['admin_test']): ?>
                                <span class="badge bg-success"><i class="bi bi-check me-1"></i>Verificado (admin)</span>
                            <?php else: ?>
                                <span class="badge bg-danger">No verificado</span>
                            <?php endif; ?>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Relaciones N:M (Animales - Regiones)</span>
                            <?php if ($results['join_test']): ?>
                                <span class="badge bg-success"><i class="bi bi-check me-1"></i>JOIN Funcional</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Falla en relaciones</span>
                            <?php endif; ?>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Arquitectura</span>
                            <span class="badge bg-primary">MVC Nativo PHP</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Almacenamiento Alumnos</span>
                            <span class="badge bg-secondary">sessionStorage (Cliente)</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Tabla de Estado de Tablas -->
        <div class="card card-custom p-4 mb-4">
            <h5 class="card-title fw-bold text-success mb-3"><i class="bi bi-table me-2"></i>Estructura de Tablas en <code>fauna_potosina</code></h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tabla</th>
                            <th>Estado</th>
                            <th>Registros Semilla</th>
                            <th>Función en el Sistema</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $descripciones = [
                            'administradores'     => 'Acceso protegido del panel administrativo',
                            'regiones'            => 'Cuatro regiones tradicionales de San Luis Potosí',
                            'categorias'          => 'Categorías zoológicas (Mamíferos, Aves, etc.)',
                            'habitats'            => 'Ecosistemas (matorral, bosque, selva, ríos, sótanos)',
                            'tipos_alimentacion'  => 'Clasificación de dieta para juegos y fichas',
                            'animales'            => 'Catálogo de especies nativas verificadas de SLP',
                            'animales_regiones'   => 'Relación N:M de especies y sus regiones',
                            'animales_habitats'   => 'Relación N:M de especies y sus hábitats',
                            'fotografias'         => 'Galería fotográfica con autor y licencias',
                            'preguntas'           => 'Banco de reactivos por modalidad y nivel',
                            'opciones_respuesta'  => 'Respuestas correctas e incorrectas'
                        ];
                        foreach ($results['tables'] as $tabla => $meta):
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($tabla) ?></strong></td>
                            <td>
                                <?php if ($meta['exists']): ?>
                                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Existe</span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Falta</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border badge-table"><?= $meta['rows'] ?> filas</span>
                            </td>
                            <td class="text-muted small"><?= $descripciones[$tabla] ?? 'Tabla del sistema' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (!empty($results['sample_species'])): ?>
        <div class="card card-custom p-4 mb-4">
            <h5 class="card-title fw-bold text-success mb-3"><i class="bi bi-stars me-2"></i>Muestra de Especies Verificadas Cargadas</h5>
            <div class="row g-2">
                <?php foreach ($results['sample_species'] as $sp): ?>
                <div class="col-md-6">
                    <div class="p-2 border rounded bg-white">
                        <strong class="text-dark"><?= htmlspecialchars($sp['nombre_comun']) ?></strong>
                        <div class="small text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($sp['regiones']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="text-center text-muted small py-2">
            Proyecto Educativo: <strong>Exploradores de la Fauna Potosina</strong> &bull; XAMPP Localhost &bull; Etapa 1 Finalizada
        </div>

    </div>
</body>
</html>
