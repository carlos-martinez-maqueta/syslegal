<?php
function encripta($cadena = "", $id) {
   static $total;
   static $i;
   static $caracter;
   $total = 0;
   $encripta = "";
   for ($i=0;$i<strlen($cadena);$i++) {
      $caracter = ord(substr($cadena,$i,1));
      $encripta .= substr("00".dechex($caracter), -2,2);
      $total = $total + $caracter;
   }
   $id = dechex($total);
return($encripta);
}


/*
Esta función devolverá:
	100 		:  Si hay error, no coinciden la cadenas con el ID
	<cadena real>	:  Si no hay errores.
*/

function desencripta($cadena = "", $id)
{
   $total = 0;
   $desencripta = "";
   for ($i=0;$i<strlen($cadena)/2;$i++) {
      $caracter = substr($cadena,$i*2,2);
      $desencripta .= chr(hexdec($caracter));
      $total = $total + ord(chr(hexdec($caracter)));
   }
	if ($id == dechex($total)) {
		return($desencripta);
	}
	else {
		// error
		return(100);
	}
}
?>