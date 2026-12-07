<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: Docente (Gestión de profesores, registro, autenticación y estadísticas)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';
require_once APP_PATH . '/helpers/SecurityHelper.php';

class Docente extends Model
{
    /**
     * Busca un docente por su nombre de usuario o correo electrónico
     */
    public function getPorUsuario(string $usuario): ?array
    {
        $sql = "SELECT * FROM docentes WHERE usuario = :usuario LIMIT 1";
        return $this->fetchOne($sql, ['usuario' => trim($usuario)]) ?: null;
    }

    /**
     * Busca un docente por su ID
     */
    public function getPorId(int $id): ?array
    {
        $sql = "SELECT * FROM docentes WHERE id = :id LIMIT 1";
        return $this->fetchOne($sql, ['id' => $id]) ?: null;
    }

    /**
     * Registra un nuevo docente con contraseña cifrada en Bcrypt
     */
    public function crear(array $datos): int
    {
        return $this->insert('docentes', [
            'nombre_completo' => $datos['nombre_completo'],
            'usuario'         => $datos['usuario'],
            'escuela'         => $datos['escuela'] ?: null,
            'password_hash'   => SecurityHelper::hashPassword($datos['password']),
            'activo'          => 1
        ]);
    }

    /**
     * Actualiza la fecha del último inicio de sesión del docente
     */
    public function actualizarUltimoAcceso(int $id): void
    {
        $this->query("UPDATE docentes SET ultimo_acceso = NOW() WHERE id = :id", ['id' => $id]);
    }

    /**
     * Obtiene las métricas generales de las clases y alumnos del docente
     */
    public function getResumenEstadisticas(int $docenteId): array
    {
        $totalClases = (int)$this->fetchColumn(
            "SELECT COUNT(*) FROM clases WHERE docente_id = :id",
            ['id' => $docenteId]
        );

        $totalAlumnos = (int)$this->fetchColumn(
            "SELECT COUNT(a.id)
             FROM alumnos a
             INNER JOIN clases c ON a.clase_id = c.id
             WHERE c.docente_id = :id",
            ['id' => $docenteId]
        );

        $totalPartidas = (int)$this->fetchColumn(
            "SELECT COUNT(p.id)
             FROM progreso_partidas p
             INNER JOIN clases c ON p.clase_id = c.id
             WHERE c.docente_id = :id",
            ['id' => $docenteId]
        );

        $alumnosAprobados = (int)$this->fetchColumn(
            "SELECT COUNT(a.id)
             FROM alumnos a
             INNER JOIN clases c ON a.clase_id = c.id
             WHERE c.docente_id = :id AND a.aprobado_desafio_final = 1",
            ['id' => $docenteId]
        );

        return [
            'total_clases'      => $totalClases,
            'total_alumnos'     => $totalAlumnos,
            'total_partidas'    => $totalPartidas,
            'alumnos_aprobados' => $alumnosAprobados
        ];
    }
}
