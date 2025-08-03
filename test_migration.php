<?php
/**
 * Script de prueba para verificar la migración a PHP moderno
 * Ejecutar después de completar la migración
 */

include("include/config.php");

echo "<h1>Pruebas de Migración - SysLegal</h1>";
echo "<p>Verificando que la migración a PHP moderno funciona correctamente...</p>";

$tests = [];
$passed = 0;
$failed = 0;

// Test 1: Conexión PDO
echo "<h2>1. Prueba de Conexión PDO</h2>";
try {
    $testSql = "SELECT 1 as test";
    $result = getRow($pdo, $testSql);
    if ($result && $result['test'] == 1) {
        echo "<p style='color: green;'>✅ Conexión PDO exitosa</p>";
        $tests['pdo_connection'] = true;
        $passed++;
    } else {
        echo "<p style='color: red;'>❌ Error en conexión PDO</p>";
        $tests['pdo_connection'] = false;
        $failed++;
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error en conexión PDO: " . htmlspecialchars($e->getMessage()) . "</p>";
    $tests['pdo_connection'] = false;
    $failed++;
}

// Test 2: Funciones de base de datos
echo "<h2>2. Prueba de Funciones de Base de Datos</h2>";
try {
    // Probar getRows
    $testSql = "SELECT COUNT(*) as count FROM usuarios WHERE Usu_Est = 1";
    $result = getRow($pdo, $testSql);
    if ($result && isset($result['count'])) {
        echo "<p style='color: green;'>✅ Función getRow() funciona correctamente</p>";
        echo "<p>Usuarios activos encontrados: " . $result['count'] . "</p>";
        $tests['getrow'] = true;
        $passed++;
    } else {
        echo "<p style='color: red;'>❌ Error en getRow()</p>";
        $tests['getrow'] = false;
        $failed++;
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error en getRow(): " . htmlspecialchars($e->getMessage()) . "</p>";
    $tests['getrow'] = false;
    $failed++;
}

// Test 3: Sanitización de entrada
echo "<h2>3. Prueba de Sanitización</h2>";
$testInput = "<script>alert('xss')</script>";
$sanitized = sanitizeInput($testInput);
if (strpos($sanitized, '<script>') === false) {
    echo "<p style='color: green;'>✅ Sanitización funciona correctamente</p>";
    echo "<p>Entrada original: " . htmlspecialchars($testInput) . "</p>";
    echo "<p>Entrada sanitizada: " . $sanitized . "</p>";
    $tests['sanitization'] = true;
    $passed++;
} else {
    echo "<p style='color: red;'>❌ Error en sanitización</p>";
    $tests['sanitization'] = false;
    $failed++;
}

// Test 4: Funciones de fecha
echo "<h2>4. Prueba de Funciones de Fecha</h2>";
$testDate = "2024-01-15";
$formatted = pfecha($testDate);
if ($formatted == "15-01-2024") {
    echo "<p style='color: green;'>✅ Función pfecha() funciona correctamente</p>";
    echo "<p>Fecha original: $testDate</p>";
    echo "<p>Fecha formateada: $formatted</p>";
    $tests['date_functions'] = true;
    $passed++;
} else {
    echo "<p style='color: red;'>❌ Error en función pfecha()</p>";
    echo "<p>Esperado: 15-01-2024, Obtenido: $formatted</p>";
    $tests['date_functions'] = false;
    $failed++;
}

// Test 5: Tokens CSRF
echo "<h2>5. Prueba de Tokens CSRF</h2>";
$token1 = generateCSRFToken();
$token2 = generateCSRFToken();
if ($token1 === $token2 && verifyCSRFToken($token1)) {
    echo "<p style='color: green;'>✅ Tokens CSRF funcionan correctamente</p>";
    echo "<p>Token generado: " . substr($token1, 0, 20) . "...</p>";
    $tests['csrf_tokens'] = true;
    $passed++;
} else {
    echo "<p style='color: red;'>❌ Error en tokens CSRF</p>";
    $tests['csrf_tokens'] = false;
    $failed++;
}

// Test 6: Verificación de autenticación
echo "<h2>6. Prueba de Autenticación</h2>";
if (isAuthenticated()) {
    echo "<p style='color: green;'>✅ Usuario autenticado</p>";
    echo "<p>Usuario: " . htmlspecialchars($_SESSION['$s_nomusu'] ?? 'N/A') . "</p>";
    $tests['authentication'] = true;
    $passed++;
} else {
    echo "<p style='color: orange;'>⚠️ Usuario no autenticado (normal si no has hecho login)</p>";
    $tests['authentication'] = false;
}

// Test 7: Verificación de permisos
echo "<h2>7. Prueba de Permisos</h2>";
if (isAuthenticated()) {
    $userType = $_SESSION['$s_usutip'] ?? 0;
    echo "<p>Tipo de usuario: $userType</p>";
    if (hasPermission($userType)) {
        echo "<p style='color: green;'>✅ Permisos funcionan correctamente</p>";
        $tests['permissions'] = true;
        $passed++;
    } else {
        echo "<p style='color: red;'>❌ Error en verificación de permisos</p>";
        $tests['permissions'] = false;
        $failed++;
    }
} else {
    echo "<p style='color: orange;'>⚠️ No se pueden probar permisos sin autenticación</p>";
    $tests['permissions'] = false;
}

// Resumen
echo "<h2>Resumen de Pruebas</h2>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Prueba</th><th>Estado</th></tr>";

foreach ($tests as $test => $result) {
    $status = $result ? "✅ PASÓ" : "❌ FALLÓ";
    $color = $result ? "green" : "red";
    echo "<tr><td>$test</td><td style='color: $color;'>$status</td></tr>";
}

echo "</table>";

echo "<h3>Resultados Finales:</h3>";
echo "<p>Pruebas pasadas: <strong style='color: green;'>$passed</strong></p>";
echo "<p>Pruebas fallidas: <strong style='color: red;'>$failed</strong></p>";

if ($failed == 0) {
    echo "<p style='color: green; font-size: 18px;'><strong>🎉 ¡Todas las pruebas pasaron! La migración fue exitosa.</strong></p>";
} else {
    echo "<p style='color: red; font-size: 18px;'><strong>⚠️ Algunas pruebas fallaron. Revisa los errores antes de continuar.</strong></p>";
}

// Información del sistema
echo "<h2>Información del Sistema</h2>";
echo "<p>Versión de PHP: " . PHP_VERSION . "</p>";
echo "<p>Extensiones habilitadas:</p>";
echo "<ul>";
echo "<li>PDO: " . (extension_loaded('pdo') ? "✅" : "❌") . "</li>";
echo "<li>PDO MySQL: " . (extension_loaded('pdo_mysql') ? "✅" : "❌") . "</li>";
echo "<li>mbstring: " . (extension_loaded('mbstring') ? "✅" : "❌") . "</li>";
echo "</ul>";

echo "<hr>";
echo "<p><small>Script de prueba ejecutado el: " . date('Y-m-d H:i:s') . "</small></p>";
?> 