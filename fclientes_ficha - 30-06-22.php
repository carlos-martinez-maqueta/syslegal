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
		$d_estcli= $row['estcli'];
		$d_feccli= pfecha($row['feccli']);
		$d_maicli= $row['maicli'];
		$d_precli= $row['precli'];
		$d_tippro= $row['tippro'];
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
		$d_idecli= '';
		$d_nomcli= '';
		$d_apecli= '';
		$d_tipcli= '';
		$d_dnicli= '';
		$d_doccli= '';
		$d_dircli= '';
		$d_depcli= '';
		$d_procli= '';
		$d_discli= '';
		$d_telcli= '';
		$d_movcli= '';
		$d_feccli= '';
		$d_maicli= '';
		$d_precli= '';
		$d_tippro= '';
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
            'assets/components/library/propio/fclientes_ficha.js'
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
                <!-- Form -->
                <form class="form-horizontal margin-none" id="validateSubmitForm" method="get"
                autocomplete="off">
                    <!-- Widget -->
                    <div class="widget">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading">Persona Natural</h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body innerAll inner-2x">
                            <!-- Row -->
                          <div class="row innerLR">
                                <!-- Column -->
                                <div class="col-md-4">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="nombres">Nombres:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="nombres"
                                            name="nombres" type="text" value="<?php echo $d_nomcli; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="apellidos">Apellidos:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="apellidos"
                                            name="apellidos" type="text" value="<?php echo $d_apecli; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Tipo Documento:</label>
                                        <div class="col-md-8">
                                              <select class="col-md-4" style="width:190px" id="tipodoc" name="tipodoc" >
                                              <option value="0"></option>
                                              <option value="1" <?php if ($d_tipcli==1) echo "selected"; ?>>DNI</option>
                                              <option value="2" <?php if ($d_tipcli==2) echo "selected"; ?>>RUC</option>
                                              <option value="3" <?php if ($d_tipcli==3) echo "selected"; ?>>Carnet Extranjer&iacute;a</option>
                                              </select>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="carnet">Nro de documento:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="documento"
                                            name="documento" type="text" value="<?php echo $d_doccli; ?>"/>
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
// Se construye lista de clientes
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
		if ($d_depcli==$d_coddpto)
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
                                        <label class="col-md-4 control-label" for="provincia">Provincia:</label>
                                        <div class="col-md-8">
                                          <select class="col-md-4" style="width:190px"  id="provincia" name="provincia"  onchange="datosD(this.value)">
