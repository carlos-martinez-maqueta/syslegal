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
$d_nomemp = $_REQUEST["v_nomemp"];
$d_numdni = $_REQUEST["v_numdni"];
$d_numruc = $_REQUEST["v_numruc"];
$d_fecini = $_REQUEST["v_fecini"];
$d_fecfin = $_REQUEST["v_fecfin"];
$d_mtomin = $_REQUEST["v_mtomin"];
$d_mtomax = $_REQUEST["v_mtomax"];
$d_numexp = $_REQUEST["v_numexp"];
$d_numano = $_REQUEST["v_numano"];
$d_tippro = $_REQUEST["v_tippro"];
$d_lispro = $_REQUEST["v_tippro"];
$d_moneda = $_REQUEST["v_moneda"];
$r_jurcli = "";
$r_natcli = "";

if ($d_tippro<>"")
   $d_tippro = explode("|",$d_tippro);
   
// ----------------------------------------------
// Se construye lista de clientes persona natural
// ----------------------------------------------
$sql    = "";
$where  = "";

if (($d_nomemp!='') or ($d_numdni!='') or ($d_numruc!=''))
{
	if ($d_nomemp<>"")
	{
		  if ($where=="")
		  	  $where = "(nomcli like '%$d_nomemp%' or apecli like '%$d_nomemp%')";
		  else
		  		$where = "$where and (nomcli like '%$d_nomemp%' or apecli like '%$d_nomemp%')";
	}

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

// echo "<br><br><br><br><br><br><br><br>clientes->[$sql]";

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
			{
			    $r_natcli= $row['idecli'];
			    $r_borcli= $row['borrado'];
			}
			else
			{
			    $r_natcli=$r_natcli.",".$row['idecli'];
			    $r_borcli= $row['borrado'];
			}
		}
	}
	mysql_free_result($result);
 if ($r_natcli=="")
     $r_natcli='0';
}

    
// ----------------------------------------------
// Se construye lista de clientes persona jurídica
// ----------------------------------------------
$sql    = "";
$where  = "";
if (($d_nomemp!='') or ($d_numdni!='') or ($d_numruc!=''))
{
	$where  = "";
	
	if ($d_nomemp<>"")
	{
		  if ($where=="")
		  	  $where = "(nomcli like '%$d_nomemp%')";
		  else
		  		$where = "$where and (nomcli like '%$d_nomemp%')";
	}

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
			{
			    $r_jurcli= $row['idecli'];
			    $r_borcli= $row['borrado'];
			}
			else
			{
			    $r_jurcli=$r_jurcli.",".$row['idecli'];
			    $r_borcli= $row['borrado'];
			}
		}
	}
	mysql_free_result($result);

	if ($r_jurcli=="")
	    $r_jurcli='0';
// echo "<br><br><br><br><br><br><br><br>jclientes->[$sql]";
// echo "<br>r_jurcli-->[$r_jurcli]";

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
            
   

