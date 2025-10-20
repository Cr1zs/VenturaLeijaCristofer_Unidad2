-- Base de datos: red_social

CREATE DATABASE IF NOT EXISTS red_social CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE red_social;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('usuario', 'editor', 'admin') DEFAULT 'usuario',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de publicaciones
CREATE TABLE publicaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  contenido TEXT NOT NULL,
  imagen VARCHAR(255) NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);


-- Tabla de mensajes privados
CREATE TABLE IF NOT EXISTS mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    remitente_id INT NOT NULL,
    destinatario_id INT NOT NULL,
    mensaje_cifrado TEXT NOT NULL,
    enviado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (remitente_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (destinatario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabla de logs críticos (opcional si no se usa archivo)
-- CREATE TABLE IF NOT EXISTS eventos (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     usuario_id INT,
--     accion VARCHAR(100),
--     descripcion TEXT,
--     ip VARCHAR(45),
--     registrado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--     FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
-- );

ALTER TABLE publicaciones
  ADD COLUMN imagen VARCHAR(255) NULL AFTER contenido;