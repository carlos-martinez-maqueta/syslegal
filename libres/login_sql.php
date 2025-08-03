<?php
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

// Verificar si es una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Método no permitido');
}

// Obtener parámetros sin sanitizar la contraseña
$username = trim($_POST['v_ususys'] ?? '');
$password = $_POST['v_clasys'] ?? ''; // No sanitizar contraseña

// Validar que los campos no estén vacíos
if (empty($username) || empty($password)) {
    echo "Error en parámetros: No ha seleccionado los parámetros suficientes, por favor revise.";
    exit;
}

/*** TEXTOS DE MENSAJES ***/
$messages = [
    'success' => [
        'title' => 'Datos actualizados satisfactoriamente',
        'description' => 'La información proporcionada ha sido ingresada a la base de datos de forma satisfactoria.'
    ],
    'duplicate' => [
        'title' => 'Datos duplicados',
        'description' => 'La información proporcionada ha sido ingresada en ocasión anterior, por favor verifique.'
    ],
    'user_not_found' => [
        'title' => 'Usuario no existe',
        'description' => 'El nombre de usuario que ha ingresado no está registrado o está bloqueado, verifique por favor.'
    ],
    'invalid_params' => [
        'title' => 'Error en parámetros',
        'description' => 'No ha seleccionado los parámetros suficientes, por favor revise.'
    ],
    'wrong_password' => [
        'title' => 'Contraseña incorrecta',
        'description' => 'La contraseña ingresada es incorrecta, verifique por favor.'
    ]
];

try {
    // Consulta segura usando prepared statements
    $sql = "SELECT * FROM usuarios WHERE Usu_Nom = ? AND Usu_Est = 1 ORDER BY Usu_Cod DESC LIMIT 1";
    $user = getRow($pdo, $sql, [$username]);
    
    if (!$user) {
        // Usuario no encontrado
        clearUserSession();
        echo $messages['user_not_found']['description'];
        exit;
    }
    
    // Verificar contraseña - compatibilidad con texto plano y bcrypt
    $passwordValid = false;
    
    // Primero intentar con bcrypt (para contraseñas migradas)
    if (password_verify($password, $user['Usu_Pwd'])) {
        $passwordValid = true;
    }
    // Si no funciona con bcrypt, verificar con texto plano (para contraseñas antiguas)
    else if ($password === $user['Usu_Pwd']) {
        $passwordValid = true;
        
        // Migrar automáticamente la contraseña a bcrypt
        try {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $updateSql = "UPDATE usuarios SET Usu_Pwd = ? WHERE Usu_Cod = ?";
            executeNonQuery($pdo, $updateSql, [$hashedPassword, $user['Usu_Cod']]);
            error_log("Contraseña migrada automáticamente para usuario: " . $username);
        } catch (Exception $e) {
            error_log("Error al migrar contraseña: " . $e->getMessage());
        }
    }
    
    if (!$passwordValid) {
        // Contraseña incorrecta
        clearUserSession();
        echo $messages['wrong_password']['description'];
        exit;
    }
    
    // Login exitoso - establecer sesión
    setUserSession($user);
    
    // Establecer cookies
    setUserCookies($user);
    
    // Devolver cadena vacía para indicar éxito (compatible con JavaScript existente)
    echo ""; // Respuesta para AJAX
    
} catch (Exception $e) {
    error_log("Error en login: " . $e->getMessage());
    echo "Error interno del servidor. Contacte al administrador.";
}

/**
 * Limpiar sesión del usuario
 */
function clearUserSession() {
    $sessionVars = [
        '$s_nomusu', '$s_codusu', '$s_perusu', 
        '$s_delusu', '$s_fisusu', '$s_usutip'
    ];
    
    foreach ($sessionVars as $var) {
        $_SESSION[$var] = '';
        unset($_SESSION[$var]);
    }
}

/**
 * Establecer sesión del usuario
 */
function setUserSession($user) {
    $_SESSION['$s_nomusu'] = $user['Usu_Des'];
    $_SESSION['$s_codusu'] = $user['Usu_Cod'];
    $_SESSION['$s_perusu'] = $user['Usu_Per'];
    $_SESSION['$s_delusu'] = $user['Del_Per'];
    $_SESSION['$s_fisusu'] = $user['Fis_Per'];
    $_SESSION['$s_usutip'] = $user['Usu_Tip'];
    
    // Regenerar ID de sesión para prevenir session fixation
    session_regenerate_id(true);
}

/**
 * Establecer cookies del usuario
 */
function setUserCookies($user) {
    $cookieOptions = [
        'expires' => time() + (24 * 60 * 60), // 24 horas
        'path' => '/',
        'secure' => false, // Cambiar a true en producción con HTTPS
        'httponly' => true,
        'samesite' => 'Strict'
    ];
    
    setcookie("c_nomusu", $user['Usu_Des'], $cookieOptions);
    setcookie("c_codusu", $user['Usu_Cod'], $cookieOptions);
}

/**
 * Función para verificar si una cadena es UTF-8 (mantenida para compatibilidad)
 */
function isUTF8($string) {
    return mb_check_encoding($string, 'UTF-8');
}
?>