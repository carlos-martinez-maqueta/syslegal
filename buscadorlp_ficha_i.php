<?php
  include('include/config.php');
  $d_tipcli = $_REQUEST["v_tipcli"];
  $d_idepro = $_REQUEST["v_idepro"];
  $d_tippro = 0;
  // ------------------------------------------------------------------
  // Se recupera datos del proceso judicial
  // ------------------------------------------------------------------
if ($d_idepro<>"" and $d_tipcli<>"")
{
	if ($d_tipcli=="PN")
	{
	    $sql      = "SELECT * FROM proceso where idepro=$d_idepro";
	    $tabla    = "proceso";
	    $d_tippro = 1;
	}
	    
	if ($d_tipcli=="PJ")
	{
	    $sql      = "SELECT * FROM jproceso where idepro=$d_idepro";
	    $tabla    = "jproceso";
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
  if ($d_tipcli=='PJ')
      $prefijo= "j";
  if ($d_tipcli=='PN')
      $prefijo= "";
  $sqln    = "select a.idecon, a.rescon from ".$prefijo."conciliacion a, ".$prefijo."judicial b where a.idecon=b.idecon and b.idejud=$d_idejud";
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
  	}
  	mysql_free_result($result2);
  }
}
  //------------------------------------------------------
  // Estado 
  //------------------------------------------------------
if (($d_tippro>0) and ($d_idepro>0))
{
	$sql2 = "select a.fecreg, a.autor, a.estado from estado a where a.tippro=$d_tippro and a.idepro=$d_idepro order by a.ideest desc limit 1";
	
	// echo $sql2;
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
			while($row2 = getRow($pdo, $result2))
			{
				// $r_fecreg= pfecha($row2['fecreg']);
				$r_codusu= $row2['autor'];
				$r_estado= $row2['estado'];
			}
		}
		mysql_free_result($result2);
	}
}
  //------------------------------------------------------
  // Fecha de conclusion
  //------------------------------------------------------
if (($d_tippro>0) and ($d_idepro>0))
{
	$sql2 = "select feccon from $tabla where idepro=$d_idepro";
	$result2 = executeQuery($pdo, $sql2);
	if (!$result2) {
			die('Invalid query: ' . $sql2 . mysql_error());
	}
	$fila2  = 0;
	$total2 = count(getRows($pdo, $result2));
	if($total2> 0)
	{
		while($row2 = getRow($pdo, $result2))
			{
				$r_fecreg= pfecha($row2['feccon']);
			}
	}
	mysql_free_result($result2);
}
if ($r_codusu!="")
{
	$sql5   = "select * from usuarios where Usu_Cod=$r_codusu";
	$result5= executeQuery($pdo, $sql5);
	if (!$result5) {
	    die('Invalid query: ' . mysql_error());
	}
	$fila5  = 0;
	$total5 = count(getRows($pdo, $result5));
	if($total5 > 0)
	{
		while($row5 = mysql_fetch_array($result5))
		{
			$d_usunom = $row5['Usu_Des'];
		}
	}
	mysql_free_result($result5);
}
?>
<head>
<title>.:: Ficha de Expediente Judicial ::.</title>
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

<b style="font-size:18px; padding-bottom:10px; padding-left:0px;">Ficha de Expediente Judicial</b>
<table cellpadding="2px" border="0" style="width:900px; display:block;"  align="left">
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Expediente No:</legend><span><?php echo $d_exppro.'-'.$d_anopro; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>Folio</legend><span><?php echo $d_feccli; ?></span></fieldset>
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
			<fieldset class="fsdos"><legend>Fecha Inicio</legend><span><?php echo $d_fecreg; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>Fecha Conclusi&oacute;n</legend><span><?php echo $r_fecreg; ?></span></fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Usuario</legend><span><?php echo $d_usunom; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>Estado</legend><span><?php echo $r_estado; ?></span></fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Especialista</legend><span><?php echo $d_esppro; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>Asunto</legend><span><?php echo $d_asupro; ?></span></fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Resultados en conciliaci&oacute;n:</legend><span><?php echo $d_rescon; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>Resultados en Juzgado</legend><span><?php echo $d_respro; ?></span></fieldset>
		</td>
	</tr>
