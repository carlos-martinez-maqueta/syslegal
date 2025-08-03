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
$r_tipjud = $_REQUEST["v_tipjud"];    // Tipo de Deudor
$r_deujud = $_REQUEST["v_deujud"];    // ID de Deudor
$r_clijud = $_REQUEST["v_clijud"];    // ID de Cliente
$r_idepro = $_REQUEST["v_idepro"];    // ID de Proceso
$r_idejud = $_REQUEST["v_idejud"];    // ID de Etapa Judicial
if ($r_idepro=='0')
    $r_idepro='';

// ------------------------------------------------------------------
// Se recupera datos del proceso
// ------------------------------------------------------------------
if ($r_idepro>0)
{
	$sql    = "select * from proceso where idepro=".$r_idepro;
	$result = executeQuery($pdo, $sql);
	$total  = count(getRows($pdo, $result));
	$row    = getRow($pdo, $result);
	if($total > 0)
	{
		$d_idepro= $row['idepro'];
		$d_tippro= $row['tippro'];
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
		$d_monpro= $row['monpro']*100;
		$d_respro= $row['respro'];
		$d_tipmda= $row['mdapro'];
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
		$d_idepro= '';
		$d_tippro= '';
		$d_asupro= '';
		$d_exppro= '';
		$d_anopro= '';
		$d_juzpro= '';
		$d_dispro= '';
		$d_esppro= '';
		$d_de1pro= '';
		$d_de2pro= '';
		$d_de3pro= '';
		$d_de4pro= '';
		$d_de5pro= '';
		$d_deupro= '';
		$d_dempro= '';
		$d_salpro= '';
		$d_ex1pro= '';
		$d_an1pro= '';
		$d_ex2pro= '';
		$d_an2pro= '';
		$d_monpro= '';
		$d_respro= '';
		$d_tipmda= '';
}

if ($d_de1pro=='')
    $d_de1pro = $r_clijud;
if ($d_dempro=='')
    $d_dempro = $r_deujud;

// ------------------------------------------------------------------
// Se recupera fecha de creación del deudor y se arma folio
// ------------------------------------------------------------------
$d_tipcon = $r_tipjud;
$d_deucon = $r_deujud;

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
?>
<head>
    <title>.:: Datos del Proceso ::.</title>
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
            'assets/components/library/propio/fproceso_ficha.js'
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
            
            <h3>Registro de Proceso</h3>

<div class="innerLR">
                <!-- Form -->
                <form class="form-horizontal margin-none" id="validateSubmitForm" method="get"
                autocomplete="off">
                    <!-- Widget -->
                    <div class="widget">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading">Datos del Proceso<?php if ($numfolio!='') echo $numfolio; ?></h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body innerAll inner-2x">
                            <!-- Row -->
                          <div class="row innerLR">
                                <!-- Column -->
                                <div class="col-md-4">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Tipo de Proceso:&nbsp;*</label>
                                        <div class="col-md-8">
                                              <select class="col-md-4" style="width:190px"  id="tippro" name="tippro" >
                                              <option value="00"></option>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------
$sql    = "select * from tipos where borrado=0 order by destip";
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
		$d_codtip= $row['codtip'];
		$d_destip= $row['destip'];
		if ($d_codtip==$d_tippro)
			echo '<option value="'.$d_codtip.'" selected>'.$d_destip.'</option>';
		else
			echo '<option value="'.$d_codtip.'">'.$d_destip.'</option>';
		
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
                                        <label class="col-md-4 control-label" >Asunto:&nbsp;*</label>
                                        <div class="col-md-8">
                                        <textarea rows="5" class="form-control span8" id="asupro" ><?php echo $d_asupro; ?></textarea>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="exppro">Expediente N&ordm;:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="exppro" name="exppro" type="text" value="<?php echo $d_exppro; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="anopro">A&ntilde;o:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="anopro"
                                            name="anopro" type="text" value="<?php echo $d_anopro; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="juzpro">Juzgado:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="juzpro" name="juzpro" type="text" value="<?php echo $d_juzpro; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="dispro">Distrito Judicial:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="dispro"
                                            name="dispro" type="text" value="<?php echo $d_dispro; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->

                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="esppro">Especialista:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="esppro" name="esppro" type="text" value="<?php echo $d_esppro; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="de1pro">Demandante 1:&nbsp;*</label>
                                        <div class="col-md-4">
                                              <select class="col-md-4" style="width:190px"  id="de1pro" name="de1pro" >
                                              <option value="00"></option>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------
$sql    = "select * from clientes order by apecli, nomcli";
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
		$d_nombre= $row['apecli'].' '.$row['nomcli'];
		if ($d_idecli==$d_de1pro)
			echo '<option value="'.$d_idecli.'" selected>'.$d_nombre.'</option>';
		else
			echo '<option value="'.$d_idecli.'">'.$d_nombre.'</option>';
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
                                        <label class="col-md-4 control-label" for="de2pro">Demandante 2:</label>
                                        <div class="col-md-4">
                                              <select class="col-md-4" style="width:190px"  id="de2pro" name="de2pro" >
                                              <option value="00"></option>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------
$sql    = "select * from clientes order by apecli, nomcli";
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
		$d_nombre= $row['apecli'].' '.$row['nomcli'];
		if ($d_idecli==$d_de2pro)
			echo '<option value="'.$d_idecli.'" selected>'.$d_nombre.'</option>';
		else
			echo '<option value="'.$d_idecli.'">'.$d_nombre.'</option>';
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
                                        <label class="col-md-4 control-label" for="de3pro">Demandante 3:</label>
                                        <div class="col-md-4">
                                              <select class="col-md-4" style="width:190px"  id="de3pro" name="de3pro" >
                                              <option value="00"></option>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------
$sql    = "select * from clientes order by apecli, nomcli";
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
		$d_nombre= $row['apecli'].' '.$row['nomcli'];
		if ($d_idecli==$d_de3pro)
			echo '<option value="'.$d_idecli.'" selected>'.$d_nombre.'</option>';
		else
			echo '<option value="'.$d_idecli.'">'.$d_nombre.'</option>';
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
                                        <label class="col-md-4 control-label" for="de4pro">Demandante 4:</label>
                                        <div class="col-md-4">
                                              <select class="col-md-4" style="width:190px"  id="de4pro" name="de4pro" >
                                              <option value="00"></option>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------
$sql    = "select * from clientes order by apecli, nomcli";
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
		$d_nombre= $row['apecli'].' '.$row['nomcli'];
		if ($d_idecli==$d_de4pro)
			echo '<option value="'.$d_idecli.'" selected>'.$d_nombre.'</option>';
		else
			echo '<option value="'.$d_idecli.'">'.$d_nombre.'</option>';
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
                                        <label class="col-md-4 control-label" for="de5pro">Demandante 5:</label>
                                        <div class="col-md-4">
                                              <select class="col-md-4" style="width:190px"  id="de5pro" name="de5pro" >
                                              <option value="00"></option>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------
$sql    = "select * from clientes order by apecli, nomcli";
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
		$d_nombre= $row['apecli'].' '.$row['nomcli'];
		if ($d_idecli==$d_de5pro)
			echo '<option value="'.$d_idecli.'" selected>'.$d_nombre.'</option>';
		else
			echo '<option value="'.$d_idecli.'">'.$d_nombre.'</option>';
	}
}
mysql_free_result($result);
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
                                        <label class="col-md-4 control-label" for="dempro">Demandado:&nbsp;*</label>
                                        <div class="col-md-8">
                                              <select class="col-md-4" style="width:190px"  id="dempro" name="dempro" >
                                              <option value="00"></option>

