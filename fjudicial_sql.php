<?php
//header('Content-type: text/html; charset=iso-8859-1');
header("Content-Type: text/html;charset=utf-8");
include("include/config.php");

/* Recibir variables*/
$r_idecon = urldecode($_REQUEST['v_idecon']);
$r_idejud = urldecode($_REQUEST['v_idejud']);
$r_tipjud = urldecode($_REQUEST['v_tipjud']);
$r_deujud = urldecode($_REQUEST['v_deujud']);
$r_clijud = urldecode($_REQUEST['v_clijud']);
$r_monjud = urldecode($_REQUEST['v_monjud']);
$r_porjud = urldecode($_REQUEST['v_porjud']);
$r_caljud = urldecode($_REQUEST['v_caljud']);
$r_impjud = urldecode($_REQUEST['v_impjud']);
$r_caujud = urldecode($_REQUEST['v_caujud']);
$r_segjud = urldecode($_REQUEST['v_segjud']);
$r_cuojud = urldecode($_REQUEST['v_cuojud']);
$r_f01jud = urldecode($_REQUEST['v_f01jud']);
$r_p01jud = urldecode($_REQUEST['v_p01jud']);
$r_i01jud = urldecode($_REQUEST['v_i01jud']);
$r_f02jud = urldecode($_REQUEST['v_f02jud']);
$r_p02jud = urldecode($_REQUEST['v_p02jud']);
$r_i02jud = urldecode($_REQUEST['v_i02jud']);
$r_f03jud = urldecode($_REQUEST['v_f03jud']);
$r_p03jud = urldecode($_REQUEST['v_p03jud']);
$r_i03jud = urldecode($_REQUEST['v_i03jud']);
$r_f04jud = urldecode($_REQUEST['v_f04jud']);
$r_p04jud = urldecode($_REQUEST['v_p04jud']);
$r_i04jud = urldecode($_REQUEST['v_i04jud']);
$r_f05jud = urldecode($_REQUEST['v_f05jud']);
$r_p05jud = urldecode($_REQUEST['v_p05jud']);
$r_i05jud = urldecode($_REQUEST['v_i05jud']);
$r_f06jud = urldecode($_REQUEST['v_f06jud']);
$r_p07jud = urldecode($_REQUEST['v_p07jud']);
$r_i06jud = urldecode($_REQUEST['v_i06jud']);
$r_f07jud = urldecode($_REQUEST['v_f07jud']);
$r_p07jud = urldecode($_REQUEST['v_p07jud']);
$r_i07jud = urldecode($_REQUEST['v_i07jud']);
$r_f08jud = urldecode($_REQUEST['v_f08jud']);
$r_p08jud = urldecode($_REQUEST['v_p08jud']);
$r_i08jud = urldecode($_REQUEST['v_i08jud']);
$r_f09jud = urldecode($_REQUEST['v_f09jud']);
$r_p09jud = urldecode($_REQUEST['v_p09jud']);
$r_i09jud = urldecode($_REQUEST['v_i09jud']);
$r_f10jud = urldecode($_REQUEST['v_f10jud']);
$r_p10jud = urldecode($_REQUEST['v_p10jud']);
$r_i10jud = urldecode($_REQUEST['v_i10jud']);
$r_md1jud = urldecode($_REQUEST['v_codmd1']);
$r_md2jud = urldecode($_REQUEST['v_codmd2']);
$r_md3jud = urldecode($_REQUEST['v_codmd3']);

