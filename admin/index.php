<?php
require_once __DIR__ . '/../includes/init.php';
$usuario = requiere_login();

$k = db_uno("SELECT
    (SELECT COUNT(*) FROM vacantes WHERE estatus='activa') AS activas,
    (SELECT COUNT(*) FROM vacantes WHERE estatus='cubierta') AS cubiertas,
    (SELECT COUNT(*) FROM candidatos) AS candidatos,
    (SELECT COUNT(*) FROM candidatos WHERE estatus='nuevo') AS nuevos,
    (SELECT COUNT(*) FROM candidatos WHERE creado_en >= DATE_SUB(NOW(), INTERVAL 7 DAY)) AS semana");
$recientes = db_todos('SELECT c.id, c.nombre_completo, c.creado_en, c.estatus, a.nombre AS area
                       FROM candidatos c JOIN areas_experiencia a ON a.id = c.area_id
                       ORDER BY c.id DESC LIMIT 8');

$titulo = 'Inicio'; $activo = 'inicio';
require __DIR__ . '/../includes/admin_header.php';
?>
<h1 class="h3 mb-3">Resumen</h1>
<div class="row g-3 mb-4">
  <?php foreach ([['Vacantes activas', $k['activas']], ['Vacantes cubiertas', $k['cubiertas']], ['Candidatos en el banco', $k['candidatos']],
                  ['Candidatos sin revisar', $k['nuevos']], ['Registros en 7 días', $k['semana']]] as [$t, $n]): ?>
    <div class="col-6 col-lg"><div class="card card-body"><div class="display-6 fw-bold"><?= (int)$n ?></div><div class="text-muted"><?= e($t) ?></div></div></div>
  <?php endforeach; ?>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
  <a class="btn btn-warning" href="<?= e(url('admin/vacante_form.php')) ?>">Publicar nueva vacante</a>
  <a class="btn btn-outline-primary" href="<?= e(url('admin/candidatos.php?estatus=nuevo')) ?>">Revisar candidatos nuevos</a>
</div>

<h2 class="h5">Últimos registros</h2>
<div class="table-responsive bg-white border rounded">
  <table class="table align-middle mb-0">
    <thead class="table-light"><tr><th>Nombre</th><th>Área</th><th>Fecha</th><th>Estatus</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($recientes as $c): ?>
      <tr>
        <td><?= e($c['nombre_completo']) ?></td><td><?= e($c['area']) ?></td>
        <td><?= e(fecha_mx($c['creado_en'], true)) ?></td><td><?= e(ucfirst($c['estatus'])) ?></td>
        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/candidato.php?id=' . (int)$c['id'])) ?>">Ver</a></td>
      </tr>
    <?php endforeach; if (!$recientes): ?><tr><td colspan="5" class="text-muted text-center py-4">Aún no hay registros.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
