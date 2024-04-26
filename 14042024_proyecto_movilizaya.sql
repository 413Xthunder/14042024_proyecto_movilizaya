-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-04-2024 a las 02:49:47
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
  `puntos_regalos` decimal(8,2) NOT NULL DEFAULT 0.00,
  `fecha_inicio` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin` tinyint(1) NOT NULL DEFAULT 1,
  `premium` tinyint(1) NOT NULL DEFAULT 1,
  `activo` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `email`, `tlf`, `puntos_regalos`, `fecha_inicio`, `admin`, `premium`, `activo`) VALUES
(1, 'Alexander', 'A13042000', 'alexander.martin.lopez@gmail.com', '622151304', 0.00, '2024-04-16 16:40:44', 0, 0, 0),
(2, 'Alexander2', 'A13042000', 'alexander.martin.lopez2@gmail.com', '043151226', 0.00, '2024-03-13 17:37:12', 0, 1, 0),
(3, 'Alexander3', 'A13042000', 'alexander.martin.lopez3@gmail.com', '622304151', 10.00, '2024-03-27 17:39:49', 1, 0, 0),
(4, 'Alexander4', 'A13042000', 'alexander.martin.lopez4@gmail.com', '192387456', 0.00, '2024-05-23 18:57:51', 1, 1, 0),
(5, 'Alexander5', 'A13042000', 'alexander.martin.lopez5@gmail.com', '123456789', 0.00, '2024-05-01 10:00:00', 1, 1, 0),
(6, 'Alexander6', 'A13042000', 'alexander.martin.lopez6@gmail.com', '987654321', 5.60, '2024-05-15 13:30:00', 1, 1, 0),
(7, 'Alexander7', 'A13042000', 'alexander.martin.lopez7@gmail.com', '111222333', 0.00, '2023-05-31 16:45:00', 1, 1, 1),
(8, 'Alexander8', 'A13042000', 'alexander.martin.lopez8@gmail.com', '444555666', 0.00, '2024-06-02 07:00:00', 1, 1, 1),
(9, 'Alexander9', 'A13042000', 'alexander.martin.lopez9@gmail.com', '777888999', 0.00, '2024-06-10 09:15:00', 1, 0, 0),
(10, 'Alexander10', 'A13042000', 'alexander.martin.lopez10@gmail.com', '112233445', 0.00, '2024-06-18 12:20:00', 1, 1, 1),
(11, 'Alexander11', 'A13042000', 'alexander.martin.lopez11@gmail.com', '556677889', 0.00, '2024-06-26 14:30:00', 1, 1, 0),
(12, 'Alexander12', 'A13042000', 'alexander.martin.lopez12@gmail.com', '990011223', 0.00, '2024-06-30 17:45:00', 1, 1, 0),
(13, 'Alexander13', 'A13042000', 'alexander.martin.lopez13@gmail.com', '334455667', 0.00, '2024-07-05 08:00:00', 1, 1, 0),
(14, 'Alexander14', 'A13042000', 'alexander.martin.lopez14@gmail.com', '778899001', 0.00, '2024-07-15 10:15:00', 1, 1, 0),
(16, 'Alexander26', 'A13042000', 'alexander.martin.lopez26@gmail.com', '101010101', 0.00, '2024-08-05 07:00:00', 1, 1, 0),
(17, 'Alexander27', 'A13042000', 'alexander.martin.lopez27@gmail.com', '202020202', 0.00, '2024-08-10 09:15:00', 1, 1, 0),
(18, 'Alexander28', 'A13042000', 'alexander.martin.lopez28@gmail.com', '303030303', 0.00, '2024-08-15 12:30:00', 1, 1, 0),
(19, 'Alexander29', 'A13042000', 'alexander.martin.lopez29@gmail.com', '404040404', 0.00, '2024-08-20 14:45:00', 1, 1, 0),
(20, 'Alexander30', 'A13042000', 'alexander.martin.lopez30@gmail.com', '505050505', 0.00, '2024-08-25 17:00:00', 1, 1, 0),
(21, 'Alexander31', 'A13042000', 'alexander.martin.lopez31@gmail.com', '606060606', 0.00, '2024-08-30 19:15:00', 1, 1, 0),
(22, 'Alexander32', 'A13042000', 'alexander.martin.lopez32@gmail.com', '707070707', 0.00, '2024-08-31 21:30:00', 1, 1, 0),
(23, 'Alexander33', 'A13042000', 'alexander.martin.lopez33@gmail.com', '101010102', 40.30, '2024-09-05 07:00:00', 1, 1, 0),
(24, 'Alexander34', 'A13042000', 'alexander.martin.lopez34@gmail.com', '202020203', 0.00, '2024-09-10 09:15:00', 1, 1, 0),
(25, 'Alexander35', 'A13042000', 'alexander.martin.lopez35@gmail.com', '303030304', 0.00, '2024-09-15 12:30:00', 1, 1, 0),
(30, 'Alexander41', 'A13042000', 'alexander.martin.lopez41@gmail.com', '101410101', 0.00, '2024-12-05 08:00:00', 1, 1, 0),
(33, 'Alexander49', 'A13042000', 'alexander.martin.lopez49@gmail.com', '206020202', 0.00, '2024-12-10 10:15:00', 1, 1, 0),
(81, 'asd10', '123', 'asd10@g.com', '123435321', 0.00, '2024-04-26 00:23:20', 1, 1, 0),
(82, 'asd1', '123', 'asd1@g.com', '123111321', 0.00, '2024-04-26 00:24:08', 1, 1, 0),
(83, 'asd2', '123', 'asd2@g.com', '123222321', 0.00, '2024-04-26 00:24:34', 1, 0, 0),
(84, 'asd7', '123', 'asd7@g.com', '123777321', 0.00, '2024-04-26 00:28:26', 1, 1, 0),
(85, 'asd99', '123', 'asd99@g.com', '199888321', 0.00, '2024-04-26 00:29:20', 1, 1, 0),
(87, 'asd12', '123', 'asd12@g.com', '123112321', 0.00, '2024-04-26 00:30:23', 1, 1, 0),
(88, 'asd23', '123', 'asd23@g.com', '122323321', 0.00, '2024-04-26 00:34:51', 1, 1, 0),
(89, 'asd77', '123', 'asd77@g.com', '123776321', 0.00, '2024-04-26 00:37:33', 1, 1, 0),
(90, 'asd90', '123', 'asd90@g.com', '123903321', 0.00, '2024-04-26 00:39:20', 1, 1, 0),
(91, 'asd777', '123', 'asd777@g.com', '177723321', 0.00, '2024-04-26 00:41:04', 1, 1, 0),
(92, 'asd666', '123', 'asd666@g.com', '123123666', 0.00, '2024-04-26 00:42:20', 1, 1, 0);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
