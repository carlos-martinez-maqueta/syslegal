<?php
/**
 * Script de migración de contraseñas
 * Convierte contraseñas del formato antiguo al formato moderno con bcrypt
 * 
 * IMPORTANTE: Ejecutar solo una vez y en un entorno seguro
 */

include("include/config.php");

// Verificar que el usuario sea administrador
if (!isAuthenticated() || !hasPermission(1)) {
    die('Acceso denegado. Solo administradores pueden ejecutar este script.');
}

echo "<h2>Migración de Contraseñas - SysLegal</h2>";
echo "<p>Este script migrará las contraseñas de los usuarios al formato moderno.</p>";

try {
    // Obtener todos los usuarios
    $sql = "SELECT Usu_Cod, Usu_Nom, Usu_Pwd FROM usuarios WHERE Usu_Est = 1";
    $users = getRows($pdo, $sql);
    
    $migrated = 0;
    $errors = 0;
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Usuario</th><th>Estado</th><th>Mensaje</th></tr>";
    
    foreach ($users as $user) {
        $userId = $user['Usu_Cod'];
        $username = $user['Usu_Nom'];
        $oldPassword = $user['Usu_Pwd'];
        
        // Verificar si la contraseña ya está en formato moderno
        if (password_verify('test', $oldPassword) || strpos($oldPassword, '$2y$') === 0) {
            echo "<tr><td>$userId</td><td>$username</td><td>Ya migrada</td><td>La contraseña ya está en formato moderno</td></tr>";
            continue;
        }
        
        // Migrar contraseña
        try {
            // Hash de la contraseña actual con bcrypt
            $newPasswordHash = password_hash($oldPassword, PASSWORD_BCRYPT, ['cost' => 12]);
            
            // Actualizar en la base de datos
            $updateSql = "UPDATE usuarios SET Usu_Pwd = ? WHERE Usu_Cod = ?";
            $affected = executeNonQuery($pdo, $updateSql, [$newPasswordHash, $userId]);
            
            if ($affected > 0) {
                echo "<tr><td>$userId</td><td>$username</td><td>Migrada</td><td>Contraseña migrada exitosamente</td></tr>";
                $migrated++;
            } else {
                echo "<tr><td>$userId</td><td>$username</td><td>Error</td><td>No se pudo actualizar la contraseña</td></tr>";
                $errors++;
            }
            
        } catch (Exception $e) {
            echo "<tr><td>$userId</td><td>$username</td><td>Error</td><td>" . htmlspecialchars($e->getMessage()) . "</td></tr>";
            $errors++;
        }
    }
    
    echo "</table>";
    
    echo "<h3>Resumen de la migración:</h3>";
    echo "<p>Usuarios migrados: $migrated</p>";
    echo "<p>Errores: $errors</p>";
    echo "<p>Total de usuarios procesados: " . count($users) . "</p>";
    
    if ($errors == 0) {
        echo "<p style='color: green;'><strong>¡Migración completada exitosamente!</strong></p>";
        echo "<p>Ahora puede eliminar este archivo por seguridad.</p>";
    } else {
        echo "<p style='color: red;'><strong>La migración tuvo errores. Revise los detalles arriba.</strong></p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error en la migración: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<p><small>Script de migración ejecutado el: " . date('Y-m-d H:i:s') . "</small></p>";
?> 