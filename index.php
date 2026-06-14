<?php
// index.php
session_start();
require_once 'config/database.php';

$controller = isset($_REQUEST['c']) ? $_REQUEST['c'] : 'auth';
$action = isset($_REQUEST['a']) ? $_REQUEST['a'] : 'login';

// Verificar sesión
if (!isset($_SESSION['user']) && $controller != 'auth') {
    header("Location: index.php?c=auth&a=login");
    exit();
}

switch ($controller) {
    case 'auth':
        require_once 'controllers/AuthController.php';
        $ctrl = new AuthController();
        break;
    case 'dashboard':
        require_once 'controllers/DashboardController.php';
        $ctrl = new DashboardController();
        break;
    case 'producto':
        require_once 'controllers/ProductoController.php';
        $ctrl = new ProductoController();
        break;
    case 'movimiento':
        require_once 'controllers/MovimientoController.php';
        $ctrl = new MovimientoController();
        break;
    case 'proveedor':
        require_once 'controllers/ProveedorController.php';
        $ctrl = new ProveedorController();
        break;
    case 'usuario':
        require_once 'controllers/usuarioController.php';
        $ctrl = new UsuarioController();
        break;
    case 'auditoria':
        require_once 'controllers/auditoriaController.php';
        $ctrl = new auditoriaController();
        break;
    default:
        die("Controlador no encontrado.");
}

$ctrl->$action();
?>