<?php
  include('include/config.php');
  
  $date     = date("Y-m-d");
  $sfecha   = '0000-00-00';
  
  $mod_date = strtotime($date."+ 10 days");
  $fecha10  = date("Y-m-d",$mod_date);

  $mod_date = strtotime($date."+ 5 days");
  $fecha05  = date("Y-m-d",$mod_date);

  $mod_date = strtotime($date."+ 3 days");
  $fecha03  = date("Y-m-d",$mod_date);

	$sql01    = "SELECT * FROM  judicial where (f01jud='$fecha03' and p01jud='$sfecha') or (f02jud='$fecha03' and p02jud='$sfecha') or (f03jud='$fecha03' and p03jud='$sfecha') or (f04jud='$fecha03' and p04jud='$sfecha') or (f05jud='$fecha03' and p05jud='$sfecha') or (f06jud='$fecha03' and p06jud='$sfecha') or (f07jud='$fecha03' and p07jud='$sfecha') or (f08jud='$fecha03' and p08jud='$sfecha') or (f09jud='$fecha03' and p09jud='$sfecha') or (f10jud='$fecha03' and p10jud='$sfecha')";
	$sql02    = "SELECT * FROM  judicial where (f01jud='$fecha05' and p01jud='$sfecha') or (f02jud='$fecha05' and p02jud='$sfecha') or (f03jud='$fecha05' and p03jud='$sfecha') or (f04jud='$fecha05' and p04jud='$sfecha') or (f05jud='$fecha05' and p05jud='$sfecha') or (f06jud='$fecha05' and p06jud='$sfecha') or (f07jud='$fecha05' and p07jud='$sfecha') or (f08jud='$fecha05' and p08jud='$sfecha') or (f09jud='$fecha05' and p09jud='$sfecha') or (f10jud='$fecha05' and p10jud='$sfecha')";
	$sql03    = "SELECT * FROM  judicial where (f01jud='$fecha10' and p01jud='$sfecha') or (f02jud='$fecha10' and p02jud='$sfecha') or (f03jud='$fecha10' and p03jud='$sfecha') or (f04jud='$fecha10' and p04jud='$sfecha') or (f05jud='$fecha10' and p05jud='$sfecha') or (f06jud='$fecha10' and p06jud='$sfecha') or (f07jud='$fecha10' and p07jud='$sfecha') or (f08jud='$fecha10' and p08jud='$sfecha') or (f09jud='$fecha10' and p09jud='$sfecha') or (f10jud='$fecha10' and p10jud='$sfecha')";

	$sql11    = "SELECT * FROM jjudicial where (f01jud='$fecha03' and p01jud='$sfecha') or (f02jud='$fecha03' and p02jud='$sfecha') or (f03jud='$fecha03' and p03jud='$sfecha') or (f04jud='$fecha03' and p04jud='$sfecha') or (f05jud='$fecha03' and p05jud='$sfecha') or (f06jud='$fecha03' and p06jud='$sfecha') or (f07jud='$fecha03' and p07jud='$sfecha') or (f08jud='$fecha03' and p08jud='$sfecha') or (f09jud='$fecha03' and p09jud='$sfecha') or (f10jud='$fecha03' and p10jud='$sfecha')";
	$sql12    = "SELECT * FROM jjudicial where (f01jud='$fecha05' and p01jud='$sfecha') or (f02jud='$fecha05' and p02jud='$sfecha') or (f03jud='$fecha05' and p03jud='$sfecha') or (f04jud='$fecha05' and p04jud='$sfecha') or (f05jud='$fecha05' and p05jud='$sfecha') or (f06jud='$fecha05' and p06jud='$sfecha') or (f07jud='$fecha05' and p07jud='$sfecha') or (f08jud='$fecha05' and p08jud='$sfecha') or (f09jud='$fecha05' and p09jud='$sfecha') or (f10jud='$fecha05' and p10jud='$sfecha')";
	$sql13    = "SELECT * FROM jjudicial where (f01jud='$fecha10' and p01jud='$sfecha') or (f02jud='$fecha10' and p02jud='$sfecha') or (f03jud='$fecha10' and p03jud='$sfecha') or (f04jud='$fecha10' and p04jud='$sfecha') or (f05jud='$fecha10' and p05jud='$sfecha') or (f06jud='$fecha10' and p06jud='$sfecha') or (f07jud='$fecha10' and p07jud='$sfecha') or (f08jud='$fecha10' and p08jud='$sfecha') or (f09jud='$fecha10' and p09jud='$sfecha') or (f10jud='$fecha10' and p10jud='$sfecha')";

?>
<head>
<title>.:: Aviso de Pagos de Contrato ::.</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="http://www.perurecupera.com.pe/syslegal/css/blueprint/screen.css" media="screen, projection" />
<link rel="stylesheet" type="text/css" href="http://www.perurecupera.com.pe/syslegal/css/blueprint/print.css" media="print" />
<link rel="stylesheet" type="text/css" href="http://www.perurecupera.com.pe/syslegal/css/estilos.css" />
<style type="text/css">
body {
	font: normal 11px auto "Trebuchet MS", Verdana, Arial, Helvetica, sans-serif;
	color: #4f6b72;
	background: #fffff;
}

