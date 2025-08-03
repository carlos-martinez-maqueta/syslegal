<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_codtip = urldecode($_REQUEST['v_codtip']);
$r_idecli = urldecode($_REQUEST['v_idecli']);
$r_idecen = urldecode($_REQUEST['v_idecen']);
$r_idecon = urldecode($_REQUEST['v_idecon']);
$r_idecon = urldecode($_REQUEST['v_idecon']);
$r_idedeu = urldecode($_REQUEST['v_idedeu']);
$r_ideemp = urldecode($_REQUEST['v_ideemp']);
$r_idejud = urldecode($_REQUEST['v_idejud']);
$r_idepro = urldecode($_REQUEST['v_idepro']);
$r_iderep = urldecode($_REQUEST['v_iderep']);
$r_flgbor = urldecode($_REQUEST['v_flgbor']);
$r_tippro = urldecode($_REQUEST['v_tippro']);
$r_tabla  = urldecode($_REQUEST['v_tabla']);
$g_SQL    = "";

if ($r_tippro==1)
{
	if ($r_flgbor!=1)
	{
		if ($r_tabla=='tipos')         { if ($r_codtip<>0) { if ($r_codtip<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE codtip = $r_codtip"; $r_idecli=$r_codtip;}}}
		if ($r_tabla=='centros')       { if ($r_idecen<>0) { if ($r_idecen<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idecen = $r_idecen"; $r_idecli=$r_idecen;}}}
		if ($r_tabla=='clientes')      { if ($r_idecli<>0) { if ($r_idecli<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idecli = $r_idecli"; $r_idecli=$r_idecli;}}}
		if ($r_tabla=='conciliacion')  { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
		if ($r_tabla=='contactos')     { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
		if ($r_tabla=='deudores')      { if ($r_idedeu<>0) { if ($r_idedeu<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idedeu = $r_idedeu"; $r_idecli=$r_idedeu;}}}
		if ($r_tabla=='empresas')      { if ($r_ideemp<>0) { if ($r_ideemp<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE ideemp = $r_ideemp"; $r_idecli=$r_ideemp;}}}
		if ($r_tabla=='proceso')       { if ($r_idepro<>0) { if ($r_idepro<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idepro = $r_idepro"; $r_idecli=$r_idepro;}}}
		if ($r_tabla=='judicial')      { if ($r_idejud<>0) { if ($r_idejud<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idejud = $r_idejud"; $r_idecli=$r_idejud;}}}
		if ($r_tabla=='jclientes')     { if ($r_idecli<>0) { if ($r_idecli<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idecli = $r_idecli"; $r_idecli=$r_idecli;}}}
		if ($r_tabla=='jconciliacion') { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
		if ($r_tabla=='jcontacto')     { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
		if ($r_tabla=='jdeudores')     { if ($r_idedeu<>0) { if ($r_idedeu<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idedeu = $r_idedeu"; $r_idecli=$r_idedeu;}}}
		if ($r_tabla=='jempresas')     { if ($r_ideemp<>0) { if ($r_ideemp<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE ideemp = $r_ideemp"; $r_idecli=$r_ideemp;}}}
		if ($r_tabla=='jjudicial')     { if ($r_idejud<>0) { if ($r_idejud<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE idejud = $r_idejud"; $r_idecli=$r_idejud;}}}
		if ($r_tabla=='jrepresenta')   { if ($r_iderep<>0) { if ($r_iderep<>'') { $g_SQL  = "update $r_tabla set borrado=1 WHERE iderep = $r_iderep"; $r_idecli=$r_iderep;}}}
	}
	else
	{
		if ($r_tabla=='tipos')         { if ($r_codtip<>0) { if ($r_codtip<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE codtip = $r_codtip"; $r_idecli=$r_codtip;}}}
		if ($r_tabla=='centros')       { if ($r_idecen<>0) { if ($r_idecen<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idecen = $r_idecen"; $r_idecli=$r_idecen;}}}
		if ($r_tabla=='clientes')      { if ($r_idecli<>0) { if ($r_idecli<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idecli = $r_idecli"; $r_idecli=$r_idecli;}}}
		if ($r_tabla=='conciliacion')  { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
		if ($r_tabla=='contactos')     { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
		if ($r_tabla=='deudores')      { if ($r_idedeu<>0) { if ($r_idedeu<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idedeu = $r_idedeu"; $r_idecli=$r_idedeu;}}}
		if ($r_tabla=='empresas')      { if ($r_ideemp<>0) { if ($r_ideemp<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE ideemp = $r_ideemp"; $r_idecli=$r_ideemp;}}}
		if ($r_tabla=='proceso')       { if ($r_idepro<>0) { if ($r_idepro<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idepro = $r_idepro"; $r_idecli=$r_idepro;}}}
		if ($r_tabla=='judicial')      { if ($r_idejud<>0) { if ($r_idejud<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idejud = $r_idejud"; $r_idecli=$r_idejud;}}}
		if ($r_tabla=='jclientes')     { if ($r_idecli<>0) { if ($r_idecli<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idecli = $r_idecli"; $r_idecli=$r_idecli;}}}
		if ($r_tabla=='jconciliacion') { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
		if ($r_tabla=='jcontacto')     { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
		if ($r_tabla=='jdeudores')     { if ($r_idedeu<>0) { if ($r_idedeu<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idedeu = $r_idedeu"; $r_idecli=$r_idedeu;}}}
		if ($r_tabla=='jempresas')     { if ($r_ideemp<>0) { if ($r_ideemp<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE ideemp = $r_ideemp"; $r_idecli=$r_ideemp;}}}
		if ($r_tabla=='jjudicial')     { if ($r_idejud<>0) { if ($r_idejud<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idejud = $r_idejud"; $r_idecli=$r_idejud;}}}
		if ($r_tabla=='jproceso')      { if ($r_idepro<>0) { if ($r_idepro<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE idepro = $r_idepro"; $r_idecli=$r_idepro;}}}
		if ($r_tabla=='jrepresenta')   { if ($r_iderep<>0) { if ($r_iderep<>'') { $g_SQL  = "update $r_tabla set borrado=0 WHERE iderep = $r_iderep"; $r_idecli=$r_iderep;}}}
	}
}
else
{
	if ($r_tabla=='tipos')         { if ($r_codtip<>0) { if ($r_codtip<>'') { $g_SQL  = "delete from $r_tabla WHERE codtip = $r_codtip"; $r_idecli=$r_codtip;}}}
	if ($r_tabla=='centros')       { if ($r_idecen<>0) { if ($r_idecen<>'') { $g_SQL  = "delete from $r_tabla WHERE idecen = $r_idecen"; $r_idecli=$r_idecen;}}}
	if ($r_tabla=='jproceso')      { if ($r_idepro<>0) { if ($r_idepro<>'') { $g_SQL  = "delete from $r_tabla WHERE idepro = $r_idepro"; $r_idecli=$r_idepro;}}}
	if ($r_tabla=='proceso')       { if ($r_idepro<>0) { if ($r_idepro<>'') { $g_SQL  = "delete from $r_tabla WHERE idepro = $r_idepro"; $r_idecli=$r_idepro;}}}
	if ($r_tabla=='contactos')     { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "delete from $r_tabla WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
	if ($r_tabla=='jcontacto')     { if ($r_idecon<>0) { if ($r_idecon<>'') { $g_SQL  = "delete from $r_tabla WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
	if ($r_tabla=='jrepresenta')   { if ($r_iderep<>0) { if ($r_iderep<>'') { $g_SQL  = "delete from $r_tabla WHERE iderep = $r_iderep"; $r_idecli=$r_iderep;}}}
	if ($r_tabla=='judicial')      { if ($r_idejud<>0) { if ($r_idejud<>'') { borraProceso($r_tabla,$r_idejud);  $g_SQL = "delete from $r_tabla WHERE idejud = $r_idejud"; $r_idecli=$r_idejud;}}}
	if ($r_tabla=='jjudicial')     { if ($r_idejud<>0) { if ($r_idejud<>'') { borraProceso($r_tabla,$r_idejud);  $g_SQL = "delete from $r_tabla WHERE idejud = $r_idejud"; $r_idecli=$r_idejud;}}}
//	if ($r_tabla=='conciliacion')  { if ($r_idecon<>0) { if ($r_idecon<>'') { borraJudicial($r_tabla,$r_idecon); $g_SQL = "delete from $r_tabla WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
	if ($r_tabla=='conciliacion')  { if ($r_idecon<>0) { if ($r_idecon<>'') { borraGesConci($r_tabla,$r_idecon); $g_SQL = "delete from $r_tabla WHERE idecon = $r_idecon";}}}
	if ($r_tabla=='jconciliacion') { if ($r_idecon<>0) { if ($r_idecon<>'') { borraJudicial($r_tabla,$r_idecon); $g_SQL = "delete from $r_tabla WHERE idecon = $r_idecon"; $r_idecli=$r_idecon;}}}
	if ($r_tabla=='deudores')      { if ($r_idedeu<>0) { if ($r_idedeu<>'') { borraConcili1($r_tabla,$r_idedeu); $g_SQL = "delete from $r_tabla WHERE idedeu = $r_idedeu"; $r_idecli=$r_idedeu;}}}
	if ($r_tabla=='jdeudores')     { if ($r_idedeu<>0) { if ($r_idedeu<>'') { borraConcili1($r_tabla,$r_idedeu); $g_SQL = "delete from $r_tabla WHERE idedeu = $r_idedeu"; $r_idecli=$r_idedeu;}}}
	if ($r_tabla=='empresas')      { if ($r_ideemp<>0) { if ($r_ideemp<>'') { borraConcili2($r_tabla,$r_ideemp); $g_SQL = "delete from $r_tabla WHERE ideemp = $r_ideemp"; $r_idecli=$r_ideemp;}}}
	if ($r_tabla=='jempresas')     { if ($r_ideemp<>0) { if ($r_ideemp<>'') { borraConcili2($r_tabla,$r_ideemp); $g_SQL = "delete from $r_tabla WHERE ideemp = $r_ideemp"; $r_idecli=$r_ideemp;}}}
	if ($r_tabla=='clientes')      { if ($r_idecli<>0) { if ($r_idecli<>'') { borraDeudores($r_tabla,$r_idecli); $g_SQL = "delete from $r_tabla WHERE idecli = $r_idecli"; $r_idecli=$r_idecli;}}}
	if ($r_tabla=='jclientes')     { if ($r_idecli<>0) { if ($r_idecli<>'') { borraDeudores($r_tabla,$r_idecli); $g_SQL = "delete from $r_tabla WHERE idecli = $r_idecli"; $r_idecli=$r_idecli;}}}
}

if ($g_SQL<>"")
{
  $result = executeQuery($pdo, $g_SQL);
  // echo "$g_SQL<br>";
  if (!$result) {
       die('Invalid query: ' . mysql_error());
   }
   else
	   echo $r_idecli;
}
else
{
	echo "borrado fisico: $r_tippro";
}

function borraHechos($r_tabla,$r_ideproc)
{ 
	
	$g_SQL  = "";
	if ($r_tabla=='proceso')
      $g_SQL  = "delete from hechos WHERE idepro = $r_ideproc"; 
	if ($r_tabla=='jproceso')
      $g_SQL  = "delete from jhechos WHERE idepro = $r_ideproc"; 
  if ($g_SQL!='')
  {
      $result6 = executeQuery($pdo, $g_SQL);
		  // mysql_free_result($result6);
		  // echo "$g_SQL<br>";
	}
}

function borraProceso($r_tabla,$r_idecli)
{ 

	$g_SQL  = "";
	if ($r_tabla=='deudores')
      $g_SQL  = "select idepro from proceso  WHERE clicon = $r_idecli"; 
	if ($r_tabla=='jdeudores')
      $g_SQL  = "select idepro from jproceso WHERE clicon = $r_idecli"; 
  if ($g_SQL!='')
  {
			$result5= executeQuery($pdo, $g_SQL);
			if (!$result5) die('Invalid query: '. $g_SQL .' '. mysql_error());
			$total5 = count(getRows($pdo, $result5));
			if($total5> 0)
			{
				 while($row5 = mysql_fetch_array($result5))
				 {
				    $d_idepro= $row5['idepro'];
						if ($r_tabla=='proceso')
					      borraHechos('proceso',$d_idepro);
						if ($r_tabla=='jproceso')
					      borraHechos('jproceso',$d_idepro);
				 }
			}
		  mysql_free_result($result5);
  }
	
	$g_SQL  = "";
	if ($r_tabla=='deudores')
      $g_SQL  = "delete from proceso WHERE clicon = $r_idecli"; 
      $result5= executeQuery($pdo, $g_SQL);
      // echo "$g_SQL<br>";
      $g_SQL  = "delete from hechos  WHERE idepro = $d_idepro"; 
      $result5= executeQuery($pdo, $g_SQL);
	  
	if ($r_tabla=='jdeudores')
      $g_SQL  = "delete from jproceso WHERE clicon = $r_idecli"; 
      $result5= executeQuery($pdo, $g_SQL);
      // echo "$g_SQL<br>";
      $g_SQL  = "delete from jhechos  WHERE idepro = $d_idepro"; 
      $result5= executeQuery($pdo, $g_SQL);
}

function borraGesConci($r_tabla,$r_idecon)
{
	// cuando se borra conciliacion se borran los judiciales relacionados
	
	$g_SQL  = "";
 
	if ($r_tabla=='conciliacion')
      $g_SQL  = "delete from gesconciliacion  WHERE idecon = $r_idecon"; 
	/*if ($r_tabla=='jconciliacion')
      $g_SQL  = "delete from jjudicial WHERE idecon = $r_idecon"; */
  if ($g_SQL!='')
  {
      $result1 = executeQuery($pdo, $g_SQL);
		  // mysql_free_result($result1);
		  // echo "$g_SQL<br>";
	}
}

function borraConcili1($r_tabla,$r_idedeu)
{
	$g_SQL  = "";
	if ($r_tabla=='deudores')
      $g_SQL  = "select idecon from conciliacion  WHERE tipcon=1 and deucon = $r_idedeu"; 
	if ($r_tabla=='jdeudores')
      $g_SQL  = "select idecon from jconciliacion WHERE tipcon=1 and deucon = $r_idedeu"; 
  if ($g_SQL!='')
  {
			$result2= executeQuery($pdo, $g_SQL);
			if (!$result2) die('Invalid query: '. $g_SQL .' '. mysql_error());
			$total2 = count(getRows($pdo, $result2));
			if($total2> 0)
			{
				 while($row2 = mysql_fetch_array($result2))
				 {
				    $d_idecon= $row2['idecon'];
						if ($r_tabla=='conciliacion')
					      borraJudicial('conciliacion',$d_idecon);
						if ($r_tabla=='jconciliacion')
					      borraJudicial('jconciliacion',$d_idecon);
				 }
			}
		  mysql_free_result($result2);
  }
	$g_SQL  = "";
	if ($r_tabla=='deudores')
      $g_SQL  = "delete from conciliacion  WHERE tipcon=1 and deucon = $r_idedeu"; 
	if ($r_tabla=='jdeudores')
      $g_SQL  = "delete from jconciliacion WHERE tipcon=1 and deucon = $r_idedeu"; 
  if ($g_SQL!='')
  {
      $result2 = executeQuery($pdo, $g_SQL);
		  // mysql_free_result($result2);
		  // echo "$g_SQL<br>";
	}
}

function borraConcili2($r_tabla,$r_ideemp)
{
	$g_SQL  = "";
	if ($r_tabla=='empresas')
      $g_SQL  = "select idecon from conciliacion  WHERE tipcon=2 and deucon = $r_ideemp"; 
	if ($r_tabla=='jempresas')
      $g_SQL  = "select idecon from jconciliacion WHERE tipcon=2 and deucon = $r_ideemp"; 
  if ($g_SQL!='')
  {
			$result3= executeQuery($pdo, $g_SQL);
			if (!$result3) die('Invalid query: '. $g_SQL .' '. mysql_error());
			$total3 = count(getRows($pdo, $result3));
		  
			if($total3> 0)
			{
				 while($row3 = mysql_fetch_array($result3))
				 {
				    $d_idecon= $row3['idecon'];
						if ($r_tabla=='empresas')
					      borraJudicial('conciliacion',$d_idecon);
						if ($r_tabla=='jempresas')
					      borraJudicial('jconciliacion',$d_idecon);
				 }
			}
		  mysql_free_result($result3);
  }
	$g_SQL  = "";
	if ($r_tabla=='empresas')
      $g_SQL  = "delete from conciliacion  WHERE tipcon=2 and deucon = $r_ideemp"; 
	if ($r_tabla=='jempresas')
      $g_SQL  = "delete from jconciliacion WHERE tipcon=2 and deucon = $r_ideemp"; 
  if ($g_SQL!='')
  {
      $result3 = executeQuery($pdo, $g_SQL);
		  // mysql_free_result($result3);
		  // echo "$g_SQL<br>";
	}
}

function borraDeudores($r_tabla,$r_idecli)
{
	$g_SQL1  = "";
	$g_SQL2  = "";
	if ($r_tabla=='clientes')
	{
      $g_SQL1  = "select idedeu, idecli from deudores  WHERE idecli = $r_idecli"; 
      $g_SQL2  = "select ideemp, idecli from empresas  WHERE idecli = $r_idecli"; 
  }
	if ($r_tabla=='jclientes')
	{
      $g_SQL1  = "select idedeu from jdeudores WHERE idecli = $r_idecli"; 
      $g_SQL2  = "select ideemp from jempresas WHERE idecli = $r_idecli"; 
  }
  if ($g_SQL1!='')
  {
			$result4= executeQuery($pdo, $g_SQL1);
			if (!$result4) die('Invalid query: '. $g_SQL .' '. mysql_error());
			$total4 = count(getRows($pdo, $result4));
			if($total4> 0)
			{
				 while($row4 = mysql_fetch_array($result4))
				 {
				    $d_idecli= $row4['idecli'];
						if ($r_tabla=='clientes')
					      borraProceso('deudores',$d_idecli);
						if ($r_tabla=='jclientes')
					      borraProceso('jdeudores',$d_idecli);
				 }
			}
		  mysql_free_result($result4);
  }
  if ($g_SQL2!='')
  {
			$result4= executeQuery($pdo, $g_SQL2);
			if (!$result4) die('Invalid query: '. $g_SQL .' '. mysql_error());
			$total4 = count(getRows($pdo, $result4));
			if($total4> 0)
			{
				 while($row4 = mysql_fetch_array($result4))
				 {
				    $d_idedeu= $row4['ideemp'];
						if ($r_tabla=='clientes')
					      borraConcili2('empresas',$d_idedeu);
						if ($r_tabla=='jclientes')
					      borraConcili2('jempresas',$d_idedeu);
				 }
			}
		  mysql_free_result($result4);
  }
  
	$g_SQL  = "";
	if ($r_tabla=='clientes')
	{
      $g_SQL  = "delete from deudores  WHERE idecli = $r_idecli"; 
      $result4= executeQuery($pdo, $g_SQL);
      // echo "$g_SQL<br>";
      $g_SQL  = "delete from empresas  WHERE idecli = $r_idecli"; 
      $result4= executeQuery($pdo, $g_SQL);
      // echo "$g_SQL<br>";
      $g_SQL  = "delete from contactos  WHERE idecli = $r_idecli"; 
      $result4= executeQuery($pdo, $g_SQL);
      // echo "$g_SQL<br>";
		  // mysql_free_result($result4);
  }
	if ($r_tabla=='jclientes')
	{
      $g_SQL  = "delete from jdeudores WHERE idecli = $r_idecli"; 
      $result4= executeQuery($pdo, $g_SQL);
      // echo "$g_SQL<br>";
      $g_SQL  = "delete from jempresas WHERE idecli = $r_idecli"; 
      $result4= executeQuery($pdo, $g_SQL);
      // echo "$g_SQL<br>";
      $g_SQL  = "delete from jcontacto WHERE idecli = $r_idecli"; 
      $result4= executeQuery($pdo, $g_SQL);
      // echo "$g_SQL<br>";
      $g_SQL  = "delete from jrepresenta WHERE idecli = $r_idecli"; 
      $result4= executeQuery($pdo, $g_SQL);
      // echo "$g_SQL<br>";
		  // mysql_free_result($result4);
  }
}
?>