$r_idejud  = (( isUTF8($r_idejud)  )? utf8_decode($r_idejud):$r_idejud);
$r_tipjud  = (( isUTF8($r_tipjud)  )? utf8_decode($r_tipjud):$r_tipjud);
$r_deujud  = (( isUTF8($r_deujud)  )? utf8_decode($r_deujud):$r_deujud);
$r_clijud  = (( isUTF8($r_clijud)  )? utf8_decode($r_clijud):$r_clijud);
$r_monjud  = (( isUTF8($r_monjud)  )? utf8_decode($r_monjud):$r_monjud);
$r_porjud  = (( isUTF8($r_porjud)  )? utf8_decode($r_porjud):$r_porjud);
$r_caljud  = (( isUTF8($r_caljud)  )? utf8_decode($r_caljud):$r_caljud);
$r_impjud  = (( isUTF8($r_impjud)  )? utf8_decode($r_impjud):$r_impjud);
$r_caujud  = (( isUTF8($r_caujud)  )? utf8_decode($r_caujud):$r_caujud);
$r_segjud  = (( isUTF8($r_segjud)  )? utf8_decode($r_segjud):$r_segjud);
$r_rescon  = (( isUTF8($r_rescon)  )? utf8_decode($r_rescon):$r_rescon);
$r_totcon  = (( isUTF8($r_totcon)  )? utf8_decode($r_totcon):$r_totcon);
$r_cuojud  = (( isUTF8($r_cuojud)  )? utf8_decode($r_cuojud):$r_cuojud);
$r_f01jud  = (( isUTF8($r_f01jud)  )? utf8_decode($r_f01jud):$r_f01jud);
$r_f02jud  = (( isUTF8($r_f02jud)  )? utf8_decode($r_f02jud):$r_f02jud);
$r_f03jud  = (( isUTF8($r_f03jud)  )? utf8_decode($r_f03jud):$r_f03jud);
$r_f04jud  = (( isUTF8($r_f04jud)  )? utf8_decode($r_f04jud):$r_f04jud);
$r_f05jud  = (( isUTF8($r_f05jud)  )? utf8_decode($r_f05jud):$r_f05jud);
$r_f06jud  = (( isUTF8($r_f06jud)  )? utf8_decode($r_f06jud):$r_f06jud);
$r_f07jud  = (( isUTF8($r_f07jud)  )? utf8_decode($r_f07jud):$r_f07jud);
$r_f08jud  = (( isUTF8($r_f08jud)  )? utf8_decode($r_f08jud):$r_f08jud);
$r_f09jud  = (( isUTF8($r_f09jud)  )? utf8_decode($r_f09jud):$r_f09jud);
$r_f10jud  = (( isUTF8($r_f10jud)  )? utf8_decode($r_f10jud):$r_f10jud);
$r_p01jud  = (( isUTF8($r_p01jud)  )? utf8_decode($r_p01jud):$r_p01jud);
$r_p02jud  = (( isUTF8($r_p02jud)  )? utf8_decode($r_p02jud):$r_p02jud);
$r_p03jud  = (( isUTF8($r_p03jud)  )? utf8_decode($r_p03jud):$r_p03jud);
$r_p04jud  = (( isUTF8($r_p04jud)  )? utf8_decode($r_p04jud):$r_p04jud);
$r_p05jud  = (( isUTF8($r_p05jud)  )? utf8_decode($r_p05jud):$r_p05jud);
$r_p06jud  = (( isUTF8($r_p06jud)  )? utf8_decode($r_p06jud):$r_p06jud);
$r_p07jud  = (( isUTF8($r_p07jud)  )? utf8_decode($r_p07jud):$r_p07jud);
$r_p08jud  = (( isUTF8($r_p08jud)  )? utf8_decode($r_p08jud):$r_p08jud);
$r_p09jud  = (( isUTF8($r_p09jud)  )? utf8_decode($r_p09jud):$r_p09jud);
$r_p10jud  = (( isUTF8($r_p10jud)  )? utf8_decode($r_p10jud):$r_p10jud);
$r_i01jud  = (( isUTF8($r_i01jud)  )? utf8_decode($r_i01jud):$r_i01jud);
$r_i02jud  = (( isUTF8($r_i02jud)  )? utf8_decode($r_i02jud):$r_i02jud);
$r_i03jud  = (( isUTF8($r_i03jud)  )? utf8_decode($r_i03jud):$r_i03jud);
$r_i04jud  = (( isUTF8($r_i04jud)  )? utf8_decode($r_i04jud):$r_i04jud);
$r_i05jud  = (( isUTF8($r_i05jud)  )? utf8_decode($r_i05jud):$r_i05jud);
$r_i06jud  = (( isUTF8($r_i06jud)  )? utf8_decode($r_i06jud):$r_i06jud);
$r_i07jud  = (( isUTF8($r_i07jud)  )? utf8_decode($r_i07jud):$r_i07jud);
$r_i08jud  = (( isUTF8($r_i08jud)  )? utf8_decode($r_i08jud):$r_i08jud);
$r_i09jud  = (( isUTF8($r_i09jud)  )? utf8_decode($r_i09jud):$r_i09jud);
$r_i10jud  = (( isUTF8($r_i10jud)  )? utf8_decode($r_i10jud):$r_i10jud);

