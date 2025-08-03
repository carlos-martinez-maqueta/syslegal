<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_idecen = urldecode($_REQUEST['v_idecen']);
$r_nomcen = urldecode($_REQUEST['v_nomcen']);
$r_dircen = urldecode($_REQUEST['v_dircen']);
$r_depcen = urldecode($_REQUEST['v_depcen']);
$r_procen = urldecode($_REQUEST['v_procen']);
$r_discen = urldecode($_REQUEST['v_discen']);
$r_telcen = urldecode($_REQUEST['v_telcen']);
$r_webcen = urldecode($_REQUEST['v_webcen']);
$r_maicen = urldecode($_REQUEST['v_maicen']);

$r_idecen  = (( isUTF8($r_idecen)  )? utf8_decode($r_idecen):$r_idecen);
$r_nomcen  = (( isUTF8($r_nomcen)  )? utf8_decode($r_nomcen):$r_nomcen);
$r_dircen  = (( isUTF8($r_dircen)  )? utf8_decode($r_dircen):$r_dircen);
$r_depcen  = (( isUTF8($r_depcen)  )? utf8_decode($r_depcen):$r_depcen);
$r_procen  = (( isUTF8($r_procen)  )? utf8_decode($r_procen):$r_procen);
$r_discen  = (( isUTF8($r_discen)  )? utf8_decode($r_discen):$r_discen);
$r_telcen  = (( isUTF8($r_telcen)  )? utf8_decode($r_telcen):$r_telcen);
$r_webcen  = (( isUTF8($r_webcen)  )? utf8_decode($r_webcen):$r_webcen);
$r_maicen  = (( isUTF8($r_maicen)  )? utf8_decode($r_maicen):$r_maicen);

$r_idecen  = str_replace("_","",$r_idecen);
$r_nomcen  = str_replace("_","",$r_nomcen);
$r_dircen  = str_replace("_","",$r_dircen);
$r_depcen  = str_replace("_","",$r_depcen);
$r_procen  = str_replace("_","",$r_procen);
$r_discen  = str_replace("_","",$r_discen);
$r_telcen  = str_replace("_","",$r_telcen);
$r_webcen  = str_replace("_","",$r_webcen);
$r_maicen  = str_replace("_","",$r_maicen);


if ($r_idecen!=0)
{
	$g_SQL = "UPDATE centros SET";
	$g_SQL = $g_SQL.' nomcen= "'.$r_nomcen.'", ';
	$g_SQL = $g_SQL.' dircen= "'.$r_dircen.'", ';
	$g_SQL = $g_SQL.' depcen= "'.$r_depcen.'", ';
	$g_SQL = $g_SQL.' procen= "'.$r_procen.'", ';
	$g_SQL = $g_SQL.' discen= "'.$r_discen.'", ';
	$g_SQL = $g_SQL.' telcen= "'.$r_telcen.'", ';
	$g_SQL = $g_SQL.' webcen= "'.$r_webcen.'", ';
	$g_SQL = $g_SQL.' maicen= "'.$r_maicen.'"  ';
	$g_SQL = $g_SQL.' WHERE idecen = "'.$r_idecen.'"';
	// echo $g_SQL;
    $result = executeQuery($pdo, $g_SQL);
    if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_idecen;
}
else
{
  $g_SQL    = "insert into centros (idecen, nomcen, dircen, depcen, procen, discen, telcen, webcen, maicen) values (\"$r_idecen\", \"$r_nomcen\", \"$r_dircen\", \"$r_depcen\", \"$r_procen\", \"$r_discen\", \"$r_telcen\", \"$r_webcen\", \"$r_maicen\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_idecen = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
    echo $r_idecen;
}

// echo $g_SQL;

function isUTF8($string)
{
/*    $string_utf8 = utf8_encode($string);
    $string_iso = utf8_decode($string_utf8);
    if( strpos($string_utf8,"ƒ",0) !== false)
         return true;
    else*/
         return false;
}

?>