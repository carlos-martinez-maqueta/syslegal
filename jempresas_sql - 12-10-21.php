<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_ideemp = urldecode($_REQUEST['v_ideemp']);
$r_idecli = urldecode($_REQUEST['v_idecli']);
$r_rucemp = urldecode($_REQUEST['v_rucemp']);
$r_nomemp = urldecode($_REQUEST['v_nomemp']);
$r_genemp = urldecode($_REQUEST['v_genemp']);
$r_depemp = urldecode($_REQUEST['v_depemp']);
$r_proemp = urldecode($_REQUEST['v_proemp']);
$r_disemp = urldecode($_REQUEST['v_disemp']);
$r_diremp = urldecode($_REQUEST['v_diremp']);
$r_telemp = urldecode($_REQUEST['v_telemp']);
$r_im1emp = urldecode($_REQUEST['v_im1emp']);
$r_im2emp = urldecode($_REQUEST['v_im2emp']);
$r_im3emp = urldecode($_REQUEST['v_im3emp']);
$r_im4emp = urldecode($_REQUEST['v_im4emp']);
$r_im5emp = urldecode($_REQUEST['v_im5emp']);
$r_tipcal = urldecode($_REQUEST['v_tipcal']);
$r_mdaemp = urldecode($_REQUEST['v_codmda']);
$r_feccre = date("Y/m/d H:i:s");

$r_ideemp = (( isUTF8($r_ideemp)  )? utf8_decode($r_ideemp):$r_ideemp);
$r_idecli = (( isUTF8($r_idecli)  )? utf8_decode($r_idecli):$r_idecli);
$r_rucemp = (( isUTF8($r_rucemp)  )? utf8_decode($r_rucemp):$r_rucemp);
$r_nomemp = (( isUTF8($r_nomemp)  )? utf8_decode($r_nomemp):$r_nomemp);
$r_genemp = (( isUTF8($r_genemp)  )? utf8_decode($r_genemp):$r_genemp);
$r_depemp = (( isUTF8($r_depemp)  )? utf8_decode($r_depemp):$r_depemp);
$r_proemp = (( isUTF8($r_proemp)  )? utf8_decode($r_proemp):$r_proemp);
$r_disemp = (( isUTF8($r_disemp)  )? utf8_decode($r_disemp):$r_disemp);
$r_diremp = (( isUTF8($r_diremp)  )? utf8_decode($r_diremp):$r_diremp);
$r_telemp = (( isUTF8($r_telemp)  )? utf8_decode($r_telemp):$r_telemp);
$r_im1emp = (( isUTF8($r_im1emp)  )? utf8_decode($r_im1emp):$r_im1emp);
$r_im2emp = (( isUTF8($r_im2emp)  )? utf8_decode($r_im2emp):$r_im2emp);
$r_im3emp = (( isUTF8($r_im3emp)  )? utf8_decode($r_im3emp):$r_im3emp);
$r_im4emp = (( isUTF8($r_im4emp)  )? utf8_decode($r_im4emp):$r_im4emp);
$r_im5emp = (( isUTF8($r_im5emp)  )? utf8_decode($r_im5emp):$r_im5emp);
$r_tipcal = (( isUTF8($r_tipcal)  )? utf8_decode($r_tipcal):$r_tipcal);

$r_ideemp  = str_replace("_","",$r_ideemp);
$r_idecli  = str_replace("_","",$r_idecli);
$r_rucemp  = str_replace("_","",$r_rucemp);
$r_nomemp  = str_replace("_","",$r_nomemp);
$r_genemp  = str_replace("_","",$r_genemp);
$r_depemp  = str_replace("_","",$r_depemp);
$r_proemp  = str_replace("_","",$r_proemp);
$r_disemp  = str_replace("_","",$r_disemp);
$r_diremp  = str_replace("_","",$r_diremp);
$r_telemp  = str_replace("_","",$r_telemp);

