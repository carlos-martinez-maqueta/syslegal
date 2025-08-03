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
$d_tipcli = $_REQUEST["v_tipcli"];
$d_idepro = $_REQUEST["v_idepro"];
$d_tippro = 0;
$url      = $_SERVER["REQUEST_URI"];
$filename = explode(".",basename($url));
$url      = $filename[0].'_i.'.$filename[1];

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
      $prefijo= "j";
  if ($d_tipcli=='PJ')
      $prefijo= "";
  $sqln    = "select a.idecon, a.rescon from ".$prefjijo."conciliacion a, ".$prefjijo."judicial b where a.idecon=b.idecon and b.idejud=$d_idejud";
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
  	}
  	mysql_free_result($result2);
  }
  //------------------------------------------------------
  // Recupero estado más reciente
  //------------------------------------------------------
  $sql4    = "select * from estado where tippro=$d_tippro and idepro=$d_idepro order by ideest";
  $result4 = executeQuery($pdo, $sql4);
  if (!$result4) {
  	die('Invalid query: ' . $sql . mysql_error());
  }
  $total4 = count(getRows($pdo, $result4));
  if($total4 > 0)
  {
  	while($row4 = mysql_fetch_array($result4))
  	{
  		$d_estado= $row4['estado'];
  	}
  	mysql_free_result($result4);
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
                                        <label class="col-md-4 control-label" for="tipcli">Expediente No:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="numexp" name="numexp" type="text" value="<?php echo $d_exppro.'-'.$d_anopro; ?>" disabled="disabled"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="idepro">Juzgado:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="nomjuz" name="nomjuz" type="text" value="<?php echo $d_juzpro; ?>" disabled="disabled"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="numruc">Asunto:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="desasu" name="desasu" type="text" value="<?php echo $d_asupro; ?>" disabled="disabled"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                   
                                </div>
                                <!-- // Column END -->
                                <!-- Column -->
                                <div class="col-md-8">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="numexp">Distrito Judicial:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="nomdis" name="nomdis" type="text" value="<?php echo $d_dispro; ?>" disabled="disabled"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->

                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="numano">Especialista:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="nomesp" name="nomesp" type="text" value="<?php echo $d_esppro; ?>" disabled="disabled"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Estado:</label>
                                        <div class="col-md-8"><input class="form-control" id="desest" name="desest" type="text" value="<?php echo $d_estado; ?>" disabled="disabled"/></div>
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
                        <h4 class="heading">Partes Procesales</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th class="center">Partes Procesales</th>
                                    <th class="center">Tipo de Persona</th>
                                    <th class="center">Apellidos / Raz&oacute;n Social</th>
                                    <th class="center">Nombres</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de partes procesales
// ------------------------------------------------------------------

if ($d_tipcli=="PN")
{
		if ($d_tipcon==1)
		{
			  $sql2 = "(select 'DEMANDADO' as despar, 'PERSONA NATURAL' as desper, nomdeu, apedeu from deudores where idedeu=$d_deucon)";
			  $sql2 = $sql2." UNION ALL ";
			  $sql2 = $sql2."(select 'DEMANDANTE' as despar, 'CLIENTE PN' as desper, nomcli as nomdeu, apecli as apedeu from clientes where idecli in $d_idedem)";
		}  
		if ($d_tipcon==2)
		{
			  $sql2 = "(select 'DEMANDADO' as despar, 'PERSONA JURIDICA' as desper, nomemp as nomdeu, '' as apedeu from empresas where ideemp=$d_deucon)";
			  $sql2 = $sql2." UNION ALL ";
			  $sql2 = $sql2."(select 'DEMANDANTE' as despar, 'CLIENTE PN' as desper, nomcli as nomdeu, apecli as apedeu from clientes where idecli in $d_idedem)";
		}
}
if ($d_tipcli=="PJ")
{
		if ($d_tipcon==1)
		{
			  $sql2 = "(select 'DEMANDADO' as despar, 'PERSONA NATURAL' as desper, nomdeu, apedeu from jdeudores where idedeu=$d_deucon)";
			  $sql2 = $sql2." UNION ALL ";
			  $sql2 = $sql2."(select 'DEMANDANTE' as despar, 'CLIENTE PJ' as desper, nomcli as nomdeu, '' as apedeu from jclientes where idecli in $d_idedem)";
		}
		if ($d_tipcon==2)
		{
			  $sql2 = "(select 'DEMANDADO' as despar, 'PERSONA JURIDICA' as desper, nomemp as nomdeu, '' as apedeu from jempresas where ideemp=$d_deucon)";
			  $sql2 = $sql2." UNION ALL ";
			  $sql2 = $sql2."(select 'DEMANDANTE' as despar, 'CLIENTE PJ' as desper, nomcli as nomdeu, '' as apedeu from jclientes where idecli in $d_idedem)";
		}
}
// echo $sql2;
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
			$d_despar= $row2['despar'];
			$d_desper= $row2['desper'];
			$d_nomdeu= $row2['nomdeu'];
			$d_apedeu= $row2['apedeu'];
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
                      <td <?php echo $celda; ?> class="center"><?php echo $d_despar; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_desper; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_apedeu; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_nomdeu; ?></td>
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
                                    <th class="center" style="width:25%">Motivo</th>
                                    <th class="center" style="width:25%">Detalle</th>
                                    <th class="center">Archivo</th>
                                    <th class="center">Autor</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de hechos relevantes
// ------------------------------------------------------------------

$sql2 = "select a.idereg, a.fecreg, a.motivo, a.detalle, a.archivo, b.Usu_Des as autor, a.motivo as motivo from hechos a, usuarios b where a.tippro=$d_tippro and a.idepro=$d_idepro and a.autor=b.Usu_Cod order by a.fecreg";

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
			$d_motivo= $row2['motivo'];
			$d_detall= $row2['detalle'];
			$d_archiv= $row2['archivo'];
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
                      <td <?php echo $celda; ?> class="center"><?php echo $d_motivo; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_detall; ?></td>
                      <td <?php echo $celda; ?> class="center"><a href="images/<?php echo $d_archiv; ?>" target="_blank"><?php echo $d_archiv; ?></a></td>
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