<?php
require_once __DIR__ . '/includes/init.php';

$areas  = catalogo_areas();
$grados = catalogo_grados();
$idsAreas  = array_column($areas, 'id');
$idsGrados = array_column($grados, 'id');

// Vacante a la que se postula (opcional)
$vacanteId = (int)($_GET['vacante'] ?? $_POST['vacante_id'] ?? 0);
$vacante = $vacanteId ? db_uno("SELECT id, titulo FROM vacantes WHERE id = ? AND estatus = 'activa'", 'i', [$vacanteId]) : null;
if (!$vacante) $vacanteId = 0;

$v = ['nombre' => '', 'telefono' => '', 'cp' => '', 'rfc' => '', 'grado' => '', 'area' => ''];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    if (!empty($_POST['sitio_web'])) { redirigir('gracias.php'); } // honeypot anti-bots

    $v['nombre']   = trim(preg_replace('/\s+/u', ' ', $_POST['nombre'] ?? ''));
    $v['telefono'] = preg_replace('/\D+/', '', $_POST['telefono'] ?? '');
    $v['cp']       = trim($_POST['cp'] ?? '');
    $v['rfc']      = strtoupper(trim(preg_replace('/\s+/', '', $_POST['rfc'] ?? '')));
    $v['grado']    = (int)($_POST['grado'] ?? 0);
    $v['area']     = (int)($_POST['area'] ?? 0);

    if (mb_strlen($v['nombre']) < 5 || mb_strlen($v['nombre']) > 150 || !preg_match('/^[\p{L}\' .\-]+$/u', $v['nombre']))
        $errores['nombre'] = 'Escribe tu nombre completo (solo letras).';
    if (!preg_match('/^\d{10}$/', $v['telefono']))
        $errores['telefono'] = 'Captura un número de 10 dígitos.';
    if (!preg_match('/^\d{5}$/', $v['cp']))
        $errores['cp'] = 'El código postal debe tener 5 dígitos.';
    if (!preg_match('/^[A-ZÑ&]{3,4}\d{6}[A-Z0-9]{3}$/u', $v['rfc']))
        $errores['rfc'] = 'RFC no válido (12 o 13 caracteres, sin espacios).';
    if (!in_array($v['grado'], array_map('intval', $idsGrados), true))
        $errores['grado'] = 'Selecciona tu último grado de estudios.';
    if (!in_array($v['area'], array_map('intval', $idsAreas), true))
        $errores['area'] = 'Selecciona un área de experiencia.';
    if (empty($_POST['acepto']))
        $errores['acepto'] = 'Debes aceptar el aviso de privacidad para continuar.';

    // Currículum (opcional)
    $cv = null;
    $f = $_FILES['cv'] ?? null;
    if ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE || $f['size'] > CV_MAX_BYTES) {
            $errores['cv'] = 'El archivo supera el máximo de ' . (CV_MAX_BYTES / 1048576) . ' MB.';
        } elseif ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
            $errores['cv'] = 'No se pudo recibir el archivo. Inténtalo de nuevo.';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            if (!isset(CV_TIPOS[$mime])) {
                $errores['cv'] = 'Formato no permitido. Sube un PDF o una imagen (JPG/PNG).';
            } else {
                $cv = ['tmp' => $f['tmp_name'], 'mime' => $mime, 'ext' => CV_TIPOS[$mime],
                       'tam' => (int)$f['size'],
                       'orig' => mb_substr(preg_replace('/[^\p{L}\p{N}._ \-]/u', '', basename($f['name'])), 0, 150)];
            }
        }
    }

    if (!$errores) {
        $guardado = null;
        try {
            if ($cv) {
                $guardado = bin2hex(random_bytes(16)) . '.' . $cv['ext'];
                if (!move_uploaded_file($cv['tmp'], RUTA_CV . $guardado)) {
                    $guardado = null;
                    throw new RuntimeException('No se pudo guardar el archivo.');
                }
                chmod(RUTA_CV . $guardado, 0640);
            }
            $vid = $vacanteId ?: null;
            $orig = $cv['orig'] ?? null; $mimeC = $cv['mime'] ?? null; $tam = $cv['tam'] ?? null;
            $ip = ip_cliente();
            db_exec('INSERT INTO candidatos (nombre_completo, telefono, codigo_postal, rfc, grado_id, area_id, vacante_id,
                        cv_archivo, cv_nombre_original, cv_mime, cv_tamano, acepto_aviso, fecha_aceptacion, ip_registro)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,1,NOW(),?)',
                    'ssssiiisssis',
                    [$v['nombre'], $v['telefono'], $v['cp'], $v['rfc'], $v['grado'], $v['area'], $vid,
                     $guardado, $orig, $mimeC, $tam, $ip]);
            $_SESSION['registro_ok'] = true;
            redirigir('gracias.php');
        } catch (mysqli_sql_exception $ex) {
            if ($guardado) @unlink(RUTA_CV . $guardado);
            if ($ex->getCode() === 1062) {
                $errores['rfc'] = 'Ya contamos con un registro con ese RFC. Si necesitas actualizar tus datos, contáctanos.';
            } else {
                error_log('Registro candidato: ' . $ex->getMessage());
                $errores['general'] = 'Ocurrió un error al guardar tu registro. Inténtalo más tarde.';
            }
        } catch (RuntimeException $ex) {
            $errores['cv'] = $ex->getMessage();
        }
    }
}

