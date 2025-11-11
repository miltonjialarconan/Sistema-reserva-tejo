-- SQL: tejo_online schema
CREATE DATABASE IF NOT EXISTS tejo_online CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tejo_online;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol ENUM('cliente','admin') DEFAULT 'cliente',
  telefono VARCHAR(30),
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  fecha DATE NOT NULL,
  hora TIME NOT NULL,
  duracion INT DEFAULT 1,
  estado ENUM('pendiente','confirmada','cancelada') DEFAULT 'pendiente',
  cancha VARCHAR(100) NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Nota: Ejecute setup.php desde el navegador para crear el administrador por defecto (admin@tejo.com / Admin@123) con la contraseña hasheada.
