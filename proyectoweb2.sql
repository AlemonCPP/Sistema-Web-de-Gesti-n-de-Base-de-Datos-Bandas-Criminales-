-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 25-11-2024 a las 16:20:31
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyectoweb2`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `delitos`
--

CREATE TABLE `delitos` (
  `id_delito` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `delitos`
--

INSERT INTO `delitos` (`id_delito`, `nombre`) VALUES
(1, 'Robo a persona'),
(2, 'Robo a vehículo'),
(3, 'Robo a casa habitación'),
(4, 'Robo a comercio'),
(5, 'Robo a casa habitación'),
(6, 'Robo a comercio'),
(7, 'Robo a repartidores'),
(8, 'Narcomenudeo'),
(9, 'Homicidio'),
(10, 'Extorsiones'),
(11, 'Daños');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `faltas`
--

CREATE TABLE `faltas` (
  `id_falta` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `faltas`
--

INSERT INTO `faltas` (`id_falta`, `nombre`) VALUES
(1, 'Tomar en la vía pública'),
(2, 'Riñas'),
(3, 'Consumo de drogas'),
(4, 'Daños'),
(5, 'Escandalizar');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `integrantes`
--

CREATE TABLE `integrantes` (
  `id_pandilla` int(11) NOT NULL,
  `id_integrante` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `alias` varchar(60) NOT NULL,
  `edad` int(11) NOT NULL,
  `sexo` varchar(50) NOT NULL,
  `fecha_nacimiento` varchar(50) NOT NULL,
  `url` varchar(200) NOT NULL,
  `direccion` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `integrantes`
--

INSERT INTO `integrantes` (`id_pandilla`, `id_integrante`, `nombre`, `alias`, `edad`, `sexo`, `fecha_nacimiento`, `url`, `direccion`) VALUES
(3, 1, 'yonathan', 'AKAmaru', 0, '', '', 'https://www.facebook.com/profile.php?id=100011058644820&locale=es_LA', 'Av. Venustiano Carranza 1250, Tequisquiapan, 78000 San Luis Potosí, S.L.P.'),
(3, 2, 'alejandro', 'Konanbig', 0, '', '', 'https://www.facebook.com/profile.php?id=100011058644820&locale=es_LA', 'Priv. de Cuauhtémoc 121-145, De Tequisquiapan, 78230 San Luis Potosí, S.L.P'),
(0, 3, 'yona', 'AKAmaru', 25, 'Masculino', '2024-11-13T23:50', 'https://www.facebook.com/profile.php?id=100011058644820&locale=es_LA', 'Av. Venustiano Carranza 1250, Tequisquiapan, 78000 San Luis Potosí, S.L.P.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `integrante_delitos`
--

CREATE TABLE `integrante_delitos` (
  `id_integrante` int(11) NOT NULL,
  `id_delito` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `integrante_delitos`
--

INSERT INTO `integrante_delitos` (`id_integrante`, `id_delito`) VALUES
(3, 1),
(3, 2),
(3, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `integrante_faltas`
--

CREATE TABLE `integrante_faltas` (
  `id_integrante` int(11) NOT NULL,
  `id_falta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `integrante_faltas`
--

