<?php
require_once __DIR__ . '/../includes/init.php';
$usuario = requiere_login();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$sqlC = 'SELECT c.*, a.nombre AS area, g.nombre AS grado, v.titulo AS vacante
         FROM candidatos c JOIN areas_experiencia a ON a.id = c.area_id JOIN grados_estudio g ON g.id = c.grado_id
         LEFT JOIN vacantes v ON v.id = c.vacante_id WHERE c.id = ?';
$c = db_uno($sqlC, 'i', [$id]);
if (!$c) { flash('danger', 'Candidato no encontrado.'); redirigir('admin/candidatos.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'guardar') {
        $est = in_array($_POST['estatus'] ?? '', ['nuevo', 'revisado', 'contactado', 'descartado'], true) ? $_POST['estatus'] : $c['estatus'];
        db_exec('UPDATE candidatos SET estatus = ?, notas_rh = ? WHERE id = ?', 'ssi', [$est, trim((string)($_POST['notas'] ?? '')), $id]);
        flash('success', 'Seguimiento guardado.');
        redirigir('admin/candidato.php?id=' . $id);
    }
    if ($accion === 'eliminar') {
        if ($c['cv_archivo']) @unlink(RUTA_CV . basename($c['cv_archivo']));
        db_exec('DELETE FROM candidatos WHERE id = ?', 'i', [$id]);
        flash('success', 'Registro y currículum eliminados (derecho de cancelación).');
        redirigir('admin/candidatos.php');
    }
}

$titulo = $c['nombre_completo']; $activo = 'candidatos';
require __DIR__ . '/../includes/admin_header.php';
$dato = fn($t, $v) => '<dt class="col-sm-4">' . e($t) . '</dt><dd class="col-sm-8">' . e($v) . '</dd>';
?>
<a href="<?= e(url('admin/candidatos.php')) ?>" class="small">&larr; Volver al banco de talento</a>
<h1 class="h3 mt-2 mb-3"><?= e($c['nombre_completo']) ?></h1>
<div class="row g-3">
  <div class="col-lg-7">
    <div class="card card-body">
      <dl class="row mb-0">
        <?= $dato('Teléfono', $c['telefono']) . $dato('Código postal', $c['codigo_postal']) . $dato('RFC', $c['rfc'])
          . $dato('Último grado de estudios', $c['grado']) . $dato('Área de experiencia', $c['area'])
          . $dato('Vacante de interés', $c['vacante'] ?? '— (registro general)')
          . $dato('Registro', fecha_mx($c['creado_en'], true))
          . $dato('Aviso de privacidad aceptado', fecha_mx($c['fecha_aceptacion'], true)) ?>
        <dt class="col-sm-4">Currículum</dt>
        <dd class="col-sm-8"><?php if ($c['cv_archivo']): ?>
          <a href="<?= e(url('admin/cv.php?id=' . $id)) ?>" target="_blank" rel="noopener"><?= e($c['cv_nombre_original'] ?: 'Ver archivo') ?></a>
          <span class="text-muted small">(<?= e(round($c['cv_tamano'] / 1024)) ?> KB)</span>
        <?php else: ?>No adjuntó<?php endif; ?></dd>
      </dl>
    </div>
  </div>
  <div class="col-lg-5">
    <form method="post" class="card card-body">
      <?= csrf_campo() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="accion" value="guardar">
      <h2 class="h5">Seguimiento de RH</h2>
      <div class="mb-3"><label class="form-label" for="estatus">Estatus</label>
        <select class="form-select" id="estatus" name="estatus">
          <?php foreach (['nuevo', 'revisado', 'contactado', 'descartado'] as $s): ?><option value="<?= $s ?>" <?= $c['estatus'] === $s ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option><?php endforeach; ?>
        </select></div>
      <div class="mb-3"><label class="form-label" for="notas">Notas internas</label>
        <textarea class="form-control" id="notas" name="notas" rows="5"><?= e($c['notas_rh']) ?></textarea></div>
      <button class="btn btn-primary">Guardar</button>
    </form>
    <form method="post" class="mt-3" onsubmit="return confirm('Se eliminará el registro y el CV de forma permanente. ¿Continuar?');">
      <?= csrf_campo() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="accion" value="eliminar">
      <button class="btn btn-outline-danger btn-sm">Eliminar registro (cancelación de datos)</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
