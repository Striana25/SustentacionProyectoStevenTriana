<?php
class ProductoModel {
    private $conn;

    public function __construct($db) { $this->conn = $db; }

    public function listar() {
        $query = "p.*, pr.NombreProveedor FROM productos p 
                  LEFT JOIN proveedores pr ON p.ID_Proveedor = pr.ID_Proveedor";
        $stmt = $this->conn->prepare("SELECT $query ORDER BY p.ID_Producto DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($data) {
        $sql = "INSERT INTO productos (NombreProducto, SKU, PrecioCompra, PrecioVenta, ID_Proveedor, StockActual, StockMinimo, Activo, FechaCreacion) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$data['nombre'], $data['sku'], $data['p_compra'], $data['p_venta'], $data['proveedor'], $data['stock'], $data['stock_min']]);
    }

    public function actualizarStock($id, $cantidad, $tipo) {
        // Si es Entrada suma, si es Salida resta
        $operador = ($tipo == 'Entrada') ? "+" : "-";
        $sql = "UPDATE productos SET StockActual = StockActual $operador ? WHERE ID_Producto = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$cantidad, $id]);
    }
}
?>