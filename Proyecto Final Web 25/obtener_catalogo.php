<?php
require_once 'conexion.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';

switch ($tipo) {
    case 'provincias':
        $sql = "SELECT p.*, COUNT(m.id) as municipios_count 
                FROM provincias p 
                LEFT JOIN municipios m ON p.id = m.provincia_id 
                GROUP BY p.id, p.nombre, p.fecha_creacion, p.activo
                ORDER BY p.nombre";
        break;
        
    case 'municipios':
        $sql = "SELECT m.*, p.nombre as provincia_nombre 
                FROM municipios m 
                INNER JOIN provincias p ON m.provincia_id = p.id 
                ORDER BY p.nombre, m.nombre";
        break;
        
    case 'tipos':
        $sql = "SELECT * FROM tipos_incidencia ORDER BY nombre";
        break;
        
    default:
        echo json_encode(array());
        exit;
}

$stmt = executeQuery($sql);

if ($stmt) {
    $resultados = fetchAll($stmt);
    echo json_encode($resultados);
} else {
    echo json_encode(array());
}
?>