</table>

<br />
<br />

<span style="font-size:14px; padding-bottom:10px; padding-left:0px;"><b>Listado de Clientes</b></span>
<br />&nbsp;
<table cellpadding="2px" border="1" align="left">
<tr>
<th scope='col' class='cab'>Nº</td>
<th scope='col' class='cab'>Partes Procesales</td>
<th scope='col' class='cab'>Tipo de Persona</td>
<th scope='col' class='cab'>Apellidos / Raz&oacute;n Social</td>
<th scope='col' class='cab'>Nombres</td>
</tr>
<?php

// ------------------------------------------------------------------
// ------------------------------------------------------------------
// ------------------------------------------------------------------
// Se construye lista de partes procesales
// ------------------------------------------------------------------
// ------------------------------------------------------------------
// ------------------------------------------------------------------

if ($d_tipcli=="PN")
{
		if ($d_tipcon==1)
		{
			  $sql2 = "(select 'DEMANDADO' as despar, 'PERSONA NATURAL' as desper, nomdeu, apedeu from deudores where idedeu=$d_deucon)";
			  $sql2 = $sql2." UNION ALL ";
			  $sql2 = $sql2."(select 'DEMANDANTE' as despar, 'CLIENTE PN' as desper, nomcli as nomdeu, apecli as apedeu from clientes where idecli in $d_idedem)";
		}  
		if ($d_tipcon==2)
		{
			  $sql2 = "(select 'DEMANDADO' as despar, 'PERSONA JURIDICA' as desper, nomemp as nomdeu, '' as apedeu from empresas where ideemp=$d_deucon)";
			  $sql2 = $sql2." UNION ALL ";
			  $sql2 = $sql2."(select 'DEMANDANTE' as despar, 'CLIENTE PN' as desper, nomcli as nomdeu, apecli as apedeu from clientes where idecli in $d_idedem)";
		}
}
if ($d_tipcli=="PJ")
{
		if ($d_tipcon==1)
		{
			  $sql2 = "(select 'DEMANDADO' as despar, 'PERSONA NATURAL' as desper, nomdeu, apedeu from jdeudores where idedeu=$d_deucon)";
			  $sql2 = $sql2." UNION ALL ";
			  $sql2 = $sql2."(select 'DEMANDANTE' as despar, 'CLIENTE PJ' as desper, nomcli as nomdeu, '' as apedeu from jclientes where idecli in $d_idedem)";
		}
		if ($d_tipcon==2)
		{
			  $sql2 = "(select 'DEMANDADO' as despar, 'PERSONA JURIDICA' as desper, nomemp as nomdeu, '' as apedeu from jempresas where ideemp=$d_deucon)";
			  $sql2 = $sql2." UNION ALL ";
			  $sql2 = $sql2."(select 'DEMANDANTE' as despar, 'CLIENTE PJ' as desper, nomcli as nomdeu, '' as apedeu from jclientes where idecli in $d_idedem)";
		}
}
//echo $sql2;
if ($sql2<>"")
{
	$result2 = executeQuery($pdo, $sql2);
	if (!$result2) {
		die('Invalid query: ' . $sql2 . mysql_error());
	}
	$fila = 0;
	$total2 = count(getRows($pdo, $result2));
	if($total2> 0)
	{
		while($row2 = mysql_fetch_array($result2))
		{
			$fila++;
			$d_despar= $row2['despar'];
			$d_desper= $row2['desper'];
			$d_nomdeu= $row2['nomdeu'];
			$d_apedeu= $row2['apedeu'];
			$d_estbor= $row2['borrado'];
			
			if ($d_despar=='') $d_despar='&nbsp;';
			if ($d_desper=='') $d_desper='&nbsp;';
			if ($d_nomdeu=='') $d_nomdeu='&nbsp;';
			if ($d_apedeu=='') $d_apedeu='&nbsp;';
			
			
			if ($d_estbor!=1)
			{
			?>
<tr>
<td class='celda' style="width:20px" nowrap><?php echo $fila;?></td>
<td class='celda' style="width:110px" nowrap><?php echo $d_despar;?></td>
<td class='celda' style="width:110px" nowrap><?php echo $d_desper;?></td>
<td class='celda' style="width:250px" nowrap><?php echo $d_apedeu;?></td>
<td class='celda' style="width:250px" nowrap><?php echo $d_nomdeu;?></td>
</tr>
		
			<?php
			}
		}
	}
	mysql_free_result($result2);
}

