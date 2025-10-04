<?php

/**
 * Clase para generar respuestas JSON estandarizadas
 */
class Response {

    /**
     * Enviar respuesta exitosa
     */
    public static function success($data = null, $message = '', $statusCode = 200) {
        http_response_code($statusCode);
        echo json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }

    /**
     * Enviar respuesta de error
     */
    public static function error($message = 'Error en la petición', $statusCode = 400, $errors = null) {
        http_response_code($statusCode);
        $response = [
            'success' => false,
            'message' => $message
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit();
    }

    /**
     * Validar que el método HTTP sea el esperado
     */
    public static function validateMethod($expectedMethod) {
        if ($_SERVER['REQUEST_METHOD'] !== $expectedMethod) {
            self::error("Método no permitido. Se esperaba: $expectedMethod", 405);
        }
    }

    /**
     * Obtener datos del cuerpo de la petición (JSON)
     */
    public static function getJsonInput() {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            self::error('JSON inválido en el cuerpo de la petición', 400);
        }

        return $data;
    }

    /**
     * Validar campos requeridos
     */
    public static function validateRequired($data, $requiredFields) {
        $errors = [];

        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $errors[] = "El campo '$field' es requerido";
            }
        }

        if (!empty($errors)) {
            self::error('Faltan campos requeridos', 400, $errors);
        }
    }
}
