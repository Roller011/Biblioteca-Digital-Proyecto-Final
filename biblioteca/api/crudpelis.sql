-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-12-2025 a las 12:36:55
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
-- Base de datos: `crudpelis`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `peliculas`
--

CREATE TABLE `peliculas` (
  `id` int(11) NOT NULL,
  `titulo` text NOT NULL,
  `genero` text NOT NULL,
  `año` int(11) NOT NULL,
  `descripcion` text NOT NULL,
  `imagen` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `peliculas`
--

INSERT INTO `peliculas` (`id`, `titulo`, `genero`, `año`, `descripcion`, `imagen`) VALUES
(2, 'Rocky Balboa', 'Deportes', 2006, 'El plan del retirado Rocky de regresar a los cuadriláteros para algunos combates de poca importancia termina en una pelea contra el campeón mundial de los pesos pesados.', '494ee5d1661a596329fa95524f2ef1d7.jpg'),
(3, 'Rocky II', 'Deportes', 1979, 'Rocky disfruta su reciente fama, pero los gastos lo llevan a la compañía en la que trabajaba anteriormente. Sumido en la más completa pobreza, debe aceptar un nuevo combate contra Apollo Creed, aunque corre el riesgo de perder la vista.', 'https://m.media-amazon.com/images/I/5190Z57CJPL._AC_UF894,1000_QL80_.jpg'),
(4, 'Stranger Things', 'Suspenso', 2016, 'Cuando un niño desaparece, sus amigos, la familia y la policía se ven envueltos en una serie de eventos misteriosos al tratar de encontrarlo. Su ausencia coincide con el avistamiento de una criatura terrorífica y la aparición de una extraña niña.', 'https://pics.filmaffinity.com/stranger_things-875025085-large.jpg'),
(5, 'Jujutsu Kaisen', 'Shonen', 2020, 'Jujutsu Kaisen sigue a Yuji Itadori, un estudiante con fuerza sobrehumana que se convierte en el recipiente de Ryomen Sukuna, un poderoso espíritu maldito, después de ingerir uno de sus dedos. Para controlar a Sukuna y evitar que cause más daño, Yuji debe unirse a una organización de hechiceros y entrenar para usar la energía maldita y combatir otras maldiciones.', 'https://tickets-static-content.cinepolis.com/pimcore/9977/assets/Mexico/Tickets/Movies/JuJutsuKaisenEjecucion/Es/JJKE_720x1022_50/resource.jpg'),
(6, 'El hombre araña', 'Acción', 2002, 'Narra la historia de Peter Parker, un estudiante tímido que, tras ser picado por una araña genéticamente modificada, adquiere superpoderes. Inicialmente, usa sus habilidades para su beneficio personal, pero tras la muerte de su tío Ben, decide usar sus nuevos poderes para luchar contra el crimen como el héroe enmascarado Spider-Man.', 'https://m.media-amazon.com/images/I/81Ar4th8xWL.jpg');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `peliculas`
--
ALTER TABLE `peliculas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `peliculas`
--
ALTER TABLE `peliculas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
