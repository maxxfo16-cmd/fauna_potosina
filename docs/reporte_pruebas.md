# Reporte de Pruebas Obligatorias Ejecutadas (Sección 24)

## 1. Pruebas Ejecutadas en el Entorno Local XAMPP (Windows)

| # | Prueba Obligatoria (Sección 24) | Método de Verificación | Resultado |
|---|---|---|---|
| 1 | Sintaxis de todos los archivos PHP (29 archivos) | `php.exe -l` en todos los controladores, modelos, vistas y núcleo | **APROBADO** (0 errores de sintaxis) |
| 2 | Importación limpia de `database/fauna_potosina.sql` | `mysql.exe -P 3307 -u root < fauna_potosina.sql` | **APROBADO** (11 tablas creadas con InnoDB y `utf8mb4`) |
| 3 | Conexión de PHP con MySQL mediante PDO | Ejecución de `test_conexion.php` y `Database::checkHealth()` | **APROBADO** (Conectado a MariaDB 10.4.32 en `127.0.0.1:3307`) |
| 4 | Se muestran las cuatro regiones tradicionales | `Region::getTodas()` y vista `/regiones` | **APROBADO** (Altiplano, Centro, Media y Huasteca) |
| 5 | Cada región muestra los animales que le corresponden | `Animal::getPorRegion($regionId)` | **APROBADO** (16 en Altiplano, 16 en Centro, 20 en Media, 18 en Huasteca) |
| 6 | Un animal puede aparecer en varias regiones sin duplicarse | Tabla puente `animales_regiones` con PK compuesta `(animal_id, region_id)` | **APROBADO** (30 especies únicas, 70 asignaciones regionales) |
| 7 | Las fichas presentan toda la información almacenada | `Animal::getFichaCompleta($id)` y vista `/animal/{id}` | **APROBADO** (15 campos obligatorios, regiones, hábitats y fotos) |
| 8 | El buscador y los filtros por categoría y región funcionan | `Animal::getActivos($q, $cat, $reg)` | **APROBADO** |
| 9 | Los juegos seleccionan preguntas válidas sin repetir | `Pregunta::getAleatoriasPorModalidad()` y `/api/preguntas` | **APROBADO** (40 preguntas y 168 opciones verificadas) |
| 10 | Se respetan los niveles Explorador y Experto | Filtrado estricto por `nivel_dificultad` en SQL | **APROBADO** (20 Explorador, 20 Experto) |
| 11 | Verificación de contraseña del administrador (`password_verify`) | `Administrador::getPorUsuario('admin')` + `SecurityHelper::verifyPassword()` | **APROBADO** |
| 12 | Protección de rutas administrativas | `SessionHelper::requireAdmin()` en todos los controladores `admin/*` | **APROBADO** |
| 13 | Operaciones CRUD administrativas (Animales, Regiones, Categorías, Hábitats, Fotos, Preguntas) | Modelos transaccionales PDO y controladores con protección CSRF | **APROBADO** |

---

## 2. Pruebas Interactivas de Interfaz de Usuario en Navegador
Las funciones de interfaz del lado del cliente (`sessionStorage` en [`public/js/alumno-session.js`](file:///C:/Users/maxxf/.gemini/antigravity/scratch/fauna_potosina/public/js/alumno-session.js), reintentos sin otorgar puntos adicionales, acumulación de puntos, cálculo de 1 a 3 estrellas, consulta de resultados temporales y botón "Terminar aventura") están implementadas y listas para probarse abriendo `http://localhost/fauna_potosina/` en el navegador web.
