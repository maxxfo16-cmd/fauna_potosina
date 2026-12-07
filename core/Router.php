<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Enrutador MVC Ligero en PHP Nativo
 * ====================================================================
 */

class Router
{
    private array $routes = [];

    /**
     * Registrar ruta GET
     */
    public function get(string $path, array|callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    /**
     * Registrar ruta POST
     */
    public function post(string $path, array|callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    /**
     * Añade una ruta al registro interno
     */
    private function addRoute(string $method, string $path, array|callable $handler): void
    {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', trim($path, '/'));
        $this->routes[] = [
            'method'  => strtoupper($method),
            'pattern' => '#^' . ($pattern === '' ? '' : $pattern) . '$#i',
            'handler' => $handler,
            'path'    => $path
        ];
    }

    /**
     * Despacha la solicitud actual al controlador correspondiente
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $this->parseUri();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->executeHandler($route['handler'], $params);
                return;
            }
        }

        // Ruta no encontrada (404)
        $this->handleNotFound($uri);
    }

    /**
     * Limpia y normaliza la URI solicitada
     */
    private function parseUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        
        // Obtener el directorio del script actual
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        
        // Quitar /public del scriptDir para obtener la carpeta base del proyecto (ej: /fauna_potosina)
        $baseFolder = preg_replace('#/public$#', '', $scriptDir);
        
        if ($baseFolder !== '' && $baseFolder !== '/' && strpos($uri, $baseFolder) === 0) {
            $uri = substr($uri, strlen($baseFolder));
        }

        // Quitar /public si el usuario ingresó explícitamente con /public en la URL
        if (strpos($uri, '/public') === 0) {
            $uri = substr($uri, 7);
        }

        return trim($uri, '/');
    }

    /**
     * Ejecuta el callback o el método del controlador
     */
    private function executeHandler(array|callable $handler, array $params): void
    {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
            return;
        }

        if (is_array($handler) && count($handler) === 2) {
            [$controllerClass, $method] = $handler;

            if (!class_exists($controllerClass)) {
                http_response_code(500);
                echo "Error del sistema: El controlador '{$controllerClass}' no fue encontrado.";
                return;
            }

            $controllerInstance = new $controllerClass();

            if (!method_exists($controllerInstance, $method)) {
                http_response_code(500);
                echo "Error del sistema: La acción '{$method}' no existe en '{$controllerClass}'.";
                return;
            }

            call_user_func_array([$controllerInstance, $method], $params);
            return;
        }

        http_response_code(500);
        echo "Error del sistema: Manejador de ruta inválido.";
    }

    /**
     * Manejador de error 404 amigable
     */
    private function handleNotFound(string $uri): void
    {
        http_response_code(404);
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Página no encontrada - Exploradores de la Fauna Potosina</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body class="bg-light d-flex align-items-center min-vh-100">
            <div class="container text-center py-5">
                <div class="card p-5 mx-auto shadow-sm" style="max-width: 550px; border-radius: 1rem;">
                    <div class="display-1 text-warning mb-3">🐾 404</div>
                    <h2 class="fw-bold mb-3">¡Huella perdida!</h2>
                    <p class="text-muted mb-4">No pudimos encontrar la ruta <code>/<?= htmlspecialchars($uri) ?></code> en la selva o el desierto potosino.</p>
                    <a href="<?= BASE_URL ?>" class="btn btn-success btn-lg rounded-pill px-4">Volver al inicio</a>
                </div>
            </div>
        </body>
        </html>
        <?php
    }
}
