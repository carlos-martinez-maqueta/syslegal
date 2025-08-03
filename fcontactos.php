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
$r_buscar = $_REQUEST["v_buscar"];
?>
<head>
    <title>.:: Ingreso de Contactos ::.</title>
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
    <script>

</script>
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
            'assets/components/library/propio/fcontacto.js'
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
function createRequest()
{var r;if(window.XMLHttpRequest)r=new XMLHttpRequest();else if(window.ActiveXObject)r=new ActiveXObject("Microsoft.XMLHTTP");return r;}
function sendRequest(u,r)
{eval(r+".abort();");u=u+("&timestamp="+new Date().getTime());u=u.replace(/\"/gi,'\\\"');eval(r+".onreadystatechange = handle_"+r+";");eval(r+".open(\"GET\",\""+u+"\",true);");eval(r+".send(null)");}
function sendRequestPost(ph,pa,r)
{eval(r+".abort();");pa=pa+("&timestamp="+encodeURIComponent(new Date().getTime()));eval(r+".onreadystatechange = handle_"+r+";");eval(r+".open(\"POST\",\""+ph+"\",true);");eval(r+".setRequestHeader(\"Content-type\",\"application/x-www-form-urlencoded\");");eval(r+".setRequestHeader(\"Content-length\","+pa.length+");");eval(r+".setRequestHeader(\"Connection\",\"close\");");eval(r+".send(pa);");}
function completeRequest(r)
{if(r.readyState==4){if(r.status==200)
return"complete";else
return"error";}
else{return"loading";}}	
	</script>
</head>
<body class="scripts-async">
    <!-- Main Container Fluid -->
    <div class="container-fluid menu-hidden">
<?php
include("topmenu.php");
?>

            <!-- // END navbar -->
<div class="innerLR">
                <!-- Form --><!-- // Form END -->
<!-- vep -->
      <h3>Contactos por Cliente</h3>
                <!-- Widget -->
                <div class="widget widget-body-white">
                    <!-- Widget heading -->
              <div class="input-group">
                    <input type="text" class="form-control" name="buscar" id="buscar">
                    <span class="input-group-btn">
                        <button class="btn btn-primary rounded-none" type="button" onClick="buscar();"><i class="fa fa-search"></i>
                        </button>
                    </span>
                    </form>
                </div>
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
                                    <th class="center">Nro Documento</th>
                                    <th>Nombre</th>
                                    <th class="center">Tel&eacute;fono</th>
                                    <th>Distrito</th>
                                    <th>Direcci&oacute;n</th>
                                    <th class="center" style="width: 150px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------
if (trim($r_buscar)=="")
	$sql    = "SELECT a.*, (SELECT b.nombre FROM ubigeo b WHERE a.depcli=b.coddpto AND b.codprov=0 AND b.coddist=0) AS departamento, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=0) AS provincia, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=a.discli) AS distrito FROM clientes a";
else
{
	if(is_numeric(trim($r_buscar)))
		$sql    = "SELECT a.*, (SELECT b.nombre FROM ubigeo b WHERE a.depcli=b.coddpto AND b.codprov=0 AND b.coddist=0) AS departamento, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=0) AS provincia, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=a.discli) AS distrito FROM clientes a where doccli=$r_buscar";
	else
		$sql    = "SELECT a.*, (SELECT b.nombre FROM ubigeo b WHERE a.depcli=b.coddpto AND b.codprov=0 AND b.coddist=0) AS departamento, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=0) AS provincia, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=a.discli) AS distrito FROM clientes a where a.apecli like '%$r_buscar%' or a.nomcli='%$r_buscar%'";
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
		$fila++;
		$resto = $fila % 2;
		$d_idecli= $row['idecli'];
		$d_nomcli= $row['nomcli'];
		$d_apecli= $row['apecli'];
		$d_ruccli= $row['ruccli'];
		$d_doccli= $row['doccli'];
		$d_carcli= $row['carcli'];
		$d_dircli= $row['dircli'];
		$d_depcli= $row['departamento'];
		$d_procli= $row['provincia'];
		$d_discli= $row['distrito'];
		$d_telcli= $row['telcli'];
		$d_movcli= $row['movcli'];
		$d_feccli= $row['feccli'];
		$d_maicli= $row['maicli'];
		$length  = strrpos($d_feccli," ");
		$newDate = explode( "-" , substr($d_feccli,$length));
		$d_feccli= $newDate[2]."-".$newDate[1]."-".$newDate[0];		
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
                      <td <?php echo $celda; ?> class="center"><?php echo $d_idecli; ?></td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_doccli; ?></td>
                      <td <?php echo $celda; ?>>
                          <strong><?php echo $d_apecli.' '.$d_nomcli; ?></strong>
                      </td>
                      <td <?php echo $celda; ?> class="center"><?php echo $d_telcli; ?></td>
                      <td <?php echo $celda; ?>><?php echo $d_depcli.' / '.$d_procli.' / '.$d_discli; ?></td>
                      <td <?php echo $celda; ?>><?php echo $d_dircli; ?></td>
                      <td <?php echo $celda; ?> class="center">
                          <div class="btn-group btn-group-sm">
                               <a href="#" onClick="VerContacto(<?php echo $d_idecli; ?>);" class="btn btn-default" title="Editar contacto" ><i class="fa fa-eye"></i></a>
                               <a href="#" onClick="VerCliente(<?php echo $d_idecli; ?>);" class="btn btn-success" title="Editar cliente" ><i class="fa fa-male"></i></a>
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

<!-- vep -->        
          </div>
        </div>
    </div>
    <!-- // Main Container Fluid END -->
</body>
</html>