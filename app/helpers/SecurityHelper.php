<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Helper de Seguridad, Sanitización y Carga Segura de Imágenes
 * ====================================================================
 */

class SecurityHelper
{
    /**
     * Escapa cadenas para prevenir ataques de Cross-Site Scripting (XSS)
     */
    public static function e(?string $string): string
    {
        return htmlspecialchars((string)$string, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Genera un token CSRF seguro y lo almacena en la sesión
     */
    public static function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Retorna un campo input oculto con el token CSRF para formularios administrativos
     */
    public static function csrfField(): string
    {
        $token = self::generateCsrfToken();
        return '<input type="hidden" name="csrf_token" value="' . self::e($token) . '">';
    }

    /**
     * Valida el token CSRF recibido contra el almacenado en sesión
     */
    public static function validateCsrfToken(?string $token): bool
    {
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Verifica la validez del token CSRF en peticiones POST y redirige si es inválido
     */
    public static function verifyCsrfOrRedirect(string $redirectPath = '/admin/dashboard'): void
    {
        $token = $_POST['csrf_token'] ?? null;
        if (!self::validateCsrfToken($token)) {
            SessionHelper::setFlash('danger', 'La sesión del formulario caducó o el token de seguridad (CSRF) no es válido. Intenta nuevamente.');
            header('Location: ' . BASE_URL . $redirectPath);
            exit;
        }
    }

    /**
     * Genera el hash seguro de una contraseña con BCRYPT
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    /**
     * Verifica una contraseña contra su hash
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Sanitiza cadenas de texto generales
     */
    public static function sanitizeString(?string $input): string
    {
        return trim(strip_tags((string)$input));
    }

    /**
     * Genera un slug limpio para URLs a partir de un nombre en español
     */
    public static function slugify(string $text): string
    {
        $mapa = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n'
        ];
        $limpio = strtr(trim($text), $mapa);
        $limpio = mb_strtolower($limpio, 'UTF-8');
        $limpio = preg_replace('/[^a-z0-9]+/', '-', $limpio);
        return trim((string)$limpio, '-') ?: 'item-' . substr(bin2hex(random_bytes(4)), 0, 6);
    }

    /**
     * Valida y almacena de forma segura un archivo de imagen subido (JPG, PNG, WebP)
     * Cumple con las Secciones 17.F y 20 del Prompt Maestro
     */
    public static function uploadSafeImage(array $file, string $subFolder = 'fotografias'): array
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['ok' => false, 'error' => 'Parámetros de archivo inválidos.'];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $mensajes = [
                UPLOAD_ERR_INI_SIZE   => 'El archivo excede el tamaño permitido por el servidor.',
                UPLOAD_ERR_FORM_SIZE  => 'El archivo excede el tamaño máximo del formulario.',
                UPLOAD_ERR_PARTIAL    => 'El archivo se subió solo parcialmente.',
                UPLOAD_ERR_NO_FILE    => 'No se seleccionó ningún archivo.',
            ];
            return ['ok' => false, 'error' => $mensajes[$file['error']] ?? 'Error al subir el archivo.'];
        }

        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['ok' => false, 'error' => 'El archivo no proviene de una carga HTTP válida.'];
        }

        // 1. Validar tamaño máximo (5 MB)
        if ($file['size'] <= 0 || $file['size'] > MAX_FILE_SIZE) {
            return ['ok' => false, 'error' => 'La fotografía debe pesar menos de 5 MB.'];
        }

        // 2. Validar tipo MIME real del contenido binario mediante finfo
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        $extensionesPermitidas = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($extensionesPermitidas[$mimeType])) {
            return ['ok' => false, 'error' => 'Formato no permitido. Solo se aceptan imágenes reales en JPG, PNG o WebP.'];
        }

        // 3. Verificar estructura real de imagen con getimagesize
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false || $imageInfo[0] < 10 || $imageInfo[1] < 10) {
            return ['ok' => false, 'error' => 'El archivo no contiene una imagen válida.'];
        }

        // 4. Generar nombre único y seguro sin conservar el nombre original del cliente
        $extension = $extensionesPermitidas[$mimeType];
        $nombreSeguro = 'fauna_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $extension;

        $directorioDestino = UPLOADS_PATH . DS . $subFolder;
        if (!is_dir($directorioDestino)) {
            mkdir($directorioDestino, 0755, true);
        }

        $rutaCompleta = $directorioDestino . DS . $nombreSeguro;
        if (!move_uploaded_file($file['tmp_name'], $rutaCompleta)) {
            return ['ok' => false, 'error' => 'No fue posible guardar la imagen en el directorio de subidas.'];
        }

        return [
            'ok'   => true,
            'ruta' => 'uploads/' . $subFolder . '/' . $nombreSeguro
        ];
    }

    /**
     * Valida que un nombre o apellido contenga únicamente letras y espacios (sin números ni símbolos)
     */
    public static function validarNombreSinNumeros(string $texto, bool $permitirPunto = false): bool
    {
        $limpio = trim($texto);
        if ($limpio === '' || preg_match('/\d/', $limpio)) {
            return false;
        }
        $patron = $permitirPunto
            ? '/^[\p{L}\s\.]+$/u'
            : '/^[\p{L}\s\'-]+$/u';
        return preg_match($patron, $limpio) === 1;
    }

    /**
     * Valida la estructura formal de un correo electrónico
     */
    public static function validarEmail(string $email): bool
    {
        $limpio = trim($email);
        return $limpio !== '' && filter_var($limpio, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Valida la seguridad de la contraseña del docente:
     * mínimo 8 caracteres, al menos 1 letra mayúscula, 1 minúscula y 1 número
     */
    public static function validarPasswordDocente(string $password): array
    {
        if (mb_strlen($password, 'UTF-8') < 8) {
            return ['ok' => false, 'error' => 'La contraseña debe tener al menos 8 caracteres.'];
        }
        if (!preg_match('/[A-Z]/', $password)) {
            return ['ok' => false, 'error' => 'La contraseña debe incluir al menos una letra mayúscula (A-Z).'];
        }
        if (!preg_match('/[a-z]/', $password)) {
            return ['ok' => false, 'error' => 'La contraseña debe incluir al menos una letra minúscula (a-z).'];
        }
        if (!preg_match('/[0-9]/', $password)) {
            return ['ok' => false, 'error' => 'La contraseña debe incluir al menos un número (0-9).'];
        }
        return ['ok' => true, 'error' => ''];
    }
}
