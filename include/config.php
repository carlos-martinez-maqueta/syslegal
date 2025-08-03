<?php
/************************************ GENNIO ************************************/
// Archivo de configuración modernizado con PDO
// Jefe de Proyecto: Víctor Hugo Esquicha Paz
// Email: vesquicha@it-soft.com.pe
// Migrado a PHP moderno con PDO - 2024
/********************************************************************************/

// Configuración de errores
error_reporting(E_ALL);
// Mostrar errores solo en desarrollo. Para producción, cambiar a 0:
ini_set('display_errors', 1);

// Configuración de zona horaria
date_default_timezone_set('America/Lima');

// Configuración de caracteres
ini_set('default_charset', 'UTF-8');

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*** DATOS DE CONEXIÓN PRINCIPAL ***/
$dbserver = 'localhost';
$dbuser   = 'root';
$dbpass   = '';
$dbname   = 'syslegal2020';
$charset  = 'utf8mb4';

// DSN para PDO
$dsn = "mysql:host=$dbserver;dbname=$dbname;charset=$charset";

// Opciones de PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
];

// Crear conexión PDO
try {
    $pdo = new PDO($dsn, $dbuser, $dbpass, $options);
} catch (PDOException $e) {
    // Log del error (en producción, no mostrar detalles)
    error_log("Error de conexión: " . $e->getMessage());
    die("Error de conexión a la base de datos. Contacte al administrador.");
}

/**
 * Ejecuta una consulta preparada y devuelve el statement.
 */
function executeQuery($pdo, $sql, $params = []) {
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Error en consulta: " . $e->getMessage());
        throw new Exception("Error en la consulta de base de datos.");
    }
}

/**
 * Obtiene una fila.
 */
function getRow($pdo, $sql, $params = []) {
    $stmt = executeQuery($pdo, $sql, $params);
    return $stmt->fetch();
}

/**
 * Obtiene varias filas.
 */
function getRows($pdo, $sql, $params = []) {
    $stmt = executeQuery($pdo, $sql, $params);
    return $stmt->fetchAll();
}

/**
 * Ejecuta una consulta de inserción, actualización o eliminación.
 */
function executeNonQuery($pdo, $sql, $params = []) {
    $stmt = executeQuery($pdo, $sql, $params);
    return $stmt->rowCount();
}

/**
 * Obtiene el último ID insertado.
 */
function getLastInsertId($pdo) {
    return $pdo->lastInsertId();
}

/**
 * Formatea fechas (mantenida para compatibilidad).
 */
function pfecha($fecha) {
    if ($fecha != "" && $fecha != "0000-00-00") {
        $date = new DateTime($fecha);
        return $date->format('d-m-Y');
    }
    return '';
}

/**
 * Genera folio (versión con espacios).
 */
function pfolio($feccre, $d_deucon) {
    $year = ($feccre != "0000-00-00") ? (new DateTime($feccre))->format('Y') : '2015';
    return str_repeat('&nbsp;', 21) . 'Folio: [' . sprintf('%04d', $d_deucon) . '-' . $year . '-PR]';
}

/**
 * Genera folio (versión sin espacios).
 */
function pfolio2($feccre, $d_deucon) {
    $year = ($feccre != "0000-00-00") ? (new DateTime($feccre))->format('Y') : '2015';
    return sprintf('%04d', $d_deucon) . '-' . $year . '-PR';
}

/**
 * Limpia y valida entrada de datos.
 */
function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Verifica si el usuario está autenticado.
 */
function isAuthenticated() {
    return isset($_SESSION['s_codusu']) && !empty($_SESSION['s_codusu']);
}

/**
 * Verifica si el usuario tiene el tipo de permiso requerido.
 */
function hasPermission($requiredType) {
    if (!isAuthenticated()) {
        return false;
    }
    return $_SESSION['s_usutip'] == $requiredType;
}

/**
 * Redirige a una URL.
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Genera un token CSRF y lo guarda en sesión.
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifica un token CSRF.
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Headers de seguridad
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
?>
