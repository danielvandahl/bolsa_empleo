<?php
// Variables esperadas: $titulo (string), $activo (string, opcional)
$titulo = $titulo ?? SITIO_NOMBRE;
$activo = $activo ?? '';
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> · <?= e(SITIO_NOMBRE) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-md border-bottom">
  <div class="container">
    <a class="navbar-brand" href="<?= e(url('index.php')) ?>"><?= e(SITIO_NOMBRE) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link <?= $activo === 'vacantes' ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>">Vacantes</a></li>
        <li class="nav-item"><a class="nav-link <?= $activo === 'registro' ? 'active' : '' ?>" href="<?= e(url('registro.php')) ?>">Regístrate</a></li>
        <li class="nav-item"><a class="nav-link <?= $activo === 'aviso' ? 'active' : '' ?>" href="<?= e(url('aviso-privacidad.php')) ?>">Aviso de privacidad</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="flex-grow-1">
