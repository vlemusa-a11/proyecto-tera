CREATE DATABASE IF NOT EXISTS smart_city_lla
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE smart_city_lla;

CREATE TABLE IF NOT EXISTS usuarios (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  nombre          VARCHAR(100)  NOT NULL,
  apellido        VARCHAR(100)  NOT NULL,
  rut             VARCHAR(15)   NOT NULL UNIQUE,
  email           VARCHAR(150)  NOT NULL UNIQUE,
  password_hash   VARCHAR(255)  NOT NULL,
  rol             ENUM('ciudadano','admin') NOT NULL DEFAULT 'ciudadano',
  estado          ENUM('activo','bloqueado') NOT NULL DEFAULT 'activo',
  intentos_fallidos TINYINT NOT NULL DEFAULT 0,
  fecha_registro  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ultimo_login    TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS publicaciones (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  titulo        VARCHAR(180) NOT NULL,
  contenido     TEXT NOT NULL,
  categoria     ENUM('Cultura','Deportes','Seguridad','Obras','Salud','Medio Ambiente') NOT NULL,
  imagen_url    VARCHAR(500) DEFAULT NULL,
  lugar         VARCHAR(180) DEFAULT NULL,
  autor_id      INT NOT NULL,
  fecha         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS publicacion_likes (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  publicacion_id INT NOT NULL,
  usuario_id     INT NOT NULL,
  fecha          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unico_like (publicacion_id, usuario_id),
  FOREIGN KEY (publicacion_id) REFERENCES publicaciones(id) ON DELETE CASCADE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS publicacion_comentarios (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  publicacion_id INT NOT NULL,
  usuario_id     INT NOT NULL,
  comentario     VARCHAR(500) NOT NULL,
  fecha          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (publicacion_id) REFERENCES publicaciones(id) ON DELETE CASCADE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reportes (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id    INT NOT NULL,
  categoria     ENUM('Obras','Aseo y Ornato','Seguridad','Tránsito') NOT NULL,
  departamento  VARCHAR(120) NOT NULL,
  descripcion   TEXT NOT NULL,
  direccion     VARCHAR(255) DEFAULT NULL,
  latitud       DECIMAL(10,7) NOT NULL,
  longitud      DECIMAL(10,7) NOT NULL,
  imagen_url    VARCHAR(500) DEFAULT NULL,
  estado        ENUM('Pendiente','En proceso','Resuelto') NOT NULL DEFAULT 'Pendiente',
  fecha         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS votaciones (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  titulo        VARCHAR(200) NOT NULL,
  descripcion   TEXT NOT NULL,
  categoria     VARCHAR(80) NOT NULL,
  fecha_cierre  DATE NOT NULL,
  fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS votacion_opciones (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  votacion_id   INT NOT NULL,
  texto_opcion  VARCHAR(180) NOT NULL,
  FOREIGN KEY (votacion_id) REFERENCES votaciones(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS votos (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  votacion_id   INT NOT NULL,
  opcion_id     INT NOT NULL,
  usuario_id    INT NOT NULL,
  fecha         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY un_voto (votacion_id, usuario_id),
  FOREIGN KEY (votacion_id) REFERENCES votaciones(id) ON DELETE CASCADE,
  FOREIGN KEY (opcion_id) REFERENCES votacion_opciones(id) ON DELETE CASCADE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS emprendedores (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nombre_negocio VARCHAR(180) NOT NULL,
  propietario   VARCHAR(150) NOT NULL,
  rubro         VARCHAR(80) NOT NULL,
  descripcion   TEXT,
  direccion     VARCHAR(255),
  sector        VARCHAR(120),
  telefono      VARCHAR(30),
  correo        VARCHAR(150),
  redes_sociales VARCHAR(255),
  horario       VARCHAR(150),
  imagen_url    VARCHAR(500),
  fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
