<?php
////header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_idecli = urldecode($_REQUEST['v_idecli']);
$r_nomcli = urldecode($_REQUEST['v_nomcli']);
$r_doccli = urldecode($_REQUEST['v_doccli']);
$r_depcli = urldecode($_REQUEST['v_depcli']);
$r_procli = urldecode($_REQUEST['v_procli']);
$r_discli = urldecode($_REQUEST['v_discli']);
$r_dircli = urldecode($_REQUEST['v_dircli']);
$r_telcli = urldecode($_REQUEST['v_telcli']);
$r_maicli = urldecode($_REQUEST['v_maicli']);
$r_webcli = urldecode($_REQUEST['v_webcli']);
//$r_estcli = urldecode($_REQUEST['v_estcli']);


$r_idecli  = (( isUTF8($r_idecli)  )? utf8_decode($r_idecli):$r_idecli);
$r_nomcli  = (( isUTF8($r_nomcli)  )? utf8_decode($r_nomcli):$r_nomcli);
$r_doccli  = (( isUTF8($r_doccli)  )? utf8_decode($r_doccli):$r_doccli);
$r_depcli  = (( isUTF8($r_depcli)  )? utf8_decode($r_depcli):$r_depcli);
$r_procli  = (( isUTF8($r_procli)  )? utf8_decode($r_procli):$r_procli);
$r_discli  = (( isUTF8($r_discli)  )? utf8_decode($r_discli):$r_discli);
// $r_dircli  = (( isUTF8($r_dircli)  )? utf8_decode($r_dircli):$r_dircli);
$r_telcli  = (( isUTF8($r_telcli)  )? utf8_decode($r_telcli):$r_telcli);
$r_maicli  = (( isUTF8($r_maicli)  )? utf8_decode($r_maicli):$r_maicli);
$r_webcli  = (( isUTF8($r_webcli)  )? utf8_decode($r_webcli):$r_webcli);

$r_idecli  = str_replace("_","",$r_idecli);
$r_nomcli  = str_replace("_","",$r_nomcli);
$r_doccli  = str_replace("_","",$r_doccli);
$r_depcli  = str_replace("_","",$r_depcli);
$r_procli  = str_replace("_","",$r_procli);
$r_discli  = str_replace("_","",$r_discli);
$r_dircli  = str_replace("_","",$r_dircli);
$r_telcli  = str_replace("_","",$r_telcli);

if ($r_idecli!=0)
{
	$sqln    = "select * from jclientes where idecli<>$r_idecli and doccli='$r_doccli'";
	$result2 = executeQuery($pdo, $sqln);
	if (!$result2) {
		die('Invalid query: ' . $sql . mysql_error());
	}
	$total2 = count(getRows($pdo, $result2));
	if($total2 > 0)
	{
		die('El RUC ingresado ha sido utilizado por otro cliente.');
	}
	mysql_free_result($result2);	
	
	$g_SQL = "UPDATE jclientes SET";
	$g_SQL = $g_SQL.' nomcli= "'.$r_nomcli.'", ';
	$g_SQL = $g_SQL.' doccli= "'.$r_doccli.'", ';
	$g_SQL = $g_SQL.' depcli= "'.$r_depcli.'", ';
	$g_SQL = $g_SQL.' procli= "'.$r_procli.'", ';
	$g_SQL = $g_SQL.' discli= "'.$r_discli.'", ';
	$g_SQL = $g_SQL.' dircli= "'.$r_dircli.'", ';
	$g_SQL = $g_SQL.' telcli= "'.$r_telcli.'", ';
	$g_SQL = $g_SQL.' maicli= "'.$r_maicli.'", ';
	//$g_SQL = $g_SQL.' estcli= "'.$r_estcli.'", ';
	$g_SQL = $g_SQL.' webcli= "'.$r_webcli.'"  ';
	$g_SQL = $g_SQL.' WHERE idecli = "'.$r_idecli.'"';
	$g_SQL;
    $result = executeQuery($pdo, $g_SQL);
    if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_idecli;
}
else
{
	$sqln    = "select * from jclientes where doccli='$r_doccli'";
	$result2 = executeQuery($pdo, $sqln);
	if (!$result2) {
		die('Invalid query: ' . $sql . mysql_error());
	}
	$total2 = count(getRows($pdo, $result2));
	if($total2 > 0)
	{
		die('El RUC ingresado ha sido utilizado por otro cliente.');
	}
	mysql_free_result($result2);	
	
	
  $g_SQL    = "insert into jclientes (nomcli, doccli, depcli, procli, discli, dircli, telcli, maicli, webcli) values (\"$r_nomcli\", \"$r_doccli\", \"$r_depcli\", \"$r_procli\", \"$r_discli\", \"$r_dircli\", \"$r_telcli\", \"$r_maicli\", \"$r_webcli\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_idecli = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
    echo $r_idecli;
}

// echo $g_SQL;

function isUTF8($string)
{/*
    $string_utf8 = utf8_encode($string);
    $string_iso = utf8_decode($string_utf8);
    if( strpos($string_utf8,"ƒ",0) !== false)
         return true;
    else*/
         return false;
}

?>