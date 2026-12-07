<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Clase de Conexión a Base de Datos MySQL con PDO
 * ====================================================================
 */

require_once __DIR__ . '/config.php';

class Database
{
    private static ?PDO $instance = null;
    private static ?string $activePort = null;

    /**
     * Constructor privado para patrón Singleton
     */
    private function __construct() {}

    /**
     * Evitar clonación
     */
    private function __clone() {}

    /**
     * Obtener instancia única de la conexión PDO
     *
     * @return PDO
     * @throws PDOException
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            self::$instance = self::connect();
        }
        return self::$instance;
    }

    /**
     * Establece la conexión PDO con fallback inteligente de puertos XAMPP
     */
    private static function connect(): PDO
    {
        $host = DB_HOST;
        $primaryPort = DB_PORT;
        $dbName = DB_NAME;
        $user = DB_USER;
        $pass = DB_PASS;
        $charset = DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE " . DB_COLLATION,
            PDO::ATTR_TIMEOUT            => 5,
        ];

        // Habilitar SSL tolerante para bases de datos en la nube (Aiven, Railway, etc.)
        if (!in_array($host, ['127.0.0.1', 'localhost'], true) && defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
        }

        // Lista de puertos a intentar: en local XAMPP intenta 3307/3306; en la nube usa solo el puerto configurado
        $portsToTry = [(string)$primaryPort];
        if (in_array($host, ['127.0.0.1', 'localhost'], true)) {
            $altPort = ($primaryPort === '3307') ? '3306' : '3307';
            if (!in_array($altPort, $portsToTry, true)) {
                $portsToTry[] = $altPort;
            }
        }

        $lastException = null;

        foreach ($portsToTry as $port) {
            try {
                $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset={$charset}";
                $pdo = new PDO($dsn, $user, $pass, $options);
                self::$activePort = $port;

                // En entornos en la nube (Railway, Render, Aiven), inicializar esquema automáticamente si la BD está vacía
                if (!in_array($host, ['127.0.0.1', 'localhost'], true)) {
                    self::autoInitializeCloudSchema($pdo);
                }

                return $pdo;
            } catch (PDOException $e) {
                $lastException = $e;
                // Si la base de datos no existe aún, intentar conectar sin dbname para dar un mensaje claro
                if ($e->getCode() === 1049) {
                    throw new PDOException(
                        "La base de datos '{$dbName}' no existe en MySQL (puerto {$port}). " .
                        "Por favor importa el archivo 'database/fauna_potosina.sql' en phpMyAdmin.",
                        1049
                    );
                }
                // Continuar al siguiente puerto si fue error de conexión de red
            }
        }

        // Si fallaron todos los puertos, lanzar excepción informativa
        $errorMsg = "No fue posible conectar con el servidor MySQL/MariaDB en " . implode(' ni ', $portsToTry) . ". " .
                    "Verifica que MySQL esté activo en el Panel de Control de XAMPP. Detalle: " . 
                    ($lastException ? $lastException->getMessage() : 'Error desconocido');

        throw new PDOException($errorMsg, (int)($lastException ? $lastException->getCode() : 0));
    }

    /**
     * Retorna el puerto que está actualmente conectado
     */
    public static function getActivePort(): ?string
    {
        if (self::$instance === null) {
            self::getConnection();
        }
        return self::$activePort;
    }

    /**
     * Método auxiliar para verificar rápidamente el estado de la conexión
     */
    public static function checkHealth(): array
    {
        try {
            $pdo = self::getConnection();
            $version = $pdo->query("SELECT VERSION()")->fetchColumn();
            $dbName = $pdo->query("SELECT DATABASE()")->fetchColumn();
            $tablesCount = $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()")->fetchColumn();

            return [
                'status'  => 'OK',
                'host'    => DB_HOST,
                'port'    => self::$activePort,
                'db'      => $dbName,
                'version' => $version,
                'tables'  => (int)$tablesCount,
            ];
        } catch (Throwable $e) {
            return [
                'status'  => 'ERROR',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Si la base de datos en la nube aún está vacía (no existe la tabla 'docentes' o 'animales'),
     * importa automáticamente database/fauna_potosina_cloud.sql una sola vez.
     */
    private static function autoInitializeCloudSchema(PDO $pdo): void
    {
        $existeAnimales = $pdo->query("SHOW TABLES LIKE 'animales'")->fetchColumn();
        $existeDocentes = $pdo->query("SHOW TABLES LIKE 'docentes'")->fetchColumn();
        if ($existeAnimales && $existeDocentes) {
            return;
        }

        $sqlFile = ROOT_PATH . '/database/fauna_potosina_cloud.sql';
        if (!file_exists($sqlFile)) {
            return;
        }

        $sql = file_get_contents($sqlFile);
        if (!$sql) {
            return;
        }
        // Eliminar BOM UTF-8 si existiera al inicio del archivo SQL
        $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);

        $statements = self::splitSqlStatements($sql);
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        foreach ($statements as $stmt) {
            $trimmed = trim($stmt);
            if ($trimmed !== '') {
                $pdo->exec($trimmed);
            }
        }
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    }

    /**
     * Divide un script SQL en sentencias individuales respetando cadenas con comillas y comentarios
     */
    private static function splitSqlStatements(string $sql): array
    {
        $statements = [];
        $current = '';
        $inSingleQuote = false;
        $inDoubleQuote = false;
        $len = strlen($sql);

        for ($i = 0; $i < $len; $i++) {
            $char = $sql[$i];
            $next = ($i + 1 < $len) ? $sql[$i + 1] : '';

            // Ignorar comentarios de línea '-- ...' cuando no estamos dentro de una cadena
            if (!$inSingleQuote && !$inDoubleQuote && $char === '-' && $next === '-') {
                while ($i < $len && $sql[$i] !== "\n") {
                    $i++;
                }
                continue;
            }

            // Ignorar comentarios de bloque '/* ... */'
            if (!$inSingleQuote && !$inDoubleQuote && $char === '/' && $next === '*') {
                $i += 2;
                while ($i + 1 < $len && !($sql[$i] === '*' && $sql[$i + 1] === '/')) {
                    $i++;
                }
                $i++;
                continue;
            }

            if ($char === "'" && !$inDoubleQuote) {
                // Verificar escape \' o ''
                $escaped = ($i > 0 && $sql[$i - 1] === '\\');
                if (!$escaped) {
                    $inSingleQuote = !$inSingleQuote;
                }
            } elseif ($char === '"' && !$inSingleQuote) {
                $escaped = ($i > 0 && $sql[$i - 1] === '\\');
                if (!$escaped) {
                    $inDoubleQuote = !$inDoubleQuote;
                }
            } elseif ($char === ';' && !$inSingleQuote && !$inDoubleQuote) {
                if (trim($current) !== '') {
                    $statements[] = $current;
                }
                $current = '';
                continue;
            }

            $current .= $char;
        }

        if (trim($current) !== '') {
            $statements[] = $current;
        }

        return $statements;
    }
}
