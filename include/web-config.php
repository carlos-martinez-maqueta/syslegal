<?php
/************************************ GENNIO ************************************/
// Archivo de configuración
// Jefe de Proyecto: Víctor Hugo Esquicha Paz
// Email: vesquicha@it-soft.com.pe
/********************************************************************************/

/*** DATOS DE CONEXION PRINCIPAL ***/
error_reporting(0);

$dbserver='localhost';
$dbuser='root';
$dbpass='';
$conn=@// ConexiÃ³n PDO ya configurada en config.php
$dbname='syslegal';
$url='http://localhost:90/syslegal10junio';
@// Base de datos seleccionada por PDO

// session_start(); // Iniciar sesión

if(!$conn)
{	echo "error en conexion";
	//Header( "Location: http://localhost/sistema" );
	exit;
}
?>