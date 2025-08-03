<?php
  include('include/config.php');
$d_tipcli = $_REQUEST["v_tipcli"];
$d_idepro = $_REQUEST["v_idepro"];
$d_tippro = 0;

if ($d_idepro<>"" and $d_tipcli<>"")
{
	if ($d_tipcli=="PN")
	{
	    $sql      = "SELECT * FROM proceso where idepro=$d_idepro";
	    $d_tippro = 1;
	}
	    
	if ($d_tipcli=="PJ")
	{
	    $sql      = "SELECT * FROM jproceso where idepro=$d_idepro";
	    $d_tippro = 2;
  }

	$result = executeQuery($pdo, $sql);
	if (!$result) {
		die('Invalid query: ' . $sql . mysql_error());
	}
	$fila     = 0;
	$total    = count(getRows($pdo, $result));
	if($total > 0)
	{
		while($row = mysql_fetch_array($result))
		{
//  	$d_idepro= $row['idepro'];
			$d_tipcon= $row['tipcon'];
			$d_deucon= $row['deucon'];
			$d_clicon= $row['clicon'];
//  	$d_tippro= $row['tippro'];
			$d_asupro= $row['asupro'];
			$d_exppro= $row['exppro'];
			$d_anopro= $row['anopro'];
			$d_juzpro= $row['juzpro'];
			$d_dispro= $row['dispro'];
			$d_esppro= $row['esppro'];
			$d_de1pro= $row['de1pro'];
			$d_de2pro= $row['de2pro'];
			$d_de3pro= $row['de3pro'];
			$d_de4pro= $row['de4pro'];
			$d_de5pro= $row['de5pro'];
			$d_deupro= $row['deupro'];
			$d_dempro= $row['dempro'];
			$d_salpro= $row['salpro'];
			$d_ex1pro= $row['ex1pro'];
			$d_an1pro= $row['an1pro'];
			$d_ex2pro= $row['ex2pro'];
			$d_an2pro= $row['an2pro'];
			$d_monpro= $row['monpro'];
			$d_respro= $row['respro'];
			$d_mdapro= $row['mdapro'];
			$d_idejud= $row['idejud'];
			$d_fecreg= pfecha($row['fecreg']);
			$d_idedem= "($d_de1pro,$d_de2pro,$d_de3pro,$d_de4pro,$d_de5pro)";
			$d_idedem= str_replace(",0","",$d_idedem);
		}
	}
	mysql_free_result($result);
  //------------------------------------------------------
  // Nombre del cliente - demandante
  //------------------------------------------------------
  if ($d_tipcli=='PN')
      $prefijo= "";
  if ($d_tipcli=='PJ')
      $prefijo= "j";
  $sqln    = "select a.idecon, a.rescon, a.clicon from ".$prefijo."conciliacion a, ".$prefijo."judicial b where a.idecon=b.idecon and b.idejud=$d_idejud";
  $result2 = executeQuery($pdo, $sqln);
  if (!$result2) {
  	die('Invalid query: ' . $sql . mysql_error());
  }
  $total2 = count(getRows($pdo, $result2));
  if($total2 > 0)
  {
  	while($row2 = mysql_fetch_array($result2))
  	{
  		$d_rescon= $row2['rescon'];
  		$d_idecon= $row2['idecon'];
  		$d_clicon= $row2['clicon'];
  	}
  	mysql_free_result($result2);
  }
  
  if ($d_tipcli=='PN')
	$sql3   = "select 'DNI' as tipcli, doccli as numcli, concat(apecli,' ',nomcli) as nomcli from clientes where idecli=$d_clicon";  
	
  if ($d_tipcli=='PJ')
	$sql3   = "select 'RUC' as tipcli, doccli as numcli, nomcli as nomcli from jclientes where idecli=$d_clicon";  
	
	//echo "<br><br><br><br><br><br>$sql3";

  $result3 = executeQuery($pdo, $sql3);
  if (!$result3) {
  	die('Invalid query: ' . $sql3 . mysql_error());
  }
  $total3 = count(getRows($pdo, $result3));
  if($total3 > 0)
  {
  	while($row3 = mysql_fetch_array($result3))
  	{
  		$r_tipcli= $row3['tipcli'];
  		$r_doccli= $row3['numcli'];
  		$r_nomcli= $row3['nomcli'];
  	}
  	mysql_free_result($result3);
  }
	
}