<!-- vep -->            
            <!--h3>Lista de Clientes</h3-->
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading -->
                    <div class="widget-head">
                        <h4 class="heading">Reporte de Seguimiento de Procesos - Personas Naturales - PERURECUPERA</h4>
                    </div>
                    <!-- // Widget heading END -->
                    <div class="widget-body">
                        <!-- Table -->
                        <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                            <thead>
                                <tr>
									<th class="center" style="width:200px">Cliente</th>
									<th class="center" style="width:200px">Deudor</th>
									<th class="center" style="width:200px">Expediente</th>
									<th class="center" style="width:200px">Juzgado</th>
									<th class="center" style="width:200px">Especialista</th>
                                    <th class="center" style="width:200px">Fecha Seguimiento</th>
                                    <!--<th class="center" style="width:25%">Motivo</th>-->
                                    <th class="center" style="width:25%">Detalle Seguimiento</th>
                                    <!--<th class="center">Archivo</th>-->
                                    <!--<th class="center">Autor</th>-->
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
if ($d_fecini <> ""  or $d_fecfin <> "" or $d_mtomin <> "" or $d_mtomax <> "" or $d_numexp <> "" or $d_numano <> "" or $d_tippro <> "" or $d_moneda <> "")
{
	if (($d_fecini <> "") and ($d_fecfin <> ""))
	{
			$fecini= explode("-",$d_fecini);
			$fecfin= explode("-",$d_fecfin);
			$fecini= $fecini[2].'-'.$fecini[1].'-'.$fecini[0];
			$fecfin= $fecfin[2].'-'.$fecfin[1].'-'.$fecfin[0];
		
	    if ($where=="")
	        $where = "(fecreg BETWEEN '$fecini' AND '$fecfin')";
	    else
	        $where = "$where and (fecreg BETWEEN '$fecini' AND '$fecfin')";
	}
	
	if ($d_mtomin <> "" and $d_mtomax <> "")
	{
	    if ($where=="")
	        $where = "(monpro>=$d_mtomin and monpro<=$d_mtomax)";
	    else
	        $where = "$where and (monpro>=$d_mtomin and monpro<=$d_mtomax)";
	}
	
	if ($d_numano <> "")
	{
	    if ($where=="")
	        $where = "(anopro like '%$d_numano%')";
	    else
	        $where = "$where and (anopro like '%$d_numano%')";
	}
	
	if ($d_numexp <> "")
	{
	    if ($where=="")
	        $where = "(exppro like '%$d_numexp%')";
	    else
	        $where = "$where and (exppro like '%$d_numexp%')";
	}

	if ($d_lispro <> "")
	{
		  $d_lispro = str_replace("|", ",", $d_lispro);
	    if ($where=="")
	        $where = "(tippro in ($d_lispro))";
	    else
	        $where = "$where and (tippro in ($d_lispro))";
	}
	
	if ($d_moneda <> "")
	{
		  if ($d_moneda!=0) 
		  {
		    if ($where=="")
		        $where = "(mdapro=$d_moneda)";
		    else
		        $where = "$where and (mdapro=$d_moneda)";
	    }
	    else
		  {
		    if ($where=="")
		        $where = "(mdapro>=0)";
		    else
		        $where = "$where and (mdapro>=0)";
	    }
	}
	
}

