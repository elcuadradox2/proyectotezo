<?php

/**
 * Modelo para gestionar Preguntas
 */
class Pregunta {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtener todas las preguntas ordenadas
     */
    public function getAll() {
        $sql = "SELECT id, pregunta, orden FROM preguntas ORDER BY orden";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtener una pregunta por ID
     */
    public function getById($id) {
        $sql = "SELECT id, pregunta, orden FROM preguntas WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Verificar si existe una pregunta
     */
    public function exists($id) {
        $sql = "SELECT COUNT(*) FROM preguntas WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Obtener total de preguntas
     */
    public function count() {
        $sql = "SELECT COUNT(*) FROM preguntas";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    /**
     * Validar que todas las preguntas existan
     */
    public function validateIds($preguntaIds) {
        if (empty($preguntaIds)) {
            return false;
        }

        $placeholders = str_repeat('?,', count($preguntaIds) - 1) . '?';
        $sql = "SELECT COUNT(*) FROM preguntas WHERE id IN ($placeholders)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($preguntaIds);

        return $stmt->fetchColumn() == count($preguntaIds);
    }
}
