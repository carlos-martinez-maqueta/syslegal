<?php
  include('include/config.php');
?>
<head>
<title>.:: Listado de Clientes ::.</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="css/estilos.css" />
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
<div style="width:900px; border:thin; text-align:left;" align="left">
<table cellpadding="2px" border="1" width="900px" style="text-align:center; margin:0 auto 0 auto;" align="left">
	<tr>
		<td colspan=7 style="font-size:18px; padding-bottom:10px; padding-left:0px;" class="left"><b>Listado de Clientes</b></td>
	</tr>
<tr>
<th scope='col' class='cab'>Nº</td>
<th scope='col' class='cab'>DNI</td>
<th scope='col' class='cab' width='80'>Nombres</td>
<th scope='col' class='cab' width='80'>Tel&eacute;fono</td>
<th scope='col' class='cab' width='80'>M&oacute;vil</td>
<th scope='col' class='cab' width='80'>Fecha Nacimiento</td>
<th scope='col' class='cab' width='80'>Email</td>
</tr>
<?php
	$sql    = "SELECT * FROM clientes order by apecli, nomcli";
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
			$d_idecli= $row['idecli'];
			$d_doccli= $row['doccli'];
			$d_nomcli= $row['apecli'].' '.$row['nomcli'];
			$d_telcli= $row['telcli'];
			$d_movcli= $row['movcli'];
			$d_feccli= pfecha($row['feccli']);
			$d_maicli= $row['maicli'];
			
			if ($d_idecli=='') $d_idecli='&nbsp;';
			if ($d_doccli=='') $d_doccli='&nbsp;';
			if ($d_nomcli=='') $d_nomcli='&nbsp;';
			if ($d_telcli=='') $d_telcli='&nbsp;';
			if ($d_movcli=='') $d_movcli='&nbsp;';
			if ($d_feccli=='') $d_feccli='&nbsp;';
			if ($d_maicli=='') $d_maicli='&nbsp;';
			if ($d_feccli=='00-00-0000') $d_feccli='&nbsp;';
			
			?>
<tr>
<td class='celda' nowrap><?php echo $fila;?></td>
<td class='celda' nowrap><?php echo $d_doccli;?></td>
<td class='celdai' nowrap ><?php echo $d_nomcli;?></td>
<td class='celda' nowrap><?php echo $d_telcli;?></td>
<td class='celda' nowrap><?php echo $d_movcli;?></td>
<td class='celda' nowrap><?php echo $d_feccli;?></td>
<td class='celda' nowrap><?php echo $d_maicli;?></td>
</tr>
		
			<?php

		}
	}
	mysql_free_result($result);
  

?>


</table>
</div>
<br />
<br />
</body>
<script>
 window.print();	
</script>
</html>