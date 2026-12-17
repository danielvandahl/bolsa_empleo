<?php
/**
 * CONFIGURACIÓN GENERAL DEL SITIO
 * Edita únicamente este archivo para ajustar la conexión y los parámetros.
 */

// ---------- Conexión a la base de datos (mysqli) ----------
define('DB_HOST',    'localhost');
define('DB_PUERTO',  3306);
define('DB_USUARIO', 'root');
define('DB_CLAVE',   '');
define('DB_NOMBRE',  'bolsa_empleo');

// ---------- Sitio ----------
define('SITIO_NOMBRE', 'Bolsa de Empleo');
// Ruta del proyecto en el servidor, sin diagonal final. Ej.: '' (raíz) o '/bolsa_empleo'
define('BASE_URL', '/bolsa_empleo');

// ---------- Datos de la empresa (se usan en el Aviso de Privacidad) ----------
define('EMPRESA_NOMBRE',    '[RAZÓN SOCIAL DE LA EMPRESA]');
define('EMPRESA_DOMICILIO', '[DOMICILIO COMPLETO DE LA EMPRESA]');
define('EMPRESA_CORREO_PRIVACIDAD', 'privacidad@ejemplo.com');

// ---------- Carga de currículum ----------
// Carpeta fuera del acceso web directo (protegida con .htaccess). Termina en diagonal.
define('RUTA_CV', __DIR__ . '/storage/cv/');
define('CV_MAX_BYTES', 2 * 1024 * 1024); // 2 MB (php.ini: upload_max_filesize y post_max_size deben ser >= a este valor)
define('CV_TIPOS', [                      // MIME permitido => extensión
    'application/pdf' => 'pdf',
    'image/jpeg'      => 'jpg',
    'image/png'       => 'png',
]);

// ---------- Otros ----------
define('POR_PAGINA', 20);
define('MODO_DEBUG', false);  // true solo en desarrollo
date_default_timezone_set('America/Mexico_City');
