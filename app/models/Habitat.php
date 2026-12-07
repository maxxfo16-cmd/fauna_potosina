<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: Habitat (Ecosistemas y Hábitats del Estado)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';

class Habitat extends Model
{
    /**
     * Obtiene todos los hábitats activos con el conteo de especies asociadas
     */
    public function getTodos(): array
    {
        $sql = "SELECT 
                    h.id,
                    h.slug,
                    h.nombre,
                    h.descripcion,
                    h.imagen,
                    h.activo,
                    COUNT(DISTINCT ah.animal_id) AS total_especies
                FROM habitats h
                LEFT JOIN animales_habitats ah ON h.id = ah.habitat_id
                WHERE h.activo = 1
                GROUP BY h.id
                ORDER BY h.nombre ASC";

        return $this->fetchAll($sql);
    }

    /**
     * Obtiene todos los hábitats para administración
     */
    public function getTodosAdmin(): array
    {
        $sql = "SELECT 
                    h.id,
                    h.slug,
                    h.nombre,
                    h.descripcion,
                    h.imagen,
                    h.activo,
                    COUNT(DISTINCT ah.animal_id) AS total_especies
                FROM habitats h
                LEFT JOIN animales_habitats ah ON h.id = ah.habitat_id
                GROUP BY h.id
                ORDER BY h.id ASC";

        return $this->fetchAll($sql);
    }

    /**
     * Obtiene un hábitat por su ID
     */
    public function getPorId(int $id): array|false
    {
        $sql = "SELECT *
                FROM habitats
                WHERE id = :id
                LIMIT 1";

        return $this->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Verifica si ya existe un hábitat con el mismo nombre o slug
     */
    public function existeDuplicado(string $nombre, string $slug, ?int $excluirId = null): bool
    {
        $sql = "SELECT COUNT(*)
                FROM habitats
                WHERE (nombre = :nombre OR slug = :slug)";
        $params = [
            'nombre' => $nombre,
            'slug'   => $slug
        ];

        if ($excluirId !== null) {
            $sql .= " AND id != :excluir_id";
            $params['excluir_id'] = $excluirId;
        }

        return (int)$this->fetchColumn($sql, $params) > 0;
    }

    /**
     * Crea un nuevo hábitat
     */
    public function crear(array $datos): int
    {
        return $this->insert('habitats', $datos);
    }

    /**
     * Actualiza un hábitat existente
     */
    public function actualizar(int $id, array $datos): bool
    {
        return $this->update('habitats', $datos, 'id = :id', ['id' => $id]) >= 0;
    }

    /**
     * Cambia el estado activo/inactivo de un hábitat
     */
    public function cambiarEstado(int $id, int $activo): bool
    {
        return $this->update('habitats', ['activo' => $activo], 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Cuenta cuántos animales están asociados a este hábitat
     */
    public function contarAnimalesAsociados(int $id): int
    {
        $sql = "SELECT COUNT(*)
                FROM animales_habitats
                WHERE habitat_id = :id";

        return (int)$this->fetchColumn($sql, ['id' => $id]);
    }

    /**
     * Elimina un hábitat si no tiene animales asociados
     */
    public function eliminar(int $id): bool
    {
        if ($this->contarAnimalesAsociados($id) > 0) {
            return false;
        }
        return $this->delete('habitats', 'id = :id', ['id' => $id]) > 0;
    }
}
