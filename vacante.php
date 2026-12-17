<?php
require_once __DIR__ . '/includes/init.php';

$id = (int)($_GET['id'] ?? 0);
$v = db_uno("SELECT v.*, a.nombre AS area FROM vacantes v
             LEFT JOIN areas_experiencia a ON a.id = v.area_id
             WHERE v.id = ? AND v.estatus = 'activa'", 'i', [$id]);

if (!$v) {
    http_response_code(404);
    $titulo = 'Vacante no disponible';
    require __DIR__ . '/includes/header.php';
    echo '<div class="container mt-5"><div class="card card-body text-center py-5"><h1 class="h3">Esta vacante ya no está disponible</h1>'
       . '<p class="text-muted">Pudo haber sido cubierta o retirada.</p>'
       . '<a class="btn btn-primary" href="' . e(url('index.php')) . '">Ver vacantes activas</a></div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$titulo = $v['titulo']; $activo = 'vacantes';
require __DIR__ . '/includes/header.php';
?>
<div class="container mt-4"><div class="row justify-content-center"><div class="col-lg-8">
  <nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Vacantes</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($v['titulo']) ?></li>
  </ol></nav>

  <h1 class="h2"><?= e($v['titulo']) ?></h1>
  <p class="text-muted"><?= e($v['ubicacion']) ?> · Publicada el <?= e(fecha_mx($v['fecha_publicacion'])) ?>
    <?php if ($v['area']): ?> · <span class="badge text-bg-secondary"><?= e($v['area']) ?></span><?php endif; ?></p>

  <div class="d-grid gap-3 my-4">
    <section class="card card-body"><h2 class="h5">Principales actividades</h2><?= lista_lineas($v['actividades']) ?></section>
    <section class="card card-body"><h2 class="h5">Requisitos</h2><?= lista_lineas($v['requisitos']) ?></section>
    <?php if (trim((string)$v['beneficios']) !== ''): ?>
      <section class="card card-body"><h2 class="h5">Beneficios</h2><?= lista_lineas($v['beneficios']) ?></section>
    <?php endif; ?>
  </div>
  <a class="btn btn-warning btn-lg" href="<?= e(url('registro.php?vacante=' . (int)$v['id'])) ?>">Postularme a esta vacante</a>
</div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
