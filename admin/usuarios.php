<?php
require_once __DIR__ . '/../includes/init.php';
$usuario = requiere_login(true); // solo administradores

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'crear') {
        $n = trim($_POST['nombre'] ?? ''); $c = strtolower(trim($_POST['correo'] ?? '')); $k = (string)($_POST['clave'] ?? '');
        $rol = ($_POST['rol'] ?? '') === 'admin' ? 'admin' : 'rh';
        if ($n === '' || !filter_var($c, FILTER_VALIDATE_EMAIL) || mb_strlen($k) < 10) {
            flash('danger', 'Captura nombre, un correo válido y una contraseña temporal de al menos 10 caracteres.');
        } else {
            try {
                db_exec('INSERT INTO usuarios (nombre, correo, clave_hash, rol, debe_cambiar_clave) VALUES (?,?,?,?,1)', 'ssss', [$n, $c, password_hash($k, PASSWORD_DEFAULT), $rol]);
                flash('success', 'Usuario creado. Deberá cambiar su contraseña al entrar.');
            } catch (mysqli_sql_exception $ex) {
                flash('danger', $ex->getCode() === 1062 ? 'Ese correo ya está registrado.' : 'No se pudo crear el usuario.');
            }
        }
    } elseif ($accion === 'estado' && (int)$_POST['id'] !== (int)$usuario['id']) {
        db_exec('UPDATE usuarios SET activo = 1 - activo WHERE id = ?', 'i', [(int)$_POST['id']]);
        flash('success', 'Estado actualizado.');
    } elseif ($accion === 'reset') {
        $k = (string)($_POST['clave'] ?? '');
        if (mb_strlen($k) < 10) flash('danger', 'La contraseña temporal debe tener al menos 10 caracteres.');
        else {
            db_exec('UPDATE usuarios SET clave_hash = ?, debe_cambiar_clave = 1, intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = ?', 'si', [password_hash($k, PASSWORD_DEFAULT), (int)$_POST['id']]);
            flash('success', 'Contraseña restablecida. Deberá cambiarla al entrar.');
        }
    }
    redirigir('admin/usuarios.php');
}

$usuarios = db_todos('SELECT id, nombre, correo, rol, activo, creado_en FROM usuarios ORDER BY id');
$titulo = 'Usuarios'; $activo = 'usuarios';
require __DIR__ . '/../includes/admin_header.php';
?>
<h1 class="h3 mb-3">Usuarios del panel</h1>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="table-responsive bg-white border rounded">
      <table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($usuarios as $u): ?>
          <tr>
            <td><?= e($u['nombre']) ?></td><td><?= e($u['correo']) ?></td><td><?= e($u['rol'] === 'admin' ? 'Administrador' : 'RH') ?></td>
            <td><span class="badge text-bg-<?= $u['activo'] ? 'success' : 'secondary' ?>"><?= $u['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
            <td>
              <form method="post" class="d-flex flex-wrap gap-1">
                <?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <input type="text" name="clave" class="form-control form-control-sm w-auto" placeholder="Clave temporal" autocomplete="off">
                <button name="accion" value="reset" class="btn btn-sm btn-outline-primary">Restablecer</button>
                <?php if ((int)$u['id'] !== (int)$usuario['id']): ?>
                  <button name="accion" value="estado" class="btn btn-sm btn-outline-<?= $u['activo'] ? 'danger' : 'success' ?>"><?= $u['activo'] ? 'Desactivar' : 'Activar' ?></button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="col-lg-4">
    <form method="post" class="card card-body">
      <?= csrf_campo() ?><input type="hidden" name="accion" value="crear">
      <h2 class="h5">Nuevo usuario</h2>
      <div class="mb-2"><label class="form-label" for="nombre">Nombre</label><input class="form-control" id="nombre" name="nombre" required></div>
      <div class="mb-2"><label class="form-label" for="correo">Correo</label><input type="email" class="form-control" id="correo" name="correo" required></div>
      <div class="mb-2"><label class="form-label" for="clave">Contraseña temporal</label><input type="text" class="form-control" id="clave" name="clave" minlength="10" autocomplete="off" required></div>
      <div class="mb-3"><label class="form-label" for="rol">Rol</label>
        <select class="form-select" id="rol" name="rol"><option value="rh">RH (vacantes y banco de talento)</option><option value="admin">Administrador (además gestiona usuarios)</option></select></div>
      <button class="btn btn-primary w-100">Crear usuario</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
