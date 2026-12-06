-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-11-2026 a las 20:38:25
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
-- Base de datos: `ctrl_store_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre_categoria` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre_categoria`, `descripcion`) VALUES
(1, 'Maquillaje Rostro', 'Bases, correctores, polvos compactos y rubores'),
(2, 'Maquillaje Ojos', 'Pestañinas, delineadores y paletas de sombras'),
(3, 'Cuidado Facial', 'Productos para la hidratación y limpieza del rostro'),
(4, 'Labiales', 'Labiales en barra, tintas, gloss y perfiladores'),
(12, 'Protección Solar', 'Bloqueadores y protectores solares'),
(22, '', NULL),
(23, 'JKL', NULL),
(24, 'JKL', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ciudad`
--

CREATE TABLE `ciudad` (
  `id_ciudad` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `id_dpto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ciudad`
--

INSERT INTO `ciudad` (`id_ciudad`, `nombre`, `id_dpto`) VALUES
(1, 'San Cristóbal', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `documento` varchar(20) DEFAULT NULL,
  `identificacion` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `ciudad` varchar(50) DEFAULT NULL,
  `id_ciudad` int(11) NOT NULL DEFAULT 1,
  `barrio` varchar(100) DEFAULT NULL,
  `codigoPostal` varchar(20) DEFAULT NULL,
  `departamento` varchar(100) NOT NULL DEFAULT 'Cundinamarca',
  `notas_envio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `documento`, `identificacion`, `nombre`, `email`, `telefono`, `direccion`, `ciudad`, `id_ciudad`, `barrio`, `codigoPostal`, `departamento`, `notas_envio`) VALUES
(1, NULL, '1012345678', 'Laura Gómez', 'laura.gomez@email.com', '3009998877', 'Calle 45 #12-34', 'Bogotá', 1, NULL, NULL, 'Cundinamarca', NULL),
(2, NULL, '1023456789', 'Camila Torres', 'camila.torres@email.com', '3119876543', 'Carrera 7 #89-12', 'Medellín', 1, NULL, NULL, 'Cundinamarca', NULL),
(3, NULL, '1034567890', 'Valeria Martínez', 'valeria.m@email.com', '3204567890', 'Av. Las Palmas #5-67', 'Bogotá - Cundinamarca', 1, '', '', 'Cundinamarca', NULL),
(4, NULL, '1045678901', 'Sofia Hernández', 'sofia.h@email.com', '3156789012', 'Calle 100 #15-20', 'Barranquilla', 1, NULL, NULL, 'Cundinamarca', NULL),
(5, NULL, '1056789012', 'Mariana López', 'mariana.lopez@email.com', '3183456789', 'Carrera 43A #1-50', 'Bucaramanga', 1, NULL, NULL, 'Cundinamarca', NULL),
(6, NULL, '', 'nnnn', 'vghbnjm', '888888888888888', 'vhbhnm56789', NULL, 1, NULL, NULL, 'Cundinamarca', NULL),
(126, '567788877', '3012222556', 'pedro', 'juan@gmail.com', '3012222556', 'tach', 'Cartagena - Bolívar', 1, 'tavh', '1300', 'Cundinamarca', NULL),
(135, '15777721', '3012620557', 'maria puerta', 'mariapuerta@gmail.com', '3012620557', 'olaya herrera', 'Medellín - Antioquia', 1, 'septor puntilla', '1300', 'Cundinamarca', NULL),
(136, '32215935', '3022620556', 'marie', 'marie@gmail.com', '3022620556', 'ksdjxmz,', 'Santa Marta - Magdalena', 1, 'ndsmx,', '1300', 'Cundinamarca', NULL),
(137, '23890888', '3012629669', 'marielys', 'marielys@gmail.com', '3012629669', 'magalena', 'Cartagena - Bolívar', 1, 'chico', '1300', 'Cundinamarca', NULL),
(138, '300990999', '37928309', 'mari', 'maeiijjsqgmail.com', '37928309', 'bkjlllllllllllldcm', 'Magangué - Bolívar', 1, 'kwdcwkcen', '1300', 'Cundinamarca', NULL),
(139, '32215935', '3012620556', 'juana', 'marielysqgmail.com', '3012620556', 'rencdxkmz', 'Cartagena - Bolívar', 1, 'ghj nkm,', '1300', 'Cundinamarca', NULL),
(142, '6899999999999999', '277777777777777', 'ssssssssssssssssss', 'njdcb ejhdbcejh', '277777777777777', 'm cnceckerjneirfn', 'Cartagena - Bolívar', 1, 'ekecken', '1300', 'Cundinamarca', NULL),
(143, '67768898978', '6566778', 'perro', 'dnjnccccccccccccccccccccccccc', '6566778', 'dcd', 'Cartagena - Bolívar', 1, 'dc', '1300', 'Cundinamarca', NULL),
(144, '6666666666', '300777777777', 'ale', 'ggvgvhhbjhbbhhbj', '300777777777', 'nbn', 'Bogotá - Cundinamarca', 1, 'jbvh', '987766', 'Cundinamarca', NULL),
(145, '34333333', 'ewsssssssssssssss', 'mddddddd', 'feffffffffffffffff', 'ewsssssssssssss', 'weeeeeeeeeeeeeee', 'Cartagena - Bolívar', 1, 'nnnswnssssssssss', '', 'Cundinamarca', NULL),
(146, '4355333345', '7878788998', '2eeeeee', 'dkf vkncke', '7878788998', 'dcdcd', 'Cartagena - Bolívar', 1, 'dcdw', '', 'Cundinamarca', NULL),
(147, '88', '88', 'bebe', '', '88', 'hvfaewjf', 'Cartagena - Bolívar', 1, 'wofenhorw', '1300', 'Cundinamarca', NULL),
(148, '355555555555', '3434344343', 'w2', 'fgbd', '3434344343', 'fb', 'Bogotá - Cundinamarca', 1, 'rgt', '32423', 'Cundinamarca', NULL),
(149, '7778', '54656676', 'jahefb', 'hgjgihxosxp', '54656676', 'Mssjbdkw', 'Bogotá - Cundinamarca', 1, 'kJXDKHD', '9979', 'Cundinamarca', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id_compra` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `id_proveedor` int(11) NOT NULL,
  `id_productos` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `iva` decimal(10,2) NOT NULL DEFAULT 0.00,
  `precio_compra` decimal(10,2) NOT NULL,
  `total_compra` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id_compra`, `fecha`, `id_proveedor`, `id_productos`, `cantidad`, `iva`, `precio_compra`, `total_compra`) VALUES
(2, '2026-10-20', 1, 6, 7, 0.00, 25000.00, 175000.00),
(22, '2026-11-07', 64, 108, 1, 0.00, 68.00, 68.00),
(23, '2026-11-07', 64, 108, 1, 0.00, 68.00, 68.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedido`
--

CREATE TABLE `detalle_pedido` (
  `id_detalle` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_pedido`
--

INSERT INTO `detalle_pedido` (`id_detalle`, `id_pedido`, `id_producto`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(11, 3, 8, 1, 52000.00, 52000.00),
(23, 19, 9, 1, 24000.00, 24000.00),
(25, 27, 96, 31, 45000.00, 1395000.00),
(28, 28, 10, 6, 75000.00, 450000.00),
(29, 28, 9, 1, 24000.00, 24000.00),
(31, 29, 9, 1, 24000.00, 24000.00),
(32, 30, 9, 1, 24000.00, 24000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dpto`
--

CREATE TABLE `dpto` (
  `id_dpto` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `dpto`
--

INSERT INTO `dpto` (`id_dpto`, `nombre`) VALUES
(1, 'Táchira');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marca`
--

CREATE TABLE `marca` (
  `id_marca` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `marca`
--

INSERT INTO `marca` (`id_marca`, `nombre`) VALUES
(1, 'Marca General');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `fecha_pedido` date NOT NULL,
  `monto_total` decimal(10,2) NOT NULL,
  `iva` decimal(10,2) NOT NULL DEFAULT 0.00,
  `id_usuario` int(11) NOT NULL,
  `estado` varchar(20) DEFAULT 'Nuevo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `id_cliente`, `fecha_pedido`, `monto_total`, `iva`, `id_usuario`, `estado`) VALUES
(2, 2, '2026-09-12', 68000.00, 0.00, 1, 'Nuevo'),
(3, 3, '2026-09-15', 64000.00, 0.00, 1, 'Entregado'),
(19, 139, '2026-11-03', 36000.00, 19760.00, 1, 'Nuevo'),
(28, 147, '2026-11-06', 486000.00, 166820.00, 1, 'Nuevo'),
(29, 148, '2026-11-06', 36000.00, 130530.00, 1, 'Nuevo'),
(30, 149, '2026-11-07', 36000.00, 6840.00, 1, 'Nuevo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_productos` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `valor_compra` decimal(10,2) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `id_marca` int(11) NOT NULL DEFAULT 1,
  `id_proveedor` int(11) NOT NULL,
  `cantidad_minima` int(11) NOT NULL DEFAULT 10,
  `cantidad_inicial` int(11) NOT NULL DEFAULT 0,
  `proveedor_text` varchar(100) DEFAULT NULL,
  `categoria_text` varchar(100) DEFAULT NULL,
  `precio_compra` decimal(10,2) DEFAULT 0.00,
  `precio_venta` decimal(10,2) DEFAULT 0.00,
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_productos`, `nombre`, `codigo`, `valor_compra`, `precio`, `stock`, `id_categoria`, `id_marca`, `id_proveedor`, `cantidad_minima`, `cantidad_inicial`, `proveedor_text`, `categoria_text`, `precio_compra`, `precio_venta`, `imagen`) VALUES
(6, 'Base Líquida Cobertura Total', 'PROD-001', 25000.00, 45000.00, 30, 1, 1, 1, 10, 30, NULL, NULL, 25000.00, 45000.00, NULL),
(7, 'Paleta de Sombras Nude', 'PROD-002', 35000.00, 68000.00, 20, 2, 1, 1, 10, 20, NULL, NULL, 35000.00, 68000.00, NULL),
(8, 'Sérum Hidratante Ácido Hialurónico', 'PROD-003', 28000.00, 52000.00, 40, 3, 1, 1, 10, 40, 'Proveedor Por Defecto', 'Protección Solar', 28000.00, 52000.00, NULL),
(9, 'Labial Mousse Mate Red', 'PROD-004', 12000.00, 24000.00, 49, 4, 1, 1, 10, 50, 'Proveedor Por Defecto', 'Skincare Coreano', 12000.00, 24000.00, NULL),
(102, 'mm', 'gv', 5.00, 20.00, -13, 1, 1, 1, 10, 10, '', 'General', 5.00, 20.00, NULL),
(108, 'maria', '7777', 0.00, 60.00, 2, 1, 1, 1, 10, 0, '', 'General', 0.00, 60.00, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` int(11) NOT NULL,
  `razon_social` varchar(150) NOT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id_proveedor`, `razon_social`, `direccion`, `telefono`, `email`) VALUES
(1, 'Proveedor Por Defe', 'Direccion Temporal', '000000', 'temporal@correo.com'),
(64, 'darana 5', '', '', ''),
(65, 'lllllllllllllllllllllllllllllllllllllllllllllllllllllllllllllllll', '', '', ''),
(66, 'Dariana', '', '', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `ident` varchar(15) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `direccion` varchar(150) NOT NULL,
  `celular` varchar(10) NOT NULL,
  `email` varchar(150) NOT NULL,
  `clave` varchar(150) NOT NULL,
  `rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `ident`, `nombre`, `direccion`, `celular`, `email`, `clave`, `rol`) VALUES
(1, '', 'Administrador General', '', '', 'marie@gmail.com', '12345', 'Admin'),
(2, '29876543', 'Carlos Perez', 'Av. Libertador, Sanare', '0414555123', 'carlos@ctrl.com', '1234', 'vendedor'),
(3, '30123456', 'admin', 'Calle 5, Quibor', '0424123456', 'admin', 'admin123', 'cajero');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `cliente` varchar(100) DEFAULT 'Cliente General',
  `cedula` varchar(20) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `id_productos` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `cantidad_total` int(11) DEFAULT 1,
  `iva` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `detalle` text DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Completada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `fecha`, `id_cliente`, `cliente`, `cedula`, `direccion`, `telefono`, `id_productos`, `id_usuario`, `cantidad`, `cantidad_total`, `iva`, `total`, `detalle`, `estado`) VALUES
(1, '2026-10-16', 1, 'Cliente General', NULL, NULL, NULL, 6, 1, 1, 1, 0.00, 45000.00, NULL, 'Completada'),
(40, '2026-11-06', 1, 'hbnnhnhb', '7676776878', 'jhkhbhb', '6776778877', 9, 3, 20, 20, 0.00, 480000.00, 'Labial Mousse Mate Red x20', 'Completada'),
(42, '2026-11-06', 1, 'ali', '000000000000', 'dc', '24', 102, 3, 6, 6, 0.00, 120.00, 'mm x6', 'Completada'),
(43, '2026-11-07', 1, 'm', 'io9099', ' nbj', '98', 102, 3, 17, 17, 0.00, 340.00, 'mm x17', 'Completada');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `ciudad`
--
ALTER TABLE `ciudad`
  ADD PRIMARY KEY (`id_ciudad`),
  ADD KEY `fk_ciudad_dpto` (`id_dpto`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `identificacion` (`identificacion`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_clientes_ciudad` (`id_ciudad`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `fk_compras_proveedores` (`id_proveedor`),
  ADD KEY `fk_compras_productos` (`id_productos`);

--
-- Indices de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD PRIMARY KEY (`id_detalle`);

--
-- Indices de la tabla `dpto`
--
ALTER TABLE `dpto`
  ADD PRIMARY KEY (`id_dpto`);

--
-- Indices de la tabla `marca`
--
ALTER TABLE `marca`
  ADD PRIMARY KEY (`id_marca`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `fk_pedidos_usuarios` (`id_usuario`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_productos`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `id_categoria` (`id_categoria`),
  ADD KEY `fk_productos_proveedores` (`id_proveedor`),
  ADD KEY `fk_productos_marca` (`id_marca`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `fk_ventas_clientes` (`id_cliente`),
  ADD KEY `fk_ventas_productos` (`id_productos`),
  ADD KEY `fk_ventas_usuarios` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `ciudad`
--
ALTER TABLE `ciudad`
  MODIFY `id_ciudad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=150;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `dpto`
--
ALTER TABLE `dpto`
  MODIFY `id_dpto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `marca`
--
ALTER TABLE `marca`
  MODIFY `id_marca` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_productos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ciudad`
--
ALTER TABLE `ciudad`
  ADD CONSTRAINT `fk_ciudad_dpto` FOREIGN KEY (`id_dpto`) REFERENCES `dpto` (`id_dpto`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `fk_clientes_ciudad` FOREIGN KEY (`id_ciudad`) REFERENCES `ciudad` (`id_ciudad`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `fk_compras_productos` FOREIGN KEY (`id_productos`) REFERENCES `productos` (`id_productos`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_compras_proveedores` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedidos_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE,
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_marca` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`id_marca`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_productos_proveedores` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`) ON UPDATE CASCADE,
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_ventas_clientes` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ventas_productos` FOREIGN KEY (`id_productos`) REFERENCES `productos` (`id_productos`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ventas_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
