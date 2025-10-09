<?php

/**
 * Modelo para gestionar Catedráticos
 */
class Catedratico {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtener todos los catedráticos
     */
    public function getAll() {
        $sql = "SELECT id, nombre, curso, created_at FROM catedraticos ORDER BY nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtener un catedrático por ID
     */
    public function getById($id) {
        $sql = "SELECT id, nombre, curso, created_at FROM catedraticos WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Verificar si existe un catedrático
     */
    public function exists($id) {
        $sql = "SELECT COUNT(*) FROM catedraticos WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Crear un nuevo catedrático
     */
    public function create($nombre, $curso) {
        $sql = "INSERT INTO catedraticos (nombre, curso) VALUES (:nombre, :curso)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':curso', $curso);
        $stmt->execute();
        return $this->db->lastInsertId();
    }

    /**
     * Obtener estadísticas de todos los catedráticos
     */
    public function getEstadisticasGenerales() {
        $sql = "SELECT
                    id,
                    nombre,
                    curso,
                    total_evaluaciones,
                    promedio
                FROM vista_estadisticas_catedraticos
                ORDER BY nombre";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtener estadísticas de un catedrático específico
     */
    public function getEstadisticasPorCatedratico($catedratico_id) {
        // Información general del catedrático
        $sql = "SELECT
                    id,
                    nombre,
                    curso,
                    total_evaluaciones,
                    promedio
                FROM vista_estadisticas_catedraticos
                WHERE id = :catedratico_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':catedratico_id', $catedratico_id, PDO::PARAM_INT);
        $stmt->execute();
        $catedratico = $stmt->fetch();

        if (!$catedratico) {
            return null;
        }

        // Desglose por pregunta
        $sql = "SELECT
                    pregunta_id,
                    pregunta,
                    orden,
                    total_respuestas,
                    promedio
                FROM vista_estadisticas_por_pregunta
                WHERE catedratico_id = :catedratico_id
                ORDER BY orden";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':catedratico_id', $catedratico_id, PDO::PARAM_INT);
        $stmt->execute();
        $desglose = $stmt->fetchAll();

        // Obtener comentarios de las evaluaciones
        $sql = "SELECT
                    comentario,
                    created_at
                FROM evaluaciones
                WHERE catedratico_id = :catedratico_id
                AND comentario IS NOT NULL
                AND comentario != ''
                ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':catedratico_id', $catedratico_id, PDO::PARAM_INT);
        $stmt->execute();
        $comentarios = $stmt->fetchAll();

        return [
            'catedratico' => $catedratico,
            'desglose_preguntas' => $desglose,
            'comentarios' => $comentarios
        ];
    }

    /**
     * Obtener promedio general de todas las evaluaciones
     */
    public function getPromedioGeneral() {
        $sql = "SELECT
                    COUNT(DISTINCT e.id) as total_evaluaciones,
                    COALESCE(ROUND(AVG(r.puntuacion), 2), 0) as promedio_general
                FROM evaluaciones e
                LEFT JOIN respuestas r ON e.id = r.evaluacion_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();

        // Asegurar que siempre devuelva números
        return [
            'total_evaluaciones' => (int)($result['total_evaluaciones'] ?? 0),
            'promedio_general' => (float)($result['promedio_general'] ?? 0)
        ];
    }
}
