<?php
require_once 'conexion.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Parámetros de filtro
$provincia_id = isset($_GET['provincia']) ? intval($_GET['provincia']) : null;
$tipo_id = isset($_GET['tipo']) ? intval($_GET['tipo']) : null;
$fecha_desde = isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : null;
$fecha_hasta = isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : null;
$busqueda = isset($_GET['busqueda']) ? sanitizeInput($_GET['busqueda']) : null;

// Construir la consulta base
$sql = "SELECT 
            i.id, i.titulo, i.fecha, i.tipos, i.muertos, i.heridos, i.perdidas, 
            i.descripcion, i.foto, i.coordenadas, i.estado, i.fecha_creacion,
            p.nombre as provincia, m.nombre as municipio, u.nombre as usuario_nombre
        FROM incidencias i
        INNER JOIN provincias p ON i.provincia_id = p.id
        INNER JOIN municipios m ON i.municipio_id = m.id
        INNER JOIN usuarios u ON i.usuario_id = u.id
        WHERE i.estado = 'validado'";

$params = array();

// Aplicar filtros
if ($provincia_id) {
    $sql .= " AND i.provincia_id = ?";
    $params[] = $provincia_id;
}

if ($tipo_id) {
    $sql .= " AND EXISTS (SELECT 1 FROM incidencia_tipos it WHERE it.incidencia_id = i.id AND it.tipo_id = ?)";
    $params[] = $tipo_id;
}

if ($fecha_desde) {
    $sql .= " AND i.fecha >= ?";
    $params[] = $fecha_desde;
}

if ($fecha_hasta) {
    $sql .= " AND i.fecha <= ?";
    $params[] = $fecha_hasta;
}

if ($busqueda) {
    $sql .= " AND (i.titulo LIKE ? OR i.descripcion LIKE ?)";
    $params[] = '%' . $busqueda . '%';
    $params[] = '%' . $busqueda . '%';
}

// Ordenar y limitar
$sql .= " ORDER BY i.fecha DESC";

// Ejecutar consulta
$stmt = executeQuery($sql, $params);

if ($stmt) {
    $incidencias = fetchAll($stmt);
    echo json_encode($incidencias);
} else {
    echo json_encode(array());
}
?>