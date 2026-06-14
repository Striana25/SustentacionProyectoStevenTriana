<?php
// models/MovimientoModel.php
class MovimientoModel {
    private $conn;

    public function __construct($db) { 
        $this->conn = $db; 
    }

    public function registrar($id_prod, $tipo, $cant, $motivo, $id_user, $notas) {
        try {
            $this->conn->beginTransaction();

            // Insertar usando los nombres idénticos de tu tabla en phpMyAdmin
            $sql = "INSERT INTO movimientosinventario (ID_Producto, TipoMovimiento, Cantidad, FechaMovimiento, Motivo, ID_Usuario, Notas) 
                    VALUES (?, ?, ?, NOW(), ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            
            // Validar que no viajen vacíos
            $id_user = (!empty($id_user)) ? $id_user : 1; 
            $notas = (!empty($notas)) ? $notas : 'Sin observaciones';

            $stmt->execute([$id_prod, $tipo, $cant, $motivo, $id_user, $notas]);

            // Actualizar el Stock en la tabla de productos de inmediato
            require_once 'models/ProductoModel.php';
            $prodModel = new ProductoModel($this->conn);
            $prodModel->actualizarStock($id_prod, $cant, $tipo);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            // Si algo falla, romperá el ciclo y te dirá exactamente qué columna o restricción falló
            die("<h3>Error en Transacción SQL:</h3>" . $e->getMessage());
        }
    }
}
?>