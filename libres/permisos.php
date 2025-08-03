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
$d_usucod = $_REQUEST["v_usucod"];

if (($d_usucod!="") and ($d_usucod!=0))
{
	$sql    = "SELECT * FROM usuarios where Usu_Cod=$d_usucod";
	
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
	    $r_usucod= $row['Usu_Cod'];
	    $r_usunom= $row['Usu_Nom'];
	    $r_usupwd= $row['Usu_Pwd'];
	    $r_usudes= $row['Usu_Des'];
	    $r_usumai= $row['Usu_Mai'];
	    $r_usucli= $row['Usu_Cli'];
	    $r_usuper= $row['Usu_Per'];
	    $r_usudel= $row['Del_Per'];
	    $r_usufis= $row['Fis_Per'];
	    $r_usutip= $row['Usu_Tip'];
	    $r_usuest= $row['Usu_Est'];
			if ($r_usuper<>"")
			    $d_tippro = explode("|",$r_usuper);
			if ($r_usudel<>"")
			    $d_tipdel = explode("|",$r_usudel);
			if ($r_usufis<>"")
			    $d_tipfis = explode("|",$r_usufis);
		}
	}
}
?>
<head>
    <title>.:: Permisos de Edici&oacute;n de Datos ::.</title>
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
            'assets/components/library/propio/permisos.js'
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
                            <h4 class="heading">Permisos de Edici&oacute;n de Datos</h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body innerAll inner-2x">
                            <!-- Row -->
                          <div class="row innerLR">
                                <!-- Column -->
                                <div class="col-md-4">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="usucod">C&oacute;digo:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="usucod" name="usucod" type="text" value="<?php echo $r_usucod; ?>" disabled="disabled"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="usunom">Nombre Usuario:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="usunom" name="usunom" type="text" value="<?php echo $r_usunom; ?>" />
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="usudes">Nombre Completo:</label>
                                        <div class="col-md-8">
                                        	<input class="form-control" id="usudes" name="usudes" type="text" value="<?php echo $r_usudes; ?>" />
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="usupwd">Password:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="usupwd" name="usupwd" type="text" value="<?php echo $r_usupwd; ?>" />
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Email:</label>
                                        <div class="col-md-8">
                                        	<input class="form-control" id="usumai" name="usumai" type="text" value="<?php echo $r_usumai; ?>" />
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Tipo de Usuario:</label>
                                        <div class="col-md-8">
                                              <select class="form-control" id="usutip" name="usutip" >
                                              <option value=0 >&nbsp;</option>
                                              <option value=1 <?php if ($r_usutip==1) echo "selected"; ?> >Cliente</option>
                                              <option value=2 <?php if ($r_usutip==2) echo "selected"; ?> >Peru Recupera Normal</option>
                                              <option value=3 <?php if ($r_usutip==3) echo "selected"; ?> >Peru Recupera Admin</option>
                                              </select>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Cliente:</label>
                                        <div class="col-md-8"><input class="form-control" id="usucli" name="usucli" type="text" value="<?php echo $r_usucli; ?>"/></div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="">Estado:&nbsp;*</label>
                                        <div class="col-md-8">
                                <div class="radio">
                                    <label class="radio-custom checked">
                                        <input type="radio" <?php if ($r_usuest==1) echo 'checked="checked"'; ?> name="radiousu" value="1">
                                        <i class="fa fa-circle-o checked"></i> Activo</label>
                                </div>
                                <div class="radio">
                                    <label class="radio-custom">
                                        <input type="radio" <?php if ($r_usuest==2) echo 'checked="checked"'; ?> name="radiousu" value="2">
                                        <i class="fa fa-circle-o"></i> Bloqueado</label>
                                </div>

                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                   
                                </div>
                                <!-- // Column END -->
                                <!-- Column -->
                                <div class="col-md-8">

                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Permisos de Edici&oacute;n:</label>
                                        <div class="col-md-4">
                        <select multiple id="pre-selected-options" class="multiselect" name="pre-selected-options[]">
<?php
// ------------------------------------------------------------------
// Se construye lista de tipos
// ------------------------------------------------------------------
$sql    = "select * from tablas order by destab";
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
		$d_codtab= $row['codtab'];
		$d_destab= $row['destab'];
		$d_sigtab= $row['sigtab'];
		if ($r_usuper<>"")
		{
		if (in_array($d_codtab, $d_tippro))
    		echo '<option value="elem_'.$d_codtab.'" selected>'.$d_sigtab.'</option>';
    else
    		echo '<option value="elem_'.$d_codtab.'">'.$d_sigtab.'</option>';
    }
    else
    	  echo '<option value="elem_'.$d_codtab.'">'.$d_sigtab.'</option>';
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
                                        <label class="col-md-4 control-label" >Permisos de Borrado L&oacute;gico:</label>
                                        <div class="col-md-4">
                        <select multiple id="pre-selected-options1" class="multiselect" name="pre-selected-options1[]">
