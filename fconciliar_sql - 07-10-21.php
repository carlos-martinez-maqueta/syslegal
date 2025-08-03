<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_idecon = urldecode($_REQUEST['v_idecon']);
$r_deucon = urldecode($_REQUEST['v_deucon']);
$r_dmdte = urldecode($_REQUEST['v_dmdte']);
$r_dmddo = urldecode($_REQUEST['v_dmddo']);
$r_rescon = urldecode($_REQUEST['v_rescon']);
$r_cencon = urldecode($_REQUEST['v_cencon']);
$r_md1con = urldecode($_REQUEST['v_codmd1']);

$r_idecon  = (( isUTF8($r_idecon)  )? utf8_decode($r_idecon):$r_idecon);
$r_deucon  = (( isUTF8($r_deucon)  )? utf8_decode($r_deucon):$r_deucon);
$r_cencon  = (( isUTF8($r_cencon)  )? utf8_decode($r_cencon):$r_cencon);
$r_rescon  = (( isUTF8($r_rescon)  )? utf8_decode($r_rescon):$r_rescon);
$r_dmdte  = (( isUTF8($r_dmdte)  )? utf8_decode($r_dmdte):$r_dmdte);
$r_dmddo  = (( isUTF8($r_dmddo)  )? utf8_decode($r_dmddo):$r_dmddo);


$r_idecon  = str_replace("_","",$r_idecon);
$r_cencon  = str_replace("_","",$r_cencon);
$r_rescon  = str_replace("_","",$r_rescon);
$r_dmdte  = str_replace("_","",$r_dmdte);
$r_dmddo  = str_replace("_","",$r_dmddo);


$r_deucon  = str_replace("_","",$r_deucon);

$r_deucon  = str_replace("S/.","",$r_deucon);

$r_deucon  = str_replace(",","",$r_deucon);

if ($r_idecon!=0)
{
	$g_SQL = "UPDATE conciliacion SET";
	$g_SQL = $g_SQL.' idecon= "'.$r_idecon.'", ';
	$g_SQL = $g_SQL.' impcon= "'.$r_deucon.'", ';
	$g_SQL = $g_SQL.' rescon= "'.$r_rescon.'", ';
	$g_SQL = $g_SQL.' cencon= "'.$r_cencon.'", ';
	$g_SQL = $g_SQL.' dmdte= "'.$r_dmdte.'", ';
	$g_SQL = $g_SQL.' dmddo= "'.$r_dmddo.'", ';
	$g_SQL = $g_SQL.' md1con= "'.$r_md1con.'" ';
	$g_SQL = $g_SQL.' WHERE idecon = "'.$r_idecon.'"';
    $result = executeQuery($pdo, $g_SQL);
    if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_idecon;
}
else
{
  $g_SQL    = "insert into conciliacion (idecon, impcon, rescon, cencon, md1con, dmdte, dmddo) values (\"$r_idecon\", \"$r_deucon\", \"$r_rescon\", \"$r_cencon\", \"$r_md1con\", \"$r_dmdte\", \"$r_dmddo\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_idecon = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' .$g_SQL.' '. mysql_error());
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