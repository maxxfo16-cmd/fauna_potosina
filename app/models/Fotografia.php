<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: Fotografia (Galería Fotográfica con Créditos y Licencias)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';

class Fotografia extends Model
{
    /**
     * Obtiene todas las fotografías activas asociadas a un animal específico
     */
    public function getPorAnimal(int $animalId): array
    {
        $sql = "SELECT 
                    f.id,
                    f.animal_id,
                    f.ruta_archivo,
                    f.titulo,
                    f.autor,
                    f.fuente,
                    f.licencia,
                    f.es_principal,
                    f.orden
                FROM fotografias f
                WHERE f.animal_id = :animal_id
                  AND f.activo = 1
                ORDER BY f.es_principal DESC, f.orden ASC";

        return $this->fetchAll($sql, ['animal_id' => $animalId]);
    }

    /**
     * Obtiene el listado completo de fotografías con filtro opcional por animal
     */
    public function getTodasConAnimal(?int $animalId = null): array
    {
        $sql = "SELECT 
                    f.id,
                    f.animal_id,
                    f.ruta_archivo,
                    f.titulo,
                    f.autor,
                    f.fuente,
                    f.licencia,
                    f.es_principal,
                    f.orden,
                    f.activo,
                    f.creado_en,
                    a.nombre_comun AS animal_nombre,
                    a.nombre_cientifico AS animal_cientifico
                FROM fotografias f
                INNER JOIN animales a ON f.animal_id = a.id";

        $params = [];
        if ($animalId !== null && $animalId > 0) {
            $sql .= " WHERE f.animal_id = :animal_id";
            $params['animal_id'] = $animalId;
        }

        $sql .= " ORDER BY f.es_principal DESC, f.id DESC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Obtiene una fotografía por su ID
     */
    public function getPorId(int $id): array|false
    {
        $sql = "SELECT *
                FROM fotografias
                WHERE id = :id
                LIMIT 1";

        return $this->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Registra una nueva fotografía y sincroniza si es la principal del animal
     */
    public function crear(array $datos): int
    {
        $animalId = (int)$datos['animal_id'];
        $esPrincipal = !empty($datos['es_principal']) ? 1 : 0;

        if ($esPrincipal === 1) {
            $this->query(
                "UPDATE fotografias SET es_principal = 0 WHERE animal_id = :animal_id",
                ['animal_id' => $animalId]
            );
        }

        $fotoId = $this->insert('fotografias', $datos);

        if ($esPrincipal === 1) {
            $this->update(
                'animales',
                [
                    'fotografia_principal' => $datos['ruta_archivo'],
                    'autor_fotografia'     => $datos['autor'],
                    'licencia_fotografia'  => $datos['licencia']
                ],
                'id = :id',
                ['id' => $animalId]
            );
        }

        return $fotoId;
    }

    /**
     * Marca una fotografía como la principal del animal y actualiza la tabla animales
     */
    public function marcarComoPrincipal(int $id): bool
    {
        $foto = $this->getPorId($id);
        if (!$foto) {
            return false;
        }

        $animalId = (int)$foto['animal_id'];

        $this->query(
            "UPDATE fotografias SET es_principal = 0 WHERE animal_id = :animal_id",
            ['animal_id' => $animalId]
        );

        $this->update('fotografias', ['es_principal' => 1, 'activo' => 1], 'id = :id', ['id' => $id]);

        $this->update(
            'animales',
            [
                'fotografia_principal' => $foto['ruta_archivo'],
                'autor_fotografia'     => $foto['autor'],
                'licencia_fotografia'  => $foto['licencia']
            ],
            'id = :id',
            ['id' => $animalId]
        );

        return true;
    }

    /**
     * Activa o desactiva una fotografía
     */
    public function cambiarEstado(int $id, int $activo): bool
    {
        return $this->update('fotografias', ['activo' => $activo], 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Elimina un registro fotográfico
     */
    public function eliminar(int $id): bool
    {
        return $this->delete('fotografias', 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Total de fotografías registradas en la base de datos
     */
    public function contarTotal(): int
    {
        return (int)$this->fetchColumn("SELECT COUNT(*) FROM fotografias");
    }
}
