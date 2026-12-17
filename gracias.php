<?php
require_once __DIR__ . '/includes/init.php';
unset($_SESSION['registro_ok']);
$titulo = 'Registro recibido';
require __DIR__ . '/includes/header.php';
?>
<div class="container mt-5"><div class="row justify-content-center"><div class="col-lg-6">
  <div class="card card-body text-center py-5">
    <h1 class="h3">Recibimos tu registro</h1>
    <p class="text-muted">Gracias por tu interés. Recursos Humanos revisará tu información y, si tu perfil coincide con una vacante, se pondrá en contacto contigo.</p>
    <a class="btn btn-primary" href="<?= e(url('index.php')) ?>">Ver vacantes</a>
  </div>
</div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
