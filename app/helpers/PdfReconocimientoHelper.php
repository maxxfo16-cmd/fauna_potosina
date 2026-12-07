<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Helper Generador de Reconocimiento / Diploma en PDF (Formato A4 Horizontal)
 * Construye un documento PDF 1.4 válido sin dependencias externas.
 * ====================================================================
 */

class PdfReconocimientoHelper
{
    /**
     * Convierte texto UTF-8 a WinAnsi (Windows-1252) y escapa paréntesis/barras para PDF
     */
    private static function pdfText(string $text): string
    {
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        if ($converted === false) {
            $converted = preg_replace('/[^\x20-\x7E]/', '', $text);
        }
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $converted);
    }

    /**
     * Calcula aproximadamente el ancho en puntos de un texto en Helvetica para centrarlo
     */
    private static function estimateWidth(string $text, float $fontSize, bool $bold = false): float
    {
        $len = mb_strlen($text, 'UTF-8');
        $factor = $bold ? 0.53 : 0.48;
        return $len * $fontSize * $factor;
    }

    /**
     * Genera la instrucción PDF de texto centrado en la página A4 Horizontal (841.89 pt de ancho)
     */
    private static function centeredText(string $text, float $y, string $fontRef, float $size, string $rgbColor = '0.13 0.13 0.13', bool $bold = false): string
    {
        $pageWidth = 841.89;
        $estW = self::estimateWidth($text, $size, $bold);
        $x = max(55.0, ($pageWidth - $estW) / 2.0);
        $escaped = self::pdfText($text);
        return "BT\n/{$fontRef} {$size} Tf\n{$rgbColor} rg\n1 0 0 1 {$x} {$y} Tm\n({$escaped}) Tj\nET\n";
    }

    /**
     * Genera la instrucción PDF de texto alineado a X fijo
     */
    private static function textAt(string $text, float $x, float $y, string $fontRef, float $size, string $rgbColor = '0.13 0.13 0.13'): string
    {
        $escaped = self::pdfText($text);
        return "BT\n/{$fontRef} {$size} Tf\n{$rgbColor} rg\n1 0 0 1 {$x} {$y} Tm\n({$escaped}) Tj\nET\n";
    }

    /**
     * Envía el reconocimiento en PDF como descarga directa al navegador
     */
    public static function descargarDiploma(array $datos): void
    {
        $nombreAlumno = trim((string)($datos['nombre_completo'] ?? 'Explorador(a)'));
        $calif10 = number_format((float)($datos['mejor_calificacion_final'] ?? 8.0), 1);
        $porcentaje = (int)($datos['mejor_porcentaje_final'] ?? 80);
        $puntos = (int)($datos['puntos_totales'] ?? 0);
        $animalesVistos = (int)($datos['animales_vistos'] ?? 0);
        $nombreClase = trim((string)($datos['nombre_clase'] ?? 'Fauna Potosina'));
        $gradoGrupo = trim((string)($datos['grado_grupo'] ?? 'Educación Primaria'));
        $codigoClase = trim((string)($datos['codigo_clase'] ?? 'SLP'));
        $docenteNombre = trim((string)($datos['docente_nombre'] ?? 'Docente Titular'));
        $escuela = trim((string)($datos['docente_escuela'] ?? 'San Luis Potosí, México'));
        $alumnoId = (int)($datos['id'] ?? 1);

        $meses = [
            1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
            5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
            9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
        ];
        $ts = !empty($datos['ultimo_acceso']) ? strtotime($datos['ultimo_acceso']) : time();
        $fechaTexto = date('d', $ts) . ' de ' . $meses[(int)date('n', $ts)] . ' de ' . date('Y', $ts);
        $folio = sprintf('SLP-%s-%04d', preg_replace('/[^A-Z0-9]/', '', strtoupper($codigoClase)), $alumnoId);

        // Contenido gráfico del PDF (A4 Landscape: 841.89 x 595.28 pt)
        $stream = '';

        // Fondo crema muy suave
        $stream .= "0.992 0.988 0.965 rg\n0 0 841.89 595.28 re\nf\n";

        // Franja superior verde bosque decorativa
        $stream .= "0.106 0.369 0.125 rg\n24 538 793.89 33 re\nf\n";

        // Marco exterior verde bosque
        $stream .= "0.106 0.369 0.125 RG\n3.5 w\n24 24 793.89 547.28 re\nS\n";

        // Marco interior dorado
        $stream .= "0.831 0.627 0.090 RG\n1.5 w\n34 34 773.89 527.28 re\nS\n";

        // Texto de franja superior
        $stream .= self::centeredText(
            'EXPLORADORES DE LA FAUNA POTOSINA  |  SAN LUIS POTOSI, MEXICO',
            549,
            'F2',
            12,
            '1 1 1',
            true
        );

        // Título principal
        $stream .= self::centeredText(
            'RECONOCIMIENTO',
            492,
            'F4',
            32,
            '0.106 0.369 0.125',
            true
        );
        $stream .= self::centeredText(
            'DE EXPLORADOR EXPERTO DE LA BIODIVERSIDAD POTOSINA',
            466,
            'F2',
            13,
            '0.745 0.510 0.040',
            true
        );

        // Línea divisoria dorada
        $stream .= "0.831 0.627 0.090 RG\n1.2 w\n180 454 m\n661.89 454 l\nS\n";

        // Texto introductorio
        $stream .= self::centeredText(
            'Se otorga el presente reconocimiento a:',
            426,
            'F3',
            14,
            '0.30 0.30 0.30',
            false
        );

        // Nombre del alumno destacado
        $stream .= self::centeredText(
            mb_strtoupper($nombreAlumno, 'UTF-8'),
            382,
            'F2',
            26,
            '0.075 0.220 0.450',
            true
        );

        // Línea bajo el nombre del alumno
        $stream .= "0.075 0.220 0.450 RG\n1 w\n160 370 m\n681.89 370 l\nS\n";

        // Cuerpo de acreditación
        $stream .= self::centeredText(
            'Por haber completado y APROBADO satisfactoriamente el Desafio Final en Nivel Experto,',
            338,
            'F1',
            13,
            '0.18 0.18 0.18',
            false
        );
        $stream .= self::centeredText(
            'demostrando su conocimiento sobre la fauna nativa, endemica y representativa de las',
            318,
            'F1',
            13,
            '0.18 0.18 0.18',
            false
        );
        $stream .= self::centeredText(
            'cuatro regiones de San Luis Potosi: Altiplano, Centro, Media y Huasteca.',
            298,
            'F1',
            13,
            '0.18 0.18 0.18',
            false
        );

        // Caja de Calificación y Méritos
        $stream .= "0.937 0.976 0.945 rg\n110 212 621.89 66 re\nf\n";
        $stream .= "0.180 0.490 0.196 RG\n1.2 w\n110 212 621.89 66 re\nS\n";

        $stream .= self::centeredText(
            "CALIFICACION OBTENIDA: {$calif10} / 10  ({$porcentaje}%)  -  ESTATUS: APROBADO (Minimo 80%)",
            252,
            'F2',
            13,
            '0.106 0.369 0.125',
            true
        );
        $stream .= self::centeredText(
            "Puntos acumulados: {$puntos} pts   |   Especies exploradas: {$animalesVistos}   |   Clase: {$nombreClase} ({$codigoClase})",
            227,
            'F1',
            11,
            '0.22 0.22 0.22',
            false
        );

        // Sello dorado en la esquina inferior derecha
        $cx = 720.0;
        $cy = 122.0;
        $r = 42.0;
        $k = 0.55228475 * $r;
        $stream .= "0.988 0.949 0.800 rg\n"
            . ($cx + $r) . " {$cy} m\n"
            . ($cx + $r) . " " . ($cy + $k) . " " . ($cx + $k) . " " . ($cy + $r) . " {$cx} " . ($cy + $r) . " c\n"
            . ($cx - $k) . " " . ($cy + $r) . " " . ($cx - $r) . " " . ($cy + $k) . " " . ($cx - $r) . " {$cy} c\n"
            . ($cx - $r) . " " . ($cy - $k) . " " . ($cx - $k) . " " . ($cy - $r) . " {$cx} " . ($cy - $r) . " c\n"
            . ($cx + $k) . " " . ($cy - $r) . " " . ($cx + $r) . " " . ($cy - $k) . " " . ($cx + $r) . " {$cy} c\nB\n";

        $stream .= "0.831 0.627 0.090 RG\n2 w\n"
            . ($cx + $r) . " {$cy} m\n"
            . ($cx + $r) . " " . ($cy + $k) . " " . ($cx + $k) . " " . ($cy + $r) . " {$cx} " . ($cy + $r) . " c\n"
            . ($cx - $k) . " " . ($cy + $r) . " " . ($cx - $r) . " " . ($cy + $k) . " " . ($cx - $r) . " {$cy} c\n"
            . ($cx - $r) . " " . ($cy - $k) . " " . ($cx - $k) . " " . ($cy - $r) . " {$cx} " . ($cy - $r) . " c\n"
            . ($cx + $k) . " " . ($cy - $r) . " " . ($cx + $r) . " " . ($cy - $k) . " " . ($cx + $r) . " {$cy} c\nS\n";

        $stream .= self::textAt('ACREDITADO', 691, 130, 'F2', 9, '0.65 0.42 0.02');
        $stream .= self::textAt("{$porcentaje}%", 706, 114, 'F2', 14, '0.106 0.369 0.125');
        $stream .= self::textAt('NIVEL EXPERTO', 687, 100, 'F2', 8.5, '0.35 0.35 0.35');

        // Firma del docente y datos de emisión
        $stream .= "0.35 0.35 0.35 RG\n1 w\n260 120 m\n580 120 l\nS\n";
        $stream .= self::centeredText($docenteNombre, 102, 'F2', 12, '0.15 0.15 0.15', true);
        $stream .= self::centeredText("Docente  |  {$gradoGrupo}" . ($escuela !== '' ? "  |  {$escuela}" : ''), 86, 'F1', 10, '0.35 0.35 0.35', false);

        // Pie de página con fecha y folio
        $stream .= self::textAt("Expedido en San Luis Potosi el {$fechaTexto}", 60, 52, 'F1', 9.5, '0.40 0.40 0.40');
        $stream .= self::textAt("Folio: {$folio}", 660, 52, 'F2', 9.5, '0.40 0.40 0.40');

        // Ensamblaje de objetos PDF 1.4
        $objects = [];
        $objects[1] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $objects[2] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $objects[3] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 841.89 595.28] /Resources << /Font << /F1 4 0 R /F2 5 0 R /F3 6 0 R /F4 7 0 R >> >> /Contents 8 0 R >>\nendobj\n";
        $objects[4] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>\nendobj\n";
        $objects[5] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>\nendobj\n";
        $objects[6] = "6 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>\nendobj\n";
        $objects[7] = "7 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Times-Bold /Encoding /WinAnsiEncoding >>\nendobj\n";
        $objects[8] = "8 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n{$stream}endstream\nendobj\n";

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];
        foreach ($objects as $num => $obj) {
            $offsets[$num] = strlen($pdf);
            $pdf .= $obj;
        }

        $xrefPos = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        $slugNombre = SecurityHelper::slugify($nombreAlumno);
        $filename = "Reconocimiento_Fauna_Potosina_{$slugNombre}.pdf";

        if (ob_get_length()) {
            ob_end_clean();
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        header('Cache-Control: private, max-age=0, must-revalidate');
        echo $pdf;
        exit;
    }
}
