-- phpMyAdmin SQL Dump
-- Base de datos: `inventario_fares`
-- Tabla: `inventario`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `inventario` (
  `codigo` int(11) NOT NULL,
  `nom_producto` text NOT NULL,
  `costo` decimal(11,2) NOT NULL,
  `porc_venta` int(3) NOT NULL,
  `precio_venta` decimal(11,2) NOT NULL,
  `imagen` text NOT NULL,
  `stock` int(11) NOT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `inventario` (`codigo`, `nom_producto`, `costo`, `porc_venta`, `precio_venta`, `imagen`, `stock`, `fecha`) VALUES
(100, 'Cuaderno universitario 100 hojas', 25.00, 40, 35.00, '', 50, '2026-01-15'),
(101, 'Libro de Español 3er grado', 80.00, 30, 104.00, '', 20, '2026-01-15'),
(102, 'Libro de Matemáticas 6to grado', 95.00, 30, 123.50, '', 15, '2026-01-20'),
(103, 'Caja de lápices de colores', 60.00, 45, 87.00, '', 30, '2026-02-01');

ALTER TABLE `inventario`
  ADD PRIMARY KEY (`codigo`);
COMMIT;
