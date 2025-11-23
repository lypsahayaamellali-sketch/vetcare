-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-11-2025 a las 06:01:44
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
-- Base de datos: `vetcare`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` int(11) NOT NULL,
  `id_cliente` varchar(15) NOT NULL,
  `id_mascota` varchar(10) NOT NULL,
  `id_veterinario` varchar(11) NOT NULL,
  `id_servicio` varchar(10) NOT NULL,
  `id_estatus` int(11) DEFAULT 1,
  `fecha_cita` date NOT NULL,
  `hora_cita` time NOT NULL,
  `hora_fin` time DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `diagnostico` text DEFAULT NULL,
  `tratamiento` text DEFAULT NULL,
  `medicamentos` text DEFAULT NULL,
  `dosis` text DEFAULT NULL,
  `proxima_cita` date DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id_cita`, `id_cliente`, `id_mascota`, `id_veterinario`, `id_servicio`, `id_estatus`, `fecha_cita`, `hora_cita`, `hora_fin`, `notas`, `diagnostico`, `tratamiento`, `medicamentos`, `dosis`, `proxima_cita`, `fecha_registro`) VALUES
(1, 'VC-250006', 'MASC-25006', 'EMP-250001', 'SER-25001', 4, '2025-11-22', '18:00:00', '18:30:00', 'Rutina', NULL, NULL, NULL, NULL, NULL, '2025-11-21 08:04:26'),
(2, 'VC-250010', 'MASC-25005', 'EMP-250001', 'SER-25001', 4, '2025-11-29', '12:00:00', '12:30:00', 'Rutina', 'Gripa', 'asdcd', 'scede', '2 cada 5 horas', NULL, '2025-11-21 08:31:13'),
(3, 'VC-250005', 'MASC-25007', 'EMP-250001', 'SER-25013', 5, '2025-11-21', '12:30:00', '13:30:00', '', NULL, NULL, NULL, NULL, NULL, '2025-11-21 16:34:37'),
(4, 'VC-250005', 'MASC-25007', 'EMP-250001', 'SER-25016', 5, '2025-11-22', '10:30:00', '11:30:00', '', NULL, NULL, NULL, NULL, NULL, '2025-11-21 17:13:01'),
(5, 'VC-250002', 'MASC-25008', 'EMP-250001', 'SER-25009', 4, '2025-11-27', '16:00:00', '16:30:00', '', '', '', '[]', NULL, NULL, '2025-11-21 17:50:14'),
(6, 'VC-250002', 'MASC-25008', 'EMP-250001', 'SER-25006', 3, '2025-11-26', '17:00:00', '18:30:00', '', NULL, NULL, NULL, NULL, NULL, '2025-11-22 22:59:53'),
(7, 'VC-250006', 'MASC-25006', 'EMP-250001', 'SER-25006', 5, '2025-11-24', '13:30:00', '15:00:00', '', NULL, NULL, NULL, NULL, NULL, '2025-11-22 23:21:10'),
(8, 'VC-250002', 'MASC-25008', 'EMP-250001', 'SER-25002', 1, '2025-11-24', '14:30:00', '15:00:00', '', NULL, NULL, NULL, NULL, NULL, '2025-11-23 04:22:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` varchar(15) NOT NULL,
  `apellido_Pat` varchar(50) NOT NULL,
  `apellido_Mat` varchar(50) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `edad` int(11) NOT NULL,
  `sexo` enum('Femenino','Masculino','Prefiero no decirlo') NOT NULL,
  `domicilio` varchar(150) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `whatsapp` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `apellido_Pat`, `apellido_Mat`, `nombre`, `fecha_nacimiento`, `edad`, `sexo`, `domicilio`, `correo`, `whatsapp`) VALUES
