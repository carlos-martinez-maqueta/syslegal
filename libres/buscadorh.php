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
$d_numdni = $_REQUEST["v_numdni"];
$d_numruc = $_REQUEST["v_numruc"];
$d_fecini = $_REQUEST["v_fecini"];
$d_fecfin = $_REQUEST["v_fecfin"];
$r_jurcli = "";
$r_natcli = "";

if ($d_tippro<>"")
   $d_tippro = explode("|",$d_tippro);
   
// ----------------------------------------------
// Se construye lista de clientes persona natural
// ----------------------------------------------
$sql    = "";
$where  = "";
if (($d_numdni!='') or ($d_numruc!=''))
{
	if ($d_numdni<>"")
	{
		  if ($where=="")
		  	  $where = "(doccli like '%$d_numdni%')";
			else
		  		$where = "$where and (doccli like '%$d_numdni%')";
	}
	if ($d_numruc<>"")
	{
		  if ($where=="")
		  	  $where = "(doccli like '%$d_numruc%')";
			else
		  		$where = "$where and (doccli like '%$d_numruc%')";
	}

	$sql    = "SELECT idecli FROM clientes where $where";
//echo "<br><br><br><br><br><br><br>$sql<br><br><br><br><br><br>";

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
			if ($r_natcli=="")
			    $r_natcli= $row['idecli'];
			else
			    $r_natcli=$r_natcli.",".$row['idecli'];
		}
	}
	mysql_free_result($result);
}

// ----------------------------------------------
// Se construye lista de clientes persona jurídica
// ----------------------------------------------
$sql    = "";
$where  = "";
if (($d_numdni!='') or ($d_numruc!=''))
{
	$where  = "";

	if ($d_numdni<>"")
	{
		  if ($where=="")
		  	  $where = "(doccli like '%$d_numdni%')";
			else
		  		$where = "$where and (doccli like '%$d_numdni%')";
	}

	if ($d_numruc<>"")
	{
		  if ($where=="")
		  	  $where = "(doccli like '%$d_numruc%')";
			else
		  		$where = "$where and (doccli like '%$d_numruc%')";
	}

	$sql    = "SELECT idecli FROM jclientes where $where";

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
			if ($r_jurcli=="")
			    $r_jurcli= $row['idecli'];
			else
			    $r_jurcli=$r_jurcli.",".$row['idecli'];
		}
	}
	mysql_free_result($result);
}

?>
<head>
    <title>.:: Buscador Hechos Relevantes y Pagos ::.</title>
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
            'assets/components/library/propio/buscadorh.js'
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
                            <h4 class="heading">Buscador Hechos Relevantes y Pagos</h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body innerAll inner-2x">
                            <!-- Row -->
                          <div class="row innerLR">
                                <!-- Column -->
                                <div class="col-md-4">
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="numruc">RUC:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="numruc" name="numruc" type="text"  value="<?php echo $d_numruc; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="numdni">DNI:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" id="numdni" name="numdni" type="text" value="<?php echo $d_numdni; ?>"/>
                                        </div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha Desde:</label>
                                        <div class="col-md-8"><input class="form-control span8" placeholder="Desde" type="text" value="<?php echo $d_fecini; ?>" id="datepicker1" data-date-format="DD/MM/YYYY" value="<?php echo $d_fecini; ?>"/></div>
                                    </div>
                                    <!-- // Group END -->
                                    <!-- Group -->
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" >Fecha Hasta:</label>
                                        <div class="col-md-8"><input class="form-control span8" placeholder="Hasta" type="text" value="<?php echo $d_fecfin; ?>" id="datepicker2" data-date-format="DD/MM/YYYY" value="<?php echo $d_fecfin; ?>"/></div>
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
                                <button type="button" id="btnBuscar"   name="btnBuscar"   class="btn btn-primary" onClick="buscar();"><i class="fa fa-search"></i> Buscar</button>
                                <button type="button" id="btnLimpiar"  name="btnLimpiar"  class="btn btn-default" onClick="limpiar();"><i class="fa fa-times"></i> Limpiar</button>
                                <input type="text" class="form-control span8" id="codcli" name="codcli" style="display:none" value="<?php echo $r_codcli; ?>">
                                <input type="text" class="form-control span8" id="numtip" name="numtip" style="display:none" value="<?php echo $fila; ?>">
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
                    <!--div class="widget-head">
                        <h4><i></i> &nbsp;</h4>
                    </div-->
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
                                    <th class="center">No. Expediente</th>
                                    <th>Juzgado</th>
                                    <th>Demandante</th>
                                    <th class="center">Demandado</th>
                                    <th class="left">Asunto</th>
                                    <th class="right">Monto Pretensi&oacute;n / Etapa Judicial</th>
                                    <th class="center" style="width: 150px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de procesos
