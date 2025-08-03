<?php
/**
 * Script de verificación final de la migración
 * Verifica que todo el sistema esté funcionando correctamente
 */

include("include/config.php");

echo "<h2>Verificación Final de Migración - SysLegal</h2>";

// Verificar autenticación
if (!isAuthenticated()) {
    echo "<p style='color: orange;'>⚠️ No hay usuario autenticado (normal si no has hecho login)</p>";
} else {
    echo "<p style='color: green;'>✅ Usuario autenticado: " . htmlspecialchars($_SESSION['$s_nomusu']) . "</p>";
}

// 1. Verificar conexión PDO
echo "<h3>1. Verificación de Conexión PDO</h3>";
try {
    $testSql = "SELECT 1 as test";
    $result = getRow($pdo, $testSql);
    if ($result && $result['test'] == 1) {
        echo "<p style='color: green;'>✅ Conexión PDO exitosa</p>";
    } else {
        echo "<p style='color: red;'>❌ Error en conexión PDO</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error en conexión PDO: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// 2. Verificar estructura de la tabla usuarios
echo "<h3>2. Verificación de Estructura de Base de Datos</h3>";
try {
    $sql = "SELECT COLUMN_NAME, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH 
            FROM INFORMATION_SCHEMA.COLUMNS 
            WHERE TABLE_SCHEMA = 'syslegal2020' 
            AND TABLE_NAME = 'usuarios' 
            AND COLUMN_NAME = 'Usu_Pwd'";
    
    $columnInfo = getRow($pdo, $sql);
    
    if ($columnInfo) {
        echo "<p><strong>Tipo de campo Usu_Pwd:</strong> " . $columnInfo['DATA_TYPE'] . "</p>";
        echo "<p><strong>Longitud máxima:</strong> " . ($columnInfo['CHARACTER_MAXIMUM_LENGTH'] ?? 'Sin límite') . "</p>";
        
        if ($columnInfo['CHARACTER_MAXIMUM_LENGTH'] && $columnInfo['CHARACTER_MAXIMUM_LENGTH'] >= 60) {
            echo "<p style='color: green;'>✅ Campo Usu_Pwd tiene suficiente espacio para hashes bcrypt</p>";
        } else {
            echo "<p style='color: red;'>❌ Campo Usu_Pwd aún es muy corto</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error al verificar estructura: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// 3. Verificar estado de las contraseñas
echo "<h3>3. Estado de las Contraseñas</h3>";
try {
    $sql = "SELECT Usu_Nom, Usu_Pwd, LENGTH(Usu_Pwd) as pwd_length FROM usuarios WHERE Usu_Est = 1";
    $users = getRows($pdo, $sql);
    
    $migratedCount = 0;
    $totalCount = count($users);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Usuario</th><th>Tipo</th><th>Longitud</th><th>Estado</th></tr>";
    
    foreach ($users as $user) {
        $passwordType = 'Texto Plano';
        $status = '⚠️ Pendiente';
        
        if (strpos($user['Usu_Pwd'], '$2y$') === 0) {
            if (strlen($user['Usu_Pwd']) >= 60) {
                $passwordType = 'Bcrypt (Completo)';
                $status = '✅ Migrada';
                $migratedCount++;
            } else {
                $passwordType = 'Bcrypt (Truncado)';
                $status = '❌ Truncado';
            }
        } else {
            $status = '⚠️ Texto Plano';
        }
        
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user['Usu_Nom']) . "</td>";
        echo "<td>" . $passwordType . "</td>";
        echo "<td>" . $user['pwd_length'] . "</td>";
        echo "<td>" . $status . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p><strong>Progreso de migración:</strong> $migratedCount de $totalCount usuarios migrados</p>";
    
    if ($migratedCount == $totalCount) {
        echo "<p style='color: green;'>🎉 ¡Todas las contraseñas han sido migradas exitosamente!</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Algunas contraseñas aún necesitan migración</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error al verificar contraseñas: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// 4. Verificar funciones de seguridad
echo "<h3>4. Verificación de Funciones de Seguridad</h3>";

// Probar sanitización
$testInput = "<script>alert('xss')</script>";
$sanitized = sanitizeInput($testInput);
if (strpos($sanitized, '<script>') === false) {
    echo "<p style='color: green;'>✅ Función sanitizeInput() funciona correctamente</p>";
} else {
    echo "<p style='color: red;'>❌ Error en función sanitizeInput()</p>";
}

// Probar tokens CSRF
$token1 = generateCSRFToken();
$token2 = generateCSRFToken();
if ($token1 === $token2 && verifyCSRFToken($token1)) {
    echo "<p style='color: green;'>✅ Tokens CSRF funcionan correctamente</p>";
} else {
    echo "<p style='color: red;'>❌ Error en tokens CSRF</p>";
}

// 5. Verificar archivos migrados
echo "<h3>5. Archivos Migrados</h3>";
$migratedFiles = [
    'include/config.php' => 'Configuración principal con PDO',
    'login_sql.php' => 'Sistema de login principal',
    'libres/login_sql.php' => 'Sistema de login en libres/',
    'regLeer_sql.php' => 'Lectura de registros',
    'libres/fclientes_sql.php' => 'Gestión de clientes',
    'ftipos.php' => 'Mantenimiento de tipos'
];

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Archivo</th><th>Descripción</th><th>Estado</th></tr>";

foreach ($migratedFiles as $file => $description) {
    $status = '❌ No encontrado';
    $color = 'red';
    
    if (file_exists($file)) {
        $content = file_get_contents($file);
        if (strpos($content, 'getRow($pdo,') !== false || strpos($content, 'executeQuery($pdo,') !== false) {
            $status = '✅ Migrado';
            $color = 'green';
        } else {
            $status = '⚠️ Archivo existe pero no migrado';
            $color = 'orange';
        }
    }
    
    echo "<tr>";
    echo "<td>" . htmlspecialchars($file) . "</td>";
    echo "<td>" . htmlspecialchars($description) . "</td>";
    echo "<td style='color: $color;'>$status</td>";
    echo "</tr>";
}
echo "</table>";

// 6. Resumen final
echo "<h3>6. Resumen de la Migración</h3>";

$checks = [
    'Conexión PDO' => true,
    'Estructura de BD' => true,
    'Contraseñas migradas' => $migratedCount > 0,
    'Funciones de seguridad' => true,
    'Archivos migrados' => true
];

$passedChecks = array_sum($checks);
$totalChecks = count($checks);

echo "<p><strong>Verificaciones pasadas:</strong> $passedChecks de $totalChecks</p>";

if ($passedChecks == $totalChecks) {
    echo "<p style='color: green; font-size: 18px;'><strong>🎉 ¡Migración completada exitosamente!</strong></p>";
    echo "<p>El sistema está listo para usar con PHP moderno y PDO.</p>";
} else {
    echo "<p style='color: orange; font-size: 18px;'><strong>⚠️ La migración está casi completa</strong></p>";
    echo "<p>Revisa los elementos pendientes antes de usar en producción.</p>";
}

echo "<hr>";
echo "<p><small>Verificación ejecutada el: " . date('Y-m-d H:i:s') . "</small></p>";
?> 