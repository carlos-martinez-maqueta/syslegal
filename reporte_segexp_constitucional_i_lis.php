<?php
  include('include/config.php');
?>
<head>
<title>.:: Reporte ::.</title>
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
		<td colspan=8 style="font-size:18px; padding-bottom:10px; padding-left:0px;" class="left"><b>Reporte de Seguimiento de procesos CONSTITUCIONAL</b></td>
	</tr>

                                <tr>
									<th scope='col' class='cab'>Nº</td>
									<th scope='col' class='cab'>Cliente</td>
									<th scope='col' class='cab'>Nº expediente</td>
									<th scope='col' class='cab' width='100'>Fecha ultimo seguimiento</td>
									<th scope='col' class='cab' width='100'>Estado actual</td>
									<th scope='col' class='cab' width='100'>Dias</td>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de procesos
// ------------------------------------------------------------------
$sql    = "";
$where  = "";

if ($d_fecini <> ""  or $d_fecfin <> "" or $d_mtomin <> "" or $d_mtomax <> "" or $d_numexp <> "" or $d_numano <> "" or $d_tippro <> "" or $d_moneda <> "")
{
	if (($d_fecini <> "") and ($d_fecfin <> ""))
	{
			$fecini= explode("-",$d_fecini);
			$fecfin= explode("-",$d_fecfin);
			$fecini= $fecini[2].'-'.$fecini[1].'-'.$fecini[0];
			$fecfin= $fecfin[2].'-'.$fecfin[1].'-'.$fecfin[0];
		
	    if ($where=="")
	        $where = "(b.fecreg BETWEEN '$fecini' AND '$fecfin')";
	    else
	        $where = "$where and (b.fecreg BETWEEN '$fecini' AND '$fecfin')";
	}
	
	if ($d_mtomin <> "" and $d_mtomax <> "")
	{
	    if ($where=="")
	        $where = "(monpro>=$d_mtomin and monpro<=$d_mtomax)";
	    else
	        $where = "$where and (monpro>=$d_mtomin and monpro<=$d_mtomax)";
	}
	
	if ($d_numano <> "")
	{
	    if ($where=="")
	        $where = "(anopro like '%$d_numano%')";
	    else
	        $where = "$where and (anopro like '%$d_numano%')";
	}
	
	if ($d_numexp <> "")
	{
	    if ($where=="")
	        $where = "(exppro like '%$d_numexp%')";
	    else
	        $where = "$where and (exppro like '%$d_numexp%')";
	}

	if ($d_lispro <> "")
	{
		  $d_lispro = str_replace("|", ",", $d_lispro);
	    if ($where=="")
	        $where = "(a.tippro in ($d_lispro))";
	    else
	        $where = "$where and (a.tippro in ($d_lispro))";
	}
	
	if ($d_moneda <> "")
	{
		  if ($d_moneda!=0) 
		  {
		    if ($where=="")
		        $where = "(mdapro=$d_moneda)";
		    else
		        $where = "$where and (mdapro=$d_moneda)";
	    }
	    else
		  {
		    if ($where=="")
		        $where = "(mdapro>=0)";
		    else
		        $where = "$where and (mdapro>=0)";
	    }
	}
	
}	

