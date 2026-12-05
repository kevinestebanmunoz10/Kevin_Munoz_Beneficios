-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-12-2026 a las 04:23:55
-- Versión del servidor: 10.4.32-MariaDB-log
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `kevin_munoz_beneficios`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ambiente`
--

CREATE TABLE `ambiente` (
  `id_ambiente` int(11) NOT NULL,
  `nombre_ambiente` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ambiente`
--

INSERT INTO `ambiente` (`id_ambiente`, `nombre_ambiente`) VALUES
(5, 'Ambiente 301');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignacion`
--

CREATE TABLE `asignacion` (
  `id_asignacion` int(11) NOT NULL,
  `id_postulacion` int(11) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date DEFAULT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asignacion`
--

INSERT INTO `asignacion` (`id_asignacion`, `id_postulacion`, `fecha_inicio`, `fecha_fin`, `estado`) VALUES
(1, 3, '2026-12-04', '2026-12-04', 'Finalizada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `beneficios`
--

CREATE TABLE `beneficios` (
  `id_benef` int(11) NOT NULL,
  `id_tip_beneficio` int(11) NOT NULL,
  `id_estado_benef` int(11) NOT NULL,
  `cupos_benef` int(11) NOT NULL,
  `valor_bene` decimal(12,2) DEFAULT NULL,
  `condiciones` text DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `beneficios`
--

INSERT INTO `beneficios` (`id_benef`, `id_tip_beneficio`, `id_estado_benef`, `cupos_benef`, `valor_bene`, `condiciones`, `fecha_fin`) VALUES
(3, 3, 3, 20, 150000.00, 'Estar matriculado y asistir al 80% de las sesiones', '2026-12-31'),
(4, 4, 3, 15, 80000.00, 'Residir a más de 5 km del centro de formación', '2026-12-31'),
(5, 5, 3, 10, 120000.00, 'Entregar al inicio del programa', '2027-06-30'),
(6, 6, 3, 5, 300000.00, 'Promedio académico superior a 4.0', '2026-12-31'),
(7, 7, 3, 3, 450000.00, 'No tener otro medio de transporte', '2027-06-30'),
(8, 8, 3, 2, 1500000.00, 'Uso exclusivo para actividades académicas', '2027-12-31'),
(9, 9, 3, 25, 60000.00, 'Asistir a prácticas de formación', '2026-12-31'),
(10, 10, 7, 8, 200000.00, 'Demostrar situación socioeconómica vulnerable', '2026-12-04'),
(11, 11, 3, 50, 25000.00, 'Estar activo en el programa de formación', '2027-12-31'),
(12, 12, 4, 0, 90000.00, 'Solicitud cerrada por falta de cupos', '2026-10-31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_beneficio`
--

CREATE TABLE `estado_beneficio` (
  `id_estado_benef` int(11) NOT NULL,
  `nombre_estado` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado_beneficio`
--

INSERT INTO `estado_beneficio` (`id_estado_benef`, `nombre_estado`) VALUES
(4, 'Agotado'),
(3, 'Disponible'),
(7, 'Finalizado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_solicitud`
--

CREATE TABLE `estado_solicitud` (
  `id_estado_solicitud` int(11) NOT NULL,
  `nombre_estado` varchar(30) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado_solicitud`
--

INSERT INTO `estado_solicitud` (`id_estado_solicitud`, `nombre_estado`, `descripcion`) VALUES
(1, 'Pendiente', NULL),
(2, 'Aprobada', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formacion`
--

CREATE TABLE `formacion` (
  `ficha_forma` varchar(20) NOT NULL,
  `nom_forma` varchar(100) NOT NULL,
  `nivel_forma` varchar(50) NOT NULL,
  `id_jorn_forma` int(11) NOT NULL,
  `id_ambiente` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `formacion`
--

INSERT INTO `formacion` (`ficha_forma`, `nom_forma`, `nivel_forma`, `id_jorn_forma`, `id_ambiente`) VALUES
('2500001', 'Análisis y Desarrollo de Software', 'Tecnólogo', 5, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jornada_formacion`
--

CREATE TABLE `jornada_formacion` (
  `id_jorn_forma` int(11) NOT NULL,
  `nombre_jornada` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `jornada_formacion`
--

INSERT INTO `jornada_formacion` (`id_jorn_forma`, `nombre_jornada`) VALUES
(5, 'Mañana');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `postulacion`
--

CREATE TABLE `postulacion` (
  `id_postulacion` int(11) NOT NULL,
  `documento` varchar(20) NOT NULL,
  `id_benef` int(11) NOT NULL,
  `documento_revisor` varchar(20) DEFAULT NULL,
  `fecha_postulacion` datetime NOT NULL,
  `fecha_revision` datetime DEFAULT NULL,
  `id_estado_solicitud` int(11) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta_archivo` varchar(500) NOT NULL,
  `fecha_carga` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `postulacion`
--

INSERT INTO `postulacion` (`id_postulacion`, `documento`, `id_benef`, `documento_revisor`, `fecha_postulacion`, `fecha_revision`, `id_estado_solicitud`, `nombre_archivo`, `ruta_archivo`, `fecha_carga`) VALUES
(3, '10000000001', 10, '1001234567', '2026-12-04 17:16:29', '2026-12-04 17:16:48', 2, 'postulacion_6b133bbcf35d56.37545154.pdf', 'otros/uploads/postulacion_6b133bbcf35d56.37545154.pdf', '2026-12-04 17:16:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `nombre_rol`, `descripcion`) VALUES
(1, 'Aprendiz', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_beneficio`
--

CREATE TABLE `tipo_beneficio` (
  `id_tip_beneficio` int(11) NOT NULL,
  `nombre_tipo` varchar(80) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_beneficio`
--

INSERT INTO `tipo_beneficio` (`id_tip_beneficio`, `nombre_tipo`, `descripcion`) VALUES
(3, 'Alimentación', NULL),
(4, 'Transporte', NULL),
(5, 'Kit de formación', NULL),
(6, 'Auxilio económico', NULL),
(7, 'Bicicleta', NULL),
(8, 'Computador portátil', NULL),
(9, 'Elementos de protección', NULL),
(10, 'Apoyo de sostenimiento', NULL),
(11, 'Seguro de vida', NULL),
(12, 'Dotación', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `documento` varchar(20) NOT NULL,
  `nombres_aprendiz` varchar(150) NOT NULL,
  `correo_apre` varchar(150) NOT NULL,
  `tel_apre` varchar(20) DEFAULT NULL,
  `contrasena_hash` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `estado_apre` varchar(20) NOT NULL,
  `ficha` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`documento`, `nombres_aprendiz`, `correo_apre`, `tel_apre`, `contrasena_hash`, `id_rol`, `estado_apre`, `ficha`) VALUES
('10000000001', 'Kevincho', 'kevincho123@gmail.com', '3143117271', '$2y$10$8Pox5SwTrFzfsOpuoPv/ZOPs0iP5b8pVNb4faB0XqOS6BqFDzO24u', 1, 'En formación', '2500001'),
('1001234567', 'Aprendiz de Prueba', 'aprendiz.prueba@sena.edu.co', '3001234567', '$2y$10$N/27P95JwccZvMoTwnLA5.nO58FUlLPq3n5spEadoRstuBe/2q2q2', 1, 'En formación', '2500001');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ambiente`
--
ALTER TABLE `ambiente`
  ADD PRIMARY KEY (`id_ambiente`),
  ADD UNIQUE KEY `nombre_ambiente` (`nombre_ambiente`);

--
-- Indices de la tabla `asignacion`
--
ALTER TABLE `asignacion`
  ADD PRIMARY KEY (`id_asignacion`),
  ADD UNIQUE KEY `id_postulacion` (`id_postulacion`);

--
-- Indices de la tabla `beneficios`
--
ALTER TABLE `beneficios`
  ADD PRIMARY KEY (`id_benef`),
  ADD KEY `id_tip_beneficio` (`id_tip_beneficio`),
  ADD KEY `id_estado_benef` (`id_estado_benef`);

--
-- Indices de la tabla `estado_beneficio`
--
ALTER TABLE `estado_beneficio`
  ADD PRIMARY KEY (`id_estado_benef`),
  ADD UNIQUE KEY `nombre_estado` (`nombre_estado`);

--
-- Indices de la tabla `estado_solicitud`
--
ALTER TABLE `estado_solicitud`
  ADD PRIMARY KEY (`id_estado_solicitud`),
  ADD UNIQUE KEY `nombre_estado` (`nombre_estado`);

--
-- Indices de la tabla `formacion`
--
ALTER TABLE `formacion`
  ADD PRIMARY KEY (`ficha_forma`),
  ADD KEY `id_jorn_forma` (`id_jorn_forma`),
  ADD KEY `id_ambiente` (`id_ambiente`);

--
-- Indices de la tabla `jornada_formacion`
--
ALTER TABLE `jornada_formacion`
  ADD PRIMARY KEY (`id_jorn_forma`),
  ADD UNIQUE KEY `nombre_jornada` (`nombre_jornada`);

--
-- Indices de la tabla `postulacion`
--
ALTER TABLE `postulacion`
  ADD PRIMARY KEY (`id_postulacion`),
  ADD KEY `documento` (`documento`),
  ADD KEY `id_benef` (`id_benef`),
  ADD KEY `documento_revisor` (`documento_revisor`),
  ADD KEY `id_estado_solicitud` (`id_estado_solicitud`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `tipo_beneficio`
--
ALTER TABLE `tipo_beneficio`
  ADD PRIMARY KEY (`id_tip_beneficio`),
  ADD UNIQUE KEY `nombre_tipo` (`nombre_tipo`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`documento`),
  ADD UNIQUE KEY `correo_apre` (`correo_apre`),
  ADD KEY `id_rol` (`id_rol`),
  ADD KEY `ficha` (`ficha`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ambiente`
--
ALTER TABLE `ambiente`
  MODIFY `id_ambiente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `asignacion`
--
ALTER TABLE `asignacion`
  MODIFY `id_asignacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `beneficios`
--
ALTER TABLE `beneficios`
  MODIFY `id_benef` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `estado_beneficio`
--
ALTER TABLE `estado_beneficio`
  MODIFY `id_estado_benef` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `estado_solicitud`
--
ALTER TABLE `estado_solicitud`
  MODIFY `id_estado_solicitud` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `jornada_formacion`
--
ALTER TABLE `jornada_formacion`
  MODIFY `id_jorn_forma` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `postulacion`
--
ALTER TABLE `postulacion`
  MODIFY `id_postulacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tipo_beneficio`
--
ALTER TABLE `tipo_beneficio`
  MODIFY `id_tip_beneficio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asignacion`
--
ALTER TABLE `asignacion`
  ADD CONSTRAINT `asignacion_ibfk_1` FOREIGN KEY (`id_postulacion`) REFERENCES `postulacion` (`id_postulacion`);

--
-- Filtros para la tabla `beneficios`
--
ALTER TABLE `beneficios`
  ADD CONSTRAINT `beneficios_ibfk_1` FOREIGN KEY (`id_tip_beneficio`) REFERENCES `tipo_beneficio` (`id_tip_beneficio`),
  ADD CONSTRAINT `beneficios_ibfk_2` FOREIGN KEY (`id_estado_benef`) REFERENCES `estado_beneficio` (`id_estado_benef`);

--
-- Filtros para la tabla `formacion`
--
ALTER TABLE `formacion`
  ADD CONSTRAINT `formacion_ibfk_1` FOREIGN KEY (`id_jorn_forma`) REFERENCES `jornada_formacion` (`id_jorn_forma`),
  ADD CONSTRAINT `formacion_ibfk_2` FOREIGN KEY (`id_ambiente`) REFERENCES `ambiente` (`id_ambiente`);

--
-- Filtros para la tabla `postulacion`
--
ALTER TABLE `postulacion`
  ADD CONSTRAINT `postulacion_ibfk_1` FOREIGN KEY (`documento`) REFERENCES `usuario` (`documento`),
  ADD CONSTRAINT `postulacion_ibfk_2` FOREIGN KEY (`id_benef`) REFERENCES `beneficios` (`id_benef`),
  ADD CONSTRAINT `postulacion_ibfk_3` FOREIGN KEY (`documento_revisor`) REFERENCES `usuario` (`documento`),
  ADD CONSTRAINT `postulacion_ibfk_4` FOREIGN KEY (`id_estado_solicitud`) REFERENCES `estado_solicitud` (`id_estado_solicitud`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`),
  ADD CONSTRAINT `usuario_ibfk_2` FOREIGN KEY (`ficha`) REFERENCES `formacion` (`ficha_forma`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
