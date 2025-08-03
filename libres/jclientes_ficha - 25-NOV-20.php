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
	$sql    = "select * from jclientes where idecli=".$r_codcli." order by nomcli";
	$result = executeQuery($pdo, $sql);
	$total  = count(getRows($pdo, $result));
	$row    = getRow($pdo, $result);
	if($total > 0)
	{
		$d_idecli= $row['idecli'];
		$d_nomcli= $row['nomcli'];
		$d_doccli= $row['doccli'];
		$d_dircli= $row['dircli'];
		$d_depcli= sprintf("%02d", $row['depcli']);
		$d_procli= sprintf("%02d", $row['procli']);
		$d_discli= sprintf("%02d", $row['discli']);
		$d_telcli= $row['telcli'];
		$d_maicli= $row['maicli'];
		$d_estcli= $row['estcli'];
		$d_webcli= $row['webcli'];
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
		$d_doccli= '';
		$d_dircli= '';
		$d_depcli= '';
		$d_procli= '';
		$d_discli= '';
		$d_telcli= '';
		$d_maicli= '';
		$d_webcli= '';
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
            'assets/components/library/propio/jclientes_ficha.js'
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
                            <h4 class="heading">Persona Jur&iacute;dica</h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body innerAll inner-2x">
                            <!-- Row -->
                          <div class="row innerLR">
                                <!-- Column -->
                                <div class="col-md-4">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="nombres">Empresa:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="nombres"
                                            name="nombres" type="text" value="<?php echo $d_nomcli; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="carnet">RUC:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input type="text" id="inputmask-ruc" name="inputmask-ruc" class="form-control span8" value="<?php echo $d_doccli; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="departamento">Departamento:&nbsp;*</label>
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
                                        <label class="col-md-4 control-label" for="provincia">Provincia:&nbsp;*</label>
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
                                        <label class="col-md-4 control-label" for="distrito">Distrito:&nbsp;*</label>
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
                                        <label class="col-md-4 control-label" for="direccion">Direcci&oacute;n:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="direccion"
                                            name="direccion" type="text" value="<?php echo $d_dircli; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->

                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Tel&eacute;fono fijo:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-tel" name="inputmask-tel" class="form-control span8" value="<?php echo $d_telcli; ?>"/>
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
                                        <label class="col-md-4 control-label" >WEB:</label>
                                        <div class="col-md-8">
                                        <input type="email" class="form-control span8" id="web" name="web" value="<?php echo $d_webcli; ?>">
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    
									<!--<div class="form-group">
                                         <label for="detalle" class="col-sm-4 control-label">Estudio:</label>
                                         <div class="col-md-8">
                                              <select class="col-md-4" style="width:190px" id="bestcli" name="bestcli" >
                                              <option value="0"></option>
                                              <option value="1" <?php if ($d_estcli==1) echo "selected"; ?>>Lima</option>
                                              <option value="2" <?php if ($d_estcli==2) echo "selected"; ?>>Callao</option>
											  <option value="3" <?php if ($d_estcli==3) echo "selected"; ?>>PERU RECUPERA</option>
                                              </select>
                                         </div>
                                    </div>-->
                                    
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
<button type="button" id="btnEliminar" class="btn btn-danger" name="btnEliminar" <?php if ($r_codcli=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Borrar</button>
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
            <!--h3>Lista de Clientes</h3-->
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading -->
                    <div class="widget-head">
                        <h4 class="heading">Contactos</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th class="center">No.</th>
                                    <th>Nombre</th>
                                    <th class="center">Tel&eacute;fono</th>
                                    <th class="center">Anexo</th>
                                    <th>Cargo</th>
                                    <th>Email</th>
                                    <th class="center" style="width: 150px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista contactos
// ------------------------------------------------------------------



if (trim($r_codcli)!="")
{
  $sql2 = "SELECT * FROM jcontacto WHERE idecli=$r_codcli order by apecon, nomcon";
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
			$fila2++;
			$resto = $fila % 2;
			$d_idecon= $row2['idecon'];
			$d_nomcon= $row2['nomcon'];
			$d_apecon= $row2['apecon'];
			$d_telcon= $row2['telcon'];
			$d_anexon= $row2['movcon'];
			$d_carcon= $row2['carcon'];
			$d_maicon= $row2['maicon'];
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
                      <td <?php echo $celda; ?> class="center"><?php echo $fila2; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_apecon.', '.$d_nomcon; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_telcon; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_anexon; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_carcon; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_maicon; ?></td>
                      <td <?php echo $celda; ?> class="center">
                      	<a title="Ver Registro" href="#" onClick="VerRegistro(1,<?php echo $d_idecon; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                      	<a title="Eliminar" href="#" onClick="EliRegistro(1,<?php echo $d_idecon; ?>);" class="btn btn-danger"><i class="fa fa-trash-o"></i></a>
                      </td>
                  </tr>
<?php		
		}
	}
	mysql_free_result($result2);
}	
?>                                        
                  <tr>
                      <td class="center" colspan=7>
                                <!-- Form Modal 1 -->
                                <a href="#modal-login" data-toggle="modal" id="frm-login" class="btn btn-primary" style="display:none"></a>
                                <a href="#modal-login" data-toggle="modal" class="btn btn-primary" onClick="limpiar();" <?php echo $pergrabar; ?>><i class="fa fa-fw fa-file"></i> A&ntilde;adir fila</a>
                                <!-- Modal -->
                                <div class="modal fade" id="modal-login">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <!-- Modal heading -->
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" id="cerrarmodal" onClick="inicializa();" name="cerrarmodal" >&times;</button>
                                                <h3 class="modal-title">Contacto</h3>
                                            </div>
                                            <!-- // Modal heading END -->
                                            <!-- Modal body -->
                                            <div class="modal-body">
                                                <div class="innerAll">
                                                    <div class="innerLR">
                                                        <form class="form-horizontal" role="form">
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label">Nombres:</label>
                                                                <div class="col-sm-8">
                                                                    <input class="form-control" id="anombres" name="anombres" type="text" value="<?php echo $d_nomcon; ?>"/>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="motivo" class="col-sm-4 control-label">Apellidos:</label>
                                                                <div class="col-sm-8">
                                                                     <input class="form-control" id="aapellidos" name="aapellidos" type="text" value="<?php echo $d_apecon; ?>"/>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="detalle" class="col-sm-4 control-label">Tel&eacute;fono fijo:&nbsp;*:</label>
                                                                <div class="col-sm-8">
                                                                    <input type="text" id="atelefono" name="atelefono" class="form-control span8" value="<?php echo $d_telcon; ?>"/>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="detalle" class="col-sm-4 control-label">Anexo:</label>
                                                                <div class="col-sm-8">
																																		<input type="text" id="aanexo" name="aanexo" class="form-control span8" value="<?php echo $d_anecon; ?>"/>                            
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="motivo" class="col-sm-4 control-label">M&oacute;vil:</label>
                                                                <div class="col-sm-8">
																																	<input type="text" id="amovil" name="amovil" class="form-control span8" value="<?php echo $d_movcon; ?>"/>
																																</div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="motivo" class="col-sm-4 control-label">Cargo en la empresa:</label>
                                                                <div class="col-sm-8">
																																	<input class="form-control" id="acargo" name="acargo" type="text" value="<?php echo $d_carcon; ?>"/>
																																</div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="motivo" class="col-sm-4 control-label">Email:</label>
                                                                <div class="col-sm-8">
																																	<input type="email" class="form-control span8" id="aemail" name="aemail" value="<?php echo $d_maicon; ?>">
																																</div>
                                                            </div>
                                                            <div class="form-group">
                                                                <div class="col-sm-offset-2 col-sm-8">
                                                                    <button type="button" class="btn btn-save" id="botonSubidor" onclick="regContacto();">Grabar</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- // Modal body END -->
                                        </div>
                                    </div>
                                </div>
                                <!-- // Modal END -->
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
                        <h4 class="heading">Representantes Legales</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th class="center">No.</th>
                                    <th>No. Documento</th>
                                    <th>Nombres</th>
                                    <th class="center">Tel&eacute;fono</th>
                                    <th class="center">Anexo</th>
                                    <th class="right">Email</th>
                                    <th class="center" style="width: 150px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de representantes
