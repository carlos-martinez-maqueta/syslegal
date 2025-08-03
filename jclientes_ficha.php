
<?php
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
if ($r_codcli > 0) {
    $sql = "SELECT * FROM jclientes WHERE idecli = $r_codcli ORDER BY nomcli";
    $rows = getRows($pdo, $sql);
    $total = count($rows);
    
    if ($total > 0) {
        $row = $rows[0];
        $d_idecli = $row['idecli'];
        $d_nomcli = $row['nomcli'];
        $d_doccli = $row['doccli'];
        $d_dircli = $row['dircli'];
        $d_depcli = sprintf("%02d", $row['depcli']);
        $d_procli = sprintf("%02d", $row['procli']);
        $d_discli = sprintf("%02d", $row['discli']);
        $d_telcli = $row['telcli'];
        $d_maicli = $row['maicli'];
        $d_estcli = $row['estcli'];
        $d_webcli = $row['webcli'];
        $d_borrado = $row['borrado'];
        if ($d_borrado == 1)
            $celda = ' style="background-color: #FAAFBA;" ';
        else
            $celda = '';
    } else {
        $d_idecli = '';
        $d_nomcli = '';
        $d_doccli = '';
        $d_dircli = '';
        $d_depcli = '';
        $d_procli = '';
        $d_discli = '';
        $d_telcli = '';
        $d_maicli = '';
        $d_webcli = '';
    }
} else {
    $d_idecli = '';
    $d_nomcli = '';
    $d_doccli = '';
    $d_dircli = '';
    $d_depcli = '';
    $d_procli = '';
    $d_discli = '';
    $d_telcli = '';
    $d_maicli = '';
    $d_webcli = '';
}
?>
<head>
    <title>.:: Expediente ::.</title>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimum-scale=1.0, maximum-scale=1.0">
    <link rel="stylesheet" href="assets/css/admin/module.admin.stylesheet-complete.sidebar_type.collapse.min.css"/>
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
        core: [
            'assets/components/library/jquery/jquery.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/library/modernizr/modernizr.js?v=v1.0.3-rc2&sv=v0.0.1.1'
        ],
        plugins_dependency: [
            'assets/components/library/bootstrap/js/bootstrap.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/library/jquery/jquery-migrate.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/common/forms/editors/wysihtml5/assets/lib/js/wysihtml5-0.3.0_rc2.min.js?v=v1.0.3-rc2&sv=v0.0.1.1',
            'assets/components/library/propio/jclientes_ficha.js'
        ],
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

<div class="innerLR">
    <form class="form-horizontal margin-none" id="validateSubmitForm" method="get" autocomplete="off">
        <div class="widget">
            <div class="widget-head">
                <h4 class="heading">DATOS DEL CLIENTE (PERU RECUPERA)</h4>
            </div>
            <div class="widget-body innerAll inner-2x">
                <div class="row innerLR">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="nombres">Empresa:&nbsp;*</label>
                            <div class="col-md-8">
                                <input class="form-control" id="nombres" name="nombres" type="text" value="<?php echo $d_nomcli; ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="carnet">RUC:&nbsp;*</label>
                            <div class="col-md-8">
                                <input type="text" id="inputmask-ruc" name="inputmask-ruc" class="form-control span8" value="<?php echo $d_doccli; ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="departamento">Departamento:&nbsp;*</label>
                            <div class="col-md-4">
                                <select class="col-md-4" style="width:190px" onchange="datosP(this.value)" id="departamento" name="departamento" >
                                    <option value="00"></option>
<?php
$sql = "SELECT * FROM ubigeo WHERE codprov=0 AND coddist=0";
$rows = getRows($pdo, $sql);
if (count($rows) > 0) {
    foreach ($rows as $row) {
        $d_coddpto = $row['coddpto'];
        $d_nombre  = $row['nombre'];
        if ($d_depcli == $d_coddpto) {
            echo '<option value="'.$d_coddpto.'" selected>'.$d_nombre.'</option>';
        } else {
            echo '<option value="'.$d_coddpto.'">'.$d_nombre.'</option>';
        }
    }
}
?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="provincia">Provincia:&nbsp;*</label>
                            <div class="col-md-8">
                                <select class="col-md-4" style="width:190px"  id="provincia" name="provincia"  onchange="datosD(this.value)">