if ($r_natcli<>"")
{
	if ($where<>"")	
	    $sql1 = "SELECT 'PN' as tipcli, tab1.idereg as registro, e.clicon, e.exppro, e.juzpro, e.esppro, e.tipcon, e.deucon, e.idepro,
max(tab1.fecreg) as fecha, tab1.detalle, g.Usu_Des as autor, tab1.idepro as ideproceso 
from clientes a, empresas b, conciliacion c, judicial d, proceso e, usuarios g,
(SELECT idereg, tippro, idepro, fecreg, motivo, detalle, autor from hechos order by idepro, fecreg desc) as tab1 
where a.idecli=b.idecli and  b.idecli=c.clicon and b.ideemp=c.deucon
and c.deucon=d.deujud and c.clicon=d.clijud and c.idecon=d.idecon
and d.clijud=e.clicon and d.deujud=e.deucon and d.idejud=e.idejud
and e.idepro=tab1.idepro and tab1.tippro=1 and $where and (e.clicon in ($r_natcli))
group by a.apecli, a.nomcli, b.nomemp, tab1.idepro";
	else
		$sql1 = "SELECT 'PN' as tipcli, tab1.idereg as registro, e.clicon, e.exppro, e.juzpro, e.esppro, e.tipcon, e.deucon, e.idepro,
max(tab1.fecreg) as fecha, tab1.detalle, g.Usu_Des as autor, tab1.idepro as ideproceso 
from clientes a, empresas b, conciliacion c, judicial d, proceso e, usuarios g,
(SELECT idereg, tippro, idepro, fecreg, motivo, detalle, autor from hechos order by idepro, fecreg desc) as tab1 
where a.idecli=b.idecli and  b.idecli=c.clicon and b.ideemp=c.deucon
and c.deucon=d.deujud and c.clicon=d.clijud and c.idecon=d.idecon
and d.clijud=e.clicon and d.deujud=e.deucon and d.idejud=e.idejud
and e.idepro=tab1.idepro and tab1.tippro=1 and e.clicon in ($r_natcli)
group by a.apecli, a.nomcli, b.nomemp, tab1.idepro";

}
else
{
	if ($where=="")	
	    $sql1 = "SELECT 'PN' as tipcli, a.apecli, a.nomcli, tab1.idereg as registro, e.clicon, e.exppro, e.juzpro, e.esppro, e.tipcon, e.deucon, e.idepro,
max(tab1.fecreg) as fecha, tab1.detalle, g.Usu_Des as autor, tab1.idepro as ideproceso 
from clientes a, empresas b, conciliacion c, judicial d, proceso e, usuarios g,
(SELECT idereg, tippro, idepro, fecreg, motivo, detalle, autor from hechos order by idepro, fecreg desc) as tab1 
where a.idecli=b.idecli and  b.idecli=c.clicon and b.ideemp=c.deucon and a.estcli=3
and c.deucon=d.deujud and c.clicon=d.clijud and c.idecon=d.idecon
and d.clijud=e.clicon and d.deujud=e.deucon and d.idejud=e.idejud
and e.idepro=tab1.idepro and tab1.tippro=1
group by a.apecli, a.nomcli, b.nomemp, tab1.idepro
UNION ALL
SELECT 'PN' as tipcli, a.apecli, a.nomcli, tab1.idereg as registro, e.clicon, e.exppro, e.juzpro, e.esppro, e.tipcon, e.deucon, e.idepro,
max(tab1.fecreg) as fecha, tab1.detalle, g.Usu_Des as autor, tab1.idepro as ideproceso 
from clientes a, deudores b, conciliacion c, judicial d, proceso e, usuarios g,
(SELECT idereg, tippro, idepro, fecreg, motivo, detalle, autor from hechos order by idepro, fecreg desc) as tab1 
where a.idecli=b.idecli and  b.idecli=c.clicon and b.idedeu=c.deucon and a.estcli=3
and c.deucon=d.deujud and c.clicon=d.clijud and c.idecon=d.idecon
and d.clijud=e.clicon and d.deujud=e.deucon and d.idejud=e.idejud
and e.idepro=tab1.idepro and tab1.tippro=1
group by a.apecli, a.nomcli, b.apedeu, tab1.idepro
order by apecli
";
}

