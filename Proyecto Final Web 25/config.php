<?php
// config.php - Configuración centralizada para la aplicación

// Configuración de la base de datos usando variables de entorno
define('DB_SERVER', getenv('DB_SERVER') ?: 'localhost');
define('DB_DATABASE', getenv('DB_DATABASE') ?: 'ReporterRD');
define('DB_USERNAME', getenv('DB_USERNAME') ?: 'reporter_user');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');

// Otras configuraciones
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Habilitar modo de depuración (desactivar en producción)
define('DEBUG_MODE', true);

// Configuración de zona horaria
date_default_timezone_set('America/Santo_Domingo');

// Iniciar sesión
session_start();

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
?>