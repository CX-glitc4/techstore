-- ============================================================
-- Base de datos: techstore_db  (TechStore S.A.C.)
-- Script de referencia. Lo ideal es exportar el tuyo desde
-- phpMyAdmin después de ejecutar: php artisan migrate --seed
-- ============================================================

CREATE DATABASE IF NOT EXISTS techstore_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techstore_db;

-- Tabla de usuarios (autenticación)
CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  email_verified_at TIMESTAMP NULL DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100) NULL DEFAULT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY users_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de productos (módulo CRUD)
CREATE TABLE IF NOT EXISTS productos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  codigo VARCHAR(20) NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  categoria VARCHAR(50) NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY productos_codigo_unique (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos de prueba
INSERT INTO productos (codigo, nombre, categoria, precio, stock, estado, created_at, updated_at) VALUES
('P001', 'Laptop Lenovo IdeaPad 3', 'Laptops', 2199.90, 12, 'activo', NOW(), NOW()),
('P002', 'Mouse Logitech M170', 'Accesorios', 39.90, 50, 'activo', NOW(), NOW()),
('P003', 'Teclado Redragon Kumara', 'Accesorios', 149.00, 25, 'activo', NOW(), NOW()),
('P004', 'Monitor Samsung 24"', 'Monitores', 599.00, 8, 'activo', NOW(), NOW()),
('P005', 'Audífonos HyperX Cloud', 'Audio', 249.90, 0, 'inactivo', NOW(), NOW());

-- Nota: el usuario admin se crea con "php artisan db:seed"
-- (la contraseña se guarda encriptada con bcrypt, no se inserta en texto plano).
