<?php
/**
 * Construye WHERE + parámetros para consultar el banco de talento.
 * Lo usan admin/candidatos.php y admin/exportar.php.
 */
function filtros_candidatos(): array {
    $w = []; $tipos = ''; $p = [];

    $q = trim($_GET['q'] ?? '');
    if ($q !== '') {
        $w[] = '(c.nombre_completo LIKE ? OR c.rfc LIKE ? OR c.telefono LIKE ?)';
        $like = '%' . $q . '%'; $tipos .= 'sss'; array_push($p, $like, $like, $like);
    }
    if (($a = (int)($_GET['area'] ?? 0)) > 0)   { $w[] = 'c.area_id = ?';   $tipos .= 'i'; $p[] = $a; }
    if (($g = (int)($_GET['grado'] ?? 0)) > 0)  { $w[] = 'c.grado_id = ?';  $tipos .= 'i'; $p[] = $g; }
    if (($vac = (int)($_GET['vacante'] ?? 0)) > 0) { $w[] = 'c.vacante_id = ?'; $tipos .= 'i'; $p[] = $vac; }

    $cp = preg_replace('/\D+/', '', $_GET['cp'] ?? '');
    if ($cp !== '') { $w[] = 'c.codigo_postal LIKE ?'; $tipos .= 's'; $p[] = $cp . '%'; }

    if (in_array($_GET['estatus'] ?? '', ['nuevo', 'revisado', 'contactado', 'descartado'], true)) {
        $w[] = 'c.estatus = ?'; $tipos .= 's'; $p[] = $_GET['estatus'];
    }
    if (($_GET['cv'] ?? '') === '1') $w[] = 'c.cv_archivo IS NOT NULL';

    return [$w ? ' WHERE ' . implode(' AND ', $w) : '', $tipos, $p];
}

const CANDIDATOS_FROM = ' FROM candidatos c
    JOIN areas_experiencia a ON a.id = c.area_id
    JOIN grados_estudio g ON g.id = c.grado_id
    LEFT JOIN vacantes v ON v.id = c.vacante_id';
