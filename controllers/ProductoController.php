<?php
// controllers/ProductoController.php

require_once 'models/ProductoModel.php';

class ProductoController {
    
    // Lista de productos principal
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        $productoM = new ProductoModel($db);
        $productos = $productoM->listar();
        
        require_once 'views/productos.php';
    }

    // 1. Desplegar el formulario de creación cargando los proveedores
    public function crear() {
        $database = new Database();
        $db = $database->getConnection();
        
        // Traer proveedores activos para el <select> del formulario
        $query = $db->query("SELECT ID_Proveedor, NombreProveedor FROM proveedores ORDER BY NombreProveedor ASC");
        $proveedores = $query->fetchAll(PDO::FETCH_ASSOC);
        
        require_once 'views/crear_producto.php';
    }

    // 2. Procesar la inserción del nuevo producto
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            
            // Mapeo estricto con los campos del MER
            $nombre       = $_POST['nombre_producto'];
            $descripcion  = $_POST['descripcion'];
            $sku          = $_POST['sku'];
            $precio_compra= $_POST['precio_compra'];
            $precio_venta = $_POST['precio_venta'];
            $id_proveedor = !empty($_POST['id_proveedor']) ? $_POST['id_proveedor'] : null;
            $stock_actual = $_POST['stock_actual'];
            $stock_minimo = $_POST['stock_minimo'];
            $unidad       = $_POST['unidad_medida'];

            try {
                $sql = "INSERT INTO productos (NombreProducto, Descripcion, SKU, PrecioCompra, PrecioVenta, ID_Proveedor, StockActual, StockMinimo, UnidadMedida, FechaCreacion, Activo) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 1)";
                $stmt = $db->prepare($sql);
                $stmt->execute([$nombre, $descripcion, $sku, $precio_compra, $precio_venta, $id_proveedor, $stock_actual, $stock_minimo, $unidad]);

                header("Location: index.php?c=producto&a=index&status=success&msg=Producto añadido correctamente al catálogo.");
                exit();
            } catch (Exception $e) {
                die("<h3>Error al guardar producto:</h3>" . $e->getMessage());
            }
        }
    }
    public function editar() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $database = new Database();
            $db = $database->getConnection();
            
            // 1. Obtener los datos actuales del producto
            $stmt = $db->prepare("SELECT * FROM productos WHERE ID_Producto = ?");
            $stmt->execute([$id]);
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // 2. Traer los proveedores para mantener el select dinámico
            $queryProv = $db->query("SELECT ID_Proveedor, NombreProveedor FROM proveedores ORDER BY NombreProveedor ASC");
            $proveedores = $queryProv->fetchAll(PDO::FETCH_ASSOC);
            
            if ($producto) {
                require_once 'views/editar_producto.php';
            } else {
                die("El producto no existe.");
            }
        }
    }
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            
            $id           = $_POST['id_producto'];
            $nombre       = $_POST['nombre_producto'];
            $descripcion  = $_POST['descripcion'];
            $sku          = $_POST['sku'];
            $precio_compra= $_POST['precio_compra'];
            $precio_venta = $_POST['precio_venta'];
            $id_proveedor = !empty($_POST['id_proveedor']) ? $_POST['id_proveedor'] : null;
            $stock_minimo = $_POST['stock_minimo'];
            $unidad       = $_POST['unidad_medida'];

            try {
                $sql = "UPDATE productos 
                        SET NombreProducto = ?, Descripcion = ?, SKU = ?, PrecioCompra = ?, PrecioVenta = ?, ID_Proveedor = ?, StockMinimo = ?, UnidadMedida = ? 
                        WHERE ID_Producto = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$nombre, $descripcion, $sku, $precio_compra, $precio_venta, $id_proveedor, $stock_minimo, $unidad, $id]);

                header("Location: index.php?c=producto&a=index&status=success&msg=Producto actualizado correctamente.");
                exit();
            } catch (Exception $e) {
                die("Error al actualizar el producto: " . $e->getMessage());
            }
        }      
    }
}
?>