# Guía de Instalación - API Evaluación de Catedráticos

## Requisitos Previos

- **PHP 7.4 o superior**
- **MySQL 5.7 o superior** (o MariaDB 10.2+)
- **Servidor Web** (Apache, Nginx) o usar el servidor integrado de PHP
- **Extensiones PHP necesarias:**
  - php-pdo
  - php-pdo_mysql
  - php-json

## Pasos de Instalación

### 1. Verificar instalación de PHP y MySQL

Abre PowerShell y ejecuta:

```powershell
php -v
mysql --version
```

Si no tienes PHP o MySQL instalados, descarga:
- PHP: https://windows.php.net/download/
- MySQL: https://dev.mysql.com/downloads/mysql/
- O usa XAMPP/WAMP que incluye ambos: https://www.apachefriends.org/

### 2. Crear la base de datos

Opción A - Desde línea de comandos:
```powershell
# Conectar a MySQL
mysql -u root -p

# O si no tienes contraseña:
mysql -u root
```

Opción B - Usar phpMyAdmin (si tienes XAMPP/WAMP)
- Abre http://localhost/phpmyadmin
- Ve a la pestaña "SQL"

Ejecuta el contenido del archivo:
```
database/schema.sql
```

### 3. Configurar la conexión a la base de datos

```powershell
# Copiar el archivo de ejemplo
cd C:\Users\jorge\OneDrive\Escritorio\TareaProyectoTezo
copy config\database.example.php config\database.php

# Editar con VS Code
code config\database.php
```

Actualiza las credenciales:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'evaluacion_catedraticos');
define('DB_USER', 'root');           // Tu usuario de MySQL
define('DB_PASS', '');               // Tu contraseña de MySQL
```

### 4. (Opcional) Insertar datos de prueba

```powershell
mysql -u root -p evaluacion_catedraticos < database\datos_prueba.sql
```

### 5. Iniciar el servidor

```powershell
cd C:\Users\jorge\OneDrive\Escritorio\TareaProyectoTezo
php -S localhost:8000 -t public
```

Deberías ver:
```
PHP 7.x Development Server started at ...
Listening on http://localhost:8000
```

### 6. Probar la API

Abre tu navegador en: http://localhost:8000

Deberías ver:
```json
{
  "success": true,
  "message": "API funcionando correctamente",
  "data": {
    "nombre": "API Evaluación de Catedráticos",
    "version": "1.0.0",
    ...
  }
}
```

### 7. Testing automatizado

```powershell
# Ejecutar script de testing
.\test-api.ps1
```

## Probar manualmente con PowerShell

### Obtener lista de catedráticos:
```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/catedraticos.php" -Method Get | ConvertTo-Json -Depth 3
```

### Obtener preguntas:
```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/preguntas.php" -Method Get | ConvertTo-Json -Depth 3
```

### Crear evaluación:
```powershell
$evaluacion = @{
    catedratico_id = 1
    respuestas = @(
        @{ pregunta_id = 1; puntuacion = 5 }
        @{ pregunta_id = 2; puntuacion = 4 }
        @{ pregunta_id = 3; puntuacion = 5 }
        @{ pregunta_id = 4; puntuacion = 4 }
        @{ pregunta_id = 5; puntuacion = 5 }
    )
    comentario = "Excelente profesor"
} | ConvertTo-Json -Depth 3

Invoke-RestMethod -Uri "http://localhost:8000/api/evaluaciones.php" -Method Post -Body $evaluacion -ContentType "application/json" | ConvertTo-Json -Depth 3
```

### Ver resultados:
```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/resultados.php" -Method Get | ConvertTo-Json -Depth 3
```

### Ver resultados de un catedrático:
```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/resultados.php?catedratico_id=1" -Method Get | ConvertTo-Json -Depth 3
```

## Solución de Problemas

### Error: "No se puede conectar a la base de datos"
- Verifica que MySQL esté corriendo
- Verifica las credenciales en `config/database.php`
- Asegúrate de que la base de datos existe

### Error: "Call to undefined function PDO"
- Instala la extensión php-pdo-mysql
- En XAMPP, edita php.ini y descomenta: `extension=pdo_mysql`

### Puerto 8000 ya está en uso
- Usa otro puerto: `php -S localhost:3000 -t public`
- O detén el proceso que está usando el puerto 8000

### CORS errors en el frontend
- Ajusta los headers en `config/database.php`
- Para desarrollo local, está configurado para permitir todos los orígenes

## Estructura de Archivos

```
TareaProyectoTezo/
├── config/
│   ├── database.php              # Configuración (crear desde example)
│   └── database.example.php      # Plantilla de configuración
├── database/
│   ├── schema.sql                # Schema de base de datos
│   └── datos_prueba.sql          # Datos de ejemplo
├── public/
│   ├── .htaccess                 # Configuración Apache
│   ├── index.php                 # Punto de entrada
│   └── api/
│       ├── evaluaciones.php      # POST - Crear evaluación
│       ├── resultados.php        # GET - Obtener estadísticas
│       ├── catedraticos.php      # GET - Listar catedráticos
│       └── preguntas.php         # GET - Listar preguntas
├── src/
│   ├── Database.php              # Clase de conexión
│   ├── Response.php              # Respuestas JSON
│   └── models/
│       ├── Evaluacion.php        # Modelo evaluación
│       ├── Catedratico.php       # Modelo catedrático
│       └── Pregunta.php          # Modelo pregunta
├── test-api.ps1                  # Script de testing
├── README.md                     # Documentación
└── INSTALL.md                    # Esta guía
```

## Siguiente Paso

Una vez que la API esté funcionando, puedes:
1. Probar todos los endpoints con el script de testing
2. Desarrollar el frontend (HTML/JavaScript)
3. Documentar más endpoints si los necesitas
4. Implementar autenticación si es necesario

¡La API está lista para usarse!
