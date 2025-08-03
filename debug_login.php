<?php
/**
 * Script de depuración para el login
 * Muestra información detallada sobre el proceso de autenticación
 */

include("include/config.php");

echo "<h2>Depuración del Sistema de Login - SysLegal</h2>";

// Mostrar información de la petición
echo "<h3>1. Información de la Petición:</h3>";
echo "<p><strong>Método:</strong> " . $_SERVER['REQUEST_METHOD'] . "</p>";
echo "<p><strong>Content-Type:</strong> " . ($_SERVER['CONTENT_TYPE'] ?? 'No definido') . "</p>";

// Mostrar datos POST recibidos
echo "<h3>2. Datos POST Recibidos:</h3>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Campo</th><th>Valor</th></tr>";
    foreach ($_POST as $key => $value) {
        echo "<tr><td>" . htmlspecialchars($key) . "</td><td>" . htmlspecialchars($value) . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No es una petición POST</p>";
}

// Verificar conexión PDO
echo "<h3>3. Verificación de Conexión PDO:</h3>";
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

// Buscar usuario admin
echo "<h3>4. Búsqueda de Usuario 'admin':</h3>";
try {
    $sql = "SELECT Usu_Cod, Usu_Nom, Usu_Pwd, Usu_Des, Usu_Est FROM usuarios WHERE Usu_Nom = 'admin'";
    $user = getRow($pdo, $sql);
    
    if ($user) {
        echo "<p style='color: green;'>✅ Usuario 'admin' encontrado</p>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Campo</th><th>Valor</th></tr>";
        foreach ($user as $key => $value) {
            if ($key === 'Usu_Pwd') {
                $displayValue = substr($value, 0, 20) . (strlen($value) > 20 ? '...' : '');
                $passwordType = strpos($value, '$2y$') === 0 ? 'Bcrypt' : 'Texto Plano';
                echo "<tr><td>$key</td><td>$displayValue ($passwordType)</td></tr>";
            } else {
                echo "<tr><td>$key</td><td>" . htmlspecialchars($value) . "</td></tr>";
            }
        }
        echo "</table>";
    } else {
        echo "<p style='color: red;'>❌ Usuario 'admin' no encontrado</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error al buscar usuario: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Simular proceso de login paso a paso
echo "<h3>5. Simulación del Proceso de Login:</h3>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['v_ususys']) && isset($_POST['v_clasys'])) {
    $username = $_POST['v_ususys'];
    $password = $_POST['v_clasys'];
    
    echo "<p><strong>Usuario recibido:</strong> " . htmlspecialchars($username) . "</p>";
    echo "<p><strong>Contraseña recibida:</strong> " . htmlspecialchars($password) . "</p>";
    
    try {
        // Buscar usuario
        $sql = "SELECT * FROM usuarios WHERE Usu_Nom = ? AND Usu_Est = 1 ORDER BY Usu_Cod DESC LIMIT 1";
        $user = getRow($pdo, $sql, [$username]);
        
        if (!$user) {
            echo "<p style='color: red;'>❌ Usuario no encontrado en la base de datos</p>";
        } else {
            echo "<p style='color: green;'>✅ Usuario encontrado en la base de datos</p>";
            
            // Verificar contraseña
            $passwordValid = false;
            $verificationMethod = '';
            
            // Intentar con bcrypt
            if (password_verify($password, $user['Usu_Pwd'])) {
                $passwordValid = true;
                $verificationMethod = 'Bcrypt';
                echo "<p style='color: green;'>✅ Contraseña válida (verificada con bcrypt)</p>";
            }
            // Intentar con texto plano
            else if ($password === $user['Usu_Pwd']) {
                $passwordValid = true;
                $verificationMethod = 'Texto Plano';
                echo "<p style='color: green;'>✅ Contraseña válida (verificada con texto plano)</p>";
                
                // Mostrar que se migraría automáticamente
                echo "<p style='color: blue;'>ℹ️ La contraseña se migraría automáticamente a bcrypt</p>";
            } else {
                echo "<p style='color: red;'>❌ Contraseña incorrecta</p>";
                echo "<p><strong>Contraseña ingresada:</strong> " . htmlspecialchars($password) . "</p>";
                echo "<p><strong>Contraseña en BD:</strong> " . htmlspecialchars($user['Usu_Pwd']) . "</p>";
            }
            
            if ($passwordValid) {
                echo "<p style='color: green;'>🎉 ¡Login sería exitoso!</p>";
                echo "<p><strong>Método de verificación:</strong> $verificationMethod</p>";
            }
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error en proceso de login: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    echo "<p>No hay datos POST para simular login</p>";
}

// Mostrar información de sesión
echo "<h3>6. Estado de la Sesión:</h3>";
echo "<p><strong>ID de sesión:</strong> " . session_id() . "</p>";
echo "<p><strong>Variables de sesión:</strong></p>";
if (empty($_SESSION)) {
    echo "<p>No hay variables de sesión</p>";
} else {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Variable</th><th>Valor</th></tr>";
    foreach ($_SESSION as $key => $value) {
        echo "<tr><td>" . htmlspecialchars($key) . "</td><td>" . htmlspecialchars($value) . "</td></tr>";
    }
    echo "</table>";
}

echo "<hr>";
echo "<p><small>Script de depuración ejecutado el: " . date('Y-m-d H:i:s') . "</small></p>";
?> 