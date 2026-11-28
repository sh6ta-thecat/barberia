-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2026 a las 16:02:41
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `barberia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `barbero`
--

CREATE TABLE `barbero` (
  `id_barbero` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `especialidad` varchar(120) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `barbero`
--

INSERT INTO `barbero` (`id_barbero`, `id_usuario`, `especialidad`, `foto`, `bio`) VALUES
(1, 2, 'Cortes clásicos', NULL, 'Especialista en fade y clásicos'),
(2, 3, 'Barba y afeitado', NULL, 'Experto en perfilado de barba'),
(3, 4, 'Diseño y color', NULL, 'Tendencias y colorimetría');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bloqueo_barbero`
--

CREATE TABLE `bloqueo_barbero` (
  `id_bloqueo` int(10) UNSIGNED NOT NULL,
  `id_barbero` int(10) UNSIGNED NOT NULL,
  `fecha_inicio` datetime NOT NULL,
  `fecha_fin` datetime NOT NULL,
  `motivo` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cita`
--

CREATE TABLE `cita` (
  `id_cita` int(10) UNSIGNED NOT NULL,
  `id_cliente` int(10) UNSIGNED NOT NULL,
  `id_barbero` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `estado` enum('pendiente','confirmada','atendida','cancelada','no_asistio') NOT NULL DEFAULT 'pendiente',
  `notas` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cita`
--

INSERT INTO `cita` (`id_cita`, `id_cliente`, `id_barbero`, `fecha`, `hora_inicio`, `hora_fin`, `estado`, `notas`, `created_at`, `updated_at`) VALUES
(1, 5, 2, '2026-12-03', '11:00:00', '11:30:00', 'pendiente', NULL, '2026-11-28 06:09:43', '2026-11-28 06:09:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cita_servicio`
--

CREATE TABLE `cita_servicio` (
  `id_cita` int(10) UNSIGNED NOT NULL,
  `id_servicio` int(10) UNSIGNED NOT NULL,
  `precio_aplicado` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cita_servicio`
--

INSERT INTO `cita_servicio` (`id_cita`, `id_servicio`, `precio_aplicado`) VALUES
(1, 1, 25.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horario_barbero`
--

CREATE TABLE `horario_barbero` (
  `id_horario` int(10) UNSIGNED NOT NULL,
  `id_barbero` int(10) UNSIGNED NOT NULL,
  `dia_semana` tinyint(3) UNSIGNED NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `horario_barbero`
--

INSERT INTO `horario_barbero` (`id_horario`, `id_barbero`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES
(1, 1, 1, '09:00:00', '19:00:00'),
(2, 2, 1, '09:00:00', '19:00:00'),
(3, 3, 1, '09:00:00', '19:00:00'),
(4, 1, 2, '09:00:00', '19:00:00'),
(5, 2, 2, '09:00:00', '19:00:00'),
(6, 3, 2, '09:00:00', '19:00:00'),
(7, 1, 3, '09:00:00', '19:00:00'),
(8, 2, 3, '09:00:00', '19:00:00'),
(9, 3, 3, '09:00:00', '19:00:00'),
(10, 1, 4, '09:00:00', '19:00:00'),
(11, 2, 4, '09:00:00', '19:00:00'),
(12, 3, 4, '09:00:00', '19:00:00'),
(13, 1, 5, '09:00:00', '19:00:00'),
(14, 2, 5, '09:00:00', '19:00:00'),
(15, 3, 5, '09:00:00', '19:00:00'),
(16, 1, 6, '09:00:00', '14:00:00'),
(17, 2, 6, '09:00:00', '14:00:00'),
(18, 3, 6, '09:00:00', '14:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio`
--

CREATE TABLE `servicio` (
  `id_servicio` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `duracion_min` smallint(5) UNSIGNED NOT NULL,
  `categoria` varchar(60) DEFAULT 'general',
  `imagen` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicio`
--

INSERT INTO `servicio` (`id_servicio`, `nombre`, `descripcion`, `precio`, `duracion_min`, `categoria`, `imagen`, `activo`) VALUES
(1, 'Corte clásico', 'Corte de cabello con tijera y máquina', 25.00, 30, 'cabello', 'corte-clasico.jpg', 1),
(2, 'Corte + barba', 'Corte de cabello y perfilado de barba', 40.00, 45, 'combo', 'corte-barba.jpg', 1),
(3, 'Afeitado navaja', 'Afeitado tradicional con navaja y toalla caliente', 20.00, 20, 'barba', 'afeitado.jpg', 1),
(4, 'Perfilado de barba', 'Diseño y perfilado de barba', 18.00, 20, 'barba', 'perfilado.jpg', 1),
(5, 'Corte niño', 'Corte para menores de 12 años', 18.00, 25, 'cabello', 'corte-nino.jpg', 1),
(6, 'Coloración', 'Tinte o coloración de cabello', 60.00, 60, 'color', 'coloracion.jpg', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('admin','barbero','cliente') NOT NULL DEFAULT 'cliente',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `email`, `telefono`, `password_hash`, `rol`, `activo`, `fecha_registro`) VALUES
(1, 'Administrador', 'admin@barberia.local', '999000001', '$2y$10$QT3dVcUf44MBLzPvoWbZd.FzmjqDw7Ehx0zbyVP597zR5VT0QLBai', 'admin', 1, '2026-11-20 17:44:11'),
(2, 'Carlos Ramírez', 'carlos@barberia.local', '999000002', '$2y$10$7.Ym1775A408OmwGpiZyhuzmr41V233SurYtg3eAycIhUNXRNqEhu', 'barbero', 1, '2026-11-20 17:44:12'),
(3, 'Luis Torres', 'luis@barberia.local', '999000003', '$2y$10$moWHv4JTY0RRe8EmWZ1QQef97F3Dtdn4nHpS5aJ40EWUT0go4KYkK', 'barbero', 1, '2026-11-20 17:44:12'),
(4, 'Miguel Sánchez', 'miguel@barberia.local', '999000004', '$2y$10$lSKsTNs2CBaYWnmpN1fpke0wlCXQof0x4TZnGdiKXuV2oOGtFdHWu', 'barbero', 1, '2026-11-20 17:44:12'),
(5, 'gato', 'a@gmail.com', '123456789', '$2y$10$GDHqDsthMmap3RqYABI2bO.H0Tb1Fk6T20pAT/v7HA3qYbBASeM1S', 'cliente', 1, '2026-11-28 06:08:43');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `barbero`
--
ALTER TABLE `barbero`
  ADD PRIMARY KEY (`id_barbero`),
  ADD UNIQUE KEY `uk_barbero_usuario` (`id_usuario`);

--
-- Indices de la tabla `bloqueo_barbero`
--
ALTER TABLE `bloqueo_barbero`
  ADD PRIMARY KEY (`id_bloqueo`),
  ADD KEY `idx_bloqueo_rango` (`id_barbero`,`fecha_inicio`,`fecha_fin`);

--
-- Indices de la tabla `cita`
--
ALTER TABLE `cita`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `idx_cita_barbero_fecha` (`id_barbero`,`fecha`),
  ADD KEY `idx_cita_cliente` (`id_cliente`),
  ADD KEY `idx_cita_estado` (`estado`);

--
-- Indices de la tabla `cita_servicio`
--
ALTER TABLE `cita_servicio`
  ADD PRIMARY KEY (`id_cita`,`id_servicio`),
  ADD KEY `fk_cs_servicio` (`id_servicio`);

--
-- Indices de la tabla `horario_barbero`
--
ALTER TABLE `horario_barbero`
  ADD PRIMARY KEY (`id_horario`),
  ADD UNIQUE KEY `uk_horario_barbero_dia` (`id_barbero`,`dia_semana`);

--
-- Indices de la tabla `servicio`
--
ALTER TABLE `servicio`
  ADD PRIMARY KEY (`id_servicio`),
  ADD KEY `idx_servicio_activo` (`activo`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `uk_usuario_email` (`email`),
  ADD UNIQUE KEY `uk_usuario_telefono` (`telefono`),
  ADD KEY `idx_usuario_rol` (`rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `barbero`
--
ALTER TABLE `barbero`
  MODIFY `id_barbero` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `bloqueo_barbero`
--
ALTER TABLE `bloqueo_barbero`
  MODIFY `id_bloqueo` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cita`
--
ALTER TABLE `cita`
  MODIFY `id_cita` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `horario_barbero`
--
ALTER TABLE `horario_barbero`
  MODIFY `id_horario` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `servicio`
--
ALTER TABLE `servicio`
  MODIFY `id_servicio` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `barbero`
--
ALTER TABLE `barbero`
  ADD CONSTRAINT `fk_barbero_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `bloqueo_barbero`
--
ALTER TABLE `bloqueo_barbero`
  ADD CONSTRAINT `fk_bloqueo_barbero` FOREIGN KEY (`id_barbero`) REFERENCES `barbero` (`id_barbero`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `cita`
--
ALTER TABLE `cita`
  ADD CONSTRAINT `fk_cita_barbero` FOREIGN KEY (`id_barbero`) REFERENCES `barbero` (`id_barbero`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cita_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `usuario` (`id_usuario`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `cita_servicio`
--
ALTER TABLE `cita_servicio`
  ADD CONSTRAINT `fk_cs_cita` FOREIGN KEY (`id_cita`) REFERENCES `cita` (`id_cita`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cs_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicio` (`id_servicio`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `horario_barbero`
--
ALTER TABLE `horario_barbero`
  ADD CONSTRAINT `fk_horario_barbero` FOREIGN KEY (`id_barbero`) REFERENCES `barbero` (`id_barbero`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
