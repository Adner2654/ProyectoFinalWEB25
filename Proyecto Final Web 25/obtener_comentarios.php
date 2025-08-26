<?php
require_once 'conexion.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if (isset($_GET['incidencia_id'])) {
    $incidencia_id = intval($_GET['incidencia_id']);
    
    $sql = "SELECT c.*, u.nombre as usuario_nombre 
            FROM comentarios c
            INNER JOIN usuarios u ON c.usuario_id = u.id
            WHERE c.incidencia_id = ? AND c.activo = 1
            ORDER BY c.fecha DESC";
    
    $stmt = executeQuery($sql, array($incidencia_id));
    
    if ($stmt) {
        $comentarios = fetchAll($stmt);
        echo json_encode($comentarios);
    } else {
        echo json_encode(array());
    }
} else {
    echo json_encode(array());
}
?>