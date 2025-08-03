<?php
header("Content-Type: text/html;charset=utf-8");

// obtengo parámetros de conexión desde config.php
include("include/config.php");

// recibo los parámetros enviados por f_departamento.php
$c01 = urldecode($_REQUEST['v_coddpto']);
$c02 = urldecode($_REQUEST['v_codprov']);
$c03 = urldecode($_REQUEST['v_tipo']);

// Sanitizar entrada
$c01 = is_numeric($c01) ? intval($c01) : 0;
$c02 = is_numeric($c02) ? intval($c02) : 0;
$c03 = htmlspecialchars(trim($c03), ENT_QUOTES, 'UTF-8');

// construyo la consulta según el tipo
if ($c03 == "P") {
    $sql = "SELECT codprov, nombre FROM ubigeo WHERE coddpto = :coddpto AND coddist = 0 AND codprov <> 0";
    $params = ['coddpto' => $c01];
} elseif ($c03 == "D") {
    $sql = "SELECT coddist, nombre FROM ubigeo WHERE coddpto = :coddpto AND codprov = :codprov AND coddist <> 0";
    $params = ['coddpto' => $c01, 'codprov' => $c02];
} else {
    // tipo no válido
    die('Tipo no válido');
}

// ejecuta la consulta
try {
    $rows = getRows($pdo, $sql, $params);
} catch (Exception $e) {
    die('Error en la consulta: ' . $e->getMessage());
}

// salida
echo "00| ||";

if ($rows) {
    foreach ($rows as $row) {
        if ($c03 == "P") {
            echo $row['codprov'] . '|' . $row['nombre'] . '||';
        } elseif ($c03 == "D") {
            echo $row['coddist'] . '|' . $row['nombre'] . '||';
        }
    }
}

// función dummy para compatibilidad
function isUTF8($string) {
    return false;
}
?>
