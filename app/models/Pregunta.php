<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: Pregunta (Banco de Reactivos y Opciones para Desafíos)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';

class Pregunta extends Model
{
    /**
     * Obtiene preguntas aleatorias según modalidad y dificultad sin repeticiones
     */
    public function getAleatoriasPorModalidad(string $modalidad, string $dificultad = 'explorador', int $limite = 10): array
    {
        $limiteSeguro = max(1, min(50, $limite));

        $sql = "SELECT 
                    p.id,
                    p.animal_id,
                    p.modalidad,
                    p.nivel_dificultad,
                    p.enunciado,
                    p.imagen_apoyo,
                    p.explicacion_educativa,
                    a.nombre_comun AS animal_nombre,
                    a.nombre_cientifico AS animal_cientifico,
                    a.fotografia_principal AS animal_foto
                FROM preguntas p
                LEFT JOIN animales a ON p.animal_id = a.id
                WHERE p.modalidad = :modalidad
                  AND p.nivel_dificultad = :dificultad
                  AND p.activo = 1
                ORDER BY RAND()
                LIMIT {$limiteSeguro}";

        $preguntas = $this->fetchAll($sql, [
            'modalidad'  => $modalidad,
            'dificultad' => $dificultad
        ]);

        return $this->cargarOpcionesPreguntas($preguntas);
    }

    /**
     * Obtiene preguntas aleatorias combinadas para el Juego 5 (Desafío Final)
     * Combina reactivos verificados de las modalidades de opción múltiple e identificación
     */
    public function getAleatoriasDesafioFinal(string $dificultad = 'explorador', int $limite = 10): array
    {
        $limiteSeguro = max(1, min(50, $limite));

        $sql = "SELECT 
                    p.id,
                    p.animal_id,
                    p.modalidad,
                    p.nivel_dificultad,
                    p.enunciado,
                    p.imagen_apoyo,
                    p.explicacion_educativa,
                    a.nombre_comun AS animal_nombre,
                    a.nombre_cientifico AS animal_cientifico,
                    a.fotografia_principal AS animal_foto
                FROM preguntas p
                LEFT JOIN animales a ON p.animal_id = a.id
                WHERE p.nivel_dificultad = :dificultad
                  AND p.modalidad IN ('adivina_animal', 'que_come', 'encuentra_habitat')
                  AND p.activo = 1
                ORDER BY RAND()
                LIMIT {$limiteSeguro}";

        $preguntas = $this->fetchAll($sql, [
            'dificultad' => $dificultad
        ]);

        return $this->cargarOpcionesPreguntas($preguntas);
    }

    /**
     * Obtiene los pares únicos verificados para el Juego 4 (Relaciona las parejas)
     * Cada pareja evaluada se contabiliza como 1 reactivo según la Sección 15
     */
    public function getParejasAleatorias(string $dificultad = 'explorador', int $cantidadParejas = 10): array
    {
        $preguntas = $this->getAleatoriasPorModalidad('relaciona_parejas', $dificultad, 25);

        $todosLosPares = [];
        foreach ($preguntas as $pregunta) {
            $grupos = [];
            foreach ($pregunta['opciones'] as $op) {
                $clave = $op['pareja_clave'] ?? '';
                if ($clave !== '') {
                    $grupos[$clave][] = $op;
                }
            }

            foreach ($grupos as $clave => $items) {
                if (count($items) >= 2) {
                    $todosLosPares[] = [
                        'par_id'                => $pregunta['id'] . '_' . $clave,
                        'pregunta_id'           => $pregunta['id'],
                        'enunciado_grupo'       => $pregunta['enunciado'],
                        'explicacion_educativa' => $pregunta['explicacion_educativa'],
                        'izquierda'             => $items[0]['texto'],
                        'derecha'               => $items[1]['texto'],
                        'imagen'                => $items[0]['imagen'] ?? $pregunta['imagen_apoyo']
                    ];
                }
            }
        }

        // Mezclar aleatoriamente los pares verificados y tomar el límite solicitado sin repetir
        shuffle($todosLosPares);
        return array_slice($todosLosPares, 0, $cantidadParejas);
    }

