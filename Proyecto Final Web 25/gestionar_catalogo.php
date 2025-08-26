<?php
require_once 'conexion.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $tipo = $data['tipo'];
    $accion = $data['accion'];
    
    switch ($tipo) {
        case 'provincia':
            if ($accion === 'crear') {
                $nombre = sanitizeInput($data['nombre']);
                $sql = "INSERT INTO provincias (nombre) VALUES (?)";
                $stmt = executeQuery($sql, array($nombre));
                
                if ($stmt) {
                    echo json_encode(array('success' => true, 'message' => 'Provincia creada correctamente'));
                } else {
                    echo json_encode(array('success' => false, 'message' => 'Error al crear la provincia'));
                }
            }
            break;
            
        // Aquí puedes agregar más casos para otros tipos de catálogo y acciones
        
        default:
            echo json_encode(array('success' => false, 'message' => 'Tipo de catálogo no válido'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'Método no permitido'));
}
?>