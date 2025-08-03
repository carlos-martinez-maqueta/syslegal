<?php
  include('include/config.php');
  $r_codcli = $_REQUEST["v_codcli"];    // ID de Cliente
  // ------------------------------------------------------------------
  // Se recupera datos del cliente
  // ------------------------------------------------------------------
  if ($r_codcli>0)
  {
  	$sql    = "select * from clientes where idecli=".$r_codcli." order by nomcli";
  	$result = executeQuery($pdo, $sql);
  	$total  = count(getRows($pdo, $result));
  	$row    = getRow($pdo, $result);
  	if($total > 0)
  	{
  		$d_idecli= $row['idecli'];
  		$d_nomcli= $row['nomcli'];
  		$d_apecli= $row['apecli'];
  		$d_tipcli= $row['tipcli'];
  		$d_dnicli= $row['dnicli'];
  		$d_doccli= $row['doccli'];
  		$d_dircli= $row['dircli'];
  		$d_depcli= sprintf("%02d", $row['depcli']);
  		$d_procli= sprintf("%02d", $row['procli']);
  		$d_discli= sprintf("%02d", $row['discli']);
  		$d_telcli= $row['telcli'];
  		$d_movcli= $row['movcli'];
  		$d_feccli= $row['feccli'];
  		$d_maicli= $row['maicli'];
  		$length  = strrpos($d_feccli," ");
  		$newDate = explode( "-" , substr($d_feccli,$length));
  		$d_feccli= $newDate[2]."-".$newDate[1]."-".$newDate[0];		
  		$d_borrado=$row['borrado'];
      
      if ($d_tipcli==1) $d_nomdoc='DNI';
      if ($d_tipcli==2) $d_nomdoc='RUC';
      if ($d_tipcli==3) $d_nomdoc='Carnet Extranjer&iacute;a';
      if ($d_telcli=='') $d_telcli='&nbsp;';
      if ($d_feccli=='00-00-0000') $d_feccli='&nbsp;';
  		
  	}
  	mysql_free_result($result);

    // ------------------------------------------------------------------
    // Se obtiene departamento
    // ------------------------------------------------------------------
    if ($d_depcli!='')
    {
      $sql    = "select * from ubigeo where coddpto=$d_depcli and codprov=0 and coddist=0";
      $result = executeQuery($pdo, $sql);
      if (!$result) {
          die('Invalid query: ' . mysql_error());
      }
      $fila   = 0;
      $total  = count(getRows($pdo, $result));
      if($total > 0)
      {
      	while($row = mysql_fetch_array($result))
      	{
      		$fila++;
      		$d_coddpto= $row['coddpto'];
      		$d_codprov= $row['codprov'];
      		$d_coddist= $row['coddist'];
      		$d_nomdepa = $row['nombre'];
      	}
      }
      mysql_free_result($result);
    }

  	// ------------------------------------------------------------------
  	// Se obtiene provincia
  	// ------------------------------------------------------------------
  	
    if ($d_procli!='')
    {
    	$sql    = "select * from ubigeo where coddpto=$d_depcli and codprov=$d_procli and coddist=0";
    	$result = executeQuery($pdo, $sql);
    	if (!$result) {
    		die('Invalid query: ' . mysql_error());
    	}
    	$fila   = 0;
    	$total  = count(getRows($pdo, $result));
    	if($total > 0)
    	{
    		while($row = mysql_fetch_array($result))
    		{
    			$fila++;
    			$d_coddpto= $row['coddpto'];
    			$d_codprov= $row['codprov'];
    			$d_coddist= $row['coddist'];
    			$d_nomprov= $row['nombre'];
    		}
    	}
    	mysql_free_result($result);
    }

  	// ------------------------------------------------------------------
  	// Se obtiene distrito
  	// ------------------------------------------------------------------

    if ($d_discli!='')
    {
    	$sql    = "select * from ubigeo where coddpto=$d_depcli and codprov=$d_procli and coddist=$d_discli";
    	$result = executeQuery($pdo, $sql);
    	if (!$result) {
    		die('Invalid query: ' . mysql_error());
    	}
    	$fila   = 0;
    	$total  = count(getRows($pdo, $result));
    	if($total > 0)
    	{
    		while($row = mysql_fetch_array($result))
    		{
    			$fila++;
    			$d_coddpto= $row['coddpto'];
    			$d_codprov= $row['codprov'];
    			$d_coddist= $row['coddist'];
    			$d_nomdist= $row['nombre'];
    		}
    	}
    	mysql_free_result($result);
    }
  }
  

?>
<head>
<title>.:: Ficha de Cliente ::.</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="css/blueprint/screen.css" media="screen, projection" />
<link rel="stylesheet" type="text/css" href="css/blueprint/print.css" media="print" />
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
	font-size:11px;
}

legend { padding-top:0px; padding-bottom:0px; font-size:10px;}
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
<body>
<div style="width:615px; border:thin; text-align:center; margin:0 auto 0 auto;">

<table cellpadding="2px" border="0" width="600px" style="text-align:center; margin:0 auto 0 auto;" >
	<tr>
		<td colspan=2 style="font-size:18px; padding-bottom:10px; padding-left:0px;" class="left"><b>Ficha de Cliente</b></td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Nombres</legend><span><?php echo $d_nomcli; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>Fecha de nacimiento</legend><span><?php echo $d_feccli; ?></span></fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Apellidos</legend><span><?php echo $d_apecli; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>Direcci&oacute;n</legend><span><?php echo $d_dircli; ?></span></fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Documento de identidad</legend><span><?php echo $d_nomdoc.' - '.$d_doccli; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>Tel&eacute;fono Fijo</legend><span><?php echo $d_telcli; ?></span></fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Regi&oacute;n</legend><span><?php echo $d_nomdepa; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>M&oacute;vil</legend><span><?php echo $d_movcli; ?></span></fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Provincia</legend><span><?php echo $d_nomprov; ?></span></fieldset>
		</td>
		<td>
			<fieldset class="fsdos"><legend>Email</legend><span><?php echo $d_maicli; ?></span></fieldset>
		</td>
	</tr>
	<tr>
		<td>
			<fieldset class="fsdos"><legend>Distrito</legend><span><?php echo $d_nomdist; ?></span></fieldset>
		</td>
		<td>
			&nbsp;
		</td>
	</tr>
</table>
</div>
<br />
<br />
</body>
<script>
window.print();	
</script>
</html>