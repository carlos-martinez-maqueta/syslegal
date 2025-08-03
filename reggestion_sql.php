<?php
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");


$r_tippro = $_REQUEST['v_tippro'];
$r_idepro = $_REQUEST['v_idepro'];
$r_gesres = $_REQUEST['v_gesres'];
$r_gesfut = $_REQUEST['v_gesfut'];
$r_autpro = $_REQUEST['v_autpro'];
$r_fecpro = $_REQUEST['v_fecpro'];
$r_codreg = trim($_REQUEST['v_codreg']);
$r_fecpro = strtotime($r_fecpro);
$r_fecpro = ($r_fecpro ? date("Ymd", $r_fecpro) : ''); 
/*
$r_fecpro = date('Y-m-d H:i:s', $r_fecpro);
*/

$r_tippro = urldecode($_REQUEST['v_tippro']);
$r_idepro = urldecode($_REQUEST['v_idepro']);
$r_gesres = urldecode($_REQUEST['v_gesres']);
$r_gesfut = urldecode($_REQUEST['v_gesfut']);
$r_autpro = urldecode($_REQUEST['v_autpro']);

$r_fecreg = date("Y/m/d H:i:s");

$r_tippro  = (( isUTF8($r_tippro)  )? utf8_decode($r_tippro):$r_tippro);
$r_idepro  = (( isUTF8($r_idepro)  )? utf8_decode($r_idepro):$r_idepro);
$r_gesres  = (( isUTF8($r_gesres)  )? utf8_decode($r_gesres):$r_gesres);
$r_gesfut  = (( isUTF8($r_gesfut)  )? utf8_decode($r_gesfut):$r_gesfut);
$r_autpro  = (( isUTF8($r_autpro)  )? utf8_decode($r_autpro):$r_autpro);

if ($r_tippro!="" and $r_idepro!="")
{
	if ($r_codreg=='')
	{
	  $g_SQL    = "insert into gestion (tippro, idepro, fecreg, gesres, gesfut, autor) values (\"$r_tippro\", \"$r_idepro\", \"$r_fecpro\", \"$r_gesres\", \"$r_gesfut\", \"$r_autpro\")";
	  // echo $g_SQL;
	  $result   = executeQuery($pdo, $g_SQL);
	  $r_idejud = mysql_insert_id();
	}
	else
	{
	  $g_SQL    = "update gestion set fecreg=\"$r_fecpro\", gesres=\"$r_gesres\", gesfut=\"$r_gesfut\", autor=\"$r_autpro\" where ideges=$r_codreg";
	  // echo $g_SQL;
	  $result   = executeQuery($pdo, $g_SQL);
	  $r_idejud = $r_codreg;
	}
  if (!$result) 
  {
       die('Invalid query: ' . mysql_error());
  }
  else
  {
    echo $r_idejud;
  }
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