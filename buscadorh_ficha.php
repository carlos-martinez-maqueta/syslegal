<?php
// //header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
?>
<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 sidebar sidebar-collapse"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 sidebar sidebar-collapse"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 sidebar sidebar-collapse"> <![endif]-->
<!--[if gt IE 8]> <html class="ie sidebar sidebar-collapse"> <![endif]-->
<!--[if !IE]><!-->
<html>
<!-- <![endif]-->
<?php
include("cabecera.php");
$url      = $_SERVER["REQUEST_URI"];
$filename = explode(".",basename($url));
$url      = $filename[0].'_i.'.$filename[1];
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
// ------------------------------------------------------------------
// Se recupera fecha de creación del deudor y se arma folio
// ------------------------------------------------------------------
if (($d_deucon!='') and ($d_tipcon!=''))
{
	if ($d_tipcon==1)
	    $sql= "select feccre from jdeudores where idedeu=$d_deucon";
	else
	    $sql= "select feccre from jempresas where ideemp=$d_deucon";
	$result = executeQuery($pdo, $sql);
	$total  = count(getRows($pdo, $result));
	$row    = getRow($pdo, $result);
	if($total > 0)
		$numfolio= pfolio($row['feccre'],$d_deucon);
		
	mysql_free_result($result);
}
	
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
    <title>.:: Expediente ::.</title>
    <!-- Meta -->
    <!--meta charset="iso-8859-1"-->
    
