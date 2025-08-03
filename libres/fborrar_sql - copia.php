<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_idecli = urldecode($_REQUEST['v_idecli']);
$r_idecen = urldecode($_REQUEST['v_idecen']);
$r_idecon = urldecode($_REQUEST['v_idecon']);
$r_idecon = urldecode($_REQUEST['v_idecon']);
$r_idedeu = urldecode($_REQUEST['v_idedeu']);
$r_ideemp = urldecode($_REQUEST['v_ideemp']);
$r_idejud = urldecode($_REQUEST['v_idejud']);
$r_idepro = urldecode($_REQUEST['v_idepro']);
$r_iderep = urldecode($_REQUEST['v_iderep']);
$r_tabla  = urldecode($_REQUEST['v_tabla']);
$g_SQL    = "";

if ($r_tabla=='centros')       { if ($r_idecen<>0) { if ($r_idecen<>'') { $g_SQL  = "delete from $r_tabla WHERE idecen = $r_idecen"; $r_idecli=$r_idecen;}}}
if ($r_tabla=='clientes')      { if ($r_idecli<>0) { if ($r_idecli<>'') { $g_SQL  = "delete from $r_tabla WHERE idecli = $r_idecli"; $r_idecli=$r_idecli;}}}
if ($r_tabla=='conciliacion')  { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "delete from $r_tabla WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
if ($r_tabla=='contactos')     { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "delete from $r_tabla WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
if ($r_tabla=='deudores')      { if ($r_idedeu<>0) { if ($r_idedeu<>'') { $g_SQL  = "delete from $r_tabla WHERE idedeu = $r_idedeu"; $r_idecli=$r_idedeu;}}}
if ($r_tabla=='empresas')      { if ($r_ideemp<>0) { if ($r_ideemp<>'') { $g_SQL  = "delete from $r_tabla WHERE ideemp = $r_ideemp"; $r_idecli=$r_ideemp;}}}
if ($r_tabla=='proceso')       { if ($r_idepro<>0) { if ($r_idepro<>'') { $g_SQL  = "delete from $r_tabla WHERE idepro = $r_idepro"; $r_idecli=$r_idepro;}}}
if ($r_tabla=='judicial')      { if ($r_idejud<>0) { if ($r_idejud<>'') { $g_SQL  = "delete from $r_tabla WHERE idejud = $r_idejud"; $r_idecli=$r_idejud;}}}
if ($r_tabla=='jclientes')     { if ($r_idecli<>0) { if ($r_idecli<>'') { $g_SQL  = "delete from $r_tabla WHERE idecli = $r_idecli"; $r_idecli=$r_idecli;}}}
if ($r_tabla=='jconciliacion') { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "delete from $r_tabla WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
if ($r_tabla=='jcontacto')     { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "delete from $r_tabla WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
if ($r_tabla=='jdeudores')     { if ($r_idedeu<>0) { if ($r_idedeu<>'') { $g_SQL  = "delete from $r_tabla WHERE idedeu = $r_idedeu"; $r_idecli=$r_idedeu;}}}
if ($r_tabla=='jempresas')     { if ($r_ideemp<>0) { if ($r_ideemp<>'') { $g_SQL  = "delete from $r_tabla WHERE ideemp = $r_ideemp"; $r_idecli=$r_ideemp;}}}
if ($r_tabla=='jjudicial')     { if ($r_idejud<>0) { if ($r_idejud<>'') { $g_SQL  = "delete from $r_tabla WHERE idejud = $r_idejud"; $r_idecli=$r_idejud;}}}
if ($r_tabla=='jproceso')      { if ($r_idepro<>0) { if ($r_idepro<>'') { $g_SQL  = "delete from $r_tabla WHERE idepro = $r_idepro"; $r_idecli=$r_idepro;}}}
if ($r_tabla=='jrepresenta')   { if ($r_iderep<>0) { if ($r_iderep<>'') { $g_SQL  = "delete from $r_tabla WHERE iderep = $r_iderep"; $r_idecli=$r_iderep;}}}
                      
if ($g_SQL<>"")
{
  $result = executeQuery($pdo, $g_SQL);
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_idecli;
}
?>