function inv(array $errores, string $campo): string { return isset($errores[$campo]) ? ' is-invalid' : ''; }
function msg(array $errores, string $campo): string {
    return isset($errores[$campo]) ? '<div class="invalid-feedback d-block">' . e($errores[$campo]) . '</div>' : '';
}

$titulo = 'Registro de candidatos'; $activo = 'registro';
require __DIR__ . '/includes/header.php';
?>
<div class="container mt-4"><div class="row justify-content-center"><div class="col-lg-8">
  <h1 class="h2">Registro de candidatos</h1>
  <p class="text-muted">Tus datos pasarán a nuestro banco de talento y los consultará únicamente el área de Recursos Humanos.</p>

  <?php if ($vacante): ?>
    <div class="alert alert-info">Te estás postulando a: <strong><?= e($vacante['titulo']) ?></strong></div>
  <?php endif; ?>
  <?php if (isset($errores['general'])): ?><div class="alert alert-danger"><?= e($errores['general']) ?></div><?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="card card-body" novalidate>
    <?= csrf_campo() ?>
    <input type="hidden" name="vacante_id" value="<?= (int)$vacanteId ?>">
    <input type="text" name="sitio_web" class="visually-hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

    <div class="row g-3">
      <div class="col-12">
        <label class="form-label" for="nombre">Nombre completo</label>
        <input class="form-control<?= inv($errores, 'nombre') ?>" id="nombre" name="nombre" maxlength="150" autocomplete="name" required value="<?= e($v['nombre']) ?>">
        <?= msg($errores, 'nombre') ?>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="telefono">Número de contacto</label>
        <input class="form-control<?= inv($errores, 'telefono') ?>" id="telefono" name="telefono" type="tel" inputmode="numeric" maxlength="14" autocomplete="tel" placeholder="10 dígitos" required value="<?= e($v['telefono']) ?>">
        <?= msg($errores, 'telefono') ?>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="cp">Domicilio (código postal)</label>
        <input class="form-control<?= inv($errores, 'cp') ?>" id="cp" name="cp" inputmode="numeric" maxlength="5" autocomplete="postal-code" placeholder="5 dígitos" required value="<?= e($v['cp']) ?>">
        <?= msg($errores, 'cp') ?>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="rfc">RFC</label>
        <input class="form-control text-uppercase<?= inv($errores, 'rfc') ?>" id="rfc" name="rfc" maxlength="13" required value="<?= e($v['rfc']) ?>">
        <?= msg($errores, 'rfc') ?>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="grado">Último grado de estudios</label>
        <select class="form-select<?= inv($errores, 'grado') ?>" id="grado" name="grado" required>
          <option value="">Selecciona…</option>
          <?php foreach ($grados as $g): ?>
            <option value="<?= (int)$g['id'] ?>" <?= (int)$v['grado'] === (int)$g['id'] ? 'selected' : '' ?>><?= e($g['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
        <?= msg($errores, 'grado') ?>
      </div>
      <div class="col-12">
        <label class="form-label" for="area">Área de experiencia laboral</label>
        <select class="form-select<?= inv($errores, 'area') ?>" id="area" name="area" required>
          <option value="">Selecciona…</option>
          <?php foreach ($areas as $a): ?>
            <option value="<?= (int)$a['id'] ?>" <?= (int)$v['area'] === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
        <?= msg($errores, 'area') ?>
      </div>
      <div class="col-12">
        <label class="form-label" for="cv">Currículum <span class="fw-normal text-muted">(opcional)</span></label>
        <input class="form-control<?= inv($errores, 'cv') ?>" id="cv" name="cv" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png">
        <div class="form-text">PDF, JPG o PNG. Máximo <?= (int)(CV_MAX_BYTES / 1048576) ?> MB.</div>
        <?= msg($errores, 'cv') ?>
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input<?= inv($errores, 'acepto') ?>" type="checkbox" id="acepto" name="acepto" value="1" <?= !empty($_POST['acepto']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="acepto">
            He leído y acepto el <a href="<?= e(url('aviso-privacidad.php')) ?>" target="_blank" rel="noopener">Aviso de privacidad</a>.
          </label>
          <?= msg($errores, 'acepto') ?>
        </div>
      </div>
      <div class="col-12 d-grid d-md-block">
        <button class="btn btn-warning btn-lg px-5">Enviar registro</button>
      </div>
    </div>
  </form>
</div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