if ($r_jurcli<>"")
{
	if ($where<>"")	
	    $sql2 = "SELECT 'PJ' as tipcli, tab1.idereg as registro, e.clicon, e.exppro, e.juzpro, e.esppro, e.tipcon, e.deucon, e.idepro,
max(tab1.fecreg) as fecha, tab1.detalle, g.Usu_Des as autor, tab1.idepro as ideproceso
from jclientes a, jempresas b, jconciliacion c, jjudicial d, jproceso e, usuarios g,
(SELECT idereg, tippro, idepro, fecreg, motivo, detalle, autor from hechos order by idepro, fecreg desc) as tab1 
where a.idecli=b.idecli and  b.idecli=c.clicon and b.ideemp=c.deucon
and c.deucon=d.deujud and c.clicon=d.clijud and c.idecon=d.idecon
and d.clijud=e.clicon and d.deujud=e.deucon and d.idejud=e.idejud
and e.idepro=tab1.idepro and $where and (e.clicon in ($r_jurcli))
group by a.nomcli, b.nomemp, tab1.idepro";
	else
	    $sql2 = "SELECT 'PJ' as tipcli, tab1.idereg as registro, e.clicon, e.exppro, e.juzpro, e.esppro, e.tipcon, e.deucon, e.idepro,
max(tab1.fecreg) as fecha, tab1.detalle, g.Usu_Des as autor, tab1.idepro as ideproceso
from jclientes a, jempresas b, jconciliacion c, jjudicial d, jproceso e, usuarios g,
(SELECT idereg, tippro, idepro, fecreg, motivo, detalle, autor from hechos order by idepro, fecreg desc) as tab1 
where a.idecli=b.idecli and  b.idecli=c.clicon and b.ideemp=c.deucon
and c.deucon=d.deujud and c.clicon=d.clijud and c.idecon=d.idecon
and d.clijud=e.clicon and d.deujud=e.deucon and d.idejud=e.idejud
and e.idepro=tab1.idepro and e.clicon in ($r_jurcli)
group by a.nomcli, b.nomemp, tab1.idepro";
}
else
{
	if ($where<>"")	
	    $sql2 = "SELECT 'PJ' as tipcli, tab1.idereg as registro, e.clicon, e.exppro, e.juzpro, e.esppro, e.tipcon, e.deucon, e.idepro,
max(tab1.fecreg) as fecha, tab1.detalle, g.Usu_Des as autor, tab1.idepro as ideproceso
from jclientes a, jempresas b, jconciliacion c, jjudicial d, jproceso e, usuarios g,
(SELECT idereg, tippro, idepro, fecreg, motivo, detalle, autor from hechos order by idepro, fecreg desc) as tab1 
where a.idecli=b.idecli and  b.idecli=c.clicon and b.ideemp=c.deucon
and c.deucon=d.deujud and c.clicon=d.clijud and c.idecon=d.idecon
and d.clijud=e.clicon and d.deujud=e.deucon and d.idejud=e.idejud
and e.idepro=tab1.idepro and tab1.tippro=2 and where $where";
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

if ($sql<>"")
{
	$result = executeQuery($pdo, $sql);
	if (!$result) {
		die('Invalid query: ' . $sql . mysql_error());
	}
	$fila  = 0;
	$total = count(getRows($pdo, $result));
	if($total> 0)
	{
		while($row = mysql_fetch_array($result))
		{
			$fila++;
			$resto = $fila % 2;			
			$d_idereg= $row['registro'];
			$d_exppro= $row['exppro'];
			$d_clicon= $row['clicon'];
			$d_deucon= $row['deucon'];
			$d_tipcon= $row['tipcon'];
			$d_idepro= $row['idepro'];
			$d_tipcli= $row['tipcli'];
			$d_juzpro= $row['juzpro'];
			$d_esppro= $row['esppro'];
			$d_fecreg= pfecha($row['fecha']);
			$d_motivo= $row['motivo'];
			$d_detall= $row['detalle'];
			$d_archiv= $row['archivo'];
			$d_autor = $row['autor'];
			$d_idepro= $row['ideproceso'];
			$d_estbor= $row['borrado'];	
			//------------------------------------------------------
			// Nombre del cliente - demandante
			//------------------------------------------------------
			if ($d_tipcli=='PN')
			    $sqln= "select concat(apecli,' ',nomcli) as nomcli from clientes where idecli=$d_clicon";
			if ($d_tipcli=='PJ')
			    $sqln= "select nomcli from jclientes where idecli=$d_clicon";
			// echo $sqln;
			$result3 = executeQuery($pdo, $sqln);
			if (!$result3) {
				die('Invalid query: ' . $sql . mysql_error());
			}
			$total3 = count(getRows($pdo, $result3));
			if($total3 > 0)
			{
				while($row3 = mysql_fetch_array($result3))
				{
					$d_nomcli= $row3['nomcli'];
				}
				mysql_free_result($result3);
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
					    $sqln= "select concat(nomdeu,' ',apedeu) as nomdeu, borrado from deudores where idedeu=$d_deucon";
					if ($d_tipcon==2) // Empresa
					    $sqln= "select nomemp as nomdeu, borrado from empresas where ideemp=$d_deucon";
			}
			if ($d_tipcli=='PJ')
			{
					if ($d_tipcon==1) // Persona Natural
					    $sqln= "select concat(nomdeu,' ',apedeu) as nomdeu, borrado from jdeudores where idedeu=$d_deucon";
					if ($d_tipcon==2) // Empresa
					    $sqln= "select nomemp as nomdeu, borrado from jempresas where ideemp=$d_deucon";
			}
			// echo $sqln;
			if ($sqln<>"")
			{
			$result3 = executeQuery($pdo, $sqln);
			if (!$result3) {
				die('Invalid query: ' . $sql . mysql_error());
			}
			$total3 = count(getRows($pdo, $result3));
			if($total3 > 0)
			{
				while($row3 = mysql_fetch_array($result3))
				{
					$d_nomdeu= $row3['nomdeu'];
					$r_bordeu= $row3['borrado'];
				}
				mysql_free_result($result3);
			}
			}
			//------------------------------------------------------			
			
if ($d_estbor==1)
    $celda = ' style="background-color: #FAAFBA;" ';
else
    $celda = '';
		if ($resto==0)
    	    	echo '<tr class="selectable">';
	        else
    	    	echo '<tr class="selectable selected">';
?>
				      <td <?php echo $celda; ?> class="center"><?php echo $d_nomcli; ?></td>
					  <td <?php echo $celda; ?> class="center"><?php echo $d_nomdeu; ?></td>
					  <td <?php echo $celda; ?> class="center"><?php echo $d_exppro; ?></td>
					  <td <?php echo $celda; ?> class="center"><?php echo $d_juzpro; ?></td>
					  <td <?php echo $celda; ?> class="center"><?php echo $d_esppro; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_fecreg; ?></td>
                      <!--<td <?php echo $celda; ?> class="center"><?php echo $d_motivo; ?></td>-->
                      <td <?php echo $celda; ?> class="center"><?php echo $d_detall; ?></td>
                      <!--<td <?php echo $celda; ?> class="center"><a href="images/<?php echo $d_archiv; ?>" target="_blank"><?php echo $d_archiv; ?></a></td>-->
                      <!--<td <?php echo $celda; ?> class="center"><?php echo $d_autor; ?></td>-->
                      <td <?php echo $celda; ?> class="center">						
						<a title="Ver Registro" href="#" onClick="VerRegistroSeg('<?php echo $d_tipcli; ?>',<?php echo $d_idepro; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                      	<!--<a title="Eliminar" href="#" onClick="eliminar(1,<?php echo $d_idereg; ?>);" class="btn btn-danger"><i class="fa fa-trash-o"></i></a>-->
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
                                <!--<a href="#modal-login" data-toggle="modal" class="btn btn-primary" onClick="limpiar();" <?php echo $pergrabar; ?>><i class="fa fa-fw fa-file"></i> A&ntilde;adir fila</a>-->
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
                                                            <div class="form-group">
                                                                <label for="motivo" class="col-sm-2 control-label">Motivo:</label>
                                                                <div class="col-sm-10">
                                                                     <textarea rows="3" class="form-control span8" id="motivo" name="motivo" ></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="detalle" class="col-sm-2 control-label">Detalle:</label>
                                                                <div class="col-sm-10">
                                                                    <textarea rows="3" class="form-control span8" id="detalle" name="detalle" ></textarea>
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
                                                                <label for="motivo" class="col-sm-2 control-label">Autor:</label>
                                                                <div class="col-sm-10">
                                              <select class="form-control" id="autuno" name="autuno" >
                                              <option value="00"></option>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------
$sql    = "select * from usuarios order by Usu_Des";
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
		$d_usucod = $row['Usu_Cod'];
		$d_usunom = $row['Usu_Des'];
		echo '<option value="'.$d_usucod.'">'.$d_usunom.'</option>';
	}
}
mysql_free_result($result);
?>                                        
                                            </select>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <div class="col-sm-offset-2 col-sm-10">
                                                                    <button type="button" class="btn btn-save" id="botonSubidor" onclick="regHecho();">Grabar</button>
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



</div>
        </div>
    </div>
    <!-- // Main Container Fluid END -->
</body>
</html>