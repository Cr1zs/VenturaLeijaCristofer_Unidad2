-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-10-2025 a las 09:54:52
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
-- Base de datos: `red_social`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes`
--

CREATE TABLE `mensajes` (
  `id` int(11) NOT NULL,
  `remitente_id` int(11) NOT NULL,
  `destinatario_id` int(11) NOT NULL,
  `mensaje_cifrado` text NOT NULL,
  `enviado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mensajes`
--

INSERT INTO `mensajes` (`id`, `remitente_id`, `destinatario_id`, `mensaje_cifrado`, `enviado_en`) VALUES
(1, 4, 5, '0nxq+fp9oP+PXMq8o2BkV94Tn1pU80UkzL98lPkh8Yc=', '2025-07-14 21:19:41'),
(2, 4, 5, '0Kn+etcgVEBppyKTz/0aMIUnzVq8AEWlQePKssGyT/E=', '2025-07-15 02:28:54'),
(3, 5, 4, 'nH9b6jB+Jgm/y7N/0rOaB7DCwt+aIZMVeo4uhzNQuEEhVQwphN2D', '2025-07-15 02:29:37'),
(4, 4, 1, 'UB1jdAYBc7Sguqmje1SqEUgaGoPhNX3n2+NpVSqKYwE=', '2025-07-15 02:46:47'),
(5, 4, 7, 'TbMl5bc1UPusPrGheSXhDlPxnp76sshQiqMj54pWyCy2/Nw2MXWK6CX/qcMCV+Y9AGbzbOAs3/EM6jYl8sYl6UN29ROYNIgzpLIYXeZXyl3mrCoA6O/KyY+OAnD/vQ==', '2025-07-15 03:23:51'),
(6, 3, 5, '6rx8QKSQNVMrLAHlfByVH630mmeFzGAv68Cok1UXb/9WqghIQsU+vi0fLn8F114AkJwIUYGJQaarzoArL8UXlLDtzsLrPa98JAWjJXqqrDkDJWRUXIv1Fp0bLm+7yQ0q4Z8I5DAS1V4xq0q+2YRyfs4VMY81kWlwubtAnIDi', '2025-07-15 03:41:59'),
(7, 5, 4, 'puPYInNT6SZFv9aawdVrleH3v9jwrnIaxGUU+WRe1q8F+cEMsCzo8NotCw==', '2025-07-15 03:59:25'),
(8, 5, 4, '7GzCMsdXiHyp3cTHzVVyAZ9Kuvs5mmXR1A17TJ2HHQ==', '2025-07-15 04:03:56'),
(9, 4, 5, '6fJnI2sa32XXmqNNkThaqaG5H6HcUi4i9KU6T9z0pJkTdr817MZuZqATLVH1gZuHNeYjJDUKng==', '2025-07-15 06:17:55'),
(10, 4, 5, 'dY+uKTjXdki4nJH9EOmBCKuCGVeO2+f0C47gWA6DfetFfG/S3w==', '2025-07-15 17:29:10'),
(11, 4, 5, 'pP4eq59Evkxya29mveQJpgGrp/MeU+Hst5mVzInmsA==', '2025-07-15 17:36:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publicaciones`
--

CREATE TABLE `publicaciones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `contenido` text NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `publicaciones`
--

INSERT INTO `publicaciones` (`id`, `usuario_id`, `contenido`, `imagen`, `creado_en`) VALUES
(1, 4, 'Holaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', NULL, '2025-07-14 21:15:32'),
(2, 4, 'Holaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', NULL, '2025-07-14 21:16:52'),
(4, 4, 'Miraaa', 'uploads/publicaciones/pub_6875771dbbc4d8.12729380.jfif', '2025-07-14 21:31:09'),
(5, 4, '', 'uploads/publicaciones/pub_6875772d7dd2e7.25607445.jfif', '2025-07-14 21:31:25'),
(6, 4, 'Los principios de seguridad en el Desarrollo son los siguientes', 'uploads/publicaciones/pub_687577539e12d9.40487035.jfif', '2025-07-14 21:32:03'),
(7, 4, 'hola', NULL, '2025-07-15 02:47:39'),
(13, 5, 'aaaaaaaaaaaaaaa', NULL, '2025-07-15 03:40:33'),
(16, 5, 'Cosa', NULL, '2025-07-15 06:54:37'),
(17, 5, 'asd', 'pub_6875fb697cb666.89107982.jpg', '2025-07-15 06:55:37'),
(18, 5, 'asd', 'pub_6875fb6fba4f30.72821304.png', '2025-07-15 06:55:43'),
(20, 5, 'asd', NULL, '2025-07-15 10:21:40'),
(21, 5, 'asd', NULL, '2025-07-15 10:21:41'),
(22, 5, 'asd', NULL, '2025-07-15 10:21:42'),
(23, 4, 'Holaaa', 'pub_68768ffb8dbd58.85946998.png', '2025-07-15 17:29:31'),
(24, 4, 'hollaa', 'pub_6876901972dc21.64290368.jpg', '2025-07-15 17:30:01'),
(25, 4, 'aaaa', NULL, '2025-07-15 17:30:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `otp_secret` varchar(32) DEFAULT NULL,
  `rol` enum('usuario','editor','admin') DEFAULT 'usuario',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `password`, `otp_secret`, `rol`, `creado_en`) VALUES
(1, 'Miguel', '22040110@a.com', '$2y$10$lo7SK/MjUU67aJU3CnSE5uK9l1dDeXX/gim3URhEg2tQ1b9G1IKLm', NULL, 'admin', '2025-07-14 20:50:52'),
(3, 'Administrador', 'admin@universidad.edu', '$2y$10$eBZu4j8b2OQW53Irm2J8HePPypt4tQkL1BB97O4odMuZ91dMmgIVK', NULL, 'admin', '2025-07-14 20:58:51'),
(4, 'Cristofer Venturas', '22040@alumno.utc', '$2y$10$eZpOctaxNHJpnTvy0CqPZeVCN0HwfFTZ8iPpTiQeCdO3mYuIu0EmK', NULL, 'admin', '2025-07-14 21:11:30'),
(5, 'Arnulfo', 'Jesus@alumno.com', '$2y$10$g7E2qBHRAGxtsZCEu1rGZ.w6BfdMfpJp/HR5qlXuE6oLhz94yz1iS', NULL, 'usuario', '2025-07-14 21:17:53'),
(7, 'Cristofer Ventura Leija', '22040000@alumno.com', '$2y$10$DSCqdGgDtugIcwmzLEP8KeMP.C2KpOQrCe6Z9eGxtxHPfoc7W4vZS', NULL, 'usuario', '2025-07-15 03:04:56'),
(8, 'Cristofer', 'cristofer123@gmail.com', '$2y$10$z9z8G.S9flNL6f/160lV4eaQGLER0sUI3ScvjgmF6n2SXpRZN.f7K', NULL, 'usuario', '2025-10-20 02:45:22');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `remitente_id` (`remitente_id`),
  ADD KEY `destinatario_id` (`destinatario_id`);

--
-- Indices de la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD CONSTRAINT `mensajes_ibfk_1` FOREIGN KEY (`remitente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mensajes_ibfk_2` FOREIGN KEY (`destinatario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  ADD CONSTRAINT `publicaciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