<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------
if ($r_tipjud==1)
	$sql    = "select * from deudores order by nomdeu, apedeu";
	
if ($r_tipjud==2)
	$sql    = "select * from empresas order by nomemp";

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

		if ($r_tipjud==2)
		{
		$d_nomdeu= $row['nomemp'];
		$d_idedem= $row['ideemp'];
		}
		
		if ($r_tipjud==1)
		{
		$d_nomdeu= $row['nomdeu'].' '.$row['apedeu'];
		$d_idedem= $row['idedeu'];
		}

		if ($d_idedem==$d_dempro)
			echo '<option value="'.$d_idedem.'" selected>'.$d_nomdeu.'</option>';
		else
			echo '<option value="'.$d_idedem.'">'.$d_nomdeu.'</option>';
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
                                        <label class="col-md-4 control-label" for="salpro">Sala:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="salpro"
                                            name="salpro" type="text" value="<?php echo $d_salpro; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="ex1pro">Exp Sala:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="ex1pro"
                                            name="ex1pro" type="text" value="<?php echo $d_ex1pro; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="an1pro">A&ntilde;o Sala:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="an1pro"
                                            name="an1pro" type="text" value="<?php echo $d_an1pro; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="ex2pro">Cautelar:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="ex2pro"
                                            name="ex2pro" type="text" value="<?php echo $d_ex2pro; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="an2pro">A&ntilde;o Cautelar:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="an2pro"
                                            name="an2pro" type="text" value="<?php echo $d_an2pro; ?>"/>
                                        </div>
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
                                        <label class="col-md-4 control-label" for="monpro">Monto de Pretensi&oacute;n:&nbsp;*</label>
                                        <div class="col-md-8">
                                            <input type="text" id="inputmask-importe1" class="form-control span8" value="<?php echo $d_monpro; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Resultados en Juzgado:</label>
                                        <div class="col-md-8">
                                        <textarea rows="5" class="form-control span8" id="respro" ><?php echo $d_respro; ?></textarea>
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
<button type="button" id="btnEliFisico"   name="btnEliFisico"   class="btn btn-danger" <?php if ($r_idepro=='') echo 'disabled="disabled"'; ?> <?php echo $perfisico; ?>><i class="fa fa-check-circle"></i> Eliminar</button>
                                <button type="button" id="btnCancelar" name="btnCancelar" class="btn btn-default" onClick="cancelar();"><i class="fa fa-times"></i> Cancelar</button>
                                
