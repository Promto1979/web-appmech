-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-08-2025 a las 14:37:47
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
-- Base de datos: `mechanix_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bitacora_usuarios`
--

CREATE TABLE `bitacora_usuarios` (
  `id_bitacora` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `accion` varchar(100) DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `ip_usuario` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `bitacora_usuarios`
--

INSERT INTO `bitacora_usuarios` (`id_bitacora`, `id_usuario`, `accion`, `fecha`, `ip_usuario`) VALUES
(1, 1, 'Inicio de sesión', '2025-06-16 12:32:53', '192.168.1.10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre_cliente` varchar(100) DEFAULT NULL,
  `apellido_cliente` varchar(100) DEFAULT NULL,
  `documento_cliente` varchar(20) DEFAULT NULL,
  `id_tipo_doc` int(11) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre_cliente`, `apellido_cliente`, `documento_cliente`, `id_tipo_doc`, `telefono`, `correo`, `direccion`) VALUES
(1, 'Ana', 'Ramírez', '1000123451', 1, '3001234567', 'ana.ramirez@gmail.com', 'Cra 1 #10-20'),
(2, 'Luis', 'González', '1000123452', 2, '3001234568', 'luis.gonzalez@yahoo.com', 'Calle 45 #67-89'),
(3, 'Camila', 'Torres', '1000123453', 3, '3019876543', 'camila.torres@hotmail.com', 'Av 68 #23-45'),
(4, 'Juan', 'Pérez', '1000123454', 1, '3123456789', 'juanperez@outlook.com', 'Calle 50 #11-22'),
(5, 'Sara', 'Martínez', '1000123455', 2, '3134567890', 'sara.martinez@gmail.com', 'Carrera 25 #70-15'),
(6, 'Andrés', 'Gómez', '1000123456', 3, '3145678901', 'andres.gomez@yahoo.com', 'Cra 12 #30-45'),
(7, 'María', 'López', '1000123457', 1, '3156789012', 'maria.lopez@live.com', 'Calle 8 #80-90'),
(8, 'Carlos', 'Rodríguez', '1000123458', 2, '3167890123', 'carlos.rodriguez@ymail.com', 'Av Suba #99-23'),
(9, 'Natalia', 'Castro', '1000123459', 3, '3178901234', 'natalia.castro@gmail.com', 'Calle 60 #13-56'),
(10, 'Felipe', 'Moreno', '1000123460', 1, '3189012345', 'felipe.moreno@yahoo.es', 'Cra 45 #20-50'),
(11, 'Lucía', 'Cruz', '1000123461', 2, '3190123456', 'lucia.cruz@hotmail.com', 'Transv 25 #44-67'),
(12, 'David', 'Ruiz', '1000123462', 3, '3201234567', 'david.ruiz@gmail.com', 'Calle 100 #30-40'),
(13, 'Juliana', 'Mendoza', '1000123463', 1, '3212345678', 'juliana.mendoza@yahoo.com', 'Cra 3 #10-12'),
(14, 'Esteban', 'Vargas', '1000123464', 2, '3223456789', 'esteban.vargas@outlook.com', 'Av Boyacá #55-66'),
(15, 'Valentina', 'Mejía', '1000123465', 3, '3234567890', 'valentina.mejia@gmail.com', 'Calle 80 #50-20'),
(16, 'Daniel', 'Sánchez', '1000123466', 1, '3245678901', 'daniel.sanchez@hotmail.com', 'Cra 20 #15-80'),
(17, 'Isabella', 'Ortiz', '1000123467', 2, '3256789012', 'isabella.ortiz@live.com', 'Av Caracas #70-22'),
(18, 'Sebastián', 'Ramos', '1000123468', 3, '3267890123', 'sebastian.ramos@yahoo.com', 'Calle 34 #20-20'),
(19, 'Laura', 'Delgado', '1000123469', 1, '3278901234', 'laura.delgado@gmail.com', 'Cra 10 #5-33'),
(20, 'Mateo', 'Castaño', '1000123470', 2, '3289012345', 'mateo.castano@ymail.com', 'Av 30 #90-10'),
(21, 'Diana', 'Herrera', '1000123471', 3, '3290123456', 'diana.herrera@yahoo.es', 'Calle 13 #6-14'),
(22, 'Santiago', 'Álvarez', '1000123472', 1, '3301234567', 'santiago.alvarez@hotmail.com', 'Cra 5 #50-60'),
(23, 'Paula', 'Patiño', '1000123473', 2, '3312345678', 'paula.patino@gmail.com', 'Av 1 #10-10'),
(24, 'Tomás', 'Nieto', '1000123474', 3, '3323456789', 'tomas.nieto@live.com', 'Cra 17 #9-11'),
(25, 'Luciana', 'Reyes', '1000123475', 1, '3334567890', 'luciana.reyes@hotmail.com', 'Calle 67 #11-22'),
(26, 'Samuel', 'Figueroa', '1000123476', 2, '3345678901', 'samuel.figueroa@gmail.com', 'Av Chile #30-31'),
(27, 'Mónica', 'Salazar', '1000123477', 3, '3356789012', 'monica.salazar@yahoo.com', 'Cra 9 #55-80'),
(28, 'Miguel', 'Valencia', '1000123478', 1, '3367890123', 'miguel.valencia@outlook.com', 'Calle 100 #8-10'),
(29, 'Adriana', 'Guerrero', '1000123479', 2, '3378901234', 'adriana.guerrero@gmail.com', 'Cra 80 #40-45'),
(30, 'Julián', 'Camargo', '1000123480', 3, '3389012345', 'julian.camargo@hotmail.com', 'Av El Dorado #13-44'),
(31, 'Nicole', 'Rivera', '1000123481', 1, '3390123456', 'nicole.rivera@yahoo.es', 'Calle 123 #45-60'),
(32, 'Ricardo', 'Navarro', '1000123482', 2, '3401234567', 'ricardo.navarro@gmail.com', 'Cra 70 #22-80'),
(33, 'Mariana', 'Acosta', '1000123483', 3, '3412345678', 'mariana.acosta@hotmail.com', 'Av Americas #80-90'),
(34, 'Diego', 'Espinosa', '1000123484', 1, '3423456789', 'diego.espinosa@live.com', 'Cra 2 #60-50'),
(35, 'Angélica', 'Ríos', '1000123485', 2, '3434567890', 'angelica.rios@gmail.com', 'Calle 91 #33-33'),
(36, 'Oscar', 'Barrios', '1000123486', 3, '3445678901', 'oscar.barrios@outlook.com', 'Cra 4 #10-80'),
(37, 'Viviana', 'Mora', '1000123487', 1, '3456789012', 'viviana.mora@yahoo.com', 'Av 68 #44-50'),
(38, 'Jorge', 'Peña', '1000123488', 2, '3467890123', 'jorge.pena@gmail.com', 'Calle 99 #20-21'),
(39, 'Nataly', 'Benítez', '1000123489', 3, '3478901234', 'nataly.benitez@hotmail.com', 'Cra 11 #77-78'),
(40, 'Kevin', 'Zapata', '1000123490', 1, '3489012345', 'kevin.zapata@live.com', 'Av 30 #20-40'),
(41, 'Daniela', 'Silva', '1000123491', 2, '3490123456', 'daniela.silva@gmail.com', 'Calle 22 #88-99'),
(42, 'Gabriel', 'Villalba', '1000123492', 3, '3501234567', 'gabriel.villalba@yahoo.com', 'Cra 15 #33-10'),
(43, 'Sandra', 'Chávez', '1000123493', 1, '3512345678', 'sandra.chavez@hotmail.com', 'Av 68 #13-90'),
(44, 'Raúl', 'Padilla', '1000123494', 2, '3523456789', 'raul.padilla@outlook.com', 'Cra 100 #21-34'),
(45, 'Elena', 'Montoya', '1000123495', 3, '3534567890', 'elena.montoya@gmail.com', 'Calle 7 #10-10'),
(46, 'Marco', 'Velásquez', '1000123496', 1, '3545678901', 'marco.velasquez@yahoo.es', 'Cra 66 #40-44'),
(47, 'Carolina', 'Núñez', '1000123497', 2, '3556789012', 'carolina.nunez@hotmail.com', 'Av Caracas #33-33'),
(48, 'Jhon', 'Murillo', '1000123498', 3, '3567890123', 'jhon.murillo@gmail.com', 'Cra 12 #15-67'),
(49, 'Tatiana', 'Bermúdez', '1000123499', 1, '3578901234', 'tatiana.bermudez@live.com', 'Calle 44 #55-66'),
(50, 'Pedro', 'Serrano', '1000123500', 2, '3589012345', 'pedro.serrano@hotmail.com', 'Cra 17 #10-88'),
(52, 'Carlos', 'Gómez', '1000111111', 1, '3001111111', 'carlos.gomez@test.com', 'Calle 1 #1-11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion_taller`
--

CREATE TABLE `configuracion_taller` (
  `id_config` int(11) NOT NULL,
  `nombre_taller` varchar(100) DEFAULT NULL,
  `nit` varchar(20) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `porcentaje_iva` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `configuracion_taller`
--

INSERT INTO `configuracion_taller` (`id_config`, `nombre_taller`, `nit`, `direccion`, `telefono`, `correo`, `porcentaje_iva`) VALUES
(1, 'Mechanix Taller Automotriz', '900123456-7', 'Cra. 45 # 10-25, Bogotá', '3114567890', 'info@mechanix.com', 19.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_factura`
--

CREATE TABLE `detalle_factura` (
  `id_detalle` int(11) NOT NULL,
  `id_venta` int(11) DEFAULT NULL,
  `id_servicio` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT 1,
  `precio_unitario` decimal(10,2) DEFAULT NULL,
  `id_impuesto` int(11) DEFAULT NULL,
  `valor_impuesto` decimal(10,2) DEFAULT NULL,
  `valor_total` decimal(12,2) DEFAULT NULL,
  `id_estado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_factura`
--

INSERT INTO `detalle_factura` (`id_detalle`, `id_venta`, `id_servicio`, `cantidad`, `precio_unitario`, `id_impuesto`, `valor_impuesto`, `valor_total`, `id_estado`) VALUES
(1, 1, 3, 1, 150000.00, 1, 28500.00, 178500.00, 1),
(2, 1, 4, 2, 95000.00, 1, 36100.00, 226100.00, 1),
(3, 2, 5, 1, 120000.00, 2, 22800.00, 142800.00, 2),
(4, 3, 6, 3, 70000.00, 1, 39900.00, 249900.00, 1),
(5, 3, 7, 1, 80000.00, 2, 15200.00, 95200.00, 2),
(6, 4, 8, 1, 110000.00, 1, 20900.00, 130900.00, 1),
(7, 5, 9, 1, 130000.00, 2, 24700.00, 154700.00, 3),
(8, 6, 10, 2, 100000.00, 1, 38000.00, 238000.00, 1),
(9, 7, 11, 1, 85000.00, 1, 16150.00, 101150.00, 1),
(10, 8, 12, 2, 65000.00, 2, 24700.00, 154700.00, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id_empleado` int(11) NOT NULL,
  `nombre_empleado` varchar(100) DEFAULT NULL,
  `apellido_empleado` varchar(100) DEFAULT NULL,
  `documento_empleado` varchar(20) DEFAULT NULL,
  `id_tipo_doc` int(11) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `cargo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id_empleado`, `nombre_empleado`, `apellido_empleado`, `documento_empleado`, `id_tipo_doc`, `telefono`, `correo`, `cargo`) VALUES
(1, 'Andrés', 'Zambrano', '1001001001', 1, '3001234567', 'andresz@mechanix.com', 'Administrador'),
(2, 'Andrea', 'Garnica', '1001001002', 1, '3001234568', 'andreag@mechanix.com', 'Contadora'),
(3, 'Laura', 'García', '1001001003', 1, '3019876543', 'laurag@mechanix.com', 'Auxiliar Administrativo'),
(4, 'Cristian', 'Arguello', '1001001004', 1, '3024567833', 'cristiana@mechanix.com', 'Asesor Servicio'),
(5, 'Carlos', 'Martínez', '1001001005', 1, '3024567890', 'carlosm@mechanix.com', 'Mecánico'),
(6, 'Gregorio', 'Machado', '1001001006', 1, '3024567898', 'gregoriom@mechanix.com', 'Mecánico'),
(7, 'Cesar', 'Perez', '1001001007', 1, '3024567896', 'cesarp@mechanix.com', 'Electrico'),
(8, 'Ernesto', 'Samper', '1001001008', 1, '3024567899', 'ernestos@mechanix.com', 'Latonero'),
(9, 'Santiago', 'Lopez', '123456789', 1, '3004567890', 'santiagol@mechanix.com', 'Cajero');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_servicio`
--

CREATE TABLE `estado_servicio` (
  `id_estado` int(11) NOT NULL,
  `nombre_estado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado_servicio`
--

INSERT INTO `estado_servicio` (`id_estado`, `nombre_estado`) VALUES
(1, 'Pendiente'),
(2, 'En Proceso'),
(3, 'Finalizado'),
(4, 'Cancelado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_servicios`
--

CREATE TABLE `historial_servicios` (
  `id_historial` int(11) NOT NULL,
  `id_vehiculo` int(11) DEFAULT NULL,
  `id_servicio` int(11) DEFAULT NULL,
  `fecha_servicio` datetime DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `id_estado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `historial_servicios`
--

INSERT INTO `historial_servicios` (`id_historial`, `id_vehiculo`, `id_servicio`, `fecha_servicio`, `descripcion`, `id_estado`) VALUES
(1, 1, 3, '2025-01-10 09:00:00', 'Cambio de aceite', 1),
(2, 2, 5, '2025-01-12 10:30:00', 'Revisión de frenos', 2),
(3, 3, 2, '2025-01-14 11:15:00', 'Alineación y balanceo', 1),
(4, 4, 6, '2025-01-15 08:45:00', 'Pintura de defensa', 3),
(5, 5, 7, '2025-01-17 13:20:00', 'Soldadura estructural', 1),
(6, 6, 8, '2025-01-18 14:00:00', 'Chequeo electrónico', 2),
(7, 7, 9, '2025-01-19 10:00:00', 'Aire acondicionado revisión', 1),
(8, 8, 10, '2025-01-20 15:10:00', 'Cambio de batería', 2),
(9, 9, 11, '2025-01-21 09:50:00', 'Cambio de alternador', 1),
(10, 10, 4, '2025-01-22 16:30:00', 'Revisión general', 3),
(11, 1, 5, '2025-01-23 08:00:00', 'Sistema eléctrico', 2),
(12, 2, 3, '2025-01-24 10:30:00', 'Cambio de aceite y filtro', 1),
(13, 3, 6, '2025-01-25 11:45:00', 'Latonería menor', 2),
(14, 4, 7, '2025-01-26 13:00:00', 'Reparación chasis', 1),
(15, 5, 8, '2025-01-27 09:30:00', 'Diagnóstico ECU', 2),
(16, 6, 9, '2025-01-28 10:00:00', 'Gas recarga A/C', 1),
(17, 7, 10, '2025-01-29 11:10:00', 'Cambio de batería', 2),
(18, 8, 11, '2025-01-30 14:00:00', 'Alternador reparación', 3),
(19, 9, 4, '2025-02-01 08:20:00', 'Mantenimiento preventivo', 1),
(20, 10, 2, '2025-02-02 15:30:00', 'Revisión dirección', 1),
(21, 1, 3, '2025-02-03 09:10:00', 'Cambio de aceite semisintético', 2),
(22, 2, 5, '2025-02-04 12:00:00', 'Luces traseras cambio', 1),
(23, 3, 6, '2025-02-05 13:15:00', 'Retoque pintura', 3),
(24, 4, 7, '2025-02-06 10:50:00', 'Soldadura escape', 2),
(25, 5, 8, '2025-02-07 11:30:00', 'Sensor oxígeno cambio', 1),
(26, 6, 9, '2025-02-08 12:45:00', 'Filtro A/C cambio', 1),
(27, 7, 10, '2025-02-09 13:20:00', 'Cambio batería mantenimiento', 2),
(28, 8, 11, '2025-02-10 14:00:00', 'Alternador revisión', 3),
(29, 9, 4, '2025-02-11 09:00:00', 'Ajuste general motor', 1),
(30, 10, 5, '2025-02-12 10:00:00', 'Sistema luces reparación', 2),
(31, 1, 6, '2025-02-13 11:30:00', 'Reparación rayón lateral', 1),
(32, 2, 7, '2025-02-14 12:00:00', 'Cambio panel puerta', 3),
(33, 3, 8, '2025-02-15 13:30:00', 'Revisión electrónica completa', 2),
(34, 4, 9, '2025-02-16 14:15:00', 'Compresor aire revisión', 1),
(35, 5, 10, '2025-02-17 15:45:00', 'Batería nueva instalada', 1),
(36, 6, 11, '2025-02-18 16:10:00', 'Carga eléctrica verificación', 2),
(37, 7, 4, '2025-02-19 08:45:00', 'Chequeo luces delanteras', 1),
(38, 8, 5, '2025-02-20 09:50:00', 'Luces led instalación', 2),
(39, 9, 6, '2025-02-21 11:10:00', 'Pintura lateral derecha', 1),
(40, 10, 7, '2025-02-22 12:30:00', 'Puerta trasera latonada', 3),
(41, 1, 8, '2025-02-23 13:00:00', 'Sensor temperatura cambio', 2),
(42, 2, 9, '2025-02-24 14:10:00', 'Revisión ventilador', 1),
(43, 3, 10, '2025-02-25 15:20:00', 'Cambio de batería AGM', 2),
(44, 4, 11, '2025-02-26 08:15:00', 'Revisión alternador', 3),
(45, 5, 2, '2025-02-27 09:40:00', 'Suspensión chequeo', 1),
(46, 6, 3, '2025-02-28 10:50:00', 'Cambio aceite y filtros', 1),
(47, 7, 4, '2025-03-01 11:30:00', 'Revisión general', 2),
(48, 8, 5, '2025-03-02 12:45:00', 'Faros limpieza', 1),
(49, 9, 6, '2025-03-03 14:00:00', 'Pulida pintura', 2),
(50, 10, 7, '2025-03-04 15:10:00', 'Reparación guardabarros', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `impuestos`
--

CREATE TABLE `impuestos` (
  `id_impuesto` int(11) NOT NULL,
  `nombre_impuesto` varchar(50) DEFAULT NULL,
  `porcentaje` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `impuestos`
--

INSERT INTO `impuestos` (`id_impuesto`, `nombre_impuesto`, `porcentaje`) VALUES
(1, 'IVA 19%', 19.00),
(2, 'IVA 5%', 5.00),
(3, 'Exento', 0.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maestro_servicios`
--

CREATE TABLE `maestro_servicios` (
  `id_servicio` int(11) NOT NULL,
  `nombre_servicio` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `id_tipo_servicio` int(11) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `maestro_servicios`
--

INSERT INTO `maestro_servicios` (`id_servicio`, `nombre_servicio`, `descripcion`, `precio`, `id_tipo_servicio`, `estado`) VALUES
(1, 'Cambio de Aceite', 'Cambio de aceite de motor con revisión de filtros.', 50000.00, 1, 'activo'),
(2, 'Alineación y Balanceo', 'Alineación de dirección y balanceo de ruedas.', 60000.00, 1, 'activo'),
(3, 'Revisión de frenos', 'Chequeo completo del sistema de frenos.', 40000.00, 1, 'activo'),
(4, 'Diagnóstico Eléctrico', 'Escaneo completo del sistema eléctrico del vehículo.', 45000.00, 2, 'activo'),
(5, 'Cambio de batería', 'Sustitución y configuración de batería nueva.', 80000.00, 2, 'activo'),
(6, 'Reparación de luces', 'Cambio y ajuste de luces delanteras y traseras.', 35000.00, 2, 'activo'),
(7, 'Pintura de parachoques', 'Pintura completa de parachoques delantero o trasero.', 90000.00, 3, 'activo'),
(8, 'Eliminación de rayones', 'Pulida y repintado de rayones superficiales.', 70000.00, 3, 'activo'),
(9, 'Enderezado de guardabarros', 'Reparación de abolladuras en guardabarros.', 95000.00, 3, 'activo'),
(10, 'Reparación de puertas', 'Corrección de golpes y pintura en puertas.', 120000.00, 3, 'activo'),
(11, 'Reparación de alternador', 'Diagnóstico y reparación del sistema de carga (alternador).', 85000.00, 2, 'activo'),
(12, 'Revisión de sensores', 'Chequeo de sensores (oxígeno, temperatura, presión, etc.) con scanner.', 65000.00, 2, 'activo'),
(13, 'Instalación de GPS', 'Instalación y configuración de sistema de rastreo GPS.', 120000.00, 2, 'activo'),
(14, 'Programación de llaves', 'Programación de chip y control remoto de llaves electrónicas.', 100000.00, 2, 'activo'),
(15, 'Revisión de ECU', 'Diagnóstico de la unidad de control electrónico (ECU).', 95000.00, 2, 'activo'),
(16, 'Instalación de alarma', 'Montaje e integración de sistemas de alarma con cierre centralizado.', 130000.00, 2, 'activo'),
(17, 'Reparación de cableado', 'Localización y solución de fallas en el sistema eléctrico.', 70000.00, 2, 'activo'),
(18, 'Instalación de luces LED', 'Cambio o instalación de luces LED delanteras, interiores o traseras.', 75000.00, 2, 'activo'),
(19, 'Calibración de tablero digital', 'Ajuste y reparación de panel de instrumentos digital.', 110000.00, 2, 'activo'),
(20, 'Diagnóstico de red CAN', 'Análisis del sistema de comunicación electrónica del vehículo.', 125000.00, 2, 'activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id_pago` int(11) NOT NULL,
  `id_venta` int(11) DEFAULT NULL,
  `metodo_pago` varchar(50) DEFAULT NULL,
  `monto_pagado` decimal(12,2) DEFAULT NULL,
  `fecha_pago` datetime DEFAULT current_timestamp(),
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expira_en` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `password_resets`
--

INSERT INTO `password_resets` (`id`, `correo`, `token`, `expira_en`) VALUES
(7, 'andresz@mechanix.com', '6b66f610eafe64e19ab845f971ccfe2b4e3651332c0b617d545e511336a6ead4', '2025-06-24 20:59:36'),
(9, 'ciro0279@gmail.com', '2a490d7397c58b82301f28751cf745f4f9e71cd4262fd8f92090dce833c8fa8c', '2025-06-25 16:51:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` int(11) NOT NULL,
  `nombre_proveedor` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `nit` varchar(20) DEFAULT NULL,
  `tipo_proveedor` varchar(50) DEFAULT NULL,
  `estado` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id_proveedor`, `nombre_proveedor`, `telefono`, `correo`, `direccion`, `nit`, `tipo_proveedor`, `estado`) VALUES
(11, 'Autopartes Colombia S.A.', '3101234567', 'contacto@autopartesco.com', 'Cra 10 #25-30', '900123456-1', 'Repuestos', 'Activo'),
(12, 'ServiMotor Ltda', '3112345678', 'info@servimotor.com', 'Av Caracas #40-22', '800234567-8', 'Servicios', 'Activo'),
(13, 'TecnoLub SAS', '3123456789', 'ventas@tecnolub.com', 'Calle 50 #45-10', '901345678-9', 'Repuestos', 'Activo'),
(14, 'Refacciones Express', '3134567890', 'refacciones@express.com', 'Transv 60 #18-44', '902456789-0', 'Repuestos', 'Inactivo'),
(15, 'Electricaribe Autos', '3145678901', 'soporte@electricaribeautos.com', 'Cra 45 #33-21', '803567890-1', 'Servicios', 'Activo'),
(16, 'Lubricantes Norte', '3156789012', 'lubri@norte.com', 'Calle 15 #8-12', '904678901-2', 'Repuestos', 'Activo'),
(17, 'Repuestos Rápidos S.A.S', '3167890123', 'ventas@repuestosrapidos.com', 'Av Suba #80-60', '905789012-3', 'Repuestos', 'Activo'),
(18, 'Pinturas del Valle', '3178901234', 'contacto@pinturasvalle.com', 'Cra 100 #10-55', '906890123-4', 'Servicios', 'Activo'),
(19, 'Soldaduras y más', '3189012345', 'soldadurasymas@gmail.com', 'Calle 77 #55-20', '907901234-5', 'Servicios', 'Inactivo'),
(20, 'AutoGlass Pro', '3190123456', 'autoglass@pro.com', 'Av Américas #90-10', '908012345-6', 'Repuestos', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `repuestos`
--

CREATE TABLE `repuestos` (
  `id_repuesto` int(11) NOT NULL,
  `nombre_repuesto` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `precio_unitario` decimal(10,2) NOT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_documento`
--

CREATE TABLE `tipo_documento` (
  `id_tipo_doc` int(11) NOT NULL,
  `nombre_doc` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_documento`
--

INSERT INTO `tipo_documento` (`id_tipo_doc`, `nombre_doc`) VALUES
(1, 'Cédula de Ciudadanía'),
(2, 'Cédula de Extranjería'),
(3, 'Pasaporte');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_servicio`
--

CREATE TABLE `tipo_servicio` (
  `id_tipo_servicio` int(11) NOT NULL,
  `nombre_servicio` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_servicio`
--

INSERT INTO `tipo_servicio` (`id_tipo_servicio`, `nombre_servicio`, `descripcion`) VALUES
(1, 'Mecánica General', 'Reparaciones generales del vehículo'),
(2, 'Cambio de Aceite', 'Cambio de lubricante del motor'),
(3, 'Alineación y Balanceo', 'Servicio de alineación y balanceo de llantas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_venta`
--

CREATE TABLE `tipo_venta` (
  `id_tipo_venta` int(11) NOT NULL,
  `nombre_venta` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_venta`
--

INSERT INTO `tipo_venta` (`id_tipo_venta`, `nombre_venta`) VALUES
(1, 'Contado'),
(2, 'Crédito'),
(3, 'Transferencia');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `rol` varchar(50) DEFAULT 'Empleado',
  `token_reset` varchar(255) DEFAULT NULL,
  `expira_reset` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `correo`, `contraseña`, `rol`, `token_reset`, `expira_reset`) VALUES
(1, 'andresz@mechanix.com', '$2y$10$AL.8aw1MKdnQm04gZtoQxOcfB4.VV0Szd2hKKtdAAGH.buKmk8f8y', 'Administrador', NULL, NULL),
(2, 'andreag@mechanix.com', '$2y$10$vE8kiB4SO4Hlbk6.YjqY/.xRPf/zCxYl7pHj222j5lbIGD4/YbDEy', 'Contadora', NULL, NULL),
(3, 'laurag@mechanix.com', '$2y$10$caM1gwqkIVYHk3ylkgIbP.6n3Of9D8Pet155szFV.IikoznDEGylO', 'Auxiliar Administrativo', NULL, NULL),
(4, 'cristiana@mechanix.com', '$2y$10$DLtNIw9W38vA3AXW0umvI.WpnBby4ijNl3166V5N.a8YYIwcYCQEy', 'Asesor Servicio', NULL, NULL),
(5, 'carlosm@mechanix.com', '$2y$10$xNCcjfhYTNApcJQr7a1g3.MIzAQ3qXCHY/ulAFwRYfrvqHtr2N58W', 'Mecánico', NULL, NULL),
(6, 'gregoriom@mechanix.com', '$2y$10$.AGHQLQy/2qHr12NU6qPPugHSW/ABKdP/bnryp1hXKema/DK7fZp2', 'Mecánico', NULL, NULL),
(7, 'cesarp@mechanix.com', '$2y$10$/a7eXZLN8I7HhjaggRZ7c.uqcqaxwPPLE2ziCNMeRRszYJ4Fj/pEi', 'Electrico', NULL, NULL),
(8, 'ernestos@mechanix.com', '$2y$10$ayhntiARB0/sAWN1cgoQW.RNE6DSsgODIk5RulZEPHwNFw.6PwM9y', 'Latonero', NULL, NULL),
(9, 'santiagol@mechanix.com', '$2y$10$M/qPkXpA9lD.mCCaE3Eph.6WzZnVpL4czNTWGXPRt2MHlc9FPsLj2', 'Cajero', NULL, NULL),
(10, 'ciro0279@gmail.com', '$2y$10$kZ2xAhMVJ0w7.WuuGBCfPOc5IKSqkhaViXS3ieYVJdFoGIOoGjDBS', 'Administrador', 'b03ddfdf6afcaf0449c76a57c2029c66', '2025-08-20 22:35:58'),
(11, 'ludwinm@hotmail.com', '$2y$10$EHJ45s3PwJDktgRBtJuHrupU.JI3scjweV2/CPkcS8QFlkQ6SEBne', 'usuario', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculos`
--

CREATE TABLE `vehiculos` (
  `id_vehiculo` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `placa` varchar(10) NOT NULL,
  `marca` varchar(50) DEFAULT NULL,
  `modelo` varchar(50) DEFAULT NULL,
  `anio` int(11) DEFAULT NULL,
  `tipo_vehiculo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vehiculos`
--

INSERT INTO `vehiculos` (`id_vehiculo`, `id_cliente`, `placa`, `marca`, `modelo`, `anio`, `tipo_vehiculo`) VALUES
(1, 1, 'ABC123', 'Chevrolet', 'Sail', 2020, 'Sedán'),
(2, 2, 'XYZ456', 'Renault', 'Duster', 2021, 'SUV'),
(3, 3, 'JKL789', 'Mazda', 'CX-5', 2022, 'SUV'),
(4, 4, 'LMN321', 'Toyota', 'Hilux', 2019, 'Pickup'),
(5, 5, 'PQR654', 'Hyundai', 'Tucson', 2023, 'SUV'),
(6, 6, 'STU987', 'Kia', 'Rio', 2018, 'Sedán'),
(7, 7, 'VWX159', 'Ford', 'Escape', 2020, 'SUV'),
(8, 8, 'YZA753', 'Volkswagen', 'Jetta', 2017, 'Sedán'),
(9, 9, 'BCD951', 'Nissan', 'Frontier', 2022, 'Pickup'),
(10, 10, 'EFG357', 'BMW', 'X3', 2023, 'SUV'),
(11, 11, 'HIJ258', 'Mercedes-Benz', 'GLA', 2021, 'SUV'),
(12, 12, 'KLM852', 'Peugeot', '2008', 2020, 'Crossover'),
(13, 13, 'NOP456', 'Fiat', 'Argo', 2019, 'Hatchback'),
(14, 14, 'QRS789', 'Chevrolet', 'Tracker', 2023, 'SUV'),
(15, 15, 'TUV963', 'Honda', 'Civic', 2022, 'Sedán'),
(16, 16, 'WXY741', 'Subaru', 'Forester', 2021, 'SUV'),
(17, 17, 'ZAB369', 'Jeep', 'Renegade', 2020, 'SUV'),
(18, 18, 'CDE258', 'Toyota', 'Corolla', 2022, 'Sedán'),
(19, 19, 'FGH147', 'Mazda', '3', 2018, 'Sedán'),
(20, 20, 'IJK369', 'Nissan', 'Sentra', 2019, 'Sedán'),
(21, 21, 'LMO951', 'Renault', 'Logan', 2023, 'Sedán'),
(22, 22, 'PQR753', 'Chevrolet', 'Onix', 2021, 'Hatchback'),
(23, 23, 'STU159', 'Hyundai', 'Accent', 2020, 'Sedán'),
(24, 24, 'VWX357', 'Ford', 'Ranger', 2022, 'Pickup'),
(25, 25, 'YZA654', 'Suzuki', 'Vitara', 2023, 'SUV'),
(26, 26, 'BCD852', 'Jeep', 'Compass', 2021, 'SUV'),
(27, 27, 'EFG456', 'Honda', 'CR-V', 2019, 'SUV'),
(28, 28, 'HIJ753', 'Chevrolet', 'Spark GT', 2020, 'Hatchback'),
(29, 29, 'KLM159', 'Volkswagen', 'Tiguan', 2022, 'SUV'),
(30, 30, 'NOP963', 'BMW', 'X1', 2021, 'SUV'),
(31, 31, 'QRS741', 'Toyota', 'Yaris', 2018, 'Hatchback'),
(32, 32, 'TUV258', 'Ford', 'Fiesta', 2019, 'Hatchback'),
(33, 33, 'WXY357', 'Nissan', 'March', 2020, 'Hatchback'),
(34, 34, 'ZAB456', 'Renault', 'Kwid', 2023, 'Hatchback'),
(35, 35, 'CDE753', 'Mazda', 'BT-50', 2022, 'Pickup'),
(36, 36, 'FGH951', 'Chevrolet', 'Captiva', 2020, 'SUV'),
(37, 37, 'IJK147', 'Kia', 'Sportage', 2021, 'SUV'),
(38, 38, 'LMO369', 'Hyundai', 'Creta', 2022, 'SUV'),
(39, 39, 'PQR258', 'Fiat', 'Mobi', 2019, 'Hatchback'),
(40, 40, 'STU456', 'Volkswagen', 'Gol', 2018, 'Hatchback'),
(41, 41, 'VWX741', 'Chery', 'Tiggo 2', 2023, 'SUV'),
(42, 42, 'YZA159', 'Ford', 'Explorer', 2021, 'SUV'),
(43, 43, 'BCD369', 'Subaru', 'XV', 2020, 'SUV'),
(44, 44, 'EFG258', 'Renault', 'Sandero', 2022, 'Hatchback'),
(45, 45, 'HIJ456', 'Toyota', 'Rav4', 2023, 'SUV'),
(46, 46, 'KLM753', 'Mazda', 'CX-30', 2021, 'Crossover'),
(47, 47, 'NOP147', 'Kia', 'Cerato', 2019, 'Sedán'),
(48, 48, 'QRS258', 'Nissan', 'Versa', 2020, 'Sedán'),
(49, 49, 'TUV951', 'Chevrolet', 'N300', 2018, 'Van'),
(50, 50, 'WXY456', 'Hyundai', 'HB20', 2021, 'Hatchback');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `fecha_venta` date NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_empleado` int(11) NOT NULL,
  `id_tipo_venta` int(11) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `impuestos` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_venta` decimal(12,2) NOT NULL DEFAULT 0.00,
  `estado` enum('Pendiente','Pagado','Anulado') NOT NULL DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `fecha_venta`, `id_cliente`, `id_empleado`, `id_tipo_venta`, `subtotal`, `impuestos`, `total_venta`, `estado`) VALUES
(1, '2025-07-01', 1, 2, 1, 150000.00, 28500.00, 178500.00, 'Pagado'),
(2, '2025-07-03', 2, 3, 2, 95000.00, 18050.00, 113050.00, 'Pagado'),
(3, '2025-07-07', 3, 4, 1, 120000.00, 22800.00, 142800.00, 'Pagado'),
(4, '2025-07-03', 4, 5, 1, 180000.00, 34200.00, 214200.00, 'Anulado'),
(5, '2025-07-07', 5, 6, 2, 110000.00, 20900.00, 130900.00, 'Pagado'),
(6, '2025-07-08', 6, 7, 1, 80000.00, 15200.00, 95200.00, 'Pagado'),
(7, '2025-07-08', 7, 2, 2, 200000.00, 38000.00, 238000.00, 'Pagado'),
(8, '2025-07-09', 8, 3, 1, 165000.00, 31350.00, 196350.00, 'Pagado'),
(9, '2025-07-09', 9, 4, 1, 140000.00, 26600.00, 166600.00, 'Pagado'),
(10, '2025-07-10', 10, 5, 2, 130000.00, 24700.00, 154700.00, 'Pagado'),
(1001, '2025-07-11', 11, 1, 1, 250000.00, 47500.00, 297500.00, 'Pagado'),
(1002, '2025-07-10', 12, 2, 2, 180000.00, 34200.00, 214200.00, 'Pagado'),
(1003, '2025-07-09', 13, 3, 1, 300000.00, 57000.00, 357000.00, 'Pagado'),
(1004, '2025-07-08', 14, 1, 2, 150000.00, 28500.00, 178500.00, 'Anulado'),
(1005, '2025-07-07', 15, 2, 1, 220000.00, 41800.00, 261800.00, 'Pagado'),
(1006, '2025-07-06', 16, 3, 1, 275000.00, 52250.00, 327250.00, 'Pagado'),
(1007, '2025-07-05', 17, 2, 2, 190000.00, 36100.00, 226100.00, 'Pendiente'),
(1008, '2025-07-04', 18, 1, 1, 210000.00, 39900.00, 249900.00, 'Pagado'),
(1009, '2025-07-03', 19, 3, 2, 160000.00, 30400.00, 190400.00, 'Pagado'),
(1010, '2025-07-02', 20, 2, 1, 185000.00, 35150.00, 220150.00, 'Pagado'),
(1011, '2025-07-01', 21, 1, 1, 195000.00, 37050.00, 232050.00, 'Pagado'),
(1012, '2025-06-30', 22, 2, 2, 145000.00, 27550.00, 172550.00, 'Pagado'),
(1013, '2025-06-29', 23, 3, 1, 280000.00, 53200.00, 333200.00, 'Pagado'),
(1014, '2025-06-28', 24, 1, 1, 240000.00, 45600.00, 285600.00, 'Pagado'),
(1015, '2025-06-27', 25, 2, 2, 200000.00, 38000.00, 238000.00, 'Pagado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_old`
--

CREATE TABLE `ventas_old` (
  `id_venta` int(11) NOT NULL,
  `fecha_venta` datetime DEFAULT current_timestamp(),
  `id_cliente` int(11) DEFAULT NULL,
  `id_empleado` int(11) DEFAULT NULL,
  `id_tipo_venta` int(11) DEFAULT NULL,
  `total_venta` decimal(12,2) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `impuestos` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado` varchar(20) NOT NULL DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `bitacora_usuarios`
--
ALTER TABLE `bitacora_usuarios`
  ADD PRIMARY KEY (`id_bitacora`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `documento_cliente` (`documento_cliente`),
  ADD KEY `id_tipo_doc` (`id_tipo_doc`);

--
-- Indices de la tabla `configuracion_taller`
--
ALTER TABLE `configuracion_taller`
  ADD PRIMARY KEY (`id_config`);

--
-- Indices de la tabla `detalle_factura`
--
ALTER TABLE `detalle_factura`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_servicio` (`id_servicio`),
  ADD KEY `id_impuesto` (`id_impuesto`),
  ADD KEY `id_estado` (`id_estado`),
  ADD KEY `detalle_factura_ibfk_1` (`id_venta`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id_empleado`),
  ADD UNIQUE KEY `documento_empleado` (`documento_empleado`),
  ADD KEY `id_tipo_doc` (`id_tipo_doc`);

--
-- Indices de la tabla `estado_servicio`
--
ALTER TABLE `estado_servicio`
  ADD PRIMARY KEY (`id_estado`);

--
-- Indices de la tabla `historial_servicios`
--
ALTER TABLE `historial_servicios`
  ADD PRIMARY KEY (`id_historial`),
  ADD KEY `id_vehiculo` (`id_vehiculo`),
  ADD KEY `id_servicio` (`id_servicio`),
  ADD KEY `id_estado` (`id_estado`);

--
-- Indices de la tabla `impuestos`
--
ALTER TABLE `impuestos`
  ADD PRIMARY KEY (`id_impuesto`);

--
-- Indices de la tabla `maestro_servicios`
--
ALTER TABLE `maestro_servicios`
  ADD PRIMARY KEY (`id_servicio`),
  ADD KEY `id_tipo_servicio` (`id_tipo_servicio`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `id_venta` (`id_venta`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `repuestos`
--
ALTER TABLE `repuestos`
  ADD PRIMARY KEY (`id_repuesto`),
  ADD KEY `id_proveedor` (`id_proveedor`);

--
-- Indices de la tabla `tipo_documento`
--
ALTER TABLE `tipo_documento`
  ADD PRIMARY KEY (`id_tipo_doc`);

--
-- Indices de la tabla `tipo_servicio`
--
ALTER TABLE `tipo_servicio`
  ADD PRIMARY KEY (`id_tipo_servicio`);

--
-- Indices de la tabla `tipo_venta`
--
ALTER TABLE `tipo_venta`
  ADD PRIMARY KEY (`id_tipo_venta`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD PRIMARY KEY (`id_vehiculo`),
  ADD UNIQUE KEY `placa` (`placa`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `fk_cliente` (`id_cliente`),
  ADD KEY `fk_empleado` (`id_empleado`),
  ADD KEY `fk_tipo_venta` (`id_tipo_venta`);

--
-- Indices de la tabla `ventas_old`
--
ALTER TABLE `ventas_old`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_empleado` (`id_empleado`),
  ADD KEY `id_tipo_venta` (`id_tipo_venta`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `bitacora_usuarios`
--
ALTER TABLE `bitacora_usuarios`
  MODIFY `id_bitacora` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT de la tabla `configuracion_taller`
--
ALTER TABLE `configuracion_taller`
  MODIFY `id_config` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detalle_factura`
--
ALTER TABLE `detalle_factura`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id_empleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `estado_servicio`
--
ALTER TABLE `estado_servicio`
  MODIFY `id_estado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `historial_servicios`
--
ALTER TABLE `historial_servicios`
  MODIFY `id_historial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT de la tabla `impuestos`
--
ALTER TABLE `impuestos`
  MODIFY `id_impuesto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `maestro_servicios`
--
ALTER TABLE `maestro_servicios`
  MODIFY `id_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `repuestos`
--
ALTER TABLE `repuestos`
  MODIFY `id_repuesto` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tipo_documento`
--
ALTER TABLE `tipo_documento`
  MODIFY `id_tipo_doc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipo_servicio`
--
ALTER TABLE `tipo_servicio`
  MODIFY `id_tipo_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipo_venta`
--
ALTER TABLE `tipo_venta`
  MODIFY `id_tipo_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  MODIFY `id_vehiculo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1016;

--
-- AUTO_INCREMENT de la tabla `ventas_old`
--
ALTER TABLE `ventas_old`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `bitacora_usuarios`
--
ALTER TABLE `bitacora_usuarios`
  ADD CONSTRAINT `bitacora_usuarios_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`id_tipo_doc`) REFERENCES `tipo_documento` (`id_tipo_doc`);

--
-- Filtros para la tabla `detalle_factura`
--
ALTER TABLE `detalle_factura`
  ADD CONSTRAINT `detalle_factura_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`),
  ADD CONSTRAINT `detalle_factura_ibfk_2` FOREIGN KEY (`id_servicio`) REFERENCES `maestro_servicios` (`id_servicio`),
  ADD CONSTRAINT `detalle_factura_ibfk_3` FOREIGN KEY (`id_impuesto`) REFERENCES `impuestos` (`id_impuesto`),
  ADD CONSTRAINT `detalle_factura_ibfk_4` FOREIGN KEY (`id_estado`) REFERENCES `estado_servicio` (`id_estado`);

--
-- Filtros para la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `empleados_ibfk_1` FOREIGN KEY (`id_tipo_doc`) REFERENCES `tipo_documento` (`id_tipo_doc`);

--
-- Filtros para la tabla `historial_servicios`
--
ALTER TABLE `historial_servicios`
  ADD CONSTRAINT `historial_servicios_ibfk_1` FOREIGN KEY (`id_vehiculo`) REFERENCES `vehiculos` (`id_vehiculo`),
  ADD CONSTRAINT `historial_servicios_ibfk_2` FOREIGN KEY (`id_servicio`) REFERENCES `maestro_servicios` (`id_servicio`),
  ADD CONSTRAINT `historial_servicios_ibfk_3` FOREIGN KEY (`id_estado`) REFERENCES `estado_servicio` (`id_estado`);

--
-- Filtros para la tabla `maestro_servicios`
--
ALTER TABLE `maestro_servicios`
  ADD CONSTRAINT `maestro_servicios_ibfk_1` FOREIGN KEY (`id_tipo_servicio`) REFERENCES `tipo_servicio` (`id_tipo_servicio`);

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas_old` (`id_venta`);

--
-- Filtros para la tabla `repuestos`
--
ALTER TABLE `repuestos`
  ADD CONSTRAINT `repuestos_ibfk_1` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`);

--
-- Filtros para la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD CONSTRAINT `vehiculos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `fk_empleado` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `fk_tipo_venta` FOREIGN KEY (`id_tipo_venta`) REFERENCES `tipo_venta` (`id_tipo_venta`);

--
-- Filtros para la tabla `ventas_old`
--
ALTER TABLE `ventas_old`
  ADD CONSTRAINT `ventas_old_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `ventas_old_ibfk_2` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `ventas_old_ibfk_3` FOREIGN KEY (`id_tipo_venta`) REFERENCES `tipo_venta` (`id_tipo_venta`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
