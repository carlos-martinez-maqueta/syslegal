<?php
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

$r_tippro = urldecode($_REQUEST['v_tippro']);
$r_idepro = urldecode($_REQUEST['v_idepro']);
$r_idecon = urldecode($_REQUEST['v_idecon']);
$r_feccon = urldecode($_REQUEST['v_feccon']);
$r_rescon = urldecode($_REQUEST['v_rescon']);
$r_resjuz = urldecode($_REQUEST['v_resjuz']);
$r_estado = urldecode($_REQUEST['v_estado']);
$r_codusu = urldecode($_REQUEST['v_codusu']);
$r_rescon = (( isUTF8($r_rescon)  )? utf8_decode($r_rescon):$r_rescon);
$r_resjuz = (( isUTF8($r_resjuz)  )? utf8_decode($r_resjuz):$r_resjuz);
$r_feccon = strtotime($r_feccon);
$r_feccon = ($r_feccon ? date("Ymd", $r_feccon) : ''); 
/*
$r_feccon = date('Y-m-d H:i:s', $r_feccon);
*/
$r_usuario= $_SESSION['$s_codusu'];
$r_fecreg = date("Y/m/d H:i:s");
$grabar   = 'SI';
$sqln    = "select * from estado where tippro=$r_tippro and idepro=$r_idepro";
$result2 = executeQuery($pdo, $sqln);
if (!$result2) {
	die('Invalid query: ' . $sql . mysql_error());
}
$total2 = count(getRows($pdo, $result2));
if($total2 > 0)
{
	while($row2 = getRow($pdo, $result2))
	{
		$d_fecreg= pfecha($row2['fecreg']);
		$d_estado= $row2['estado'];
		if (($d_fecreg==$r_feccon) and ($r_estado==$d_estado))
		   $grabar = 'NO';
	}
	mysql_free_result($result2);
}

if ($grabar == 'SI')
{
  $g_SQL    = "insert into estado (tippro, idepro, fecreg, estado, autor) values (\"$r_tippro\", \"$r_idepro\", \"$r_fecreg\", \"$r_estado\", \"$r_codusu\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_idejud = mysql_insert_id();
  if (!$result) 
  {
       die('Invalid query: ' . mysql_error());
  }
  else
  {
    echo $r_idejud;
  }
}

// echo "estado -> $g_SQL<br>";

if ($r_resjuz!="")
{
	  $tabla = '';
	  if ($r_tippro==1)
	      $tabla = 'proceso';
	  if ($r_tippro==2)
	      $tabla = 'jproceso';
	  if ($tabla!='')
	  {
  			$g_SQL = "UPDATE $tabla SET";
	  		$g_SQL = $g_SQL.' respro= "'.$r_resjuz.'", feccon= "'.$r_feccon.'"  ';
		  	$g_SQL = $g_SQL.' WHERE idepro = "'.$r_idepro.'"';
	      $result = executeQuery($pdo, $g_SQL);
    }
    // echo "juzgado:".$g_SQL;
}

// echo "juzgado -> $g_SQL<br>";

/*if ($r_rescon!="")
{
	  $tabla = '';
	  if ($r_tippro==1)
	      $tabla = 'conciliacion';
	  if ($r_tippro==2)
	      $tabla = 'jconciliacion';
	  if ($tabla!='')
	  {
  			$g_SQL = "UPDATE $tabla SET";
	  		$g_SQL = $g_SQL.' rescon= "'.$r_rescon.'" ';
		  	$g_SQL = $g_SQL.' WHERE idecon = "'.$r_idecon.'"';
	      $result = executeQuery($pdo, $g_SQL);
    }
    // echo "conciliacion:".$g_SQL;
}*/

// echo "conciliacion -> $g_SQL<br>";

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