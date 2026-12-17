# Bolsa de Empleo (PHP + mysqli + Bootstrap 5, sin CSS propio)

## Requisitos
PHP 7.4 o superior (extensiones `mysqli`, `mbstring`, `fileinfo`), MySQL 5.7+ / MariaDB 10.3+, Apache (o Nginx, ver abajo).

## Instalación
1. Copia la carpeta del proyecto a tu servidor (por ejemplo `htdocs/bolsa_empleo`).
2. Crea la base de datos importando `database/bolsa_empleo.sql` (phpMyAdmin → Importar, o `mysql -u root -p < database/bolsa_empleo.sql`).
3. Edita **`configuracion.php`**: usuario/clave/host de MySQL, `BASE_URL` (ej. `/bolsa_empleo`, o `''` si va en la raíz) y los datos de la empresa para el Aviso de Privacidad.
4. Da permiso de escritura a `storage/cv/` para el usuario del servidor web.
5. En `php.ini` verifica `upload_max_filesize` y `post_max_size` ≥ 2M (límite del CV, ajustable en `configuracion.php`).
6. Entra a `/admin/login.php` con `admin@ejemplo.com` / `Cambiar123!`. El sistema obliga a cambiar la contraseña en el primer acceso.

## Estructura
```
bolsa_empleo/
├── configuracion.php        ← datos de conexión y parámetros
├── index.php                ← vacantes activas (buscador y filtro por área)
├── vacante.php              ← detalle y botón "Postularme"
├── registro.php             ← formulario de candidatos + carga de CV
├── gracias.php · aviso-privacidad.php
├── admin/                   ← panel de RH
│   ├── login.php · logout.php · password.php · index.php
│   ├── vacantes.php · vacante_form.php · vacante_accion.php
│   ├── candidatos.php · candidato.php · exportar.php
│   ├── cv.php               ← descarga protegida de CV (requiere sesión)
│   └── usuarios.php         ← alta/baja de usuarios (solo administrador)
├── includes/                ← init, conexión mysqli, funciones, encabezados
├── database/bolsa_empleo.sql
└── storage/cv/              ← CV guardados (bloqueados por .htaccess)
```

## Seguridad incluida
Consultas preparadas, token CSRF, contraseñas con `password_hash`, bloqueo tras 5 intentos fallidos, validación real del tipo de archivo (finfo), nombres aleatorios para los CV, CV fuera de acceso web directo, honeypot anti-bots y escape de salida (XSS).

**Nginx:** los `.htaccess` no aplican; bloquea manualmente `storage/`, `includes/` y `database/`:
`location ~ ^/bolsa_empleo/(storage|includes|database)/ { deny all; }`

## Uso de RH
- **Vacantes:** crear, editar, pausar, marcar como cubierta o eliminar. Solo las "activas" aparecen en el sitio; no requiere desarrollo.
- **Banco de talento:** filtros por área, escolaridad, código postal, estatus y CV; seguimiento con notas; exportación a CSV.
