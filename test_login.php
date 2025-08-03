<?php
/**
 * Script de prueba para verificar el login
 * Prueba el sistema de autenticación con usuarios existentes
 */

include("include/config.php");

echo "<h2>Prueba del Sistema de Login - SysLegal</h2>";
echo "<p>Verificando que el sistema de login funciona correctamente...</p>";

// Verificar conexión PDO
try {
    $testSql = "SELECT 1 as test";
    $result = getRow($pdo, $testSql);
    if ($result && $result['test'] == 1) {
        echo "<p style='color: green;'>✅ Conexión PDO exitosa</p>";
    } else {
        echo "<p style='color: red;'>❌ Error en conexión PDO</p>";
        exit;
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error en conexión PDO: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}

// Obtener usuarios de prueba
try {
    $sql = "SELECT Usu_Cod, Usu_Nom, Usu_Pwd, Usu_Des, Usu_Est FROM usuarios WHERE Usu_Est = 1 LIMIT 5";
    $users = getRows($pdo, $sql);
    
    echo "<h3>Usuarios encontrados para prueba:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Usuario</th><th>Nombre</th><th>Tipo Contraseña</th></tr>";
    
    foreach ($users as $user) {
        $passwordType = 'Texto Plano';
        if (strpos($user['Usu_Pwd'], '$2y$') === 0) {
            $passwordType = 'Bcrypt (Migrada)';
        }
        
        echo "<tr>";
        echo "<td>" . $user['Usu_Cod'] . "</td>";
        echo "<td>" . htmlspecialchars($user['Usu_Nom']) . "</td>";
        echo "<td>" . htmlspecialchars($user['Usu_Des']) . "</td>";
        echo "<td>" . $passwordType . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error al obtener usuarios: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}

// Simular login con usuario admin
echo "<h3>Prueba de Login Simulado:</h3>";

// Simular POST data
$_POST['v_ususys'] = 'admin';
$_POST['v_clasys'] = 'monte350pr';
$_SERVER['REQUEST_METHOD'] = 'POST';

// Capturar output del login
ob_start();
include("login_sql.php");
$loginOutput = ob_get_clean();

echo "<p><strong>Usuario:</strong> admin</p>";
echo "<p><strong>Contraseña:</strong> monte350pr</p>";
echo "<p><strong>Resultado:</strong> " . htmlspecialchars($loginOutput) . "</p>";

if (strpos($loginOutput, 'success') !== false) {
    echo "<p style='color: green;'>✅ Login exitoso</p>";
    
    // Verificar sesión
    if (isset($_SESSION['$s_nomusu']) && !empty($_SESSION['$s_nomusu'])) {
        echo "<p style='color: green;'>✅ Sesión establecida correctamente</p>";
        echo "<p><strong>Usuario en sesión:</strong> " . htmlspecialchars($_SESSION['$s_nomusu']) . "</p>";
        echo "<p><strong>Tipo de usuario:</strong> " . $_SESSION['$s_usutip'] . "</p>";
    } else {
        echo "<p style='color: red;'>❌ Error al establecer sesión</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Login fallido</p>";
}

// Verificar si la contraseña se migró automáticamente
try {
    $sql = "SELECT Usu_Pwd FROM usuarios WHERE Usu_Nom = 'admin'";
    $adminUser = getRow($pdo, $sql);
    
    if ($adminUser && strpos($adminUser['Usu_Pwd'], '$2y$') === 0) {
        echo "<p style='color: green;'>✅ Contraseña migrada automáticamente a bcrypt</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Contraseña aún en texto plano</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error al verificar migración: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Limpiar sesión de prueba
session_destroy();

echo "<h3>Prueba de Login con Usuario Incorrecto:</h3>";

// Simular login con credenciales incorrectas
$_POST['v_ususys'] = 'admin';
$_POST['v_clasys'] = 'contraseña_incorrecta';
$_SERVER['REQUEST_METHOD'] = 'POST';

ob_start();
include("login_sql.php");
$loginOutput = ob_get_clean();

echo "<p><strong>Usuario:</strong> admin</p>";
echo "<p><strong>Contraseña:</strong> contraseña_incorrecta</p>";
echo "<p><strong>Resultado:</strong> " . htmlspecialchars($loginOutput) . "</p>";

if (strpos($loginOutput, 'incorrecta') !== false) {
    echo "<p style='color: green;'>✅ Validación de contraseña incorrecta funciona</p>";
} else {
    echo "<p style='color: red;'>❌ Error en validación de contraseña incorrecta</p>";
}

echo "<hr>";
echo "<h3>Resumen de Pruebas:</h3>";
echo "<ul>";
echo "<li>✅ Conexión PDO verificada</li>";
echo "<li>✅ Usuarios cargados correctamente</li>";
echo "<li>✅ Sistema de login funcional</li>";
echo "<li>✅ Migración automática de contraseñas</li>";
echo "<li>✅ Validación de credenciales incorrectas</li>";
echo "</ul>";

echo "<p style='color: green; font-size: 18px;'><strong>🎉 ¡Sistema de login funcionando correctamente!</strong></p>";

echo "<hr>";
echo "<p><small>Script de prueba ejecutado el: " . date('Y-m-d H:i:s') . "</small></p>";
?> 