<?php
if ($d_borrado!=1)
{
?>
<button type="button" id="btnEliminar" class="btn btn-danger" name="btnEliminar" <?php if ($r_idepro=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Borrar</button>
<?php
}
else
{
?>
<button type="button" id="btnRestaurar" class="btn btn-danger" name="btnRestaurar" <?php if ($r_idepro=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Restaurar</button>
<?php
}
?>
                                <input type="text" class="form-control span8" id="tipjud" name="tipjud" style="display:none" value="<?php echo $r_tipjud; ?>">
                                <input type="text" class="form-control span8" id="deujud" name="deujud" style="display:none" value="<?php echo $r_deujud; ?>">
                                <input type="text" class="form-control span8" id="clijud" name="clijud" style="display:none" value="<?php echo $r_clijud; ?>">
                                <input type="text" class="form-control span8" id="idepro" name="idepro" style="display:none" value="<?php echo $r_idepro; ?>">
                                <input type="text" class="form-control span8" id="idejud" name="idepro" style="display:none" value="<?php echo $r_idejud; ?>">
                                <input type="text" class="form-control span8" id="flgbor" name="flgbor" style="display:none" value="<?php echo $d_borrado; ?>">
                            </div>
                            <!-- // Form actions END -->
                        </div>
                    </div>
                    <!-- // Widget END -->
                </form>
                <!-- // Form END -->
          </div>
        </div>
    </div>
    <!-- // Main Container Fluid END -->
</body>
</html>