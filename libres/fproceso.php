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
$r_buscar = trim($r_buscar);
$d_estbor = 0;
?>
<head>
    <title>.:: Datos del Proceso ::.</title>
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
            'assets/components/library/propio/fproceso.js'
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
            
<div class="innerLR">
<!-- vep -->
            <h3>Lista de Contratos para Proceso </h3>
              <div class="input-group">
                    <input type="text" class="form-control" name="buscar" id="buscar">
                    <span class="input-group-btn">
                        <button class="btn btn-primary rounded-none" type="button" onClick="buscar();"><i class="fa fa-search"></i>
                        </button>
                    </span>
                    </form>
                </div>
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
                                    <th style="width: 1%;" class="uniformjs">
                                        No.
                                    </th>
                                    <th>Tipo Deudor</th>
                                    <th>Documento</th>
                                    <th>Nombre del demandado</th>
                                    <th>Tiene proceso</th>
                                    <th>Moneda</th>
                                    <th class="right">Pretensi&oacute;n</th>
                                    <!--th>Gastos procesales</th-->
                                    <!--th>Doc. Cliente</th-->
                                    <th>Nombre del demandante</th>
                                    <th class="center" style="width: 150px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
// ------------------------------------------------------------------
// Se construye lista de clientes
// ------------------------------------------------------------------
if (trim($r_buscar)=="")
{
$sql    = "
SELECT 1 as itmdeu, 'Persona Deudora' AS tipdeu, a.tipjud, a.idejud, a.deujud AS idedeu, b.dnideu AS docdeu, CONCAT(b.apedeu,' ',b.nomdeu) AS nomdeu, c.idecli, c.doccli, CONCAT(c.apecli,' ',c.nomcli) AS nomcli, a.md1jud, a.monjud, a.md2jud, a.demjud+a.caujud+a.segjud as totcon, b.mdadeu as mdadeu, a.borrado as aborrado, b.borrado as bborrado, c.borrado as cborrado
FROM judicial a, deudores b, clientes c WHERE a.tipjud=1 AND a.deujud=b.idedeu AND b.idecli=c.idecli
UNION ALL
SELECT 2 as itmdeu, 'Empresa Deudora' AS tipdeu, a.tipjud, a.idejud, a.deujud AS idedeu, b.rucemp AS docdeu, b.nomemp AS nomdeu, c.idecli, c.doccli, CONCAT(c.apecli,' ',c.nomcli) AS nomcli, a.md1jud, a.monjud, a.md2jud, a.demjud+a.caujud+a.segjud as totcon, b.mdaemp as mdadeu, a.borrado as aborrado, b.borrado as bborrado, c.borrado as cborrado
FROM judicial a, empresas b, clientes c WHERE a.tipjud=2 AND a.deujud=b.ideemp AND b.idecli=c.idecli
ORDER BY nomdeu";
}
else
{
	if(is_numeric(trim($r_buscar)))
	{
$sql    = "
SELECT 1 as itmdeu, 'Persona Deudora' AS tipdeu, a.tipjud, a.idejud, a.deujud AS idedeu, b.dnideu AS docdeu, CONCAT(b.apedeu,' ',b.nomdeu) AS nomdeu, c.idecli, c.doccli, CONCAT(c.apecli,' ',c.nomcli) AS nomcli, a.md1jud, a.monjud, a.md2jud, a.demjud+a.caujud+a.segjud as totcon, b.mdadeu as mdadeu, a.borrado as aborrado, b.borrado as bborrado, c.borrado as cborrado
FROM judicial a, deudores b, clientes c WHERE a.tipjud=1 AND a.deujud=b.idedeu AND b.idecli=c.idecli AND (b.dnideu like '%$r_buscar%' OR c.doccli like '%$r_buscar%')
UNION ALL
SELECT 2 as itmdeu, 'Empresa Deudora' AS tipdeu, a.tipjud, a.idejud, a.deujud AS idedeu, b.rucemp AS docdeu, b.nomemp AS nomdeu, c.idecli, c.doccli, CONCAT(c.apecli,' ',c.nomcli) AS nomcli, a.md1jud, a.monjud, a.md2jud, a.demjud+a.caujud+a.segjud as totcon, b.mdaemp as mdadeu, a.borrado as aborrado, b.borrado as bborrado, c.borrado as cborrado
FROM judicial a, empresas b, clientes c WHERE a.tipjud=2 AND a.deujud=b.ideemp AND b.idecli=c.idecli AND (b.rucemp like '%$r_buscar%' OR c.doccli like '%$r_buscar%')
ORDER BY nomdeu";
	}
	else
	{
$sql    = "
SELECT 1 as itmdeu, 'Persona Deudora' AS tipdeu, a.tipjud, a.idejud, a.deujud AS idedeu, b.dnideu AS docdeu, CONCAT(b.apedeu,' ',b.nomdeu) AS nomdeu, c.idecli, c.doccli, CONCAT(c.apecli,' ',c.nomcli) AS nomcli, a.md1jud, a.monjud, a.md2jud, a.demjud+a.caujud+a.segjud as totcon, b.mdadeu as mdadeu, a.borrado as aborrado, b.borrado as bborrado, c.borrado as cborrado
FROM judicial a, deudores b, clientes c WHERE a.tipjud=1 AND a.deujud=b.idedeu AND b.idecli=c.idecli AND (b.nomdeu LIKE '%$r_buscar%' OR b.apedeu LIKE '%$r_buscar%' OR c.nomcli LIKE '%$r_buscar%')
UNION ALL
SELECT 2 as itmdeu, 'Empresa Deudora' AS tipdeu, a.tipjud, a.idejud, a.deujud AS idedeu, b.rucemp AS docdeu, b.nomemp AS nomdeu, c.idecli, c.doccli, CONCAT(c.apecli,' ',c.nomcli) AS nomcli, a.md1jud, a.monjud, a.md2jud, a.demjud+a.caujud+a.segjud as totcon, b.mdaemp as mdadeu, a.borrado as aborrado, b.borrado as bborrado, c.borrado as cborrado
FROM judicial a, empresas b, clientes c WHERE a.tipjud=2 AND a.deujud=b.ideemp AND b.idecli=c.idecli AND (b.nomemp LIKE '%$r_buscar%' OR c.nomcli LIKE '%$r_buscar%')
ORDER BY nomdeu";	
	}
}
// echo $sql;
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
			$d_impdeu= number_format($row['monjud'], 2, '.', ',');
			$d_mdadeu= $row['mdadeu'];
			$d_totdeu= number_format($row['totcon'], 2, '.', ',');
			$d_idecli= $row['idecli'];
			$d_nomcli= $row['nomcli'];
			$d_tipcli= $row['tipcli'];
			$d_doccli= $row['doccli'];
			$d_idejud= $row['idejud'];
			$d_aaabor= $row['aborrado'];
			$d_bbbbor= $row['bborrado'];
			$d_cccbor= $row['cborrado'];
			// ------------------------------------------------------------------
			// Se revisa si tiene proceso
			// ------------------------------------------------------------------
			$sql2   = "select * from proceso where tipcon=$d_itmdeu and deucon=$d_idedeu and clicon=$d_idecli and idejud=$d_idejud";
			//echo $sql2;
			$result2= executeQuery($pdo, $sql2);
			$total2 = count(getRows($pdo, $result2));
			if($total2> 0)
			{
				 while($row2 = mysql_fetch_array($result2))
				 {
				    $d_idepro= $row2['idepro'];
				    $d_estbor= $row2['borrado'];
						$d_impdeu= number_format($row2['monpro'], 2, '.', ',');
						$d_mdadeu= $row2['mdapro'];
					  if (($d_aaabor==1) or ($d_bbbbor==1) or ($d_cccbor==1) or ($d_estbor==1))
					      $celda = ' style="background-color: #FAAFBA;" ';
					  else
					      $celda = '';
				    $tiene = 'SI';
						$fila++;
						$resto = $fila % 2;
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
<?php                  
				 }
			}
			else
			{
				 $fila++;
				 $resto = $fila % 2;
   			 $d_idepro= '0';
			   $tiene = 'NO';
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