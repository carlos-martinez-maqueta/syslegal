<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_codrep = urldecode($_REQUEST['v_codrep']);
$r_codcli = urldecode($_REQUEST['v_codcli']);
$r_nomrep = urldecode($_REQUEST['v_nomrep']);
$r_aperep = urldecode($_REQUEST['v_aperep']);
$r_tiprep = urldecode($_REQUEST['v_tiprep']);
$r_docrep = urldecode($_REQUEST['v_docrep']);
$r_telrep = urldecode($_REQUEST['v_telrep']);
$r_movrep = urldecode($_REQUEST['v_movrep']);
$r_anerep = urldecode($_REQUEST['v_anerep']);
$r_mairep = urldecode($_REQUEST['v_mairep']);

$r_codcli  = (( isUTF8($r_codcli)  )? utf8_decode($r_codcli):$r_codcli);
$r_codrep  = (( isUTF8($r_codrep)  )? utf8_decode($r_codrep):$r_codrep);
$r_nomrep  = (( isUTF8($r_nomrep)  )? utf8_decode($r_nomrep):$r_nomrep);
$r_aperep  = (( isUTF8($r_aperep)  )? utf8_decode($r_aperep):$r_aperep);
$r_tiprep  = (( isUTF8($r_tiprep)  )? utf8_decode($r_tiprep):$r_tiprep);
$r_docrep  = (( isUTF8($r_docrep)  )? utf8_decode($r_docrep):$r_docrep);
$r_telrep  = (( isUTF8($r_telrep)  )? utf8_decode($r_telrep):$r_telrep);
$r_anerep  = (( isUTF8($r_anerep)  )? utf8_decode($r_anerep):$r_anerep);
$r_mairep  = (( isUTF8($r_mairep)  )? utf8_decode($r_mairep):$r_mairep);
$r_movrep  = (( isUTF8($r_movrep)  )? utf8_decode($r_movrep):$r_movrep);

if ($r_codrep!=0)
{
	$g_SQL = "UPDATE jrepresenta SET";
	$g_SQL = $g_SQL.' nomrep= "'.$r_nomrep.'", ';
	$g_SQL = $g_SQL.' aperep= "'.$r_aperep.'", ';
	$g_SQL = $g_SQL.' tiprep= "'.$r_tiprep.'", ';
	$g_SQL = $g_SQL.' docrep= "'.$r_docrep.'", ';
	$g_SQL = $g_SQL.' telrep= "'.$r_telrep.'", ';
	$g_SQL = $g_SQL.' movrep= "'.$r_movrep.'", ';
	$g_SQL = $g_SQL.' anerep= "'.$r_anerep.'", ';
	$g_SQL = $g_SQL.' mairep= "'.$r_mairep.'"  ';
	$g_SQL = $g_SQL.' WHERE iderep = "'.$r_codrep.'"';
	// echo $g_SQL;
    $result = executeQuery($pdo, $g_SQL);
    if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_codrep;
}
else
{
  $g_SQL    = "insert into jrepresenta (idecli, nomrep, aperep, tiprep, docrep, telrep, anerep, mairep, movrep) values (\"$r_codcli\", \"$r_nomrep\", \"$r_aperep\", \"$r_tiprep\", \"$r_docrep\", \"$r_telrep\", \"$r_anerep\", \"$r_mairep\", \"$r_movrep\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_iderep = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
    echo $r_iderep;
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