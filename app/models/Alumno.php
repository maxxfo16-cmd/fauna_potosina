<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: Alumno (Registro por código de clase, puntos, progreso y calificaciones)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';

class Alumno extends Model
{
    /**
     * Registra un alumno en la clase o recupera su registro existente si ya había ingresado
     */
    public function ingresarEnClase(int $claseId, string $nombre, string $apellidos): array
    {
        $nombreLimpio = mb_convert_case(trim($nombre), MB_CASE_TITLE, 'UTF-8');
        $apellidosLimpio = mb_convert_case(trim($apellidos), MB_CASE_TITLE, 'UTF-8');

        $sqlBuscar = "SELECT * FROM alumnos
                      WHERE clase_id = :clase_id
                        AND LOWER(nombre) = LOWER(:nombre)
                        AND LOWER(apellidos) = LOWER(:apellidos)
                      LIMIT 1";

        $existente = $this->fetchOne($sqlBuscar, [
            'clase_id'  => $claseId,
            'nombre'    => $nombreLimpio,
            'apellidos' => $apellidosLimpio
        ]);

        if ($existente) {
            $this->query("UPDATE alumnos SET ultimo_acceso = NOW() WHERE id = :id", ['id' => $existente['id']]);
            return $this->getConDetalleClase((int)$existente['id']);
        }

        $nuevoId = $this->insert('alumnos', [
            'clase_id'               => $claseId,
            'nombre'                 => $nombreLimpio,
            'apellidos'              => $apellidosLimpio,
            'puntos_totales'         => 0,
            'partidas_jugadas'       => 0,
            'animales_vistos'        => 0,
            'aprobado_desafio_final' => 0,
            'ultimo_acceso'          => date('Y-m-d H:i:s')
        ]);

        return $this->getConDetalleClase($nuevoId);
    }

    /**
     * Obtiene los datos completos del alumno junto con la información de su clase y docente
     */
    public function getConDetalleClase(int $alumnoId): ?array
    {
        $sql = "SELECT 
                    a.*,
                    c.codigo_clase,
                    c.nombre_clase,
                    c.grado_grupo,
                    d.nombre_completo AS docente_nombre,
                    d.escuela AS docente_escuela
                FROM alumnos a
                INNER JOIN clases c ON a.clase_id = c.id
                INNER JOIN docentes d ON c.docente_id = d.id
                WHERE a.id = :id
                LIMIT 1";

        return $this->fetchOne($sql, ['id' => $alumnoId]);
    }

    /**
     * Obtiene todos los alumnos inscritos en una clase con sus puntos, progreso y calificación final
     */
    public function getPorClase(int $claseId): array
    {
        $sql = "SELECT 
                    a.*,
                    (SELECT COUNT(*) FROM progreso_partidas p
                     WHERE p.alumno_id = a.id AND p.es_evaluacion_final = 1) AS intentos_desafio_final
                FROM alumnos a
                WHERE a.clase_id = :clase_id
                ORDER BY a.puntos_totales DESC, a.apellidos ASC, a.nombre ASC";

        return $this->fetchAll($sql, ['clase_id' => $claseId]);
    }

    /**
     * Registra que el alumno visitó la ficha de un animal y actualiza su contador real en BD
     */
    public function registrarAnimalVisto(int $alumnoId, int $animalId): int
    {
        $this->query(
            "INSERT IGNORE INTO alumnos_animales_vistos (alumno_id, animal_id) VALUES (:alumno_id, :animal_id)",
            ['alumno_id' => $alumnoId, 'animal_id' => $animalId]
        );

        $totalVistos = (int)$this->fetchColumn(
            "SELECT COUNT(*) FROM alumnos_animales_vistos WHERE alumno_id = :alumno_id",
            ['alumno_id' => $alumnoId]
        );

        $this->update(
            'alumnos',
            ['animales_vistos' => $totalVistos, 'ultimo_acceso' => date('Y-m-d H:i:s')],
            'id = :id',
            ['id' => $alumnoId]
        );

        return $totalVistos;
    }

    /**
     * Devuelve el arreglo de IDs de animales que el alumno ya ha explorado
     */
    public function getIdsAnimalesVistos(int $alumnoId): array
    {
        $filas = $this->fetchAll(
            "SELECT animal_id FROM alumnos_animales_vistos WHERE alumno_id = :alumno_id",
            ['alumno_id' => $alumnoId]
        );
        return array_map(fn($r) => (int)$r['animal_id'], $filas);
    }

