<?php
// controllers/DashboardController.php

class DashboardController {
    
    public function index() {
        // 1. Conexión a la base de datos real
        $database = new Database();
        $db = $database->getConnection();
        
        // 2. Consultar Métricas Clave
        // Total de productos diferentes
        $queryTotal = $db->query("SELECT COUNT(*) as total FROM productos WHERE Activo = 1");
        $totalProductos = $queryTotal->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Productos con bajo inventario (StockActual <= StockMinimo)
        $queryCriticos = $db->query("SELECT COUNT(*) as criticos FROM productos WHERE StockActual <= StockMinimo AND Activo = 1");
        $productosCriticos = $queryCriticos->fetch(PDO::FETCH_ASSOC)['criticos'];
        
        // Total unidades físicas en bodega
        $queryUnidades = $db->query("SELECT SUM(StockActual) as unidades FROM productos WHERE Activo = 1");
        $totalUnidades = $queryUnidades->fetch(PDO::FETCH_ASSOC)['unidades'];

        // 3. Consultar Últimos 5 Movimientos (Auditoría Reciente)
        $queryMovs = $db->query("SELECT m.*, p.NombreProducto, u.NombreUsuario 
                                 FROM movimientosinventario m
                                 INNER JOIN productos p ON m.ID_Producto = p.ID_Producto
                                 LEFT JOIN usuarios u ON m.ID_Usuario = u.ID_Usuario
                                 ORDER BY m.FechaMovimiento DESC LIMIT 5");
        $movimientosRecientes = $queryMovs->fetchAll(PDO::FETCH_ASSOC);
        
        // 4. Cargar la vista del Dashboard
        require_once 'views/dashboard.php';
    }
}
?>