<?php
if ($d_procli > 0) {
    $sql = "SELECT * FROM ubigeo WHERE coddpto = ? AND codprov <> 0 AND coddist = 0";
    $rows = getRows($pdo, $sql, [$d_depcli]);
    foreach ($rows as $row) {
        $d_codprov = $row['codprov'];
        $d_nombre  = $row['nombre'];
        if ($d_codprov == $d_procli) {
            echo '<option value="'.$d_codprov.'" selected>'.$d_nombre.'</option>';
        } else {
            echo '<option value="'.$d_codprov.'">'.$d_nombre.'</option>';
        }
    }
}
?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="distrito">Distrito:&nbsp;*</label>
                            <div class="col-md-8">
                                <select class="col-md-4" style="width:190px"  id="distrito" name="distrito" >
<?php
if ($d_procli > 0) {
    $sql = "SELECT * FROM ubigeo WHERE coddpto=? AND codprov=? AND coddist<>0";
    $rows = getRows($pdo, $sql, [$d_depcli, $d_procli]);
    foreach ($rows as $row) {
        $d_coddist = $row['coddist'];
        $d_nombre  = $row['nombre'];
        if ($d_discli == $d_coddist)
            echo '<option value="'.$d_coddist.'" selected>'.$d_nombre.'</option>';
        else
            echo '<option value="'.$d_coddist.'">'.$d_nombre.'</option>';
    }
}
?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="direccion">Direcci&oacute;n:&nbsp;*</label>
                            <div class="col-md-8">
                                <input class="form-control" id="direccion" name="direccion" type="text" value="<?php echo $d_dircli; ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" >Tel&eacute;fono fijo:</label>
                            <div class="col-md-8">
                                <input type="text" id="inputmask-tel" name="inputmask-tel" class="form-control span8" value="<?php echo $d_telcli; ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" >Email:</label>
                            <div class="col-md-8">
                                <input type="email" class="form-control span8" id="email" name="email" value="<?php echo $d_maicli; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" >WEB:</label>
                            <div class="col-md-8">
                                <input type="email" class="form-control span8" id="web" name="web" value="<?php echo $d_webcli; ?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="separator"></div>
                <div class="form-actions">
                    <button type="button" id="btnGrabar" name="btnGrabar" class="btn btn-primary" onClick="grabar();" <?php echo $pergrabar; ?>><i class="fa fa-check-circle"></i> Grabar</button>
