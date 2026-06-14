-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-06-2026 a las 04:18:27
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
-- Base de datos: `sistema_inventario_inventech`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientosinventario`
--

CREATE TABLE `movimientosinventario` (
  `ID_Movimiento` int(11) NOT NULL,
  `ID_Producto` int(11) DEFAULT NULL,
  `TipoMovimiento` varchar(50) DEFAULT NULL,
  `Cantidad` int(11) DEFAULT NULL,
  `FechaMovimiento` datetime DEFAULT current_timestamp(),
  `Motivo` varchar(100) DEFAULT NULL,
  `ID_Usuario` int(11) DEFAULT NULL,
  `Notas` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `movimientosinventario`
--

INSERT INTO `movimientosinventario` (`ID_Movimiento`, `ID_Producto`, `TipoMovimiento`, `Cantidad`, `FechaMovimiento`, `Motivo`, `ID_Usuario`, `Notas`) VALUES
(12, 3, 'Entrada', 10, '2026-06-07 23:22:25', 'Compra', 1, 'Sin observaciones'),
(13, 7, 'Salida', 1, '2026-06-08 23:03:12', 'Venta', 1, 'Venta'),
(14, 6, 'Salida', 1, '2026-06-09 00:09:01', 'Venta', 2, 'Venta licencia antivirus'),
(15, 5, 'Salida', 1, '2026-06-10 00:08:26', 'Venta', 2, 'Venta silla');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `ID_Producto` int(11) NOT NULL,
  `NombreProducto` varchar(255) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `SKU` varchar(50) DEFAULT NULL,
  `PrecioCompra` decimal(10,2) DEFAULT NULL,
  `PrecioVenta` decimal(10,2) DEFAULT NULL,
  `ID_Proveedor` int(11) DEFAULT NULL,
  `StockActual` int(11) DEFAULT 0,
  `StockMinimo` int(11) DEFAULT 5,
  `UnidadMedida` varchar(50) DEFAULT NULL,
  `FechaCreacion` datetime DEFAULT current_timestamp(),
  `Activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`ID_Producto`, `NombreProducto`, `Descripcion`, `SKU`, `PrecioCompra`, `PrecioVenta`, `ID_Proveedor`, `StockActual`, `StockMinimo`, `UnidadMedida`, `FechaCreacion`, `Activo`) VALUES
(2, 'Laptop Lenovo V15', 'Pantalla 15.6\", Core i5, 8GB RAM, 256GB SSD', 'LNV-V15-001', 1850000.00, 2450000.00, 1, 12, 5, 'Unidad', '2026-04-06 10:00:00', 1),
(3, 'Monitor Dell 24\"', 'Monitor Full HD con base ajustable y HDMI', 'DEL-P24-002', 620000.00, 890000.00, 1, 13, 5, 'Unidad', '2026-04-06 10:15:00', 1),
(4, 'Resma Papel Carta', 'Caja de 10 resmas de papel premium 75g', 'PPL-CRT-003', 145000.00, 195000.00, 2, 25, 10, 'Caja', '2026-04-06 10:30:00', 1),
(5, 'Silla Ergonómica', 'Silla de oficina con soporte lumbar ajustable', 'MUB-SIL-004', 380000.00, 550000.00, 2, 7, 3, 'Unidad', '2026-04-06 10:45:00', 1),
(6, 'Licencia Antivirus', 'Suscripción anual para 3 dispositivos', 'SFT-AV-005', 95000.00, 140000.00, 5, 49, 10, 'Licencia', '2026-04-06 11:00:00', 1),
(7, 'Teclado Redragon', 'Teclado mecanico ', 'TEC-RED-01', 250000.00, 300000.00, 7, 14, 12, 'Unidades', '2026-06-08 00:12:09', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `ID_Proveedor` int(11) NOT NULL,
  `NombreProveedor` varchar(255) NOT NULL,
  `Direccion` varchar(255) DEFAULT NULL,
  `Telefono` varchar(50) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `ContactoNombre` varchar(100) DEFAULT NULL,
  `Notas` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`ID_Proveedor`, `NombreProveedor`, `Direccion`, `Telefono`, `Email`, `ContactoNombre`, `Notas`) VALUES
