# Frontend de Ejemplo

Este es un frontend de ejemplo básico para consumir la API. **No es parte del entregable**, pero te sirve para probar la API visualmente.

## Archivos

- **formulario.html**: Formulario para crear evaluaciones
- **resultados.html**: Pantalla de resultados y estadísticas

## Cómo usar

### Opción 1: Abrir directamente en el navegador

1. Asegúrate de que la API esté corriendo:
   ```powershell
   cd C:\Users\jorge\OneDrive\Escritorio\TareaProyectoTezo
   php -S localhost:8000 -t public
   ```

2. Abre los archivos HTML directamente en tu navegador:
   - `formulario.html`
   - `resultados.html`

### Opción 2: Usar con un servidor web

Si tienes problemas con CORS, puedes usar un servidor web simple:

```powershell
# Con PHP
php -S localhost:3000 -t frontend-ejemplo

# O con Python
cd frontend-ejemplo
python -m http.server 3000
```

Luego abre: http://localhost:3000/formulario.html

## Características

### Formulario (formulario.html)
- ✅ Carga dinámica de catedráticos desde la API
- ✅ Carga dinámica de preguntas
- ✅ Sistema de calificación con estrellas (1-5)
- ✅ Campo de comentarios obligatorio
- ✅ Validación del lado del cliente
- ✅ Mensajes de éxito/error
- ✅ Responsive design

### Resultados (resultados.html)
- ✅ Estadísticas generales del seminario
- ✅ Promedio general de todas las evaluaciones
- ✅ Total de evaluaciones registradas
- ✅ Lista de catedráticos ordenados por promedio
- ✅ Vista detallada por catedrático (modal)
- ✅ Desglose de promedios por pregunta
- ✅ Responsive design

## Capturas

### Pantalla 1: Formulario
```
┌────────────────────────────────────────┐
│  📝 Evaluación de Catedráticos        │
├────────────────────────────────────────┤
│  Selecciona al Catedrático *          │
│  [Dr. Juan Pérez - Programación Web ▼]│
│                                        │
│  1. Manejo del tema *                  │
│     ★ ★ ★ ★ ★                          │
│                                        │
│  2. Claridad en las explicaciones *    │
│     ★ ★ ★ ★ ☆                          │
│                                        │
│  ... (3 preguntas más)                 │
│                                        │
│  Comentarios adicionales *             │
│  [Excelente profesor...]               │
│                                        │
│  [    Enviar Evaluación    ]           │
└────────────────────────────────────────┘
```

### Pantalla 2: Resultados
```
┌────────────────────────────────────────┐
│  📊 Resultados de Evaluaciones        │
├────────────────────────────────────────┤
│  ┌── Estadísticas Generales ─────────┐│
│  │  Promedio: 4.50  │  Total: 25    ││
│  └─────────────────────────────────────┘│
│                                        │
│  Dr. Juan Pérez                  4.80  │
│  Programación Web                      │
│  ★★★★★  10 evaluaciones                │
│                                        │
│  Dra. María García              4.50  │
│  Bases de Datos                        │
│  ★★★★★  8 evaluaciones                 │
└────────────────────────────────────────┘
```

## Tecnologías Usadas

- **HTML5**: Estructura
- **CSS3**: Estilos (Flexbox, Grid, Gradientes)
- **Vanilla JavaScript**: Lógica (Fetch API, DOM)
- **Sin frameworks**: Código nativo puro

## Personalización

Puedes personalizar:

1. **Colores**: Edita los gradientes en el CSS
2. **API URL**: Cambia la constante `API_URL` en el JavaScript
3. **Estilos**: Modifica el CSS según tus necesidades
4. **Validaciones**: Agrega más validaciones en JavaScript

## Limitaciones

Este es un ejemplo básico. Para producción considera:

- ❌ No tiene autenticación
- ❌ No tiene manejo avanzado de errores
- ❌ No tiene paginación (lista todos los catedráticos)
- ❌ No guarda estado en localStorage
- ❌ No tiene tests automatizados

## Mejoras Sugeridas (Opcional)

1. **Agregar autenticación**: JWT tokens
2. **Filtros y búsqueda**: En la pantalla de resultados
3. **Gráficas**: Usar Chart.js para visualizaciones
4. **Animaciones**: Mejorar la UX con transiciones
5. **Progressive Web App**: Hacer la app offline-first
6. **Framework moderno**: Migrar a React/Vue/Angular

## Nota Importante

**Este frontend NO es parte del entregable**. El entregable es la API REST (backend). Este frontend es solo para pruebas y demostración.