a {
	color: #c75f3e;
}

span {
	font: normal 11px auto "Trebuchet MS", Verdana, Arial, Helvetica, sans-serif;
}

legend { padding-top:0px; padding-bottom:0px; font-size:11px;}
.fsuno { width:540px; }
.fsdos { width:290px; }
.fscua { width:130px; }

caption {
	padding: 0 0 5px 0;
	width: 600px;
	font: italic 11px "Trebuchet MS", Verdana, Arial, Helvetica, sans-serif;
	text-align: right;
}

.uno { width:570px; margin-bottom:-5px; margin-top:-5px }
.dos { width:255px; margin-bottom:-5px; margin-top:-5px }
.cua { width:100px; margin-bottom:-5px; margin-top:-5px }

</style>



</head>
<body style="width:900px">

<b style="font-size:18px; padding-bottom:10px; padding-left:0px;">Aviso de Pagos de Contratos</b><br>

<?php

// Judicial en los próximos 3 días
$titulo = 'Cuotas a vencer en los pr&oacute;ximos 3 d&iacute;as';
$nohayt = '<br><br>No se encontraron cuotas a vencer en los pr&oacute;ximos 3 d&iacute;as';
listaDia($sql01, $sql11, $titulo, $nohayt, $fecha03);

$titulo = 'Cuotas a vencer en los pr&oacute;ximos 5 d&iacute;as';
$nohayt = '<br><br>No se encontraron cuotas a vencer en los pr&oacute;ximos 5 d&iacute;as';
listaDia($sql02, $sql12, $titulo, $nohayt, $fecha05);

$titulo = 'Cuotas a vencer en los pr&oacute;ximos 10 d&iacute;as';
$nohayt = '<br><br>No se encontraron cuotas a vencer en los pr&oacute;ximos 10 d&iacute;as';
listaDia($sql03, $sql13, $titulo, $nohayt, $fecha10);

function listaDia($sql1, $sql2, $titulo, $nohayt, $fecha)
{
	// print "$sql<br><br><br>";
	$fila     = 0;
	$result1  = executeQuery($pdo, $sql1);
	$total1   = count(getRows($pdo, $result1));
	$result2  = executeQuery($pdo, $sql2);
	$total2   = count(getRows($pdo, $result2));
	
	if (($total1 > 0) or ($total2 > 0))
		cabeceraTabla($titulo);
  else
    sinDatos($nohayt);
		
	if ($total1 > 0)
		while($row = getRow($pdo, $result1))
		{
			$nomcli   = datoCliente($row['clijud'],'clientes');
			$cadena   = datoDeudore($row['deujud'],$row['tipjud'],'judicial');
			$partes   = explode("|", $cadena);
			$nomdeu   = $partes[0];
			$numfolio = $partes[1];
			if ($row['f01jud']==$fecha) imprimeFila($row,number_format($row['i01jud'], 2, '.', ','),01,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f02jud']==$fecha) imprimeFila($row,number_format($row['i02jud'], 2, '.', ','),02,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f03jud']==$fecha) imprimeFila($row,number_format($row['i03jud'], 2, '.', ','),03,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f04jud']==$fecha) imprimeFila($row,number_format($row['i04jud'], 2, '.', ','),04,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f05jud']==$fecha) imprimeFila($row,number_format($row['i05jud'], 2, '.', ','),05,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f06jud']==$fecha) imprimeFila($row,number_format($row['i06jud'], 2, '.', ','),06,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f07jud']==$fecha) imprimeFila($row,number_format($row['i07jud'], 2, '.', ','),07,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f08jud']==$fecha) imprimeFila($row,number_format($row['i08jud'], 2, '.', ','),08,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f09jud']==$fecha) imprimeFila($row,number_format($row['i09jud'], 2, '.', ','),09,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f10jud']==$fecha) imprimeFila($row,number_format($row['i10jud'], 2, '.', ','),10,$fecha,$nomcli,$nomdeu,$numfolio);
		}

	if ($total2 > 0)
		while($row = getRow($pdo, $result2))
		{
			$nomcli   = datoCliente($row['clijud'],'jclientes');
			$cadena   = datoDeudore($row['deujud'],$row['tipjud'],'jjudicial');
			$partes   = explode("|", $cadena);
			$nomdeu   = $partes[0];
			$numfolio = $partes[1];
			if ($row['f01jud']==$fecha) imprimeFila($row,number_format($row['i01jud'], 2, '.', ','),01,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f02jud']==$fecha) imprimeFila($row,number_format($row['i02jud'], 2, '.', ','),02,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f03jud']==$fecha) imprimeFila($row,number_format($row['i03jud'], 2, '.', ','),03,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f04jud']==$fecha) imprimeFila($row,number_format($row['i04jud'], 2, '.', ','),04,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f05jud']==$fecha) imprimeFila($row,number_format($row['i05jud'], 2, '.', ','),05,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f06jud']==$fecha) imprimeFila($row,number_format($row['i06jud'], 2, '.', ','),06,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f07jud']==$fecha) imprimeFila($row,number_format($row['i07jud'], 2, '.', ','),07,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f08jud']==$fecha) imprimeFila($row,number_format($row['i08jud'], 2, '.', ','),08,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f09jud']==$fecha) imprimeFila($row,number_format($row['i09jud'], 2, '.', ','),09,$fecha,$nomcli,$nomdeu,$numfolio);
			if ($row['f10jud']==$fecha) imprimeFila($row,number_format($row['i10jud'], 2, '.', ','),10,$fecha,$nomcli,$nomdeu,$numfolio);
		}
	
	if (($total1 > 0) or ($total2 > 0))
		pieTabla();
	
}

