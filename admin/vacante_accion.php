<?php
require_once __DIR__ . '/../includes/init.php';
$usuario = requiere_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirigir('admin/vacantes.php');
csrf_validar();

$id = (int)($_POST['id'] ?? 0);
$accion = $_POST['accion'] ?? '';
$mapa = ['activar' => 'activa', 'pausar' => 'pausada', 'cubrir' => 'cubierta'];

if (isset($mapa[$accion])) {
    db_exec('UPDATE vacantes SET estatus = ? WHERE id = ?', 'si', [$mapa[$accion], $id]);
    flash('success', 'Vacante actualizada: ' . $mapa[$accion] . '.');
} elseif ($accion === 'eliminar') {
    db_exec('DELETE FROM vacantes WHERE id = ?', 'i', [$id]);
    flash('success', 'Vacante eliminada.');
}
redirigir('admin/vacantes.php');