<?php
if ($d_procli>0)
{
	// ------------------------------------------------------------------
	// Se construye lista de clientes
	// ------------------------------------------------------------------
	$sql    = "select * from ubigeo where coddpto=$d_depcli and codprov<>0 and coddist=0";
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
			if ($d_codprov==$d_procli)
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
                                    <!-- // Group END -->                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="distrito">Distrito:</label>
                                        <div class="col-md-8">
                                            <select class="col-md-4" style="width:190px"  id="distrito" name="distrito" >
<?php
if ($d_procli>0)
{
	// ------------------------------------------------------------------
	// Se construye lista de clientes
	// ------------------------------------------------------------------
	$sql    = "select * from ubigeo where coddpto=$d_depcli and codprov=$d_procli and coddist<>0";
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
			if ($d_discli==$d_coddist)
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
                                   
                                </div>
                                <!-- // Column END -->
                                <!-- Column -->
                                <div class="col-md-8">
                                     <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="direccion">Domicilio:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="direccion"
                                            name="direccion" type="text" value="<?php echo $d_dircli; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->

                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >M&oacute;vil:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-mov" name="inputmask-mov" class="form-control span8" value="<?php echo $d_movcli; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Email:</label>
                                        <div class="col-md-8">
                                        <input type="email" class="form-control span8" id="email" name="email" value="<?php echo $d_maicli; ?>">
                                        </div>
                                    </div>
                                    <!-- // Group END -->   
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Pretension:</label>
                                        <div class="col-md-8">
                                              <select class="col-md-4" style="width:190px" id="precli" name="precli" >
                                              <option value="0"></option>
                                              <option value="1" <?php if ($d_precli==1) echo "selected"; ?>>Divorcio</option>
                                              <option value="2" <?php if ($d_precli==2) echo "selected"; ?>>Suma de dinero</option>
                                              </select>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                   <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Tipo de Proceso:</label>
                                        <div class="col-md-8">
                                              <select class="col-md-4" style="width:190px" id="tippro" name="tippro" >
                                              <option value="0"></option>
                                              <option value="1" <?php if ($d_tippro==1) echo "selected"; ?>>Sumarisimo</option>
                                              <option value="2" <?php if ($d_tippro==2) echo "selected"; ?>>Abreviado</option>
                                              <option value="3" <?php if ($d_tippro==3) echo "selected"; ?>>Conocimiento</option>
                                              </select>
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
<button type="button" id="btnEliFisico"   name="btnEliFisico"   class="btn btn-danger" <?php if ($r_codcli=='') echo 'disabled="disabled"'; ?> <?php echo $perfisico; ?>><i class="fa fa-check-circle"></i> Eliminar</button>
                                
<?php
if ($d_borrado!=1)
{
?>
<button type="button" id="btnEliminar" class="btn btn-danger" name="btnEliminar" <?php if ($r_codcli=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Archivar</button>
<?php
}
else
{
?>
<button type="button" id="btnRestaurar" class="btn btn-danger" name="btnRestaurar" <?php if ($r_codcli=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Restaurar</button>
<?php
}
?>
                                <button class="btn btn-primary" type="button" onClick="window.open('<?php echo $url; ?>');"><i class="fa fa-fw fa-print" ></i> Imprimir</button>
								<button type="button" id="btnCancelar" name="btnCancelar" class="btn btn-primary" onClick="cancelar();"><i class="fa fa-file"></i> Lista de Clientes</button>
                                <input type="text" class="form-control span8" id="codcli" name="codcli" style="display:none" value="<?php echo $r_codcli; ?>">
                                <input type="text" class="form-control span8" id="flgbor" name="flgbor" style="display:none" value="<?php echo $d_borrado; ?>">
                            </div>
                            <!-- // Form actions END -->
                        </div>
                    </div>
                    <!-- // Widget END -->
                </form>
                <input type="text" class="form-control span8" id="txtcodopc" name="txtcodopc" style="display:none">
                <input type="text" class="form-control span8" id="txtidereg" name="txtidereg" style="display:none">
                <!-- // Form END -->
        
<!-- vep -->
            <!--h3>Lista de Medida Cautelar</h3-->
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading --> 
					<div class="widget-head">
                        <h4 class="heading">Lista de Deudores: Persona Natural</h4>
                    </div>
					
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th class="center">No.</th>
                                    <th>Nombre</th>
                                    <th class="center">Direccion</th>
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
			$d_nomdeu= $row['nomdeu'];
			$d_apedeu= $row['apedeu'];
			$d_dirdeu= $row['dirdeu'];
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

                      <td <?php echo $celda; ?> class="center"><?php echo $fila; ?></td>				  
					  <td <?php echo $celda; ?>>
                          <strong><a href="#" onClick="VerDeudor(<?php echo $r_codcli; ?>,<?php echo $d_idedeu; ?>);" ><?php echo $d_apedeu.' '.$d_nomdeu; ?></a></strong>
                      </td>						  
                      <td <?php echo $celda; ?> class="center"><?php echo $d_dirdeu; ?></td> 
                      <td <?php echo $celda; ?> class="center">
                          <div class="btn-group btn-group-sm">
                               <a title="Editar deudor" href="#" onClick="VerDeudor(<?php echo $r_codcli; ?>,<?php echo $d_idedeu; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>

                          </div>
                       </td>
                  </tr>
<?php		
		}
	}
	mysql_free_result($result);
}

?>             
				<tr>
                      <td class="center" colspan=9>
                                <!-- Form Modal 1 -->
                                <a href="#modal-cautelar" data-toggle="modal" id="frm-cautelar" class="btn btn-primary" style="display:none"></a>
                              <!--  <a href="#modal-cautelar" data-toggle="modal" class="btn btn-primary" onClick="limpiar();" <?php echo $pergrabar; ?>><i class="fa fa-fw fa-file"></i> A&ntilde;adir fila</a>-->
								<button class="btn btn-primary" style="margin-top:15px;" type="button" onClick="AddDeudor(<?php echo $r_codcli; ?>);"><i class="fa fa-file" ></i> Nuevo</button>
				
                 
                      </td>
                  </tr>                           
                            </tbody>
                        </table>
                        <!-- // Table END -->
                        <!-- With selected actions --><!-- // With selected actions END -->
                    </div>
                </div>
                <!-- // Widget -->

<!-- vep -->    

<!-- vep -->
            <!--h3>Lista de Medida Cautelar</h3-->
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading -->
					<div class="widget-head">
                        <h4 class="heading">Lista de Deudores: Persona Jur&iacute;dica</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th class="center">No.</th> 
                                    <th>Empresa</th>
                                    <th class="center">Direccion</th>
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
	$sql    = "SELECT * FROM empresas WHERE idecli=$r_codcli order by nomemp";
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
			$d_ideemp= $row['ideemp'];
			$d_nomemp= $row['nomemp'];
			$d_diremp= $row['diremp'];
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
                      <td <?php echo $celda; ?> class="center"><?php echo $fila; ?></td>				  
					  <td <?php echo $celda; ?>>
                          <strong><a href="#" onClick="VerEmpresa(<?php echo $r_codcli; ?>,<?php echo $d_ideemp; ?>);" ><?php echo $d_nomemp; ?></a></strong>
                      </td>					  
                      <td <?php echo $celda; ?> class="center"><?php echo $d_diremp; ?></td>
                      <td <?php echo $celda; ?> class="center">
                          <div class="btn-group btn-group-sm">
                               <a title="Editar empresa" href="#" onClick="VerEmpresa(<?php echo $r_codcli; ?>,<?php echo $d_ideemp; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>

                          </div>
                       </td>			   

                  </tr>
<?php		
		}
	}
	mysql_free_result($result);
}

