-- Bolsa de Empleo · esquema y datos iniciales (MySQL 5.7+ / MariaDB 10.3+)
CREATE DATABASE IF NOT EXISTS bolsa_empleo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bolsa_empleo;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS candidatos, vacantes, grados_estudio, areas_experiencia, usuarios;
SET FOREIGN_KEY_CHECKS = 1;

-- Usuarios del panel de RH
CREATE TABLE usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  correo VARCHAR(150) NOT NULL UNIQUE,
  clave_hash VARCHAR(255) NOT NULL,
  rol ENUM('admin','rh') NOT NULL DEFAULT 'rh',
  activo TINYINT(1) NOT NULL DEFAULT 1,
  debe_cambiar_clave TINYINT(1) NOT NULL DEFAULT 1,
  intentos_fallidos TINYINT UNSIGNED NOT NULL DEFAULT 0,
  bloqueado_hasta DATETIME NULL,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Catálogos
CREATE TABLE areas_experiencia (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL UNIQUE,
  orden SMALLINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE grados_estudio (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE,
  orden SMALLINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- Vacantes (las administra RH desde el panel)
CREATE TABLE vacantes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  ubicacion VARCHAR(150) NOT NULL,
  area_id INT UNSIGNED NULL,
  actividades TEXT NOT NULL,
  requisitos TEXT NOT NULL,
  beneficios TEXT NULL,
  estatus ENUM('activa','pausada','cubierta') NOT NULL DEFAULT 'activa',
  fecha_publicacion DATE NOT NULL,
  creado_por INT UNSIGNED NULL,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_estatus (estatus, fecha_publicacion),
  CONSTRAINT fk_vac_area FOREIGN KEY (area_id) REFERENCES areas_experiencia(id) ON DELETE SET NULL,
  CONSTRAINT fk_vac_user FOREIGN KEY (creado_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Banco de talento
CREATE TABLE candidatos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre_completo VARCHAR(150) NOT NULL,
  telefono VARCHAR(15) NOT NULL,
  codigo_postal CHAR(5) NOT NULL,
  rfc VARCHAR(13) NOT NULL UNIQUE,
  grado_id INT UNSIGNED NOT NULL,
  area_id INT UNSIGNED NOT NULL,
  vacante_id INT UNSIGNED NULL,
  cv_archivo VARCHAR(80) NULL,
  cv_nombre_original VARCHAR(150) NULL,
  cv_mime VARCHAR(50) NULL,
  cv_tamano INT UNSIGNED NULL,
  acepto_aviso TINYINT(1) NOT NULL DEFAULT 0,
  fecha_aceptacion DATETIME NOT NULL,
  ip_registro VARCHAR(45) NULL,
  estatus ENUM('nuevo','revisado','contactado','descartado') NOT NULL DEFAULT 'nuevo',
  notas_rh TEXT NULL,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_area (area_id),
  INDEX idx_grado (grado_id),
  INDEX idx_cp (codigo_postal),
  INDEX idx_estatus (estatus),
  CONSTRAINT fk_cand_area  FOREIGN KEY (area_id)  REFERENCES areas_experiencia(id),
  CONSTRAINT fk_cand_grado FOREIGN KEY (grado_id) REFERENCES grados_estudio(id),
  CONSTRAINT fk_cand_vac   FOREIGN KEY (vacante_id) REFERENCES vacantes(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Datos iniciales
INSERT INTO areas_experiencia (nombre, orden) VALUES
 ('Almacén / Logística', 1),
 ('Ingeniería', 2),
 ('Contabilidad / Finanzas', 3),
 ('Compras Nacionales / Importaciones', 4),
 ('Mercadotecnia / Diseño Gráfico', 5),
 ('Manufactura / Producción', 6),
 ('Recursos Humanos', 7),
 ('Administrativos', 8),
 ('No tengo experiencia, busco mi primera oportunidad laboral', 99);

INSERT INTO grados_estudio (nombre, orden) VALUES
 ('Primaria', 1), ('Secundaria', 2), ('Preparatoria / Bachillerato', 3),
 ('Carrera técnica', 4), ('Licenciatura (pasante / trunca)', 5),
 ('Licenciatura (titulado)', 6), ('Maestría', 7), ('Doctorado', 8);

-- Usuario inicial: admin@ejemplo.com / Cambiar123!  (el sistema exige cambiar la clave en el primer acceso)
INSERT INTO usuarios (nombre, correo, clave_hash, rol, debe_cambiar_clave)
VALUES ('Administrador', 'admin@ejemplo.com', '$2b$12$b4s9aQpfjHhq08H6FC1mru0apQ7mdYz0B/Zpu0t1m8gyoNmTHVvEy', 'admin', 1);

-- Vacantes de ejemplo (bórralas desde el panel)
INSERT INTO vacantes (titulo, ubicacion, area_id, actividades, requisitos, beneficios, estatus, fecha_publicacion) VALUES
('Auxiliar de Almacén', 'Planta principal', 1,
 'Recibir y acomodar mercancía\nSurtir pedidos internos\nMantener inventarios actualizados',
 'Secundaria o preparatoria terminada\nDisponibilidad de horario\nExperiencia previa deseable',
 'Prestaciones de ley\nVales de despensa\nCapacitación continua', 'activa', CURDATE()),
('Analista de Compras Nacionales', 'Oficinas corporativas', 4,
 'Cotizar y dar seguimiento a órdenes de compra\nNegociar con proveedores nacionales',
 'Licenciatura en Administración o afín\n2 años de experiencia en compras\nExcel intermedio',
 'Prestaciones superiores a la ley\nSeguro de gastos médicos', 'activa', CURDATE());
