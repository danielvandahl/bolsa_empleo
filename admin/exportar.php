<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/candidatos_filtros.php';
requiere_login();

[$where, $tipos, $params] = filtros_candidatos();
$filas = db_todos('SELECT c.id, c.nombre_completo, c.telefono, c.codigo_postal, c.rfc, g.nombre AS grado, a.nombre AS area,
                          v.titulo AS vacante, IF(c.cv_archivo IS NULL, \'No\', \'Sí\') AS cv, c.estatus, c.creado_en'
    . CANDIDATOS_FROM . $where . ' ORDER BY c.id DESC', $tipos, $params);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="banco_talento_' . date('Ymd_His') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // BOM para que Excel lea acentos
fputcsv($out, ['ID', 'Nombre', 'Teléfono', 'C.P.', 'RFC', 'Escolaridad', 'Área', 'Vacante', 'CV', 'Seguimiento', 'Registro']);
foreach ($filas as $f) {
    // Evita inyección de fórmulas en Excel
    $f = array_map(fn($v) => (is_string($v) && $v !== '' && strpbrk($v[0], '=+-@') !== false) ? "'" . $v : $v, $f);
    fputcsv($out, $f);
}
fclose($out);
