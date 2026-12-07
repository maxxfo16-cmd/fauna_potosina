<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Clase Base de Controladores MVC
 * ====================================================================
 */

abstract class Controller
{
    /**
     * Renderiza una vista dentro de un layout o directamente
     *
     * @param string $viewPath Ruta de la vista relativa a app/views/ (ej: 'alumno/bienvenida')
     * @param array $data Variables que se pasarán a la vista
     * @param string|null $layout Nombre del layout en app/views/layouts/ (o null si es vista independiente)
     */
    protected function render(string $viewPath, array $data = [], ?string $layout = 'alumno'): void
    {
        // Extraer variables en el ámbito de la vista
        extract($data);

        $fullViewFile = VIEWS_PATH . DS . str_replace('/', DS, $viewPath) . '.php';

        if (!file_exists($fullViewFile)) {
            http_response_code(500);
            echo "Error de vista: No se encontró el archivo de vista '{$viewPath}.php'.";
            return;
        }

        // Si se especificó un layout, capturar el contenido de la vista
        if ($layout !== null) {
            $layoutFile = VIEWS_PATH . DS . 'layouts' . DS . $layout . '.php';
            if (file_exists($layoutFile)) {
                ob_start();
                require $fullViewFile;
                $content = ob_get_clean();
                require $layoutFile;
                return;
            }
        }

        // Si no hay layout o no se encontró, requerir directamente la vista
        require $fullViewFile;
    }

    /**
     * Responde con un JSON estructurado (ideal para Fetch API / AJAX)
     */
    protected function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Redirecciona a una ruta interna o externa
     */
    protected function redirect(string $path): void
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            header("Location: {$path}");
        } else {
            $url = rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
            header("Location: {$url}");
        }
        exit;
    }
}
