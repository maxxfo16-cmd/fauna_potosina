<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: Clase (Gestión de grupos y códigos de clase de los docentes)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';

class Clase extends Model
{
    /**
     * Busca una clase activa por su código único (insensible a mayúsculas/minúsculas)
     */
    public function getActivaPorCodigo(string $codigo): ?array
    {
        $codigoLimpio = strtoupper(trim($codigo));
        $sql = "SELECT 
                    c.*,
                    d.nombre_completo AS docente_nombre,
                    d.escuela AS docente_escuela
                FROM clases c
                INNER JOIN docentes d ON c.docente_id = d.id
                WHERE UPPER(c.codigo_clase) = :codigo
                  AND c.activo = 1
                  AND d.activo = 1
                LIMIT 1";

        return $this->fetchOne($sql, ['codigo' => $codigoLimpio]) ?: null;
    }

    /**
     * Verifica si ya existe un código de clase registrado
     */
    public function existeCodigo(string $codigo): bool
    {
        $sql = "SELECT COUNT(*) FROM clases WHERE UPPER(codigo_clase) = :codigo";
        return (int)$this->fetchColumn($sql, ['codigo' => strtoupper(trim($codigo))]) > 0;
    }

    /**
     * Genera un código de clase único y fácil de escribir en primaria (ej. SLP-4829)
     */
    public function generarCodigoUnico(): string
    {
        $caracteres = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        do {
            $sufijo = '';
            for ($i = 0; $i < 4; $i++) {
                $sufijo .= $caracteres[random_int(0, strlen($caracteres) - 1)];
            }
            $codigo = 'SLP-' . $sufijo;
        } while ($this->existeCodigo($codigo));

        return $codigo;
    }

    /**
     * Crea una nueva clase con su código de clase para un docente
     */
    public function crear(int $docenteId, array $datos): array
    {
        $codigo = strtoupper(trim($datos['codigo_clase'] ?? ''));
        $codigo = preg_replace('/[^A-Z0-9_-]/', '', $codigo);

        if ($codigo === '' || $this->existeCodigo($codigo)) {
            $codigo = $this->generarCodigoUnico();
        }

        $id = $this->insert('clases', [
            'docente_id'   => $docenteId,
            'codigo_clase' => $codigo,
            'nombre_clase' => $datos['nombre_clase'],
            'grado_grupo'  => $datos['grado_grupo'] ?: null,
            'descripcion'  => $datos['descripcion'] ?: null,
            'activo'       => 1
        ]);

        return [
            'id'           => $id,
            'codigo_clase' => $codigo
        ];
    }

    /**
     * Obtiene todas las clases de un docente con métricas de alumnos y progreso
     */
    public function getPorDocente(int $docenteId): array
    {
        $sql = "SELECT 
                    c.*,
                    COUNT(DISTINCT a.id) AS total_alumnos,
                    COALESCE(SUM(a.puntos_totales), 0) AS suma_puntos_clase,
                    COALESCE(ROUND(AVG(a.puntos_totales), 0), 0) AS promedio_puntos,
                    COALESCE(SUM(a.partidas_jugadas), 0) AS total_partidas_clase,
                    COALESCE(SUM(CASE WHEN a.aprobado_desafio_final = 1 THEN 1 ELSE 0 END), 0) AS total_aprobados_final,
                    ROUND(AVG(a.mejor_calificacion_final), 1) AS promedio_calificacion_final
                FROM clases c
                LEFT JOIN alumnos a ON c.id = a.clase_id
                WHERE c.docente_id = :docente_id
                GROUP BY c.id
                ORDER BY c.creado_en DESC";

        return $this->fetchAll($sql, ['docente_id' => $docenteId]);
    }

    /**
     * Obtiene una clase específica verificando que pertenezca al docente autenticado
     */
    public function getPorIdYDocente(int $claseId, int $docenteId): ?array
    {
        $sql = "SELECT 
                    c.*,
                    d.nombre_completo AS docente_nombre,
                    d.escuela AS docente_escuela
                FROM clases c
                INNER JOIN docentes d ON c.docente_id = d.id
                WHERE c.id = :id AND c.docente_id = :docente_id
                LIMIT 1";

        return $this->fetchOne($sql, [
            'id'         => $claseId,
            'docente_id' => $docenteId
        ]) ?: null;
    }

    /**
     * Activa o desactiva un código de clase del docente
     */
    public function cambiarEstado(int $claseId, int $docenteId, int $activo): bool
    {
        return $this->update(
            'clases',
            ['activo' => $activo ? 1 : 0],
            'id = :id AND docente_id = :docente_id',
            ['id' => $claseId, 'docente_id' => $docenteId]
        ) > 0;
    }

    /**
     * Elimina una clase del docente
     */
    public function eliminar(int $claseId, int $docenteId): bool
    {
        return $this->delete(
            'clases',
            'id = :id AND docente_id = :docente_id',
            ['id' => $claseId, 'docente_id' => $docenteId]
        ) > 0;
    }
}
