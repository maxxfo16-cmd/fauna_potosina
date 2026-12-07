<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: Categoria (Categorías Zoológicas Administrables)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';

class Categoria extends Model
{
    /**
     * Obtiene todas las categorías activas con el conteo de especies activas
     */
    public function getTodas(): array
    {
        $sql = "SELECT 
                    c.id,
                    c.slug,
                    c.nombre,
                    c.descripcion,
                    c.icono,
                    c.orden,
                    c.activo,
                    COUNT(a.id) AS total_especies
                FROM categorias c
                LEFT JOIN animales a ON c.id = a.categoria_id AND a.activo = 1
                WHERE c.activo = 1
                GROUP BY c.id
                ORDER BY c.orden ASC, c.nombre ASC";

        return $this->fetchAll($sql);
    }

    /**
     * Obtiene todas las categorías (activas e inactivas) para el panel administrativo
     */
    public function getTodasAdmin(): array
    {
        $sql = "SELECT 
                    c.id,
                    c.slug,
                    c.nombre,
                    c.descripcion,
                    c.icono,
                    c.orden,
                    c.activo,
                    COUNT(a.id) AS total_especies
                FROM categorias c
                LEFT JOIN animales a ON c.id = a.categoria_id
                GROUP BY c.id
                ORDER BY c.orden ASC, c.id ASC";

        return $this->fetchAll($sql);
    }

    /**
     * Obtiene una categoría por su ID
     */
    public function getPorId(int $id): array|false
    {
        $sql = "SELECT *
                FROM categorias
                WHERE id = :id
                LIMIT 1";

        return $this->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Verifica si ya existe una categoría con el mismo nombre o slug
     */
    public function existeDuplicado(string $nombre, string $slug, ?int $excluirId = null): bool
    {
        $sql = "SELECT COUNT(*)
                FROM categorias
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
     * Crea una nueva categoría zoológica
     */
    public function crear(array $datos): int
    {
        return $this->insert('categorias', $datos);
    }

    /**
     * Actualiza una categoría existente
     */
    public function actualizar(int $id, array $datos): bool
    {
        return $this->update('categorias', $datos, 'id = :id', ['id' => $id]) >= 0;
    }

    /**
     * Activa o desactiva una categoría
     */
    public function cambiarEstado(int $id, int $activo): bool
    {
        return $this->update('categorias', ['activo' => $activo], 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Cuenta cuántos animales están asociados a esta categoría
     */
    public function contarAnimalesAsociados(int $id): int
    {
        $sql = "SELECT COUNT(*)
                FROM animales
                WHERE categoria_id = :id";

        return (int)$this->fetchColumn($sql, ['id' => $id]);
    }

    /**
     * Elimina una categoría si no tiene animales asociados
     */
    public function eliminar(int $id): bool
    {
        if ($this->contarAnimalesAsociados($id) > 0) {
            return false;
        }
        return $this->delete('categorias', 'id = :id', ['id' => $id]) > 0;
    }
}