if ($r_natcli<>"")
{
	if ($where<>"")	
	    $sql1 = "SELECT 'PN' as tipcli, a.idepro,a.tipcon,a.deucon,a.clicon,a.tippro,a.asupro,a.exppro,a.anopro,a.juzpro,a.dispro,a.esppro,a.de1pro,a.de2pro,a.de3pro,a.de4pro,a.de5pro,a.deupro,a.dempro,a.salpro,a.ex1pro,a.an1pro,a.ex2pro,a.an2pro,a.monpro,a.respro,a.mdapro,a.idejud,a.borrado,max(b.fecreg) as fecha,b.motivo FROM proceso a, hechos b where $where and (a.clicon in ($r_natcli)) and (a.idepro = b.idepro) and a.tippro=10 and a.borrado=0 group by a.idepro order by fecha desc";
	else
	    $sql1 = "SELECT 'PN' as tipcli, a.idepro,a.tipcon,a.deucon,a.clicon,a.tippro,a.asupro,a.exppro,a.anopro,a.juzpro,a.dispro,a.esppro,a.de1pro,a.de2pro,a.de3pro,a.de4pro,a.de5pro,a.deupro,a.dempro,a.salpro,a.ex1pro,a.an1pro,a.ex2pro,a.an2pro,a.monpro,a.respro,a.mdapro,a.idejud,a.borrado,max(b.fecreg) as fecha,b.motivo FROM proceso a, hechos b where (a.clicon in ($r_natcli)) and a.tippro=10 and a.borrado=0 group by a.idepro order by fecha desc";
}
else
{
	if ($where=="")	
	    $sql1 = "SELECT 'PN' as tipcli, a.idepro,a.tipcon,a.deucon,a.clicon,a.tippro,a.asupro,a.exppro,a.anopro,a.juzpro,a.dispro,a.esppro,a.de1pro,a.de2pro,a.de3pro,a.de4pro,a.de5pro,a.deupro,a.dempro,a.salpro,a.ex1pro,a.an1pro,a.ex2pro,a.an2pro,a.monpro,a.respro,a.mdapro,a.idejud,a.borrado, 
				(SELECT b.fecreg FROM hechos b WHERE a.idepro=b.idepro and a.tippro=10 ORDER BY b.fecreg DESC LIMIT 1) fecreg,
				(SELECT b.motivo FROM hechos b WHERE a.idepro=b.idepro and a.tippro=10 ORDER BY b.fecreg DESC LIMIT 1) motivo,
				(SELECT b.idereg FROM hechos b WHERE a.idepro=b.idepro and a.tippro=10 ORDER BY b.fecreg DESC LIMIT 1) idereg
				FROM proceso a
				WHERE a.borrado=0
				HAVING fecreg IS NOT NULL
				ORDER BY fecreg desc";
}

