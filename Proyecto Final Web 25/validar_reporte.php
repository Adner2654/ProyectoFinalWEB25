<?php
require_once 'conexion.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']);
    $accion = $data['accion'];
    $motivo = isset($data['motivo']) ? sanitizeInput($data['motivo']) : '';
    
    // Obtener información del usuario validador (simulado)
    $validador_id = 1; // En una implementación real, esto vendría de la sesión
    
    if ($accion === 'validar') {
        $sql = "UPDATE incidencias SET estado = 'validado', validador_id = ?, fecha_validacion = GETDATE() WHERE id = ?";
        $params = array($validador_id, $id);
    } else if ($accion === 'rechazar') {
        $sql = "UPDATE incidencias SET estado = 'rechazado', validador_id = ?, fecha_validacion = GETDATE() WHERE id = ?";
        $params = array($validador_id, $id);
        
        // Aquí podrías guardar el motivo en otra tabla
    } else {
        echo json_encode(array('success' => false, 'message' => 'Acción no válida'));
        exit;
    }
    
    $stmt = executeQuery($sql, $params);
    
    if ($stmt) {
        echo json_encode(array('success' => true, 'message' => 'Reporte actualizado correctamente'));
    } else {
        echo json_encode(array('success' => false, 'message' => 'Error al actualizar el reporte'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'Método no permitido'));
}
?>