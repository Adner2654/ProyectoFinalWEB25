<?php
require_once 'conexion.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$sql = "SELECT 
            i.id, i.titulo, i.fecha, i.tipos, i.muertos, i.heridos, i.perdidas, 
            i.descripcion, i.foto, i.coordenadas, i.estado, i.fecha_creacion,
            p.nombre as provincia, m.nombre as municipio, u.nombre as usuario_nombre
        FROM incidencias i
        INNER JOIN provincias p ON i.provincia_id = p.id
        INNER JOIN municipios m ON i.municipio_id = m.id
        INNER JOIN usuarios u ON i.usuario_id = u.id
        WHERE i.estado = 'pendiente'
        ORDER BY i.fecha_creacion DESC";

$stmt = executeQuery($sql);

if ($stmt) {
    $incidencias = fetchAll($stmt);
    
    // Procesar tipos para cada incidencia
    foreach ($incidencias as &$incidencia) {
        $sql_tipos = "SELECT ti.nombre 
                      FROM incidencia_tipos it
                      INNER JOIN tipos_incidencia ti ON it.tipo_id = ti.id
                      WHERE it.incidencia_id = ?";
        $stmt_tipos = executeQuery($sql_tipos, array($incidencia['id']));
        
        $tipos = array();
        while ($row = sqlsrv_fetch_array($stmt_tipos, SQLSRV_FETCH_ASSOC)) {
            $tipos[] = $row['nombre'];
        }
        
        $incidencia['tipos'] = implode(', ', $tipos);
    }
    
    echo json_encode($incidencias);
} else {
    echo json_encode(array());
}
?>