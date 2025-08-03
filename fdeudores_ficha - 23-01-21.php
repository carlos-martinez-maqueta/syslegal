<?php
//header('Content-type: text/html; charset=iso-8859-1');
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
$r_coddeu = $_REQUEST["v_coddeu"];    // ID de deudor
$r_codcli = $_REQUEST["v_codcli"];    // ID de cliente
$r_dnideu = $_REQUEST["v_dnideu"];    // DNI de deudor
// ------------------------------------------------------------------
// Se recupera datos del cliente
// ------------------------------------------------------------------
if ($r_codcli>0)
{
	$sql    = "select * from clientes where idecli=".$r_codcli;
	$result = executeQuery($pdo, $sql);
	$total  = count(getRows($pdo, $result));
	$row    = getRow($pdo, $result);
	if($total > 0)
	{
		$d_doccli= $row['doccli'];
		$d_nomcli= $row['nomcli'];
		$d_apecli= $row['apecli'];
	}
	mysql_free_result($result);
}
else
{
		$d_doccli= '';
		$d_nomcli= '';
		$d_apecli= '';
}
// ------------------------------------------------------------------
// Se recupera datos del deudor
// ------------------------------------------------------------------
if ($r_coddeu>0)
{
	$sql    = "select * from deudores where idedeu=".$r_coddeu;
	$result = executeQuery($pdo, $sql);
	$total  = count(getRows($pdo, $result));
	$row    = getRow($pdo, $result);
	if($total > 0)
	{
		$d_idedeu= $row['idedeu'];
		$d_idecli= $row['idecli'];
		$d_dnideu= $row['dnideu'];
		$d_nomdeu= $row['nomdeu'];
		$d_apedeu= $row['apedeu'];
		$d_depdeu= sprintf("%02d", $row['depdeu']);
		$d_prodeu= sprintf("%02d", $row['prodeu']);
		$d_disdeu= sprintf("%02d", $row['disdeu']);
		$d_dirdeu= $row['dirdeu'];
		$d_tradeu= $row['tradeu'];
		$d_teldeu= $row['teldeu'];
		$d_movdeu= $row['movdeu'];
		$d_maideu= $row['maideu'];
		$d_impdeu= $row['impdeu'];
		$d_pordeu= $row['pordeu'];
		$d_caldeu= $row['caldeu'];
		$d_valdeu= $row['valdeu'];
		$d_totdeu= $row['totdeu'];
		$d_tipcal= $row['tipcal'];
		$d_tipmda= $row['mdadeu'];
		$numfolio= pfolio($row['feccre'],$d_idedeu);
		$d_borrado=$row['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
	}
	mysql_free_result($result);
}
else
{
	if ($r_dnideu!="")
	{
		$sql    = "select * from deudores where dnideu=".$r_dnideu;
		$result = executeQuery($pdo, $sql);
		$total  = count(getRows($pdo, $result));
		$row    = getRow($pdo, $result);
		if($total > 0)
		{
			$d_idedeu= '';
			$d_idecli= '';
			$d_dnideu= $row['dnideu'];
			$d_nomdeu= $row['nomdeu'];
			$d_apedeu= $row['apedeu'];
			$d_depdeu= sprintf("%02d", $row['depdeu']);
			$d_prodeu= sprintf("%02d", $row['prodeu']);
			$d_disdeu= sprintf("%02d", $row['disdeu']);
			$d_dirdeu= $row['dirdeu'];
			$d_tradeu= $row['tradeu'];
			$d_teldeu= $row['teldeu'];
			$d_movdeu= $row['movdeu'];
			$d_maideu= $row['maideu'];
			$d_tipcal= $row['tipcal'];
			$d_feccre= $row['feccre'];
			$d_impdeu= '';
			$d_pordeu= '';
			$d_caldeu= '';
			$d_valdeu= '';
			$d_totdeu= '';
   		$d_tipmda= '';
		}
		mysql_free_result($result);
		
	}
	else
	{
		$d_idedeu= '';
		$d_idecli= '';
		$d_dnideu= '';
		$d_nomdeu= '';
		$d_apedeu= '';
		$d_depdeu= '';
		$d_prodeu= '';
		$d_disdeu= '';
		$d_dirdeu= '';
		$d_tradeu= '';
		$d_teldeu= '';
		$d_movdeu= '';
		$d_maideu= '';
		$d_pordeu= '';
		$d_caldeu= '';
		$d_valdeu= '';
		$d_totdeu= '';
		$d_impdeu= '';
		$d_tipcal= '';
 		$d_tipmda= '';
	}
}
?>
<head>
    <title>.:: Mantenimiento de Deudores ::.</title>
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
            'assets/components/library/propio/fdeudores_ficha.js'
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
            
            <h3><?php echo "Registro del Deudor: Persona Natural del Cliente [$d_apecli, $d_nomcli]"; ?></h3>

<div class="innerLR">
                <!-- Form -->
                <form class="form-horizontal margin-none" id="validateSubmitForm" method="get"
                autocomplete="off">
                    <!-- Widget -->
                    <div class="widget">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading"><?php echo "Datos del contacto con la persona deudora - Cliente [$d_doccli] - [$d_apecli, $d_nomcli]"; ?><?php if ($numfolio!='') echo $numfolio; ?></h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body innerAll inner-2x">
                            <!-- Row -->
                          <div class="row innerLR">
                                <!-- Column -->
                                <div class="col-md-4">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="dni">DNI:&nbsp;*</label>
                                        <div class="col-md-4">
                                            <input class="form-control span8" id="inputmask-dni" name="inputmask-dni" type="text"  value="<?php echo $d_dnideu; ?>"/>
                                        </div>
                                        <div class="col-md-4">
                                             <button type="button" id="btnBuscar"   name="btnBuscar"   class="btn btn-select" onClick="BuscarDeudor(<?php echo $r_codcli; ?>);"><i class="fa fa-search"></i> Buscar</button>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="nombres">Nombres:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="nombres" name="nombres" type="text" value="<?php echo $d_nomdeu; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="apellidos">Apellidos:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="apellidos"
                                            name="apellidos" type="text" value="<?php echo $d_apedeu; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="departamento">Regi&oacute;n:</label>
                                        <div class="col-md-4">
                                              <select class="col-md-4" style="width:190px" onchange="datosP(this.value)" id="departamento" name="departamento" >
                                              <option value="00"></option>
<?php
// ------------------------------------------------------------------
// Se construye lista de departamentos
// ------------------------------------------------------------------
$sql    = "select * from ubigeo where codprov=0 and coddist=0";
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
		$d_nombre = $row['nombre'];
		if ($d_depdeu==$d_coddpto)
			echo '<option value="'.$d_coddpto.'" selected>'.$d_nombre.'</option>';
		else
			echo '<option value="'.$d_coddpto.'">'.$d_nombre.'</option>';
		
	}
}
mysql_free_result($result);
?>                                        
                                            </select>
                                        </div>
                                    </div>
                                    <!-- // Group END -->

                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Provincia:</label>
                                        <div class="col-md-8">
                                          <select class="col-md-4" style="width:190px"  id="provincia" name="provincia"  onchange="datosD(this.value)">