<?php if ($d_borrado!=1) { ?>
                    <button type="button" id="btnEliminar" class="btn btn-danger" name="btnEliminar" <?php if ($r_codcli=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Archivar</button>
<?php } else { ?>
                    <button type="button" id="btnRestaurar" class="btn btn-danger" name="btnRestaurar" <?php if ($r_codcli=='') echo 'disabled="disabled"'; ?> <?php echo $perborrar; ?>><i class="fa fa-trash-o"></i> Restaurar</button>
<?php } ?>
                    <button class="btn btn-primary" type="button" onClick="window.open('<?php echo $url; ?>');"><i class="fa fa-fw fa-print" ></i> Imprimir</button>
                    <button type="button" id="btnCancelar" name="btnCancelar" class="btn btn-primary" onClick="cancelar();"><i class="fa fa-file"></i> Lista de Clientes</button>
                    <input type="text" class="form-control span8" id="codcli" name="codcli" style="display:none" value="<?php echo $r_codcli; ?>">
                    <input type="text" class="form-control span8" id="flgbor" name="flgbor" style="display:none" value="<?php echo $d_borrado; ?>">
                </div>
            </div>
        </div>
    </form>
    <input type="text" class="form-control span8" id="txtcodopc" name="txtcodopc" style="display:none">
    <input type="text" class="form-control span8" id="txtidereg" name="txtidereg" style="display:none">

    <!-- Lista de Deudores: Persona Natural -->
    <div class="widget widget-body-white">
        <div class="widget-head">
            <h4 class="heading">Lista de Deudores: Persona Natural</h4>
        </div>
        <div class="widget-body">
            <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                <thead>
                    <tr>
                        <th class="center">No.</th>
                        <th>Nombre</th>
                        <th class="center">Direccion</th>
                        <th class="center" style="width: 150px;">Opciones</th>
                    </tr>
                </thead>
                <tbody>
<?php
if (trim($r_codcli)!="") {
    $sql = "SELECT * FROM jdeudores WHERE idecli=? order by apedeu, nomdeu";
    $rows = getRows($pdo, $sql, [$r_codcli]);
    $fila = 0;
    foreach ($rows as $row) {
        $fila++;
        $resto = $fila % 2;
        $d_idedeu= $row['idedeu'];
        $d_nomdeu= $row['nomdeu'];
        $d_apedeu= $row['apedeu'];
        $d_dirdeu= $row['dirdeu'];
        $d_estbor= $row['borrado'];
        $celda = ($d_estbor==1) ? ' style="background-color: #FAAFBA;" ' : '';
        echo ($resto==0) ? '<tr class="selectable">' : '<tr class="selectable selected">';
?>
        <td <?php echo $celda; ?> class="center"><?php echo $d_idedeu; ?></td>
        <td <?php echo $celda; ?>>
            <strong><a href="#" onClick="VerDeudor(<?php echo $r_codcli; ?>,<?php echo $d_idedeu; ?>);" ><?php echo $d_apedeu.' '.$d_nomdeu; ?></a></strong>
        </td>
        <td <?php echo $celda; ?> class="center"><?php echo $d_dirdeu; ?></td>
        <td <?php echo $celda; ?> class="center">
            <div class="btn-group btn-group-sm">
                <a title="Editar deudor" href="#" onClick="VerDeudor(<?php echo $r_codcli; ?>,<?php echo $d_idedeu; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
            </div>
        </td>
    </tr>
<?php
    }
}
?>
    <tr>
        <td class="center" colspan=9>
            <a href="#modal-cautelar" data-toggle="modal" id="frm-cautelar" class="btn btn-primary" style="display:none"></a>
            <button class="btn btn-primary" style="margin-top:15px;" type="button" onClick="AddDeudor(<?php echo $r_codcli; ?>);"><i class="fa fa-file" ></i> Nuevo</button>
        </td>
    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Lista de Deudores: Persona Juridica -->
    <div class="widget widget-body-white">
        <div class="widget-head">
            <h4 class="heading">Lista de Deudores: Persona Juridica</h4>
        </div>
        <div class="widget-body">
            <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                <thead>
                    <tr>
                        <th class="center">No.</th>
                        <th>RUC</th>
                        <th>Empresa</th>
                        <th class="center">Direccion</th>
                        <th class="center" style="width: 150px;">Opciones</th>
                    </tr>
                </thead>
                <tbody>
<?php
if (trim($r_codcli)!="") {
    $sql = "SELECT * FROM jempresas WHERE idecli=? order by nomemp";
    $rows = getRows($pdo, $sql, [$r_codcli]);
    $fila = 0;
    foreach ($rows as $row) {
        $fila++;
        $resto = $fila % 2;
        $d_ideemp= $row['ideemp'];
        $d_rucemp= $row['rucemp'];
        $d_nomemp= $row['nomemp'];
        $d_diremp= $row['diremp'];
        $d_estbor= $row['borrado'];
        $celda = ($d_estbor==1) ? ' style="background-color: #FAAFBA;" ' : '';
        echo ($resto==0) ? '<tr class="selectable">' : '<tr class="selectable selected">';
?>
        <td <?php echo $celda; ?> class="center"><?php echo $fila; ?></td>
        <td <?php echo $celda; ?> class="left"><?php echo $d_rucemp; ?></td>
        <td <?php echo $celda; ?>>
            <strong><a href="#" onClick="VerEmpresa(<?php echo $r_codcli; ?>,<?php echo $d_ideemp; ?>);" ><?php echo $d_nomemp; ?></a></strong>
        </td>
        <td <?php echo $celda; ?> class="center"><?php echo $d_diremp; ?></td>
        <td <?php echo $celda; ?> class="center">
            <div class="btn-group btn-group-sm">
                <a title="Editar empresa" href="#" onClick="VerEmpresa(<?php echo $r_codcli; ?>,<?php echo $d_ideemp; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
            </div>
        </td>
    </tr>
<?php
    }
}
?>
    <tr>
        <td class="center" colspan=9>
            <a href="#modal-cautelar" data-toggle="modal" id="frm-cautelar" class="btn btn-primary" style="display:none"></a>
            <button class="btn btn-primary" style="margin-top:15px;" type="button" onClick="AddEmpresa(<?php echo $r_codcli; ?>);"><i class="fa fa-file" ></i> Nuevo</button>
        </td>
    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Procesos -->
    <div class="widget widget-body-white">
        <div class="widget-head">
            <h4 class="heading">Procesos</h4>
        </div>
        <div class="widget-body">
            <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                <thead>
                    <tr>
                        <th style="width: 1%;" class="uniformjs">No.</th>
                        <th>Tipo Deudor</th>
                        <th>No. Documento</th>
                        <th>Deudor</th>
                        <th>Asunto</th>
                        <th>Tiene proceso</th>
                        <th>Expediente</th>
                        <th>Cliente</th>
                        <th class="center" style="width: 150px;">Opciones</th>
                    </tr>
                </thead>
                <tbody>
<?php
if (trim($r_codcli)!="") {
    $sql = "
        SELECT 1 as itmdeu, 'Persona Deudora' AS tipdeu, b.idedeu AS idedeu, b.dnideu AS docdeu, CONCAT(b.apedeu,' ',b.nomdeu) AS nomdeu, c.idecli, c.doccli, c.nomcli AS nomcli, b.mdadeu as mdadeu, b.borrado as bborrado, c.borrado as cborrado
        FROM jdeudores b, jclientes c WHERE b.idecli=c.idecli AND b.idecli=?
        UNION ALL
        SELECT 2 as itmdeu, 'Empresa Deudora' AS tipdeu, b.ideemp AS idedeu, b.rucemp AS docdeu, b.nomemp AS nomdeu, c.idecli, c.doccli, c.nomcli AS nomcli, b.mdaemp as mdadeu, b.borrado as bborrado, c.borrado as cborrado
        FROM jempresas b, jclientes c WHERE b.idecli=c.idecli AND b.idecli=?
        ORDER BY nomdeu";
    $rows = getRows($pdo, $sql, [$r_codcli, $r_codcli]);
    $fila = 0;
    foreach ($rows as $row) {
        $d_itmdeu= $row['itmdeu'];
        $d_tipdeu= $row['tipdeu'];
        $d_idedeu= $row['idedeu'];
        $d_docdeu= $row['docdeu'];
        $d_nomdeu= $row['nomdeu'];
        $d_idecli= $row['idecli'];
        $d_nomcli= $row['nomcli'];
        $d_doccli= $row['doccli'];
        $d_idejud= $row['idedeu'];
        $d_bbbbor= $row['bborrado'];
        $d_cccbor= $row['cborrado'];
        // Buscar procesos
        $sql2 = "SELECT * FROM jproceso WHERE tipcon=? AND deucon=? AND clicon=? AND idejud=?";
        $rows2 = getRows($pdo, $sql2, [$d_itmdeu, $d_idedeu, $d_idecli, $d_idejud]);
        if (count($rows2) > 0) {
            foreach ($rows2 as $row2) {
                $fila++;
                $resto = $fila % 2;
                $d_idepro= $row2['idepro'];
                $d_estbor= $row2['borrado'];
                $d_asupro= $row2['asupro'];
                $d_exppro= $row2['exppro'];
                $tiene = 'SI';
                $celda = (($d_bbbbor==1) || ($d_cccbor==1) || ($d_estbor==1)) ? ' style="background-color: #FAAFBA;" ' : '';
                echo ($resto==0) ? '<tr class="selectable">' : '<tr class="selectable selected">';
?>
        <td <?php echo $celda; ?> class="center uniformjs"><?php echo $fila; ?></td>
        <td <?php echo $celda; ?> class="left"><?php echo $d_tipdeu; ?></td>
        <td <?php echo $celda; ?> class="left"><?php echo $d_docdeu; ?></td>
        <td <?php echo $celda; ?>><strong><?php echo $d_nomdeu; ?></strong></td>
        <td <?php echo $celda; ?> class="left"><?php echo $d_asupro; ?></td>
        <td <?php echo $celda; ?> class="left"><?php echo $tiene; ?></td>
        <td <?php echo $celda; ?> class="left"><?php echo $d_exppro; ?></td>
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
        } else {
            $fila++;
            $resto = $fila % 2;
            $d_idepro= '0';
            $tiene = 'NO';
            $d_asupro = '';
            $d_exppro = '';
            $celda = (($d_bbbbor==1) || ($d_cccbor==1)) ? ' style="background-color: #FAAFBA;" ' : '';
            echo ($resto==0) ? '<tr class="selectable">' : '<tr class="selectable selected">';
?>
        <td <?php echo $celda; ?> class="center uniformjs"><?php echo $fila; ?></td>
        <td <?php echo $celda; ?> class="left"><?php echo $d_tipdeu; ?></td>
        <td <?php echo $celda; ?> class="left"><?php echo $d_docdeu; ?></td>
        <td <?php echo $celda; ?>><strong><?php echo $d_nomdeu; ?></strong></td>
        <td <?php echo $celda; ?> class="left"><?php echo $d_asupro; ?></td>
        <td <?php echo $celda; ?> class="left"><?php echo $tiene; ?></td>
        <td <?php echo $celda; ?> class="left"><?php echo $d_exppro; ?></td>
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
}
?>
                </tbody>
            </table>
        </div>
    </div>
</div>
        </div>
    </div>
    <!-- // Main Container Fluid END -->
</body>
</html>