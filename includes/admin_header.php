<?php
// Variables esperadas: $titulo, $usuario (arreglo de requiere_login), $activo
$titulo = $titulo ?? 'Panel de RH';
$activo = $activo ?? '';
$esAdmin = ($usuario['rol'] ?? '') === 'admin';
function nav_item(string $clave, string $activo, string $ruta, string $texto): string {
    return '<li class="nav-item"><a class="nav-link' . ($clave === $activo ? ' active' : '') . '" href="'
        . e(url($ruta)) . '">' . e($texto) . '</a></li>';
}
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($titulo) ?> · Panel de RH</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid px-lg-4">
    <a class="navbar-brand" href="<?= e(url('admin/index.php')) ?>">Panel de RH</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuAdmin" aria-controls="menuAdmin" aria-expanded="false" aria-label="Abrir menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuAdmin">
      <ul class="navbar-nav me-auto">
        <?= nav_item('inicio', $activo, 'admin/index.php', 'Inicio') ?>
        <?= nav_item('vacantes', $activo, 'admin/vacantes.php', 'Vacantes') ?>
        <?= nav_item('candidatos', $activo, 'admin/candidatos.php', 'Banco de talento') ?>
        <?php if ($esAdmin) echo nav_item('usuarios', $activo, 'admin/usuarios.php', 'Usuarios'); ?>
      </ul>
      <ul class="navbar-nav align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener">Ver sitio</a></li>
        <?= nav_item('password', $activo, 'admin/password.php', 'Mi contraseña') ?>
        <li class="nav-item">
          <form method="post" action="<?= e(url('admin/logout.php')) ?>" class="d-inline">
            <?= csrf_campo() ?>
            <button class="btn btn-sm btn-outline-light">Salir (<?= e($usuario['nombre']) ?>)</button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>
<main class="container-fluid px-lg-4 py-4">
<?= flash_mostrar() ?>