<?php
if ($d_prodeu>0)
{
	// ------------------------------------------------------------------
	// Se construye lista de provincias
	// ------------------------------------------------------------------
	$sql    = "select * from ubigeo where coddpto=$d_depdeu and codprov<>0 and coddist=0";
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
			$d_nombre = $row['nombre'];
			if ($d_codprov==$d_prodeu)
				echo '<option value="'.$d_codprov.'" selected>'.$d_nombre.'</option>';
			else
				echo '<option value="'.$d_codprov.'">'.$d_nombre.'</option>';
			
		}
	}
	mysql_free_result($result);
}
?>                                        
                                          
                                          </select>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="distrito">Distrito:</label>
                                        <div class="col-md-8">
                                            <select class="col-md-4" style="width:190px"  id="distrito" name="distrito" >
<?php
if ($d_prodeu>0)
{
	// ------------------------------------------------------------------
	// Se construye lista de distritos
	// ------------------------------------------------------------------
	$sql    = "select * from ubigeo where coddpto=$d_depdeu and codprov=$d_prodeu and coddist<>0";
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
			$d_nombre = $row['nombre'];
			if ($d_disdeu==$d_coddist)
				echo '<option value="'.$d_coddist.'" selected>'.$d_nombre.'</option>';
			else
				echo '<option value="'.$d_coddist.'">'.$d_nombre.'</option>';
			
		}
	}
	mysql_free_result($result);
}
?>                                        
                                            </select>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="direccion">Direcci&oacute;n:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="direccion"
                                            name="direccion" type="text" value="<?php echo $d_dirdeu; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="trabajo">Direcci&oacute;n del trabajo:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="trabajo"
                                            name="trabajo" type="text" value="<?php echo $d_tradeu; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Tel&eacute;fono fijo:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-tel" name="inputmask-tel" class="form-control span8" value="<?php echo $d_teldeu; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Tel&eacute;fono M&oacute;vil:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-mov" name="inputmask-mov" class="form-control span8" value="<?php echo $d_movdeu; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Email:</label>
                                        <div class="col-md-8">
                                        <input type="email" class="form-control span8" id="email" name="email" value="<?php echo $d_maideu; ?>">
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                </div>
                                <!-- // Column END -->
                                <!-- Column -->
                                <div class="col-md-8">
                                    <!-- Group -->
                                    <div class="form-group">
                                    &nbsp;
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="">Moneda:&nbsp;*</label>
                                        <div class="col-md-8">



                                <div class="radio">
                                    <label class="radio-custom checked">
                                        <input type="radio" <?php if ($d_tipmda==1) echo 'checked="checked"'; ?> name="radiomda1" value="1">
                                        <i class="fa fa-circle-o checked"></i> Nuevos Soles</label>
                                </div>
                                <div class="radio">
                                    <label class="radio-custom">
                                        <input type="radio" <?php if ($d_tipmda==2) echo 'checked="checked"'; ?> name="radiomda1" value="2">
                                        <i class="fa fa-circle-o"></i> D&oacute;lares</label>
                                </div>

                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Deuda:&nbsp;*</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe1" onChange="recalcula();" class="form-control span8" value="<?php echo $d_impdeu; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="">Forma de c&aacute;lculo:</label>
                                        <div class="col-md-8">



                                <div class="radio">
                                    <label class="radio-custom checked">
                                        <input type="radio" <?php if ($d_tipcal==1) echo 'checked="checked"'; ?> name="radio" value="1" onClick="recalcula();">
                                        <i class="fa fa-circle-o checked"></i> Por Valor</label>
                                </div>
                                <div class="radio">
                                    <label class="radio-custom">
                                        <input type="radio" <?php if ($d_tipcal==2) echo 'checked="checked"'; ?> name="radio" value="2" onClick="recalcula();">
                                        <i class="fa fa-circle-o"></i> Por Porcentaje</label>
                                </div>

                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="inputmask-porcentaje">Porcentaje:</label>
                                        <div class="col-md-8">
                                        <input type="text" name="inputmask-porcentaje" onChange="recalcula();" id="inputmask-porcentaje" class="form-control span8" value="<?php echo $d_pordeu; ?>" />
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="inputmask-importe2">C&aacute;lculo de Porcentaje:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe2" name="inputmask-importe2" class="form-control span8" value="<?php echo $d_caldeu; ?>" disabled="disabled"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="inputmask-importe3">Valor:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe3" name="inputmask-importe3" onChange="recalcula();" class="form-control span8" value="<?php echo $d_valdeu; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="inputmask-importe4">Total:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe4" name="inputmask-importe4" class="form-control span8" value="<?php echo $d_totdeu; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                </div>
                                <!-- // Column END -->
                          </div>
                            <!-- // Row END -->
                            <!-- Row -->
                            <div class="separator"></div>
                            <!-- Form actions -->
                            <div class="form-actions">
                                <button type="button" id="btnGrabar"   name="btnGrabar"   class="btn btn-primary" onClick="grabar();" <?php echo $pergrabar; ?>><i class="fa fa-check-circle"></i> Grabar</button>
