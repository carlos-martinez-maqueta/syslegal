<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_codtip = urldecode($_REQUEST['v_codtip']);
$r_destip = urldecode($_REQUEST['v_destip']);

$r_codtip  = (( isUTF8($r_codtip)  )? utf8_decode($r_codtip):$r_codtip);
$r_destip  = (( isUTF8($r_destip)  )? utf8_decode($r_destip):$r_destip);

$r_codtip  = str_replace("_","",$r_codtip);
$r_destip  = str_replace("_","",$r_destip);


if ($r_codtip!=0)
{
	$g_SQL = "UPDATE tipos SET";
	$g_SQL = $g_SQL.' destip= "'.$r_destip.'"  ';
	$g_SQL = $g_SQL.' WHERE codtip = "'.$r_codtip.'"';
	// echo $g_SQL;
    $result = executeQuery($pdo, $g_SQL);
    if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_codtip;
}
else
{
  $g_SQL    = "insert into tipos (destip) values (\"$r_destip\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_codtip = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
    echo $r_codtip;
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