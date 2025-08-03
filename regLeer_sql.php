<?php
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

// Verificar autenticación
if (!isAuthenticated()) {
    http_response_code(401);
    die('No autorizado');
}

// Obtener y sanitizar parámetros
$r_tipreg = (int)($_REQUEST['v_tipreg'] ?? 0);
$r_fila = (int)($_REQUEST['v_fila'] ?? 0);

// Validar parámetros
if ($r_tipreg < 1 || $r_tipreg > 5 || $r_fila <= 0) {
    http_response_code(400);
    die('Parámetros inválidos');
}

try {
    $sql = "";
    $params = [];
    
    // Construir consulta según el tipo de registro
    switch ($r_tipreg) {
        case 1:
            $sql = "SELECT * FROM hechos WHERE idereg = ?";
            break;
        case 2:
            $sql = "SELECT * FROM gestion WHERE ideges = ?";
            break;
        case 3:
            $sql = "SELECT * FROM estado WHERE ideest = ?";
            break;
        case 4:
            $sql = "SELECT * FROM cautelar WHERE idereg = ?";
            break;
        case 5:
            $sql = "SELECT * FROM gesconciliacion WHERE idereg = ?";
            break;
        default:
            http_response_code(400);
            die('Tipo de registro no válido');
    }
    
    $params = [$r_fila];
    
    // Ejecutar consulta
    $row = getRow($pdo, $sql, $params);
    
    if (!$row) {
        echo ""; // No se encontraron datos
        exit;
    }
    
    // Construir respuesta según el tipo de registro
    $s_cadena = "";
    
    switch ($r_tipreg) {
        case 1:
            $d_txtmot = $row['motivo'];
            $d_codaut = $row['autor'];
            $d_fecreg = pfecha($row['fecreg']);
            $s_cadena = "$r_tipreg|$r_fila|$d_txtmot|$d_codaut|$d_fecreg";
            break;
            
        case 2:
            $d_gesres = $row['gesres'];
            $d_gesfut = $row['gesfut'];
            $d_codaut = $row['autor'];
            $d_fecreg = pfecha($row['fecreg']);
            $s_cadena = "$r_tipreg|$r_fila|$d_gesres|$d_gesfut|$d_codaut|$d_fecreg";
            break;
            
        case 3:
            // Agregar lógica para estado si es necesario
            $s_cadena = "$r_tipreg|$r_fila";
            break;
            
        case 4:
            $d_txtmot = $row['motivo'];
            $d_txtdet = $row['detalle'];
            $d_codaut = $row['autor'];
            $d_fecreg = pfecha($row['fecreg']);
            $s_cadena = "$r_tipreg|$r_fila|$d_txtmot|$d_txtdet|$d_codaut|$d_fecreg";
            break;
            
        case 5:
            $d_txtmot = $row['asistencia'];
            $d_fecreg = pfecha($row['fecreg']);
            $s_cadena = "$r_tipreg|$r_fila|$d_txtmot|$d_fecreg";
            break;
    }
    
    echo $s_cadena;
    
} catch (Exception $e) {
    error_log("Error en regLeer_sql: " . $e->getMessage());
    http_response_code(500);
    echo "Error interno del servidor";
}
?>