<?php
// ------------------------------------------------------------------
// Se construye lista de tipos
// ------------------------------------------------------------------
$sql    = "select * from tablas order by destab";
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
		$d_codtab= $row['codtab'];
		$d_destab= $row['destab'];
		$d_sigtab= $row['sigtab'];
		if ($r_usuper<>"")
		{
		if (in_array($d_codtab, $d_tipdel))
    		echo '<option value="ele_'.$d_codtab.'" selected>'.$d_sigtab.'</option>';
    else
    		echo '<option value="ele_'.$d_codtab.'">'.$d_sigtab.'</option>';
    }
    else
    	  echo '<option value="ele_'.$d_codtab.'">'.$d_sigtab.'</option>';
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
                                        <label class="col-md-4 control-label" >Permisos de Eliminaci&oacute;n F&iacute;sica:</label>
                                        <div class="col-md-4">
                        <select multiple id="pre-selected-options2" class="multiselect" name="pre-selected-options2[]">
<?php
// ------------------------------------------------------------------
// Se construye lista de tipos
// ------------------------------------------------------------------
$sql    = "select * from tablas order by destab";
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
		$d_codtab= $row['codtab'];
		$d_destab= $row['destab'];
		$d_sigtab= $row['sigtab'];
		if ($r_usuper<>"")
		{
		if (in_array($d_codtab, $d_tipfis))
    		echo '<option value="el_'.$d_codtab.'" selected>'.$d_sigtab.'</option>';
    else
    		echo '<option value="el_'.$d_codtab.'">'.$d_sigtab.'</option>';
    }
    else
    	  echo '<option value="el_'.$d_codtab.'">'.$d_sigtab.'</option>';
	}
}
mysql_free_result($result);
?>                        	
                        </select>
                                        </div>
                                    </div>
                                    <!-- // Group END -->                                </div>
                                <!-- // Column END -->
                          </div>
                            <!-- // Row END -->
                            <!-- Row -->
                            <div class="separator"></div>
                            <!-- Form actions -->
                            <div class="form-actions">
                                <button type="button" id="btnGrabar"   name="btnGrabar"   class="btn btn-primary" onClick="grabar();" <?php echo $pergrabar; ?>><i class="fa fa-check-circle"></i> Grabar</button>
<button type="button" id="btnEliFisico"   name="btnEliFisico"   class="btn btn-danger" <?php if ($r_usucod=='') echo 'disabled="disabled"'; ?> <?php echo $perfisico; ?>><i class="fa fa-check-circle"></i> Eliminar</button>
                                <input type="text" class="form-control span8" id="usucod" name="usucod" style="display:none" value="<?php echo $r_usucod; ?>">
                                <input type="text" class="form-control span8" id="numtip" name="numtip" style="display:none" value="<?php echo $fila; ?>">
                            </div>
                            <!-- // Form actions END -->
                        </div>
                    </div>
                    <!-- // Widget END -->
                </form>
                <!-- // Form END -->
<!-- vep -->
            <h3>Lista de Usuarios</h3>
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
                                    <th class="center">No.</th>
                                    <th>Usuario</th>
                                    <th>Nombre</th>
                                    <th class="center">Mail</th>
                                    <th class="center">Cliente</th>
                                    <th class="center" style="width: 150px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------

	$sql    = "SELECT * FROM usuarios";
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
			$d_usucod= $row['Usu_Cod'];
			$d_usunom= $row['Usu_Nom'];
			$d_usudes= $row['Usu_Des'];
			$d_usumai= $row['Usu_Mai'];
			$d_usucli= $row['Usu_Cli'];
			if ($resto==0)
    	    	echo '<tr class="selectable">';
	        else
    	    	echo '<tr class="selectable selected">';
?>
                      <td class="center"><?php echo $d_usucod; ?></td>
                      <td class="left"><?php echo $d_usunom; ?></td>
                      <td class="left"><?php echo $d_usudes; ?></td>
                      <td class="center"><?php echo $d_usumai; ?></td>
                      <td class="center"><?php echo $d_usucli; ?></td>
                      <td class="center">
                          <div class="btn-group btn-group-sm">
                               <a title="Editar usuario" href="#" onClick="VerUsuario(<?php echo $d_usucod; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                               <a title="Nuevo usuario" href="#" onClick="AddUsuario();" class="btn btn-success"><i class="fa fa-file"></i></a>
                          </div>
                       </td>
                  </tr>
<?php		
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

<!-- vep -->                      </div>
        </div>
    </div>
    <!-- // Main Container Fluid END -->
</body>
</html>