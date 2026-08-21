-- phpMyAdmin SQL Dump
-- Base de datos: `inventario_fares`
-- Tabla: `clientes`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `clientes` (
  `idcli` int(11) NOT NULL,
  `nomcli` text NOT NULL,
  `direccli` text DEFAULT NULL,
  `telres_cli` text DEFAULT NULL,
  `telcel_cli` text DEFAULT NULL,
  `email_cli` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `clientes` (`idcli`, `nomcli`, `direccli`, `telres_cli`, `telcel_cli`, `email_cli`) VALUES
(1, 'Gisselle', 'Barrio Lourdes', '12345678', '87654321', 'rix@gmail.com'),
(2, 'Carlos Martínez', 'Colonia Kennedy', '22334455', '96345678', 'carlos.martinez@gmail.com'),
(3, 'Ana López', 'Res. Las Colinas', '22456789', '99887766', 'ana.lopez@gmail.com'),
(4, 'Roberto Díaz', 'Barrio Guanacaste', '22567890', '98765432', 'roberto.diaz@gmail.com'),
(5, 'María Fernández', 'Colonia Palmira', '22678901', '97456123', 'maria.fernandez@gmail.com'),
(6, 'Jorge Ramírez', 'Barrio Morazán', '22789012', '96234578', 'jorge.ramirez@gmail.com'),
(7, 'Luisa Cáceres', 'Colonia Miraflores', '22890123', '95123467', 'luisa.caceres@gmail.com'),
(8, 'Fernando Ortiz', 'Res. El Trapiche', '22901234', '94789123', 'fernando.ortiz@gmail.com');

ALTER TABLE `clientes`
  ADD PRIMARY KEY (`idcli`);

ALTER TABLE `clientes`
  MODIFY `idcli` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;
