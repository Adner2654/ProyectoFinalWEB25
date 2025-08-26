<?php
// conexion.php - Conexión a la base de datos

// Configuración de la base de datos
define('DB_SERVER', 'localhost');
define('DB_DATABASE', 'ReporterRD');
define('DB_USERNAME', 'tu_usuario');
define('DB_PASSWORD', 'tu_password');

// Habilitar modo de depuración (desactivar en producción)
define('DEBUG_MODE', true);

// Configuración de zona horaria
date_default_timezone_set('America/Santo_Domingo');

// Función para obtener la conexión a la base de datos
function getDBConnection() {
    try {
        $serverName = DB_SERVER;
        $connectionOptions = array(
            "Database" => DB_DATABASE,
            "Uid" => DB_USERNAME,
            "PWD" => DB_PASSWORD,
            "CharacterSet" => "UTF-8",
            "ReturnDatesAsStrings" => true
        );
        
        $conn = sqlsrv_connect($serverName, $connectionOptions);
        
        if ($conn === false) {
            throw new Exception("Error de conexión: " . print_r(sqlsrv_errors(), true));
        }
        
        return $conn;
    } catch (Exception $e) {
        if (DEBUG_MODE) {
            die("Error de conexión: " . $e->getMessage());
        } else {
            error_log("Error de conexión a la base de datos: " . $e->getMessage());
            die("Error de conexión a la base de datos. Por favor, intente más tarde.");
        }
    }
}

// Función para ejecutar consultas de forma segura
function executeQuery($sql, $params = array()) {
    try {
        $conn = getDBConnection();
        
        $stmt = sqlsrv_query($conn, $sql, $params);
        
        if ($stmt === false) {
            throw new Exception("Error en la consulta: " . print_r(sqlsrv_errors(), true));
        }
        
        return $stmt;
    } catch (Exception $e) {
        if (DEBUG_MODE) {
            die("Error en la consulta: " . $e->getMessage());
        } else {
            error_log("Error en la consulta: " . $e->getMessage());
            return false;
        }
    }
}

// Función para obtener resultados como array asociativo
function fetchAll($stmt) {
    $results = array();
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $results[] = $row;
    }
    return $results;
}

// Función para sanitizar datos de entrada
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    
    return $data;
}

// Función para obtener el usuario actual de la sesión (simulada)
function getCurrentUser() {
    // En una implementación real, esto obtendría el usuario de la sesión
    // Por ahora, simulamos un usuario
    return array(
        'id' => 1,
        'nombre' => 'Usuario Demo',
        'email' => 'demo@reporterrd.com',
        'rol' => 'reportero'
    );
}
?>