(1, '[Proveedor1]', '[Calle 59 sur]', '[7166001]', '[test@test.com]', '[Steven Triana]', '[Proveedor Clorox]'),
(2, 'TecnoDistribuciones Bogotá', 'Calle 100 #15-20, Bogotá', '3101234567', 'ventas@tecnodist.co', 'Carlos Pérez', 'Proveedor principal de hardware y periféricos.'),
(3, 'Suministros Globales S.A.', 'Carrera 7 #72-10, Bogotá', '3209876543', 'info@suministrosglobal.com', 'Martha Gómez', 'Especialistas en mobiliario de oficina y papelería.'),
(4, 'Importaciones TechCol', 'Avenida El Dorado #69-20', '3005554433', 'contacto@techcol.com', 'Juan Reyes', 'Importador directo, excelente tiempo de entrega.'),
(5, 'Almacén Central de Insumos', 'Calle 13 #40-50, Bogotá', '3152223344', 'pedidos@centralinsumos.co', 'Elena Rodríguez', 'Precios mayoristas para insumos de limpieza.'),
(6, 'Soluciones Informáticas Ltda', 'Autopista Norte #120-30', '3128889900', 'soporte@solucionesinfo.com', 'Ricardo Díaz', 'Proveedor de software y licenciamiento.'),
(7, 'Soluciones TI', 'Calle 80', '3482949959', 'test@test.com', 'Pepito Pérez', ''),
(8, 'Proveedor 2', 'Calle 67 b', '312485966', 'test2@test.com', 'Diana', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `ID_Usuario` int(11) NOT NULL,
  `NombreUsuario` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`ID_Usuario`, `NombreUsuario`, `Password`, `Rol`) VALUES
(1, 'admin', 'admin123', 'Administrador'),
(2, 'almacen', 'almacen123', 'Almacenista'),
(7, 'admin', '$2y$10$ZedXgNcw72wRrsvpgclddu0jQXJxD7vjnHZYyw8nGZ9HJyS9dngc6', 'Admin'),
(8, 'pedro', '$2y$10$jr6DSldgptf/9Sn/OGbw9.b4WBndz4zEC08jFSLbNSq7kZ5UI4XB6', 'Almacenista'),
(9, 'admin_central', '$2y$10$8K.pU8S/v6NfRj7X8z7/6.8y2D7O4W8/7p6g5f4d3s2a1q0w9e8r7', 'Administrador'),
(10, 'pedro.almacen', '$2y$10$8K.pU8S/v6NfRj7X8z7/6.8y2D7O4W8/7p6g5f4d3s2a1q0w9e8r7', 'Almacenista'),
(11, 'ana.compras', '$2y$10$8K.pU8S/v6NfRj7X8z7/6.8y2D7O4W8/7p6g5f4d3s2a1q0w9e8r7', 'Almacenista'),
(12, 'jorge.bodega', '$2y$10$8K.pU8S/v6NfRj7X8z7/6.8y2D7O4W8/7p6g5f4d3s2a1q0w9e8r7', 'Almacenista'),
(13, 'lucia.gerencia', '$2y$10$8K.pU8S/v6NfRj7X8z7/6.8y2D7O4W8/7p6g5f4d3s2a1q0w9e8r7', 'Administrador'),
(19, 'steven.operario', '$2y$10$7lgyjhJ/Ud5zsHr20sde7e.nCwJF4ZHdfR30/n3nLsc.pQ29UGNcu', 'Operario');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `movimientosinventario`
--
ALTER TABLE `movimientosinventario`
  ADD PRIMARY KEY (`ID_Movimiento`),
  ADD KEY `ID_Producto` (`ID_Producto`),
  ADD KEY `ID_Usuario` (`ID_Usuario`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`ID_Producto`),
  ADD UNIQUE KEY `SKU` (`SKU`),
  ADD KEY `ID_Proveedor` (`ID_Proveedor`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`ID_Proveedor`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID_Usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `movimientosinventario`
--
ALTER TABLE `movimientosinventario`
  MODIFY `ID_Movimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `ID_Producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `ID_Proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID_Usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `movimientosinventario`
--
ALTER TABLE `movimientosinventario`
  ADD CONSTRAINT `movimientosinventario_ibfk_1` FOREIGN KEY (`ID_Producto`) REFERENCES `productos` (`ID_Producto`),
  ADD CONSTRAINT `movimientosinventario_ibfk_2` FOREIGN KEY (`ID_Usuario`) REFERENCES `usuarios` (`ID_Usuario`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`ID_Proveedor`) REFERENCES `proveedores` (`ID_Proveedor`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
