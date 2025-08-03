<?php
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

$r_tippro = urldecode($_REQUEST['v_tippro']);
$r_idepro = urldecode($_REQUEST['v_idepro']);
$r_motpro = urldecode($_REQUEST['v_motpro']);
$r_detpro = urldecode($_REQUEST['v_detpro']);
$r_autpro = urldecode($_REQUEST['v_autpro']);
$r_nompro = urldecode($_REQUEST['v_nompro']);
$r_fecpro = urldecode($_REQUEST['v_fecpro']);
$r_codreg = urldecode(trim($_REQUEST['v_codreg']));
$r_fecpro = strtotime($r_fecpro);
/*
$r_fecpro = date('Y-m-d H:i:s', $r_fecpro);
*/
$r_fecpro =($r_fecpro ? date("Ymd", $r_fecpro) : ''); 
$r_fecreg = date("Y/m/d H:i:s");

$r_tippro  = (( isUTF8($r_tippro)  )? utf8_decode($r_tippro):$r_tippro);
$r_idepro  = (( isUTF8($r_idepro)  )? utf8_decode($r_idepro):$r_idepro);
$r_motpro  = (( isUTF8($r_motpro)  )? utf8_decode($r_motpro):$r_motpro);
$r_detpro  = (( isUTF8($r_detpro)  )? utf8_decode($r_detpro):$r_detpro);
$r_autpro  = (( isUTF8($r_autpro)  )? utf8_decode($r_autpro):$r_autpro);
$r_nompro  = (( isUTF8($r_nompro)  )? utf8_decode($r_nompro):$r_nompro);

if ($r_tippro!="" and $r_idepro!="")
{
	if ($r_codreg=='')
	{
	  $g_SQL    = "insert into cautelar (tippro, idepro, fecreg, motivo, detalle, autor) values (\"$r_tippro\", \"$r_idepro\", \"$r_fecpro\", \"$r_motpro\", \"$r_detpro\", \"$r_autpro\")";
	  // echo $g_SQL;
	  $result   = executeQuery($pdo, $g_SQL);
	  $r_idejud = mysql_insert_id();
	}
	else
	{
	  $g_SQL    = "update cautelar set fecreg=\"$r_fecpro\", motivo=\"$r_motpro\", detalle=\"$r_detpro\", autor=\"$r_autpro\" where idereg=$r_codreg";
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
  	if ($r_nompro!="")
  	{
		$secuencia = sprintf('%08d',$r_idejud);
		$extension = end(explode('.',$r_nompro));
		$nomfile   = $secuencia.'.'.$extension;
		$g_SQL = "UPDATE cautelar SET";
		$g_SQL = $g_SQL.' archivo= "'.$nomfile.'" ';
		$g_SQL = $g_SQL.' WHERE idereg = "'.$r_idejud.'"';
    $result = executeQuery($pdo, $g_SQL);
    }
  }
  echo $r_idejud;
}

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