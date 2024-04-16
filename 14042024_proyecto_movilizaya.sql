-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-04-2024 a las 21:17:24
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
-- Base de datos: `14042024_proyecto_movilizaya`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `password` varchar(300) NOT NULL,
  `email` varchar(100) NOT NULL,
  `tlf` varchar(9) NOT NULL,
  `Fecha_inicio` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `email`, `tlf`, `Fecha_inicio`, `admin`) VALUES
(1, 'Alexander', 'A13042000', 'alexander.martin.lopez@gmail.com', '622151304', '2024-04-16 16:40:44', 0),
(2, 'Alexander2', 'A13042000', 'alexander.martin.lopez2@gmail.com', '043151226', '2024-03-13 17:37:12', 0),
(3, 'Alexander3', 'A13042000', 'alexander.martin.lopez3@gmail.com', '622304151', '2024-03-27 17:39:49', 0),
(4, 'Alexander4', 'A13042000', 'alexander.martin.lopez4@gmail.com', '192387456', '2024-05-23 18:57:51', 0),
(5, 'Alexander5', 'A13042000', 'alexander.martin.lopez5@gmail.com', '123456789', '2024-05-01 10:00:00', 0),
(6, 'Alexander6', 'A13042000', 'alexander.martin.lopez6@gmail.com', '987654321', '2024-05-15 13:30:00', 0),
(7, 'Alexander7', 'A13042000', 'alexander.martin.lopez7@gmail.com', '111222333', '2023-05-31 16:45:00', 0),
(8, 'Alexander8', 'A13042000', 'alexander.martin.lopez8@gmail.com', '444555666', '2024-06-02 07:00:00', 0),
(9, 'Alexander9', 'A13042000', 'alexander.martin.lopez9@gmail.com', '777888999', '2024-06-10 09:15:00', 0),
(10, 'Alexander10', 'A13042000', 'alexander.martin.lopez10@gmail.com', '112233445', '2024-06-18 12:20:00', 0),
(11, 'Alexander11', 'A13042000', 'alexander.martin.lopez11@gmail.com', '556677889', '2024-06-26 14:30:00', 0),
(12, 'Alexander12', 'A13042000', 'alexander.martin.lopez12@gmail.com', '990011223', '2024-06-30 17:45:00', 0),
(13, 'Alexander13', 'A13042000', 'alexander.martin.lopez13@gmail.com', '334455667', '2024-07-05 08:00:00', 0),
(14, 'Alexander14', 'A13042000', 'alexander.martin.lopez14@gmail.com', '778899001', '2024-07-15 10:15:00', 0),
(16, 'Alexander26', 'A13042000', 'alexander.martin.lopez26@gmail.com', '101010101', '2024-08-05 07:00:00', 0),
(17, 'Alexander27', 'A13042000', 'alexander.martin.lopez27@gmail.com', '202020202', '2024-08-10 09:15:00', 0),
(18, 'Alexander28', 'A13042000', 'alexander.martin.lopez28@gmail.com', '303030303', '2024-08-15 12:30:00', 0),
(19, 'Alexander29', 'A13042000', 'alexander.martin.lopez29@gmail.com', '404040404', '2024-08-20 14:45:00', 0),
(20, 'Alexander30', 'A13042000', 'alexander.martin.lopez30@gmail.com', '505050505', '2024-08-25 17:00:00', 0),
(21, 'Alexander31', 'A13042000', 'alexander.martin.lopez31@gmail.com', '606060606', '2024-08-30 19:15:00', 0),
(22, 'Alexander32', 'A13042000', 'alexander.martin.lopez32@gmail.com', '707070707', '2024-08-31 21:30:00', 0),
(23, 'Alexander33', 'A13042000', 'alexander.martin.lopez33@gmail.com', '101010102', '2024-09-05 07:00:00', 0),
(24, 'Alexander34', 'A13042000', 'alexander.martin.lopez34@gmail.com', '202020203', '2024-09-10 09:15:00', 0),
(25, 'Alexander35', 'A13042000', 'alexander.martin.lopez35@gmail.com', '303030304', '2024-09-15 12:30:00', 0),
(30, 'Alexander41', 'A13042000', 'alexander.martin.lopez41@gmail.com', '101410101', '2024-12-05 08:00:00', 1),
(33, 'Alexander49', 'A13042000', 'alexander.martin.lopez49@gmail.com', '206020202', '2024-12-10 10:15:00', 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `tlf` (`tlf`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
