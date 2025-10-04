# Script de PowerShell para testing de la API
# Guarda este archivo como test-api.ps1

Write-Host "=== Testing API Evaluación de Catedráticos ===" -ForegroundColor Cyan
Write-Host ""

$baseUrl = "http://localhost:8000"

# Test 1: Verificar que la API está funcionando
Write-Host "1. Probando endpoint principal..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$baseUrl/index.php" -Method Get
    Write-Host "✓ API funcionando" -ForegroundColor Green
    Write-Host ($response | ConvertTo-Json -Depth 3)
} catch {
    Write-Host "✗ Error: $_" -ForegroundColor Red
}
Write-Host ""

# Test 2: Obtener lista de catedráticos
Write-Host "2. Obteniendo lista de catedráticos..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$baseUrl/api/catedraticos.php" -Method Get
    Write-Host "✓ Catedráticos obtenidos" -ForegroundColor Green
    Write-Host ($response | ConvertTo-Json -Depth 3)
} catch {
    Write-Host "✗ Error: $_" -ForegroundColor Red
}
Write-Host ""

# Test 3: Obtener lista de preguntas
Write-Host "3. Obteniendo lista de preguntas..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$baseUrl/api/preguntas.php" -Method Get
    Write-Host "✓ Preguntas obtenidas" -ForegroundColor Green
    Write-Host ($response | ConvertTo-Json -Depth 3)
} catch {
    Write-Host "✗ Error: $_" -ForegroundColor Red
}
Write-Host ""

# Test 4: Crear una evaluación
Write-Host "4. Creando una nueva evaluación..." -ForegroundColor Yellow
$evaluacion = @{
    catedratico_id = 1
    respuestas = @(
        @{ pregunta_id = 1; puntuacion = 5 }
        @{ pregunta_id = 2; puntuacion = 4 }
        @{ pregunta_id = 3; puntuacion = 5 }
        @{ pregunta_id = 4; puntuacion = 4 }
        @{ pregunta_id = 5; puntuacion = 5 }
    )
    comentario = "Excelente profesor, muy clara su explicación. Test desde PowerShell."
} | ConvertTo-Json -Depth 3

try {
    $response = Invoke-RestMethod -Uri "$baseUrl/api/evaluaciones.php" -Method Post -Body $evaluacion -ContentType "application/json"
    Write-Host "✓ Evaluación creada" -ForegroundColor Green
    Write-Host ($response | ConvertTo-Json -Depth 3)
} catch {
    Write-Host "✗ Error: $_" -ForegroundColor Red
}
Write-Host ""

# Test 5: Obtener resultados generales
Write-Host "5. Obteniendo resultados generales..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$baseUrl/api/resultados.php" -Method Get
    Write-Host "✓ Resultados obtenidos" -ForegroundColor Green
    Write-Host ($response | ConvertTo-Json -Depth 3)
} catch {
    Write-Host "✗ Error: $_" -ForegroundColor Red
}
Write-Host ""

# Test 6: Obtener resultados de un catedrático específico
Write-Host "6. Obteniendo resultados del catedrático ID=1..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$baseUrl/api/resultados.php?catedratico_id=1" -Method Get
    Write-Host "✓ Resultados del catedrático obtenidos" -ForegroundColor Green
    Write-Host ($response | ConvertTo-Json -Depth 3)
} catch {
    Write-Host "✗ Error: $_" -ForegroundColor Red
}
Write-Host ""

# Test 7: Probar validación (sin comentario)
Write-Host "7. Probando validación (evaluación sin comentario)..." -ForegroundColor Yellow
$evaluacionInvalida = @{
    catedratico_id = 1
    respuestas = @(
        @{ pregunta_id = 1; puntuacion = 5 }
        @{ pregunta_id = 2; puntuacion = 4 }
        @{ pregunta_id = 3; puntuacion = 5 }
        @{ pregunta_id = 4; puntuacion = 4 }
        @{ pregunta_id = 5; puntuacion = 5 }
    )
    comentario = ""
} | ConvertTo-Json -Depth 3

try {
    $response = Invoke-RestMethod -Uri "$baseUrl/api/evaluaciones.php" -Method Post -Body $evaluacionInvalida -ContentType "application/json"
    Write-Host "✗ No se detectó el error (debería rechazar comentario vacío)" -ForegroundColor Red
} catch {
    Write-Host "✓ Validación funcionando correctamente (rechazó comentario vacío)" -ForegroundColor Green
}
Write-Host ""

Write-Host "=== Testing completado ===" -ForegroundColor Cyan
