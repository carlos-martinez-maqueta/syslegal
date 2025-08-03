<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_idedeu = urldecode($_REQUEST['v_idedeu']);
$r_idecli = urldecode($_REQUEST['v_idecli']);
$r_dnideu = urldecode($_REQUEST['v_dnideu']);
$r_nomdeu = urldecode($_REQUEST['v_nomdeu']);
$r_apedeu = urldecode($_REQUEST['v_apedeu']);
$r_depdeu = urldecode($_REQUEST['v_depdeu']);
$r_prodeu = urldecode($_REQUEST['v_prodeu']);
$r_disdeu = urldecode($_REQUEST['v_disdeu']);
$r_dirdeu = urldecode($_REQUEST['v_dirdeu']);
$r_tradeu = urldecode($_REQUEST['v_tradeu']);
$r_teldeu = urldecode($_REQUEST['v_teldeu']);
$r_movdeu = urldecode($_REQUEST['v_movdeu']);
$r_maideu = urldecode($_REQUEST['v_maideu']);
$r_im1deu = urldecode($_REQUEST['v_im1deu']);
$r_im2deu = urldecode($_REQUEST['v_im2deu']);
$r_im3deu = urldecode($_REQUEST['v_im3deu']);
$r_im4deu = urldecode($_REQUEST['v_im4deu']);
$r_im5deu = urldecode($_REQUEST['v_im5deu']);
$r_mdadeu = urldecode($_REQUEST['v_codmda']);
$r_tipcal = urldecode($_REQUEST['v_tipcal']);
$r_feccre = date("Y/m/d H:i:s");

$r_idedeu = (( isUTF8($r_idedeu)  )? utf8_decode($r_idedeu):$r_idedeu);
$r_idecli = (( isUTF8($r_idecli)  )? utf8_decode($r_idecli):$r_idecli);
$r_dnideu = (( isUTF8($r_dnideu)  )? utf8_decode($r_dnideu):$r_dnideu);
$r_nomdeu = (( isUTF8($r_nomdeu)  )? utf8_decode($r_nomdeu):$r_nomdeu);
$r_apedeu = (( isUTF8($r_apedeu)  )? utf8_decode($r_apedeu):$r_apedeu);
$r_depdeu = (( isUTF8($r_depdeu)  )? utf8_decode($r_depdeu):$r_depdeu);
$r_prodeu = (( isUTF8($r_prodeu)  )? utf8_decode($r_prodeu):$r_prodeu);
$r_disdeu = (( isUTF8($r_disdeu)  )? utf8_decode($r_disdeu):$r_disdeu);
$r_dirdeu = (( isUTF8($r_dirdeu)  )? utf8_decode($r_dirdeu):$r_dirdeu);
$r_tradeu = (( isUTF8($r_tradeu)  )? utf8_decode($r_tradeu):$r_tradeu);
$r_teldeu = (( isUTF8($r_teldeu)  )? utf8_decode($r_teldeu):$r_teldeu);
$r_movdeu = (( isUTF8($r_movdeu)  )? utf8_decode($r_movdeu):$r_movdeu);
$r_maideu = (( isUTF8($r_maideu)  )? utf8_decode($r_maideu):$r_maideu);
$r_im1deu = (( isUTF8($r_im1deu)  )? utf8_decode($r_im1deu):$r_im1deu);
$r_im2deu = (( isUTF8($r_im2deu)  )? utf8_decode($r_im2deu):$r_im2deu);
$r_im3deu = (( isUTF8($r_im3deu)  )? utf8_decode($r_im3deu):$r_im3deu);
$r_im4deu = (( isUTF8($r_im4deu)  )? utf8_decode($r_im4deu):$r_im4deu);
$r_im5deu = (( isUTF8($r_im5deu)  )? utf8_decode($r_im5deu):$r_im5deu);
$r_tipcal = (( isUTF8($r_tipcal)  )? utf8_decode($r_tipcal):$r_tipcal);
$r_mdadeu = (( isUTF8($r_mdadeu)  )? utf8_decode($r_mdadeu):$r_mdadeu);

$r_idedeu  = str_replace("_","",$r_idedeu);
$r_idecli  = str_replace("_","",$r_idecli);
$r_dnideu  = str_replace("_","",$r_dnideu);
$r_nomdeu  = str_replace("_","",$r_nomdeu);
$r_apedeu  = str_replace("_","",$r_apedeu);
$r_depdeu  = str_replace("_","",$r_depdeu);
$r_prodeu  = str_replace("_","",$r_prodeu);
$r_disdeu  = str_replace("_","",$r_disdeu);
$r_dirdeu  = str_replace("_","",$r_dirdeu);
$r_tradeu  = str_replace("_","",$r_tradeu);
$r_teldeu  = str_replace("_","",$r_teldeu);
$r_movdeu  = str_replace("_","",$r_movdeu);
$r_maideu  = str_replace("_","",$r_maideu);

