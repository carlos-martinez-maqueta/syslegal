<?php

$secuencia = $_POST["secuencia"];

$secuencia = sprintf('%08d',$secuencia);

$return = Array('ok'=>TRUE);

$upload_folder ='jimages';

$nombre_archivo = $_FILES['archivo']['name'];

$extension  = end(explode('.',$nombre_archivo));

$nomfile    = $secuencia.'.'.$extension;

$tipo_archivo = $_FILES['archivo']['type'];

$tamano_archivo = $_FILES['archivo']['size'];

$tmp_archivo = $_FILES['archivo']['tmp_name'];

// $archivador = $upload_folder . '/' . $nombre_archivo;

$archivador = $upload_folder . '/' . $nomfile;

if ( file_exists($archivador) ) 
unlink($archivador);

if (!move_uploaded_file($tmp_archivo, $archivador)) {

$return = Array('ok' => FALSE, 'msg' => "Ocurrio un error al subir el archivo. No pudo guardarse.", 'status' => 'error');

}

echo json_encode($return);
?>