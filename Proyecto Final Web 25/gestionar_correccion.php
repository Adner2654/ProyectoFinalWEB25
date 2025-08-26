<?php
require_once 'conexion.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']);
    $accion = $data['accion'];
    $motivo = isset($data['motivo']) ? sanitizeInput($data['motivo']) : '';
    
    // Obtener información de la corrección
    $sql = "SELECT * FROM correcciones WHERE id = ?";
    $stmt = executeQuery($sql, array($id));
    $correccion = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    
    if (!$correccion) {
        echo json_encode(array('success' => false, 'message' => 'Corrección no encontrada'));
        exit;
    }
    
    // Obtener información del validador (simulado)
    $validador_id = 1; // En una implementación real, esto vendría de la sesión
    
    if ($accion === 'aprobar') {
        // Aplicar la corrección a la incidencia
        $sql_update = "UPDATE incidencias SET {$correccion['campo']} = ? WHERE id = ?";
        $stmt_update = executeQuery($sql_update, array($correccion['valor_nuevo'], $correccion['incidencia_id']));
        
        if ($stmt_update) {
            // Marcar la corrección como aprobada
            $sql = "UPDATE correcciones SET estado = 'aprobado', validador_id = ?, fecha_validacion = GETDATE() WHERE id = ?";
            $params = array($validador_id, $id);
            $stmt = executeQuery($sql, $params);
            
            echo json_encode(array('success' => true, 'message' => 'Corrección aplicada y aprobada'));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Error al aplicar la corrección'));
        }
    } else if ($accion === 'rechazar') {
        // Marcar la corrección como rechazada
        $sql = "UPDATE correcciones SET estado = 'rechazado', validador_id = ?, fecha_validacion = GETDATE() WHERE id = ?";
        $params = array($validador_id, $id);
        $stmt = executeQuery($sql, $params);
        
        if ($stmt) {
            echo json_encode(array('success' => true, 'message' => 'Corrección rechazada'));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Error al rechazar la corrección'));
        }
    } else {
        echo json_encode(array('success' => false, 'message' => 'Acción no válida'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'Método no permitido'));
}
?>