?>


</table>
<br />&nbsp;
<br />&nbsp;<span style="font-size:14px; padding-bottom:10px; padding-left:0px;"><b>Seguimiento del Expediente</b></span>
<br />&nbsp;
<table cellpadding="2px" border="1"  align="left">
<tr>
<th scope='col' style="width:20px" class='cab'>Nº</td>
<th scope='col' style="width:100px" class='cab'>Fecha</td>
<th scope='col' style="width:300px" class='cab'>Motivo</td>
<th scope='col' style="width:300px" class='cab'>Detalle</td>
<th scope='col' style="width:180px" class='cab'>Autor</td>
</tr>
<?php

// ------------------------------------------------------------------
// ------------------------------------------------------------------
// ------------------------------------------------------------------
// Se construye seguimiento del expediente
// ------------------------------------------------------------------
// ------------------------------------------------------------------
// ------------------------------------------------------------------

$sql2 = "select a.idereg, a.fecreg, a.motivo, a.detalle, a.archivo, b.Usu_Des as autor, a.motivo as motivo from hechos a, usuarios b where a.tippro=$d_tippro and a.idepro=$d_idepro and a.autor=b.Usu_Cod order by a.fecreg desc";

if ($sql2<>"")
{
	$result2 = executeQuery($pdo, $sql2);
	if (!$result2) {
		die('Invalid query: ' . $sql2 . mysql_error());
	}
	$fila = 0;
	$total2 = count(getRows($pdo, $result2));
	if($total2> 0)
	{
		while($row2 = mysql_fetch_array($result2))
		{
			$fila++;
			$d_idereg= $row2['idereg'];
			$d_fecreg= pfecha($row2['fecreg']);
			$d_motivo= $row2['motivo'];
			$d_detall= $row2['detalle'];
			$d_archiv= $row2['archivo'];
			$d_autor = $row2['autor'];
			$d_estbor= $row2['borrado'];

			if ($d_fecreg=='') $d_fecreg='&nbsp;';
			if ($d_motivo=='') $d_motivo='&nbsp;';
			if ($d_detall=='') $d_detall='&nbsp;';
			if ($d_autor =='') $d_autor ='&nbsp;';
			
			if ($d_estbor!=1)
			{
			?>
<tr>
<td class='celda' style="width:20px"  ><?php echo $fila;?></td>
<td class='celda' style="width:100px" ><?php echo $d_fecreg; ?></td>
<td class='celda' style="width:300px" ><?php echo $d_motivo; ?></td>
<td class='celda' style="width:300px" ><?php echo $d_detall; ?></td>
<td class='celda' style="width:080px" ><?php echo $d_autor ; ?></td>
</tr>
		
			<?php
			}
		}
	}
	mysql_free_result($result2);
}
?>
</table>
<br />&nbsp;
<br />&nbsp;<span style="font-size:14px; padding-bottom:10px; padding-left:0px;"><b>Seguimiento Proceso Medida Cautelar</b></span>
<br />&nbsp;
<table cellpadding="2px" border="1"  align="left">
<tr>
<th scope='col' style="width:20px" class='cab'>Nº</td>
<th scope='col' style="width:100px" class='cab'>Fecha</td>
<th scope='col' style="width:300px" class='cab'>Motivo</td>
<th scope='col' style="width:300px" class='cab'>Detalle</td>
<th scope='col' style="width:180px" class='cab'>Autor</td>
</tr>
<?php

