<?php
require_once 'conexion.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Obtener estadísticas
$stats = array();

// Reportes pendientes
$sql = "SELECT COUNT(*) as count FROM incidencias WHERE estado = 'pendiente'";
$stmt = executeQuery($sql);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$stats['pendientes'] = $row['count'];

// Reportes validados
$sql = "SELECT COUNT(*) as count FROM incidencias WHERE estado = 'validado'";
$stmt = executeQuery($sql);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$stats['validados'] = $row['count'];

// Reportes rechazados
$sql = "SELECT COUNT(*) as count FROM incidencias WHERE estado = 'rechazado'";
$stmt = executeQuery($sql);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$stats['rechazados'] = $row['count'];

// Total de reportes
$stats['totales'] = $stats['pendientes'] + $stats['validados'] + $stats['rechazados'];

echo json_encode($stats);
?>