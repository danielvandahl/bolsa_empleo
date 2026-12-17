<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/candidatos_filtros.php';
$usuario = requiere_login();

[$where, $tipos, $params] = filtros_candidatos();
$total = (int)db_uno('SELECT COUNT(*) AS n' . CANDIDATOS_FROM . $where, $tipos, $params)['n'];
$pag = max(1, (int)($_GET['p'] ?? 1));
$filas = db_todos('SELECT c.id, c.nombre_completo, c.telefono, c.codigo_postal, c.rfc, c.estatus, c.cv_archivo, c.creado_en,
                          a.nombre AS area, g.nombre AS grado, v.titulo AS vacante'
    . CANDIDATOS_FROM . $where . ' ORDER BY c.id DESC LIMIT ? OFFSET ?',
    $tipos . 'ii', array_merge($params, [POR_PAGINA, ($pag - 1) * POR_PAGINA]));

$areas = catalogo_areas(); $grados = catalogo_grados();
$etq = ['nuevo' => 'primary', 'revisado' => 'info', 'contactado' => 'success', 'descartado' => 'secondary'];
$titulo = 'Banco de talento'; $activo = 'candidatos';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Banco de talento <span class="text-muted fs-6">(<?= $total ?> resultado<?= $total === 1 ? '' : 's' ?>)</span></h1>
  <a class="btn btn-outline-primary" href="<?= e(url('admin/exportar.php') . qs(['p' => null])) ?>">Exportar a CSV</a>
</div>

<form method="get" class="bg-white border rounded p-3 mb-3">
  <div class="row g-2">
    <div class="col-md-3"><label class="form-label small mb-1" for="q">Nombre, RFC o teléfono</label>
      <input class="form-control" id="q" name="q" value="<?= e($_GET['q'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label small mb-1" for="area">Área de experiencia</label>
      <select class="form-select" id="area" name="area"><option value="">Todas</option>
        <?php foreach ($areas as $a): ?><option value="<?= (int)$a['id'] ?>" <?= (int)($_GET['area'] ?? 0) === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['nombre']) ?></option><?php endforeach; ?>
      </select></div>
    <div class="col-md-3"><label class="form-label small mb-1" for="grado">Escolaridad</label>
      <select class="form-select" id="grado" name="grado"><option value="">Todas</option>
        <?php foreach ($grados as $g): ?><option value="<?= (int)$g['id'] ?>" <?= (int)($_GET['grado'] ?? 0) === (int)$g['id'] ? 'selected' : '' ?>><?= e($g['nombre']) ?></option><?php endforeach; ?>
      </select></div>
    <div class="col-md-3"><label class="form-label small mb-1" for="cp">Código postal (inicia con)</label>
      <input class="form-control" id="cp" name="cp" inputmode="numeric" maxlength="5" value="<?= e($_GET['cp'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label small mb-1" for="estatus">Seguimiento</label>
      <select class="form-select" id="estatus" name="estatus"><option value="">Todos</option>
        <?php foreach (['nuevo', 'revisado', 'contactado', 'descartado'] as $s): ?><option value="<?= $s ?>" <?= ($_GET['estatus'] ?? '') === $s ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option><?php endforeach; ?>
      </select></div>
    <div class="col-md-3 d-flex align-items-end"><div class="form-check">
      <input class="form-check-input" type="checkbox" id="cv" name="cv" value="1" <?= ($_GET['cv'] ?? '') === '1' ? 'checked' : '' ?>>
      <label class="form-check-label" for="cv">Solo con CV</label></div></div>
    <div class="col-md-6 d-flex align-items-end gap-2 justify-content-md-end">
      <button class="btn btn-primary">Filtrar</button>
      <a class="btn btn-outline-secondary" href="<?= e(url('admin/candidatos.php')) ?>">Limpiar</a>
    </div>
  </div>
</form>

<div class="table-responsive bg-white border rounded">
  <table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Nombre</th><th>Teléfono</th><th>C.P.</th><th>Escolaridad</th><th>Área</th><th>Vacante</th><th>CV</th><th>Registro</th><th>Seguimiento</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($filas as $c): ?>
      <tr>
        <td class="fw-semibold"><?= e($c['nombre_completo']) ?></td>
        <td><?= e($c['telefono']) ?></td><td><?= e($c['codigo_postal']) ?></td>
        <td><?= e($c['grado']) ?></td><td><?= e($c['area']) ?></td><td><?= e($c['vacante'] ?? '—') ?></td>
        <td><?= $c['cv_archivo'] ? '<a href="' . e(url('admin/cv.php?id=' . (int)$c['id'])) . '" target="_blank" rel="noopener">Ver</a>' : '—' ?></td>
        <td><?= e(fecha_mx($c['creado_en'])) ?></td>
        <td><span class="badge text-bg-<?= $etq[$c['estatus']] ?>"><?= e(ucfirst($c['estatus'])) ?></span></td>
        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/candidato.php?id=' . (int)$c['id'])) ?>">Detalle</a></td>
      </tr>
    <?php endforeach; if (!$filas): ?><tr><td colspan="10" class="text-center text-muted py-4">Sin resultados.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<div class="mt-3"><?= paginacion_html($total, POR_PAGINA, $pag) ?></div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
