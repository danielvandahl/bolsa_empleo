<?php
require_once __DIR__ . '/../includes/init.php';
$usuario = requiere_login();

$filtro = $_GET['estatus'] ?? '';
$validos = ['activa', 'pausada', 'cubierta'];
$sql = 'SELECT v.*, a.nombre AS area, (SELECT COUNT(*) FROM candidatos c WHERE c.vacante_id = v.id) AS postulados
        FROM vacantes v LEFT JOIN areas_experiencia a ON a.id = v.area_id';
$tipos = ''; $params = [];
if (in_array($filtro, $validos, true)) { $sql .= ' WHERE v.estatus = ?'; $tipos = 's'; $params[] = $filtro; }
$sql .= ' ORDER BY FIELD(v.estatus, \'activa\',\'pausada\',\'cubierta\'), v.fecha_publicacion DESC, v.id DESC';
$vacantes = db_todos($sql, $tipos, $params);

$etq = ['activa' => 'success', 'pausada' => 'warning', 'cubierta' => 'secondary'];
$titulo = 'Vacantes'; $activo = 'vacantes';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Vacantes</h1>
  <a class="btn btn-warning" href="<?= e(url('admin/vacante_form.php')) ?>">Nueva vacante</a>
</div>

<ul class="nav nav-pills mb-3">
  <li class="nav-item"><a class="nav-link <?= $filtro === '' ? 'active' : '' ?>" href="?">Todas</a></li>
  <?php foreach ($validos as $s): ?>
    <li class="nav-item"><a class="nav-link <?= $filtro === $s ? 'active' : '' ?>" href="?estatus=<?= e($s) ?>"><?= e(ucfirst($s)) ?>s</a></li>
  <?php endforeach; ?>
</ul>

<div class="table-responsive bg-white border rounded">
  <table class="table align-middle mb-0">
    <thead class="table-light"><tr><th>Puesto</th><th>Ubicación</th><th>Área</th><th>Publicada</th><th>Postulados</th><th>Estatus</th><th class="text-end">Acciones</th></tr></thead>
    <tbody>
    <?php foreach ($vacantes as $v): ?>
      <tr>
        <td class="fw-semibold"><?= e($v['titulo']) ?></td>
        <td><?= e($v['ubicacion']) ?></td>
        <td><?= e($v['area'] ?? '—') ?></td>
        <td><?= e(fecha_mx($v['fecha_publicacion'])) ?></td>
        <td><a href="<?= e(url('admin/candidatos.php?vacante=' . (int)$v['id'])) ?>"><?= (int)$v['postulados'] ?></a></td>
        <td><span class="badge text-bg-<?= $etq[$v['estatus']] ?>"><?= e(ucfirst($v['estatus'])) ?></span></td>
        <td class="text-end text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/vacante_form.php?id=' . (int)$v['id'])) ?>">Editar</a>
          <form method="post" action="<?= e(url('admin/vacante_accion.php')) ?>" class="d-inline">
            <?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
            <?php if ($v['estatus'] !== 'activa'): ?>
              <button name="accion" value="activar" class="btn btn-sm btn-outline-success">Activar</button>
            <?php endif; ?>
            <?php if ($v['estatus'] === 'activa'): ?>
              <button name="accion" value="pausar" class="btn btn-sm btn-outline-warning">Pausar</button>
            <?php endif; ?>
            <?php if ($v['estatus'] !== 'cubierta'): ?>
              <button name="accion" value="cubrir" class="btn btn-sm btn-outline-secondary">Marcar cubierta</button>
            <?php endif; ?>
            <button name="accion" value="eliminar" class="btn btn-sm btn-outline-danger"
                    onclick="return confirm('¿Eliminar esta vacante definitivamente? Los candidatos se conservan.');">Eliminar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; if (!$vacantes): ?><tr><td colspan="7" class="text-center text-muted py-4">No hay vacantes.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