function imprimeFila($row,$importe, $cuota, $fecha, $nomcli, $nomdeu, $numfolio)
{
	if ($row['md1jud']==1)
	    $moneda = 'Nuevos Soles';
	if ($row['md1jud']==2)
	    $moneda = 'D&oacute;lares';
	    
	print "<tr>";
	print "<td class='celda'>$cuota</td>";
	// print "<td class='celda'>&nbsp;</td>";
	print "<td class='celda'>$numfolio</td>";
	print "<td class='celda' nowrap>$nomcli</td>";
	print "<td class='celda'>$nomdeu</td>";
	print "<td class='celda'>$fecha</td>";
	print "<td class='celda'>$moneda</td>";
	print "<td class='celda'>$importe</td>";
	print "</tr>";
}

function cabeceraTabla($titulo)
{
print '<br />';
print '<b style="font-size:14px; padding-bottom:10px; padding-left:0px;">'.$titulo.'</b>';
print '<br />';
print '<br />';

print "<table cellpadding='2px' border='1' align='left'>";
print "<tr>";
print "<th scope='col' class='cab' style='width:100px'>Cuota N.</td>";
//print "<th scope='col' class='cab' style='width:100px'>Expediente</td>";
print "<th scope='col' class='cab' style='width:100px'>Folio</td>";
print "<th scope='col' class='cab' style='width:200px'>Cliente</td>";
print "<th scope='col' class='cab' style='width:200px'>Deudor</td>";
print "<th scope='col' class='cab' style='width:100px'>Vencimiento de pago</td>";
print "<th scope='col' class='cab' style='width:100px'>Moneda</td>";
print "<th scope='col' class='cab' style='width:100px'>Monto</td>";
print "</tr>";
}

function pieTabla()
{
print "</table>";
}

function datoCliente($clijud, $tabla)
{
	// ------------------------------------------------------------------
	// Se recupera datos del cliente
	// ------------------------------------------------------------------
	if ($clijud>0)
	{
		$sql    = "select * from $tabla where idecli=".$clijud;
		$result = executeQuery($pdo, $sql);
		$total  = count(getRows($pdo, $result));
		$row    = getRow($pdo, $result);
		if($total > 0)
		{
			$d_doccli= $row['doccli'];
			if ($tabla=='clientes')
			    $nomcli = $row['nomcli'].' '.$row['apecli'];
			if ($tabla=='jclientes')
			    $nomcli = $row['nomcli'];
		}
		mysql_free_result($result);
	}
	else
		$nomcli= '';
	return $nomcli;
}

function datoDeudore($deujud, $tipjud, $tabla)
{
	// ------------------------------------------------------------------
	// Se recupera datos del deudor
	// ------------------------------------------------------------------
	$d_nomdeu = '&nbsp;';
	$numfolio = '&nbsp;';
	if ($deujud>0)
	{
		if ($tabla== 'jjudicial')
		{
			if ($tipjud==1)
			$sql    = "select feccre, dnideu as docdeu, concat(apedeu,' ',nomdeu) as nomdeu from jdeudores where idedeu=".$deujud;
			if ($tipjud==2)
			$sql    = "select feccre, rucemp as docdeu, nomemp as nomdeu from jempresas where ideemp=".$deujud;
		}

		if ($tabla== 'judicial')
		{
			if ($tipjud==1)
			$sql    = "select feccre, dnideu as docdeu, concat(apedeu,' ',nomdeu) as nomdeu from deudores where idedeu=".$deujud;
			if ($tipjud==2)
			$sql    = "select feccre, rucemp as docdeu, nomemp as nomdeu from empresas where ideemp=".$deujud;
		}
	  if ($sql!='')
	  {
			$result = executeQuery($pdo, $sql);
			$total  = count(getRows($pdo, $result));
			$row    = getRow($pdo, $result);
			if($total > 0)
			{
				$d_docdeu= $row['docdeu'];
				$d_nomdeu= $row['nomdeu'];
				$numfolio= pfolio2($row['feccre'],$deujud);
			}
			mysql_free_result($result);
		}
	}
	else
	{
			$d_nomdeu = '&nbsp;';
			$numfolio = '&nbsp;';
	}
	$nomdeu   = $d_nomdeu;
	$numfolio = $numfolio;
	return "$nomdeu|$numfolio";
}

function sinDatos($titulo)
{
print '<br />';
print '<b style="font-size:14px; padding-bottom:10px; padding-left:0px;">'.$titulo.'</b>';
print '<br />';
print '<br />';
}
?>
</body>
</html>