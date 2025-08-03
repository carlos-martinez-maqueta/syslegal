<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_tipreg = $_REQUEST['v_tipreg'];
$r_fila   = $_REQUEST['v_fila'];
$g_SQL    = "";
$s_cadena = "";

if ($r_tipreg==1)      { if ($r_fila<>0) {  $g_SQL  = "select * from hechos   WHERE idereg = $r_fila"; }}
if ($r_tipreg==2)      { if ($r_fila<>0) {  $g_SQL  = "select * from gestion  WHERE ideges = $r_fila"; }}
if ($r_tipreg==3)      { if ($r_fila<>0) {  $g_SQL  = "select * from estado   WHERE ideest = $r_fila"; }}
if ($r_tipreg==4)      { if ($r_fila<>0) {  $g_SQL  = "select * from cautelar WHERE idereg = $r_fila"; }}
if ($r_tipreg==5)      { if ($r_fila<>0) {  $g_SQL  = "select * from gesconciliacion WHERE idereg = $r_fila"; }}
                      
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
		$d_txtmot= $row2['motivo'];
		$d_txtdet= $row2['detalle'];
		$d_codaut= $row2['autor'];
		$d_fecreg= pfecha($row2['fecreg']);
		$s_cadena= "$r_tipreg|$r_fila|$d_txtmot|$d_txtdet|$d_codaut|$d_fecreg";
		}

		if ($r_tipreg==2)
		{
		$d_gesres= $row2['gesres'];
		$d_gesfut= $row2['gesfut'];
		$d_codaut= $row2['autor'];
		$d_fecreg= pfecha($row2['fecreg']);
		$s_cadena= "$r_tipreg|$r_fila|$d_gesres|$d_gesfut|$d_codaut|$d_fecreg";
		}
		
		if ($r_tipreg==4)
		{
		$d_txtmot= $row2['motivo'];
		$d_txtdet= $row2['detalle'];
		$d_codaut= $row2['autor'];
		$d_fecreg= pfecha($row2['fecreg']);
		$s_cadena= "$r_tipreg|$r_fila|$d_txtmot|$d_txtdet|$d_codaut|$d_fecreg";
		}
		
		if ($r_tipreg==5)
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