$r_im1deu  = str_replace("_","",$r_im1deu);
$r_im2deu  = str_replace("_","",$r_im2deu);
$r_im3deu  = str_replace("_","",$r_im3deu);
$r_im4deu  = str_replace("_","",$r_im4deu);
$r_im5deu  = str_replace("_","",$r_im5deu);

$r_im1deu  = str_replace("S/.","",$r_im1deu);
$r_im2deu  = str_replace("S/.","",$r_im2deu);
$r_im3deu  = str_replace("S/.","",$r_im3deu);
$r_im4deu  = str_replace("S/.","",$r_im4deu);
$r_im5deu  = str_replace("S/.","",$r_im5deu);

$r_im1deu  = str_replace("%","",$r_im1deu);
$r_im2deu  = str_replace("%","",$r_im2deu);
$r_im3deu  = str_replace("%","",$r_im3deu);
$r_im4deu  = str_replace("%","",$r_im4deu);
$r_im5deu  = str_replace("%","",$r_im5deu);

$r_im1deu  = str_replace(",","",$r_im1deu);
$r_im2deu  = str_replace(",","",$r_im2deu);
$r_im3deu  = str_replace(",","",$r_im3deu);
$r_im4deu  = str_replace(",","",$r_im4deu);
$r_im5deu  = str_replace(",","",$r_im5deu);

if ($r_idedeu!=0)
{
	$g_SQL = "UPDATE deudores SET";
	$g_SQL = $g_SQL.' dnideu= "'.$r_dnideu.'", ';
	$g_SQL = $g_SQL.' nomdeu= "'.$r_nomdeu.'", ';
	$g_SQL = $g_SQL.' apedeu= "'.$r_apedeu.'", ';
	$g_SQL = $g_SQL.' depdeu= "'.$r_depdeu.'", ';
	$g_SQL = $g_SQL.' prodeu= "'.$r_prodeu.'", ';
	$g_SQL = $g_SQL.' disdeu= "'.$r_disdeu.'", ';
	$g_SQL = $g_SQL.' dirdeu= "'.$r_dirdeu.'", ';
	$g_SQL = $g_SQL.' tradeu= "'.$r_tradeu.'", ';
	$g_SQL = $g_SQL.' teldeu= "'.$r_teldeu.'", ';
	$g_SQL = $g_SQL.' movdeu= "'.$r_movdeu.'", ';
	$g_SQL = $g_SQL.' maideu= "'.$r_maideu.'", ';
	$g_SQL = $g_SQL.' impdeu= "'.$r_im1deu.'", ';
	$g_SQL = $g_SQL.' pordeu= "'.$r_im2deu.'", ';
	$g_SQL = $g_SQL.' caldeu= "'.$r_im3deu.'", ';
	$g_SQL = $g_SQL.' valdeu= "'.$r_im4deu.'", ';
	$g_SQL = $g_SQL.' totdeu= "'.$r_im5deu.'", ';
	$g_SQL = $g_SQL.' mdadeu= "'.$r_mdadeu.'", ';
	$g_SQL = $g_SQL.' tipcal= "'.$r_tipcal.'"  ';
	$g_SQL = $g_SQL.' WHERE idecli = "'.$r_idecli.'" and idedeu = "'.$r_idedeu.'"';
	
  $result = executeQuery($pdo, $g_SQL);
  if (!$result) {
       die('Invalid query: ' . mysql_error());
  }
  else
       echo $r_idedeu;
}
else
{
  $g_SQL    = "insert into deudores (idecli, dnideu, nomdeu, apedeu, depdeu, prodeu, disdeu, dirdeu, tradeu, teldeu, movdeu, maideu, impdeu, pordeu, caldeu, valdeu, totdeu, tipcal, mdadeu, feccre) values (\"$r_idecli\", \"$r_dnideu\", \"$r_nomdeu\", \"$r_apedeu\", \"$r_depdeu\", \"$r_prodeu\", \"$r_disdeu\", \"$r_dirdeu\", \"$r_tradeu\", \"$r_teldeu\", \"$r_movdeu\", \"$r_maideu\", \"$r_im1deu\", \"$r_im2deu\", \"$r_im3deu\", \"$r_im4deu\", \"$r_im5deu\", \"$r_tipcal\", \"$r_mdadeu\", \"$r_feccre\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_idedeu = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
    echo $r_idedeu;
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