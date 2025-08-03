<?php
include('include/config.php'); // Aquí asumo que incluyes tu archivo de conexión con PDO ($pdo)

// Obtener cookies de forma segura
$c_nomusu = $_COOKIE['c_nomusu'] ?? '';
$c_codusu = $_COOKIE['c_codusu'] ?? '';

if (empty($c_nomusu) || empty($c_codusu)) {
    header("Location: http://localhost/syslegal/login.php");
    exit;
} else {
    // Validar si el usuario existe y está activo
    $sql = "SELECT * FROM usuarios WHERE Usu_Cod = :cod AND Usu_Est = 1";
    $datos = getRow($pdo, $sql, ['cod' => $c_codusu]);
    
    if (!$datos) {
        header("Location: http://localhost/syslegal/login.php");
        exit;
    }
}

//----------------------------------------
// Se obtiene nombre de programa ejecutado
//----------------------------------------
$filename = explode(".", basename($_SERVER['PHP_SELF']));
$nomfile = $filename[0];

//-----------------------------------------------
// Se obtienen permisos desde variables de sesión
//-----------------------------------------------
$s_perusu = $_SESSION['s_perusu'] ?? '';
$s_delusu = $_SESSION['s_delusu'] ?? '';
$s_fisusu = $_SESSION['s_fisusu'] ?? '';
$s_usutip = $_SESSION['s_usutip'] ?? '';

$d_perusu = explode("|", $s_perusu);
$d_delusu = explode("|", $s_delusu);
$d_fisusu = explode("|", $s_fisusu);

// Validar si tiene permiso de administrador para 'permisos'
if (trim($nomfile) == 'permisos') {
    if (trim($s_usutip) != '3') {
        echo "Usted no tiene permisos para ingresar a formulario de Usuarios";
        exit;
    }
}

//-----------------------------------------------
// Obtener codtab para el programa
//-----------------------------------------------
 
$sql9 = "SELECT codtab FROM tablas where prguno='$nomfile' or prgdos='$nomfile'";
$rows9 = getRows($pdo, $sql9);

$t_codtab = '';
if ($rows9) {
    foreach ($rows9 as $row9) {
        $t_codtab = $row9['codtab'];
        // Solo guardo el primero; si hay varios puedes ajustarlo
        break;
    }
}

//-----------------------------------------------
// Definir permisos según codtab
//-----------------------------------------------
$pergrabar = in_array($t_codtab, $d_perusu) ? '' : 'disabled="disabled"';
$perborrar = in_array($t_codtab, $d_delusu) ? '' : 'disabled="disabled"';
$perfisico = in_array($t_codtab, $d_fisusu) ? '' : 'disabled="disabled"';

?>
