<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: Animal (Catálogo de Especies Nativas y Operaciones CRUD N:M)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';

class Animal extends Model
{
    /**
     * Obtiene los animales activos para el catálogo escolar con filtros opcionales
     */
    public function getActivos(string $busqueda = '', ?int $categoriaId = null, ?int $regionId = null): array
    {
        $sql = "SELECT DISTINCT
                    a.id,
                    a.nombre_comun,
                    a.nombre_cientifico,
                    a.condicion_especie,
                    a.fotografia_principal,
                    a.autor_fotografia,
                    a.licencia_fotografia,
                    a.estado_conservacion,
                    c.id AS categoria_id,
                    c.nombre AS categoria,
                    c.slug AS categoria_slug,
                    c.icono AS categoria_icono,
                    t.nombre AS tipo_alimentacion,
                    (
                        SELECT GROUP_CONCAT(r.nombre ORDER BY r.orden ASC SEPARATOR ', ')
                        FROM animales_regiones ar2
                        INNER JOIN regiones r ON ar2.region_id = r.id
                        WHERE ar2.animal_id = a.id
                    ) AS regiones_nombres
                FROM animales a
                INNER JOIN categorias c ON a.categoria_id = c.id
                LEFT JOIN tipos_alimentacion t ON a.tipo_alimentacion_id = t.id
                LEFT JOIN animales_regiones ar ON a.id = ar.animal_id
                WHERE a.activo = 1
                  AND c.activo = 1";

        $params = [];

        if ($busqueda !== '') {
            $sql .= " AND (a.nombre_comun LIKE :q1 OR a.nombre_cientifico LIKE :q2)";
            $params['q1'] = '%' . $busqueda . '%';
            $params['q2'] = '%' . $busqueda . '%';
        }

        if ($categoriaId !== null && $categoriaId > 0) {
            $sql .= " AND a.categoria_id = :categoria_id";
            $params['categoria_id'] = $categoriaId;
        }

        if ($regionId !== null && $regionId > 0) {
            $sql .= " AND ar.region_id = :region_id";
            $params['region_id'] = $regionId;
        }

        $sql .= " ORDER BY a.nombre_comun ASC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Obtiene los animales que habitan una región específica con filtros opcionales
     */
    public function getPorRegion(int $regionId, string $busqueda = '', ?int $categoriaId = null): array
    {
        $sql = "SELECT 
                    a.id,
                    a.nombre_comun,
                    a.nombre_cientifico,
                    a.condicion_especie,
                    a.fotografia_principal,
                    a.estado_conservacion,
                    c.id AS categoria_id,
                    c.nombre AS categoria,
                    c.icono AS categoria_icono,
                    t.nombre AS tipo_alimentacion,
                    ar.tipo_presencia,
                    ar.notas AS notas_regionales
                FROM animales a
                INNER JOIN categorias c ON a.categoria_id = c.id
                LEFT JOIN tipos_alimentacion t ON a.tipo_alimentacion_id = t.id
                INNER JOIN animales_regiones ar ON a.id = ar.animal_id
                WHERE ar.region_id = :region_id
                  AND a.activo = 1
                  AND c.activo = 1";

        $params = ['region_id' => $regionId];

        if ($busqueda !== '') {
            $sql .= " AND (a.nombre_comun LIKE :q1 OR a.nombre_cientifico LIKE :q2)";
            $params['q1'] = '%' . $busqueda . '%';
            $params['q2'] = '%' . $busqueda . '%';
        }

        if ($categoriaId !== null && $categoriaId > 0) {
            $sql .= " AND a.categoria_id = :categoria_id";
            $params['categoria_id'] = $categoriaId;
        }

        $sql .= " ORDER BY a.nombre_comun ASC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Obtiene la ficha informativa completa de un animal activo por su ID
     */
    public function getFichaCompleta(int $id): array|false
    {
        $sql = "SELECT 
                    a.*,
                    c.nombre AS categoria_nombre,
                    c.slug AS categoria_slug,
                    c.icono AS categoria_icono,
                    t.nombre AS alimentacion_nombre,
                    t.descripcion_infantil AS alimentacion_infantil,
                    t.icono AS alimentacion_icono
                FROM animales a
                INNER JOIN categorias c ON a.categoria_id = c.id
                LEFT JOIN tipos_alimentacion t ON a.tipo_alimentacion_id = t.id
                WHERE a.id = :id
                  AND a.activo = 1
                LIMIT 1";

        $animal = $this->fetchOne($sql, ['id' => $id]);

        if (!$animal) {
            return false;
        }

        // Regiones asociadas
        $sqlRegiones = "SELECT 
                            r.id,
                            r.nombre,
                            r.slug,
                            r.color_tema,
                            ar.tipo_presencia,
                            ar.notas
                        FROM regiones r
                        INNER JOIN animales_regiones ar ON r.id = ar.region_id
                        WHERE ar.animal_id = :animal_id
                        ORDER BY r.orden ASC";
        $animal['regiones'] = $this->fetchAll($sqlRegiones, ['animal_id' => $id]);

        // Hábitats asociados
        $sqlHabitats = "SELECT 
                            h.id,
                            h.slug,
                            h.nombre,
                            h.descripcion,
                            ah.es_principal
                        FROM habitats h
                        INNER JOIN animales_habitats ah ON h.id = ah.habitat_id
                        WHERE ah.animal_id = :animal_id
                        ORDER BY ah.es_principal DESC, h.nombre ASC";
        $animal['habitats'] = $this->fetchAll($sqlHabitats, ['animal_id' => $id]);

        // Fotografías registradas en la galería
        $sqlFotos = "SELECT 
                         f.id,
                         f.ruta_archivo,
                         f.titulo,
                         f.autor,
                         f.fuente,
                         f.licencia,
                         f.es_principal
                     FROM fotografias f
                     WHERE f.animal_id = :animal_id
                       AND f.activo = 1
                     ORDER BY f.es_principal DESC, f.orden ASC";
        $animal['fotografias'] = $this->fetchAll($sqlFotos, ['animal_id' => $id]);

        return $animal;
    }

    /**
     * Obtiene el listado completo de animales para el panel administrativo con filtros
     */
    public function getTodosAdmin(
        string $busqueda = '',
        ?int $categoriaId = null,
        ?int $regionId = null,
        ?int $estado = null
    ): array {
        $sql = "SELECT DISTINCT
                    a.id,
                    a.nombre_comun,
                    a.nombre_cientifico,
                    a.condicion_especie,
                    a.fotografia_principal,
                    a.estado_conservacion,
                    a.activo,
                    a.actualizado_en,
                    c.nombre AS categoria_nombre,
                    t.nombre AS alimentacion_nombre,
                    (
                        SELECT GROUP_CONCAT(r.nombre ORDER BY r.orden ASC SEPARATOR ', ')
                        FROM animales_regiones ar2
                        INNER JOIN regiones r ON ar2.region_id = r.id
                        WHERE ar2.animal_id = a.id
                    ) AS regiones_nombres
                FROM animales a
                INNER JOIN categorias c ON a.categoria_id = c.id
                LEFT JOIN tipos_alimentacion t ON a.tipo_alimentacion_id = t.id
                LEFT JOIN animales_regiones ar ON a.id = ar.animal_id
                WHERE 1 = 1";

        $params = [];

        if ($busqueda !== '') {
            $sql .= " AND (a.nombre_comun LIKE :q1 OR a.nombre_cientifico LIKE :q2)";
            $params['q1'] = '%' . $busqueda . '%';
            $params['q2'] = '%' . $busqueda . '%';
        }

        if ($categoriaId !== null && $categoriaId > 0) {
            $sql .= " AND a.categoria_id = :categoria_id";
            $params['categoria_id'] = $categoriaId;
        }

        if ($regionId !== null && $regionId > 0) {
            $sql .= " AND ar.region_id = :region_id";
            $params['region_id'] = $regionId;
        }

        if ($estado !== null && ($estado === 0 || $estado === 1)) {
            $sql .= " AND a.activo = :activo";
            $params['activo'] = $estado;
        }

        $sql .= " ORDER BY a.id ASC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Obtiene un animal por su ID junto con sus relaciones para edición en el panel
     */
    public function getPorIdAdmin(int $id): array|false
    {
        $sql = "SELECT *
                FROM animales
                WHERE id = :id
                LIMIT 1";

        $animal = $this->fetchOne($sql, ['id' => $id]);
        if (!$animal) {
            return false;
        }

        // Regiones asignadas
        $regionesRows = $this->fetchAll(
            "SELECT region_id, tipo_presencia, notas FROM animales_regiones WHERE animal_id = :id",
            ['id' => $id]
        );
        $regionesMap = [];
        foreach ($regionesRows as $row) {
            $regionesMap[(int)$row['region_id']] = [
                'tipo_presencia' => $row['tipo_presencia'],
                'notas'          => $row['notas']
            ];
        }
        $animal['regiones_asignadas'] = $regionesMap;

        // Hábitats asignados
        $habitatsRows = $this->fetchAll(
            "SELECT habitat_id, es_principal FROM animales_habitats WHERE animal_id = :id",
            ['id' => $id]
        );
        $habitatsIds = [];
        $habitatPrincipalId = null;
        foreach ($habitatsRows as $row) {
            $hId = (int)$row['habitat_id'];
            $habitatsIds[] = $hId;
            if ((int)$row['es_principal'] === 1) {
                $habitatPrincipalId = $hId;
            }
        }
        $animal['habitats_ids'] = $habitatsIds;
        $animal['habitat_principal_id'] = $habitatPrincipalId;

        return $animal;
    }

    /**
     * Verifica si ya existe una especie con el mismo nombre científico
     */
    public function existeNombreCientifico(string $nombreCientifico, ?int $excluirId = null): bool
    {
        $sql = "SELECT COUNT(*)
                FROM animales
                WHERE nombre_cientifico = :nc";
        $params = ['nc' => $nombreCientifico];

        if ($excluirId !== null) {
            $sql .= " AND id != :excluir_id";
            $params['excluir_id'] = $excluirId;
        }

        return (int)$this->fetchColumn($sql, $params) > 0;
    }

    /**
     * Registra un nuevo animal y sus relaciones N:M con regiones y hábitats dentro de una transacción
     */
    public function crearConRelaciones(array $datosAnimal, array $regionesAsignadas, array $habitatsIds, ?int $habitatPrincipalId = null): int
    {
        $this->db->beginTransaction();
        try {
            $animalId = $this->insert('animales', $datosAnimal);

            // Insertar asignaciones regionales
            foreach ($regionesAsignadas as $regionId => $meta) {
                $this->insert('animales_regiones', [
                    'animal_id'      => $animalId,
                    'region_id'      => (int)$regionId,
                    'tipo_presencia' => $meta['tipo_presencia'] ?? 'Nativa',
                    'notas'          => $meta['notas'] ?? null
                ]);
            }

            // Insertar asociaciones con hábitats
            foreach ($habitatsIds as $hId) {
                $hIdInt = (int)$hId;
                $this->insert('animales_habitats', [
                    'animal_id'    => $animalId,
                    'habitat_id'   => $hIdInt,
                    'es_principal' => ($habitatPrincipalId === $hIdInt) ? 1 : 0
                ]);
            }

            // Crear registro en tabla fotografias para la foto principal
            $this->insert('fotografias', [
                'animal_id'    => $animalId,
                'ruta_archivo' => $datosAnimal['fotografia_principal'] ?? 'img/animales/default_animal.jpg',
                'titulo'       => $datosAnimal['nombre_comun'] . ' (' . $datosAnimal['nombre_cientifico'] . ')',
                'autor'        => $datosAnimal['autor_fotografia'] ?? 'CONABIO / Naturalista México',
                'fuente'       => $datosAnimal['fuente_informacion'] ?? 'https://www.biodiversidad.gob.mx/',
                'licencia'     => $datosAnimal['licencia_fotografia'] ?? 'CC BY 4.0',
                'es_principal' => 1,
                'orden'        => 1,
                'activo'       => 1
            ]);

            $this->db->commit();
            return $animalId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Actualiza un animal existente y sincroniza sus relaciones N:M con regiones y hábitats
     */
    public function actualizarConRelaciones(int $id, array $datosAnimal, array $regionesAsignadas, array $habitatsIds, ?int $habitatPrincipalId = null): bool
    {
        $this->db->beginTransaction();
        try {
            $this->update('animales', $datosAnimal, 'id = :id', ['id' => $id]);

            // Sincronizar regiones
            $this->delete('animales_regiones', 'animal_id = :id', ['id' => $id]);
            foreach ($regionesAsignadas as $regionId => $meta) {
                $this->insert('animales_regiones', [
                    'animal_id'      => $id,
                    'region_id'      => (int)$regionId,
                    'tipo_presencia' => $meta['tipo_presencia'] ?? 'Nativa',
                    'notas'          => $meta['notas'] ?? null
                ]);
            }

            // Sincronizar hábitats
            $this->delete('animales_habitats', 'animal_id = :id', ['id' => $id]);
            foreach ($habitatsIds as $hId) {
                $hIdInt = (int)$hId;
                $this->insert('animales_habitats', [
                    'animal_id'    => $id,
                    'habitat_id'   => $hIdInt,
                    'es_principal' => ($habitatPrincipalId === $hIdInt) ? 1 : 0
                ]);
            }

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Activa o desactiva un animal del catálogo
     */
    public function cambiarEstado(int $id, int $activo): bool
    {
        return $this->update('animales', ['activo' => $activo], 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Elimina un animal del catálogo (sus relaciones puente se eliminan por ON DELETE CASCADE)
     */
    public function eliminar(int $id): bool
    {
        return $this->delete('animales', 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Conteos estadísticos para el Resumen General del Administrador
     */
    public function getConteosResumen(): array
    {
        $total = (int)$this->fetchColumn("SELECT COUNT(*) FROM animales");
        $activos = (int)$this->fetchColumn("SELECT COUNT(*) FROM animales WHERE activo = 1");
        $inactivos = $total - $activos;
        $asignaciones = (int)$this->fetchColumn("SELECT COUNT(*) FROM animales_regiones");

        return [
            'total'        => $total,
            'activos'      => $activos,
            'inactivos'    => $inactivos,
            'asignaciones' => $asignaciones
        ];
    }
}
