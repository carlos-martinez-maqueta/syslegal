<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_tipo = $_REQUEST['v_tipo'];
$r_fila = $_REQUEST['v_fila'];
$g_SQL    = "";

if ($r_tipo==1)      { if ($r_fila<>0) {  $g_SQL  = "delete from jcontacto   WHERE idecon = $r_fila"; }}
if ($r_tipo==2)      { if ($r_fila<>0) {  $g_SQL  = "delete from jrepresenta WHERE iderep = $r_fila"; }}
                      
if ($g_SQL<>"")
{
  $result = executeQuery($pdo, $g_SQL);
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_fila;
}
?>