?>                            
               <tr>
                      <td class="center" colspan=9>
                                <!-- Form Modal 1 -->
                                <a href="#modal-cautelar" data-toggle="modal" id="frm-cautelar" class="btn btn-primary" style="display:none"></a>
                              <!--  <a href="#modal-cautelar" data-toggle="modal" class="btn btn-primary" onClick="limpiar();" <?php echo $pergrabar; ?>><i class="fa fa-fw fa-file"></i> A&ntilde;adir fila</a>-->
								<button class="btn btn-primary" style="margin-top:15px;" type="button" onClick="AddEmpresa(<?php echo $r_codcli; ?>);"><i class="fa fa-file" ></i> Nuevo</button>
				
                 
                      </td>

                  </tr>
            
                            </tbody>
                        </table>
                        <!-- // Table END -->
                        <!-- With selected actions --><!-- // With selected actions END -->
                    </div>
                </div>
                <!-- // Widget -->

<!-- vep -->     

<!-- vep -->
            <!--h3>Lista de Medida Cautelar</h3-->
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading -->  
					<div class="widget-head">
                        <h4 class="heading">Procesos</h4>
                    </div>
					
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th style="width: 1%;" class="uniformjs">
                                        No.
                                    </th>
                                    <th>Tipo Deudor</th>
                                    <th>Documento</th>
                                    <th>Deudor</th>
                                    <th>Asunto</th>
									<th>Tiene</th>
                                    <th>Expediente</th>
                                    <!--th>Gastos procesales</th-->
                                    <!--th>Doc. Cliente</th-->
                                    <th>Cliente</th>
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
$sql    = "
SELECT 1 as itmdeu, 'Persona Deudora' AS tipdeu, b.idedeu AS idedeu, b.dnideu AS docdeu, CONCAT(b.apedeu,' ',b.nomdeu) AS nomdeu, c.idecli, c.doccli, CONCAT(c.apecli,' ',c.nomcli) AS nomcli, b.mdadeu as mdadeu, b.borrado as bborrado, c.borrado as cborrado
FROM deudores b, clientes c WHERE b.idecli=c.idecli AND b.idecli=$r_codcli
UNION ALL
SELECT 2 as itmdeu, 'Empresa Deudora' AS tipdeu, b.ideemp AS idedeu, b.rucemp AS docdeu, b.nomemp AS nomdeu, c.idecli, c.doccli, CONCAT(c.apecli,' ',c.nomcli) AS nomcli, b.mdaemp as mdadeu, b.borrado as bborrado, c.borrado as cborrado
FROM empresas b, clientes c WHERE b.idecli=c.idecli AND b.idecli=$r_codcli
ORDER BY nomdeu";
}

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
			$d_itmdeu= $row['itmdeu'];
			$d_tipdeu= $row['tipdeu'];
			$d_idedeu= $row['idedeu'];
			$d_docdeu= $row['docdeu'];
			$d_nomdeu= $row['nomdeu'];
			//$d_impdeu= number_format($row['impdeu'], 2, '.', ',');
			//$d_totdeu= number_format($row['totcon'], 2, '.', ',');
			$d_idecli= $row['idecli'];
			$d_nomcli= $row['nomcli'];
			//$d_tipcli= $row['tipcli'];
			$d_doccli= $row['doccli'];
			$d_idejud= $row['idedeu'];
			//$d_mdadeu= $row['mdadeu'];
			$d_bbbbor= $row['bborrado'];
			$d_cccbor= $row['cborrado'];
			// ------------------------------------------------------------------
			// Se revisa si tiene proceso
			// ------------------------------------------------------------------
			$sql2   = "select * from proceso where tipcon=$d_itmdeu and deucon=$d_idedeu and clicon=$d_idecli";
			//echo $sql2;
			$result2= executeQuery($pdo, $sql2);
			$total2 = count(getRows($pdo, $result2));
			if($total2> 0)
				
			{
				while($row2 = mysql_fetch_array($result2))
				{
					$fila++;
					$resto = $fila % 2;
					$d_idepro= $row2['idepro'];
					$d_asupro= $row2['asupro'];
					$d_exppro= $row2['exppro'];
					$d_estbor= $row2['borrado'];
			      $tiene = 'SI';	
					if (($d_bbbbor==1) or ($d_cccbor==1) or ($d_estbor==1))
						$celda = ' style="background-color: #FAAFBA;" ';
					else
						$celda = '';
					if ($resto==0)
						echo '<tr class="selectable">';
					else
    	    	echo '<tr class="selectable selected">';
?>
                      <td <?php echo $celda; ?> class="center uniformjs">
                          <?php echo $fila; ?>
                      </td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_tipdeu; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_docdeu; ?></td>
                      <td <?php echo $celda; ?>>
                          <strong><?php echo $d_nomdeu; ?></strong>
                      </td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_asupro; ?></td>
					  <td <?php echo $celda; ?> class="center"><?php echo $tiene; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_exppro; ?></td>
                      <!--td class="left"><?php echo $d_totdeu; ?></td-->
                      <!--td class="left"><?php echo $d_doccli; ?></td-->
                      <td <?php echo $celda; ?> class="left"><strong><?php echo $d_nomcli; ?></strong></td>
                      <td <?php echo $celda; ?> class="center">
                          <div class="btn-group btn-group-sm">
                          <a title="Editar proceso judicial" href="#" onClick="VerJudicial(<?php echo $d_itmdeu; ?>,<?php echo $d_idedeu; ?>,<?php echo $d_idecli; ?>,<?php echo $d_idepro; ?>,<?php echo $d_idejud; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                          <a title="Nuevo proceso judicial"  href="#" onClick="AddJudicial(<?php echo $d_itmdeu; ?>,<?php echo $d_idedeu; ?>,<?php echo $d_idecli; ?>,<?php echo $d_idejud; ?>);" class="btn btn-success"><i class="fa fa-file"></i></a>
                          </div>
                       </td>
                  </tr>
<?php		}
			}
			else
			{
			   if (($d_bbbbor==1) or ($d_cccbor==1) or ($d_estbor==1))
			       $celda = ' style="background-color: #FAAFBA;" ';
			   else
			       $celda = '';
			   if ($resto==0)
				     echo '<tr class="selectable">';
		     else
  	     	   echo '<tr class="selectable selected">';					
				 $fila++;
				 $resto = $fila % 2;
   			 $d_idepro= '0';
			   $tiene = 'NO';
			   $d_asupro = '';
			   $d_exppro = '';
?>
                     <td <?php echo $celda; ?> class="center uniformjs">
                          <?php echo $fila; ?>
                      </td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_tipdeu; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_docdeu; ?></td>
                      <td <?php echo $celda; ?>>
                          <strong><?php echo $d_nomdeu; ?></strong>
                      </td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_asupro; ?></td>
					  <td <?php echo $celda; ?> class="center"><?php echo $tiene; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_exppro; ?></td>
                      <!--td class="left"><?php echo $d_totdeu; ?></td-->
                      <!--td class="left"><?php echo $d_doccli; ?></td-->
                      <td <?php echo $celda; ?> class="left"><strong><?php echo $d_nomcli; ?></strong></td>
                      <td <?php echo $celda; ?> class="center">
                          <div class="btn-group btn-group-sm">
                          <a title="Editar proceso judicial" href="#" onClick="VerJudicial(<?php echo $d_itmdeu; ?>,<?php echo $d_idedeu; ?>,<?php echo $d_idecli; ?>,<?php echo $d_idepro; ?>,<?php echo $d_idejud; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                          <a title="Nuevo proceso judicial"  href="#" onClick="AddJudicial(<?php echo $d_itmdeu; ?>,<?php echo $d_idedeu; ?>,<?php echo $d_idecli; ?>,<?php echo $d_idejud; ?>);" class="btn btn-success"><i class="fa fa-file"></i></a>
                          </div>
                       </td>
                  </tr>
<?php		
			}

			mysql_free_result($result2);
			// ------------------------------------------------------------------
			
		}
	}
	mysql_free_result($result);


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