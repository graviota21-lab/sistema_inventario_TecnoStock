-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 01:22 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tecnostock`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`, `descripcion`, `estado`) VALUES
(1, 'Accesorios', 'Mouse, teclados, audífonos y similares', 1),
(2, 'Almacenamiento', 'Pendrives, discos y tarjetas de memoria', 1),
(3, 'Conectividad', 'Cables, adaptadores y redes', 1),
(4, 'Periféricos', 'Otros dispositivos de entrada y salida', 1);

-- --------------------------------------------------------

--
-- Table structure for table `movimientos`
--

CREATE TABLE `movimientos` (
  `id_movimiento` int(11) NOT NULL,
  `fecha_hora` datetime NOT NULL DEFAULT current_timestamp(),
  `tipo` enum('ENTRADA','SALIDA') NOT NULL,
  `cantidad` int(11) NOT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `id_producto` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ;

--
-- Dumping data for table `movimientos`
--

INSERT INTO `movimientos` (`id_movimiento`, `fecha_hora`, `tipo`, `cantidad`, `observacion`, `id_producto`, `id_usuario`) VALUES
(1, '2026-12-05 18:27:55', 'ENTRADA', 10, NULL, 1, 1),
(2, '2026-12-05 18:28:30', 'SALIDA', 5, NULL, 1, 1),
(3, '2026-12-05 18:29:19', 'SALIDA', 3, NULL, 2, 1),
(4, '2026-12-05 18:31:44', 'ENTRADA', 3, NULL, 2, 1),
(5, '2026-12-05 18:44:30', 'SALIDA', 31, NULL, 3, 1),
(6, '2026-12-05 18:44:51', 'ENTRADA', 1, NULL, 3, 1),
(7, '2026-12-05 18:45:13', 'ENTRADA', 10, NULL, 2, 1),
(8, '2026-12-05 18:45:47', 'SALIDA', 10, NULL, 2, 1),
(9, '2026-12-05 18:46:33', 'SALIDA', 1, NULL, 2, 1),
(10, '2026-12-05 19:00:48', 'ENTRADA', 1, NULL, 4, 1),
(11, '2026-12-05 19:54:09', 'ENTRADA', 10, NULL, 1, 1),
(12, '2026-12-05 19:55:09', 'SALIDA', 5, NULL, 1, 1),
(13, '2026-12-05 19:57:32', 'SALIDA', 2, NULL, 2, 1),
(14, '2026-12-05 20:02:41', 'ENTRADA', 1, NULL, 2, 1),
(15, '2026-12-05 20:04:48', 'ENTRADA', 4, NULL, 2, 1),
(16, '2026-12-05 20:05:54', 'SALIDA', 1, NULL, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock_actual` int(11) NOT NULL DEFAULT 0,
  `stock_minimo` int(11) NOT NULL DEFAULT 0,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_categoria` int(11) NOT NULL
) ;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`id_producto`, `codigo`, `nombre`, `descripcion`, `precio`, `stock_actual`, `stock_minimo`, `estado`, `fecha_registro`, `id_categoria`) VALUES
(1, 'TEC-001', 'Mouse inalámbrico', 'Mouse óptico 2.4 GHz', 990.00, 35, 5, 1, '2026-12-05 20:10:53', 3),
(2, 'TEC-002', 'Pendrive 64 GB', 'USB 3.0', 6990.00, 4, 5, 1, '2026-12-05 20:10:53', 2),
(3, 'TEC-003', 'Cable HDMI 1,5 m', 'Cable HDMI 2.0', 4990.00, 10, 10, 1, '2026-12-05 20:10:53', 3),
(4, 'TEC-004', 'Audífonos con micrófono', 'Conector 3,5 mm', 14990.00, 13, 4, 1, '2026-12-05 20:10:53', 1),
(8, 'TEC-005', 'Teclado USB', 'Teclado con conexión USB', 5000.00, 10, 1, 0, '2026-12-05 20:46:49', 1),
(9, 'TEC-006', 'Camara Web', NULL, 12990.00, 10, 3, 1, '2026-12-05 22:17:19', 4),
(11, 'TEC-008', 'Parlantes', NULL, 1000.00, 76, 6, 1, '2026-12-05 22:27:21', 1),
(12, 'TEC-009', '<script>alert(1)</script>', NULL, 990.00, 5, 1, 1, '2026-12-05 22:31:48', 3);

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `correo`, `clave`, `estado`) VALUES
(1, 'Encargado de inventario', 'encargado@tecnostock.com', '$2y$12$TeSbpMBvKyf6RJaGih3hsemPp5GbZ2laCr.KhT23G5DvW08ISfqZS', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indexes for table `movimientos`
--
ALTER TABLE `movimientos`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `fk_movimiento_producto` (`id_producto`),
  ADD KEY `fk_movimiento_usuario` (`id_usuario`),
  ADD KEY `idx_movimiento_fecha` (`fecha_hora`);

--
-- Indexes for table `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `fk_producto_categoria` (`id_categoria`),
  ADD KEY `idx_producto_nombre` (`nombre`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `movimientos`
--
ALTER TABLE `movimientos`
  MODIFY `id_movimiento` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `movimientos`
--
ALTER TABLE `movimientos`
  ADD CONSTRAINT `fk_movimiento_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`),
  ADD CONSTRAINT `fk_movimiento_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Constraints for table `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_producto_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
