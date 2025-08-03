<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_idecon = urldecode($_REQUEST['v_idecon']);
$r_itmdeu = urldecode($_REQUEST['v_itmdeu']);
$r_idedeu = urldecode($_REQUEST['v_idedeu']);
$r_idecli = urldecode($_REQUEST['v_idecli']);
$r_inicon = urldecode($_REQUEST['v_inicon']);
$r_fincon = urldecode($_REQUEST['v_fincon']);
$r_deucon = urldecode($_REQUEST['v_deucon']);
$r_rescon = urldecode($_REQUEST['v_rescon']);
$r_cencon = urldecode($_REQUEST['v_cencon']);
$r_totcon = urldecode($_REQUEST['v_totcon']);
$r_cuocon = urldecode($_REQUEST['v_cuocon']);
$r_f01con = urldecode($_REQUEST['v_f01con']);
$r_i01con = urldecode($_REQUEST['v_i01con']);
$r_f02con = urldecode($_REQUEST['v_f02con']);
$r_i02con = urldecode($_REQUEST['v_i02con']);
$r_f03con = urldecode($_REQUEST['v_f03con']);
$r_i03con = urldecode($_REQUEST['v_i03con']);
$r_f04con = urldecode($_REQUEST['v_f04con']);
$r_i04con = urldecode($_REQUEST['v_i04con']);
$r_f05con = urldecode($_REQUEST['v_f05con']);
$r_i05con = urldecode($_REQUEST['v_i05con']);
$r_md1con = urldecode($_REQUEST['v_codmd1']);
$r_md2con = urldecode($_REQUEST['v_codmd2']);
$r_estcon = urldecode($_REQUEST['v_estcon']);

$r_idecon  = (( isUTF8($r_idecon)  )? utf8_decode($r_idecon):$r_idecon);
$r_itmdeu  = (( isUTF8($r_itmdeu)  )? utf8_decode($r_itmdeu):$r_itmdeu);
$r_idedeu  = (( isUTF8($r_idedeu)  )? utf8_decode($r_idedeu):$r_idedeu);
$r_idecli  = (( isUTF8($r_idecli)  )? utf8_decode($r_idecli):$r_idecli);
$r_inicon  = (( isUTF8($r_inicon)  )? utf8_decode($r_inicon):$r_inicon);
$r_fincon  = (( isUTF8($r_fincon)  )? utf8_decode($r_fincon):$r_fincon);
$r_deucon  = (( isUTF8($r_deucon)  )? utf8_decode($r_deucon):$r_deucon);
$r_cencon  = (( isUTF8($r_cencon)  )? utf8_decode($r_cencon):$r_cencon);
$r_rescon  = (( isUTF8($r_rescon)  )? utf8_decode($r_rescon):$r_rescon);
$r_totcon  = (( isUTF8($r_totcon)  )? utf8_decode($r_totcon):$r_totcon);
$r_cuocon  = (( isUTF8($r_cuocon)  )? utf8_decode($r_cuocon):$r_cuocon);
$r_f01con  = (( isUTF8($r_f01con)  )? utf8_decode($r_f01con):$r_f01con);
$r_f02con  = (( isUTF8($r_f02con)  )? utf8_decode($r_f02con):$r_f02con);
$r_f03con  = (( isUTF8($r_f03con)  )? utf8_decode($r_f03con):$r_f03con);
$r_f04con  = (( isUTF8($r_f04con)  )? utf8_decode($r_f04con):$r_f04con);
$r_f05con  = (( isUTF8($r_f05con)  )? utf8_decode($r_f05con):$r_f05con);

$r_inicon  = strtotime($r_inicon);
$r_fincon  = strtotime($r_fincon);

$r_f01con  = strtotime($r_f01con);
$r_f02con  = strtotime($r_f02con);
$r_f03con  = strtotime($r_f03con);
$r_f04con  = strtotime($r_f04con);
$r_f05con  = strtotime($r_f05con);

$r_inicon=($r_inicon ? date("Ymd", $r_inicon) : ''); 
$r_fincon=($r_fincon ? date("Ymd", $r_fincon) : ''); 

$r_f01con=($r_f01con ? date("Ymd", $r_f01con) : ''); 
$r_f02con=($r_f02con ? date("Ymd", $r_f02con) : ''); 
$r_f03con=($r_f03con ? date("Ymd", $r_f03con) : ''); 
$r_f04con=($r_f04con ? date("Ymd", $r_f04con) : ''); 
$r_f05con=($r_f05con ? date("Ymd", $r_f05con) : ''); 


