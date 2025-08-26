<?php
require_once 'conexion.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$sql = "SELECT 
            c.id, c.incidencia_id, c.campo, c.valor_actual, c.valor_nuevo, c.fecha,
            i.titulo as titulo_incidencia, u.nombre as usuario_nombre
        FROM correcciones c
        INNER JOIN incidencias i ON c.incidencia_id = i.id
        INNER JOIN usuarios u ON c.usuario_id = u.id
        WHERE c.estado = 'pendiente'
        ORDER BY c.fecha DESC";

$stmt = executeQuery($sql);

if ($stmt) {
    $correcciones = fetchAll($stmt);
    echo json_encode($correcciones);
} else {
    echo json_encode(array());
}
?>