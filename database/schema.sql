-- Base de datos para evaluación de catedráticos
CREATE DATABASE IF NOT EXISTS evaluacion_catedraticos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE evaluacion_catedraticos;

-- Tabla de catedráticos
CREATE TABLE catedraticos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    curso VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_curso (curso)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de preguntas (5 preguntas fijas)
CREATE TABLE preguntas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pregunta TEXT NOT NULL,
    orden INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_orden (orden)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de evaluaciones
CREATE TABLE evaluaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    catedratico_id INT NOT NULL,
    comentario TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (catedratico_id) REFERENCES catedraticos(id) ON DELETE CASCADE,
    INDEX idx_catedratico (catedratico_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de respuestas individuales
CREATE TABLE respuestas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evaluacion_id INT NOT NULL,
    pregunta_id INT NOT NULL,
    puntuacion TINYINT NOT NULL CHECK (puntuacion >= 1 AND puntuacion <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (evaluacion_id) REFERENCES evaluaciones(id) ON DELETE CASCADE,
    FOREIGN KEY (pregunta_id) REFERENCES preguntas(id) ON DELETE CASCADE,
    INDEX idx_evaluacion (evaluacion_id),
    INDEX idx_pregunta (pregunta_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar las 5 preguntas fijas
INSERT INTO preguntas (pregunta, orden) VALUES
('Manejo del tema', 1),
('Claridad en las explicaciones', 2),
('Puntualidad y asistencia', 3),
('Metodología de enseñanza', 4),
('Disponibilidad para resolver dudas', 5);

-- Insertar catedráticos de ejemplo
INSERT INTO catedraticos (nombre, curso) VALUES
('Ing. Richard', 'Programación Web'),
('Ing. Tony', 'Bases de Datos'),
('Ing. Gaspar', 'Redes de Computadoras'),
('Ing. Otto', 'Sistemas Operativos'),
('Ing. Tezo', 'Inteligencia Artificial');

-- Vista para obtener estadísticas de catedráticos
CREATE VIEW vista_estadisticas_catedraticos AS
SELECT
    c.id,
    c.nombre,
    c.curso,
    COUNT(DISTINCT e.id) as total_evaluaciones,
    ROUND(AVG(r.puntuacion), 2) as promedio
FROM catedraticos c
LEFT JOIN evaluaciones e ON c.id = e.catedratico_id
LEFT JOIN respuestas r ON e.id = r.evaluacion_id
GROUP BY c.id, c.nombre, c.curso;

-- Vista para estadísticas detalladas por pregunta
CREATE VIEW vista_estadisticas_por_pregunta AS
SELECT
    c.id as catedratico_id,
    c.nombre as catedratico_nombre,
    p.id as pregunta_id,
    p.pregunta,
    p.orden,
    COUNT(r.id) as total_respuestas,
    ROUND(AVG(r.puntuacion), 2) as promedio
FROM catedraticos c
LEFT JOIN evaluaciones e ON c.id = e.catedratico_id
LEFT JOIN respuestas r ON e.id = r.evaluacion_id
LEFT JOIN preguntas p ON r.pregunta_id = p.id
GROUP BY c.id, c.nombre, p.id, p.pregunta, p.orden
ORDER BY c.id, p.orden;