$r_f01jud  = strtotime($r_f01jud);
$r_f02jud  = strtotime($r_f02jud);
$r_f03jud  = strtotime($r_f03jud);
$r_f04jud  = strtotime($r_f04jud);
$r_f05jud  = strtotime($r_f05jud);
$r_f06jud  = strtotime($r_f06jud);
$r_f07jud  = strtotime($r_f07jud);
$r_f08jud  = strtotime($r_f08jud);
$r_f09jud  = strtotime($r_f09jud);
$r_f10jud  = strtotime($r_f10jud);
$r_p01jud  = strtotime($r_p01jud);
$r_p02jud  = strtotime($r_p02jud);
$r_p03jud  = strtotime($r_p03jud);
$r_p04jud  = strtotime($r_p04jud);
$r_p05jud  = strtotime($r_p05jud);
$r_p06jud  = strtotime($r_p06jud);
$r_p07jud  = strtotime($r_p07jud);
$r_p08jud  = strtotime($r_p08jud);
$r_p09jud  = strtotime($r_p09jud);
$r_p10jud  = strtotime($r_p10jud);

$r_f01jud=($r_f01jud ? date("Ymd", $r_f01jud) : ''); 
$r_f02jud=($r_f02jud ? date("Ymd", $r_f02jud) : ''); 
$r_f03jud=($r_f03jud ? date("Ymd", $r_f03jud) : ''); 
$r_f04jud=($r_f04jud ? date("Ymd", $r_f04jud) : ''); 
$r_f05jud=($r_f05jud ? date("Ymd", $r_f05jud) : ''); 
$r_f06jud=($r_f06jud ? date("Ymd", $r_f06jud) : ''); 
$r_f07jud=($r_f07jud ? date("Ymd", $r_f07jud) : ''); 
$r_f08jud=($r_f08jud ? date("Ymd", $r_f08jud) : ''); 
$r_f09jud=($r_f09jud ? date("Ymd", $r_f09jud) : ''); 
$r_f10jud=($r_f10jud ? date("Ymd", $r_f10jud) : ''); 
$r_p01jud=($r_p01jud ? date("Ymd", $r_p01jud) : ''); 
$r_p02jud=($r_p02jud ? date("Ymd", $r_p02jud) : ''); 
$r_p03jud=($r_p03jud ? date("Ymd", $r_p03jud) : ''); 
$r_p04jud=($r_p04jud ? date("Ymd", $r_p04jud) : ''); 
$r_p05jud=($r_p05jud ? date("Ymd", $r_p05jud) : ''); 
$r_p06jud=($r_p06jud ? date("Ymd", $r_p06jud) : ''); 
$r_p07jud=($r_p07jud ? date("Ymd", $r_p07jud) : ''); 
$r_p08jud=($r_p08jud ? date("Ymd", $r_p08jud) : ''); 
$r_p09jud=($r_p09jud ? date("Ymd", $r_p09jud) : ''); 
$r_p10jud=($r_p10jud ? date("Ymd", $r_p10jud) : ''); 

$r_monjud  = str_replace("_","",$r_monjud);
$r_porjud  = str_replace("_","",$r_porjud);
$r_caljud  = str_replace("_","",$r_caljud);
$r_impjud  = str_replace("_","",$r_impjud);
$r_caujud  = str_replace("_","",$r_caujud);
$r_segjud  = str_replace("_","",$r_segjud);
$r_i01jud  = str_replace("_","",$r_i01jud);
$r_i02jud  = str_replace("_","",$r_i02jud);
$r_i03jud  = str_replace("_","",$r_i03jud);
$r_i04jud  = str_replace("_","",$r_i04jud);
$r_i05jud  = str_replace("_","",$r_i05jud);
$r_i06jud  = str_replace("_","",$r_i06jud);
$r_i07jud  = str_replace("_","",$r_i07jud);
$r_i08jud  = str_replace("_","",$r_i08jud);
$r_i09jud  = str_replace("_","",$r_i09jud);
$r_i10jud  = str_replace("_","",$r_i10jud);

