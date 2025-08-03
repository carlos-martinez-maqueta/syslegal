<?php


/*obtener la ubicación a partir de una ip, utilizando librería de geoip*/
function get_ubicacion_geoip($ip, &$pais_geoip, &$ciudad_geoip)
{
    // GEOIP_MEMORY_CACHE
    $gi     = geoip_open("include/geoip/GeoLiteCity.dat",GEOIP_STANDARD);
    $bd     = geoip_open("include/geoip/geoip.dat",GEOIP_STANDARD);
    $record = geoip_record_by_addr($gi,$ip);
    $pi     = geoip_country_name_by_addr($bd, $ip);

    $ciudad_geoip  = $record->city;
    $pais_geoip = $pi;
    geoip_close($gi);
    geoip_close($bd);
}

/* lo mismo que get_ubicacion_geoip solo que cuando se llama desde la raiz*/
function get_ubicacion_geoip_raiz($ip, &$pais_geoip, &$ciudad_geoip)
{
    // GEOIP_MEMORY_CACHE
    $gi     = geoip_open("include/geoip/GeoIPCity.dat",GEOIP_STANDARD);
    $bd     = geoip_open("include/geoip/geoip.dat",GEOIP_STANDARD);
    $record = geoip_record_by_addr($gi,$ip);
    $pi     = geoip_country_name_by_addr($bd, $ip);

    $ciudad_geoip  = $record->city;
    $pais_geoip = $pi;
    geoip_close($gi);
    geoip_close($bd);
}

/* obtener las coordenadas latitud longitud utilizando geoip*/
function get_coordenadas_geoip(&$lat, &$lon , $ip)
{
	$gi = geoip_open("include/geoip/GeoLiteCity.dat",GEOIP_STANDARD);
    $record = geoip_record_by_addr($gi,$ip);
    $lat  = $record->latitude;
    $lon  = $record->longitude;
    geoip_close($gi);
}

/* obtener el código internet de país: ES, PE, MX ... */
function get_codPais_geoip($ip)
{
    // GEOIP_MEMORY_CACHE
    $gi = geoip_open("include/geoip/geoip.dat",GEOIP_STANDARD);

    $codPais = geoip_country_code_by_addr($gi, $ip);

    geoip_close($gi);

    return $codPais;
}

// obtener nombre de pais en español a partir de código de pais
function get_pais_espanhol($codPais)
{
	global $GEOIP_COUNTRY_NAMES;
	$n = sizeof($GEOIP_COUNTRY_NAMES);
	//$gi  = geoip_open("../include/geoip/geoip.dat",GEOIP_STANDARD);

	//buscar el país que coincida con el $codPais
	for($i = 0; $i < $n ; $i++)
	{
		//echo "comparando cod de".$GEOIP_COUNTRY_NAMES[$i]."<br/>";
  		$codPaisGeoIP = get_codPais_by_nombrePais($GEOIP_COUNTRY_NAMES[$i]);

		if($codPaisGeoIP == $codPais)
			break;
    }

    // verificar si lo encontró
	$paisEspanhol = ($i == $n)?"":$GEOIP_COUNTRY_NAMES[$i];

	//geoip_close($gi);

	return $paisEspanhol;
}

function get_codPais_by_nombrePais($pais)
{
	global $GEOIP_COUNTRY_NAMES, $GEOIP_COUNTRY_CODES;
	$n = sizeof($GEOIP_COUNTRY_NAMES);

	// buscar $pais en el array de paises, obtener la posición
	for($i = 0; $i < $n ; $i++)
	{
    	if($pais == $GEOIP_COUNTRY_NAMES[$i])
    		break;
    }

    return $GEOIP_COUNTRY_CODES[$i];

}

?>