// ------------------------------------------------------------------
// ------------------------------------------------------------------
// ------------------------------------------------------------------
// Se construye seguimiento del expediente
// ------------------------------------------------------------------
// ------------------------------------------------------------------
// ------------------------------------------------------------------

$sql2 = "select a.idereg, a.fecreg, a.motivo, a.detalle, a.archivo, b.Usu_Des as autor, a.motivo as motivo from cautelar a, usuarios b where a.tippro=$d_tippro and a.idepro=$d_idepro and a.autor=b.Usu_Cod order by a.fecreg desc";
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
			$d_idereg= $row2['idereg'];
			$d_fecreg= pfecha($row2['fecreg']);
			$d_motivo= $row2['motivo'];
			$d_detall= $row2['detalle'];
			$d_archiv= $row2['archivo'];
			$d_autor = $row2['autor'];
			$d_estbor= $row2['borrado'];

			if ($d_fecreg=='') $d_fecreg='&nbsp;';
			if ($d_motivo=='') $d_motivo='&nbsp;';
			if ($d_detall=='') $d_detall='&nbsp;';
			if ($d_autor =='') $d_autor ='&nbsp;';
			
			if ($d_estbor!=1)
			{
			?>
<tr>
<td class='celda' style="width:20px"  ><?php echo $fila;?></td>
<td class='celda' style="width:100px" ><?php echo $d_fecreg; ?></td>
<td class='celda' style="width:300px" ><?php echo $d_motivo; ?></td>
<td class='celda' style="width:300px" ><?php echo $d_detall; ?></td>
<td class='celda' style="width:080px" ><?php echo $d_autor ; ?></td>
</tr>
		
			<?php
			}
		}
	}
	mysql_free_result($result2);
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
<td class='celda' style="width:20px"  ><?php echo $fila;?></td>
<td class='celda' style="width:100px" ><?php echo $d_fecreg; ?></td>
<td class='celda' style="width:300px" ><?php echo $d_gesres; ?></td>
<td class='celda' style="width:300px" ><?php echo $d_gesfut; ?></td>
<td class='celda' style="width:080px" ><?php echo $d_autor ; ?></td>
</tr>
		
			<?php
			}
		}
	}
	mysql_free_result($result2);
}
?>
</table>
<br />&nbsp;
<br />&nbsp;<span style="font-size:14px; padding-bottom:10px; padding-left:0px;"><b>Historial de Estados</b></span>
<br />&nbsp;
<table cellpadding="2px" border="1"  align="left">
<tr>
<th scope='col' style="width:20px" class='cab'>Nº</td>
<th scope='col' style="width:100px" class='cab'>Fecha</td>
<th scope='col' style="width:300px" class='cab'>Estado</td>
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

$sql2 = "select a.ideest, a.fecreg, a.estado, b.Usu_Des as usuario from estado a,usuarios b where a.tippro=$d_tippro and a.idepro=$d_idepro and a.autor=b.Usu_Cod order by a.ideest";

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
			$d_ideest= $row2['ideest'];
			$d_fecreg= pfecha($row2['fecreg']);
			$d_estado= $row2['estado'];
			$d_nomusu= $row2['usuario'];
			$d_estbor= $row2['borrado'];

			if ($d_fecreg=='') $d_fecreg='&nbsp;';
			if ($d_estado=='') $d_estado='&nbsp;';
			if ($d_nomusu=='') $d_nomusu='&nbsp;';
			
			if ($d_estbor!=1)
			{
			?>
<tr>
<td class='celda' style="width:20px"  ><?php echo $fila;?></td>
<td class='celda' style="width:300px" ><?php echo $d_fecreg; ?></td>
<td class='celda' style="width:300px" ><?php echo $d_estado; ?></td>
<td class='celda' style="width:080px" ><?php echo $d_nomusu; ?></td>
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