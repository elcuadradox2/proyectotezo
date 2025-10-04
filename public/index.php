<?php
/**
 * Punto de entrada principal de la API
 * GET /
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Response.php';

// Mostrar información de la API
Response::success([
    'nombre' => 'API Evaluación de Catedráticos',
    'version' => '1.0.0',
    'descripcion' => 'API REST para gestionar la evaluación anónima de catedráticos',
    'endpoints' => [
        'GET /' => 'Información de la API',
        'GET /api/catedraticos.php' => 'Listar todos los catedráticos',
        'GET /api/preguntas.php' => 'Listar todas las preguntas del formulario',
        'POST /api/evaluaciones.php' => 'Crear una nueva evaluación',
        'GET /api/resultados.php' => 'Obtener estadísticas generales del seminario',
        'GET /api/resultados.php?catedratico_id=X' => 'Obtener estadísticas de un catedrático específico'
    ]
], 'API funcionando correctamente');
