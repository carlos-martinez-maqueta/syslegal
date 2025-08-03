<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_usucod = urldecode($_REQUEST['v_usucod']);
$r_usunom = urldecode($_REQUEST['v_usunom']);
$r_usudes = urldecode($_REQUEST['v_usudes']);
$r_usupwd = urldecode($_REQUEST['v_usupwd']);
$r_usumai = urldecode($_REQUEST['v_usumai']);
$r_usucli = urldecode($_REQUEST['v_usucli']);
$r_usuper = urldecode($_REQUEST['v_usuper']);
$r_delper = urldecode($_REQUEST['v_delper']);
$r_fisper = urldecode($_REQUEST['v_fisper']);
$r_usutip = urldecode($_REQUEST['v_usutip']);
$r_usuest = urldecode($_REQUEST['v_usuest']);

$r_usucod  = (( isUTF8($r_usucod)  )? utf8_decode($r_usucod):$r_usucod);
$r_usunom  = (( isUTF8($r_usunom)  )? utf8_decode($r_usunom):$r_usunom);
$r_usudes  = (( isUTF8($r_usudes)  )? utf8_decode($r_usudes):$r_usudes);
$r_usupwd  = (( isUTF8($r_usupwd)  )? utf8_decode($r_usupwd):$r_usupwd);
$r_usumai  = (( isUTF8($r_usumai)  )? utf8_decode($r_usumai):$r_usumai);
$r_usucli  = (( isUTF8($r_usucli)  )? utf8_decode($r_usucli):$r_usucli);
$r_usuper  = (( isUTF8($r_usuper)  )? utf8_decode($r_usuper):$r_usuper);
$r_delper  = (( isUTF8($r_delper)  )? utf8_decode($r_delper):$r_delper);
$r_fisper  = (( isUTF8($r_fisper)  )? utf8_decode($r_fisper):$r_fisper);


if ($r_usucod!=0)
{
	$sql    = "SELECT * FROM usuarios where Usu_Nom='$r_usunom' and Usu_Cod<>$r_usucod";
	$result = executeQuery($pdo, $sql);
	if (!$result) {
		die('Invalid query: ' . mysql_error());
	}
	$fila   = 0;
	$total  = count(getRows($pdo, $result));
	if($total > 0)
	{
		die('El nombre de usuario ya está en uso. Ingrese otro');
	}
	mysql_free_result($result);
	
	
	$g_SQL = "UPDATE usuarios SET";
	$g_SQL = $g_SQL.' Usu_Nom= "'.$r_usunom.'", ';
	$g_SQL = $g_SQL.' Usu_Pwd= "'.$r_usupwd.'", ';
	$g_SQL = $g_SQL.' Usu_Des= "'.$r_usudes.'", ';
	$g_SQL = $g_SQL.' Usu_Mai= "'.$r_usumai.'", ';
	$g_SQL = $g_SQL.' Usu_Cli= "'.$r_usucli.'", ';
	$g_SQL = $g_SQL.' Usu_Tip= "'.$r_usutip.'", ';
	$g_SQL = $g_SQL.' Usu_Est= "'.$r_usuest.'", ';
	$g_SQL = $g_SQL.' Del_Per= "'.$r_delper.'", ';
	$g_SQL = $g_SQL.' Fis_Per= "'.$r_fisper.'", ';
	$g_SQL = $g_SQL.' Usu_Per= "'.$r_usuper.'" ';
	$g_SQL = $g_SQL.' WHERE Usu_Cod = "'.$r_usucod.'"';
	$g_SQL;
    $result = executeQuery($pdo, $g_SQL);
    if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_usucod;
}
else
{
	$sql    = "SELECT * FROM usuarios where Usu_Nom='$r_usunom'";
	$result = executeQuery($pdo, $sql);
	if (!$result) {
		die('Invalid query: ' . mysql_error());
	}
	$fila   = 0;
	$total  = count(getRows($pdo, $result));
	if($total > 0)
	{
		die('El nombre de usuario ya está en uso. Ingrese otro');
	}
	mysql_free_result($result);
	
	
  $g_SQL    = "insert into usuarios (Usu_Nom, Usu_Pwd, Usu_Des, Usu_Mai, Usu_Cli, Usu_Tip, Usu_Per, Del_Per, Usu_Est, Fis_Per) values (\"$r_usunom\", \"$r_usupwd\", \"$r_usudes\", \"$r_usumai\", \"$r_usucli\", \"$r_usutip\", \"$r_usuper\", \"$r_delper\", \"$r_usuest\", \"$r_fisper\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_usucod = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
    echo $r_usucod;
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