<?php
// Entrega el CV solo a usuarios autenticados. Los archivos no son accesibles por URL directa.
require_once __DIR__ . '/../includes/init.php';
requiere_login();

$c = db_uno('SELECT cv_archivo, cv_nombre_original, cv_mime FROM candidatos WHERE id = ?', 'i', [(int)($_GET['id'] ?? 0)]);
if (!$c || !$c['cv_archivo']) { http_response_code(404); exit('Archivo no encontrado.'); }

$ruta = RUTA_CV . basename($c['cv_archivo']);
if (!is_file($ruta)) { http_response_code(404); exit('El archivo ya no existe en el servidor.'); }

$ext = pathinfo($ruta, PATHINFO_EXTENSION);
$nombre = preg_replace('/[^A-Za-z0-9._-]/', '_', pathinfo($c['cv_nombre_original'] ?: 'cv', PATHINFO_FILENAME)) . '.' . $ext;

header('Content-Type: ' . $c['cv_mime']);
header('Content-Length: ' . filesize($ruta));
header('Content-Disposition: inline; filename="' . $nombre . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($ruta);
