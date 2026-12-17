-- phpMyAdmin SQL Dump
-- version 3.4.4
-- http://www.phpmyadmin.net
--
-- Servidor: mysql.webcindario.com
-- Tiempo de generación: 18-02-2024 a las 01:57:16
-- Versión del servidor: 5.7.30
-- Versión de PHP: 5.6.40-65+0~20230409.73+debian11~1.gbp473a1b

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `chamyburguereats`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comidas`
--

CREATE TABLE IF NOT EXISTS `comidas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipoComida` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Volcado de datos para la tabla `comidas`
--

INSERT INTO `comidas` (`id`, `tipoComida`) VALUES
(1, 'Hamburguesas'),
(2, 'Pastas'),
(3, 'Entradas y snacks'),
(4, 'Bebidas'),
(5, 'Desayunos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `infoBebidas`
--

CREATE TABLE IF NOT EXISTS `infoBebidas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_comida` int(11) DEFAULT NULL,
  `tipo` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci DEFAULT NULL,
  `precio` decimal(5,2) DEFAULT NULL,
  `descripcion` text CHARACTER SET utf8 COLLATE utf8_spanish_ci,
  PRIMARY KEY (`id`),
  KEY `id_comida` (`id_comida`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11 ;

--
-- Volcado de datos para la tabla `infoBebidas`
--

INSERT INTO `infoBebidas` (`id`, `id_comida`, `tipo`, `precio`, `descripcion`) VALUES
(1, 4, 'SODAS', NULL, 'Bebida refrescante a base de frutas y agua mineral.'),
(2, 4, 'LIMONADA ELÉCTRICA', NULL, 'Soda elaborada con fresas, menta, limón y blue curacao.'),
(3, 4, 'HORCHATA DE CAFÉ', NULL, 'Horchata artesanal con café espresso de la casa.'),
(4, 4, 'EMBOTELLADOS', '25.00', ''),
(5, 4, 'HORCHATA ESPECIAL', NULL, 'Horchata artesanal con base de leche, Nuez, Fresas, Arándano, Rompope y Canela.'),
(6, 4, 'CHAMIGOMAS', '65.00', 'Bebida artesanal a base de hielo triturado, fruta, chamoy y salsa de tamarindo.'),
(7, 4, 'CHAMIGOMAS ESPECIALES', '75.00', 'DIABLITO: Tamarindo, Limón y Chile picoso. VAMPIRO: Fresa, Uva y Limón.'),
(8, 4, 'MACHACADOS', '65.00', 'Bebida artesanal a base de hielo triturado, fruta, canela, leche condensada y leche evaporada.'),
(9, 4, 'MACHACADOS ESPECIALES', '80.00', 'SABORES: CHOCOPLATANO, FRESA CON QUESO DE BOLA, QUESO DE BOLA.\r\nOPCIONES ESPECIALES:\r\nGLORIA: Plátano y Rompope.\r\nBESO DE ÁNGEL: Durazno, Rompope y Vainilla.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `infoBebidasPlus`
--

CREATE TABLE IF NOT EXISTS `infoBebidasPlus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_comida` int(11) DEFAULT NULL,
  `tipo` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci DEFAULT NULL,
  `precio` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_comida` (`id_comida`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=30 ;

--
-- Volcado de datos para la tabla `infoBebidasPlus`
--

INSERT INTO `infoBebidasPlus` (`id`, `id_comida`, `tipo`, `precio`) VALUES
(1, 4, 'ESPRESSO', '30.00'),
(2, 4, 'ESPRESSO DOBLE', '40.00'),
(3, 4, 'AMERICANO REFIL', '55.00'),
(4, 4, 'CAPUCHINO', '55.00'),
(5, 4, 'MOKA', '60.00'),
(6, 4, 'BAILEYS', '70.00'),
(7, 4, 'FERRERO', '80.00'),
(8, 4, 'CHOCOLATE', '70.00'),
(9, 4, 'CHOCOLATE', '70.00'),
(10, 4, 'TE', '50.00'),
(11, 4, 'CLASICO', '65.00'),
(12, 4, 'CHOCOLATE ABUELITA', '70.00'),
(13, 4, 'CHICLE ROSA', '65.00'),
(14, 4, 'CHICLE AZUL', '65.00'),
(15, 4, 'FRESA', '70.00'),
(16, 4, 'QUESO DE BOLA', '75.00'),
(17, 4, 'MAZAPÁN', '70.00'),
(18, 4, 'GANSITO', '75.00'),
(19, 4, 'PINGÜINO', '75.00'),
(20, 4, 'BUBULUBU', '75.00'),
(21, 4, 'CHOCOROLES', '75.00'),
(22, 4, 'CHOCORETAS', '75.00'),
(23, 4, 'KAHLUA', '80.00'),
(24, 4, 'ROMPOPE', '80.00'),
(25, 4, 'COOKIES AND CREAM', '75.00'),
(26, 4, 'BAILEYS', '80.00'),
(27, 4, 'FERRERO', '80.00'),
(28, 4, 'MAGNUM', '85.00'),
(29, 4, 'KINDER', '85.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `infoDesayunos`
--

CREATE TABLE IF NOT EXISTS `infoDesayunos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_comida` int(11) DEFAULT NULL,
  `tipoDesayuno` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci DEFAULT NULL,
  `precio` decimal(5,2) DEFAULT NULL,
  `descripcion` text CHARACTER SET utf8 COLLATE utf8_spanish_ci,
  PRIMARY KEY (`id`),
  KEY `id_comida` (`id_comida`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Volcado de datos para la tabla `infoDesayunos`
--

INSERT INTO `infoDesayunos` (`id`, `id_comida`, `tipoDesayuno`, `precio`, `descripcion`) VALUES
(1, 5, 'ENMOLADAS', '85.00', 'Orden de 4 enmoladas de pollo deshebrado, queso, crema y cebolla.'),
(2, 5, 'SUIZAS', '85.00', 'Orden de 4 Suizas rellenas de pollo, gratinadas con queso manchego.'),
(3, 5, 'SANDWICH CLUB', '110.00', 'Sandwich relleno de pollo deshebrado, jamón, queso manchego, huevo, salchicha, lechuga, tomate y cebolla. Acompañado de papas.'),
(4, 5, 'HOT CAKES', '80.00', 'Orden de 3 Hot Cakes acompañados de fruta picada y toping a elegir.'),
(5, 5, 'WAFFLE SÁNDWICH', '110.00', 'Waffle relleno de jamón y queso, acompañado de lechuga, tomate, cebolla, aderezo y papas.'),
(6, 5, 'CHILAQUILES', NULL, 'Tortilla dorada bañada en salsa verde o roja, acompañado de queso, crema y cebolla. \nCON POLLO 90\nCON HUEVO 90\nCON ARRACHERA 150'),
(7, 5, 'MOLLETES', '90.00', 'Orden de 3 molletes gratinados con choriqueso, acompañados de salsa mexicana.'),
(8, 5, 'LICUADOS', '65.00', ''),
(9, 5, 'PLATO DE FRUTAS', '75.00', 'Plato de frutas con Yogurt y frutos secos.'),
(10, 5, 'ENSALADA ITALIANA', '150.00', 'Queso panela, tomate cherry, pollo a la plancha, pasta, crotones y mix de lechuga.'),
(11, 5, 'ENSALADA DE PERA CON QUESO', '160.00', 'Pera, queso Roquefort o Queso azúl, lascas de queso Adam, tomate, Nuez y mix de lechuga.'),
(12, 5, 'ENSALADA DE PERA CON QUESO', '160.00', 'Pera, queso Roquefort o Queso azúl, lascas de queso Adam, tomate, Nuez y mix de lechuga.'),
(13, 5, 'ENSALADA KIWI', '110.00', 'Mix de lechuga acompañado de kiwi, cebolla, zanahoria, tomate y queso manchego. Se sirve con pollo a la plancha, crotones, aderezo y vinagreta de miel.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `infoEntradas`
--

CREATE TABLE IF NOT EXISTS `infoEntradas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_comida` int(11) DEFAULT NULL,
  `tipoEntrada` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci DEFAULT NULL,
  `precio` decimal(5,2) DEFAULT NULL,
  `descripción` text CHARACTER SET utf8 COLLATE utf8_spanish_ci,
  PRIMARY KEY (`id`),
  KEY `id_comida` (`id_comida`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11 ;

--
-- Volcado de datos para la tabla `infoEntradas`
--

INSERT INTO `infoEntradas` (`id`, `id_comida`, `tipoEntrada`, `precio`, `descripción`) VALUES
(1, 3, 'PANINIS', NULL, 'POLLO A LA PLANCHA 125,\nQUESOS 125,\nVEGETARIANO 110'),
(2, 3, 'ALITAS', '150.00', 'Orden de 10 alitas, acompañadas de zanahoria y aderezo de la casa.'),
(3, 3, 'HOT DOG', NULL, '\nCLÁSICO 30,\nCON PAPAS 50,\nCON QUESO 50,\nHAWAIANO 50,\nCHAMPIÑÓN CON QUESO 65,\nARRACHERA 85.'),
(4, 3, 'BONELESS', '160.00', '10 PIEZAS DE BOLITAS DE PECHUGA DE POLLO CRUJIENTES.'),
(5, 3, 'PAPAS GAJO ESPECIAL', '200.00', 'Gratinadas con queso, acompañadas con Arrachera o Pollo y guarnición de guacamole.'),
(6, 3, 'SALCHIPAPAS', '70.00', ''),
(7, 3, 'PAPAS GAJO', '100.00', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `infoHamburguesa`
--

CREATE TABLE IF NOT EXISTS `infoHamburguesa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_comida` int(11) DEFAULT NULL,
  `tipoHamburguesa` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci DEFAULT NULL,
  `precio` decimal(5,2) DEFAULT NULL,
  `ingredientes` text CHARACTER SET utf8 COLLATE utf8_spanish_ci,
  PRIMARY KEY (`id`),
  KEY `id_comida` (`id_comida`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Volcado de datos para la tabla `infoHamburguesa`
--

INSERT INTO `infoHamburguesa` (`id`, `id_comida`, `tipoHamburguesa`, `precio`, `ingredientes`) VALUES
(1, 1, 'CHAMY BURGUER''S', '170.00', 'Hamburguesa triple con salchicha, tocino, queso, champiñones, pimientos, piña, cebolla caramelizada, lechuga y tomate.'),
(2, 1, 'CAMARÓN', '200.00', 'Camarones gratinados con queso Manchego, acompañado de guacamole y tocino.'),
(3, 1, 'MAR Y TIERRA', '230.00', 'Camarones gratinados y jugosa carne de la casa con queso Manchego, acompañado de guacamole y tocino'),
(4, 1, 'CLÁSICA', '90.00', '100gr. de Carne de la casa, Jamón de pavo, queso Manchego y vegetales.'),
(5, 1, 'SALCHICHA', '95.00', '100gr. de Carne de la casa, salchicha, jamón de pavo, queso Manchego y vegetales.'),
(6, 1, 'HAWAIANA', '100.00', '100gr. de Carne de la casa, Piña asada, jamón de pavo, queso Manchego y vegetales'),
(7, 1, 'POLLO A LA PLANCHA', '120.00', '100gr. de Fajitas de pollo, pimientos y cebolla salteada, jamón de pavo, queso Manchego y vegetales.'),
(8, 1, 'POLLO CRUJI', '125.00', '120gr. de Pechuga de pollo crujiente, ensalada de zanahoria, jamón queso y vegetales.'),
(9, 1, 'TEX MEX', '130.00', '200gr. de Carne de la casa, tocino, jamón de pavo, queso manchego, salsa BBQ y vegetales.'),
(10, 1, 'SALSA DE QUESOS', '130.00', '200gr. de Carne de la casa bañada en nuestra salsa de quesos, tocino, jamón de pavo, queso manchego y vegetales.'),
(11, 1, 'HAMBURGUESA DOBLE', '130.00', '200gr. de Carne de la casa, tocino, jamón de pavo, queso manchego y vegetales.'),
(12, 1, 'ARRACHERA', '170.00', '200gr. de jugosa Arrachera, acompañado de pimientos y cebolla salteada, jamón, queso, aguacate y lechuga.'),
(13, 1, 'CHEESE BURGER', '150.00', '200gr. de Carne rellena de queso amarillo, gratinada en más queso y acompañada de tocino, jamón de pavo, aros de cebolla y lechuga.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `infoPastas`
--

CREATE TABLE IF NOT EXISTS `infoPastas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_comida` int(11) DEFAULT NULL,
  `tipoPasta` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci DEFAULT NULL,
  `precio` decimal(5,2) DEFAULT NULL,
  `descripcion` text CHARACTER SET utf8 COLLATE utf8_spanish_ci,
  PRIMARY KEY (`id`),
  KEY `id_comida` (`id_comida`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Volcado de datos para la tabla `infoPastas`
--

INSERT INTO `infoPastas` (`id`, `id_comida`, `tipoPasta`, `precio`, `descripcion`) VALUES
(1, 2, 'CON CAMARONES AL AJILLO', '230.00', ''),
(2, 2, 'BOLOÑESA', '150.00', ''),
(3, 2, 'POBLANA', NULL, '150 CON POLLO ~ 190 CON ARRACHERA\r\nDeliciosa salsa de chiles poblanos. [no pica].'),
(4, 2, 'A LOS TRES QUESOS', NULL, '150 CON POLLO ~ 190 CON ARRACHERA \r\nDeliciosa salsa preparada con queso crema, Gouda y queso Adam holandes.'),
(5, 2, 'CREMA ENCHIPOTLADA', NULL, '150 CON POLLO ~ 190 CON ARRACHERA \r\nDeliciosa salsa preparada con chipotle y queso Gouda.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mesas`
--

CREATE TABLE IF NOT EXISTS `mesas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `disponible` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=13 ;

--
-- Volcado de datos para la tabla `mesas`
--

INSERT INTO `mesas` (`id`, `disponible`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `infoBebidas`
--
ALTER TABLE `infoBebidas`
  ADD CONSTRAINT `infoBebidas_ibfk_1` FOREIGN KEY (`id_comida`) REFERENCES `comidas` (`id`);

--
-- Filtros para la tabla `infoBebidasPlus`
--
ALTER TABLE `infoBebidasPlus`
  ADD CONSTRAINT `infoBebidasPlus_ibfk_1` FOREIGN KEY (`id_comida`) REFERENCES `comidas` (`id`);

--
-- Filtros para la tabla `infoDesayunos`
--
ALTER TABLE `infoDesayunos`
  ADD CONSTRAINT `infoDesayunos_ibfk_1` FOREIGN KEY (`id_comida`) REFERENCES `comidas` (`id`);

--
-- Filtros para la tabla `infoEntradas`
--
ALTER TABLE `infoEntradas`
  ADD CONSTRAINT `infoEntradas_ibfk_1` FOREIGN KEY (`id_comida`) REFERENCES `comidas` (`id`);

--
-- Filtros para la tabla `infoHamburguesa`
--
ALTER TABLE `infoHamburguesa`
  ADD CONSTRAINT `infoHamburguesa_ibfk_1` FOREIGN KEY (`id_comida`) REFERENCES `comidas` (`id`);

--
-- Filtros para la tabla `infoPastas`
--
ALTER TABLE `infoPastas`
  ADD CONSTRAINT `infoPastas_ibfk_1` FOREIGN KEY (`id_comida`) REFERENCES `comidas` (`id`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