<!--meta http-equiv="X-UA-Compatible" content="IE=edge"-->
<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimum-scale=1.0, maximum-scale=1.0">
    <!-- 
	**********************************************************
	In development, use the LESS files and the less.js compiler
	instead of the minified CSS loaded by default.
	**********************************************************
	<link rel="stylesheet/less" href="assets/less/admin/module.admin.stylesheet-complete.sidebar_type.collapse.less" />
	-->
    <!--[if lt IE 9]><link rel="stylesheet" href="assets/components/library/bootstrap/css/bootstrap.min.css" /><![endif]-->
    <link rel="stylesheet" href="assets/css/admin/module.admin.stylesheet-complete.sidebar_type.collapse.min.css"
    />
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
    <script src="assets/components/plugins/ajaxify/script.min.js?v=v1.0.3-rc2&sv=v0.0.1.1"></script>
    <script>
    var App = {};
    </script>
    <script data-id="App.Scripts">
    App.Scripts = {
        /* CORE scripts always load first; */
        core: [
            'assets/components/library/jquery/jquery.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/library/modernizr/modernizr.js?v=v1.0.3-rc2&sv=v0.0.1.1'
        ],
        /* PLUGINS_DEPENDENCY always load after CORE but before PLUGINS; */
        plugins_dependency: [
            'assets/components/library/bootstrap/js/bootstrap.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/library/jquery/jquery-migrate.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/editors/wysihtml5/assets/lib/js/wysihtml5-0.3.0_rc2.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/library/propio/buscadorlp_ficha.js'
        ],
        /* PLUGINS always load after CORE and PLUGINS_DEPENDENCY, but before the BUNDLE / initialization scripts; */
        plugins: [
            'assets/components/plugins/nicescroll/jquery.nicescroll.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/plugins/breakpoints/breakpoints.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/plugins/ajaxify/davis.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/plugins/ajaxify/jquery.lazyjaxdavis.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/plugins/preload/pace/pace.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/validator/assets/customform-validator.init.js?v=v1.0.3-rc2',
            'assets/components/common/forms/elements/bootstrap-switch/assets/lib/js/bootstrap-switch.js?v=v1.0.3-rc2',
            'assets/components/modules/admin/modals/assets/js/bootbox.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/modules/admin/notifications/gritter/assets/lib/js/jquery.gritter.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/editors/wysihtml5/assets/lib/js/bootstrap-wysihtml5-0.0.2.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/wizards/assets/lib/jquery.bootstrap.wizard.js?v=v1.0.3-rc2',
            'assets/components/common/forms/elements/jasny-fileupload/assets/js/bootstrap-fileupload.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/bootstrap-select/assets/lib/js/bootstrap-select.js?v=v1.0.3-rc2',
            'assets/components/common/forms/elements/select2/assets/lib/js/select2.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/multiselect/assets/lib/js/jquery.multi-select.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/inputmask/assets/lib/jquery.inputmask.bundle.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/bootstrap-datepicker/assets/lib/js/bootstrap-datepicker.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/bootstrap-timepicker/assets/lib/js/bootstrap-timepicker.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/colorpicker-farbtastic/assets/js/farbtastic.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/plugins/less-js/less.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/modules/admin/charts/flot/assets/lib/excanvas.js?v=v1.0.3-rc2',
            'assets/components/plugins/browser/ie/ie.prototype.polyfill.js?v=v1.0.3-rc2&sv=v0.0.1.1'
        ],
        /* The initialization scripts always load last and are automatically and dynamically loaded when AJAX navigation is enabled; */
        bundle: [
            'assets/components/plugins/ajaxify/ajaxify.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/plugins/preload/pace/preload.pace.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/core/js/animations.init.js?v=v1.0.3-rc2',
            'assets/components/common/forms/validator/assets/customform-validator.init.js?v=v1.0.3-rc2',
            'assets/components/common/forms/elements/bootstrap-switch/assets/custom/js/bootstrap-switch.init.js?v=v1.0.3-rc2',
            'assets/components/common/forms/elements/fuelux-checkbox/fuelux-checkbox.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/modules/admin/modals/assets/js/modals.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/modules/admin/notifications/gritter/assets/custom/js/gritter.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/editors/wysihtml5/assets/custom/wysihtml5.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/wizards/assets/custom/js/form-wizards.init.js?v=v1.0.3-rc2',
            'assets/components/common/forms/elements/fuelux-radio/fuelux-radio.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/button-states/button-loading/assets/js/button-loading.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/bootstrap-select/assets/custom/js/bootstrap-select.init.js?v=v1.0.3-rc2',
            'assets/components/common/forms/elements/select2/assets/custom/js/select2.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/multiselect/assets/custom/js/multiselect.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/inputmask/assets/custom/inputmask.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/bootstrap-datepicker/assets/custom/js/bootstrap-datepicker.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/bootstrap-timepicker/assets/custom/js/bootstrap-timepicker.init.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/elements/colorpicker-farbtastic/assets/js/colorpicker-farbtastic.init.js?v=v1.0.3-rc2',
            'assets/components/core/js/sidebar.main.init.js?v=v1.0.3-rc2',
            'assets/components/core/js/sidebar.collapse.init.js?v=v1.0.3-rc2',
            'assets/components/core/js/core.init.js?v=v1.0.3-rc2'
        ]
    };
    </script>
    <script>
    $script(App.Scripts.core, 'core');
    $script.ready(['core'], function()
    {
        $script(App.Scripts.plugins_dependency, 'plugins_dependency');
    });
    $script.ready(['core', 'plugins_dependency'], function()
    {
        $script(App.Scripts.plugins, 'plugins');
    });
    $script.ready(['core', 'plugins_dependency', 'plugins'], function()
    {
        $script(App.Scripts.bundle, 'bundle');
    });
    </script>
    <script>
    if ( /*@cc_on!@*/ false && document.documentMode === 10)
    {
        document.documentElement.className += ' ie ie10';
    }
    </script>
</head>
<body class="scripts-async">
    <!-- Main Container Fluid -->
    <div class="container-fluid menu-hidden">
<?php
include("topmenu.php");
?>

            <!-- // END navbar -->
            
            <!--h3>Buscador</h3-->