<button type="button" id="btnEliFisico"   name="btnEliFisico"   class="btn btn-danger" <?php if ($r_coddeu=='') echo 'disabled="disabled"'; ?> <?php echo $perfisico; ?>><i class="fa fa-check-circle"></i> Eliminar</button>
<?php
if ($d_borrado!=1)
{
?>
<button type="button" id="btnEliminar" class="btn btn-danger" name="btnEliminar" <?php if ($r_coddeu=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Borrar</button>
<?php
}
else
{
?>
<button type="button" id="btnRestaurar" class="btn btn-danger" name="btnRestaurar" <?php if ($r_coddeu=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Restaurar</button>
<?php
}
?>
                                <input type="text" class="form-control span8" id="txtcoddeu" name="txtcoddeu" style="display:none" value="<?php echo $r_coddeu; ?>">
                                <input type="text" class="form-control span8" id="txtcodcli" name="txtcodcli" style="display:none" value="<?php echo $r_codcli; ?>">
                                <input type="text" class="form-control span8" id="flgbor" name="flgbor" style="display:none" value="<?php echo $d_borrado; ?>">
								<button type="button" id="btnVerClientePN" name="btnVerClientePN" class="btn btn-primary" onClick="VerClientePN(<?php echo $r_codcli; ?>);"><i class="fa fa-eye"></i> Ver Cliente</button>
								<button type="button" id="btnCancelar" name="btnCancelar" class="btn btn-primary" onClick="cancelar();"><i class="fa fa-file"></i> Lista de Clientes</button>
                            </div>
                            <!-- // Form actions END -->
                        </div>
                    </div>
                    <!-- // Widget END -->
                </form>
                <!-- // Form END -->
<!-- vep -->
            <h3><?php echo "Lista de Deudores: Persona Natural del Cliente [$d_apecli, $d_nomcli]"; ?></h3>
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading -->
                    <div class="widget-head">
                        <h4><i></i> &nbsp;</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th style="width: 1%;" class="uniformjs">
                                        <input type="checkbox" />
                                    </th>
                                    <th class="center">No.</th>
                                    <th>DNI</th>
                                    <th>Nombre</th>
                                    <th class="center">Tel&eacute;fono</th>
                                    <th class="center">M&oacute;vil</th>
                                    <th class="center">Moneda</th>
                                    <th class="right">Deuda</th>
                                    <th class="right">Total</th>
                                    <th class="center" style="width: 150px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------

if (trim($r_codcli)!="")
{
	$sql    = "SELECT * FROM deudores WHERE idecli=$r_codcli order by apedeu, nomdeu";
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
			$resto = $fila % 2;
			$d_idedeu= $row['idedeu'];
			$d_dnideu= $row['dnideu'];
			$d_nomdeu= $row['nomdeu'];
			$d_apedeu= $row['apedeu'];
			$d_teldeu= $row['teldeu'];
			$d_movdeu= $row['movdeu'];
			$d_impdeu= number_format($row['impdeu'], 2, '.', ',');
			$d_totdeu= number_format($row['totdeu'], 2, '.', ',');
			$d_mdadeu= $row['mdadeu'];
			$d_estbor= $row['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
    	    	echo '<tr class="selectable">';
	        else
    	    	echo '<tr class="selectable selected">';
?>
                      <td <?php echo $celda; ?> class="center uniformjs">
                          <input type="checkbox" />
                      </td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_idedeu; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_dnideu; ?></td>
                      <td <?php echo $celda; ?>>
                          <strong><?php echo $d_apedeu.' '.$d_nomdeu; ?></strong>
                      </td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_teldeu; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_movdeu; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php if ($d_mdadeu==1) echo "Nuevos Soles"; if ($d_mdadeu==2) echo "D&oacute;lares"; ?></td>
                      <td <?php echo $celda; ?> class="right"><?php echo $d_impdeu; ?></td>
                      <td <?php echo $celda; ?> class="right"><?php echo $d_totdeu; ?></td>
                      <td <?php echo $celda; ?> class="center">
                          <div class="btn-group btn-group-sm">
                               <a title="Editar deudor" href="#" onClick="VerDeudor(<?php echo $r_codcli; ?>,<?php echo $d_idedeu; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                               <!--<a title="Nuevo deudor" href="#" onClick="AddDeudor(<?php echo $r_codcli; ?>);" class="btn btn-success"><i class="fa fa-file"></i></a>-->
                          </div>
                       </td>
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

<!-- vep -->        
          </div>
        </div>
    </div>
    <!-- // Main Container Fluid END -->
</body>
</html>