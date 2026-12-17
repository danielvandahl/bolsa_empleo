<?php
require_once __DIR__ . '/includes/init.php';

$q    = trim($_GET['q'] ?? '');
$area = (int)($_GET['area'] ?? 0);

$sql = "SELECT v.id, v.titulo, v.ubicacion, v.actividades, v.fecha_publicacion, a.nombre AS area
        FROM vacantes v LEFT JOIN areas_experiencia a ON a.id = v.area_id
        WHERE v.estatus = 'activa'";
$tipos = ''; $params = [];
if ($area > 0) { $sql .= ' AND v.area_id = ?'; $tipos .= 'i'; $params[] = $area; }
if ($q !== '') {
    $sql .= ' AND (v.titulo LIKE ? OR v.ubicacion LIKE ?)';
    $like = '%' . $q . '%'; $tipos .= 'ss'; array_push($params, $like, $like);
}
$sql .= ' ORDER BY v.fecha_publicacion DESC, v.id DESC';
$vacantes = db_todos($sql, $tipos, $params);
$areas = catalogo_areas();

$titulo = 'Vacantes disponibles'; $activo = 'vacantes';
require __DIR__ . '/includes/header.php';
?>
<section>
  <div class="container">
    <h1 class="display-5 fw-bold">Encuentra tu lugar en nuestro equipo</h1>
    <p class="lead">Consulta las vacantes abiertas o déjanos tu registro: formarás parte de nuestro banco de talento para futuras oportunidades.</p>
    <form class="rounded shadow p-2 row g-2 mt-3" method="get" role="search">
      <div class="col-md-5">
        <label class="visually-hidden" for="q">Buscar</label>
        <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>" placeholder="Puesto o ubicación">
      </div>
      <div class="col-md-4">
        <label class="visually-hidden" for="area">Área</label>
        <select class="form-select" id="area" name="area">
          <option value="">Todas las áreas</option>
          <?php foreach ($areas as $a): ?>
            <option value="<?= (int)$a['id'] ?>" <?= $area === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-grid"><button class="btn btn-primary">Buscar</button></div>
    </form>
  </div>
</section>

<div class="container mt-4">
  <?= flash_mostrar() ?>
  <?php if (!$vacantes): ?>
    <div class="card card-body text-center py-5">
      <h2 class="h4">No hay vacantes con esos criterios</h2>
      <p class="text-muted">Regístrate y te tomaremos en cuenta cuando se abra una oportunidad para tu perfil.</p>
      <a class="btn btn-warning" href="<?= e(url('registro.php')) ?>">Registrarme en el banco de talento</a>
    </div>
  <?php else: ?>
    <p class="text-muted"><?= count($vacantes) ?> vacante<?= count($vacantes) === 1 ? '' : 's' ?> activa<?= count($vacantes) === 1 ? '' : 's' ?></p>
    <div class="row g-3">
      <?php foreach ($vacantes as $v): ?>
        <div class="col-md-6">
          <article class="card h-100 border-start border-primary border-4">
            <div class="card-body d-flex flex-column">
              <h2 class="card-title h5"><a class="text-decoration-none" href="<?= e(url('vacante.php?id=' . (int)$v['id'])) ?>"><?= e($v['titulo']) ?></a></h2>
              <div class="card-subtitle small text-body-secondary"><?= e($v['ubicacion']) ?> · Publicada el <?= e(fecha_mx($v['fecha_publicacion'])) ?></div>
              <?php if ($v['area']): ?><div class="mt-2"><span class="badge text-bg-secondary"><?= e($v['area']) ?></span></div><?php endif; ?>
              <p class="card-text flex-grow-1 my-3"><?= e(mb_strimwidth(str_replace(["\r", "\n"], ' · ', $v['actividades']), 0, 150, '…', 'UTF-8')) ?></p>
              <div class="d-flex gap-2">
                <a class="btn btn-outline-primary btn-sm" href="<?= e(url('vacante.php?id=' . (int)$v['id'])) ?>">Ver detalle</a>
                <a class="btn btn-warning btn-sm" href="<?= e(url('registro.php?vacante=' . (int)$v['id'])) ?>">Postularme</a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
