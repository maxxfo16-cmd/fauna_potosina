<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Archivo de Configuración General del Sistema
 * ====================================================================
 */

// Evitar acceso directo no deseado si se requiere
if (session_status() === PHP_SESSION_NONE) {
    // Configuración segura de cookies de sesión
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

// Zona horaria para México
date_default_timezone_set('America/Mexico_City');

// Definición de rutas del sistema
define('DS', DIRECTORY_SEPARATOR);
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . DS . 'app');
define('CONFIG_PATH', ROOT_PATH . DS . 'config');
define('CORE_PATH', ROOT_PATH . DS . 'core');
define('PUBLIC_PATH', ROOT_PATH . DS . 'public');
define('VIEWS_PATH', APP_PATH . DS . 'views');
define('UPLOADS_PATH', PUBLIC_PATH . DS . 'uploads');

// Metadatos de la aplicación
define('APP_NAME', 'Exploradores de la Fauna Potosina');
define('APP_TAGLINE', 'Aprende y protege la biodiversidad de San Luis Potosí');
define('APP_VERSION', '1.0.0');

// Detección dinámica y limpia de la URL base (compatible con XAMPP local y proxies HTTPS en la nube)
if (php_sapi_name() === 'cli') {
    define('BASE_URL', 'http://localhost/fauna_potosina');
} else {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
    $protocol = $isHttps ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    // Si el script se ejecuta dentro de /public, normalizar para apuntar a la base del proyecto
    $cleanDir = preg_replace('#/public$#', '', $scriptDir);
    define('BASE_URL', rtrim($protocol . $host . $cleanDir, '/'));
}

/**
 * --------------------------------------------------------------------
 * CONFIGURACIÓN DE BASE DE DATOS (XAMPP local y Variables de Entorno Nube)
 * --------------------------------------------------------------------
 */
$dbUrl = getenv('MYSQL_URL') ?: (getenv('DATABASE_URL') ?: '');
$parsedUrl = ($dbUrl !== '') ? parse_url($dbUrl) : false;

$envHost = $parsedUrl['host'] ?? (getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: (getenv('MYSQL_HOST') ?: '127.0.0.1')));
$envPort = isset($parsedUrl['port']) ? (string)$parsedUrl['port'] : (getenv('DB_PORT') ?: (getenv('MYSQLPORT') ?: (getenv('MYSQL_PORT') ?: '3307')));
$envName = isset($parsedUrl['path']) ? ltrim($parsedUrl['path'], '/') : (getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: (getenv('MYSQL_DATABASE') ?: 'fauna_potosina')));
$envUser = $parsedUrl['user'] ?? (getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: (getenv('MYSQL_USER') ?: 'root')));
$envPass = $parsedUrl['pass'] ?? (getenv('DB_PASS') !== false ? getenv('DB_PASS') : (getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : (getenv('MYSQL_PASSWORD') !== false ? getenv('MYSQL_PASSWORD') : '')));

define('DB_HOST', $envHost);
define('DB_PORT', $envPort);
define('DB_NAME', $envName);
define('DB_USER', $envUser);
define('DB_PASS', $envPass);
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATION', 'utf8mb4_unicode_ci');

/**
 * Límite máximo para subida de fotografías (en bytes)
 * 5 MB por defecto
 */
define('MAX_FILE_SIZE', 5 * 1024 * 1024);
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
