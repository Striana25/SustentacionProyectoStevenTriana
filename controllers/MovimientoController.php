<?php
require_once 'models/MovimientoModel.php';
require_once 'models/ProductoModel.php';

class MovimientoController {
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        
        $productoM = new ProductoModel($db);
        $movimientoM = new MovimientoModel($db);
        
        $productos = $productoM->listar();
        require_once 'views/movimientos.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $movM = new MovimientoModel($db);

            $res = $movM->registrar(
                $_POST['id_producto'],
                $_POST['tipo_movimiento'],
                $_POST['cantidad'],
                $_POST['motivo'],
                $_SESSION['user']['id'],
                $_POST['notas']
            );

            if ($res) {
                header("Location: index.php?c=producto&a=index&status=success&msg=Movimiento registrado y Stock actualizado.");
            } else {
                header("Location: index.php?c=movimiento&a=index&status=error&msg=Error al registrar movimiento.");
            }
        }
    }
}
?>