-- TecnoStock: script de base de datos
CREATE DATABASE IF NOT EXISTS tecnostock
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tecnostock;

-- Usuarios que pueden iniciar sesión
CREATE TABLE IF NOT EXISTS usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  correo VARCHAR(120) NOT NULL UNIQUE,
  clave VARCHAR(255) NOT NULL,
  estado TINYINT(1) NOT NULL DEFAULT 1
);

-- Categorías de productos
CREATE TABLE IF NOT EXISTS categorias (
  id_categoria INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL UNIQUE,
  descripcion VARCHAR(255),
  estado TINYINT(1) NOT NULL DEFAULT 1
);

-- Catálogo de productos
CREATE TABLE IF NOT EXISTS productos (
  id_producto INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(20) NOT NULL UNIQUE,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255),
  precio DECIMAL(10,2) NOT NULL,
  stock_actual INT NOT NULL DEFAULT 0,
  stock_minimo INT NOT NULL DEFAULT 0,
  estado TINYINT(1) NOT NULL DEFAULT 1,
  fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  id_categoria INT NOT NULL,
  CONSTRAINT fk_producto_categoria
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria),
  CONSTRAINT chk_producto_precio CHECK (precio >= 0),
  CONSTRAINT chk_producto_stock_actual CHECK (stock_actual >= 0),
  CONSTRAINT chk_producto_stock_minimo CHECK (stock_minimo >= 0),
  INDEX idx_producto_nombre (nombre)
);

-- Entradas y salidas de existencias
CREATE TABLE IF NOT EXISTS movimientos (
  id_movimiento INT AUTO_INCREMENT PRIMARY KEY,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  tipo ENUM('ENTRADA', 'SALIDA') NOT NULL,
  cantidad INT NOT NULL,
  observacion VARCHAR(255),
  id_producto INT NOT NULL,
  id_usuario INT NOT NULL,
  CONSTRAINT fk_movimiento_producto
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
  CONSTRAINT fk_movimiento_usuario
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
  CONSTRAINT chk_movimiento_cantidad CHECK (cantidad > 0),
  INDEX idx_movimiento_fecha (fecha_hora)
);

-- Datos iniciales
INSERT IGNORE INTO categorias (nombre, descripcion) VALUES
  ('Accesorios', 'Mouse, teclados, audífonos y similares'),
  ('Almacenamiento', 'Pendrives, discos y tarjetas de memoria'),
  ('Conectividad', 'Cables, adaptadores y redes'),
  ('Periféricos', 'Otros dispositivos de entrada y salida');

-- Usuario de prueba. Contraseña: Admin123 (guardada como hash)
INSERT IGNORE INTO usuarios (nombre, correo, clave) VALUES
  ('Encargado de inventario', 'encargado@tecnostock.com', '$2y$12$TeSbpMBvKyf6RJaGih3hsemPp5GbZ2laCr.KhT23G5DvW08ISfqZS');

-- Productos de prueba (TEC-002 queda con stock bajo a propósito)
INSERT IGNORE INTO productos
  (codigo, nombre, descripcion, precio, stock_actual, stock_minimo, id_categoria)
VALUES
  ('TEC-001', 'Mouse inalámbrico', 'Mouse óptico 2.4 GHz', 9990, 25, 5,
    (SELECT id_categoria FROM categorias WHERE nombre = 'Accesorios')),
  ('TEC-002', 'Pendrive 64 GB', 'USB 3.0', 6990, 3, 5,
    (SELECT id_categoria FROM categorias WHERE nombre = 'Almacenamiento')),
  ('TEC-003', 'Cable HDMI 1,5 m', 'Cable HDMI 2.0', 4990, 40, 10,
    (SELECT id_categoria FROM categorias WHERE nombre = 'Conectividad')),
  ('TEC-004', 'Audífonos con micrófono', 'Conector 3,5 mm', 14990, 12, 4,
    (SELECT id_categoria FROM categorias WHERE nombre = 'Accesorios'));
    