('VC-250002', 'Balbuena', 'Mendoza', 'Alex', '2000-12-12', 24, 'Masculino', 'Primavera #123, Nezahualcoyotl,  C.P. 57000', 'alexml95@example.com', '5532984733'),
('VC-250003', 'Ortiz', 'Muciño', 'Angelica ', '2009-02-04', 16, 'Femenino', 'Malagueña, 331, Nezahualcoyotl, 57000', 'angel1Or@gmail.com', '5532782746'),
('VC-250005', 'Bartolo', 'Balbuena', 'Angel', '2000-12-12', 24, 'Masculino', 'Rielera, 278, Nezahualcoyotl, 57000', 'pedro.bar@gmail.com', '5528283948'),
('VC-250006', 'Cruz', 'de Jesus', 'Norma Hilda', '1988-01-26', 37, 'Femenino', 'Rosita, 331, Nezahualcoyotl, 57000', 'norma@gmail.com', '5549279894'),
('VC-250009', 'Carrera', 'Morales', 'Monse', '2003-12-12', 21, 'Femenino', 'calle, #, nezahualcoyotl, CP', 'dwe@gmail.com', '12345678'),
('VC-250010', 'Barrera', 'Cruz', 'Leslie Caroline', '2003-09-07', 22, 'Femenino', 'Calle, #', 'leslie@gmail.com', '5534567'),
('VC-250011', 'Barrera', 'Cruz', 'Lypsahaya Amellali', '2006-09-13', 19, 'Femenino', 'Rielera,278,Benito Juarez, 57000', 'ame@gmail.com', '123456789');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas_veterinarias`
--

CREATE TABLE `consultas_veterinarias` (
  `id_consulta` int(11) NOT NULL,
  `id_expediente` int(11) NOT NULL,
  `id_cita` int(11) NOT NULL,
  `id_veterinario` varchar(11) NOT NULL,
  `fecha_consulta` date NOT NULL,
  `motivo_consulta` text DEFAULT NULL,
  `diagnostico` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `peso_actual` decimal(5,2) DEFAULT NULL,
  `temperatura` decimal(4,2) DEFAULT NULL,
  `frecuencia_cardiaca` int(11) DEFAULT NULL,
  `frecuencia_respiratoria` int(11) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id_detalle` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `id_producto` varchar(10) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id_detalle`, `id_venta`, `id_producto`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(1, 1, 'PRO-25002', 1, 450.00, 450.00),
(2, 1, 'PRO-25005', 2, 85.00, 170.00),
(3, 2, 'PRO-25021', 1, 290.00, 290.00),
(4, 3, 'PRO-25004', 2, 120.00, 240.00),
(5, 4, 'PRO-25008', 1, 95.00, 95.00),
(6, 5, 'PRO-25014', 2, 550.00, 1100.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id_empleado` varchar(11) NOT NULL,
  `apellido_Pat` varchar(50) NOT NULL,
  `apellido_Mat` varchar(50) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `puesto` enum('Veterinario','Gerente','Administrador','Recepcionista') NOT NULL,
  `sueldo` decimal(10,2) NOT NULL,
  `domicilio` text NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(10) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id_empleado`, `apellido_Pat`, `apellido_Mat`, `nombre`, `puesto`, `sueldo`, `domicilio`, `correo`, `telefono`, `fecha_registro`) VALUES
('EMP-250001', 'López', 'Hernández', 'Daniel', 'Veterinario', 1550.00, 'Calle Olivo #45, Col. Metropolitana, Neza, C.P. 57000', 'mariana.lh99@example.com', '1234567891', '2025-11-04 15:31:29'),
('EMP-250004', 'Pérez', 'Gómez', 'Ana', 'Recepcionista', 8000.00, 'Calle Rosas 45', 'ana.recep@vetcare.com', '5551234567', '2025-11-10 01:43:15'),
('EMP-250006', 'Garcia', 'Hernandez', 'Leonardo', 'Administrador', 2300.00, 'Calle,#', 'leo@gmail.com', '3456789023', '2025-11-23 01:51:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estatus_citas`
--

