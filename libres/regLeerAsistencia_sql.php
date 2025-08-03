<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_tipreg = $_REQUEST['v_tipreg'];
$r_fila   = $_REQUEST['v_fila'];
$g_SQL    = "";
$s_cadena = "";

if ($r_tipreg==1)      { if ($r_fila<>0) {  $g_SQL  = "select * from gesconciliacion  WHERE idereg = $r_fila"; }}
                      
if ($g_SQL<>"")
{
$result2 = executeQuery($pdo, $g_SQL);
if (!$result2) {
	die('Invalid query: ' . $sql . mysql_error());
}
$total2 = count(getRows($pdo, $result2));
if($total2 > 0)
{
	while($row2 = mysql_fetch_array($result2))
	{
		if ($r_tipreg==1)
		{
		$d_txtmot= $row2['asistencia'];
		$d_fecreg= pfecha($row2['fecreg']);
		$s_cadena= "$r_tipreg|$r_fila|$d_txtmot|$d_fecreg";
		}

	}
	mysql_free_result($result2);
	echo $s_cadena;
}
}
?>