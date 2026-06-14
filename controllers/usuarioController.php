<?php
// controllers/UsuarioController.php

class UsuarioController {
    
    public function index() {
    // 1. Conectar a la base de datos
        $database = new Database();
        $db = $database->getConnection();
        
        // 2. ✨ LA CORRECCIÓN: Usamos SELECT * para evitar conflictos con los nombres de las columnas
        $query = "SELECT * FROM usuarios ORDER BY ID_Usuario DESC";
        $stmt = $db->query($query);
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 3. Cargar la vista principal de usuarios
        require_once 'views/usuarios.php';
    }

    // controllers/UsuarioController.php -> método guardar()
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            
            // 1. Capturar los valores exactos enviados por el POST del formulario
            $nombreUsuario = $_POST['NombreUsuario'];
            $rol           = $_POST['Rol'];
            
            // Encriptamos la contraseña con BCRYPT para máxima seguridad
            $passwordHash  = password_hash($_POST['Password'], PASSWORD_BCRYPT); 

            try {
                // 2. Definimos el INSERT apuntando a tus 3 columnas editables de la BD
                $sql = "INSERT INTO usuarios (NombreUsuario, Password, Rol) VALUES (?, ?, ?)";
                $stmt = $db->prepare($sql);
                
                // 3. Ejecutamos pasando las 3 variables mapeadas en estricto orden
                $stmt->execute([
                    $nombreUsuario,
                    $passwordHash,
                    $rol
                ]);

                // Redirección con mensaje de éxito de QA
                header("Location: index.php?c=usuario&a=index&status=success&msg=Usuario registrado con éxito.");
                exit();

            } catch (Exception $e) {
                // Captura de excepciones segura en caso de duplicados o fallos en la BD
                die("Error crítico al guardar el usuario en la BD: " . $e->getMessage());
            }
        }
    }
}