    /**
     * Carga las opciones de respuesta para un conjunto de preguntas
     */
    private function cargarOpcionesPreguntas(array $preguntas): array
    {
        foreach ($preguntas as &$pregunta) {
            $sqlOpciones = "SELECT 
                                o.id,
                                o.texto,
                                o.es_correcta,
                                o.pareja_clave,
                                o.imagen,
                                o.orden
                            FROM opciones_respuesta o
                            WHERE o.pregunta_id = :pregunta_id
                            ORDER BY o.orden ASC";

            $pregunta['opciones'] = $this->fetchAll($sqlOpciones, [
                'pregunta_id' => $pregunta['id']
            ]);
        }

        return $preguntas;
    }

    /**
     * Cuenta cuántos reactivos activos existen por modalidad y nivel para informar en la interfaz
     */
    public function getDisponibilidadReactivos(): array
    {
        $sql = "SELECT 
                    modalidad,
                    nivel_dificultad,
                    COUNT(*) AS total_preguntas
                FROM preguntas
                WHERE activo = 1
                GROUP BY modalidad, nivel_dificultad";

        $filas = $this->fetchAll($sql);
        $matriz = [
            'adivina_animal'    => ['explorador' => 0, 'experto' => 0],
            'que_come'          => ['explorador' => 0, 'experto' => 0],
            'encuentra_habitat' => ['explorador' => 0, 'experto' => 0],
            'relaciona_parejas' => ['explorador' => 0, 'experto' => 0],
            'desafio_final'     => ['explorador' => 0, 'experto' => 0],
        ];

        foreach ($filas as $f) {
            $mod = $f['modalidad'];
            $niv = $f['nivel_dificultad'];
            $cant = (int)$f['total_preguntas'];

            if (isset($matriz[$mod][$niv])) {
                $matriz[$mod][$niv] = $cant;
            }
            if (in_array($mod, ['adivina_animal', 'que_come', 'encuentra_habitat'], true)) {
                $matriz['desafio_final'][$niv] += $cant;
            }
        }

        // Para relaciona_parejas, contar el número real de parejas disponibles (cada pareja es 1 reactivo)
        $sqlPares = "SELECT 
                         p.nivel_dificultad,
                         COUNT(DISTINCT CONCAT(o.pregunta_id, '_', o.pareja_clave)) AS total_parejas
                     FROM preguntas p
                     INNER JOIN opciones_respuesta o ON p.id = o.pregunta_id
                     WHERE p.modalidad = 'relaciona_parejas'
                       AND p.activo = 1
                       AND o.pareja_clave IS NOT NULL
                     GROUP BY p.nivel_dificultad";

        $filasPares = $this->fetchAll($sqlPares);
        foreach ($filasPares as $fp) {
            $niv = $fp['nivel_dificultad'];
            $matriz['relaciona_parejas'][$niv] = (int)$fp['total_parejas'];
        }

        return $matriz;
    }

