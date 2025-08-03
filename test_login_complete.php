<?php
/**
 * Script de prueba completa del sistema de login
 * Simula el flujo completo desde login.php hasta menu.php
 */

include("include/config.php");

echo "<h2>Prueba Completa del Sistema de Login</h2>";

// Verificar si ya hay sesión activa
if (isAuthenticated()) {
    echo "<p style='color: green;'>✅ Usuario ya autenticado: " . htmlspecialchars($_SESSION['$s_nomusu']) . "</p>";
    echo "<p><a href='menu.php' target='_blank'>Ir al menú principal</a></p>";
    echo "<p><a href='logout.php'>Cerrar sesión</a></p>";
} else {
    echo "<p style='color: orange;'>⚠️ No hay sesión activa</p>";
}

echo "<hr>";

// Simular datos de login
$testUsers = [
    ['username' => 'admin', 'password' => 'monte350pr', 'name' => 'Administrador'],
    ['username' => 'practicante', 'password' => '123456', 'name' => 'Practicante'],
    ['username' => 'asistente', 'password' => '123456', 'name' => 'Asistente']
];

echo "<h3>Prueba de Login Simulado</h3>";

foreach ($testUsers as $user) {
    echo "<h4>Probando usuario: " . htmlspecialchars($user['name']) . "</h4>";
    
    // Simular POST data
    $_POST['v_ususys'] = $user['username'];
    $_POST['v_clasys'] = $user['password'];
    
    // Capturar la salida de login_sql.php
    ob_start();
    
    // Incluir login_sql.php
    include("login_sql.php");
    
    $output = ob_get_clean();
    
    echo "<p><strong>Respuesta del servidor:</strong> ";
    if (empty($output)) {
        echo "<span style='color: green;'>✅ Éxito (cadena vacía)</span>";
    } else {
        echo "<span style='color: red;'>❌ Error: " . htmlspecialchars($output) . "</span>";
    }
    echo "</p>";
    
    // Verificar si se estableció la sesión
    if (isAuthenticated()) {
        echo "<p style='color: green;'>✅ Sesión establecida correctamente</p>";
        echo "<p><strong>Datos de sesión:</strong></p>";
        echo "<ul>";
        echo "<li>Nombre: " . htmlspecialchars($_SESSION['$s_nomusu']) . "</li>";
        echo "<li>Código: " . htmlspecialchars($_SESSION['$s_codusu']) . "</li>";
        echo "<li>Perfil: " . htmlspecialchars($_SESSION['$s_perusu']) . "</li>";
        echo "<li>Tipo: " . htmlspecialchars($_SESSION['$s_usutip']) . "</li>";
        echo "</ul>";
        
        // Verificar cookies
        echo "<p><strong>Cookies establecidas:</strong></p>";
        echo "<ul>";
        echo "<li>c_nomusu: " . htmlspecialchars($_COOKIE['c_nomusu'] ?? 'No establecida') . "</li>";
        echo "<li>c_codusu: " . htmlspecialchars($_COOKIE['c_codusu'] ?? 'No establecida') . "</li>";
        echo "</ul>";
        
        break; // Solo probar el primer usuario exitoso
    } else {
        echo "<p style='color: red;'>❌ No se estableció la sesión</p>";
    }
    
    echo "<hr>";
}

// Verificar archivos importantes
echo "<h3>Verificación de Archivos</h3>";

$importantFiles = [
    'login.php' => 'Interfaz de login',
    'login_sql.php' => 'Lógica de login',
    'menu.php' => 'Menú principal',
    'include/config.php' => 'Configuración'
];

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Archivo</th><th>Descripción</th><th>Estado</th></tr>";

foreach ($importantFiles as $file => $description) {
    $status = '❌ No encontrado';
    $color = 'red';
    
    if (file_exists($file)) {
        $content = file_get_contents($file);
        if (strpos($content, 'mysql_') !== false) {
            $status = '⚠️ Usa mysql_* (necesita migración)';
            $color = 'orange';
        } else {
            $status = '✅ OK';
            $color = 'green';
        }
    }
    
    echo "<tr>";
    echo "<td>" . htmlspecialchars($file) . "</td>";
    echo "<td>" . htmlspecialchars($description) . "</td>";
    echo "<td style='color: $color;'>$status</td>";
    echo "</tr>";
}
echo "</table>";

// Instrucciones para el usuario
echo "<h3>Instrucciones para Probar</h3>";
echo "<ol>";
echo "<li><strong>Prueba el login normal:</strong> Ve a <a href='login.php' target='_blank'>login.php</a></li>";
echo "<li><strong>Ingresa con:</strong> Usuario: <code>admin</code>, Contraseña: <code>monte350pr</code></li>";
echo "<li><strong>Deberías ser redirigido a:</strong> <a href='menu.php' target='_blank'>menu.php</a></li>";
echo "<li><strong>Si hay problemas:</strong> Revisa la consola del navegador (F12) para errores JavaScript</li>";
echo "</ol>";

echo "<hr>";
echo "<p><small>Prueba ejecutada el: " . date('Y-m-d H:i:s') . "</small></p>";
?> 