CREATE TABLE `estatus_citas` (
  `id_estatus` int(11) NOT NULL,
  `nombre_estatus` varchar(50) NOT NULL,
  `color` varchar(20) DEFAULT '#6c757d'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estatus_citas`
--

INSERT INTO `estatus_citas` (`id_estatus`, `nombre_estatus`, `color`) VALUES
(1, 'Programada', '#17a2b8'),
(2, 'Confirmada', '#28a745'),
(3, 'En Proceso', '#ffc107'),
(4, 'Completada', '#6f42c1'),
(5, 'Cancelada', '#dc3545'),
(6, 'No Asistió', '#6c757d');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `expedientes_mascotas`
--

CREATE TABLE `expedientes_mascotas` (
  `id_expediente` int(11) NOT NULL,
  `id_mascota` varchar(10) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `ultima_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

CREATE TABLE `mascotas` (
  `id_mascota` varchar(10) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `propietario` varchar(100) NOT NULL,
  `raza` varchar(50) NOT NULL,
  `peso` decimal(5,2) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_cliente` varchar(15) DEFAULT NULL,
  `especie` enum('Perro','Gato','Ave','Roedor','Reptil','Otro') NOT NULL,
  `fecha_nacimiento` date NOT NULL DEFAULT '2020-01-01'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id_mascota`, `nombre`, `propietario`, `raza`, `peso`, `fecha_registro`, `id_cliente`, `especie`, `fecha_nacimiento`) VALUES
('MASC-25005', 'Jerry', 'Leslie Caroline', 'Mestizo', 5.50, '2025-11-21 05:01:58', 'VC-250010', 'Gato', '2022-09-10'),
('MASC-25006', 'Chata', 'Norma Hilda', 'Boxer', 8.00, '2025-11-21 07:56:37', 'VC-250006', 'Perro', '2018-01-13'),
('MASC-25007', 'Gus', 'Angel', 'Hámster', 0.80, '2025-11-21 16:28:39', 'VC-250005', 'Roedor', '2024-04-03'),
('MASC-25008', 'Toby', 'Alex', 'Gran Danés', 8.00, '2025-11-21 17:49:20', 'VC-250002', 'Perro', '2021-11-21'),
('MASC-25009', 'Pelusa', 'Lypsahaya Amellali', 'Siamés', 2.00, '2025-11-23 03:02:36', 'VC-250011', 'Gato', '2023-09-09'),
('MASC-25010', 'Nube', 'Angel', 'Canario', 2.00, '2025-11-23 03:03:39', 'VC-250005', 'Ave', '2022-03-12'),
('MASC-25011', 'Ayron', 'Angelica ', 'Dálmata', 7.00, '2025-11-23 03:05:14', 'VC-250003', 'Perro', '2019-04-13'),
('MASC-25012', 'Luca', 'Monse', 'Tortuga de Agua', 0.50, '2025-11-23 03:07:09', 'VC-250009', 'Reptil', '2023-02-28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id_notificacion` int(11) NOT NULL,
  `id_veterinario` varchar(11) NOT NULL,
  `id_cita` int(11) NOT NULL,
  `tipo` enum('cancelacion','nueva_cita','recordatorio') NOT NULL,
  `mensaje` text NOT NULL,
  `leida` tinyint(1) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ofertas`
--

CREATE TABLE `ofertas` (
  `id_oferta` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `descuento` decimal(5,2) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `estado` varchar(20) DEFAULT 'Activa',
  `activo` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `descripcion`, `precio`, `categoria`, `stock`, `fecha_creacion`, `activo`) VALUES
('PRO-25001', 'Shampoo Dog', 'Shampoo liquido para baño de perro', 35.00, 'Higiene', 14, '2025-11-10 05:38:00', 1),
('PRO-25002', 'Alimento Premium para Perros Adultos', 'Alimento balanceado para perros adultos de razas medianas y grandes', 450.00, 'Alimentos', 49, '2025-11-21 16:41:27', 1),
('PRO-25003', 'Alimento para Gatos Castrados', 'Alimento especial para gatos esterilizados, control de peso', 380.00, 'Alimentos', 35, '2025-11-21 16:41:27', 1),
('PRO-25004', 'Shampoo Antiparasitario', 'Shampoo para eliminar pulgas y garrapatas', 120.00, 'Higiene', 23, '2025-11-21 16:41:27', 1),
('PRO-25005', 'Jugueto Hueso de Goma', 'Jugueto resistente para perros, promueve salud dental', 85.00, 'Juguetes', 38, '2025-11-21 16:41:27', 1),
('PRO-25006', 'Arenera Sanitaria para Gatos', 'Arenera con filtro de carbón activado', 320.00, 'Accesorios', 15, '2025-11-21 16:41:27', 1),
('PRO-25007', 'Correa Retráctil 5m', 'Correa retráctil para paseos cómodos', 180.00, 'Accesorios', 30, '2025-11-21 16:41:27', 1),
('PRO-25008', 'Cepillo para Pelaje Largo', 'Cepillo profesional para razas de pelo largo', 95.00, 'Higiene', 19, '2025-11-21 16:41:27', 1),
('PRO-25009', 'Vacuna Triple Felina', 'Vacuna para protección contra enfermedades felinas', 280.00, 'Medicamentos', 60, '2025-11-21 16:41:27', 1),
('PRO-25010', 'Antiparasitario Interno', 'Tabletas para desparasitación interna mensual', 150.00, 'Medicamentos', 45, '2025-11-21 16:41:27', 1),
('PRO-25011', 'Cama Ortopédica para Perros', 'Cama ortopédica para mascotas con problemas articulares', 650.00, 'Camas', 12, '2025-11-21 16:41:27', 1),
('PRO-25012', 'Transportadora para Gatos', 'Transportadora segura y ventilada para gatos', 420.00, 'Accesorios', 18, '2025-11-21 16:41:27', 1),
('PRO-25013', 'Snacks Dentales para Perros', 'Snacks que ayudan a limpiar dientes y eliminar sarro', 75.00, 'Snacks', 80, '2025-11-21 16:41:27', 1),
('PRO-25014', 'Comedero Automático', 'Dispensador automático de alimento programable', 550.00, 'Accesorios', 8, '2025-11-21 16:41:27', 1),
('PRO-25015', 'Suplemento Articular', 'Suplemento para salud articular de mascotas adultas', 220.00, 'Suplementos', 35, '2025-11-21 16:41:27', 1),
('PRO-25016', 'Kit de Primeros Auxilios', 'Kit básico de primeros auxilios para mascotas', 190.00, 'Salud', 22, '2025-11-21 16:41:27', 1),
('PRO-25017', 'Collar Antipulgas', 'Collar de protección contra pulgas y garrapatas por 8 meses', 160.00, 'Medicamentos', 28, '2025-11-21 16:41:27', 1),
('PRO-25018', 'Alimento para Cachorros', 'Alimento especial para cachorros en crecimiento', 400.00, 'Alimentos', 40, '2025-11-21 16:41:27', 1),
('PRO-25019', 'Bebedero de Fuente', 'Fuente de agua continua que promueve la hidratación', 380.00, 'Accesorios', 14, '2025-11-21 16:41:27', 1),
('PRO-25020', 'Vitaminas para Mascotas', 'Complejo vitamínico para mascotas de todas las edades', 135.00, 'Suplementos', 50, '2025-11-21 16:41:27', 1),
('PRO-25021', 'Rascador para Gatos', 'Poste rascador múltiple con plataformas', 290.00, 'Accesorios', 15, '2025-11-21 16:41:27', 1),
('PRO-25022', 'Amoxicilina 250mg', 'Antibiótico de amplio espectro para infecciones bacterianas', 85.00, 'Medicamentos', 50, '2025-11-23 00:45:37', 1),
('PRO-25023', 'Cefalexina 500mg', 'Antibiótico para infecciones de piel y tejidos blandos', 120.00, 'Medicamentos', 40, '2025-11-23 00:45:37', 1),
('PRO-25024', 'Enrofloxacina 50mg', 'Antibiótico para infecciones urinarias y respiratorias', 95.00, 'Medicamentos', 35, '2025-11-23 00:45:37', 1),
('PRO-25025', 'Doxiciclina 100mg', 'Antibiótico para enfermedades transmitidas por garrapatas', 110.00, 'Medicamentos', 45, '2025-11-23 00:45:37', 1),
('PRO-25026', 'Clindamicina 75mg', 'Antibiótico para infecciones dentales y óseas', 130.00, 'Medicamentos', 30, '2025-11-23 00:45:37', 1),
('PRO-25027', 'Carprofeno 50mg', 'Antiinflamatorio no esteroideo para dolor articular', 180.00, 'Medicamentos', 60, '2025-11-23 00:45:37', 1),
('PRO-25028', 'Meloxicam 1.5mg', 'Antiinflamatorio para osteoartritis y dolor postquirúrgico', 75.00, 'Medicamentos', 55, '2025-11-23 00:45:37', 1),
('PRO-25029', 'Gabapentina 100mg', 'Analgésico para dolor neuropático y crónico', 90.00, 'Medicamentos', 40, '2025-11-23 00:45:37', 1),
('PRO-25030', 'Tramadol 50mg', 'Analgésico opioide para dolor moderado a severo', 65.00, 'Medicamentos', 25, '2025-11-23 00:45:37', 1),
('PRO-25031', 'Prednisona 5mg', 'Corticoesteroide para alergias y enfermedades autoinmunes', 45.00, 'Medicamentos', 70, '2025-11-23 00:45:37', 1),
('PRO-25032', 'Ivermectina 1%', 'Antiparasitario para ácaros y parásitos internos', 55.00, 'Medicamentos', 80, '2025-11-23 00:45:37', 1),
('PRO-25033', 'Milbemicina Oxima', 'Prevención de gusano del corazón y desparasitación', 150.00, 'Medicamentos', 65, '2025-11-23 00:45:37', 1),
('PRO-25034', 'Praziquantel 50mg', 'Desparasitante para tenias y parásitos planos', 70.00, 'Medicamentos', 50, '2025-11-23 00:45:37', 1),
('PRO-25035', 'Fenbendazol 250mg', 'Desparasitante de amplio espectro', 60.00, 'Medicamentos', 75, '2025-11-23 00:45:37', 1),
('PRO-25036', 'Selamectina Pipeta', 'Antiparasitario tópico mensual para perros y gatos', 220.00, 'Medicamentos', 40, '2025-11-23 00:45:37', 1),
('PRO-25037', 'Insulina Veterinaria', 'Para tratamiento de diabetes en mascotas', 350.00, 'Medicamentos', 20, '2025-11-23 00:45:37', 1),
('PRO-25038', 'Levotiroxina 0.2mg', 'Para hipotiroidismo canino', 95.00, 'Medicamentos', 35, '2025-11-23 00:45:37', 1),
('PRO-25039', 'Furosemida 40mg', 'Diurético para insuficiencia cardíaca', 40.00, 'Medicamentos', 45, '2025-11-23 00:45:37', 1),
('PRO-25040', 'Fenobarbital 60mg', 'Anticonvulsivo para epilepsia', 85.00, 'Medicamentos', 30, '2025-11-23 00:45:37', 1),
('PRO-25041', 'Omeprazol 20mg', 'Protector gástrico para úlceras', 50.00, 'Medicamentos', 60, '2025-11-23 00:45:37', 1),
('PRO-25042', 'Shampoo Medicado Clorhexidina', 'Para infecciones de piel y dermatitis', 180.00, 'Higiene', 25, '2025-11-23 00:45:37', 1),
('PRO-25043', 'Gotas Oftálmicas Antibióticas', 'Tratamiento para conjuntivitis e infecciones oculares', 120.00, 'Medicamentos', 40, '2025-11-23 00:45:37', 1),
('PRO-25044', 'Limpiador Ótico Medicado', 'Para infecciones de oído y ácaros', 95.00, 'Higiene', 35, '2025-11-23 00:45:37', 1),
('PRO-25045', 'Spray Cicatrizante', 'Para curación rápida de heridas y cortes', 110.00, 'Medicamentos', 50, '2025-11-23 00:45:37', 1),
('PRO-25046', 'Gel Dental con Clorhexidina', 'Para gingivitis y cuidado dental profesional', 140.00, 'Higiene', 30, '2025-11-23 00:45:37', 1),
('PRO-25047', 'Glucosamina con Condroitina', 'Suplemento articular avanzado', 280.00, 'Suplementos', 40, '2025-11-23 00:45:37', 1),
('PRO-25048', 'Omega 3 Concentrado', 'Aceite de pescado para piel y pelaje', 190.00, 'Suplementos', 55, '2025-11-23 00:45:37', 1),
('PRO-25049', 'Probiótico Veterinario', 'Para salud digestiva y flora intestinal', 160.00, 'Suplementos', 45, '2025-11-23 00:45:37', 1),
('PRO-25050', 'Multivitamínico Complejo', 'Suplemento vitamínico completo', 135.00, 'Suplementos', 60, '2025-11-23 00:45:37', 1),
('PRO-25051', 'Calcio con Vitamina D', 'Para huesos y desarrollo óseo', 110.00, 'Suplementos', 35, '2025-11-23 00:45:37', 1),
('PRO-25052', 'Alimento Renal para Gatos', 'Dieta especial para insuficiencia renal', 520.00, 'Alimentos', 20, '2025-11-23 00:45:37', 1),
('PRO-25053', 'Alimento Hepático para Perros', 'Dieta para problemas hepáticos', 480.00, 'Alimentos', 18, '2025-11-23 00:45:37', 1),
('PRO-25054', 'Alimento Urinario para Gatos', 'Para prevención de cristales urinarios', 460.00, 'Alimentos', 25, '2025-11-23 00:45:37', 1),
('PRO-25055', 'Alimento Hipocalórico', 'Dieta para reducción de peso', 420.00, 'Alimentos', 30, '2025-11-23 00:45:37', 1),
('PRO-25056', 'Alimento Gastrointestinal', 'Para mascotas con estómago sensible', 440.00, 'Alimentos', 28, '2025-11-23 00:45:37', 1),
('PRO-25057', 'Jeringas Estériles 3ml', 'Paquete de 100 jeringas estériles', 45.00, 'Suministros', 200, '2025-11-23 00:45:37', 1),
('PRO-25058', 'Guantes de Latex Talla M', 'Caja de 100 guantes estériles', 35.00, 'Suministros', 150, '2025-11-23 00:45:37', 1),
('PRO-25059', 'Vendas Elásticas 10cm', 'Rollos de venda elástica veterinaria', 25.00, 'Suministros', 80, '2025-11-23 00:45:37', 1),
('PRO-25060', 'Gasas Estériles 10x10', 'Paquete de 50 gasas estériles', 30.00, 'Suministros', 120, '2025-11-23 00:45:37', 1),
('PRO-25061', 'Tiras Reactivas Orina', 'Para análisis urinario completo', 180.00, 'Suministros', 40, '2025-11-23 00:45:37', 1),
('PRO-25062', 'Kit de Reanimación', 'Kit básico para emergencias críticas', 450.00, 'Salud', 15, '2025-11-23 00:45:37', 1),
('PRO-25063', 'Solución Lactated Ringer', 'Fluido intravenoso para hidratación', 120.00, 'Medicamentos', 25, '2025-11-23 00:45:37', 1),
('PRO-25064', 'Oxígeno Portátil', 'Kit de oxígeno para emergencias respiratorias', 680.00, 'Salud', 10, '2025-11-23 00:45:37', 1),
('PRO-25065', 'Antídoto para Veneno', 'Kit de emergencia para intoxicaciones', 320.00, 'Medicamentos', 8, '2025-11-23 00:45:37', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recetas_medicas`
--

CREATE TABLE `recetas_medicas` (
  `id_receta` int(11) NOT NULL,
  `id_consulta` int(11) NOT NULL,
  `id_producto` varchar(10) NOT NULL,
  `dosis` varchar(100) NOT NULL,
  `frecuencia` varchar(100) NOT NULL,
  `duracion` varchar(100) NOT NULL,
  `instrucciones_especiales` text DEFAULT NULL,
  `fecha_prescripcion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id_servicio` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `duracion` varchar(50) NOT NULL,
  `estado` varchar(20) DEFAULT 'Disponible',
  `activo` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id_servicio`, `nombre`, `descripcion`, `precio`, `duracion`, `estado`, `activo`, `fecha_creacion`) VALUES
('SER-25001', 'Vacunacion', 'Vacunación inicial', 150.00, '30 minutos', 'Disponible', 1, '2025-11-10 06:10:41'),
('SER-25002', 'Consulta General', 'Consulta médica general para evaluación de mascotas', 200.00, '30 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25003', 'Desparasitación', 'Tratamiento interno y externo para parásitos', 180.00, '20 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25004', 'Estética Canina', 'Baño, corte de uñas y limpieza general', 350.00, '60 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25005', 'Estética Felina', 'Baño y arreglo especial para gatos', 400.00, '45 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25006', 'Cirugía Menor', 'Procedimientos quirúrgicos menores', 800.00, '90 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25007', 'Castración Canina', 'Procedimiento de esterilización para perros', 1200.00, '120 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25008', 'Castración Felina', 'Procedimiento de esterilización para gatos', 900.00, '90 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25009', 'Radiografía', 'Estudio de imagen diagnóstico', 450.00, '30 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25010', 'Ecografía', 'Estudio ultrasonográfico', 600.00, '45 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25011', 'Análisis de Sangre', 'Perfil bioquímico completo', 300.00, '15 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25012', 'Hospitalización', 'Cuidado médico por 24 horas', 800.00, '1440 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25013', 'Urgencias', 'Atención médica de emergencia', 500.00, '60 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25014', 'Vacunación Anual', 'Refuerzo anual de vacunas', 180.00, '20 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25015', 'Microchip', 'Implantación de microchip identificador', 250.00, '15 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25016', 'Limpieza Dental', 'Profilaxis dental completa', 700.00, '60 minutos', 'Disponible', 1, '2025-11-21 16:32:06'),
('SER-25017', 'Consulta de Especialidad', 'Consulta con veterinario especialista', 450.00, '45 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25018', 'Quimioterapia', 'Tratamiento oncológico para mascotas', 1200.00, '120 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25019', 'Fisioterapia', 'Rehabilitación física y terapia', 350.00, '45 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25020', 'Oftalmología', 'Consulta especializada en ojos', 500.00, '40 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25021', 'Dermatología', 'Consulta especializada en piel', 480.00, '40 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25022', 'Cardiología', 'Evaluación cardíaca especializada', 550.00, '50 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25023', 'Odontología Avanzada', 'Tratamientos dentales complejos', 850.00, '75 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25024', 'Endoscopia', 'Procedimiento diagnóstico interno', 900.00, '60 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25025', 'Tomografía', 'Estudio tomográfico avanzado', 1500.00, '90 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25026', 'Hospitalización UCI', 'Cuidados intensivos 24 horas', 1200.00, '1440 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25027', 'Terapia de Fluidos', 'Hidratación intravenosa', 300.00, '180 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25028', 'Curación de Heridas', 'Limpieza y tratamiento de heridas', 200.00, '30 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25029', 'Sutura de Heridas', 'Cierre quirúrgico de heridas', 400.00, '45 minutos', 'Disponible', 1, '2025-11-23 00:45:17'),
('SER-25030', 'Extracción de Cuerpo Extraño', 'Remoción de objetos ingeridos', 800.00, '30 minutos', 'Disponible', 1, '2025-11-23 00:45:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_aplicados`
--

CREATE TABLE `servicios_aplicados` (
  `id_servicio_aplicado` int(11) NOT NULL,
  `id_consulta` int(11) NOT NULL,
  `id_servicio` varchar(10) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_aplicacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `tipo_usuario` enum('administrador','recepcionista','veterinario','gerente') NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) DEFAULT 1,
  `id_empleado` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `contraseña`, `nombre_completo`, `tipo_usuario`, `fecha_creacion`, `activo`, `id_empleado`) VALUES
(1, 'recepcionista', 'recep2025', 'Ana Pérez Gómez', 'recepcionista', '2025-11-09 22:43:36', 1, 'EMP-250004'),
(2, 'administrador', 'admin2025', 'Leonardo García', 'administrador', '2025-11-10 01:08:36', 1, 'EMP-250006'),
(10, 'veterinario', 'vet2025', 'Daniel Lopez Hernandez', 'veterinario', '2025-11-21 22:52:25', 1, 'EMP-250001');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `folio` varchar(20) NOT NULL,
  `id_cliente` varchar(15) DEFAULT NULL,
  `id_empleado` varchar(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha_venta` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('completada','cancelada') DEFAULT 'completada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `folio`, `id_cliente`, `id_empleado`, `total`, `fecha_venta`, `estado`) VALUES
(1, 'VTA-20251121-2981', NULL, 'EMP-250004', 620.00, '2025-11-21 16:52:29', 'completada'),
(2, 'VTA-20251121-2319', NULL, 'EMP-250004', 290.00, '2025-11-21 17:01:47', 'completada'),
(3, 'VTA-20251121-6842', NULL, 'EMP-250004', 240.00, '2025-11-21 17:56:42', 'completada'),
(4, 'VTA-20251123-5211', 'VC-250005', 'EMP-250004', 95.00, '2025-11-23 04:14:37', 'completada'),
(5, 'VTA-20251123-2076', NULL, 'EMP-250004', 1100.00, '2025-11-23 04:23:40', 'completada');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_mascota` (`id_mascota`),
  ADD KEY `id_veterinario` (`id_veterinario`),
  ADD KEY `id_servicio` (`id_servicio`),
  ADD KEY `id_estatus` (`id_estatus`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `consultas_veterinarias`
--
ALTER TABLE `consultas_veterinarias`
  ADD PRIMARY KEY (`id_consulta`),
  ADD KEY `id_expediente` (`id_expediente`),
  ADD KEY `id_cita` (`id_cita`),
  ADD KEY `id_veterinario` (`id_veterinario`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id_empleado`);

--
-- Indices de la tabla `estatus_citas`
--
ALTER TABLE `estatus_citas`
  ADD PRIMARY KEY (`id_estatus`);

--
-- Indices de la tabla `expedientes_mascotas`
--
ALTER TABLE `expedientes_mascotas`
  ADD PRIMARY KEY (`id_expediente`),
  ADD KEY `id_mascota` (`id_mascota`);

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id_mascota`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id_notificacion`),
  ADD KEY `id_veterinario` (`id_veterinario`),
  ADD KEY `id_cita` (`id_cita`);

--
-- Indices de la tabla `ofertas`
--
ALTER TABLE `ofertas`
  ADD PRIMARY KEY (`id_oferta`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `recetas_medicas`
--
ALTER TABLE `recetas_medicas`
  ADD PRIMARY KEY (`id_receta`),
  ADD KEY `id_consulta` (`id_consulta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id_servicio`);

--
-- Indices de la tabla `servicios_aplicados`
--
ALTER TABLE `servicios_aplicados`
  ADD PRIMARY KEY (`id_servicio_aplicado`),
  ADD KEY `id_consulta` (`id_consulta`),
  ADD KEY `id_servicio` (`id_servicio`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `fk_usuario_empleado` (`id_empleado`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD UNIQUE KEY `folio` (`folio`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_empleado` (`id_empleado`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `consultas_veterinarias`
--
ALTER TABLE `consultas_veterinarias`
  MODIFY `id_consulta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `estatus_citas`
--
ALTER TABLE `estatus_citas`
  MODIFY `id_estatus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `expedientes_mascotas`
--
ALTER TABLE `expedientes_mascotas`
  MODIFY `id_expediente` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id_notificacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `recetas_medicas`
--
ALTER TABLE `recetas_medicas`
  MODIFY `id_receta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicios_aplicados`
--
ALTER TABLE `servicios_aplicados`
  MODIFY `id_servicio_aplicado` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`),
  ADD CONSTRAINT `citas_ibfk_3` FOREIGN KEY (`id_veterinario`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `citas_ibfk_4` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`),
  ADD CONSTRAINT `citas_ibfk_5` FOREIGN KEY (`id_estatus`) REFERENCES `estatus_citas` (`id_estatus`);

--
-- Filtros para la tabla `consultas_veterinarias`
--
ALTER TABLE `consultas_veterinarias`
  ADD CONSTRAINT `consultas_veterinarias_ibfk_1` FOREIGN KEY (`id_expediente`) REFERENCES `expedientes_mascotas` (`id_expediente`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultas_veterinarias_ibfk_2` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultas_veterinarias_ibfk_3` FOREIGN KEY (`id_veterinario`) REFERENCES `empleados` (`id_empleado`);

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_ventas_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `expedientes_mascotas`
--
ALTER TABLE `expedientes_mascotas`
  ADD CONSTRAINT `expedientes_mascotas_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`) ON DELETE CASCADE;

--
-- Filtros para la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD CONSTRAINT `mascotas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `notificaciones_ibfk_1` FOREIGN KEY (`id_veterinario`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `notificaciones_ibfk_2` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE CASCADE;

--
-- Filtros para la tabla `recetas_medicas`
--
ALTER TABLE `recetas_medicas`
  ADD CONSTRAINT `recetas_medicas_ibfk_1` FOREIGN KEY (`id_consulta`) REFERENCES `consultas_veterinarias` (`id_consulta`) ON DELETE CASCADE,
  ADD CONSTRAINT `recetas_medicas_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `servicios_aplicados`
--
ALTER TABLE `servicios_aplicados`
  ADD CONSTRAINT `servicios_aplicados_ibfk_1` FOREIGN KEY (`id_consulta`) REFERENCES `consultas_veterinarias` (`id_consulta`) ON DELETE CASCADE,
  ADD CONSTRAINT `servicios_aplicados_ibfk_2` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuario_empleado` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `ventas_ibfk_2` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
