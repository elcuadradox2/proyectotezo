<?php
/**
 * Endpoint para obtener la lista de catedráticos
 * GET /api/catedraticos.php
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Response.php';
require_once __DIR__ . '/../../src/models/Catedratico.php';

// Validar método HTTP
Response::validateMethod('GET');

try {
    $catedraticoModel = new Catedratico();
    $catedraticos = $catedraticoModel->getAll();

    Response::success($catedraticos, 'Catedráticos obtenidos exitosamente');
} catch (Exception $e) {
    error_log("Error en catedraticos.php: " . $e->getMessage());
    Response::error('Error al obtener los catedráticos', 500);
}