// ------------------------------------------------------------------

if (trim($r_codcli)!="")
{
	$sql    = "SELECT * FROM jrepresenta where idecli=$r_codcli";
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
			$d_iderep= $row['iderep'];
			$d_docrep= $row['docrep'];
			$d_nomrep= $row['nomrep'].' '.$row['aperep'];
			$d_telrep= $row['telrep'];
			$d_anerep= $row['anerep'];
			$d_mairep= $row['mairep'];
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
                      <td <?php echo $celda; ?> class="center"><?php echo $d_iderep; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_docrep; ?></td>
                      <td <?php echo $celda; ?>>
                          <strong><?php echo $d_nomrep; ?></strong>
                      </td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_telrep; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_anerep; ?></td>
                      <td <?php echo $celda; ?> class="right"><?php echo $d_mairep; ?></td>
                      <td <?php echo $celda; ?> class="center">
                          <div class="btn-group btn-group-sm">
                      	<a title="Ver Registro" href="#" onClick="VerRegistro(2,<?php echo $d_iderep; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                      	<a title="Eliminar" href="#" onClick="EliRegistro(2,<?php echo $d_iderep; ?>);" class="btn btn-danger"><i class="fa fa-trash-o"></i></a>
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
                      <td class="center" colspan=7>
                                <!-- Form Modal 1 -->
                                <a href="#modal-cautelar" data-toggle="modal" id="frm-cautelar" class="btn btn-primary" style="display:none"></a>
                                <a href="#modal-cautelar" data-toggle="modal" class="btn btn-primary" onClick="limpiar();" <?php echo $pergrabar; ?>><i class="fa fa-fw fa-file"></i> A&ntilde;adir fila</a>
                                <!-- Modal -->
                                <div class="modal fade" id="modal-cautelar">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <!-- Modal heading -->
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" id="cerrarmodal3"  onClick="inicializa();" name="cerrarmodal3" >&times;</button>
                                                <h3 class="modal-title">Representante Legal</h3>
                                            </div>
                                            <!-- // Modal heading END -->
                                            <!-- Modal body -->
                                            <div class="modal-body">
                                                <div class="innerAll">
                                                    <div class="innerLR">
                                                        <form class="form-horizontal" role="form">
                                                            <div class="form-group">
                                                                <label class="col-sm-4 control-label">Nombres:</label>
                                                                <div class="col-sm-8">
                                                                    <input class="form-control" id="bnombres" name="bnombres" type="text" value="<?php echo $d_nomrep; ?>"/>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="motivo" class="col-sm-4 control-label">Apellidos:</label>
                                                                <div class="col-sm-8">
                                                                     <input class="form-control" id="bapellidos" name="bapellidos" type="text" value="<?php echo $d_aperep; ?>"/>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="detalle" class="col-sm-4 control-label">Tipo Documento:</label>
                                                                <div class="col-sm-8">
                                              <select class="col-md-4" style="width:190px" id="btipodoc" name="btipodoc" >
                                              <option value="0"></option>
                                              <option value="1" <?php if ($d_tiprep==1) echo "selected"; ?>>DNI</option>
                                              <option value="2" <?php if ($d_tiprep==2) echo "selected"; ?>>RUC</option>
                                              <option value="3" <?php if ($d_tiprep==3) echo "selected"; ?>>Carnet Extranjer&iacute;a</option>
                                              </select>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="detalle" class="col-sm-4 control-label">Nro Documento:</label>
                                                                <div class="col-sm-8">
																																		<input class="form-control" id="bdocumento" name="bdocumento" type="text" value="<?php echo $d_docrep; ?>"/>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="motivo" class="col-sm-4 control-label">Tel&eacute;fono fijo:</label>
                                                                <div class="col-sm-8">
																																	<input type="text" id="btelefono" name="btelefono" class="form-control span8" value="<?php echo $d_telrep; ?>"/>
																																</div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="motivo" class="col-sm-4 control-label">Anexo:</label>
                                                                <div class="col-sm-8">
																																	<input type="text" id="banexo" name="banexo" class="form-control span8" value="<?php echo $d_anerep; ?>"/>
																																</div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="motivo" class="col-sm-4 control-label">M&oacute;vil:</label>
                                                                <div class="col-sm-8">
																																	<input type="text" id="bmovil" name="bmovil" class="form-control span8" value="<?php echo $d_movrep; ?>"/>
																																</div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="motivo" class="col-sm-4 control-label">Email:</label>
                                                                <div class="col-sm-8">
																																	<input type="email" class="form-control span8" id="bemail" name="bemail" value="<?php echo $d_mairep; ?>">
																																</div>
                                                            </div>
                                                            <div class="form-group">
                                                                <div class="col-sm-offset-2 col-sm-8">
                                                                    <button type="button" class="btn btn-save" id="botonSubidor2" onclick="regRepresenta();">Grabar</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- // Modal body END -->
                                        </div>
                                    </div>
                                </div>
                                <!-- // Modal END -->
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
                                    <th>RUC</th>
                                    <th>Empresa</th>
                                    <th class="center">Gerente</th>
                                    <th class="center">Tel&eacute;fono</th>
                                    <th class="left">Moneda</th>
                                    <th class="right">Deuda</th>
                                    <th class="right">Total</th>
                                    <th class="center" style="width: 150px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de jclientes
// ------------------------------------------------------------------
if (trim($r_codcli)!="")
{
	$sql    = "SELECT * FROM jempresas WHERE idecli=$r_codcli order by nomemp";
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
			$d_rucemp= $row['rucemp'];
			$d_nomemp= $row['nomemp'];
			$d_genemp= $row['genemp'];
			$d_telemp= $row['telemp'];
			$d_impemp= number_format($row['impemp'], 2, '.', ',');
			$d_totemp= number_format($row['totemp'], 2, '.', ',');
			$d_mdaemp= $row['mdaemp'];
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
                      <td <?php echo $celda; ?> class="center"><?php echo $d_ideemp; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_rucemp; ?></td>	  					  
		  			  <td <?php echo $celda; ?>>
                          <strong><a href="#" onClick="VerEmpresa(<?php echo $r_codcli; ?>,<?php echo $d_ideemp; ?>);" ><?php echo $d_nomemp; ?></a></strong>
                      </td>					  
                      <td <?php echo $celda; ?> class="center"><?php echo $d_genemp; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_telemp; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php if ($d_mdaemp==1) echo "S/."; if ($d_mdaemp==2) echo "US$"; ?></td>
                      <td <?php echo $celda; ?> class="right"><?php echo $d_impemp; ?></td>
                      <td <?php echo $celda; ?> class="right"><?php echo $d_totemp; ?></td>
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
                        <h4 class="heading">Lista de Deudores: Persona Natural</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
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
	$sql    = "SELECT * FROM jdeudores WHERE idecli=$r_codcli order by apedeu, nomdeu";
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
                      <td <?php echo $celda; ?> class="center"><?php echo $d_idedeu; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_dnideu; ?></td>
     				  <td <?php echo $celda; ?>>
                          <strong><a href="#" onClick="VerDeudor(<?php echo $r_codcli; ?>,<?php echo $d_idedeu; ?>);" ><?php echo $d_apedeu.' '.$d_nomdeu; ?></a></strong>
                      </td>					  
                      <td <?php echo $celda; ?> class="center"><?php echo $d_teldeu; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_movdeu; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php if ($d_mdadeu==1) echo "Nuevos Soles"; if ($d_mdadeu==2) echo "D&oacute;lares"; ?></td>
                      <td <?php echo $celda; ?> class="right"><?php echo $d_impdeu; ?></td>
                      <td <?php echo $celda; ?> class="right"><?php echo $d_totdeu; ?></td>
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
                                    <th>No. Documento</th>
                                    <th>Nombre Deudor</th>
                                    <th>Tiene proceso</th>
                                    <th>Moneda</th>
                                    <th class="right">Deuda</th>
                                    <!--th>Gastos procesales</th-->
                                    <!--th>Doc. Cliente</th-->
                                    <th>Nombre Cliente</th>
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
SELECT 2 as itmdeu, 'Empresa Deudora' AS tipdeu, a.tipcon, a.idecon, a.deucon AS idedeu, b.rucemp AS docdeu, b.nomemp AS nomdeu, c.idecli, c.doccli, c.nomcli AS nomcli, a.md1con, a.impcon, b.mdaemp as mdadeu, a.borrado as aborrado, b.borrado as bborrado, c.borrado as cborrado
FROM jconciliacion a, jempresas b, jclientes c WHERE a.tipcon=2 AND a.deucon=b.ideemp AND b.idecli=c.idecli AND b.idecli=$r_codcli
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
			$d_impdeu= number_format($row['impcon'], 2, '.', ',');
			//$d_totdeu= number_format($row['totcon'], 2, '.', ',');
			$d_idecli= $row['idecli'];
			$d_nomcli= $row['nomcli'];
			//$d_tipcli= $row['tipcli'];
			$d_doccli= $row['doccli'];
			$d_idejud= $row['idecon'];
			$d_mdadeu= $row['mdadeu'];
			$d_aaabor= $row['aborrado'];
			$d_bbbbor= $row['bborrado'];
			$d_cccbor= $row['cborrado'];
			// ------------------------------------------------------------------
			// Se revisa si tiene proceso
			// ------------------------------------------------------------------
			$sql2   = "select * from jproceso where tipcon=$d_itmdeu and deucon=$d_idedeu and clicon=$d_idecli and idejud=$d_idejud";
			$result2= executeQuery($pdo, $sql2);
			$total2 = count(getRows($pdo, $result2));
			if($total2> 0)
			{
				 while($row2 = mysql_fetch_array($result2))
				 {
						$fila++;
						$resto = $fila % 2;
				    $d_idepro= $row2['idepro'];
				    $d_estbor= $row2['borrado'];
						$d_impdeu= number_format($row2['monpro'], 2, '.', ',');
						$d_mdadeu= $row2['mdapro'];
			      $tiene = 'SI';
						if (($d_aaabor==1) or ($d_bbbbor==1) or ($d_cccbor==1) or ($d_estbor==1))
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
                      <td <?php echo $celda; ?> class="left"><?php echo $tiene; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php if ($d_mdadeu==1) echo "S/."; else echo "US$"; ?></td>
                      <td <?php echo $celda; ?> class="right"><?php echo $d_impdeu; ?></td>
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
				 if (($d_aaabor==1) or ($d_bbbbor==1) or ($d_cccbor==1) or ($d_estbor==1))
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
?>
                      <td <?php echo $celda; ?> class="center uniformjs">
                          <?php echo $fila; ?>
                      </td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_tipdeu; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_docdeu; ?></td>
                      <td <?php echo $celda; ?>>
                          <strong><?php echo $d_nomdeu; ?></strong>
                      </td>
                      <td <?php echo $celda; ?> class="left"><?php echo $tiene; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php if ($d_mdadeu==1) echo "S/."; else echo "US$"; ?></td>
                      <td <?php echo $celda; ?> class="right"><?php echo $d_impdeu; ?></td>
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