INSERT INTO `integrante_faltas` (`id_integrante`, `id_falta`) VALUES
(3, 1),
(3, 2),
(3, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pandillas`
--

CREATE TABLE `pandillas` (
  `id_pandilla` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `zona` varchar(50) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `lider` varchar(60) NOT NULL,
  `num_integrantes` int(11) NOT NULL,
  `promedio_edad` int(11) NOT NULL,
  `horario_reunion` datetime NOT NULL,
  `peligrosidad` varchar(60) NOT NULL,
  `direccion` varchar(200) NOT NULL,
  `lugar_reunion` varchar(100) NOT NULL,
  `lat` varchar(100) NOT NULL,
  `lng` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `pandillas`
--

INSERT INTO `pandillas` (`id_pandilla`, `nombre`, `zona`, `descripcion`, `lider`, `num_integrantes`, `promedio_edad`, `horario_reunion`, `peligrosidad`, `direccion`, `lugar_reunion`, `lat`, `lng`) VALUES
(6, 'los X', 'este', 'Esta pandilla se destaca por sus conexiones con otros grupos criminales en la región, actuando como intermediarios en actividades como el tráfico de drogas y armas. Son respetados y temidos por sus re', 'Gallegos', 20, 20, '2024-10-15 23:41:00', 'baja', 'Av. Venustiano Carranza 1250, Tequisquiapan, 78000 San Luis Potosí, S.L.P.', 'Barrio de Santiago, 78049 San Luis Potosí, S.L.P.', '22.156249', ' -100.981512'),
(7, 'ELAM', 'este', 'muy malo', 'el kebin', 22, 22, '2024-11-20 23:34:00', 'baja', 'Barrio de Santiago, 78049 San Luis Potosí, S.L.P.', 'Barrio de Santiago, 78049 San Luis Potosí, S.L.P.', '22.150276320391466', '-100.99235697137759');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pandilla_delitos`
--

CREATE TABLE `pandilla_delitos` (
  `id_pandilla` int(11) NOT NULL,
  `id_delito` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pandilla_delitos`
--

INSERT INTO `pandilla_delitos` (`id_pandilla`, `id_delito`) VALUES
(6, 8),
(6, 9),
(6, 10),
(7, 1),
(7, 2),
(7, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pandilla_faltas`
--

CREATE TABLE `pandilla_faltas` (
  `id_pandilla` int(11) NOT NULL,
  `id_falta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pandilla_faltas`
--

INSERT INTO `pandilla_faltas` (`id_pandilla`, `id_falta`) VALUES
(6, 1),
(7, 2),
(7, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `usuario` varchar(60) NOT NULL,
  `password` varchar(30) NOT NULL,
  `tipo` int(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `usuario`, `password`, `tipo`) VALUES
(1, 'aleman', '182883', 1),
(2, 'alejando', '182881', 0),
(3, 'yona', '123456', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `delitos`
--
ALTER TABLE `delitos`
  ADD PRIMARY KEY (`id_delito`);

--
-- Indices de la tabla `faltas`
--
ALTER TABLE `faltas`
  ADD PRIMARY KEY (`id_falta`);

--
-- Indices de la tabla `integrantes`
--
ALTER TABLE `integrantes`
  ADD PRIMARY KEY (`id_integrante`);

--
-- Indices de la tabla `integrante_delitos`
--
ALTER TABLE `integrante_delitos`
  ADD PRIMARY KEY (`id_integrante`,`id_delito`),
  ADD KEY `id_delito` (`id_delito`);

--
-- Indices de la tabla `integrante_faltas`
--
ALTER TABLE `integrante_faltas`
  ADD PRIMARY KEY (`id_integrante`,`id_falta`),
  ADD KEY `id_falta` (`id_falta`);

--
-- Indices de la tabla `pandillas`
--
ALTER TABLE `pandillas`
  ADD PRIMARY KEY (`id_pandilla`);

--
-- Indices de la tabla `pandilla_delitos`
--
ALTER TABLE `pandilla_delitos`
  ADD PRIMARY KEY (`id_pandilla`,`id_delito`),
  ADD KEY `id_delito` (`id_delito`);

--
-- Indices de la tabla `pandilla_faltas`
--
ALTER TABLE `pandilla_faltas`
  ADD PRIMARY KEY (`id_pandilla`,`id_falta`),
  ADD KEY `id_falta` (`id_falta`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `delitos`
--
ALTER TABLE `delitos`
  MODIFY `id_delito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `faltas`
--
ALTER TABLE `faltas`
  MODIFY `id_falta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `integrantes`
--
ALTER TABLE `integrantes`
  MODIFY `id_integrante` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `pandillas`
--
ALTER TABLE `pandillas`
  MODIFY `id_pandilla` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `integrante_delitos`
--
ALTER TABLE `integrante_delitos`
  ADD CONSTRAINT `integrante_delitos_ibfk_1` FOREIGN KEY (`id_integrante`) REFERENCES `integrantes` (`id_integrante`),
  ADD CONSTRAINT `integrante_delitos_ibfk_2` FOREIGN KEY (`id_delito`) REFERENCES `delitos` (`id_delito`);

--
-- Filtros para la tabla `integrante_faltas`
--
ALTER TABLE `integrante_faltas`
  ADD CONSTRAINT `integrante_faltas_ibfk_1` FOREIGN KEY (`id_integrante`) REFERENCES `integrantes` (`id_integrante`),
  ADD CONSTRAINT `integrante_faltas_ibfk_2` FOREIGN KEY (`id_falta`) REFERENCES `faltas` (`id_falta`);

--
-- Filtros para la tabla `pandilla_delitos`
--
ALTER TABLE `pandilla_delitos`
  ADD CONSTRAINT `pandilla_delitos_ibfk_1` FOREIGN KEY (`id_pandilla`) REFERENCES `pandillas` (`id_pandilla`),
  ADD CONSTRAINT `pandilla_delitos_ibfk_2` FOREIGN KEY (`id_delito`) REFERENCES `delitos` (`id_delito`);

--
-- Filtros para la tabla `pandilla_faltas`
--
ALTER TABLE `pandilla_faltas`
  ADD CONSTRAINT `pandilla_faltas_ibfk_1` FOREIGN KEY (`id_pandilla`) REFERENCES `pandillas` (`id_pandilla`),
  ADD CONSTRAINT `pandilla_faltas_ibfk_2` FOREIGN KEY (`id_falta`) REFERENCES `faltas` (`id_falta`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
