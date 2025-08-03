<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_idejud = urldecode($_REQUEST['v_idejud']);
$r_idepro = urldecode($_REQUEST['v_idepro']);
$r_tipjud = urldecode($_REQUEST['v_tipjud']);
$r_deujud = urldecode($_REQUEST['v_deujud']);
$r_clijud = urldecode($_REQUEST['v_clijud']);
$r_tippro = urldecode($_REQUEST['v_tippro']);
$r_asupro = urldecode($_REQUEST['v_asupro']);
$r_exppro = urldecode($_REQUEST['v_exppro']);
$r_anopro = urldecode($_REQUEST['v_anopro']);
$r_juzpro = urldecode($_REQUEST['v_juzpro']);
$r_dispro = urldecode($_REQUEST['v_dispro']);
$r_esppro = urldecode($_REQUEST['v_esppro']);
$r_de1pro = urldecode($_REQUEST['v_de1pro']);
$r_de2pro = urldecode($_REQUEST['v_de2pro']);
$r_de3pro = urldecode($_REQUEST['v_de3pro']);
$r_de4pro = urldecode($_REQUEST['v_de4pro']);
$r_de5pro = urldecode($_REQUEST['v_de5pro']);
$r_deupro = urldecode($_REQUEST['v_deupro']);
$r_dempro = urldecode($_REQUEST['v_dempro']);
$r_salpro = urldecode($_REQUEST['v_salpro']);
$r_ex1pro = urldecode($_REQUEST['v_ex1pro']);
$r_an1pro = urldecode($_REQUEST['v_an1pro']);
$r_ex2pro = urldecode($_REQUEST['v_ex2pro']);
$r_an2pro = urldecode($_REQUEST['v_an2pro']);
$r_monpro = urldecode($_REQUEST['v_monpro']);
$r_respro = urldecode($_REQUEST['v_respro']);
$r_mdapro = urldecode($_REQUEST['v_codmda']);
$r_fecreg = date("Y/m/d H:i:s");

$r_idepro  = (( isUTF8($r_idepro)  )? utf8_decode($r_idepro):$r_idepro);
$r_tipjud  = (( isUTF8($r_tipjud)  )? utf8_decode($r_tipjud):$r_tipjud);
$r_deujud  = (( isUTF8($r_deujud)  )? utf8_decode($r_deujud):$r_deujud);
$r_clijud  = (( isUTF8($r_clijud)  )? utf8_decode($r_clijud):$r_clijud);
$r_tippro  = (( isUTF8($r_tippro)  )? utf8_decode($r_tippro):$r_tippro);
$r_asupro  = (( isUTF8($r_asupro)  )? utf8_decode($r_asupro):$r_asupro);
$r_exppro  = (( isUTF8($r_exppro)  )? utf8_decode($r_exppro):$r_exppro);
$r_anopro  = (( isUTF8($r_anopro)  )? utf8_decode($r_anopro):$r_anopro);
$r_juzpro  = (( isUTF8($r_juzpro)  )? utf8_decode($r_juzpro):$r_juzpro);
$r_dispro  = (( isUTF8($r_dispro)  )? utf8_decode($r_dispro):$r_dispro);
$r_esppro  = (( isUTF8($r_esppro)  )? utf8_decode($r_esppro):$r_esppro);
$r_de1pro  = (( isUTF8($r_de1pro)  )? utf8_decode($r_de1pro):$r_de1pro);
$r_de2pro  = (( isUTF8($r_de2pro)  )? utf8_decode($r_de2pro):$r_de2pro);
$r_de3pro  = (( isUTF8($r_de3pro)  )? utf8_decode($r_de3pro):$r_de3pro);
$r_de4pro  = (( isUTF8($r_de4pro)  )? utf8_decode($r_de4pro):$r_de4pro);
$r_de5pro  = (( isUTF8($r_de5pro)  )? utf8_decode($r_de5pro):$r_de5pro);
$r_deupro  = (( isUTF8($r_deupro)  )? utf8_decode($r_deupro):$r_deupro);
$r_dempro  = (( isUTF8($r_dempro)  )? utf8_decode($r_dempro):$r_dempro);
$r_salpro  = (( isUTF8($r_salpro)  )? utf8_decode($r_salpro):$r_salpro);
$r_ex1pro  = (( isUTF8($r_ex1pro)  )? utf8_decode($r_ex1pro):$r_ex1pro);
$r_an1pro  = (( isUTF8($r_an1pro)  )? utf8_decode($r_an1pro):$r_an1pro);
$r_ex2pro  = (( isUTF8($r_ex2pro)  )? utf8_decode($r_ex2pro):$r_ex2pro);
$r_an2pro  = (( isUTF8($r_an2pro)  )? utf8_decode($r_an2pro):$r_an2pro);
$r_monpro  = (( isUTF8($r_monpro)  )? utf8_decode($r_monpro):$r_monpro);
$r_respro  = (( isUTF8($r_respro)  )? utf8_decode($r_respro):$r_respro);


