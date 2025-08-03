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
$r_clijud = $_REQUEST["v_clijud"];    // ID de Contacto
$r_idejud = $_REQUEST["v_idejud"];    // ID de Proceso Judicial
$r_idecon = $_REQUEST["v_idecon"];    // ID de Conciliación
if ($r_idejud=='0')
    $r_idejud='';
// ------------------------------------------------------------------
// Se recupera datos de la conciliación
// ------------------------------------------------------------------
if ($r_idejud!='')
{
	if ($r_idejud>0)
	{
		$sql    = "select * from judicial where idejud=".$r_idejud;
		$result = executeQuery($pdo, $sql);
		$total  = count(getRows($pdo, $result));
		$row    = getRow($pdo, $result);
		if($total > 0)
		{
			$d_idejud= $row['idejud'];
			$d_monjud= $row['monjud']*100;
			$d_porjud= $row['porjud']*100;
			$d_caljud= $row['caljud']*100;
			$d_demjud= $row['demjud']*100;
			$d_caujud= $row['caujud']*100;
			$d_segjud= $row['segjud']*100;
			$d_cuojud= $row['cuojud'];
			$d_tipmd1= $row['md1jud'];
			$d_tipmd2= $row['md2jud'];
			$d_borrado=$row['borrado'];
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
			if ($d_cuojud>=1)
			{
			$d_f01jud= pfecha($row['f01jud']);
			$d_i01jud= $row['i01jud']*100;
			}
			if ($d_cuojud>=2)
			{
			$d_f02jud= pfecha($row['f02jud']);
			$d_i02jud= $row['i02jud']*100;
			}
			if ($d_cuojud>=3)
			{
			$d_f03jud= pfecha($row['f03jud']);
			$d_i03jud= $row['i03jud']*100;
			}
			if ($d_cuojud>=4)
			{
			$d_f04jud= pfecha($row['f04jud']);
			$d_i04jud= $row['i04jud']*100;
			}
			if ($d_cuojud>=5)
			{
			$d_f05jud= pfecha($row['f05jud']);
			$d_i05jud= $row['i05jud']*100;
			}
			if ($d_cuojud>=6)
			{
			$d_f06jud= pfecha($row['f06jud']);
			$d_i06jud= $row['i06jud']*100;
			}
			if ($d_cuojud>=7)
			{
			$d_f07jud= pfecha($row['f07jud']);
			$d_i07jud= $row['i07jud']*100;
			}
			if ($d_cuojud>=8)
			{
			$d_f08jud= pfecha($row['f08jud']);
			$d_i08jud= $row['i08jud']*100;
			}
			if ($d_cuojud>=9)
			{
			$d_f09jud= pfecha($row['f09jud']);
			$d_i09jud= $row['i09jud']*100;
			}
			if ($d_cuojud>=10)
			{
			$d_f10jud= pfecha($row['f10jud']);
			$d_i10jud= $row['i10jud']*100;
			}
			if ($d_cuojud>=11)
			{
			$d_f11jud= pfecha($row['f11jud']);
			$d_i11jud= $row['i11jud']*100;
			}
			if ($d_cuojud>=12)
			{
			$d_f12jud= pfecha($row['f12jud']);
			$d_i12jud= $row['i12jud']*100;
			}
			if ($d_cuojud>=13)
			{
			$d_f13jud= pfecha($row['f13jud']);
			$d_i13jud= $row['i13jud']*100;
			}
			if ($d_cuojud>=14)
			{
			$d_f14jud= pfecha($row['f14jud']);
			$d_i14jud= $row['i14jud']*100;
			}
			if ($d_cuojud>=15)
			{
			$d_f15jud= pfecha($row['f15jud']);
			$d_i15jud= $row['i15jud']*100;
			}
			if ($d_cuojud>=16)
			{
			$d_f16jud= pfecha($row['f16jud']);
			$d_i16jud= $row['i16jud']*100;
			}
			if ($d_cuojud>=17)
			{
			$d_f17jud= pfecha($row['f17jud']);
			$d_i17jud= $row['i17jud']*100;
			}
			if ($d_cuojud>=18)
			{
			$d_f18jud= pfecha($row['f18jud']);
			$d_i18jud= $row['i18jud']*100;
			}
			if ($d_cuojud>=19)
			{
			$d_f19jud= pfecha($row['f19jud']);
			$d_i19jud= $row['i19jud']*100;
			}
			if ($d_cuojud>=20)
			{
			$d_f20jud= pfecha($row['f20jud']);
			$d_i20jud= $row['i20jud']*100;
			}
		}
		mysql_free_result($result);
	}
	else
	{
			$d_idejud= '';
			$d_monjud= '';
			$d_porjud= '';
			$d_caljud= '';
			$d_demjud= '';
			$d_caujud= '';
			$d_segjud= '';
			$d_cuojud= '';
			$d_f01jud= '';
			$d_i01jud= '';
			$d_f02jud= '';
			$d_i02jud= '';
			$d_f03jud= '';
			$d_i03jud= '';
			$d_f04jud= '';
			$d_i04jud= '';
			$d_f05jud= '';
			$d_i05jud= '';
			$d_f06jud= '';
			$d_i06jud= '';
			$d_f07jud= '';
			$d_i07jud= '';
			$d_f08jud= '';
			$d_i08jud= '';
			$d_f09jud= '';
			$d_i09jud= '';
			$d_f10jud= '';
			$d_i10jud= '';
			$d_f11jud= '';
			$d_i11jud= '';
			$d_f12jud= '';
			$d_i12jud= '';
			$d_f13jud= '';
			$d_i13jud= '';
			$d_f14jud= '';
			$d_i14jud= '';
			$d_f15jud= '';
			$d_i15jud= '';
			$d_f16jud= '';
			$d_i16jud= '';
			$d_f17jud= '';
			$d_i17jud= '';
			$d_f18jud= '';
			$d_i18jud= '';
			$d_f19jud= '';
			$d_i19jud= '';
			$d_f20jud= '';
			$d_i20jud= '';
			$d_tipmd1= '';
			$d_tipmd2= '';
	}
}
// ------------------------------------------------------------------
// Se recupera datos del cliente
// ------------------------------------------------------------------
if ($r_clijud>0)
{
	$sql    = "select * from clientes where idecli=".$r_clijud;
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
if ($r_deujud>0)
{
	if ($r_tipjud==1)
	$sql    = "select feccre, dnideu as docdeu, concat(apedeu,' ',nomdeu) as nomdeu from deudores where idedeu=".$r_deujud;
	else
	$sql    = "select feccre, rucemp as docdeu, nomemp as nomdeu from empresas where ideemp=".$r_deujud;

	$result = executeQuery($pdo, $sql);
	$total  = count(getRows($pdo, $result));
	$row    = getRow($pdo, $result);
	if($total > 0)
	{
		$d_docdeu= $row['docdeu'];
		$d_nomdeu= $row['nomdeu'];
		$numfolio= pfolio($row['feccre'],$r_deujud);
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
            'assets/components/library/propio/fjudicial_ficha.js'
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
            
            <h3>Registro de Etapa Judicial</h3>

<div class="innerLR">
                <!-- Form -->
                <form class="form-horizontal margin-none" id="validateSubmitForm" method="get"
                autocomplete="off">
                    <!-- Widget -->
                    <div class="widget">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading"><?php echo "Cliente [$d_doccli] - [$d_apecli, $d_nomcli]&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Deudor [$d_docdeu] - [$d_nomdeu]"; ?><?php if ($numfolio!='') echo $numfolio; ?></h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body innerAll inner-2x">
                            <!-- Row -->
                          <div class="row innerLR">
                                <!-- Column -->
                                <div class="col-md-4">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="">Moneda del Monto Total:&nbsp;*</label>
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
                                        <label class="col-md-4 control-label" >Monto Total:&nbsp;*</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-impdeu" onChange="recalcula();" class="form-control span8" value="<?php echo $d_monjud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Porcentaje:&nbsp;*</label>
                                        <div class="col-md-8">
                                        <input type="text" name="inputmask-porcentaje" onChange="recalcula();" id="inputmask-porcentaje" class="form-control span8" value="<?php echo $d_porjud; ?>" />
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">C&aacute;lculo de Porcentaje:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-imptot" class="form-control span8" value="<?php echo $d_caljud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- Group -->
                                    <div class="form-group">&nbsp;</label>
                                        <div class="col-md-8">
                                            <B>&nbsp;</B>
                                        </div>
                                    </div>
                                    <!-- // Group END -->

                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Cuotas:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-cuo" class="form-control span8"  value="<?php echo $d_cuojud; ?>" onChange="Cuotas();"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 1:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f01jud; ?>" id="fechacuota1" data-date-format="DD/MM/YYYY" value="<?php echo $d_f01jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 2:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f02jud; ?>" id="fechacuota2" data-date-format="DD/MM/YYYY" value="<?php echo $d_f02jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 3:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f03jud; ?>" id="fechacuota3" data-date-format="DD/MM/YYYY" value="<?php echo $d_f03jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 4:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f04jud; ?>" id="fechacuota4" data-date-format="DD/MM/YYYY" value="<?php echo $d_f04jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 5:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f05jud; ?>" id="fechacuota5" data-date-format="DD/MM/YYYY" value="<?php echo $d_f05jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 6:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f06jud; ?>" id="fechacuota6" data-date-format="DD/MM/YYYY" value="<?php echo $d_f06jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 7:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f07jud; ?>" id="fechacuota7" data-date-format="DD/MM/YYYY" value="<?php echo $d_f07jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 8:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f08jud; ?>" id="fechacuota8" data-date-format="DD/MM/YYYY" value="<?php echo $d_f08jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 9:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f09jud; ?>" id="fechacuota9" data-date-format="DD/MM/YYYY" value="<?php echo $d_f09jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 10:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f10jud; ?>" id="fechacuota10" data-date-format="DD/MM/YYYY" value="<?php echo $d_f10jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 11:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f11jud; ?>" id="fechacuota11" data-date-format="DD/MM/YYYY" value="<?php echo $d_f11jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 12:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f12jud; ?>" id="fechacuota12" data-date-format="DD/MM/YYYY" value="<?php echo $d_f12jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 13:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f13jud; ?>" id="fechacuota13" data-date-format="DD/MM/YYYY" value="<?php echo $d_f13jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 14:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f14jud; ?>" id="fechacuota14" data-date-format="DD/MM/YYYY" value="<?php echo $d_f14jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 15:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f15jud; ?>" id="fechacuota15" data-date-format="DD/MM/YYYY" value="<?php echo $d_f15jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 16:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f16jud; ?>" id="fechacuota16" data-date-format="DD/MM/YYYY" value="<?php echo $d_f16jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 17:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f17jud; ?>" id="fechacuota17" data-date-format="DD/MM/YYYY" value="<?php echo $d_f17jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 18:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f18jud; ?>" id="fechacuota18" data-date-format="DD/MM/YYYY" value="<?php echo $d_f18jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 19:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f19jud; ?>" id="fechacuota19" data-date-format="DD/MM/YYYY" value="<?php echo $d_f19jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha 20:</label>
                                        <div class="col-md-8">
                                        <input class="form-control span8" type="text" value="<?php echo $d_f20jud; ?>" id="fechacuota20" data-date-format="DD/MM/YYYY" value="<?php echo $d_f20jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                   
                                </div>
                                <!-- // Column END -->
                                <!-- Column -->
                                <div class="col-md-8">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="">Moneda de la Demanda:</label>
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
                                        <label class="col-md-4 control-label" >Pago por presentar demanda:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-impjud" class="form-control span8" value="<?php echo $d_demjud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Pago por presentar medida cautelar:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-caujud" class="form-control span8" value="<?php echo $d_caujud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Pago por seguimiento del proceso:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-segjud" class="form-control span8" value="<?php echo $d_segjud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group" style="height:69px">
                                        <label class="col-md-4 control-label" >&nbsp;</label>
                                        <div class="col-md-8">
                                        &nbsp;
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 1:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe1" class="form-control span8" value="<?php echo $d_i01jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 2:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe2" class="form-control span8" value="<?php echo $d_i02jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 3:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe3" class="form-control span8" value="<?php echo $d_i03jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 4:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe4" class="form-control span8" value="<?php echo $d_i04jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 5:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe5" class="form-control span8" value="<?php echo $d_i05jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 6:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe6" class="form-control span8" value="<?php echo $d_i06jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 7:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe7" class="form-control span8" value="<?php echo $d_i07jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 8:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe8" class="form-control span8" value="<?php echo $d_i08jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 9:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe9" class="form-control span8" value="<?php echo $d_i09jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 10:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe10" class="form-control span8" value="<?php echo $d_i10jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 11:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe11" class="form-control span8" value="<?php echo $d_i11jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 12:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe12" class="form-control span8" value="<?php echo $d_i12jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 13:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe13" class="form-control span8" value="<?php echo $d_i13jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 14:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe14" class="form-control span8" value="<?php echo $d_i14jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 15:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe15" class="form-control span8" value="<?php echo $d_i15jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 16:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe16" class="form-control span8" value="<?php echo $d_i16jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 17:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe17" class="form-control span8" value="<?php echo $d_i17jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 18:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe18" class="form-control span8" value="<?php echo $d_i18jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 19:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe19" class="form-control span8" value="<?php echo $d_i19jud; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="provincia">Monto 20:</label>
                                        <div class="col-md-8">
                                        <input type="text" id="inputmask-importe20" class="form-control span8" value="<?php echo $d_i20jud; ?>"/>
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
<button type="button" id="btnEliFisico"   name="btnEliFisico"   class="btn btn-danger" <?php if ($r_idejud=='') echo 'disabled="disabled"'; ?> <?php echo $perfisico; ?>><i class="fa fa-check-circle"></i> Eliminar</button>
                                <button type="button" id="btnCancelar" name="btnCancelar" class="btn btn-default" onClick="cancelar();"><i class="fa fa-times"></i> Cancelar</button>
<?php
if ($d_borrado!=1)
{
?>
<button type="button" id="btnEliminar" class="btn btn-danger" name="btnEliminar" <?php if ($r_idejud=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Borrar</button>
<?php
}
else
{
?>
<button type="button" id="btnRestaurar" class="btn btn-danger" name="btnRestaurar" <?php if ($r_idejud=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Restaurar</button>
<?php
}
?>
                                <input type="text" class="form-control span8" id="txtidejud" name="txtidejud" value="<?php echo $r_idejud; ?>" style="display:none">
                                <input type="text" class="form-control span8" id="txttipjud" name="txttipjud" value="<?php echo $r_tipjud; ?>" style="display:none">
                                <input type="text" class="form-control span8" id="txtdeujud" name="txtdeujud" value="<?php echo $r_deujud; ?>" style="display:none">
                                <input type="text" class="form-control span8" id="txtclijud" name="txtclijud" value="<?php echo $r_clijud; ?>" style="display:none">
                                <input type="text" class="form-control span8" id="txtidecon" name="txtclijud" value="<?php echo $r_idecon; ?>" style="display:none">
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