    /**
     * Registra una partida completada por el alumno, suma puntos y evalúa la calificación
     * aprobatoria (>= 80% / 8.0) cuando se trata del Desafío Final en Nivel Experto
     */
    public function registrarPartida(int $alumnoId, int $claseId, array $datos): array
    {
        $modalidad = $datos['modalidad'] ?? 'adivina_animal';
        $nombreModalidad = $datos['nombre_modalidad'] ?? 'Desafío';
        $nivel = ($datos['nivel'] ?? 'explorador') === 'experto' ? 'experto' : 'explorador';
        $totalReactivos = max(1, (int)($datos['total_reactivos'] ?? 10));
        $aciertos1 = max(0, (int)($datos['aciertos_primer_intento'] ?? 0));
        $reintentos = max(0, (int)($datos['reintentos'] ?? 0));
        $puntos = max(0, (int)($datos['puntos'] ?? 0));
        $porcentaje = min(100, max(0, (int)round(($aciertos1 / $totalReactivos) * 100)));
        $estrellas = max(1, min(3, (int)($datos['estrellas'] ?? 1)));

        // Calcular calificación en escala 0 a 10 (con 1 decimal)
        $calificacionBase10 = round($porcentaje / 10, 1);

        // Verificar si corresponde a la Evaluación Calificada: Desafío Final en Nivel Experto
        $esEvaluacionFinal = ($modalidad === 'desafio_final' && $nivel === 'experto') ? 1 : 0;
        $aprobado = null;
        if ($esEvaluacionFinal === 1) {
            // Calificación mínima aprobatoria: 80% (8.0 / 10)
            $aprobado = ($porcentaje >= 80) ? 1 : 0;
        }

        $this->beginTransaction();
        try {
            $partidaId = $this->insert('progreso_partidas', [
                'alumno_id'               => $alumnoId,
                'clase_id'                => $claseId,
                'modalidad'               => $modalidad,
                'nombre_modalidad'        => $nombreModalidad,
                'nivel_dificultad'        => $nivel,
                'total_reactivos'         => $totalReactivos,
                'aciertos_primer_intento' => $aciertos1,
                'reintentos'              => $reintentos,
                'puntos_obtenidos'        => $puntos,
                'porcentaje'              => $porcentaje,
                'calificacion_base10'     => $calificacionBase10,
                'es_evaluacion_final'     => $esEvaluacionFinal,
                'aprobado'                => $aprobado,
                'estrellas'               => $estrellas
            ]);

            // Actualizar acumulados del alumno
            $alumnoActual = $this->fetchOne("SELECT * FROM alumnos WHERE id = :id LIMIT 1", ['id' => $alumnoId]);
            $nuevosPuntos = (int)($alumnoActual['puntos_totales'] ?? 0) + $puntos;
            $nuevasPartidas = (int)($alumnoActual['partidas_jugadas'] ?? 0) + 1;

            $camposActualizar = [
                'puntos_totales'   => $nuevosPuntos,
                'partidas_jugadas' => $nuevasPartidas,
                'ultimo_acceso'    => date('Y-m-d H:i:s')
            ];

            if ($esEvaluacionFinal === 1) {
                $mejorPorcentajePrevio = $alumnoActual['mejor_porcentaje_final'] !== null
                    ? (int)$alumnoActual['mejor_porcentaje_final']
                    : -1;

                if ($porcentaje >= $mejorPorcentajePrevio) {
                    $camposActualizar['mejor_porcentaje_final'] = $porcentaje;
                    $camposActualizar['mejor_calificacion_final'] = $calificacionBase10;
                }
                if ($porcentaje >= 80 || (int)($alumnoActual['aprobado_desafio_final'] ?? 0) === 1) {
                    $camposActualizar['aprobado_desafio_final'] = 1;
                }
            }

            $this->update('alumnos', $camposActualizar, 'id = :id', ['id' => $alumnoId]);
            $this->commit();

            $alumnoActualizado = $this->getConDetalleClase($alumnoId);

            return [
                'partida_id'          => $partidaId,
                'es_evaluacion_final' => (bool)$esEvaluacionFinal,
                'porcentaje'          => $porcentaje,
                'calificacion_base10' => $calificacionBase10,
                'aprobado'            => $aprobado === 1,
                'minimo_aprobatorio'  => 80,
                'alumno'              => $alumnoActualizado
            ];
        } catch (Throwable $e) {
            $this->rollBack();
            throw $e;
        }
    }

    /**
     * Obtiene el historial de partidas de un alumno desde la base de datos
     */
    public function getHistorialPartidas(int $alumnoId, int $limite = 40): array
    {
        $sql = "SELECT *
                FROM progreso_partidas
                WHERE alumno_id = :alumno_id
                ORDER BY fecha_partida DESC, id DESC
                LIMIT {$limite}";

        return $this->fetchAll($sql, ['alumno_id' => $alumnoId]);
    }
}
