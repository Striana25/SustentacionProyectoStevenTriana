<?php
// controllers/AuthController.php

class AuthController {
    
    // Muestra la vista del login
    public function login() {
        require_once 'views/login.php';
    }

    // Procesa el formulario de inicio de sesión
    public function procesar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $usuario = $_POST['usuario'];
            $password = $_POST['password'];

            // Usuarios de prueba manuales para el flujo rápido
            if ($usuario === 'admin' && $password === 'admin123') {
                $_SESSION['user'] = [
                    'id' => 1,
                    'nombre' => 'Administrador Sistema',
                    'rol' => 'Administrador'
                ];
                header("Location: index.php?c=producto&a=index");
                exit();
            } elseif ($usuario === 'almacen' && $password === 'almacen123') {
                $_SESSION['user'] = [
                    'id' => 2,
                    'nombre' => 'Almacenista Turno',
                    'rol' => 'Almacenista'
                ];
                header("Location: index.php?c=producto&a=index");
                exit();
            } else {
                // Si falla, redirige al login con error
                header("Location: index.php?c=auth&a=login&status=error&msg=Usuario o contraseña incorrectos");
                exit();
            }
        }
    }

    // Cierra la sesión
    public function logout() {
        session_destroy();
        header("Location: index.php?c=auth&a=login");
        exit();
    }
}
?>