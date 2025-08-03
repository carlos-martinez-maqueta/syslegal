<?php
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

// Mostrar información de depuración
echo "<h2>Debug Login Simple</h2>";

// Mostrar datos POST
echo "<h3>Datos POST recibidos:</h3>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['v_ususys']) && isset($_POST['v_clasys'])) {
    $username = $_POST['v_ususys'];
    $password = $_POST['v_clasys'];
    
    echo "<h3>Datos extraídos:</h3>";
    echo "<p><strong>Usuario:</strong> " . htmlspecialchars($username) . "</p>";
    echo "<p><strong>Contraseña:</strong> " . htmlspecialchars($password) . "</p>";
    
    try {
        // Buscar usuario directamente
        $sql = "SELECT * FROM usuarios WHERE Usu_Nom = ? AND Usu_Est = 1";
        $user = getRow($pdo, $sql, [$username]);
        
        if ($user) {
            echo "<h3>Usuario encontrado:</h3>";
            echo "<p><strong>ID:</strong> " . $user['Usu_Cod'] . "</p>";
            echo "<p><strong>Nombre:</strong> " . htmlspecialchars($user['Usu_Des']) . "</p>";
            echo "<p><strong>Contraseña en BD:</strong> " . htmlspecialchars($user['Usu_Pwd']) . "</p>";
            
            // Verificar contraseña
            echo "<h3>Verificación de contraseña:</h3>";
            
            // Comparación directa
            if ($password === $user['Usu_Pwd']) {
                echo "<p style='color: green;'>✅ Contraseña correcta (comparación directa)</p>";
                
                // Establecer sesión
                $_SESSION['$s_nomusu'] = $user['Usu_Des'];
                $_SESSION['$s_codusu'] = $user['Usu_Cod'];
                $_SESSION['$s_perusu'] = $user['Usu_Per'];
                $_SESSION['$s_delusu'] = $user['Del_Per'];
                $_SESSION['$s_fisusu'] = $user['Fis_Per'];
                $_SESSION['$s_usutip'] = $user['Usu_Tip'];
                
                echo "<p style='color: green;'>✅ Sesión establecida</p>";
                echo "<p><strong>Respuesta:</strong> success</p>";
                
                // Migrar contraseña a bcrypt
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                $updateSql = "UPDATE usuarios SET Usu_Pwd = ? WHERE Usu_Cod = ?";
                $affected = executeNonQuery($pdo, $updateSql, [$hashedPassword, $user['Usu_Cod']]);
                
                if ($affected > 0) {
                    echo "<p style='color: blue;'>✅ Contraseña migrada a bcrypt</p>";
                } else {
                    echo "<p style='color: orange;'>⚠️ No se pudo migrar la contraseña</p>";
                }
                
            } else {
                echo "<p style='color: red;'>❌ Contraseña incorrecta</p>";
                echo "<p><strong>Contraseña ingresada:</strong> " . htmlspecialchars($password) . "</p>";
                echo "<p><strong>Contraseña en BD:</strong> " . htmlspecialchars($user['Usu_Pwd']) . "</p>";
                echo "<p><strong>Longitud ingresada:</strong> " . strlen($password) . "</p>";
                echo "<p><strong>Longitud en BD:</strong> " . strlen($user['Usu_Pwd']) . "</p>";
                
                // Verificar si hay caracteres especiales
                echo "<p><strong>Caracteres especiales en contraseña ingresada:</strong> " . bin2hex($password) . "</p>";
                echo "<p><strong>Caracteres especiales en BD:</strong> " . bin2hex($user['Usu_Pwd']) . "</p>";
            }
            
        } else {
            echo "<p style='color: red;'>❌ Usuario no encontrado</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    echo "<p>No hay datos POST válidos</p>";
}

echo "<hr>";
echo "<p><small>Debug ejecutado el: " . date('Y-m-d H:i:s') . "</small></p>";
?> 