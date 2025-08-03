<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_idereg = urldecode($_REQUEST['v_idereg']);
$r_tabla  = urldecode($_REQUEST['v_tabla']);
$g_SQL    = "";
if ($r_tabla=='usuarios')         { if ($r_idereg<>0) { $g_SQL  = "delete from $r_tabla WHERE Usu_Cod = $r_idereg"; }}
                     
if ($g_SQL<>"")
{
  $result = executeQuery($pdo, $g_SQL);
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_idereg;
}
?>