// ------------------------------------------------------------------
$sql    = "";
$where  = "";

if ($r_natcli<>"")
{
	if ($where<>"")	
	    $sql1 = "SELECT 'PN' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg FROM proceso where $where and (clicon in ($r_natcli))";
	else
	    $sql1 = "SELECT 'PN' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg FROM proceso where clicon in ($r_natcli)";
}
else
{ if ($r_jurcli=="")
	{
	if ($where<>"")	
	    $sql1 = "SELECT 'PN' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg FROM proceso where $where";
	else
	    $sql1 = "SELECT 'PN' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg FROM proceso";
	}
}
if ($r_jurcli<>"")
{
	if ($where<>"")	
	    $sql2 = "SELECT 'PJ' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg FROM jproceso where $where and (clicon in ($r_jurcli))";
	else
	    $sql2 = "SELECT 'PJ' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg FROM jproceso where clicon in ($r_jurcli)";
}
else
{ if ($r_natcli=="")
	{
	if ($where<>"")	
	    $sql2 = "SELECT 'PJ' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg FROM jproceso where $where";
	else
	    $sql2 = "SELECT 'PJ' as tipcli, idepro,tipcon,deucon,clicon,tippro,asupro,exppro,anopro,juzpro,dispro,esppro,de1pro,de2pro,de3pro,de4pro,de5pro,deupro,dempro,salpro,ex1pro,an1pro,ex2pro,an2pro,monpro,respro,mdapro,idejud,fecreg FROM jproceso";
	}
}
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
// echo "<br><br><br><br><br><br>$sql";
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
			$d_idejud= $row['idejud'];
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
					    $sqln= "select concat(nomdeu,' ',apedeu) as nomdeu from deudores where idedeu=$d_deucon";
					if ($d_tipcon==2) // Empresa
					    $sqln= "select nomemp as nomdeu from empresas where ideemp=$d_deucon";
			}
			if ($d_tipcli=='PJ')
			{
					if ($d_tipcon==1) // Persona Natural
					    $sqln= "select concat(nomdeu,' ',apedeu) as nomdeu from jdeudores where idedeu=$d_deucon";
					if ($d_tipcon==2) // Empresa
					    $sqln= "select nomemp as nomdeu from jempresas where ideemp=$d_deucon";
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
				}
				mysql_free_result($result2);
			}
			}
			$mostrar='SI';
			
			if (($d_fecini != '') and ($d_fecfin!=''))
			{
				
			$mostrar='NO';
			
			//------------------------------------------------------
			// Verifico pagos de conciliación
			//------------------------------------------------------
			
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
			
			$fecini= explode("-",$d_fecini);
			$fecfin= explode("-",$d_fecfin);
			$fecini= $fecini[2].'-'.$fecini[1].'-'.$fecini[0];
			$fecfin= $fecfin[2].'-'.$fecfin[1].'-'.$fecfin[0];

			$sql4 = "select b.* from $tabla1 a, $tabla2 b where a.idejud=$d_idejud and a.idecon=b.idecon AND ((f01con BETWEEN '$fecini' AND '$fecfin') OR (f02con BETWEEN '$fecini' AND '$fecfin') OR (f03con BETWEEN '$fecini' AND '$fecfin') OR (f04con BETWEEN '$fecini' AND '$fecfin') OR (f05con BETWEEN '$fecini' AND '$fecfin') OR (f06con BETWEEN '$fecini' AND '$fecfin') OR (f07con BETWEEN '$fecini' AND '$fecfin') OR (f08con BETWEEN '$fecini' AND '$fecfin') OR (f09con BETWEEN '$fecini' AND '$fecfin') OR (f10con BETWEEN '$fecini' AND '$fecfin'))";
			// echo $sql4;
			$result4 = executeQuery($pdo, $sql4);
			if (!$result4) {
				die('Invalid query: ' . $sql . mysql_error());
			}
			$total4 = count(getRows($pdo, $result4));
			if($total4 > 0)
			{
				while($row4 = mysql_fetch_array($result4))
				{
					$mostrar = 'SI';
				}
				mysql_free_result($result4);
			}
			
			//------------------------------------------------------
			// Verifico pagos de etapa judicial
			//------------------------------------------------------

			$sql4 = "select * from $tabla1 a where idejud=$d_idejud AND ((f01jud BETWEEN '$fecini' AND '$fecfin') OR (f02jud BETWEEN '$fecini' AND '$fecfin') OR (f03jud BETWEEN '$fecini' AND '$fecfin') OR (f04jud BETWEEN '$fecini' AND '$fecfin') OR (f05jud BETWEEN '$fecini' AND '$fecfin') OR (f06jud BETWEEN '$fecini' AND '$fecfin') OR (f07jud BETWEEN '$fecini' AND '$fecfin') OR (f08jud BETWEEN '$fecini' AND '$fecfin') OR (f09jud BETWEEN '$fecini' AND '$fecfin') OR (f10jud BETWEEN '$fecini' AND '$fecfin'))";
			// echo $sql4;
			$result4 = executeQuery($pdo, $sql4);
			if (!$result4) {
				die('Invalid query: ' . $sql . mysql_error());
			}
			$total4 = count(getRows($pdo, $result4));
			if($total4 > 0)
			{
				while($row4 = mysql_fetch_array($result4))
				{
					$mostrar = 'SI';
				}
				mysql_free_result($result4);
			}

			//------------------------------------------------------
			// Verifico gestion
			//------------------------------------------------------

			$sql4 = "select * from gestion where tippro=$tippro AND idepro=$d_idepro and (fecreg BETWEEN '$fecini' AND '$fecfin')";
			// echo $sql4;

			$result4 = executeQuery($pdo, $sql4);
			if (!$result4) {
				die('Invalid query: ' . $sql . mysql_error());
			}
			$total4 = count(getRows($pdo, $result4));
			if($total4 > 0)
			{
				while($row4 = mysql_fetch_array($result4))
				{
					$mostrar = 'SI';
				}
				mysql_free_result($result4);
			}

		  }
		  if ($mostrar=='SI')
		  {
			$d_asupro= $row['asupro'];
			$d_monpro= number_format($row['monpro'], 2, '.', ',');
			$d_mdapro= $row['mdapro'];
			if ($d_mdapro==1)
			    $d_mdapro="S/.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			if ($d_mdapro==2)
			    $d_mdapro="US$&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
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
                      <td <?php echo $celda; ?> class="center"><?php echo $d_exppro; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_juzpro; ?></td>
                      <td <?php echo $celda; ?>>
                          <strong><?php echo $d_nomcli; ?></strong>
                      </td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_nomdeu; ?></td>
                      <td <?php echo $celda; ?> class="left"><?php echo $d_asupro; ?></td>
                      <td <?php echo $celda; ?> class="right"><?php echo $d_mdapro; ?><?php echo $d_monpro; ?></td>
                      <td <?php echo $celda; ?> class="center">
                          <div class="btn-group btn-group-sm">
                               <a title="Ver Registro" href="#" onClick="VerRegistro('<?php echo $d_tipcli; ?>',<?php echo $d_idepro; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                               <!--a title="Ver Reporte"  href="#" onClick="VerReporte('<?php echo $d_tipcli; ?>',<?php echo $d_idepro; ?>);" class="btn btn-success"><i class="fa fa-file"></i></a-->
                          </div>
                       </td>
                  </tr>
<?php		
		}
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
</html>