$r_im1emp  = str_replace("_","",$r_im1emp);
$r_im2emp  = str_replace("_","",$r_im2emp);
$r_im3emp  = str_replace("_","",$r_im3emp);
$r_im4emp  = str_replace("_","",$r_im4emp);
$r_im5emp  = str_replace("_","",$r_im5emp);

$r_im1emp  = str_replace("S/.","",$r_im1emp);
$r_im2emp  = str_replace("S/.","",$r_im2emp);
$r_im3emp  = str_replace("S/.","",$r_im3emp);
$r_im4emp  = str_replace("S/.","",$r_im4emp);
$r_im5emp  = str_replace("S/.","",$r_im5emp);

$r_im1emp  = str_replace("%","",$r_im1emp);
$r_im2emp  = str_replace("%","",$r_im2emp);
$r_im3emp  = str_replace("%","",$r_im3emp);
$r_im4emp  = str_replace("%","",$r_im4emp);
$r_im5emp  = str_replace("%","",$r_im5emp);

$r_im1emp  = str_replace(",","",$r_im1emp);
$r_im2emp  = str_replace(",","",$r_im2emp);
$r_im3emp  = str_replace(",","",$r_im3emp);
$r_im4emp  = str_replace(",","",$r_im4emp);
$r_im5emp  = str_replace(",","",$r_im5emp);

if ($r_ideemp!=0)
{
	$g_SQL = "UPDATE jempresas SET";
	$g_SQL = $g_SQL.' rucemp= "'.$r_rucemp.'", ';
	$g_SQL = $g_SQL.' nomemp= "'.$r_nomemp.'", ';
	$g_SQL = $g_SQL.' genemp= "'.$r_genemp.'", ';
	$g_SQL = $g_SQL.' depemp= "'.$r_depemp.'", ';
	$g_SQL = $g_SQL.' proemp= "'.$r_proemp.'", ';
	$g_SQL = $g_SQL.' disemp= "'.$r_disemp.'", ';
	$g_SQL = $g_SQL.' diremp= "'.$r_diremp.'", ';
	$g_SQL = $g_SQL.' telemp= "'.$r_telemp.'", ';
	$g_SQL = $g_SQL.' impemp= "'.$r_im1emp.'", ';
	$g_SQL = $g_SQL.' poremp= "'.$r_im2emp.'", ';
	$g_SQL = $g_SQL.' calemp= "'.$r_im3emp.'", ';
	$g_SQL = $g_SQL.' valemp= "'.$r_im4emp.'", ';
	$g_SQL = $g_SQL.' totemp= "'.$r_im5emp.'", ';
	$g_SQL = $g_SQL.' mdaemp= "'.$r_mdaemp.'", ';
	$g_SQL = $g_SQL.' tipcal= "'.$r_tipcal.'"  ';
	$g_SQL = $g_SQL.' WHERE idecli = "'.$r_idecli.'" and ideemp = "'.$r_ideemp.'"';
	
  $result = executeQuery($pdo, $g_SQL);
  if (!$result) {
       die('Invalid query: ' . mysql_error());
  }
  else
       echo $r_ideemp;
}
else
{
  $g_SQL    = "insert into jempresas (idecli, rucemp, nomemp, genemp, depemp, proemp, disemp, diremp, telemp, impemp, poremp, calemp, valemp, totemp, tipcal, mdaemp, feccre) values (\"$r_idecli\", \"$r_rucemp\", \"$r_nomemp\", \"$r_genemp\", \"$r_depemp\", \"$r_proemp\", \"$r_disemp\", \"$r_diremp\", \"$r_telemp\", \"$r_im1emp\", \"$r_im2emp\", \"$r_im3emp\", \"$r_im4emp\", \"$r_im5emp\", \"$r_tipcal\", \"$r_mdaemp\", \"$r_feccre\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_ideemp = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
    echo $r_ideemp;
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