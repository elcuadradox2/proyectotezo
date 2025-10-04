<?php

/**
 * Modelo para gestionar Evaluaciones
 */
class Evaluacion {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Crear una nueva evaluación con sus respuestas
     * @param int $catedratico_id
     * @param array $respuestas [['pregunta_id' => 1, 'puntuacion' => 5], ...]
     * @param string $comentario
     * @return int ID de la evaluación creada
     */
    public function create($catedratico_id, $respuestas, $comentario) {
        try {
            // Iniciar transacción
            $this->db->beginTransaction();

            // Insertar la evaluación
            $sql = "INSERT INTO evaluaciones (catedratico_id, comentario) VALUES (:catedratico_id, :comentario)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':catedratico_id', $catedratico_id, PDO::PARAM_INT);
            $stmt->bindParam(':comentario', $comentario);
            $stmt->execute();

            $evaluacion_id = $this->db->lastInsertId();

            // Insertar las respuestas
            $sql = "INSERT INTO respuestas (evaluacion_id, pregunta_id, puntuacion)
                    VALUES (:evaluacion_id, :pregunta_id, :puntuacion)";
            $stmt = $this->db->prepare($sql);

            foreach ($respuestas as $respuesta) {
                $stmt->bindParam(':evaluacion_id', $evaluacion_id, PDO::PARAM_INT);
                $stmt->bindParam(':pregunta_id', $respuesta['pregunta_id'], PDO::PARAM_INT);
                $stmt->bindParam(':puntuacion', $respuesta['puntuacion'], PDO::PARAM_INT);
                $stmt->execute();
            }

            // Confirmar transacción
            $this->db->commit();

            return $evaluacion_id;
        } catch (Exception $e) {
            // Revertir transacción en caso de error
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Validar los datos de una evaluación
     */
    public function validate($data) {
        $errors = [];

        // Validar catedratico_id
        if (!isset($data['catedratico_id']) || !is_numeric($data['catedratico_id'])) {
            $errors[] = "El campo 'catedratico_id' es requerido y debe ser numérico";
        }

        // Validar comentario (obligatorio y no vacío)
        if (!isset($data['comentario']) || trim($data['comentario']) === '') {
            $errors[] = "El campo 'comentario' es obligatorio y no puede estar vacío";
        }

        // Validar que exista el array de respuestas
        if (!isset($data['respuestas']) || !is_array($data['respuestas'])) {
            $errors[] = "El campo 'respuestas' es requerido y debe ser un array";
            return $errors;
        }

        // Validar que haya exactamente 5 respuestas
        if (count($data['respuestas']) !== 5) {
            $errors[] = "Se deben proporcionar exactamente 5 respuestas";
        }

        // Validar cada respuesta
        $preguntasRespondidas = [];
        foreach ($data['respuestas'] as $index => $respuesta) {
            // Validar estructura
            if (!isset($respuesta['pregunta_id']) || !isset($respuesta['puntuacion'])) {
                $errors[] = "La respuesta #" . ($index + 1) . " debe contener 'pregunta_id' y 'puntuacion'";
                continue;
            }

            // Validar que sean numéricos
            if (!is_numeric($respuesta['pregunta_id']) || !is_numeric($respuesta['puntuacion'])) {
                $errors[] = "La respuesta #" . ($index + 1) . " debe tener valores numéricos";
                continue;
            }

            // Validar rango de puntuación (1-5)
            if ($respuesta['puntuacion'] < 1 || $respuesta['puntuacion'] > 5) {
                $errors[] = "La puntuación de la respuesta #" . ($index + 1) . " debe estar entre 1 y 5";
            }

            // Verificar que no haya preguntas duplicadas
            if (in_array($respuesta['pregunta_id'], $preguntasRespondidas)) {
                $errors[] = "La pregunta con ID {$respuesta['pregunta_id']} está duplicada";
            } else {
                $preguntasRespondidas[] = $respuesta['pregunta_id'];
            }
        }

        return $errors;
    }

    /**
     * Obtener todas las evaluaciones de un catedrático
     */
    public function getByCatedratico($catedratico_id) {
        $sql = "SELECT
                    e.id,
                    e.catedratico_id,
                    e.comentario,
                    e.created_at,
                    AVG(r.puntuacion) as promedio
                FROM evaluaciones e
                INNER JOIN respuestas r ON e.id = r.evaluacion_id
                WHERE e.catedratico_id = :catedratico_id
                GROUP BY e.id
                ORDER BY e.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':catedratico_id', $catedratico_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtener el detalle completo de una evaluación
     */
    public function getById($id) {
        $sql = "SELECT
                    e.id,
                    e.catedratico_id,
                    c.nombre as catedratico_nombre,
                    c.curso,
                    e.comentario,
                    e.created_at
                FROM evaluaciones e
                INNER JOIN catedraticos c ON e.catedratico_id = c.id
                WHERE e.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $evaluacion = $stmt->fetch();

        if (!$evaluacion) {
            return null;
        }

        // Obtener las respuestas
        $sql = "SELECT
                    r.pregunta_id,
                    p.pregunta,
                    r.puntuacion
                FROM respuestas r
                INNER JOIN preguntas p ON r.pregunta_id = p.id
                WHERE r.evaluacion_id = :evaluacion_id
                ORDER BY p.orden";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':evaluacion_id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $evaluacion['respuestas'] = $stmt->fetchAll();

        return $evaluacion;
    }
}
