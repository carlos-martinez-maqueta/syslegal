<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
// obtengo par&aacute;metros de conexi&oacute;n a bd desde un archivo externo.
//
include("include/config.php");
//
//recibo los par&aacute;metros enviados por f_departamento.php en la forma post del form
//
$c01 = urldecode($_REQUEST['v_coddpto']);
$c02 = urldecode($_REQUEST['v_codprov']);
$c03 = urldecode($_REQUEST['v_tipo']);

$c01 = (( isUTF8($c01)  )? utf8_decode($c01):$c01);
$c02 = (( isUTF8($c02)  )? utf8_decode($c02):$c02);
$c03 = (( isUTF8($c03)  )? utf8_decode($c03):$c03);

//
//obtengo el registro que corresponde al usuario
//
If ($c03=="P")
	$sql    = "select * from ubigeo where coddpto=".$c01." and coddist=0 and codprov<>0";

If ($c03=="D")
	$sql    = "select * from ubigeo where coddpto=".$c01." and codprov=".$c02." and coddist<>0";

$result = executeQuery($pdo, $sql);
if (!$result) {
    die('Invalid query: ' . mysql_error());
}
$fila   = 0;
$total  = count(getRows($pdo, $result));
echo "00| ||";
if($total > 0)
{
	while($row = mysql_fetch_array($result))
	{
		$fila++;
		$d_codprov= $row['codprov'];
		$d_coddist= $row['coddist'];
		$d_nombre = $row['nombre'];
 		If ($c03=="P")
			echo $d_codprov.'|'.$d_nombre.'||';
 		If ($c03=="D")
			echo $d_coddist.'|'.$d_nombre.'||';
	}
}
mysql_free_result($result);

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