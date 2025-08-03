<?php
/**
 * Script para verificar y corregir la estructura de la base de datos
 */

include("include/config.php");

echo "<h2>Verificación de Base de Datos - SysLegal</h2>";

// Verificar estructura de la tabla usuarios
echo "<h3>1. Estructura de la tabla usuarios:</h3>";
try {
    $sql = "DESCRIBE usuarios";
    $columns = getRows($pdo, $sql);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Default</th><th>Extra</th></tr>";
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "<td>" . $column['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error al obtener estructura: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Verificar contraseñas actuales
echo "<h3>2. Estado de las contraseñas:</h3>";
try {
    $sql = "SELECT Usu_Cod, Usu_Nom, Usu_Pwd, LENGTH(Usu_Pwd) as pwd_length FROM usuarios WHERE Usu_Est = 1";
    $users = getRows($pdo, $sql);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Usuario</th><th>Tipo</th><th>Longitud</th><th>Hash (primeros 30 chars)</th></tr>";
    
    foreach ($users as $user) {
        $passwordType = 'Texto Plano';
        if (strpos($user['Usu_Pwd'], '$2y$') === 0) {
            $passwordType = 'Bcrypt';
        }
        
        $hashPreview = substr($user['Usu_Pwd'], 0, 30) . (strlen($user['Usu_Pwd']) > 30 ? '...' : '');
        
        echo "<tr>";
        echo "<td>" . $user['Usu_Cod'] . "</td>";
        echo "<td>" . htmlspecialchars($user['Usu_Nom']) . "</td>";
        echo "<td>" . $passwordType . "</td>";
        echo "<td>" . $user['pwd_length'] . "</td>";
        echo "<td>" . htmlspecialchars($hashPreview) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error al obtener usuarios: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Verificar si necesitamos cambiar el tipo de campo
echo "<h3>3. Análisis del problema:</h3>";

try {
    // Obtener información del campo Usu_Pwd
    $sql = "SELECT COLUMN_NAME, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH 
            FROM INFORMATION_SCHEMA.COLUMNS 
            WHERE TABLE_SCHEMA = 'syslegal2020' 
            AND TABLE_NAME = 'usuarios' 
            AND COLUMN_NAME = 'Usu_Pwd'";
    
    $columnInfo = getRow($pdo, $sql);
    
    if ($columnInfo) {
        echo "<p><strong>Tipo de campo Usu_Pwd:</strong> " . $columnInfo['DATA_TYPE'] . "</p>";
        echo "<p><strong>Longitud máxima:</strong> " . ($columnInfo['CHARACTER_MAXIMUM_LENGTH'] ?? 'Sin límite') . "</p>";
        
        if ($columnInfo['CHARACTER_MAXIMUM_LENGTH'] && $columnInfo['CHARACTER_MAXIMUM_LENGTH'] < 60) {
            echo "<p style='color: red;'>❌ PROBLEMA DETECTADO: El campo Usu_Pwd es demasiado corto para almacenar hashes bcrypt</p>";
            echo "<p>Los hashes bcrypt necesitan al menos 60 caracteres, pero el campo solo permite " . $columnInfo['CHARACTER_MAXIMUM_LENGTH'] . ".</p>";
            
            echo "<h4>Solución:</h4>";
            echo "<p>Necesitamos cambiar el tipo de campo a VARCHAR(255) o TEXT.</p>";
            
            // Botón para ejecutar la corrección
            echo "<form method='POST'>";
            echo "<input type='hidden' name='action' value='fix_password_field'>";
            echo "<button type='submit' style='background: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;'>";
            echo "🔧 Corregir Campo de Contraseña";
            echo "</button>";
            echo "</form>";
            
        } else {
            echo "<p style='color: green;'>✅ El campo Usu_Pwd tiene suficiente espacio para hashes bcrypt</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error al analizar campo: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Procesar corrección si se solicita
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'fix_password_field') {
    echo "<h3>4. Ejecutando corrección:</h3>";
    
    try {
        // Cambiar el tipo de campo a VARCHAR(255)
        $sql = "ALTER TABLE usuarios MODIFY COLUMN Usu_Pwd VARCHAR(255)";
        $affected = executeNonQuery($pdo, $sql);
        
        echo "<p style='color: green;'>✅ Campo Usu_Pwd modificado exitosamente</p>";
        echo "<p>Ahora el campo puede almacenar hashes bcrypt completos.</p>";
        
        // Resetear contraseñas a texto plano para que se migren correctamente
        echo "<h4>Reseteando contraseñas:</h4>";
        
        $passwords = [
            'admin' => 'monte350pr',
            'practicante' => '123456',
            'asistente' => '123456',
            'vittorio' => '25504324',
            'secretaria' => 'peru2021'
        ];
        
        foreach ($passwords as $username => $password) {
            $updateSql = "UPDATE usuarios SET Usu_Pwd = ? WHERE Usu_Nom = ?";
            $affected = executeNonQuery($pdo, $updateSql, [$password, $username]);
            
            if ($affected > 0) {
                echo "<p style='color: green;'>✅ Contraseña reseteada para usuario: $username</p>";
            } else {
                echo "<p style='color: orange;'>⚠️ No se pudo resetear contraseña para: $username</p>";
            }
        }
        
        echo "<p style='color: green; font-size: 18px;'><strong>🎉 ¡Corrección completada! Ahora puedes probar el login nuevamente.</strong></p>";
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error al corregir campo: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}

echo "<hr>";
echo "<p><small>Script de verificación ejecutado el: " . date('Y-m-d H:i:s') . "</small></p>";
?> 