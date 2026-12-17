<?php
require_once __DIR__ . '/../includes/init.php';
$usuario = requiere_login();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$v = ['titulo' => '', 'ubicacion' => '', 'area_id' => '', 'actividades' => '', 'requisitos' => '', 'beneficios' => '',
      'estatus' => 'activa', 'fecha_publicacion' => date('Y-m-d')];
if ($id) {
    $fila = db_uno('SELECT * FROM vacantes WHERE id = ?', 'i', [$id]);
    if (!$fila) { flash('danger', 'La vacante no existe.'); redirigir('admin/vacantes.php'); }
    $v = array_merge($v, $fila);
}

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    foreach (['titulo', 'ubicacion', 'actividades', 'requisitos', 'beneficios'] as $c) $v[$c] = trim((string)($_POST[$c] ?? ''));
    $v['area_id'] = (int)($_POST['area_id'] ?? 0) ?: null;
    $v['estatus'] = in_array($_POST['estatus'] ?? '', ['activa', 'pausada', 'cubierta'], true) ? $_POST['estatus'] : 'activa';
    $fp = $_POST['fecha_publicacion'] ?? '';
    $d = DateTime::createFromFormat('Y-m-d', $fp);
    $v['fecha_publicacion'] = ($d && $d->format('Y-m-d') === $fp) ? $fp : date('Y-m-d');

    if ($v['titulo'] === '' || mb_strlen($v['titulo']) > 150) $errores[] = 'El nombre del puesto es obligatorio (máx. 150 caracteres).';
    if ($v['ubicacion'] === '' || mb_strlen($v['ubicacion']) > 150) $errores[] = 'La ubicación es obligatoria (máx. 150 caracteres).';
    if ($v['actividades'] === '') $errores[] = 'Captura las principales actividades.';
    if ($v['requisitos'] === '') $errores[] = 'Captura los requisitos.';

    if (!$errores) {
        if ($id) {
            db_exec('UPDATE vacantes SET titulo=?, ubicacion=?, area_id=?, actividades=?, requisitos=?, beneficios=?, estatus=?, fecha_publicacion=? WHERE id=?',
                    'ssisssssi', [$v['titulo'], $v['ubicacion'], $v['area_id'], $v['actividades'], $v['requisitos'], $v['beneficios'], $v['estatus'], $v['fecha_publicacion'], $id]);
            flash('success', 'Vacante actualizada.');
        } else {
            db_exec('INSERT INTO vacantes (titulo, ubicacion, area_id, actividades, requisitos, beneficios, estatus, fecha_publicacion, creado_por) VALUES (?,?,?,?,?,?,?,?,?)',
                    'ssisssssi', [$v['titulo'], $v['ubicacion'], $v['area_id'], $v['actividades'], $v['requisitos'], $v['beneficios'], $v['estatus'], $v['fecha_publicacion'], $usuario['id']]);
            flash('success', 'Vacante publicada.');
        }
        redirigir('admin/vacantes.php');
    }
}

$areas = catalogo_areas();
$titulo = $id ? 'Editar vacante' : 'Nueva vacante'; $activo = 'vacantes';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="row"><div class="col-lg-9">
  <h1 class="h3 mb-3"><?= e($titulo) ?></h1>
  <?php foreach ($errores as $m): ?><div class="alert alert-danger py-2"><?= e($m) ?></div><?php endforeach; ?>
  <form method="post" class="card card-body">
    <?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int)$id ?>">
    <div class="row g-3">
      <div class="col-md-8"><label class="form-label" for="titulo">Nombre del puesto</label>
        <input class="form-control" id="titulo" name="titulo" maxlength="150" required value="<?= e($v['titulo']) ?>"></div>
      <div class="col-md-4"><label class="form-label" for="fecha_publicacion">Fecha de publicación</label>
        <input type="date" class="form-control" id="fecha_publicacion" name="fecha_publicacion" value="<?= e($v['fecha_publicacion']) ?>"></div>
      <div class="col-md-6"><label class="form-label" for="ubicacion">Ubicación</label>
        <input class="form-control" id="ubicacion" name="ubicacion" maxlength="150" required value="<?= e($v['ubicacion']) ?>"></div>
      <div class="col-md-6"><label class="form-label" for="area_id">Área</label>
        <select class="form-select" id="area_id" name="area_id"><option value="">Sin área</option>
          <?php foreach ($areas as $a): ?><option value="<?= (int)$a['id'] ?>" <?= (int)$v['area_id'] === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['nombre']) ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-12"><label class="form-label" for="actividades">Principales actividades</label>
        <textarea class="form-control" id="actividades" name="actividades" rows="5" required><?= e($v['actividades']) ?></textarea>
        <div class="form-text">Escribe un punto por renglón; se mostrarán como lista.</div></div>
      <div class="col-12"><label class="form-label" for="requisitos">Requisitos</label>
        <textarea class="form-control" id="requisitos" name="requisitos" rows="5" required><?= e($v['requisitos']) ?></textarea></div>
      <div class="col-12"><label class="form-label" for="beneficios">Beneficios <span class="fw-normal text-muted">(opcional)</span></label>
        <textarea class="form-control" id="beneficios" name="beneficios" rows="4"><?= e($v['beneficios']) ?></textarea></div>
      <div class="col-md-4"><label class="form-label" for="estatus">Estatus</label>
        <select class="form-select" id="estatus" name="estatus">
          <?php foreach (['activa' => 'Activa (visible)', 'pausada' => 'Pausada (oculta)', 'cubierta' => 'Cubierta (oculta)'] as $k => $t): ?>
            <option value="<?= $k ?>" <?= $v['estatus'] === $k ? 'selected' : '' ?>><?= e($t) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary">Guardar</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('admin/vacantes.php')) ?>">Cancelar</a>
      </div>
    </div>
  </form>
</div></div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
