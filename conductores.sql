-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3307
-- Tiempo de generación: 18-05-2026 a las 04:29:01
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `conductores`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conductores`
--

CREATE TABLE `conductores` (
  `cedula` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `tipo_licencia` varchar(10) DEFAULT NULL,
  `vehiculo_asignado` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `conductores`
--

INSERT INTO `conductores` (`cedula`, `nombre`, `correo`, `tipo_licencia`, `vehiculo_asignado`, `password`, `fecha_registro`) VALUES
('1101234567', 'Juan Perez', 'juan@correo.com', 'Tipo E', 'Sin Asignación', '$2y$10$6rSDTVOKFvy4cgrFw.lj4ug/YeCAAncvnqXjytWgeS/wgZqGhWEzS', '2026-05-17 15:33:32'),
('1104771017', 'Luis Alfredo Gutama Villalta', 'luisalfredogutama1987@gmail.com', 'Tipo G', 'Retroexcavadora New Holland B110', '$2y$10$Q7fylOh9e8UudKlJshV9s.fJmZgJhfEnMRjFMjgEpjasswRKQN1Fm', '2026-05-17 06:20:45'),
('1105665929', 'Veronica Elizabeth Cueva Cuenca', 'verito150791@gmail.com', 'Tipo C', 'Camioneta de Servicio', '$2y$10$cCPnjBV5W4PKfqz1Rs9Fnu/k27basstJm76jaSmJeR5kR6FnL43YK', '2026-05-17 16:49:37'),
('1111111111', 'Juan Carlos Alvarez', 'juanalvarez@gmail.com', 'Tipo C', 'Camioneta de Servicio', '$2y$10$HwttFSeUNqAYs5E66HQypOYGlBl2LBD4lG0Vv/PUjug1MwNoXuvne', '2026-05-17 07:23:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes_maquinaria`
--

CREATE TABLE `reportes_maquinaria` (
  `id_reporte` int(11) NOT NULL,
  `cedula_conductor` varchar(10) NOT NULL,
  `equipo` varchar(100) NOT NULL,
  `horas_trabajadas` int(11) NOT NULL,
  `novedades` text DEFAULT NULL,
  `fecha_reporte` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `conductores`
--
ALTER TABLE `conductores`
  ADD PRIMARY KEY (`cedula`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `reportes_maquinaria`
--
ALTER TABLE `reportes_maquinaria`
  ADD PRIMARY KEY (`id_reporte`),
  ADD KEY `cedula_conductor` (`cedula_conductor`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `reportes_maquinaria`
--
ALTER TABLE `reportes_maquinaria`
  MODIFY `id_reporte` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `reportes_maquinaria`
--
ALTER TABLE `reportes_maquinaria`
  ADD CONSTRAINT `reportes_maquinaria_ibfk_1` FOREIGN KEY (`cedula_conductor`) REFERENCES `conductores` (`cedula`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
