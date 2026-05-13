-- --------------------------------------------------------
-- SPRINT 4: BASE DE DATOS PARA MIELYLIMON (HERBORISTERÍA)
-- --------------------------------------------------------

-- 1. Creación y uso de la base de datos
DROP DATABASE IF EXISTS mielylimon_db;
CREATE DATABASE mielylimon_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mielylimon_db;

-- 2. Creación de la tabla de productos
CREATE TABLE productos (
   id INT AUTO_INCREMENT PRIMARY KEY,
   nombre VARCHAR(255) NOT NULL,
   stock INT NOT NULL,
   precio DECIMAL(10,2) NOT NULL
);

-- 3. Inserción de los 8 productos iniciales
INSERT INTO productos (nombre, stock, precio) VALUES
('Almendras crudas (Kg)', 50, 3200.00),
('Nueces de Castilla (Kg)', 40, 2800.00),
('Pasas de uva (Kg)', 60, 1500.00),
('Maní pelado (Kg)', 80, 900.00),
('Mix de frutos secos (Kg)', 30, 4500.00),
('Semillas de girasol (100g)', 70, 1100.00),
('Semillas de chía (100g)', 65, 1900.00),
('Castañas de Cajú (Kg)', 20, 5200.00);

-- Verificación (Opcional)
-- SELECT * FROM productos;