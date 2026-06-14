<?php
// controllers/ProveedorController.php

class ProveedorController {
    
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        
        // Consultar los proveedores ordenados por nombre
        $query = $db->query("SELECT * FROM proveedores ORDER BY NombreProveedor ASC");
        $proveedores = $query->fetchAll(PDO::FETCH_ASSOC);
        
        require_once 'views/proveedores.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();

            // Mapeo directo con los campos del MER
            $nombre    = $_POST['nombre_proveedor'];
            $direccion = $_POST['direccion'];
            $telefono  = $_POST['telefono'];
            $email     = $_POST['email'];
            $contacto  = $_POST['contacto_nombre'];
            $notas     = isset($_POST['notas']) ? $_POST['notas'] : '';

            try {
                $sql = "INSERT INTO proveedores (NombreProveedor, Direccion, Telefono, Email, ContactoNombre, Notas) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([$nombre, $direccion, $telefono, $email, $contacto, $notas]);

                header("Location: index.php?c=proveedor&a=index&status=success&msg=Proveedor registrado con éxito.");
                exit();
            } catch (Exception $e) {
                die("<h3>Error al registrar proveedor:</h3>" . $e->getMessage());
            }
        }
    }
}
?>