/*
$r_inicon = date('Y-m-d H:i:s', $r_inicon);
$r_fincon = date('Y-m-d H:i:s', $r_fincon);

$r_f01con = date('Y-m-d H:i:s', $r_f01con);
$r_f02con = date('Y-m-d H:i:s', $r_f02con);
$r_f03con = date('Y-m-d H:i:s', $r_f03con);
$r_f04con = date('Y-m-d H:i:s', $r_f04con);
$r_f05con = date('Y-m-d H:i:s', $r_f05con);
$r_f06con = date('Y-m-d H:i:s', $r_f06con);
$r_f07con = date('Y-m-d H:i:s', $r_f07con);
$r_f08con = date('Y-m-d H:i:s', $r_f08con);
$r_f09con = date('Y-m-d H:i:s', $r_f09con);
$r_f10con = date('Y-m-d H:i:s', $r_f10con);
$r_f11con = date('Y-m-d H:i:s', $r_f11con);
$r_f12con = date('Y-m-d H:i:s', $r_f12con);
$r_f13con = date('Y-m-d H:i:s', $r_f13con);
$r_f14con = date('Y-m-d H:i:s', $r_f14con);
$r_f15con = date('Y-m-d H:i:s', $r_f15con);
$r_f16con = date('Y-m-d H:i:s', $r_f16con);
$r_f17con = date('Y-m-d H:i:s', $r_f17con);
$r_f18con = date('Y-m-d H:i:s', $r_f18con);
$r_f19con = date('Y-m-d H:i:s', $r_f19con);
$r_f20con = date('Y-m-d H:i:s', $r_f20con);
*/
$r_deucon  = str_replace("_","",$r_deucon);
$r_totcon  = str_replace("_","",$r_totcon);
$r_i01con  = str_replace("_","",$r_i01con);
$r_i02con  = str_replace("_","",$r_i02con);
$r_i03con  = str_replace("_","",$r_i03con);
$r_i04con  = str_replace("_","",$r_i04con);
$r_i05con  = str_replace("_","",$r_i05con);

$r_deucon  = str_replace("S/.","",$r_deucon);
$r_totcon  = str_replace("S/.","",$r_totcon);
$r_i01con  = str_replace("S/.","",$r_i01con);
$r_i02con  = str_replace("S/.","",$r_i02con);
$r_i03con  = str_replace("S/.","",$r_i03con);
$r_i04con  = str_replace("S/.","",$r_i04con);
$r_i05con  = str_replace("S/.","",$r_i05con);

$r_deucon  = str_replace(",","",$r_deucon);
$r_totcon  = str_replace(",","",$r_totcon);
$r_i01con  = str_replace(",","",$r_i01con);
$r_i02con  = str_replace(",","",$r_i02con);
$r_i03con  = str_replace(",","",$r_i03con);
$r_i04con  = str_replace(",","",$r_i04con);
$r_i05con  = str_replace(",","",$r_i05con);

if ($r_idecon!="")
{
	$g_SQL = "UPDATE jconciliacion SET";
	$g_SQL = $g_SQL.' estcon= "'.$r_estcon.'", ';
	$g_SQL = $g_SQL.' tipcon= "'.$r_itmdeu.'", ';
	$g_SQL = $g_SQL.' deucon= "'.$r_idedeu.'", ';
	$g_SQL = $g_SQL.' clicon= "'.$r_idecli.'", ';
	$g_SQL = $g_SQL.' inicon= "'.$r_inicon.'", ';
	$g_SQL = $g_SQL.' fincon= "'.$r_fincon.'", ';
	$g_SQL = $g_SQL.' impcon= "'.$r_deucon.'", ';
	$g_SQL = $g_SQL.' rescon= "'.$r_rescon.'", ';
	$g_SQL = $g_SQL.' cencon= "'.$r_cencon.'", ';
	$g_SQL = $g_SQL.' totcon= "'.$r_totcon.'", ';
	$g_SQL = $g_SQL.' cuocon= "'.$r_cuocon.'", ';
	$g_SQL = $g_SQL.' f01con= "'.$r_f01con.'", ';
	$g_SQL = $g_SQL.' i01con= "'.$r_i01con.'", ';
	$g_SQL = $g_SQL.' f02con= "'.$r_f02con.'", ';
	$g_SQL = $g_SQL.' i02con= "'.$r_i02con.'", ';
	$g_SQL = $g_SQL.' f03con= "'.$r_f03con.'", ';
	$g_SQL = $g_SQL.' i03con= "'.$r_i03con.'", ';
	$g_SQL = $g_SQL.' f04con= "'.$r_f04con.'", ';
	$g_SQL = $g_SQL.' i04con= "'.$r_i04con.'", ';
	$g_SQL = $g_SQL.' f05con= "'.$r_f05con.'", ';
	$g_SQL = $g_SQL.' i05con= "'.$r_i05con.'", ';
	$g_SQL = $g_SQL.' md1con= "'.$r_md1con.'", ';
	$g_SQL = $g_SQL.' md2con= "'.$r_md2con.'"  ';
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
  $g_SQL    = "insert into jconciliacion (tipcon, deucon, clicon, inicon, fincon, impcon, rescon, cencon, totcon, cuocon, f01con, i01con, f02con, i02con, f03con, i03con, f04con, i04con, f05con, i05con, md1con, md2con, estcon) values (\"$r_itmdeu\", \"$r_idedeu\", \"$r_idecli\", \"$r_inicon\", \"$r_fincon\", \"$r_deucon\", \"$r_rescon\", \"$r_cencon\", \"$r_totcon\", \"$r_cuocon\", \"$r_f01con\", \"$r_i01con\", \"$r_f02con\", \"$r_i02con\", \"$r_f03con\", \"$r_i03con\", \"$r_f04con\", \"$r_i04con\", \"$r_f05con\", \"$r_i05con\", \"$r_md1con\", \"$r_md2con\", \"$r_estcon\")";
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