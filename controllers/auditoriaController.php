<?php
// controllers/AuditoriaController.php

class auditoriaController {
    
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        
        // Consulta para traer el historial (puedes adaptarla según tus tablas reales)
        // Aquí asumimos que tienes una tabla de movimientos, historial o auditoria.
        $query = "SELECT m.*, u.NombreUsuario as NombreUsuario 
                  FROM movimientosinventario m 
                  LEFT JOIN usuarios u ON m.ID_Usuario = u.ID_Usuario 
                  ORDER BY m.FechaMovimiento DESC, m.ID_Movimiento DESC";
                  
        try {
            $stmt = $db->query($query);
            $auditorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            // Si tu tabla de movimientos se estructura diferente, usamos un SELECT básico preventivo
            $query = "SELECT * FROM movimientosinventario ORDER BY ID_Movimiento DESC";
            $stmt = $db->query($query);
            $auditorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        // Cargar la vista de auditoría
        require_once 'views/auditoria.php';
    }
}