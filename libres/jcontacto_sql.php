<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_idecon = urldecode($_REQUEST['v_codcon']);
$r_codcli = urldecode($_REQUEST['v_codcli']);
$r_nomcon = urldecode($_REQUEST['v_nomcon']);
$r_apecon = urldecode($_REQUEST['v_apecon']);
$r_telcon = urldecode($_REQUEST['v_telcon']);
$r_anecon = urldecode($_REQUEST['v_anecon']);
$r_movcon = urldecode($_REQUEST['v_movcon']);
$r_carcon = urldecode($_REQUEST['v_carcon']);
$r_maicon = urldecode($_REQUEST['v_maicon']);

$r_idecon  = (( isUTF8($r_idecon)  )? utf8_decode($r_idecon):$r_idecon);
$r_codcli  = (( isUTF8($r_codcli)  )? utf8_decode($r_codcli):$r_codcli);
$r_nomcon  = (( isUTF8($r_nomcon)  )? utf8_decode($r_nomcon):$r_nomcon);
$r_apecon  = (( isUTF8($r_apecon)  )? utf8_decode($r_apecon):$r_apecon);
$r_telcon  = (( isUTF8($r_telcon)  )? utf8_decode($r_telcon):$r_telcon);
$r_anecon  = (( isUTF8($r_anecon)  )? utf8_decode($r_anecon):$r_anecon);
$r_movcon  = (( isUTF8($r_movcon)  )? utf8_decode($r_movcon):$r_movcon);
$r_carcon  = (( isUTF8($r_carcon)  )? utf8_decode($r_carcon):$r_carcon);
$r_maicon  = (( isUTF8($r_maicon)  )? utf8_decode($r_maicon):$r_maicon);

$r_idecon  = str_replace("_","",$r_idecon);
$r_codcli  = str_replace("_","",$r_codcli);
$r_nomcon  = str_replace("_","",$r_nomcon);
$r_apecon  = str_replace("_","",$r_apecon);
$r_telcon  = str_replace("_","",$r_telcon);
$r_anecon  = str_replace("_","",$r_anecon);
$r_movcon  = str_replace("_","",$r_movcon);
$r_carcon  = str_replace("_","",$r_carcon);
$r_maicon  = str_replace("_","",$r_maicon);

if ($r_idecon!=0)
{
	$g_SQL = "UPDATE jcontacto SET";
	$g_SQL = $g_SQL.' idecli= "'.$r_codcli.'", ';
	$g_SQL = $g_SQL.' nomcon= "'.$r_nomcon.'", ';
	$g_SQL = $g_SQL.' apecon= "'.$r_apecon.'", ';
	$g_SQL = $g_SQL.' telcon= "'.$r_telcon.'", ';
	$g_SQL = $g_SQL.' anecon= "'.$r_anecon.'", ';
	$g_SQL = $g_SQL.' movcon= "'.$r_movcon.'", ';
	$g_SQL = $g_SQL.' carcon= "'.$r_carcon.'", ';
	$g_SQL = $g_SQL.' maicon= "'.$r_maicon.'"  ';
	$g_SQL = $g_SQL.' WHERE idecon = "'.$r_idecon.'"';
	$g_SQL;
    $result = executeQuery($pdo, $g_SQL);
    if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_idecon;
}
else
{
  $g_SQL    = "insert into jcontacto (idecli, nomcon, apecon, telcon, anecon, movcon, carcon, maicon) values (\"$r_codcli\", \"$r_nomcon\", \"$r_apecon\", \"$r_telcon\", \"$r_anecon\", \"$r_movcon\", \"$r_carcon\", \"$r_maicon\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_idecon = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
    echo $r_idecon;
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