<div class="innerLR">
                <!-- Form -->
                <form class="form-horizontal margin-none" id="validateSubmitForm" method="get"
                autocomplete="off">
                    <!-- Widget -->
                    <div class="widget">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading">Reporte de Expediente<?php if ($numfolio!='') echo $numfolio; ?></h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body innerAll inner-2x">
                            <!-- Row -->
                          <div class="row innerLR">
                                <!-- Column -->
                                <div class="col-md-4">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="idepro">Cliente:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="nomjuz" name="nomjuz" type="text" value="<?php echo $r_nomcli; ?>" disabled="disabled"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="numexp"><?php echo $r_tipcli; ?>:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="nomdis" name="nomdis" type="text" value="<?php echo $r_doccli; ?>" disabled="disabled"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="tipcli">Expediente No:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="numexp" name="numexp" type="text" value="<?php echo $d_exppro.'-'.$d_anopro; ?>" disabled="disabled"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                   
                                </div>
                                <!-- // Column END -->
                                <!-- Column -->
                                <div class="col-md-8">


                                </div>
                                <!-- // Column END -->
                          </div>
                            <!-- // Row END -->
                            <!-- Row -->
                            <div class="separator"></div>
                            <!-- Form actions -->
                            <div class="form-actions">
                                <button class="btn btn-success" type="button" onClick="window.open('<?php echo $url; ?>');"><i class="fa fa-fw fa-print" ></i> Imprimir</button>
                                <input type="text" class="form-control span8" id="codcli" name="codcli" style="display:none" value="<?php echo $r_codcli; ?>">
                                <input type="text" class="form-control span8" id="numtip" name="numtip" style="display:none" value="<?php echo $fila; ?>">
                                <input type="text" class="form-control span8" id="tippro" name="tippro" style="display:none" value="<?php echo $d_tippro; ?>">
                                <input type="text" class="form-control span8" id="idepro" name="idepro" style="display:none" value="<?php echo $d_idepro; ?>">
                                <input type="text" class="form-control span8" id="idecon" name="idecon" style="display:none" value="<?php echo $d_idecon; ?>">
                            </div>
                            <!-- // Form actions END -->
                        </div>
                    </div>
                    <!-- // Widget END -->
                </form>
                <!-- // Form END -->
<!-- vep -->
            <!--h3>Lista de Clientes</h3-->
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading -->
                    <div class="widget-head">
                        <h4 class="heading">Pagos Etapa Conciliaci&oacute;n</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th class="center">Fecha</th>
                                    <th class="center">Moneda</th>
                                    <th class="center">Monto</th>
                                </tr>
                            </thead>
                            <tbody>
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
					$resto = $fila % 2;
					$d_aaabor= $row4['aborrado'];
					$d_bbbbor= $row4['bborrado'];
if (($d_aaabor==1) or ($d_bbbbor==1))
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f02con'];
			$d_monto= $row4['i02con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f03con'];
			$d_monto= $row4['i03con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f04con'];
			$d_monto= $row4['i04con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f05con'];
			$d_monto= $row4['i05con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f06con'];
			$d_monto= $row4['i06con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f07con'];
			$d_monto= $row4['i07con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f08con'];
			$d_monto= $row4['i08con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f09con'];
			$d_monto= $row4['i09con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f10con'];
			$d_monto= $row4['i10con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f11con'];
			$d_monto= $row4['i11con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f12con'];
			$d_monto= $row4['i12con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f13con'];
			$d_monto= $row4['i13con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f14con'];
			$d_monto= $row4['i14con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f15con'];
			$d_monto= $row4['i15con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f16con'];
			$d_monto= $row4['i16con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f17con'];
			$d_monto= $row4['i17con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f18con'];
			$d_monto= $row4['i18con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f19con'];
			$d_monto= $row4['i19con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f20con'];
			$d_monto= $row4['i20con'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

		}
	}
	mysql_free_result($result4);
}	
?>                                        
                            </tbody>
                        </table>
                        <!-- // Table END -->
                        <!-- With selected actions --><!-- // With selected actions END -->
                    </div>
                </div>
                <!-- // Widget -->

<!-- vep -->            

