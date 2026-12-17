<?php
require_once __DIR__ . '/../includes/init.php';
$usuario = requiere_login();

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $actual = (string)($_POST['actual'] ?? ''); $nueva = (string)($_POST['nueva'] ?? ''); $conf = (string)($_POST['conf'] ?? '');
    $f = db_uno('SELECT clave_hash FROM usuarios WHERE id = ?', 'i', [$usuario['id']]);
    if (!password_verify($actual, $f['clave_hash'])) $errores[] = 'La contraseña actual no es correcta.';
    if (mb_strlen($nueva) < 10) $errores[] = 'La nueva contraseña debe tener al menos 10 caracteres.';
    if ($nueva !== $conf) $errores[] = 'La confirmación no coincide.';
    if ($nueva === $actual) $errores[] = 'La nueva contraseña debe ser distinta a la actual.';
    if (!$errores) {
        db_exec('UPDATE usuarios SET clave_hash = ?, debe_cambiar_clave = 0 WHERE id = ?', 'si', [password_hash($nueva, PASSWORD_DEFAULT), $usuario['id']]);
        session_regenerate_id(true);
        flash('success', 'Contraseña actualizada.');
        redirigir('admin/index.php');
    }
}

$titulo = 'Mi contraseña'; $activo = 'password';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="row"><div class="col-md-6 col-lg-4">
  <h1 class="h3">Cambiar contraseña</h1>
  <?php if ($usuario['debe_cambiar_clave']): ?><div class="alert alert-warning">Por seguridad, debes cambiar tu contraseña antes de continuar.</div><?php endif; ?>
  <?php foreach ($errores as $m): ?><div class="alert alert-danger py-2"><?= e($m) ?></div><?php endforeach; ?>
  <form method="post" class="card card-body">
    <?= csrf_campo() ?>
    <div class="mb-3"><label class="form-label" for="actual">Contraseña actual</label>
      <input type="password" class="form-control" id="actual" name="actual" autocomplete="current-password" required></div>
    <div class="mb-3"><label class="form-label" for="nueva">Nueva contraseña</label>
      <input type="password" class="form-control" id="nueva" name="nueva" minlength="10" autocomplete="new-password" required>
      <div class="form-text">Mínimo 10 caracteres.</div></div>
    <div class="mb-3"><label class="form-label" for="conf">Confirmar nueva contraseña</label>
      <input type="password" class="form-control" id="conf" name="conf" minlength="10" autocomplete="new-password" required></div>
    <button class="btn btn-primary">Guardar</button>
  </form>
</div></div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
