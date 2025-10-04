<?php
/**
 * Endpoint para obtener la lista de preguntas
 * GET /api/preguntas.php
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Response.php';
require_once __DIR__ . '/../../src/models/Pregunta.php';

// Validar método HTTP
Response::validateMethod('GET');

try {
    $preguntaModel = new Pregunta();
    $preguntas = $preguntaModel->getAll();

    Response::success($preguntas, 'Preguntas obtenidas exitosamente');
} catch (Exception $e) {
    error_log("Error en preguntas.php: " . $e->getMessage());
    Response::error('Error al obtener las preguntas', 500);
}
