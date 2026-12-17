<?php
require_once __DIR__ . '/includes/init.php';
$titulo = 'Aviso de privacidad'; $activo = 'aviso';
require __DIR__ . '/includes/header.php';
?>
<div class="container mt-4"><div class="row justify-content-center"><div class="col-lg-8">
  <h1 class="h2">Aviso de privacidad para candidatos</h1>
  <p class="text-muted">Última actualización: <?= date('d/m/Y') ?></p>
  <div class="card card-body">
    <div class="alert alert-warning small">Texto base de referencia. Antes de publicarlo, personalízalo y valídalo con el área jurídica (LFPDPPP).</div>

    <h2 class="h5">1. Responsable</h2>
    <p><?= e(EMPRESA_NOMBRE) ?>, con domicilio en <?= e(EMPRESA_DOMICILIO) ?>, es responsable del tratamiento de tus datos personales.</p>

    <h2 class="h5">2. Datos que recabamos</h2>
    <p>Nombre completo, número de contacto, código postal, RFC, último grado de estudios, área de experiencia laboral y, de manera opcional, tu currículum vitae.</p>

    <h2 class="h5">3. Finalidades</h2>
    <ul>
      <li>Evaluar tu perfil para vacantes actuales y futuras.</li>
      <li>Contactarte en el proceso de reclutamiento y selección.</li>
      <li>Integrar un banco de talento consultable por el área de Recursos Humanos.</li>
    </ul>

    <h2 class="h5">4. Acceso y protección</h2>
    <p>Tus datos y documentos se almacenan con controles de acceso y solo pueden consultarlos usuarios autorizados de Recursos Humanos. No se transfieren a terceros sin tu consentimiento, salvo los casos previstos por la ley.</p>

    <h2 class="h5">5. Derechos ARCO</h2>
    <p>Puedes ejercer tus derechos de acceso, rectificación, cancelación y oposición, así como revocar tu consentimiento, escribiendo a
       <a href="mailto:<?= e(EMPRESA_CORREO_PRIVACIDAD) ?>"><?= e(EMPRESA_CORREO_PRIVACIDAD) ?></a>.</p>

    <h2 class="h5">6. Conservación</h2>
    <p>Conservaremos tu información mientras sea útil para procesos de reclutamiento o hasta que solicites su eliminación.</p>

    <h2 class="h5">7. Cambios al aviso</h2>
    <p>Cualquier modificación se publicará en esta misma página.</p>
  </div>
</div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