$r_caljud  = str_replace("S/.","",$r_caljud);
$r_monjud  = str_replace("S/.","",$r_monjud);
$r_porjud  = str_replace("S/.","",$r_porjud);
$r_impjud  = str_replace("S/.","",$r_impjud);
$r_caujud  = str_replace("S/.","",$r_caujud);
$r_segjud  = str_replace("S/.","",$r_segjud);
$r_i01jud  = str_replace("S/.","",$r_i01jud);
$r_i02jud  = str_replace("S/.","",$r_i02jud);
$r_i03jud  = str_replace("S/.","",$r_i03jud);
$r_i04jud  = str_replace("S/.","",$r_i04jud);
$r_i05jud  = str_replace("S/.","",$r_i05jud);
$r_i06jud  = str_replace("S/.","",$r_i06jud);
$r_i07jud  = str_replace("S/.","",$r_i07jud);
$r_i08jud  = str_replace("S/.","",$r_i08jud);
$r_i09jud  = str_replace("S/.","",$r_i09jud);
$r_i10jud  = str_replace("S/.","",$r_i10jud);

$r_caljud  = str_replace(",","",$r_caljud);
$r_monjud  = str_replace(",","",$r_monjud);
$r_porjud  = str_replace(",","",$r_porjud);
$r_impjud  = str_replace(",","",$r_impjud);
$r_caujud  = str_replace(",","",$r_caujud);
$r_segjud  = str_replace(",","",$r_segjud);
$r_i01jud  = str_replace(",","",$r_i01jud);
$r_i02jud  = str_replace(",","",$r_i02jud);
$r_i03jud  = str_replace(",","",$r_i03jud);
$r_i04jud  = str_replace(",","",$r_i04jud);
$r_i05jud  = str_replace(",","",$r_i05jud);
$r_i06jud  = str_replace(",","",$r_i06jud);
$r_i07jud  = str_replace(",","",$r_i07jud);
$r_i08jud  = str_replace(",","",$r_i08jud);
$r_i09jud  = str_replace(",","",$r_i09jud);
$r_i10jud  = str_replace(",","",$r_i10jud);

$r_porjud  = str_replace("%","",$r_porjud);

