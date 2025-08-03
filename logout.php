<?php
/**
 * Script de logout seguro
 * Cierra la sesión y limpia las cookies
 */

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Limpiar todas las variables de sesión
$_SESSION = array();

// Destruir la cookie de sesión si existe
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir la sesión
session_destroy();

// Limpiar cookies específicas del sistema
$cookieOptions = [
    'expires' => time() - 3600, // Hace 1 hora
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Strict'
];

setcookie("c_nomusu", "", $cookieOptions);
setcookie("c_codusu", "", $cookieOptions);

// Redirigir al login
header("Location: login.php");
exit;
?> 