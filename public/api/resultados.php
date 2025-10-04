<?php
/**
 * Endpoint para obtener resultados y estadísticas
 * GET /api/resultados.php
 * GET /api/resultados.php?catedratico_id=X
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Response.php';
require_once __DIR__ . '/../../src/models/Catedratico.php';

// Validar método HTTP
Response::validateMethod('GET');

try {
    $catedraticoModel = new Catedratico();

    // Si se especifica un catedrático, devolver sus estadísticas
    if (isset($_GET['catedratico_id'])) {
        $catedratico_id = filter_var($_GET['catedratico_id'], FILTER_VALIDATE_INT);

        if ($catedratico_id === false || $catedratico_id <= 0) {
            Response::error('El parámetro catedratico_id debe ser un número entero válido', 400);
        }

        $resultado = $catedraticoModel->getEstadisticasPorCatedratico($catedratico_id);

        if (!$resultado) {
            Response::error('Catedrático no encontrado', 404);
        }

        Response::success($resultado, 'Estadísticas del catedrático obtenidas exitosamente');
    }
    // Si no se especifica, devolver estadísticas generales
    else {
        $promedioGeneral = $catedraticoModel->getPromedioGeneral();
        $catedraticos = $catedraticoModel->getEstadisticasGenerales();

        $resultado = [
            'promedio_general' => $promedioGeneral['promedio_general'] ?? 0,
            'total_evaluaciones' => $promedioGeneral['total_evaluaciones'] ?? 0,
            'catedraticos' => $catedraticos
        ];

        Response::success($resultado, 'Estadísticas generales obtenidas exitosamente');
    }

} catch (Exception $e) {
    error_log("Error en resultados.php: " . $e->getMessage());
    Response::error('Error al obtener los resultados', 500);
}
