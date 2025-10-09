<?php

/**
 * Configuración de la base de datos
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'evaluacion_catedraticos');
define('DB_USER', 'root');
define('DB_PASS', ''); // Cambiar según tu configuración del servidor
define('DB_CHARSET', 'utf8mb4');

// Configuración de zona horaria
date_default_timezone_set('America/Guatemala');

// Configuración de errores
// En producción (servidor), cambiar display_errors a 0
error_reporting(E_ALL);
ini_set('display_errors', 1);  // 1 para ver errores en desarrollo, 0 para producción
ini_set('log_errors', 1);

// Configuración de CORS (ajustar según necesidades)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
