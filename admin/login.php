<?php
require_once __DIR__ . '/../includes/init.php';

if (usuario_actual()) redirigir('admin/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $correo = strtolower(trim($_POST['correo'] ?? ''));
    $clave  = (string)($_POST['clave'] ?? '');
    $u = db_uno('SELECT * FROM usuarios WHERE correo = ?', 's', [$correo]);

    $bloqueado = $u && $u['bloqueado_hasta'] && strtotime($u['bloqueado_hasta']) > time();
    if ($bloqueado) {
        $error = 'Cuenta bloqueada temporalmente por intentos fallidos. Intenta más tarde.';
    } elseif ($u && $u['activo'] && password_verify($clave, $u['clave_hash'])) {
        session_regenerate_id(true);
        db_exec('UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = ?', 'i', [$u['id']]);
        $_SESSION['usuario'] = ['id' => (int)$u['id'], 'nombre' => $u['nombre']];
        redirigir('admin/index.php');
    } else {
        if ($u) {
            $n = (int)$u['intentos_fallidos'] + 1;
            if ($n >= 5) {
                db_exec('UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE id = ?', 'i', [$u['id']]);
            } else {
                db_exec('UPDATE usuarios SET intentos_fallidos = ? WHERE id = ?', 'ii', [$n, $u['id']]);
            }
        } else {
            password_verify($clave, '$2y$10$usesomesillystringforsalt0u1QqYQv5tY0mQ5ZsQ0p0m3o8R6C1pK'); // tiempo constante
        }
        $error = 'Correo o contraseña incorrectos.';
    }
}
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Acceso · Panel de RH</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">
<div class="container"><div class="row justify-content-center align-items-center min-vh-100"><div class="col-12 col-sm-8 col-md-6 col-lg-4">
  <form method="post" class="card card-body border-top border-warning border-4">
    <h1 class="h4 mb-1">Panel de RH</h1>
    <p class="text-muted">Acceso solo para personal autorizado.</p>
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_campo() ?>
    <div class="mb-3">
      <label class="form-label" for="correo">Correo</label>
      <input type="email" class="form-control" id="correo" name="correo" autocomplete="username" required autofocus>
    </div>
    <div class="mb-3">
      <label class="form-label" for="clave">Contraseña</label>
      <input type="password" class="form-control" id="clave" name="clave" autocomplete="current-password" required>
    </div>
    <button class="btn btn-primary w-100">Entrar</button>
  </form>
</div></div></div>
</body>
</html>
