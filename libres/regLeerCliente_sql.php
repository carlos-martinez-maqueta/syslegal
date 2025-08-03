<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_tipreg = $_REQUEST['v_tipreg'];
$r_fila   = $_REQUEST['v_fila'];
$g_SQL    = "";
$s_cadena = "";

if ($r_tipreg==1)      { if ($r_fila<>0) {  $g_SQL  = "select * from jcontacto   WHERE idecon = $r_fila"; }}
if ($r_tipreg==2)      { if ($r_fila<>0) {  $g_SQL  = "select * from jrepresenta WHERE iderep = $r_fila"; }}
                      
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
    $d_idecon= $row2['idecon'];
    $d_idecli= $row2['idecli'];
    $d_nomcon= $row2['nomcon'];
    $d_apecon= $row2['apecon'];
    $d_carcon= $row2['carcon'];
    $d_telcon= $row2['telcon'];
    $d_anecon= $row2['anecon'];
    $d_maicon= $row2['maicon'];
    $d_movcon= $row2['movcon'];
		$s_cadena= "$r_tipreg|$r_fila|$d_idecon|$d_idecli|$d_nomcon|$d_apecon|$d_carcon|$d_telcon|$d_anecon|$d_maicon|$d_movcon";
		}

		if ($r_tipreg==2)
		{
		$d_iderep= $row2['iderep'];
		$d_idecli= $row2['idecli'];
		$d_nomrep= $row2['nomrep'];
		$d_aperep= $row2['aperep'];
		$d_tiprep= $row2['tiprep'];
		$d_docrep= $row2['docrep'];
		$d_movrep= $row2['movrep'];
		$d_telrep= $row2['telrep'];
		$d_anerep= $row2['anerep'];
		$d_mairep= $row2['mairep'];

		$s_cadena= "$r_tipreg|$r_fila|$d_iderep|$d_idecli|$d_nomrep|$d_aperep|$d_tiprep|$d_docrep|$d_movrep|$d_telrep|$d_anerep|$d_mairep";
		}
	}
	mysql_free_result($result2);
	echo $s_cadena;
}
}
?>