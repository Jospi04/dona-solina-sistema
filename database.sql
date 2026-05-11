-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS solina_db;
USE solina_db;

-- 1. Tabla Usuario (Solo para autenticación)
CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('administrador', 'empleado') DEFAULT 'empleado',
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabla Cliente
CREATE TABLE IF NOT EXISTS cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    dni VARCHAR(15) NOT NULL UNIQUE,
    telefono VARCHAR(20),
    direccion TEXT,
    correo VARCHAR(100)
) ENGINE=InnoDB;

-- 3. Tabla Producto Regional
CREATE TABLE IF NOT EXISTS producto_regional (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre_producto VARCHAR(100) NOT NULL,
    categoria VARCHAR(50),
    region_origen VARCHAR(50),
    precio DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    descripcion TEXT
) ENGINE=InnoDB;

-- 4. Tabla Pedido
CREATE TABLE IF NOT EXISTS pedido (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT,
    id_producto INT,
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    cantidad INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    estado_pedido ENUM('pendiente', 'completado', 'cancelado') DEFAULT 'pendiente',
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES producto_regional(id_producto) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Insertar usuario administrador de ejemplo
-- Contraseña por defecto: admin123 (Se recomienda usar password_hash en PHP)
INSERT INTO usuario (nombre_usuario, correo, contrasena, rol, estado) 
VALUES ('admin', 'admin@solina.com', 'admin123', 'administrador', 'activo');

-- Insertar algunos productos de ejemplo
INSERT INTO producto_regional (nombre_producto, categoria, region_origen, precio, stock, descripcion)
VALUES 
('Tejas de Ica', 'Dulces', 'Ica', 25.00, 50, 'Dulce tradicional relleno de manjar blanco y pecana.'),
('King Kong', 'Alfajores', 'Lambayeque', 35.00, 30, 'Gran alfajor relleno de diversos dulces.'),
('Manjar Blanco', 'Lácteos', 'Cajamarca', 15.50, 100, 'Crema dulce de leche de vaca.');
