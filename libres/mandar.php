<?php
header('Content-type: text/html; charset=iso-8859-1');
error_reporting(E_ALL);
include("include/config.php");
require_once('mail/class.phpmailer.php');
require_once('mail/mail.php');

/* Recibir variables*/

$dirbase  = 'http://www.perurecupera.com.pe/syslegal/';

/* Cargar cuentas de gmail para enviar emails*/
$d_CtaGmail = 'vesquicha@gmail.com';
$d_PasGmail = 'optimus69';
$d_NomGmail = 'Victor Esquicha';
$d_AsuMai   = 'Reporte de Pagos';
$dirbase    = 'http://www.perurecupera.com.pe/syslegal/';
$html       = file_get_contents($dirbase.'preview.php');
$maxenvmail = 5;
$sql        = "select * from mails";
$result     = executeQuery($pdo, $sql);
$total      = count(getRows($pdo, $result));
if($total > 0)
{
	$fila   = 0;
	$ctausu = 0;

	while($row = mysql_fetch_array($result))
	{
		$fila++;
		$ctausu++;
		$d_MaiCod = $row['MaiCod'];
		$d_MaiCta = $row['MaiCta'];
		$d_MaiNom = $row['MaiNom'];
		echo "Enviando el mail $d_MaiCta <br>";

		if ($d_MaiCta!='')
		{
			$ctaele     = 1;
			$NomGmail   = $d_NomGmail;
			$PasGmail   = $d_PasGmail;
			$CtaGmail   = $d_CtaGmail;

			EnviaMail($d_EnvCod,$d_MaiCod,$d_MaiCta,$d_MaiNom,$d_EnvBol,1,$html,$d_AsuMai,$CtaGmail,$PasGmail,$NomGmail);
		}

		if ($fila>=$maxenvmail)
				break;				
	}
	echo "Se han enviado $fila mails<br>";
}


function EnviaMail($d_EnvCod,$d_MaiCod,$d_MaiCta,$d_MaiNom,$d_EnvBol,$tipo,$html,$d_AsuMai,$CtaGmail,$PasGmail,$NomGmail)
{
	$dirbase    = 'http://www.perurecupera.com.pe/syslegal/';
	echo $dirbase."preview.php?FLOOR=".$cadena."&ID=".$numero.'|'.$CtaGmail.'|'.$PasGmail.'|<br>';
	$envio      = smtpmailer($d_MaiCta, 'no-reply@perurecupera.com.pe', $NomGmail, $d_AsuMai, $html, $d_MaiNom, $CtaGmail,$PasGmail );
}

function isUTF8($string)
{
    $string_utf8 = utf8_encode($string);
    $string_iso = utf8_decode($string_utf8);
    if( strpos($string_utf8,"ƒ",0) !== false)
         return true;
    else
         return false;
}

?>