$r_idepro  = str_replace("_","",$r_idepro);
$r_tipjud  = str_replace("_","",$r_tipjud);
$r_deujud  = str_replace("_","",$r_deujud);
$r_clijud  = str_replace("_","",$r_clijud);
$r_tippro  = str_replace("_","",$r_tippro);
$r_asupro  = str_replace("_","",$r_asupro);
$r_exppro  = str_replace("_","",$r_exppro);
$r_anopro  = str_replace("_","",$r_anopro);
$r_juzpro  = str_replace("_","",$r_juzpro);
$r_dispro  = str_replace("_","",$r_dispro);
$r_esppro  = str_replace("_","",$r_esppro);
$r_de1pro  = str_replace("_","",$r_de1pro);
$r_de2pro  = str_replace("_","",$r_de2pro);
$r_de3pro  = str_replace("_","",$r_de3pro);
$r_de4pro  = str_replace("_","",$r_de4pro);
$r_de5pro  = str_replace("_","",$r_de5pro);
$r_deupro  = str_replace("_","",$r_deupro);
$r_dempro  = str_replace("_","",$r_dempro);
$r_salpro  = str_replace("_","",$r_salpro);
$r_ex1pro  = str_replace("_","",$r_ex1pro);
$r_an1pro  = str_replace("_","",$r_an1pro);
$r_ex2pro  = str_replace("_","",$r_ex2pro);
$r_an2pro  = str_replace("_","",$r_an2pro);
$r_monpro  = str_replace("_","",$r_monpro);
$r_respro  = str_replace("_","",$r_respro);

$r_monpro  = str_replace("_","",$r_monpro);
$r_monpro  = str_replace("S/.","",$r_monpro);
$r_monpro  = str_replace(",","",$r_monpro);

if ($r_idepro!=0)
{
	$g_SQL = "UPDATE jproceso SET";
	$g_SQL = $g_SQL.' tipcon= "'.$r_tipjud.'", ';
	$g_SQL = $g_SQL.' deucon= "'.$r_deujud.'", ';
	$g_SQL = $g_SQL.' clicon= "'.$r_clijud.'", ';
	$g_SQL = $g_SQL.' idejud= "'.$r_idejud.'", ';
	$g_SQL = $g_SQL.' tippro= "'.$r_tippro.'", ';
	$g_SQL = $g_SQL.' asupro= "'.$r_asupro.'", ';
	$g_SQL = $g_SQL.' exppro= "'.$r_exppro.'", ';
	$g_SQL = $g_SQL.' anopro= "'.$r_anopro.'", ';
	$g_SQL = $g_SQL.' juzpro= "'.$r_juzpro.'", ';
	$g_SQL = $g_SQL.' dispro= "'.$r_dispro.'", ';
	$g_SQL = $g_SQL.' esppro= "'.$r_esppro.'", ';
	$g_SQL = $g_SQL.' de1pro= "'.$r_de1pro.'", ';
	$g_SQL = $g_SQL.' de2pro= "'.$r_de2pro.'", ';
	$g_SQL = $g_SQL.' de3pro= "'.$r_de3pro.'", ';
	$g_SQL = $g_SQL.' de4pro= "'.$r_de4pro.'", ';
	$g_SQL = $g_SQL.' de5pro= "'.$r_de5pro.'", ';
	$g_SQL = $g_SQL.' deupro= "'.$r_deupro.'", ';
	$g_SQL = $g_SQL.' dempro= "'.$r_dempro.'", ';
	$g_SQL = $g_SQL.' salpro= "'.$r_salpro.'", ';
	$g_SQL = $g_SQL.' ex1pro= "'.$r_ex1pro.'", ';
	$g_SQL = $g_SQL.' an1pro= "'.$r_an1pro.'", ';
	$g_SQL = $g_SQL.' ex2pro= "'.$r_ex2pro.'", ';
	$g_SQL = $g_SQL.' an2pro= "'.$r_an2pro.'", ';
	$g_SQL = $g_SQL.' monpro= "'.$r_monpro.'", ';
	$g_SQL = $g_SQL.' mdapro= "'.$r_mdapro.'", ';
	$g_SQL = $g_SQL.' respro= "'.$r_respro.'"  ';
	$g_SQL = $g_SQL.' WHERE idepro = "'.$r_idepro.'"';
	$g_SQL;
    $result = executeQuery($pdo, $g_SQL);
    if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_idepro;
}
else
{
  $g_SQL    = "insert into jproceso (tipcon, deucon, clicon, tippro, asupro, exppro, anopro, juzpro, dispro, esppro, de1pro, de2pro, de3pro, de4pro, de5pro, deupro, dempro, salpro, ex1pro, an1pro, ex2pro, an2pro, monpro, respro, mdapro, idejud, fecreg) values (\"$r_tipjud\", \"$r_deujud\", \"$r_clijud\", \"$r_tippro\", \"$r_asupro\", \"$r_exppro\", \"$r_anopro\", \"$r_juzpro\", \"$r_dispro\", \"$r_esppro\", \"$r_de1pro\", \"$r_de2pro\", \"$r_de3pro\", \"$r_de4pro\", \"$r_de5pro\", \"$r_deupro\", \"$r_dempro\", \"$r_salpro\", \"$r_ex1pro\", \"$r_an1pro\", \"$r_ex2pro\", \"$r_an2pro\", \"$r_monpro\", \"$r_respro\", \"$r_mdapro\", \"$r_idejud\", \"$r_fecreg\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_idepro = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
    echo $r_idepro;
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