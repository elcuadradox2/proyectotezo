# API REST - Evaluación de Catedráticos

Sistema de evaluación anónima de catedráticos con PHP nativo y MySQL.

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx) o PHP built-in server

## Instalación

1. Importar el archivo `database/schema.sql` en MySQL
2. Configurar credenciales en `config/database.php`
3. Iniciar servidor: `php -S localhost:8000 -t public`

## Endpoints de la API

### POST /api/evaluaciones.php
Crear una nueva evaluación

**Body:**
```json
{
  "catedratico_id": 1,
  "respuestas": [
    {"pregunta_id": 1, "puntuacion": 5},
    {"pregunta_id": 2, "puntuacion": 4},
    {"pregunta_id": 3, "puntuacion": 5},
    {"pregunta_id": 4, "puntuacion": 3},
    {"pregunta_id": 5, "puntuacion": 4}
  ],
  "comentario": "Excelente profesor, muy claro en sus explicaciones."
}
```

**Response:**
```json
{
  "success": true,
  "message": "Evaluación registrada exitosamente",
  "data": {
    "evaluacion_id": 1
  }
}
```

### GET /api/resultados.php
Obtener estadísticas de todos los catedráticos

**Response:**
```json
{
  "success": true,
  "data": {
    "promedio_general": 4.2,
    "total_evaluaciones": 25,
    "catedraticos": [
      {
        "id": 1,
        "nombre": "Dr. Juan Pérez",
        "curso": "Programación Web",
        "total_evaluaciones": 10,
        "promedio": 4.5
      }
    ]
  }
}
```

### GET /api/resultados.php?catedratico_id=1
Obtener estadísticas de un catedrático específico

**Response:**
```json
{
  "success": true,
  "data": {
    "catedratico": {
      "id": 1,
      "nombre": "Dr. Juan Pérez",
      "curso": "Programación Web",
      "total_evaluaciones": 10,
      "promedio": 4.5
    },
    "desglose_preguntas": [
      {
        "pregunta_id": 1,
        "pregunta": "Manejo del tema",
        "promedio": 4.8
      }
    ]
  }
}
```

### GET /api/catedraticos.php
Obtener lista de catedráticos

### GET /api/preguntas.php
Obtener lista de preguntas del formulario

## Estructura del Proyecto

```
TareaProyectoTezo/
├── config/
│   └── database.php          # Configuración de base de datos
├── database/
│   └── schema.sql            # Schema de base de datos
├── public/
│   ├── .htaccess            # Configuración Apache
│   ├── index.php            # Punto de entrada
│   └── api/
│       ├── evaluaciones.php # Endpoint evaluaciones
│       ├── resultados.php   # Endpoint resultados
│       ├── catedraticos.php # Endpoint catedráticos
│       └── preguntas.php    # Endpoint preguntas
├── src/
│   ├── Database.php         # Clase de conexión
│   ├── Response.php         # Clase para respuestas JSON
│   └── models/
│       ├── Evaluacion.php   # Modelo de evaluación
│       ├── Catedratico.php  # Modelo de catedrático
│       └── Pregunta.php     # Modelo de pregunta
└── README.md
```

## Testing con cURL

### Crear evaluación:
```bash
curl -X POST http://localhost:8000/api/evaluaciones.php \
  -H "Content-Type: application/json" \
  -d '{
    "catedratico_id": 1,
    "respuestas": [
      {"pregunta_id": 1, "puntuacion": 5},
      {"pregunta_id": 2, "puntuacion": 4},
      {"pregunta_id": 3, "puntuacion": 5},
      {"pregunta_id": 4, "puntuacion": 3},
      {"pregunta_id": 5, "puntuacion": 4}
    ],
    "comentario": "Excelente profesor"
  }'
```

### Obtener resultados:
```bash
curl http://localhost:8000/api/resultados.php
```
