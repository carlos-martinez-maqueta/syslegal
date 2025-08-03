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
                                    <th>Documento</th>
                                    <th>Nombre</th>
                                    <th class="center">Tel&eacute;fono</th>
                                    <th>Ubicaci&oacute;n</th>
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
	$sql    = "SELECT a.*, (SELECT b.nombre FROM ubigeo b WHERE a.depcli=b.coddpto AND b.codprov=0 AND b.coddist=0) AS departamento, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=0) AS provincia, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=a.discli) AS distrito FROM clientes a order by a.apecli, a.nomcli";
else
{
	if(is_numeric(trim($r_buscar)))
		$sql    = "SELECT a.*, (SELECT b.nombre FROM ubigeo b WHERE a.depcli=b.coddpto AND b.codprov=0 AND b.coddist=0) AS departamento, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=0) AS provincia, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=a.discli) AS distrito FROM clientes a where doccli=$r_buscar  order by a.apecli, a.nomcli";
	else
		$sql    = "SELECT a.*, (SELECT b.nombre FROM ubigeo b WHERE a.depcli=b.coddpto AND b.codprov=0 AND b.coddist=0) AS departamento, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=0) AS provincia, (SELECT c.nombre FROM ubigeo c WHERE a.depcli=c.coddpto AND c.codprov=a.procli AND c.coddist=a.discli) AS distrito FROM clientes a where a.apecli like '%$r_buscar%' or a.nomcli='%$r_buscar%'  order by a.apecli, a.nomcli";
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
		$d_feccli= pfecha($row['feccli']);
		$d_maicli= $row['maicli'];
		$length  = strrpos($d_feccli," ");
		$newDate = explode( "-" , substr($d_feccli,$length));
		$d_feccli= $newDate[2]."-".$newDate[1]."-".$newDate[0];		
		if ($resto==0)
        	echo '<tr class="selectable">';
        else
        	echo '<tr class="selectable selected">';
?>
                      <td class="center uniformjs">
                          <input type="checkbox" />
                      </td>
                      <td class="center"><?php echo $d_idecli; ?></td>
                      <td class="left"><?php echo $d_doccli; ?></td>
                      <td>
                          <strong><?php echo $d_apecli.' '.$d_nomcli; ?></strong>
                      </td>
                      <td class="center"><?php echo $d_telcli; ?></td>
                      <td><?php echo $d_depcli.' / '.$d_procli.' / '.$d_discli; ?></td>
                      <td><?php echo $d_dircli; ?></td>
                      <td class="center">
                          <div class="btn-group btn-group-sm">
                               <a href="#" onClick="<?php echo $txtopc1; ?>(<?php echo $d_idecli; ?>);" class="btn btn-default" title="<?php echo $txtbtn1; ?>" ><i class="fa fa-eye"></i></a>
                               <a href="#" onClick="VerCliente(<?php echo $d_idecli; ?>);" class="btn btn-success" title="<?php echo $txtbtn2; ?>" ><i class="fa fa-male"></i></a>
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