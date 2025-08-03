# Guía de Migración a PHP Moderno con PDO - SysLegal

## Resumen de la Migración

Este proyecto ha sido migrado de PHP antiguo (usando funciones `mysql_*`) a PHP moderno con PDO para mejorar la seguridad, rendimiento y mantenibilidad.

## Cambios Principales

### 1. Configuración de Base de Datos (`include/config.php`)
- ✅ Migrado de `mysql_*` a PDO
- ✅ Implementado prepared statements
- ✅ Mejorado manejo de errores
- ✅ Agregadas funciones de seguridad
- ✅ Configuración UTF-8 moderna

### 2. Archivos Migrados
- ✅ `include/config.php` - Configuración principal
- ✅ `libres/login_sql.php` - Sistema de autenticación
- ✅ `regLeer_sql.php` - Lectura de registros
- ✅ `migrate_passwords.php` - Script de migración de contraseñas

## Instrucciones de Migración

### Paso 1: Preparación
1. **Hacer backup completo** de la base de datos y archivos
2. **Verificar versión de PHP** (requiere PHP 7.4+)
3. **Verificar extensión PDO** está habilitada

### Paso 2: Actualizar Configuración
1. Reemplazar `include/config.php` con la versión moderna
2. Verificar credenciales de base de datos
3. Probar conexión

### Paso 3: Probar Sistema de Login
1. Ejecutar `test_login.php` para verificar que el login funciona
2. El sistema ahora es compatible con contraseñas en texto plano y bcrypt
3. Las contraseñas se migran automáticamente al hacer login
4. Probar login con usuario `admin` y contraseña `monte350pr`

### Paso 4: Migrar Archivos Restantes
Usar el patrón de migración para los archivos restantes:

#### Patrón de Migración para Archivos SQL

**ANTES (Código Antiguo):**
```php
$result = mysql_query($sql);
$total = mysql_num_rows($result);
while($row = mysql_fetch_array($result)) {
    // código...
}
mysql_free_result($result);
```

**DESPUÉS (Código Moderno):**
```php
try {
    $rows = getRows($pdo, $sql, $params);
    foreach($rows as $row) {
        // código...
    }
} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    // manejar error
}
```

### Paso 5: Actualizar Formularios
1. Agregar tokens CSRF a todos los formularios
2. Implementar validación de entrada
3. Usar prepared statements para todas las consultas

## Funciones Nuevas Disponibles

### Funciones de Base de Datos
```php
// Ejecutar consulta y obtener statement
$stmt = executeQuery($pdo, $sql, $params);

// Obtener una fila
$row = getRow($pdo, $sql, $params);

// Obtener múltiples filas
$rows = getRows($pdo, $sql, $params);

// Ejecutar INSERT/UPDATE/DELETE
$affected = executeNonQuery($pdo, $sql, $params);

// Obtener último ID insertado
$id = getLastInsertId($pdo);
```

### Funciones de Seguridad
```php
// Sanitizar entrada
$clean = sanitizeInput($input);

// Verificar autenticación
if (isAuthenticated()) { ... }

// Verificar permisos
if (hasPermission($type)) { ... }

// Generar token CSRF
$token = generateCSRFToken();

// Verificar token CSRF
if (verifyCSRFToken($token)) { ... }
```

## Archivos que Necesitan Migración

### Archivos Principales
- [ ] `fclientes_sql.php`
- [ ] `fdeudores_sql.php`
- [ ] `fempresas_sql.php`
- [ ] `fproceso_sql.php`
- [ ] `jclientes_sql.php`
- [ ] `jdeudores_sql.php`
- [ ] `jempresas_sql.php`
- [ ] `jproceso_sql.php`
- [ ] Todos los archivos `reporte_*.php`

### Archivos de Registro
- [ ] `reghecho_sql.php`
- [ ] `reggestion_sql.php`
- [ ] `regestado_sql.php`
- [ ] `regcautelar_sql.php`
- [ ] `regconciliacion_sql.php`

## Mejoras de Seguridad Implementadas

1. **Prepared Statements** - Previene SQL Injection
2. **Sanitización de Entrada** - Previene XSS
3. **Tokens CSRF** - Previene Cross-Site Request Forgery
4. **Headers de Seguridad** - Mejora protección del navegador
5. **Manejo de Errores** - No expone información sensible
6. **Contraseñas Hasheadas** - Usando bcrypt
7. **Regeneración de Sesión** - Previene session fixation

## Configuración de Producción

### Archivo `.htaccess` (Recomendado)
```apache
# Seguridad
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"

# PHP
php_value session.cookie_httponly 1
php_value session.cookie_secure 1
php_value session.use_strict_mode 1
```

### Configuración de PHP
```ini
; Seguridad
display_errors = Off
log_errors = On
error_log = /path/to/error.log

; Sesiones
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_strict_mode = 1
session.cookie_samesite = "Strict"
```

## Verificación Post-Migración

1. **Probar login** con usuarios existentes
2. **Verificar funcionalidad** de todos los módulos
3. **Revisar logs** de errores
4. **Probar formularios** y validaciones
5. **Verificar caracteres** UTF-8

## Solución de Problemas

### Error de Conexión PDO
- Verificar credenciales de base de datos
- Confirmar que PDO está habilitado
- Verificar que la base de datos existe

### Errores de Caracteres
- Verificar configuración UTF-8 en base de datos
- Confirmar collation `utf8mb4_unicode_ci`
- Revisar headers de respuesta

### Problemas de Sesión
- Verificar configuración de cookies
- Confirmar que session_start() se llama
- Revisar permisos de directorio de sesiones

## Contacto y Soporte

Para soporte técnico o preguntas sobre la migración:
- Email: vesquicha@it-soft.com.pe
- Proyecto: SysLegal
- Versión: 2024 Modernizada

---

**Nota Importante**: Esta migración mejora significativamente la seguridad y mantenibilidad del código. Se recomienda realizar pruebas exhaustivas antes de implementar en producción. 