/*if ($r_jurcli<>"")
{
	if ($where<>"")	
	    $sql2 = "SELECT 'PJ' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg,borrado FROM jproceso where $where and (clicon in ($r_jurcli))";
	else
	    $sql2 = "SELECT 'PJ' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg,borrado FROM jproceso where clicon in ($r_jurcli)";
}
else
{
	if ($where<>"")	
	    $sql2 = "SELECT 'PJ' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg,borrado FROM jproceso where $where"; 
}*/
if (($sql1<>"") and ($sql2<>""))
{
	$sql = "($sql1) union ($sql2)";
}
else
{
	if ($sql1<>"")
	    $sql = "$sql1";
	    
	if ($sql2<>"")
	    $sql = "$sql2";
}
//echo "<br>sql1 -> $sql1";
//echo "<br>sql2 -> $sql2";
//echo "<br>sql  ->  $sql";
if ($sql<>"")
{
	$result = executeQuery($pdo, $sql);
	if (!$result) {
		die('Invalid query: ' . $sql . mysql_error());
	}
	$fila   = 0;
	$total  = count(getRows($pdo, $result));
	if($total > 0)
	{
		while($row = mysql_fetch_array($result))
		{
			$fila++;
			$resto = $fila % 2;
			$d_exppro= $row['exppro'].'-'.$row['anopro'];
			$d_juzpro= $row['juzpro'];
			$d_clicon= $row['clicon'];
			$d_tipcli= $row['tipcli'];
			$d_deucon= $row['deucon'];
			$d_tipcon= $row['tipcon'];
			$d_idepro= $row['idepro'];
			$r_borpro= $row['borrado'];
			//------------------------------------------------------
			// Nombre del cliente - demandante
			//------------------------------------------------------
			if ($d_tipcli=='PN')
			    $sqln= "select concat(nomcli,' ',apecli) as nomcli from clientes where idecli=$d_clicon";
			if ($d_tipcli=='PJ')
			    $sqln= "select nomcli from jclientes where idecli=$d_clicon";
			// echo $sqln;
			$result2 = executeQuery($pdo, $sqln);
			if (!$result2) {
				die('Invalid query: ' . $sql . mysql_error());
			}
			$total2 = count(getRows($pdo, $result2));
			if($total2 > 0)
			{
				while($row2 = mysql_fetch_array($result2))
				{
					$d_nomcli= $row2['nomcli'];
				}
				mysql_free_result($result2);
			}
			//------------------------------------------------------
			// Nombre del deudor - demandado
			//------------------------------------------------------
			$sqln    = '';
			// echo "d_tipcli->$d_tipcli<br>";
			// echo "d_tipcon->$d_tipcon<br>";
			if ($d_tipcli=='PN')
			{
					if ($d_tipcon==1) // Persona Natural
					    $sqln= "select concat(nomdeu,' ',apedeu) as nomdeu, borrado from deudores where idedeu=$d_deucon";
					if ($d_tipcon==2) // Empresa
					    $sqln= "select nomemp as nomdeu, borrado from empresas where ideemp=$d_deucon";
			}
			if ($d_tipcli=='PJ')
			{
					if ($d_tipcon==1) // Persona Natural
					    $sqln= "select concat(nomdeu,' ',apedeu) as nomdeu, borrado from jdeudores where idedeu=$d_deucon";
					if ($d_tipcon==2) // Empresa
					    $sqln= "select nomemp as nomdeu, borrado from jempresas where ideemp=$d_deucon";
			}
			// echo $sqln;
			if ($sqln<>"")
			{
			$result2 = executeQuery($pdo, $sqln);
			if (!$result2) {
				die('Invalid query: ' . $sql . mysql_error());
			}
			$total2 = count(getRows($pdo, $result2));
			if($total2 > 0)
			{
				while($row2 = mysql_fetch_array($result2))
				{
					$d_nomdeu= $row2['nomdeu'];
					$r_bordeu= $row2['borrado'];
				}
				mysql_free_result($result2);
			}
			}
			//------------------------------------------------------
			
			$d_asupro= $row['asupro'];
			$d_monpro= number_format($row['monpro'], 2, '.', ',');
			$d_mdapro= $row['mdapro'];
			if ($d_mdapro==1)
			    $d_mdapro="S/.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			if ($d_mdapro==2)
			    $d_mdapro="US$&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$d_fecreg= $row['fecreg'];
			
			$date1 = new DateTime($d_fecreg);
			$date2 = new DateTime(now);
			$diff = $date1->diff($date2);

			$d_motivo= $row['motivo'];
						
			//$d_estbor= $row['borrado'];
if (($r_borcli==1) or ($r_borpro==1) or ($r_bordeu==1))
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
    	    	echo '<tr class="selectable">';
	        else
    	    	echo '<tr class="selectable selected">';
?>
 					   
						<td class='celda' nowrap><?php echo $fila;?></td>
						<td class='celda'><?php echo $d_nomcli;?></td>
						<td class='celda' nowrap><?php echo $d_exppro;?></td>
						<td class='celda' nowrap><?php echo $d_fecreg;?></td>
						<td class='celda'><?php echo $d_motivo;?></td>
						<td class='celda' nowrap><?php echo $diff->days . ' dias ';?></td>
											   
					   
                  </tr>
<?php		
		}
	}
	mysql_free_result($result);
}	
?>                                        
                            </tbody>
                        </table>
                        <!-- // Table END -->
                        <!-- With selected actions --><!-- // With selected actions END -->
                    </div>
                </div>
                <!-- // Widget -->

<!-- vep -->            </div>
        </div>
    </div>
    <!-- // Main Container Fluid END -->
</body>
<script>
 window.print();	
</script>
</html>