<!-- vep -->
            <!--h3>Lista de Clientes</h3-->
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading -->
                    <div class="widget-head">
                        <h4 class="heading">Pagos Etapa Judicial</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th class="center">Fecha</th>
                                    <th class="center">Moneda</th>
                                    <th class="center">Monto</th>
                                </tr>
                            </thead>
                            <tbody>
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
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
		?>
	        <td <?php echo $celda; ?> class="center"><?php echo $d_fecha ; ?></td>
	        <td <?php echo $celda; ?> class="center"><?php echo $d_moneda; ?></td>
		      <td <?php echo $celda; ?> class="center"><?php echo $d_monto ; ?></td>
		      </tr>
		 <?php
			}

			$d_fecha= $row4['f02jud'];
			$d_monto= $row4['i02jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		?>
	        <td <?php echo $celda; ?> class="center"><?php echo $d_fecha ; ?></td>
	        <td <?php echo $celda; ?> class="center"><?php echo $d_moneda; ?></td>
		      <td <?php echo $celda; ?> class="center"><?php echo $d_monto ; ?></td>
		      </tr>
		 <?php
			}

			$d_fecha= $row4['f03jud'];
			$d_monto= $row4['i03jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f04jud'];
			$d_monto= $row4['i04jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f05jud'];
			$d_monto= $row4['i05jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f06jud'];
			$d_monto= $row4['i06jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f07jud'];
			$d_monto= $row4['i07jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f08jud'];
			$d_monto= $row4['i08jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f09jud'];
			$d_monto= $row4['i09jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f10jud'];
			$d_monto= $row4['i10jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f11jud'];
			$d_monto= $row4['i11jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f12jud'];
			$d_monto= $row4['i12jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f13jud'];
			$d_monto= $row4['i13jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f14jud'];
			$d_monto= $row4['i14jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f15jud'];
			$d_monto= $row4['i15jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f16jud'];
			$d_monto= $row4['i16jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f17jud'];
			$d_monto= $row4['i17jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f18jud'];
			$d_monto= $row4['i18jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}
              
			$d_fecha= $row4['f19jud'];
			$d_monto= $row4['i19jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

			$d_fecha= $row4['f20jud'];
			$d_monto= $row4['i20jud'];
			if (($d_monto!=0) and ($d_monto!=''))
			{
					$fila++;
					$resto = $fila % 2;
					$d_estbor= $row4['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
	    	    	echo '<tr class="selectable">';
	        else
	    	    	echo '<tr class="selectable selected">';
		
	        echo '<td '.$celda.' class="center">'.$d_fecha.'</td>';
	        echo '<td '.$celda.' class="center">'.$d_moneda.'</td>';
		      echo '<td '.$celda.' class="center">'.$d_monto.'</td>';
		      echo '</tr>';
			}

		}
	}
	mysql_free_result($result4);
}	
?>                                        
                            </tbody>
                        </table>
                        <!-- // Table END -->
                        <!-- With selected actions --><!-- // With selected actions END -->
                    </div>
                </div>
                <!-- // Widget -->

<!-- vep -->            
            <!--h3>Lista de Seguimiento al Cliente</h3-->
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading -->
                    <div class="widget-head">
                        <h4 class="heading">Hechos relevantes</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th class="center" style="width:200px">Fecha</th>
                                    <th class="center">Gesti&oacute;n realizada</th>
                                    <th class="center">Gesti&oacute;n futura</th>
                                    <th class="center">Autor</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de seguimiento
// ------------------------------------------------------------------

$sql2 = "select a.ideges, a.fecreg, a.gesres, a.gesfut, b.Usu_Des as autor from gestion a, usuarios b where tippro=$d_tippro and idepro=$d_idepro and a.autor=b.Usu_Cod order by a.fecreg desc";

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
			$resto = $fila % 2;
			$d_ideges= $row2['ideges'];
			$d_fecreg= pfecha($row2['fecreg']);
			$d_gesres= $row2['gesres'];
			$d_gesfut= $row2['gesfut'];
			$d_autor = $row2['autor'];
			$d_estbor= $row2['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
    	    	echo '<tr class="selectable">';
	        else
    	    	echo '<tr class="selectable selected">';
?>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_fecreg; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_gesres; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_gesfut; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_autor; ?></td>
                  </tr>
<?php		
		}
	}
	mysql_free_result($result2);
}	
?>                                        
                            </tbody>
                        </table>
                        <!-- // Table END -->
                        <!-- With selected actions --><!-- // With selected actions END -->
                    </div>
                </div>
                <!-- // Widget -->

<!-- vep -->            

</div>
        </div>
    </div>
    <!-- // Main Container Fluid END -->
</body>
</html>