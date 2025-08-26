<?php
require_once 'conexion.php';

// Habilitar CORS para desarrollo
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener el usuario actual (simulado)
    $usuario = getCurrentUser();
    
    // Sanitizar todos los datos de entrada
    $titulo = sanitizeInput($_POST['title']);
    $fecha = sanitizeInput($_POST['date']);
    $tipos = isset($_POST['types']) ? implode(",", array_map('sanitizeInput', $_POST['types'])) : '';
    $provincia_id = intval($_POST['province']);
    $municipio_id = intval($_POST['municipality']);
    $barrio = sanitizeInput($_POST['neighborhood']);
    $muertos = intval($_POST['deaths']);
    $heridos = intval($_POST['injured']);
    $perdidas = floatval($_POST['losses']);
    $descripcion = sanitizeInput($_POST['description']);
    $redes_sociales = filter_var($_POST['social_media'], FILTER_SANITIZE_URL);
    $coordenadas = sanitizeInput($_POST['coordinates']);
    
    // Procesar imagen
    $foto_path = "";
    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($file_extension, $allowed_extensions)) {
            if ($_FILES["photo"]["size"] <= 5 * 1024 * 1024) { // 5MB
                $target_file = $target_dir . time() . "_" . uniqid() . "." . $file_extension;
                
                if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                    $foto_path = $target_file;
                }
            }
        }
    }
    
    // Insertar en la base de datos
    $sql = "INSERT INTO incidencias (titulo, fecha, tipos, provincia_id, municipio_id, barrio, muertos, heridos, perdidas, descripcion, redes_sociales, foto, coordenadas, usuario_id, estado) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente')";
    
    $params = array(
        $titulo, 
        $fecha, 
        $tipos, 
        $provincia_id, 
        $municipio_id, 
        $barrio, 
        $muertos, 
        $heridos, 
        $perdidas, 
        $descripcion, 
        $redes_sociales, 
        $foto_path, 
        $coordenadas,
        $usuario['id']
    );
    
    $stmt = executeQuery($sql, $params);
    
    if ($stmt) {
        // Obtener el ID de la incidencia insertada
        $sql = "SELECT SCOPE_IDENTITY() as id";
        $stmt = executeQuery($sql);
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        $incidencia_id = $row['id'];
        
        // Insertar tipos de incidencia en la tabla intermedia
        if (isset($_POST['types']) && is_array($_POST['types'])) {
            foreach ($_POST['types'] as $tipo) {
                $tipo_id = obtenerIdTipoIncidencia($tipo);
                if ($tipo_id) {
                    $sql = "INSERT INTO incidencia_tipos (incidencia_id, tipo_id) VALUES (?, ?)";
                    executeQuery($sql, array($incidencia_id, $tipo_id));
                }
            }
        }
        
        echo json_encode(array(
            'success' => true,
            'message' => 'Incidencia registrada correctamente. Será revisada por un validador antes de publicarse.',
            'id' => $incidencia_id
        ));
    } else {
        echo json_encode(array(
            'success' => false,
            'message' => 'Error al registrar la incidencia. Por favor, intente nuevamente.'
        ));
    }
} else {
    echo json_encode(array(
        'success' => false,
        'message' => 'Método no permitido'
    ));
}

// Función auxiliar para obtener el ID de un tipo de incidencia
function obtenerIdTipoIncidencia($tipo_nombre) {
    $sql = "SELECT id FROM tipos_incidencia WHERE nombre = ?";
    $stmt = executeQuery($sql, array($tipo_nombre));
    
    if ($stmt) {
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        return $row ? $row['id'] : false;
    }
    
    return false;
}
?>