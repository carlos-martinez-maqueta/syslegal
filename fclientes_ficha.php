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
    $sql = "SELECT * FROM clientes WHERE idecli = ? ORDER BY nomcli";
    $rows = getRows($pdo, $sql, [$r_codcli]);
    if (count($rows) > 0) {
        $row = $rows[0];
        $d_idecli = $row['idecli'];
        $d_nomcli = $row['nomcli'];
        $d_apecli = $row['apecli'];
        $d_tipcli = $row['tipcli'];
        $d_dnicli = $row['dnicli'];
        $d_doccli = $row['doccli'];
        $d_dircli = $row['dircli'];
        $d_depcli = sprintf("%02d", $row['depcli']);
        $d_procli = sprintf("%02d", $row['procli']);
        $d_discli = sprintf("%02d", $row['discli']);
        $d_telcli = $row['telcli'];
        $d_movcli = $row['movcli'];
        $d_estcli = $row['estcli'];
        $d_feccli = pfecha($row['feccli']);
        $d_maicli = $row['maicli'];
        $d_precli = $row['precli'];
        $d_tippro = $row['tippro'];
        $d_borrado = $row['borrado'];
        $celda = ($d_borrado == 1) ? ' style="background-color: #FAAFBA;" ' : '';
    } else {
        $d_idecli = '';
        $d_nomcli = '';
        $d_apecli = '';
        $d_tipcli = '';
        $d_dnicli = '';
        $d_doccli = '';
        $d_dircli = '';
        $d_depcli = '';
        $d_procli = '';
        $d_discli = '';
        $d_telcli = '';
        $d_movcli = '';
        $d_feccli = '';
        $d_maicli = '';
        $d_precli = '';
        $d_tippro = '';
        $d_borrado = '';
        $celda = '';
    }
} else {
    $d_idecli = '';
    $d_nomcli = '';
    $d_apecli = '';
    $d_tipcli = '';
    $d_dnicli = '';
    $d_doccli = '';
    $d_dircli = '';
    $d_depcli = '';
    $d_procli = '';
    $d_discli = '';
    $d_telcli = '';
    $d_movcli = '';
    $d_feccli = '';
    $d_maicli = '';
    $d_precli = '';
    $d_tippro = '';
    $d_borrado = '';
    $celda = '';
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
    <!-- ...scripts omitted for brevity... -->
</head>
<body class="scripts-async">
    <div class="container-fluid menu-hidden">
<?php
include("topmenu.php");
?>
<div class="innerLR">
    <form class="form-horizontal margin-none" id="validateSubmitForm" method="get" autocomplete="off">
        <div class="widget">
            <div class="widget-head">
                <h4 class="heading">Persona Natural</h4>
            </div>
            <div class="widget-body innerAll inner-2x">
                <div class="row innerLR">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="nombres">Nombres:&nbsp;*</label>
                            <div class="col-md-8">
                                <input class="form-control" id="nombres" name="nombres" type="text" value="<?php echo $d_nomcli; ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="apellidos">Apellidos:&nbsp;*</label>
                            <div class="col-md-8">
                                <input class="form-control" id="apellidos" name="apellidos" type="text" value="<?php echo $d_apecli; ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Tipo Documento:</label>
                            <div class="col-md-8">
                                <select class="col-md-4" style="width:190px" id="tipodoc" name="tipodoc">
                                    <option value="0"></option>
                                    <option value="1" <?php if ($d_tipcli==1) echo "selected"; ?>>DNI</option>
                                    <option value="2" <?php if ($d_tipcli==2) echo "selected"; ?>>RUC</option>
                                    <option value="3" <?php if ($d_tipcli==3) echo "selected"; ?>>Carnet Extranjer&iacute;a</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="carnet">Nro de documento:</label>
                            <div class="col-md-8">
                                <input class="form-control" id="documento" name="documento" type="text" value="<?php echo $d_doccli; ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="departamento">Regi&oacute;n:</label>
                            <div class="col-md-4">
                                <select class="col-md-4" style="width:190px" onchange="datosP(this.value)" id="departamento" name="departamento">
                                    <option value="00"></option>
                                        <?php
                                        $sql = "SELECT * FROM ubigeo WHERE codprov=0 AND coddist=0";
                                        $rows = getRows($pdo, $sql);
                                        foreach ($rows as $row) {
                                            $d_coddpto = $row['coddpto'];
                                            $d_nombre  = $row['nombre'];
                                            if ($d_depcli == $d_coddpto)
                                                echo '<option value="'.$d_coddpto.'" selected>'.$d_nombre.'</option>';
                                            else
                                                echo '<option value="'.$d_coddpto.'">'.$d_nombre.'</option>';
                                        }
                                        ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="provincia">Provincia:</label>
                            <div class="col-md-8">
                                <select class="col-md-4" style="width:190px" id="provincia" name="provincia" onchange="datosD(this.value)">
                                    <?php
                                    if ($d_procli > 0) {
                                        $sql = "SELECT * FROM ubigeo WHERE coddpto=? AND codprov<>0 AND coddist=0";
                                        $rows = getRows($pdo, $sql, [$d_depcli]);
                                        foreach ($rows as $row) {
                                            $d_codprov = $row['codprov'];
                                            $d_nombre  = $row['nombre'];
                                            if ($d_codprov == $d_procli)
                                                echo '<option value="'.$d_codprov.'" selected>'.$d_nombre.'</option>';
                                            else
                                                echo '<option value="'.$d_codprov.'">'.$d_nombre.'</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="distrito">Distrito:</label>
                            <div class="col-md-8">
                                <select class="col-md-4" style="width:190px" id="distrito" name="distrito">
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
                            <label class="col-md-4 control-label" for="direccion">Domicilio:</label>
                            <div class="col-md-8">
                                <input class="form-control" id="direccion" name="direccion" type="text" value="<?php echo $d_dircli; ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">M&oacute;vil:</label>
                            <div class="col-md-8">
                                <input type="text" id="inputmask-mov" name="inputmask-mov" class="form-control span8" value="<?php echo $d_movcli; ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Email:</label>
                            <div class="col-md-8">
                                <input type="email" class="form-control span8" id="email" name="email" value="<?php echo $d_maicli; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Pretension:</label>
                            <div class="col-md-8">
                                <select class="col-md-4" style="width:190px" id="precli" name="precli">
                                    <option value="0"></option>
                                    <option value="1" <?php if ($d_precli==1) echo "selected"; ?>>Divorcio</option>
                                    <option value="2" <?php if ($d_precli==2) echo "selected"; ?>>Suma de dinero</option>
                                    <option value="3" <?php if ($d_precli==3) echo "selected"; ?>>Desalojo u ocupante precario</option>
                                    <option value="4" <?php if ($d_precli==4) echo "selected"; ?>>Nulidad de acto juridico</option>
                                    <option value="5" <?php if ($d_precli==5) echo "selected"; ?>>Otorgamiento de escritura</option>
                                    <option value="6" <?php if ($d_precli==6) echo "selected"; ?>>Division y particion</option>
                                    <option value="7" <?php if ($d_precli==7) echo "selected"; ?>>Rectificacion y/o adicion en partdida de nacimiento</option>
                                    <option value="8" <?php if ($d_precli==8) echo "selected"; ?>>Peticion de herencia</option>
                                    <option value="9" <?php if ($d_precli==9) echo "selected"; ?>>Alimentos y derivados</option>
                                    <option value="10" <?php if ($d_precli==10) echo "selected"; ?>>Recurso de amparo</option>
                                    <option value="11" <?php if ($d_precli==11) echo "selected"; ?>>Habeas Corpus</option>
                                    <option value="12" <?php if ($d_precli==12) echo "selected"; ?>>Nulidad de resolucion administrativa</option>
                                    <option value="13" <?php if ($d_precli==13) echo "selected"; ?>>Sucesion inquestada</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Tipo de Proceso:</label>
                            <div class="col-md-8">
                                <select class="col-md-4" style="width:190px" id="tippro" name="tippro">
                                    <option value="0"></option>
                                    <option value="1" <?php if ($d_tippro==1) echo "selected"; ?>>Sumarisimo</option>
                                    <option value="2" <?php if ($d_tippro==2) echo "selected"; ?>>Abreviado</option>
                                    <option value="3" <?php if ($d_tippro==3) echo "selected"; ?>>Conocimiento</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="separator"></div>
                <div class="form-actions">
                    <button type="button" id="btnGrabar" name="btnGrabar" class="btn btn-primary" onClick="grabar();" <?php echo $pergrabar; ?>><i class="fa fa-check-circle"></i> Grabar</button>
                    <button type="button" id="btnEliFisico" name="btnEliFisico" class="btn btn-danger" <?php if ($r_codcli=='') echo 'disabled="disabled"'; ?> <?php echo $perfisico; ?>><i class="fa fa-check-circle"></i> Eliminar</button>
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
    $sql = "SELECT * FROM deudores WHERE idecli=? ORDER BY apedeu, nomdeu";
    $rows = getRows($pdo, $sql, [$r_codcli]);
    $fila = 0;
    foreach ($rows as $row) {
        $fila++;
        $resto = $fila % 2;
        $d_idedeu = $row['idedeu'];
        $d_nomdeu = $row['nomdeu'];
        $d_apedeu = $row['apedeu'];
        $d_dirdeu = $row['dirdeu'];
        $d_estbor = $row['borrado'];
        $celda = ($d_estbor == 1) ? ' style="background-color: #FAAFBA;" ' : '';
        echo ($resto == 0) ? '<tr class="selectable">' : '<tr class="selectable selected">';
?>
        <td <?php echo $celda; ?> class="center"><?php echo $fila; ?></td>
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
            <h4 class="heading">Lista de Deudores: Persona Jur&iacute;dica</h4>
        </div>
        <div class="widget-body">
            <table class="table table-condensed table-striped table-primary table-vertical-center checkboxs">
                <thead>
                    <tr>
                        <th class="center">No.</th>
                        <th>Empresa</th>
                        <th class="center">Direccion</th>
                        <th class="center" style="width: 150px;">Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (trim($r_codcli)!="") {
                        $sql = "SELECT * FROM empresas WHERE idecli=? ORDER BY nomemp";
                        $rows = getRows($pdo, $sql, [$r_codcli]);
                        $fila = 0;
                        foreach ($rows as $row) {
                            $fila++;
                            $resto = $fila % 2;
                            $d_ideemp = $row['ideemp'];
                            $d_nomemp = $row['nomemp'];
                            $d_diremp = $row['diremp'];
                            $d_estbor = $row['borrado'];
                            $celda = ($d_estbor == 1) ? ' style="background-color: #FAAFBA;" ' : '';
                            echo ($resto == 0) ? '<tr class="selectable">' : '<tr class="selectable selected">';
                    ?>
                            <td <?php echo $celda; ?> class="center"><?php echo $fila; ?></td>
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
                        <th>Documento</th>
                        <th>Deudor</th>
                        <th>Asunto</th>
                        <th>Tiene</th>
                        <th>Expediente</th>
                        <th>Cliente</th>
                        <th class="center" style="width: 150px;">Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (trim($r_codcli)!="") {
                        $sql = "
                            SELECT 1 as itmdeu, 'Persona Deudora' AS tipdeu, b.idedeu AS idedeu, b.dnideu AS docdeu, CONCAT(b.apedeu,' ',b.nomdeu) AS nomdeu, c.idecli, c.doccli, CONCAT(c.apecli,' ',c.nomcli) AS nomcli, b.mdadeu as mdadeu, b.borrado as bborrado, c.borrado as cborrado
                            FROM deudores b, clientes c WHERE b.idecli=c.idecli AND b.idecli=?
                            UNION ALL
                            SELECT 2 as itmdeu, 'Empresa Deudora' AS tipdeu, b.ideemp AS idedeu, b.rucemp AS docdeu, b.nomemp AS nomdeu, c.idecli, c.doccli, CONCAT(c.apecli,' ',c.nomcli) AS nomcli, b.mdaemp as mdadeu, b.borrado as bborrado, c.borrado as cborrado
                            FROM empresas b, clientes c WHERE b.idecli=c.idecli AND b.idecli=?
                            ORDER BY nomdeu";
                        $rows = getRows($pdo, $sql, [$r_codcli, $r_codcli]);
                        $fila = 0;
                        foreach ($rows as $row) {
                            $d_itmdeu = $row['itmdeu'];
                            $d_tipdeu = $row['tipdeu'];
                            $d_idedeu = $row['idedeu'];
                            $d_docdeu = $row['docdeu'];
                            $d_nomdeu = $row['nomdeu'];
                            $d_idecli = $row['idecli'];
                            $d_nomcli = $row['nomcli'];
                            $d_doccli = $row['doccli'];
                            $d_idejud = $row['idedeu'];
                            $d_bbbbor = $row['bborrado'];
                            $d_cccbor = $row['cborrado'];
                            // Buscar procesos
                            $sql2 = "SELECT * FROM proceso WHERE tipcon=? AND deucon=? AND clicon=?";
                            $rows2 = getRows($pdo, $sql2, [$d_itmdeu, $d_idedeu, $d_idecli]);
                            if (count($rows2) > 0) {
                                foreach ($rows2 as $row2) {
                                    $fila++;
                                    $resto = $fila % 2;
                                    $d_idepro = $row2['idepro'];
                                    $d_asupro = $row2['asupro'];
                                    $d_exppro = $row2['exppro'];
                                    $d_estbor = $row2['borrado'];
                                    $tiene = 'SI';
                                    $celda = (($d_bbbbor == 1) || ($d_cccbor == 1) || ($d_estbor == 1)) ? ' style="background-color: #FAAFBA;" ' : '';
                                    echo ($resto == 0) ? '<tr class="selectable">' : '<tr class="selectable selected">';
                    ?>
                            <td <?php echo $celda; ?> class="center uniformjs"><?php echo $fila; ?></td>
                            <td <?php echo $celda; ?> class="left"><?php echo $d_tipdeu; ?></td>
                            <td <?php echo $celda; ?> class="left"><?php echo $d_docdeu; ?></td>
                            <td <?php echo $celda; ?>><strong><?php echo $d_nomdeu; ?></strong></td>
                            <td <?php echo $celda; ?> class="left"><?php echo $d_asupro; ?></td>
                            <td <?php echo $celda; ?> class="center"><?php echo $tiene; ?></td>
                            <td <?php echo $celda; ?> class="left"><?php echo $d_exppro; ?></td>
                            <td <?php echo $celda; ?> class="left"><strong><?php echo $d_nomcli; ?></strong></td>
                            <td <?php echo $celda; ?> class="center">
                                <div class="btn-group btn-group-sm">
                                    <a title="Editar proceso judicial" href="#" onClick="VerJudicial(<?php echo $d_itmdeu; ?>,<?php echo $d_idedeu; ?>,<?php echo $d_idecli; ?>,<?php echo $d_idepro; ?>,<?php echo $d_idejud; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                                    <a title="Nuevo proceso judicial" href="#" onClick="AddJudicial(<?php echo $d_itmdeu; ?>,<?php echo $d_idedeu; ?>,<?php echo $d_idecli; ?>,<?php echo $d_idejud; ?>);" class="btn btn-success"><i class="fa fa-file"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php
                                }
                            } else {
                                $fila++;
                                $resto = $fila % 2;
                                $d_idepro = '0';
                                $tiene = 'NO';
                                $d_asupro = '';
                                $d_exppro = '';
                                $celda = (($d_bbbbor == 1) || ($d_cccbor == 1)) ? ' style="background-color: #FAAFBA;" ' : '';
                                echo ($resto == 0) ? '<tr class="selectable">' : '<tr class="selectable selected">';
                    ?>
                            <td <?php echo $celda; ?> class="center uniformjs"><?php echo $fila; ?></td>
                            <td <?php echo $celda; ?> class="left"><?php echo $d_tipdeu; ?></td>
                            <td <?php echo $celda; ?> class="left"><?php echo $d_docdeu; ?></td>
                            <td <?php echo $celda; ?>><strong><?php echo $d_nomdeu; ?></strong></td>
                            <td <?php echo $celda; ?> class="left"><?php echo $d_asupro; ?></td>
                            <td <?php echo $celda; ?> class="center"><?php echo $tiene; ?></td>
                            <td <?php echo $celda; ?> class="left"><?php echo $d_exppro; ?></td>
                            <td <?php echo $celda; ?> class="left"><strong><?php echo $d_nomcli; ?></strong></td>
                            <td <?php echo $celda; ?> class="center">
                                <div class="btn-group btn-group-sm">
                                    <a title="Editar proceso judicial" href="#" onClick="VerJudicial(<?php echo $d_itmdeu; ?>,<?php echo $d_idedeu; ?>,<?php echo $d_idecli; ?>,<?php echo $d_idepro; ?>,<?php echo $d_idejud; ?>);" class="btn btn-default"><i class="fa fa-eye"></i></a>
                                    <a title="Nuevo proceso judicial" href="#" onClick="AddJudicial(<?php echo $d_itmdeu; ?>,<?php echo $d_idedeu; ?>,<?php echo $d_idecli; ?>,<?php echo $d_idejud; ?>);" class="btn btn-success"><i class="fa fa-file"></i></a>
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
    <!-- // Main Container Fluid END