    /**
     * Obtiene todas las preguntas para el panel administrativo con filtros
     */
    public function getTodasAdmin(
        string $modalidad = '',
        string $dificultad = '',
        ?int $animalId = null,
        ?int $estado = null
    ): array {
        $sql = "SELECT 
                    p.id,
                    p.animal_id,
                    p.modalidad,
                    p.nivel_dificultad,
                    p.enunciado,
                    p.imagen_apoyo,
                    p.explicacion_educativa,
                    p.activo,
                    p.actualizado_en,
                    a.nombre_comun AS animal_nombre,
                    COUNT(o.id) AS total_opciones
                FROM preguntas p
                LEFT JOIN animales a ON p.animal_id = a.id
                LEFT JOIN opciones_respuesta o ON p.id = o.pregunta_id
                WHERE 1 = 1";

        $params = [];

        if ($modalidad !== '') {
            $sql .= " AND p.modalidad = :modalidad";
            $params['modalidad'] = $modalidad;
        }

        if ($dificultad !== '') {
            $sql .= " AND p.nivel_dificultad = :dificultad";
            $params['dificultad'] = $dificultad;
        }

        if ($animalId !== null && $animalId > 0) {
            $sql .= " AND p.animal_id = :animal_id";
            $params['animal_id'] = $animalId;
        }

        if ($estado !== null && ($estado === 0 || $estado === 1)) {
            $sql .= " AND p.activo = :activo";
            $params['activo'] = $estado;
        }

        $sql .= " GROUP BY p.id ORDER BY p.id DESC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Obtiene una pregunta con todas sus opciones para edición administrativa
     */
    public function getPorIdConOpciones(int $id): array|false
    {
        $sql = "SELECT *
                FROM preguntas
                WHERE id = :id
                LIMIT 1";

        $pregunta = $this->fetchOne($sql, ['id' => $id]);
        if (!$pregunta) {
            return false;
        }

        $pregunta['opciones'] = $this->fetchAll(
            "SELECT * FROM opciones_respuesta WHERE pregunta_id = :id ORDER BY orden ASC, id ASC",
            ['id' => $id]
        );

        return $pregunta;
    }

    /**
     * Crea una pregunta junto con sus opciones de respuesta dentro de una transacción
     */
    public function crearConOpciones(array $datosPregunta, array $opciones): int
    {
        $this->db->beginTransaction();
        try {
            $preguntaId = $this->insert('preguntas', $datosPregunta);

            $orden = 1;
            foreach ($opciones as $op) {
                $this->insert('opciones_respuesta', [
                    'pregunta_id'  => $preguntaId,
                    'texto'        => $op['texto'],
                    'es_correcta'  => (int)($op['es_correcta'] ?? 0),
                    'pareja_clave' => $op['pareja_clave'] ?? null,
                    'imagen'       => $op['imagen'] ?? null,
                    'orden'        => $orden++
                ]);
            }

            $this->db->commit();
            return $preguntaId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Actualiza una pregunta y reemplaza sus opciones de respuesta en una transacción
     */
    public function actualizarConOpciones(int $id, array $datosPregunta, array $opciones): bool
    {
        $this->db->beginTransaction();
        try {
            $this->update('preguntas', $datosPregunta, 'id = :id', ['id' => $id]);
            $this->delete('opciones_respuesta', 'pregunta_id = :id', ['id' => $id]);

            $orden = 1;
            foreach ($opciones as $op) {
                $this->insert('opciones_respuesta', [
                    'pregunta_id'  => $id,
                    'texto'        => $op['texto'],
                    'es_correcta'  => (int)($op['es_correcta'] ?? 0),
                    'pareja_clave' => $op['pareja_clave'] ?? null,
                    'imagen'       => $op['imagen'] ?? null,
                    'orden'        => $orden++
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
     * Cambia el estado activo/inactivo de una pregunta
     */
    public function cambiarEstado(int $id, int $activo): bool
    {
        return $this->update('preguntas', ['activo' => $activo], 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Elimina una pregunta (sus opciones se eliminan en cascada)
     */
    public function eliminar(int $id): bool
    {
        return $this->delete('preguntas', 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Obtiene las métricas de preguntas para el Resumen General del Administrador (Sección 17.A)
     */
    public function getEstadisticasResumen(): array
    {
        $total = (int)$this->fetchColumn("SELECT COUNT(*) FROM preguntas");
        $activas = (int)$this->fetchColumn("SELECT COUNT(*) FROM preguntas WHERE activo = 1");
        $inactivas = $total - $activas;
        $explorador = (int)$this->fetchColumn("SELECT COUNT(*) FROM preguntas WHERE nivel_dificultad = 'explorador'");
        $experto = (int)$this->fetchColumn("SELECT COUNT(*) FROM preguntas WHERE nivel_dificultad = 'experto'");

        return [
            'total'      => $total,
            'activas'    => $activas,
            'inactivas'  => $inactivas,
            'explorador' => $explorador,
            'experto'    => $experto
        ];
    }
}
