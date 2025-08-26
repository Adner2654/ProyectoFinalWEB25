<?php
require_once 'conexion.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $incidencia_id = isset($_POST['incidencia_id']) ? intval($_POST['incidencia_id']) : 0;
    $usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : 0;
    $comentario = isset($_POST['comentario']) ? sanitizeInput($_POST['comentario']) : '';
    
    if ($incidencia_id && $usuario_id && $comentario) {
        $sql = "INSERT INTO comentarios (incidencia_id, usuario_id, comentario) VALUES (?, ?, ?)";
        $stmt = executeQuery($sql, array($incidencia_id, $usuario_id, $comentario));
        
        if ($stmt) {
            echo json_encode(array(
                'success' => true,
                'message' => 'Comentario publicado correctamente'
            ));
        } else {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error al publicar el comentario'
            ));
        }
    } else {
        echo json_encode(array(
            'success' => false,
            'message' => 'Datos incompletos'
        ));
    }
} else {
    echo json_encode(array(
        'success' => false,
        'message' => 'Método no permitido'
    ));
}
?>