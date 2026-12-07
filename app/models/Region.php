<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: Region (Las Cuatro Regiones Tradicionales de San Luis Potosí)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';

class Region extends Model
{
    /**
     * Obtiene las cuatro regiones activas con el conteo de animales activos asociados
     */
    public function getTodas(): array
    {
        $sql = "SELECT 
                    r.id,
                    r.slug,
                    r.nombre,
                    r.descripcion,
                    r.caracteristicas_geograficas,
                    r.clima_predominante,
                    r.color_tema,
                    r.imagen,
                    r.orden,
                    r.activo,
                    COUNT(DISTINCT a.id) AS total_animales
                FROM regiones r
                LEFT JOIN animales_regiones ar ON r.id = ar.region_id
                LEFT JOIN animales a ON ar.animal_id = a.id AND a.activo = 1
                WHERE r.activo = 1
                GROUP BY r.id
                ORDER BY r.orden ASC";

        return $this->fetchAll($sql);
    }

    /**
     * Obtiene todas las regiones para el panel administrativo con conteo total de asignaciones
     */
    public function getTodasAdmin(): array
    {
        $sql = "SELECT 
                    r.id,
                    r.slug,
                    r.nombre,
                    r.descripcion,
                    r.caracteristicas_geograficas,
                    r.clima_predominante,
                    r.color_tema,
                    r.imagen,
                    r.orden,
                    r.activo,
                    r.actualizado_en,
                    COUNT(DISTINCT ar.animal_id) AS total_animales
                FROM regiones r
                LEFT JOIN animales_regiones ar ON r.id = ar.region_id
                GROUP BY r.id
                ORDER BY r.orden ASC";

        return $this->fetchAll($sql);
    }

    /**
     * Busca una región activa por su slug (altiplano, centro, media, huasteca)
     */
    public function getPorSlug(string $slug): array|false
    {
        $sql = "SELECT 
                    r.*,
                    COUNT(DISTINCT a.id) AS total_animales
                FROM regiones r
                LEFT JOIN animales_regiones ar ON r.id = ar.region_id
                LEFT JOIN animales a ON ar.animal_id = a.id AND a.activo = 1
                WHERE r.slug = :slug
                  AND r.activo = 1
                GROUP BY r.id
                LIMIT 1";

        return $this->fetchOne($sql, ['slug' => $slug]);
    }

    /**
     * Obtiene una región por su ID
     */
    public function getPorId(int $id): array|false
    {
        $sql = "SELECT *
                FROM regiones
                WHERE id = :id
                LIMIT 1";

        return $this->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Actualiza la información descriptiva y visual de una región tradicional
     */
    public function actualizarRegion(int $id, array $datos): bool
    {
        return $this->update('regiones', $datos, 'id = :id', ['id' => $id]) >= 0;
    }
}
