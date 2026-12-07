<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Helper de Gestión de Sesiones (Alumno, Docente y Administrador) y Mensajes Flash
 * ====================================================================
 */

class SessionHelper
{
    /**
     * Inicia la sesión de forma segura si no está activa
     */
    public static function init(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_samesite', 'Lax');
            session_start();
        }
    }

    // ====================================================================
    // 1. SESIÓN DEL ADMINISTRADOR GENERAL
    // ====================================================================

    public static function isAdminLoggedIn(): bool
    {
        self::init();
        return !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }

    public static function getAdminData(): ?array
    {
        self::init();
        return $_SESSION['admin_data'] ?? null;
    }

    public static function loginAdmin(array $adminData): void
    {
        self::init();
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_data'] = [
            'id'      => $adminData['id'],
            'usuario' => $adminData['usuario'],
            'nombre'  => $adminData['nombre'],
            'email'   => $adminData['email'] ?? null,
        ];
    }

    public static function logoutAdmin(): void
    {
        self::init();
        unset($_SESSION['admin_logged_in'], $_SESSION['admin_data'], $_SESSION['csrf_token']);
        session_regenerate_id(true);
    }

    public static function requireAdmin(): void
    {
        if (!self::isAdminLoggedIn()) {
            self::setFlash('warning', 'Por favor inicia sesión para acceder al panel de administración.');
            header('Location: ' . BASE_URL . '/admin/login');
            exit;
        }
    }

    // ====================================================================
    // 2. SESIÓN DEL DOCENTE (GESTIÓN DE CLASES Y PROGRESO DE ALUMNOS)
    // ====================================================================

    public static function isDocenteLoggedIn(): bool
    {
        self::init();
        return !empty($_SESSION['docente_logged_in']) && $_SESSION['docente_logged_in'] === true;
    }

    public static function getDocenteData(): ?array
    {
        self::init();
        return $_SESSION['docente_data'] ?? null;
    }

    public static function loginDocente(array $docenteData): void
    {
        self::init();
        session_regenerate_id(true);
        $_SESSION['docente_logged_in'] = true;
        $_SESSION['docente_data'] = [
            'id'              => (int)$docenteData['id'],
            'usuario'         => $docenteData['usuario'],
            'nombre_completo' => $docenteData['nombre_completo'],
            'escuela'         => $docenteData['escuela'] ?? '',
        ];
    }

    public static function logoutDocente(): void
    {
        self::init();
        unset($_SESSION['docente_logged_in'], $_SESSION['docente_data']);
        session_regenerate_id(true);
    }

    public static function requireDocente(): void
    {
        if (!self::isDocenteLoggedIn()) {
            self::setFlash('warning', 'Inicia sesión como docente para gestionar tus códigos de clase y ver el progreso de tus alumnos.');
            header('Location: ' . BASE_URL . '/docente/login');
            exit;
        }
    }

    // ====================================================================
    // 3. SESIÓN DEL ALUMNO VINCULADO A UN CÓDIGO DE CLASE
    // ====================================================================

    public static function isAlumnoLoggedIn(): bool
    {
        self::init();
        return !empty($_SESSION['alumno_logged_in']) && $_SESSION['alumno_logged_in'] === true && !empty($_SESSION['alumno_data']['id']);
    }

    public static function getAlumnoData(): ?array
    {
        self::init();
        return $_SESSION['alumno_data'] ?? null;
    }

    public static function loginAlumno(array $alumnoData): void
    {
        self::init();
        $_SESSION['alumno_logged_in'] = true;
        $_SESSION['alumno_data'] = [
            'id'                       => (int)$alumnoData['id'],
            'clase_id'                 => (int)$alumnoData['clase_id'],
            'nombre'                   => $alumnoData['nombre'],
            'apellidos'                => $alumnoData['apellidos'],
            'nombre_completo'          => trim($alumnoData['nombre'] . ' ' . $alumnoData['apellidos']),
            'codigo_clase'             => $alumnoData['codigo_clase'] ?? '',
            'nombre_clase'             => $alumnoData['nombre_clase'] ?? '',
            'grado_grupo'              => $alumnoData['grado_grupo'] ?? '',
            'docente_nombre'           => $alumnoData['docente_nombre'] ?? '',
            'puntos_totales'           => (int)($alumnoData['puntos_totales'] ?? 0),
            'partidas_jugadas'         => (int)($alumnoData['partidas_jugadas'] ?? 0),
            'animales_vistos'          => (int)($alumnoData['animales_vistos'] ?? 0),
            'mejor_calificacion_final' => $alumnoData['mejor_calificacion_final'] ?? null,
            'mejor_porcentaje_final'   => $alumnoData['mejor_porcentaje_final'] ?? null,
            'aprobado_desafio_final'   => (int)($alumnoData['aprobado_desafio_final'] ?? 0),
        ];
    }

    public static function updateAlumnoData(array $cambios): void
    {
        self::init();
        if (!empty($_SESSION['alumno_data'])) {
            $_SESSION['alumno_data'] = array_merge($_SESSION['alumno_data'], $cambios);
        }
    }

    public static function logoutAlumno(): void
    {
        self::init();
        unset($_SESSION['alumno_logged_in'], $_SESSION['alumno_data']);
    }

    // ====================================================================
    // 4. MENSAJES FLASH
    // ====================================================================

    public static function setFlash(string $type, string $message): void
    {
        self::init();
        $_SESSION['flash_messages'][] = [
            'type'    => $type,
            'message' => $message
        ];
    }

    public static function getFlashes(): array
    {
        self::init();
        $flashes = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);
        return $flashes;
    }
}
