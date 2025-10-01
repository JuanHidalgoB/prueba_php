CREATE DATABASE IF NOT EXISTS prueba_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE prueba_php;

-- Áreas
CREATE TABLE IF NOT EXISTS areas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL
);

-- Roles
CREATE TABLE IF NOT EXISTS roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL
);

-- Empleados
CREATE TABLE IF NOT EXISTS empleados (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  sexo CHAR(1) NOT NULL,
  area_id INT NOT NULL,
  boletin TINYINT(1) DEFAULT 0,
  descripcion TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (area_id) REFERENCES areas(id)
);

-- Relación muchos-a-muchos
CREATE TABLE IF NOT EXISTS empleado_rol (
  empleado_id INT NOT NULL,
  rol_id INT NOT NULL,
  PRIMARY KEY (empleado_id, rol_id),
  FOREIGN KEY (empleado_id) REFERENCES empleados(id) ON DELETE CASCADE,
  FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE CASCADE
);

-- Datos iniciales 
INSERT INTO areas (nombre) VALUES ('Administración'), ('Ventas'), ('Calidad'), ('Producción');

INSERT INTO roles (nombre) VALUES 
 ('Profesional de proyectos - Desarrollador'),
 ('Gerente estratégico'),
 ('Auxiliar administrativo');