if ($r_idejud!="")
{
	$g_SQL = "UPDATE judicial SET";
	$g_SQL = $g_SQL.' tipjud= "'.$r_tipjud.'", ';
	$g_SQL = $g_SQL.' deujud= "'.$r_deujud.'", ';
	$g_SQL = $g_SQL.' clijud= "'.$r_clijud.'", ';
	$g_SQL = $g_SQL.' idecon= "'.$r_idecon.'", ';
	$g_SQL = $g_SQL.' monjud= "'.$r_monjud.'", ';
	$g_SQL = $g_SQL.' porjud= "'.$r_porjud.'", ';
	$g_SQL = $g_SQL.' caljud= "'.$r_caljud.'", ';
	$g_SQL = $g_SQL.' demjud= "'.$r_impjud.'", ';
	$g_SQL = $g_SQL.' caujud= "'.$r_caujud.'", ';
	$g_SQL = $g_SQL.' segjud= "'.$r_segjud.'", ';
	$g_SQL = $g_SQL.' cuojud= "'.$r_cuojud.'", ';
	$g_SQL = $g_SQL.' p01jud= "'.$r_p01jud.'", ';
	$g_SQL = $g_SQL.' p02jud= "'.$r_p02jud.'", ';
	$g_SQL = $g_SQL.' p03jud= "'.$r_p03jud.'", ';
	$g_SQL = $g_SQL.' p04jud= "'.$r_p04jud.'", ';
	$g_SQL = $g_SQL.' p05jud= "'.$r_p05jud.'", ';
	$g_SQL = $g_SQL.' p06jud= "'.$r_p06jud.'", ';
	$g_SQL = $g_SQL.' p07jud= "'.$r_p07jud.'", ';
	$g_SQL = $g_SQL.' p08jud= "'.$r_p08jud.'", ';
	$g_SQL = $g_SQL.' p09jud= "'.$r_p09jud.'", ';
	$g_SQL = $g_SQL.' p10jud= "'.$r_p10jud.'", ';
	$g_SQL = $g_SQL.' f01jud= "'.$r_f01jud.'", ';
	$g_SQL = $g_SQL.' i01jud= "'.$r_i01jud.'", ';
	$g_SQL = $g_SQL.' f02jud= "'.$r_f02jud.'", ';
	$g_SQL = $g_SQL.' i02jud= "'.$r_i02jud.'", ';
	$g_SQL = $g_SQL.' f03jud= "'.$r_f03jud.'", ';
	$g_SQL = $g_SQL.' i03jud= "'.$r_i03jud.'", ';
	$g_SQL = $g_SQL.' f04jud= "'.$r_f04jud.'", ';
	$g_SQL = $g_SQL.' i04jud= "'.$r_i04jud.'", ';
	$g_SQL = $g_SQL.' f05jud= "'.$r_f05jud.'", ';
	$g_SQL = $g_SQL.' i05jud= "'.$r_i05jud.'", ';
	$g_SQL = $g_SQL.' f06jud= "'.$r_f06jud.'", ';
	$g_SQL = $g_SQL.' i06jud= "'.$r_i06jud.'", ';
	$g_SQL = $g_SQL.' f07jud= "'.$r_f07jud.'", ';
	$g_SQL = $g_SQL.' i07jud= "'.$r_i07jud.'", ';
	$g_SQL = $g_SQL.' f08jud= "'.$r_f08jud.'", ';
	$g_SQL = $g_SQL.' i08jud= "'.$r_i08jud.'", ';
	$g_SQL = $g_SQL.' f09jud= "'.$r_f09jud.'", ';
	$g_SQL = $g_SQL.' i09jud= "'.$r_i09jud.'", ';
	$g_SQL = $g_SQL.' f10jud= "'.$r_f10jud.'", ';
	$g_SQL = $g_SQL.' i10jud= "'.$r_i10jud.'", ';
	$g_SQL = $g_SQL.' md1jud= "'.$r_md1jud.'", ';
	$g_SQL = $g_SQL.' md2jud= "'.$r_md2jud.'", ';
	$g_SQL = $g_SQL.' md3jud= "'.$r_md3jud.'"  ';
	$g_SQL = $g_SQL.' WHERE idejud = "'.$r_idejud.'"';
    $result = executeQuery($pdo, $g_SQL);
    if (!$result) {
       die('Invalid query: ' .$g_SQL. ' ' .mysql_error());
   }
   else
	   echo $r_idejud;
}
else
{
  $g_SQL    = "insert into judicial (tipjud, deujud, clijud, monjud, porjud, caljud, demjud, caujud, segjud, cuojud, f01jud, i01jud, f02jud, i02jud, f03jud, i03jud, f04jud, i04jud, f05jud, i05jud, f06jud, i06jud, f07jud, i07jud, f08jud, i08jud, f09jud, i09jud, f10jud, i10jud, md1jud, md2jud, md3jud, idecon, p01jud, p02jud, p03jud, p04jud, p05jud, p06jud, p07jud, p08jud, p09jud, p10jud) values (\"$r_tipjud\", \"$r_deujud\", \"$r_clijud\", \"$r_monjud\", \"$r_porjud\", \"$r_caljud\", \"$r_impjud\", \"$r_caujud\",  \"$r_segjud\", \"$r_cuojud\", \"$r_f01jud\", \"$r_i01jud\", \"$r_f02jud\", \"$r_i02jud\", \"$r_f03jud\", \"$r_i03jud\", \"$r_f04jud\", \"$r_i04jud\", \"$r_f05jud\", \"$r_i05jud\", \"$r_f06jud\", \"$r_i06jud\", \"$r_f07jud\", \"$r_i07jud\", \"$r_f08jud\", \"$r_i08jud\", \"$r_f09jud\", \"$r_i09jud\", \"$r_f10jud\", \"$r_i10jud\", \"$r_md1jud\", \"$r_md2jud\",  \"$r_md3jud\", \"$r_idecon\", \"$r_p01jud\", \"$r_p02jud\", \"$r_p03jud\", \"$r_p04jud\", \"$r_p05jud\", \"$r_p06jud\", \"$r_p07jud\", \"$r_p08jud\", \"$r_p09jud\", \"$r_p10jud\")";
  $result   = executeQuery($pdo, $g_SQL);
  $r_idejud = mysql_insert_id();
  if (!$result) {
       die('Invalid query: ' .$g_SQL.' '. mysql_error());
   }
    echo $r_idejud;
}

// echo $g_SQL;

function isUTF8($string)
{
/*    $string_utf8 = utf8_encode($string);
    $string_iso = utf8_decode($string_utf8);
    if( strpos($string_utf8,"ƒ",0) !== false)
         return true;
    else*/
         return false;
}

?>

