<?php
function conectarse()
{
	$link=// Conexión PDO ya configurada en config.php
	if (!$link)
		exit;
	$con=// Base de datos seleccionada por PDO
	if (!$con)
		exit;
	return $link;
}

?>