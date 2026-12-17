<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'httponly' => true,
        'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $ruta = ''): string { return BASE_URL . '/' . ltrim($ruta, '/'); }
function redirigir(string $ruta): void { header('Location: ' . url($ruta)); exit; }

// ---------- CSRF ----------
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_campo(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_validar(): void {
    $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
    if (!$ok) { http_response_code(419); exit('La sesión expiró. Regresa y vuelve a intentarlo.'); }
}

// ---------- Mensajes flash ----------
function flash(string $tipo, string $msg): void { $_SESSION['flash'][] = [$tipo, $msg]; }
function flash_mostrar(): string {
    $h = '';
    foreach ($_SESSION['flash'] ?? [] as [$tipo, $msg]) {
        $h .= '<div class="alert alert-' . e($tipo) . ' alert-dismissible fade show" role="alert">' . e($msg)
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>';
    }
    unset($_SESSION['flash']);
    return $h;
}

// ---------- Autenticación del panel de RH ----------
function usuario_actual(): ?array { return $_SESSION['usuario'] ?? null; }

function requiere_login(bool $soloAdmin = false): array {
    $u = usuario_actual();
    if (!$u) redirigir('admin/login.php');
    // Revalida contra la BD (por si se desactivó al usuario o cambió su rol).
    $f = db_uno('SELECT id, nombre, correo, rol, activo, debe_cambiar_clave FROM usuarios WHERE id = ?', 'i', [$u['id']]);
    if (!$f || !$f['activo']) { unset($_SESSION['usuario']); redirigir('admin/login.php'); }
    $_SESSION['usuario'] = $f;
    if ($f['debe_cambiar_clave'] && basename($_SERVER['SCRIPT_NAME']) !== 'password.php') {
        redirigir('admin/password.php');
    }
    if ($soloAdmin && $f['rol'] !== 'admin') {
        http_response_code(403);
        exit('No tienes permiso para ver esta sección.');
    }
    return $f;
}

// ---------- Utilidades de presentación ----------
function fecha_mx(?string $f, bool $hora = false): string {
    if (!$f) return '—';
    $t = strtotime($f);
    return date($hora ? 'd/m/Y H:i' : 'd/m/Y', $t);
}

/** Convierte un texto con una línea por punto en lista <ul>. */
function lista_lineas(?string $texto): string {
    $lineas = array_filter(array_map('trim', preg_split('/\R/u', (string)$texto)), 'strlen');
    if (!$lineas) return '<p class="text-muted mb-0">—</p>';
    if (count($lineas) === 1) return '<p class="mb-0">' . e(reset($lineas)) . '</p>';
    $h = '<ul class="ps-3 mb-0">';
    foreach ($lineas as $l) $h .= '<li class="mb-1">' . e(ltrim($l, "-•* \t")) . '</li>';
    return $h . '</ul>';
}

/** Querystring actual mezclado con cambios (null elimina la clave). */
function qs(array $cambios = []): string {
    $p = array_merge($_GET, $cambios);
    foreach ($p as $k => $v) if ($v === null || $v === '') unset($p[$k]);
    return $p ? '?' . http_build_query($p) : '?';
}

function paginacion_html(int $total, int $porPagina, int $actual): string {
    $paginas = (int)ceil($total / $porPagina);
    if ($paginas <= 1) return '';
    $h = '<nav aria-label="Paginación"><ul class="pagination justify-content-center flex-wrap">';
    for ($i = 1; $i <= $paginas; $i++) {
        if ($i !== 1 && $i !== $paginas && abs($i - $actual) > 2) {
            if (abs($i - $actual) === 3) $h .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
            continue;
        }
        $h .= '<li class="page-item' . ($i === $actual ? ' active' : '') . '"><a class="page-link" href="'
            . e(qs(['p' => $i])) . '">' . $i . '</a></li>';
    }
    return $h . '</ul></nav>';
}

function catalogo_areas(): array { return db_todos('SELECT id, nombre FROM areas_experiencia ORDER BY orden, id'); }
function catalogo_grados(): array { return db_todos('SELECT id, nombre FROM grados_estudio ORDER BY orden, id'); }

function ip_cliente(): string { return substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45); }
