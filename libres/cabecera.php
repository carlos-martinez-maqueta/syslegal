<?php
////header('Content-type: text/html; charset=iso-8859-1');
// header("Content-Type: text/html;charset=utf-8");
  include('include/config.php');

// Si existe cookie de usuario y password, establecer sesi򬟤e usuario
  $c_nomusu = $_COOKIE['c_nomusu'];
  $c_codusu = $_COOKIE['c_codusu'];

  // echo "c_nomusu --> [$c_nomusu]<br>";
  // echo "c_codusu --> [$c_codusu]<br>";

  if (($c_nomusu=='') || ($c_codusu==''))
  {
		echo "<script>";
		echo "window.location = 'http://localhost/syslegal/login.php';";
		echo "</script>";
  }
  else
  {
		$query   = "select * from usuarios where Usu_Cod=$c_codusu and Usu_Est=1";
		$datos   = executeQuery($pdo, $query);
		$total   = count(getRows($pdo, $datos));
		if ($total = 0)
		{
			echo "<script>";
			echo "window.location = 'http://localhost/syslegal/login.php';";
			echo "</script>";
		}
  }
  //----------------------------------------
  // se obtiene nombre de programa ejecutado
  //----------------------------------------
  $filename = explode(".",basename($_SERVER['PHP_SELF']));
  $nomfile  = $filename[0];

  //-----------------------------------------------
  // se obtiene permisos desde variables de sesión
  //-----------------------------------------------
	$s_perusu = $_SESSION['$s_perusu'];
	$s_delusu = $_SESSION['$s_delusu'];
	$s_fisusu = $_SESSION['$s_fisusu'];
	$s_usutip = $_SESSION['$s_usutip'];
	$d_perusu = explode("|",$s_perusu);
	$d_delusu = explode("|",$s_delusu);
  $d_fisusu = explode("|",$s_fisusu);
  
  if (trim($nomfile)=='permisos')
  {
  		if (trim($s_usutip)!='3')
  		{
  			echo "Usted no tiene permisos para ingresar a formulario de Usuarios";
  			exit;
  		}
	}

	$sql9   = "SELECT codtab FROM tablas where prguno='$nomfile' or prgdos='$nomfile'";
	$result9= executeQuery($pdo, $sql9);
	if (!$result9) {
		die('Invalid query: ' . $sql9 . mysql_error());
	}
	$fila9    = 0;
	$total9   = count(getRows($pdo, $result9));
	if($total9 > 0)
	{
		while($row9 = mysql_fetch_array($result9))
		{
	    $t_codtab= $row9['codtab'];
		}
	}
	mysql_free_result($result9);
	
  if (in_array($t_codtab, $d_perusu))
     $pergrabar='';
  else
     $pergrabar ='disabled="disabled"';
  
  if (in_array($t_codtab, $d_delusu))
     $perborrar='';
  else
     $perborrar ='disabled="disabled"';
     
  if (in_array($t_codtab, $d_fisusu))
     $perfisico='';
  else
     $perfisico ='disabled="disabled"';
     
?>