?>
<head>
<title>.:: Reporte de Pagos ::.</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="css/blueprint/screen.css" media="screen, projection" />
<link rel="stylesheet" type="text/css" href="css/blueprint/print.css" media="print" />
<link rel="stylesheet" type="text/css" href="css/estilos.css" />
<style type="text/css">
body {
	font: normal 11px auto "Trebuchet MS", Verdana, Arial, Helvetica, sans-serif;
	color: #4f6b72;
	background: #E6EAE9;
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

<b style="font-size:18px; padding-bottom:10px; padding-left:0px;">Reporte de Pagos</b>
<table cellpadding="2px" border="0" style="width:900px; display:block;"  align="left">
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Cliente</legend><span><?php echo $r_nomcli; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend><?php echo $r_tipcli; ?></legend><span><?php echo $r_doccli; ?></span></fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Juzgado:</legend><span><?php echo $d_juzpro; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>Distrito Judicial:</legend><span><?php echo $d_dispro; ?></span></fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Expediente No</legend><span><?php echo $d_exppro.'-'.$d_anopro; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>&nbsp;</legend><span>&nbsp;</span></fieldset>
		</td>
	</tr>
</table>

<br />&nbsp;
<br />&nbsp;<span style="font-size:14px; padding-bottom:10px; padding-left:0px;"><b>Pagos Etapa Conciliaci&oacute;n</b></span>
<br />&nbsp;
<table cellpadding="2px" border="1"  align="left">
<tr>
<th scope='col' style="width:20px" class='cab'>Nº</td>
<th scope='col' style="width:100px" class='cab'>Fecha</td>
<th scope='col' style="width:300px" class='cab'>Moneda</td>
<th scope='col' style="width:300px" class='cab'>Monto</td>
</tr>
<?php

// ------------------------------------------------------------------
// ------------------------------------------------------------------
// ------------------------------------------------------------------
// Se construye listado de pagos etapa conciliacion
// ------------------------------------------------------------------
// ------------------------------------------------------------------
// ------------------------------------------------------------------
$fila = 0;
if ($d_tipcli=='PN')
{
    $tabla1 = 'judicial';
    $tabla2 = 'conciliacion';
    $tippro = 1;
}
if ($d_tipcli=='PJ')
{
    $tabla1 = 'jjudicial';
    $tabla2 = 'jconciliacion';
    $tippro = 2;
}
// ------------------------------------------------------------------
// Se construye lista de pagos de conciliación
// ------------------------------------------------------------------

$sql4 = "select a.borrado as aborrado, b.borrado as bborrado, b.* from $tabla1 a, $tabla2 b where a.idejud=$d_idejud and a.idecon=b.idecon";


if ($sql4<>"")
{
	$result4 = executeQuery($pdo, $sql4);
	if (!$result4) {
		die('Invalid query: ' . $sql4 . mysql_error());
	}
	$fila4  = 0;
	$total4 = count(getRows($pdo, $result4));
	if($total4> 0)
	{
		while($row4 = mysql_fetch_array($result4))
		{
			$d_fecha = $row4['f01con'];
			$d_monto = $row4['i01con'];
			$d_moneda= $row4['md2con'];
			
			if ($d_moneda==1) $d_moneda="S/.";
			if ($d_moneda==2) $d_moneda="US$";
			
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f02con'];
			$d_monto= $row4['i02con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f03con'];
			$d_monto= $row4['i03con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f04con'];
			$d_monto= $row4['i04con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f05con'];
			$d_monto= $row4['i05con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f06con'];
			$d_monto= $row4['i06con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f07con'];
			$d_monto= $row4['i07con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f08con'];
			$d_monto= $row4['i08con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f09con'];
			$d_monto= $row4['i09con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f10con'];
			$d_monto= $row4['i10con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f11con'];
			$d_monto= $row4['i11con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f12con'];
			$d_monto= $row4['i12con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f13con'];
			$d_monto= $row4['i13con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f14con'];
			$d_monto= $row4['i14con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f15con'];
			$d_monto= $row4['i15con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f16con'];
			$d_monto= $row4['i16con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f17con'];
			$d_monto= $row4['i17con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f18con'];
			$d_monto= $row4['i18con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f19con'];
			$d_monto= $row4['i19con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f20con'];
			$d_monto= $row4['i20con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

		}
	}
	mysql_free_result($result4);
}	
?>
</table>
<br />&nbsp;
<br />&nbsp;<span style="font-size:14px; padding-bottom:10px; padding-left:0px;"><b>Pagos Etapa Judicial</b></span>
<br />&nbsp;
<table cellpadding="2px" border="1"  align="left">
<tr>
<th scope='col' style="width:20px" class='cab'>Nº</td>
<th scope='col' style="width:100px" class='cab'>Fecha</td>
<th scope='col' style="width:300px" class='cab'>Moneda</td>
<th scope='col' style="width:300px" class='cab'>Monto</td>
</tr>
<?php

if ($d_tipcli=='PN')
{
    $tabla1 = 'judicial';
    $tabla2 = 'conciliacion';
    $tippro = 1;
}
if ($d_tipcli=='PJ')
{
    $tabla1 = 'jjudicial';
    $tabla2 = 'jconciliacion';
    $tippro = 2;
}
// ------------------------------------------------------------------
// Se construye lista de pagos de conciliación
// ------------------------------------------------------------------

$sql4 = "select * from $tabla1 where idejud=$d_idejud";


if ($sql4<>"")
{
	$result4 = executeQuery($pdo, $sql4);
	if (!$result4) {
		die('Invalid query: ' . $sql4 . mysql_error());
	}
	$fila4  = 0;
	$total4 = count(getRows($pdo, $result4));
	if($total4> 0)
	{
		while($row4 = mysql_fetch_array($result4))
		{
			$d_fecha = $row4['f01jud'];
			$d_monto = $row4['i01jud'];
			$d_moneda= $row4['md2jud'];
			
			if ($d_moneda==1) $d_moneda="S/.";
			if ($d_moneda==2) $d_moneda="US$";
			
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f02jud'];
			$d_monto= $row4['i02jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f03jud'];
			$d_monto= $row4['i03jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f04jud'];
			$d_monto= $row4['i04jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f05jud'];
			$d_monto= $row4['i05jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f06jud'];
			$d_monto= $row4['i06jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f07jud'];
			$d_monto= $row4['i07jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f08jud'];
			$d_monto= $row4['i08jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f09jud'];
			$d_monto= $row4['i09jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f10jud'];
			$d_monto= $row4['i10jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f11jud'];
			$d_monto= $row4['i11jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f12jud'];
			$d_monto= $row4['i12jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f13jud'];
			$d_monto= $row4['i13jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f14jud'];
			$d_monto= $row4['i14jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f15jud'];
			$d_monto= $row4['i15jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f16jud'];
			$d_monto= $row4['i16jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f17jud'];
			$d_monto= $row4['i17jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f18jud'];
			$d_monto= $row4['i18jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f19jud'];
			$d_monto= $row4['i19jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f20jud'];
			$d_monto= $row4['i20jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
	        echo '<tr>';
	        echo '<td class="celda" class="center">'.$fila.'</td>';
	        echo '<td class="celda" class="center">'.$d_fecha.'</td>';
	        echo '<td class="celda" class="center">'.$d_moneda.'</td>';
		      echo '<td class="celda" class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

		}
	}
	mysql_free_result($result4);
}	
?>
</table>
<br />&nbsp;
<br />&nbsp;<span style="font-size:14px; padding-bottom:10px; padding-left:0px;"><b>Hechos relevantes</b></span>
<br />&nbsp;
<table cellpadding="2px" border="1"  align="left">
<tr>
<th scope='col' style="width:20px" class='cab'>Nº</td>
<th scope='col' style="width:100px" class='cab'>Fecha</td>
<th scope='col' style="width:300px" class='cab'>Gesti&oacute;n realizada</td>
<th scope='col' style="width:300px" class='cab'>Gesti&oacute;n futura</td>
<th scope='col' style="width:180px" class='cab'>Autor</td>
</tr>
<?php

// ------------------------------------------------------------------
// ------------------------------------------------------------------
// ------------------------------------------------------------------
// Hechos relevantes
// ------------------------------------------------------------------
// ------------------------------------------------------------------
// ------------------------------------------------------------------

$sql2 = "select a.ideges, a.fecreg, a.gesres, a.gesfut, b.Usu_Des as autor from gestion a, usuarios b where tippro=$d_tippro and idepro=$d_idepro and a.autor=b.Usu_Cod order by a.fecreg desc";
$fila = 0;
if ($sql2<>"")
{
	$result2 = executeQuery($pdo, $sql2);
	if (!$result2) {
		die('Invalid query: ' . $sql2 . mysql_error());
	}
	$fila2  = 0;
	$total2 = count(getRows($pdo, $result2));
	if($total2> 0)
	{
		while($row2 = mysql_fetch_array($result2))
		{
			$fila++;
			$d_ideges= $row2['ideges'];
			$d_fecreg= pfecha($row2['fecreg']);
			$d_gesres= $row2['gesres'];
			$d_gesfut= $row2['gesfut'];
			$d_autor = $row2['autor'];
			$d_estbor= $row2['borrado'];

			if ($d_fecreg=='') $d_fecreg='&nbsp;';
			if ($d_gesres=='') $d_gesres='&nbsp;';
			if ($d_gesfut=='') $d_gesfut='&nbsp;';
			if ($d_autor =='') $d_autor ='&nbsp;';
			
			if ($d_estbor!=1)
			{
			?>
<tr>
<td class="celda" style="width:20px"  ><?php echo $fila;?></td>
<td class="celda" style="width:100px" ><?php echo $d_fecreg; ?></td>
<td class="celda" style="width:300px" ><?php echo $d_gesres; ?></td>
<td class="celda" style="width:300px" ><?php echo $d_gesfut; ?></td>
<td class="celda" style="width:080px" ><?php echo $d_autor ; ?></td>
</tr>
		
			<?php
			}
		}
	}
	mysql_free_result($result2);
}
?>
</table>

</body>
<script>
window.print();	
</script>
</html>