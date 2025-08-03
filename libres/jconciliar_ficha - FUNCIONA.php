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
$r_itmdeu = $_REQUEST["v_itmdeu"];    // Tipo de Deudor
$r_idedeu = $_REQUEST["v_idedeu"];    // ID de Deudor
$r_idecli = $_REQUEST["v_idecli"];    // ID de Contacto
$r_idecon = $_REQUEST["v_idecon"];    // ID de Conciliación
if ($r_idecon=='0')
    $r_idecon='';
// ------------------------------------------------------------------
// Se recupera datos de la conciliación
// ------------------------------------------------------------------
if ($r_idecon!='')
{
	if ($r_idecon>0)
	{
		$sql    = "select * from jconciliacion where idecon=".$r_idecon;
		$result = executeQuery($pdo, $sql);
		$total  = count(getRows($pdo, $result));
		$row    = getRow($pdo, $result);
		if($total > 0)
		{
			$d_idecon= $row['idecon'];
			$d_inicon= pfecha($row['inicon']);
			$d_fincon= pfecha($row['fincon']);
			$d_impcon= $row['impcon']*100;
			$d_rescon= $row['rescon'];
			$d_cencon= $row['cencon'];
			$d_totcon= $row['totcon']*100;
			$d_cuocon= $row['cuocon'];
			$d_tipmd1= $row['md1con'];
			$d_tipmd2= $row['md2con'];
			$d_estcon= $row['estcon'];
			$d_deucon= $row['deucon'];
			$d_tipcon= $row['tipcon'];
			$d_borrado=$row['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
			if ($d_cuocon>=1)
			{
			$d_f01con= pfecha($row['f01con']);
			$d_i01con= $row['i01con']*100;
			}
			if ($d_cuocon>=2)
			{
			$d_f02con= pfecha($row['f02con']);
			$d_i02con= $row['i02con']*100;
			}
			if ($d_cuocon>=3)
			{
			$d_f03con= pfecha($row['f03con']);
			$d_i03con= $row['i03con']*100;
			}
			if ($d_cuocon>=4)
			{
			$d_f04con= pfecha($row['f04con']);
			$d_i04con= $row['i04con']*100;
			}
			if ($d_cuocon>=5)
			{
			$d_f05con= pfecha($row['f05con']);
			$d_i05con= $row['i05con']*100;
			}
/*			
			if ($d_cuocon>=6)
			{
			$d_f06con= pfecha($row['f06con']);
			$d_i06con= $row['i06con']*100;
			}
			if ($d_cuocon>=7)
			{
			$d_f07con= pfecha($row['f07con']);
			$d_i07con= $row['i07con']*100;
			}
			if ($d_cuocon>=8)
			{
			$d_f08con= pfecha($row['f08con']);
			$d_i08con= $row['i08con']*100;
			}
			if ($d_cuocon>=9)
			{
			$d_f09con= pfecha($row['f09con']);
			$d_i09con= $row['i09con']*100;
			}
			if ($d_cuocon>=10)
			{
			$d_f10con= pfecha($row['f10con']);
			$d_i10con= $row['i10con']*100;
			}
			if ($d_cuocon>=11)
			{
			$d_f11con= pfecha($row['f11con']);
			$d_i11con= $row['i11con']*100;
			}
			if ($d_cuocon>=12)
			{
			$d_f12con= pfecha($row['f12con']);
			$d_i12con= $row['i12con']*100;
			}
			if ($d_cuocon>=13)
			{
			$d_f13con= pfecha($row['f13con']);
			$d_i13con= $row['i13con']*100;
			}
			if ($d_cuocon>=14)
			{
			$d_f14con= pfecha($row['f14con']);
			$d_i14con= $row['i14con']*100;
			}
			if ($d_cuocon>=15)
			{
			$d_f15con= pfecha($row['f15con']);
			$d_i15con= $row['i15con']*100;
			}
			if ($d_cuocon>=16)
			{
			$d_f16con= pfecha($row['f16con']);
			$d_i16con= $row['i16con']*100;
			}
			if ($d_cuocon>=17)
			{
			$d_f17con= pfecha($row['f17con']);
			$d_i17con= $row['i17con']*100;
			}
			if ($d_cuocon>=18)
			{
			$d_f18con= pfecha($row['f18con']);
			$d_i18con= $row['i18con']*100;
			}
			if ($d_cuocon>=19)
			{
			$d_f19con= pfecha($row['f19con']);
			$d_i19con= $row['i19con']*100;
			}
			if ($d_cuocon>=20)
			{
			$d_f20con= pfecha($row['f20con']);
			$d_i20con= $row['i20con']*100;
			}
*/			
		}
		mysql_free_result($result);
	}
	else
	{
			$d_idecon= '';
			$d_nomcon= '';
			$d_apecon= '';
			$d_telcon= '';
			$d_anecon= '';
			$d_maicon= '';
			$d_carcon= '';
			$d_f01con= '';
			$d_i01con= '';
			$d_f02con= '';
			$d_i02con= '';
			$d_f03con= '';
			$d_i03con= '';
			$d_f04con= '';
			$d_i04con= '';
			$d_f05con= '';
			$d_i05con= '';
/*			
			$d_f06con= '';
			$d_i06con= '';
			$d_f07con= '';
			$d_i07con= '';
			$d_f08con= '';
			$d_i08con= '';
			$d_f09con= '';
			$d_i09con= '';
			$d_f10con= '';
			$d_i10con= '';
			$d_f11con= '';
			$d_i11con= '';
			$d_f12con= '';
			$d_i12con= '';
			$d_f13con= '';
			$d_i13con= '';
			$d_f14con= '';
			$d_i14con= '';
			$d_f15con= '';
			$d_i15con= '';
			$d_f16con= '';
			$d_i16con= '';
			$d_f17con= '';
			$d_i17con= '';
			$d_f18con= '';
			$d_i18con= '';
			$d_f19con= '';
			$d_i19con= '';
			$d_f20con= '';
			$d_i20con= '';
*/			
			$d_tipmd1= '';
			$d_tipmd2= '';
	}
}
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
// ------------------------------------------------------------------
// Se recupera datos del cliente
// ------------------------------------------------------------------
if ($r_idecli>0)
{
	$sql    = "select * from jclientes where idecli=".$r_idecli;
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
if ($r_idedeu>0)
{
	if ($r_itmdeu==1)
	$sql    = "select dnideu as docdeu, concat(apedeu,' ',nomdeu) as nomdeu from jdeudores where idedeu=".$r_idedeu;
	else
	$sql    = "select rucemp as docdeu, nomemp as nomdeu from jempresas where ideemp=".$r_idedeu;

	$result = executeQuery($pdo, $sql);
	$total  = count(getRows($pdo, $result));
	$row    = getRow($pdo, $result);
	if($total > 0)
	{
		$d_docdeu= $row['docdeu'];
		$d_nomdeu= $row['nomdeu'];
	}
	mysql_free_result($result);
}
else
{
		$d_doccli= '';
		$d_nomcli= '';
}


?>
<head>
    <title>.:: Ingreso de Conciliaciones ::.</title>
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
            'assets/components/library/propio/jconciliar_ficha.js'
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
    <script>

</script>
</head>
<body class="scripts-async">
    <!-- Main Container Fluid -->
    <div class="container-fluid menu-hidden">
<?php
include("topmenu.php");
?>

            <!-- // END navbar -->
            
            <h3>Registro de Conciliaciones</h3>

<div class="innerLR">
                <!-- Form -->
                <form class="form-horizontal margin-none" id="validateSubmitForm" method="get"
                autocomplete="off">
                    <!-- Widget -->
                    <div class="widget">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading"><?php echo "Cliente [$d_doccli] - [$d_nomcli]&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Deudor [$d_docdeu] - [$d_nomdeu]"; ?><?php if ($numfolio!='') echo $numfolio; ?></h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body innerAll inner-2x">
                            <!-- Row -->
                          <div class="row innerLR">
                                <!-- Column -->
                                <div class="col-md-4">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Tiene conciliaci&oacute;n:&nbsp;*</label>
                                        <div class="col-md-8">
                                              <select class="col-md-4" style="width:190px" id="estcon" name="estcon" >
                                              <option value="0"></option>
                                              <option value="1" <?php if ($d_estcon==1) echo "selected"; ?>>SI</option>
                                              <option value="2" <?php if ($d_estcon==2) echo "selected"; ?>>NO</option>
                                              <option value="3" <?php if ($d_estcon==3) echo "selected"; ?>>SI - Etapa Judicial</option>
                                              </select>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="centro">Centro de conciliaci&oacute;n:</label>
                                        <div class="col-md-4">
                                              <select class="col-md-4" style="width:190px" id="centro" name="centro" >
                                              <option value="00"></option>
<?php
// ------------------------------------------------------------------
// Se construye lista de centros
// ------------------------------------------------------------------
$sql    = "select * from centros order by nomcen";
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
		$d_idecen = $row['idecen'];
		$d_nomcen = $row['nomcen'];
		if ($d_idecen==$d_cencon)
			echo '<option value="'.$d_idecen.'" selected>'.$d_nomcen.'</option>';
		else
			echo '<option value="'.$d_idecen.'">'.$d_nomcen.'</option>';
		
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
                                        <label class="col-md-4 control-label" >Fecha Conciliaci&oacute;n 1:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_inicon; ?>" id="datepicker1" data-date-format="DD/MM/YYYY" value="<?php echo $d_inicon; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha Conciliaci&oacute;n 2:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_fincon; ?>" id="datepicker2" data-date-format="DD/MM/YYYY" value="<?php echo $d_fincon; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">&nbsp;</label>
                                        <div class="col-md-8">
                                            <B><br><br>PAGO A PERURECUPERA</B>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="">Moneda:</label>
                                        <div class="col-md-8">



                                <div class="radio">
                                    <label class="radio-custom checked">
                                        <input type="radio" <?php if ($d_tipmd2==1) echo 'checked="checked"'; ?> name="radiomda2" value="1">
                                        <i class="fa fa-circle-o checked"></i> Nuevos Soles</label>
                                </div>
                                <div class="radio">
                                    <label class="radio-custom">
                                        <input type="radio" <?php if ($d_tipmd2==2) echo 'checked="checked"'; ?> name="radiomda2" value="2">
                                        <i class="fa fa-circle-o"></i> D&oacute;lares</label>
                                </div>

                                        </div>
                                    </div>
                                    <!-- // Group END -->

                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Total:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-imptot" class="form-control span8" value="<?php echo $d_totcon; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
   
                                   
                                </div>
                                <!-- // Column END -->
                                <!-- Column -->
                                <div class="col-md-8">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="">Moneda de Deuda:&nbsp;*</label>
                                        <div class="col-md-8">



                                <div class="radio">
                                    <label class="radio-custom checked">
                                        <input type="radio" <?php if ($d_tipmd1==1) echo 'checked="checked"'; ?> name="radiomda1" value="1">
                                        <i class="fa fa-circle-o checked"></i> Nuevos Soles</label>
                                </div>
                                <div class="radio">
                                    <label class="radio-custom">
                                        <input type="radio" <?php if ($d_tipmd1==2) echo 'checked="checked"'; ?> name="radiomda1" value="2">
                                        <i class="fa fa-circle-o"></i> D&oacute;lares</label>
                                </div>

                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Deuda:&nbsp;*</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-impdeu" class="form-control span8" value="<?php echo $d_impcon; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Resultados en conciliaci&oacute;n:</label>
                                        <div class="col-md-8">
                                        <textarea style="height:290px" class="form-control span8" id="txtrescon" ><?php echo $d_rescon; ?></textarea>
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
<button type="button" id="btnEliFisico"   name="btnEliFisico"   class="btn btn-danger" <?php if ($r_idecon=='') echo 'disabled="disabled"'; ?> <?php echo $perfisico; ?>><i class="fa fa-check-circle"></i> Eliminar</button>
                                <button type="button" id="btnCancelar" name="btnCancelar" class="btn btn-default" onClick="cancelar();"><i class="fa fa-times"></i> Cancelar</button>
                                <button type="button" id="btnEliminar" class="btn btn-danger" name="btnEliminar" <?php if ($r_idecon=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Borrar</button>
                                <input type="text" class="form-control span8" id="txtidecon" name="txtidecon" value="<?php echo $r_idecon; ?>" style="display:none">
                                <input type="text" class="form-control span8" id="txtitmdeu" name="txtitmdeu" value="<?php echo $r_itmdeu; ?>" style="display:none">
                                <input type="text" class="form-control span8" id="txtidedeu" name="txtidedeu" value="<?php echo $r_idedeu; ?>" style="display:none">
                                <input type="text" class="form-control span8" id="txtidecli" name="txtidecli" value="<?php echo $r_idecli; ?>" style="display:none">
								<input type="text" class="form-control span8" id="tipcon" name="tipcon" style="display:none" value="<?php echo $d_tipcon; ?>">
                                <input type="text" class="form-control span8" id="flgbor" name="flgbor" style="display:none" value="<?php echo $d_borrado; ?>">
                            </div>
                            <!-- // Form actions END -->
                        </div>
                    </div>
                    <!-- // Widget END -->
                </form>
                <!-- // Form END -->
    
					                <input type="text" class="form-control span8" id="txtcodopc" name="txtcodopc" style="display:none">
                <input type="text" class="form-control span8" id="txtidereg" name="txtidereg" style="display:none">
                <!-- // Form END -->
				

<!-- vep -->            
            <!--h3>Lista de Clientes</h3-->
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading -->
                    <div class="widget-head">
                        <h4 class="heading">Seguimiento del Expediente</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th class="center" style="width:200px">Fecha</th>
                                    <th class="center" style="width:25%">Asistencia</th>
                                    <th class="center">Archivo</th>
                                    <th class="center" style="width: 150px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de hechos relevantes
// ------------------------------------------------------------------

$sql2 = "select idereg, fecreg, asistencia, archivo from gesconciliacion where tipcon=$d_tipcon and idecon=$d_idecon order by fecreg desc";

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
			$d_idereg= $row2['idereg'];
			$d_fecreg= pfecha($row2['fecreg']);
			$d_motivo= $row2['asistencia'];
			//$d_detall= $row2['detalle'];
			$d_archiv= $row2['archivo'];
			//$d_autor = $row2['autor'];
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
                      <!--<td <?php echo $celda; ?> class="center"><?php echo $d_motivo; ?></td>-->
					  
					  <td <?php echo $celda; ?> class="center"><?php if ($d_motivo==1) {echo "SI";} else if ($d_motivo==2) {echo "NO";} ?></td>
					  
                      <td <?php echo $celda; ?> class="center"><a href="images/<?php echo $d_archiv; ?>" target="_blank"><?php echo $d_archiv; ?></a></td>
                      <td <?php echo $celda; ?> class="center">
                      	<a title="Ver Registro" href="#" onClick="VerRegistro(1,<?php echo $d_idereg; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                      	<a title="Eliminar" href="#" onClick="eliminarsegexp(1,<?php echo $d_idereg; ?>);" class="btn btn-danger"><i class="fa fa-trash-o"></i></a>
                      </td>
                  </tr>
<?php		
		}
	}
	mysql_free_result($result2);
}	
?>                                        
                  <tr>
                      <td <?php echo $celda; ?> class="center" colspan=6>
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
                                                <h3 class="modal-title">Seguimiento del Expediente</h3>
                                            </div>
                                            <!-- // Modal heading END -->
                                            <!-- Modal body -->
                                            <div class="modal-body">
                                                <div class="innerAll">
                                                    <div class="innerLR">
                                                        <form class="form-horizontal" role="form">
                                                            <div class="form-group">
                                                                <label class="col-sm-2 control-label">Fecha:</label>
                                                                <div class="col-sm-10">
                                                                    <input class="form-control" type="text" id="datepicker3" data-date-format="DD/MM/YYYY" />
                                                                </div>
                                                            </div>
                                                            <!--<div class="form-group">
                                                                <label for="motivo" class="col-sm-2 control-label">Asistencia:</label>
                                                                <div class="col-sm-10">
                                                                     <textarea rows="3" class="form-control span8" id="motivo" name="motivo" ></textarea>
                                                                </div>
                                                            </div>-->

															
															<div class="form-group">
																<label class="col-sm-2 control-label" >Asistencia</label>
																<div class="col-sm-10">
																<select class="col-sm-10" style="width:190px" id="motivo" name="motivo" >
																	<option value="0"></option>
																	<option value="1" <?php if ($d_motivo==1) echo "selected"; ?>>SI</option>
																	<option value="2" <?php if ($d_motivo==2) echo "selected"; ?>>NO</option>
																</select>
																</div>
															</div>
															

                                                            
                                                            <div class="form-group">
                                                                <label for="detalle" class="col-sm-2 control-label">Archivo:</label>
                                                                <div class="col-sm-10">
                            
                                <div class="fileupload fileupload-new margin-none" data-provides="fileupload">
                                    <div class="input-group">
                                        <div class="form-control col-sm-10"><i class="fa fa-file fileupload-exists"></i> 
                                            <span
                                            class="fileupload-preview"></span>
                                        </div>
                                        <span class="input-group-btn">
                                            <span class="btn btn-default btn-file">
                                                <span class="fileupload-new">Seleccionar archivo</span>
                                                <span class="fileupload-exists">Cambiar</span>
                                                <input type="file" class="margin-none" name="archivoImage" id="archivoImage"/>
                                            </span><a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Eliminar</a></span>
                                    </div>
                                </div>
                            
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <div class="col-sm-offset-2 col-sm-10">
                                                                    <button type="button" class="btn btn-save" id="botonSubidor" onclick="regconciliacion();">Grabar</button>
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