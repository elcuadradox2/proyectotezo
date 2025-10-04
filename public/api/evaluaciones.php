<?php
/**
 * Endpoint para crear evaluaciones
 * POST /api/evaluaciones.php
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Response.php';
require_once __DIR__ . '/../../src/models/Evaluacion.php';
require_once __DIR__ . '/../../src/models/Catedratico.php';
require_once __DIR__ . '/../../src/models/Pregunta.php';

// Validar método HTTP
Response::validateMethod('POST');

try {
    // Obtener datos del cuerpo de la petición
    $data = Response::getJsonInput();

    // Validar la estructura de los datos
    $evaluacionModel = new Evaluacion();
    $errors = $evaluacionModel->validate($data);

    if (!empty($errors)) {
        Response::error('Datos inválidos', 400, $errors);
    }

    // Verificar que el catedrático exista
    $catedraticoModel = new Catedratico();
    if (!$catedraticoModel->exists($data['catedratico_id'])) {
        Response::error('El catedrático especificado no existe', 404);
    }

    // Verificar que todas las preguntas existan
    $preguntaModel = new Pregunta();
    $preguntaIds = array_column($data['respuestas'], 'pregunta_id');

    if (!$preguntaModel->validateIds($preguntaIds)) {
        Response::error('Una o más preguntas especificadas no existen', 404);
    }

    // Verificar que se respondan las 5 preguntas del sistema
    $totalPreguntas = $preguntaModel->count();
    if (count($data['respuestas']) !== $totalPreguntas) {
        Response::error("Se deben responder las $totalPreguntas preguntas", 400);
    }

    // Crear la evaluación
    $evaluacion_id = $evaluacionModel->create(
        $data['catedratico_id'],
        $data['respuestas'],
        $data['comentario']
    );

    Response::success(
        ['evaluacion_id' => $evaluacion_id],
        'Evaluación registrada exitosamente',
        201
    );

} catch (Exception $e) {
    error_log("Error en evaluaciones.php: " . $e->getMessage());
    Response::error('Error al procesar la evaluación', 500);
}
