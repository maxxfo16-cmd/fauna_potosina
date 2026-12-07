<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: TipoAlimentacion (Clasificación de Dieta para Fichas y Juegos)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';

class TipoAlimentacion extends Model
{
    /**
     * Obtiene todos los tipos de alimentación activos con conteo de especies
     */
    public function getTodos(): array
    {
        $sql = "SELECT 
                    t.id,
                    t.slug,
                    t.nombre,
                    t.descripcion_infantil,
                    t.icono,
                    COUNT(a.id) AS total_especies
                FROM tipos_alimentacion t
                LEFT JOIN animales a ON t.id = a.tipo_alimentacion_id AND a.activo = 1
                WHERE t.activo = 1
                GROUP BY t.id
                ORDER BY t.id ASC";

        return $this->fetchAll($sql);
    }
}
