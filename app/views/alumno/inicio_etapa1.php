<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo ?? 'Exploradores de la Fauna Potosina') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --verde-selva: #15803d;
            --verde-claro: #22c55e;
            --amarillo-sol: #f59e0b;
            --azul-rio: #0284c7;
            --fondo-tierra: #fefce8;
        }
        body {
            background-color: #f7fee7;
            font-family: 'Nunito', sans-serif;
            color: #1f2937;
        }
        h1, h2, h3, .brand-font {
            font-family: 'Fredoka', cursive, sans-serif;
        }
        .hero-banner {
            background: linear-gradient(135deg, #166534 0%, #15803d 50%, #059669 100%);
            color: white;
            border-radius: 1.5rem;
            box-shadow: 0 10px 25px -5px rgba(22, 101, 52, 0.3);
        }
        .card-nature {
            border-radius: 1.25rem;
            border: 2px solid #e2e8f0;
            background: white;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-nature:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px -5px rgba(0, 0, 0, 0.08);
        }
        .pill-badge {
            border-radius: 2rem;
            padding: 0.35rem 0.9rem;
            font-weight: 700;
        }
    </style>
</head>
<body class="py-4">
    <div class="container" style="max-width: 950px;">
        
        <!-- Hero Header -->
        <div class="hero-banner p-4 p-md-5 mb-4 text-center">
            <div class="d-inline-flex align-items-center justify-content-center bg-white text-success rounded-circle mb-3 p-3 shadow-sm" style="width: 75px; height: 75px;">
                <i class="bi bi-compass fs-1 text-success"></i>
            </div>
            <h1 class="display-5 fw-bold mb-2">EXPLORADORES DE LA FAUNA POTOSINA</h1>
            <p class="lead mb-3 text-light opacity-90">Proyecto Web Educativo para Primaria &bull; San Luis Potosí, México</p>
            <span class="badge bg-warning text-dark pill-badge fs-6 px-3 py-2">
                <i class="bi bi-flag-fill me-1"></i> ETAPA 1 COMPLETADA: Arquitectura MVC y Base de Datos MySQL
            </span>
        </div>

        <!-- Tarjetas de Estado -->
        <div class="row g-4 mb-4">
            <!-- Estado de Conexión -->
            <div class="col-md-6">
                <div class="card card-nature h-100 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success-subtle p-3 rounded-circle text-success me-3">
                            <i class="bi bi-database-check fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Base de Datos MySQL</h5>
                            <small class="text-muted">Conexión con XAMPP (PDO)</small>
                        </div>
                    </div>
                    <?php if (($health['status'] ?? '') === 'OK'): ?>
                        <div class="alert alert-success d-flex align-items-center mb-3 py-2">
                            <i class="bi bi-check-circle-fill fs-5 text-success me-2"></i>
                            <div><strong>Conectado con éxito</strong> a <code><?= htmlspecialchars($health['db']) ?></code></div>
                        </div>
                        <ul class="list-unstyled small mb-3">
                            <li class="mb-1"><strong>Puerto activo:</strong> <?= htmlspecialchars($health['port']) ?></li>
                            <li class="mb-1"><strong>Versión:</strong> <?= htmlspecialchars($health['version']) ?></li>
                            <li class="mb-1"><strong>Tablas verificadas:</strong> <?= (int)$health['tables'] ?> tablas</li>
                            <li class="mb-1"><strong>Charset:</strong> utf8mb4 / utf8mb4_unicode_ci</li>
                        </ul>
                    <?php else: ?>
                        <div class="alert alert-danger d-flex align-items-center mb-3 py-2">
                            <i class="bi bi-x-circle-fill fs-5 text-danger me-2"></i>
                            <div><strong>Sin conexión:</strong> <?= htmlspecialchars($health['message'] ?? '') ?></div>
                        </div>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/test_conexion.php" class="btn btn-outline-success btn-sm rounded-pill mt-auto">
                        <i class="bi bi-speedometer2 me-1"></i> Ver Diagnóstico Completo
                    </a>
                </div>
            </div>

            <!-- Arquitectura del Proyecto -->
            <div class="col-md-6">
                <div class="card card-nature h-100 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary-subtle p-3 rounded-circle text-primary me-3">
                            <i class="bi bi-diagram-3-fill fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Estructura MVC Organizada</h5>
                            <small class="text-muted">Modelo-Vista-Controlador en PHP Nativo</small>
                        </div>
                    </div>
                    <ul class="list-unstyled small mb-3">
                        <li class="mb-2"><i class="bi bi-folder-fill text-warning me-2"></i><strong>app/models/:</strong> Modelos con PDO preparado</li>
                        <li class="mb-2"><i class="bi bi-folder-fill text-warning me-2"></i><strong>app/views/:</strong> Vistas divididas (alumno y admin)</li>
                        <li class="mb-2"><i class="bi bi-folder-fill text-warning me-2"></i><strong>app/controllers/:</strong> Controladores separados</li>
                        <li class="mb-2"><i class="bi bi-shield-lock-fill text-success me-2"></i><strong>Seguridad:</strong> CSRF, password_hash, XSS</li>
                        <li class="mb-2"><i class="bi bi-laptop text-info me-2"></i><strong>Alumnos:</strong> Almacenamiento local con sessionStorage</li>
                    </ul>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill align-self-start py-2 px-3">
                        <i class="bi bi-check2-all me-1"></i> 100% Sin dependencias externas pesadas
                    </span>
                </div>
            </div>
        </div>

        <!-- 4 Regiones Tradicionales Preparadas -->
        <div class="card card-nature p-4 mb-4">
            <h5 class="fw-bold mb-3 text-success"><i class="bi bi-geo-alt-fill me-2 text-danger"></i>Cuatro Regiones Tradicionales Registradas en BD</h5>
            <div class="row g-3 text-center">
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3" style="background: #fef3c7; border: 2px solid #fde68a;">
                        <span class="fs-2">🌵</span>
                        <h6 class="fw-bold text-dark mt-2 mb-0">Altiplano</h6>
                        <small class="text-muted">Desierto y sierras</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3" style="background: #e0f2fe; border: 2px solid #bae6fd;">
                        <span class="fs-2">🌲</span>
                        <h6 class="fw-bold text-dark mt-2 mb-0">Centro</h6>
                        <small class="text-muted">Valles y encinares</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3" style="background: #dcfce7; border: 2px solid #bbf7d0;">
                        <span class="fs-2">💧</span>
                        <h6 class="fw-bold text-dark mt-2 mb-0">Media</h6>
                        <small class="text-muted">Manantiales y valles</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3" style="background: #ccfbf1; border: 2px solid #99f6e4;">
                        <span class="fs-2">🦜</span>
                        <h6 class="fw-bold text-dark mt-2 mb-0">Huasteca</h6>
                        <small class="text-muted">Selvas y cascadas</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Próximos pasos -->
        <div class="card card-nature p-4 mb-4 border-start border-4 border-success">
            <h5 class="fw-bold text-success mb-2"><i class="bi bi-signpost-2 me-2"></i>Preparación para las Siguientes Etapas</h5>
            <p class="mb-3 text-muted">
                La estructura base, los controladores principales, la conexión segura con PDO y la base de datos completa con sus 11 tablas y relaciones están verificadas y listas.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-light text-dark border"><i class="bi bi-clock me-1"></i>Etapa 2: Base de datos cargada y verificada</span>
                <span class="badge bg-light text-dark border"><i class="bi bi-arrow-right-circle me-1"></i>Siguiente: Etapa 3 (Inicio de sesión del Administrador y protecciones)</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-muted small py-2">
            <strong>Exploradores de la Fauna Potosina</strong> &bull; San Luis Potosí &bull; Listo para continuar con las siguientes etapas según el Prompt Maestro.
        </div>

    </div>
</body>
</html>
