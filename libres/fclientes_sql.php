<?php
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

// Verificar autenticación
if (!isAuthenticated()) {
    http_response_code(401);
    die('No autorizado');
}

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Método no permitido');
}

// Verificar token CSRF
if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    http_response_code(403);
    die('Token CSRF inválido');
}

try {
    // Obtener y sanitizar variables
    $r_idecli = (int)($_POST['v_idecli'] ?? 0);
    $r_nomcli = sanitizeInput($_POST['v_nomcli'] ?? '');
    $r_apecli = sanitizeInput($_POST['v_apecli'] ?? '');
    $r_tipcli = sanitizeInput($_POST['v_tipcli'] ?? '');
    $r_doccli = sanitizeInput($_POST['v_doccli'] ?? '');
    $r_dircli = sanitizeInput($_POST['v_dircli'] ?? '');
    $r_depcli = sanitizeInput($_POST['v_depcli'] ?? '');
    $r_procli = sanitizeInput($_POST['v_procli'] ?? '');
    $r_discli = sanitizeInput($_POST['v_discli'] ?? '');
    $r_telcli = sanitizeInput($_POST['v_telcli'] ?? '');
    $r_movcli = sanitizeInput($_POST['v_movcli'] ?? '');
    $r_feccli = sanitizeInput($_POST['v_feccli'] ?? '');
    $r_maicli = sanitizeInput($_POST['v_maicli'] ?? '');
    $r_estcli = sanitizeInput($_POST['v_estcli'] ?? '');

    // Validar campos obligatorios
    if (empty($r_nomcli) || empty($r_apecli) || empty($r_doccli)) {
        throw new Exception('Los campos nombre, apellido y documento son obligatorios');
    }

    // Validar formato de fecha
    $day1 = strtotime($r_feccli);
    $day1sql = ($day1 ? date("Y-m-d", $day1) : null);

    // Verificar si el documento ya existe
    if ($r_idecli != 0) {
        // Actualización - verificar que el documento no exista en otro cliente
        $checkSql = "SELECT COUNT(*) as count FROM clientes WHERE idecli != ? AND doccli = ?";
        $checkResult = getRow($pdo, $checkSql, [$r_idecli, $r_doccli]);
        
        if ($checkResult['count'] > 0) {
            throw new Exception('El DNI ingresado ha sido utilizado por otro cliente.');
        }

        // Actualizar cliente existente
        $updateSql = "UPDATE clientes SET 
            nomcli = ?, apecli = ?, tipcli = ?, doccli = ?, dircli = ?, 
            depcli = ?, procli = ?, discli = ?, telcli = ?, movcli = ?, 
            estcli = ?, feccli = ?, maicli = ? 
            WHERE idecli = ?";
        
        $params = [
            $r_nomcli, $r_apecli, $r_tipcli, $r_doccli, $r_dircli,
            $r_depcli, $r_procli, $r_discli, $r_telcli, $r_movcli,
            $r_estcli, $day1sql, $r_maicli, $r_idecli
        ];
        
        $affected = executeNonQuery($pdo, $updateSql, $params);
        
        if ($affected > 0) {
            echo $r_idecli; // Retornar ID del cliente actualizado
        } else {
            throw new Exception('No se pudo actualizar el cliente');
        }
        
    } else {
        // Nuevo cliente - verificar que el documento no exista
        $checkSql = "SELECT COUNT(*) as count FROM clientes WHERE doccli = ?";
        $checkResult = getRow($pdo, $checkSql, [$r_doccli]);
        
        if ($checkResult['count'] > 0) {
            throw new Exception('El DNI ingresado ya existe en la base de datos.');
        }

        // Insertar nuevo cliente
        $insertSql = "INSERT INTO clientes 
            (nomcli, apecli, tipcli, doccli, dircli, depcli, procli, discli, 
             telcli, movcli, estcli, feccli, maicli) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $r_nomcli, $r_apecli, $r_tipcli, $r_doccli, $r_dircli,
            $r_depcli, $r_procli, $r_discli, $r_telcli, $r_movcli,
            $r_estcli, $day1sql, $r_maicli
        ];
        
        $affected = executeNonQuery($pdo, $insertSql, $params);
        
        if ($affected > 0) {
            $newId = getLastInsertId($pdo);
            echo $newId; // Retornar ID del nuevo cliente
        } else {
            throw new Exception('No se pudo insertar el cliente');
        }
    }
    
} catch (Exception $e) {
    error_log("Error en fclientes_sql: " . $e->getMessage());
    http_response_code(500);
    echo "Error: " . $e->getMessage();
}

/**
 * Función para verificar si una cadena es UTF-8 (mantenida para compatibilidad)
 */
function isUTF8($string) {
    return mb_check_encoding($string, 'UTF-8');
}
?>