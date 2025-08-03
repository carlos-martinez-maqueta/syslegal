function createRequest()
{var r;if(window.XMLHttpRequest)r=new XMLHttpRequest();else if(window.ActiveXObject)r=new ActiveXObject("Microsoft.XMLHTTP");return r;}
function sendRequest(u,r)
{eval(r+".abort();");u=u+("&timestamp="+new Date().getTime());u=u.replace(/\"/gi,'\\\"');eval(r+".onreadystatechange = handle_"+r+";");eval(r+".open(\"GET\",\""+u+"\",true);");eval(r+".send(null)");}
function sendRequestPost(ph,pa,r)
{eval(r+".abort();");pa=pa+("&timestamp="+encodeURIComponent(new Date().getTime()));eval(r+".onreadystatechange = handle_"+r+";");eval(r+".open(\"POST\",\""+ph+"\",true);");eval(r+".setRequestHeader(\"Content-type\",\"application/x-www-form-urlencoded\");");eval(r+".setRequestHeader(\"Content-length\","+pa.length+");");eval(r+".setRequestHeader(\"Connection\",\"close\");");eval(r+".send(pa);");}
function completeRequest(r)
{if(r.readyState==4){if(r.status==200)
return"complete";else
return"error";}
else{return"loading";}}	
		
function grabar()
{	
	var i   = 0;
	var centro  = document.getElementById("centro");
	
  var mda1      = document.getElementsByName('radiomda1');
  var txtcodmd1 = 0;
    
  if (mda1[0].checked==true) txtcodmd1 = 1;
  if (mda1[1].checked==true) txtcodmd1 = 2;
	 
	{
	if (document.getElementById("inputmask-impdeu").value == "") { alert('Debe ingresar la deuda');           document.getElementById("inputmask-impdeu").focus(); return false;}
  if (txtcodmd1==0) { alert('Debe elegir la moneda');                                                       return false;}
  }

	GrabarConciliacion();
}

function IsNumeric(input){
    var RE = /^-{0,1}\d*\.{0,1}\d+$/;
    return (RE.test(input));
}

function limpia(mto)
{
    var mto = mto.replace(/S\/./g, ""); 
    var mto = mto.replace(/%/g, ""); 
    var mto = mto.replace(/ /g, ""); 
    var mto = mto.replace(/_/g, ""); 
    var mto = mto.replace(/,/g, ""); 
    var mto = Number(mto);
    return mto;
}

function VerConcilia(itmdeu,idedeu,idecli,idecon)
{
	var cadurl = 'fconciliar_ficha.php?v_itmdeu='+itmdeu+'&v_idedeu='+idedeu+'&v_idecli='+idecli+'&v_idecon='+idecon;
	window.location.href = cadurl;
	return true;
}

function AddConcilia(itmdeu,idedeu,idecli)
{
	var cadurl = 'fconciliar_ficha.php?v_itmdeu='+itmdeu+'&v_idedeu='+idedeu+'&v_idecli='+idecli;
	window.location.href = cadurl;
	return true;
}

function Cuotas()
{
	var cuo = limpia(document.getElementById("inputmask-cuo").value);
  for (i = 1; i <= 5; i++) 
  {
    	document.getElementById("fechacuota"+i).disabled=false;
    	document.getElementById("inputmask-importe"+i).disabled=false;
  }
  
  for (i = 1; i <= 5; i++) 
  {
  	if (i<=cuo)
        i=i;
    else
    {
    	document.getElementById("fechacuota"+i).value="";
    	document.getElementById("fechacuota"+i).disabled=true;

    	document.getElementById("inputmask-importe"+i).value="";
    	document.getElementById("inputmask-importe"+i).disabled=true;
    }
  }
}

function uploadAjax2(r){

var inputFileImage = document.getElementById("archivoImage");
var rpta           = "";

var file = inputFileImage.files[0];
var data = new FormData();
data.append("archivo",file);
data.append("secuencia",r);
var url = "upload3.php";

$.ajax({
url:url,
type:"POST",
contentType:false,
data:data,
processData:false,
cache:false}) .done(function( data ) {
var obj = JSON.parse(data);
if (obj.ok==true)
{ 
  document.getElementById('txtdmdte').value='';
  document.getElementById('txtdmddo').value='';
  document.getElementById("centro").options[0].selected="true";
  document.getElementById("archivoImage").value='';
  document.getElementById("txtrescon").value='';
  document.getElementById("txtdomcon").value='';
  document.getElementById('btnGrabar').disabled = false;
	alert('Registro de Conciliacion creado correctamente');
	document.getElementById("cerrarmodal").click();
	window.location.reload();
};
});

}



// ----------------------------------------------------------------------------------------------------------------------
// ---------------------------------------------  proceso grabar cliente ------------------------------------------------
// ----------------------------------------------------------------------------------------------------------------------

var req_actualizar = null;

function GrabarConciliacion()
{
	document.getElementById('btnGrabar').disabled = true;
	
  var mda1      = document.getElementsByName('radiomda1');
  var txtcodmd1 = 0;
    
  if (mda1[0].checked==true) txtcodmd1 = 1;
  if (mda1[1].checked==true) txtcodmd1 = 2;
	

	var txtidecon = document.getElementById('txtidecon').value;
	var txtcencon = document.getElementById('centro').value;
	var txtdeucon = document.getElementById('inputmask-impdeu').value;
	var txtrescon = document.getElementById('txtrescon').value;
	var txtdmdte = document.getElementById('txtdmdte').value;
	var txtdmddo = document.getElementById('txtdmddo').value;
	var txtdomcon = document.getElementById('txtdomcon').value;
	var txtactcon  = document.getElementById("archivoImage").value;

    req_actualizar = createRequest();
    php_actualizar = "fconciliar_sql.php";
    param_actualizar =  "v_idecon="+encodeURIComponent(txtidecon)+
                       "&v_deucon="+encodeURIComponent(txtdeucon)+
                       "&v_rescon="+encodeURIComponent(txtrescon)+
                       "&v_cencon="+encodeURIComponent(txtcencon)+ 
                       "&v_codmd1="+encodeURIComponent(txtcodmd1)+
                       "&v_dmdte="+encodeURIComponent(txtdmdte)+
					   "&v_dmddo="+encodeURIComponent(txtdmddo)+
					   "&v_domcon="+encodeURIComponent(txtdomcon)+
					   "&v_actcon="+encodeURIComponent(txtactcon);
	  // alert(param_actualizar);

    sendRequestPost(php_actualizar,param_actualizar,"req_actualizar");
}

function handle_req_actualizar()
{
	var cr = completeRequest(req_actualizar);

	if(cr == "complete")
	{	var r = req_actualizar.responseText;
		req_actualizar = null;
        php_actualizar = null;
        param_actualizar = null;

		if(r.length == 0)
		{
			alert(r);
			window.location.reload();
		}
						
		else
			if (IsNumeric(r)==true)
			{
				if (document.getElementById("archivoImage").value != "")
    			  uploadAjax2(r);
    	  else
    	  {
    	  	  alert('Registro de Conciliacion grabado correctamente.');
					  document.getElementById('txtdmdte').value='';
					  document.getElementById('txtdmddo').value='';
					  document.getElementById("centro").options[0].selected="true";
					  document.getElementById("archivoImage").value='';
					  document.getElementById("txtrescon").value='';
					  document.getElementById("txtdomcon").value='';
					  document.getElementById('btnGrabar').disabled = false;
    	  	  window.location.reload();
    	  }
			}
			else
			{
				alert(r);
				document.getElementById('btnGrabar').disabled = false;
			}

			
    }
    else if( cr == "error")
    {   
		req_actualizar = createRequest();
	    sendRequestPost(php_actualizar,param_actualizar,"req_actualizar");
    }
}


function cancelar()
{
	var cadurl = 'fconciliar.php';
	window.location.href = cadurl;
	return true;
}

function eliminar(tipo)
{
    var txtidecon = document.getElementById('txtidecon').value;
    var txtflgbor  = document.getElementById('flgbor').value;
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar_sql.php";
    param_eliminar = "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_idecon="+encodeURIComponent(txtidecon)+
                      "&v_tabla=conciliacion";
    sendRequestPost(php_eliminar,param_eliminar,"req_eliminar");
}

function handle_req_eliminar()
{
	var cr = completeRequest(req_eliminar);

	if(cr == "complete")
	{	var r = req_eliminar.responseText;
		req_eliminar = null;
        php_eliminar = null;
        param_eliminar = null;

		if(r.length == 0)
		{
			alert(r);
			window.location.reload();
		}
		else
			if (IsNumeric(r)==true)
			{
				// alert('Registro eliminado correctamente.');
				cancelar();
			}
			else
			{
				alert(r);
			}
    }
    else if( cr == "error")
    {   
		req_eliminar = createRequest();
	    sendRequestPost(php_eliminar,param_eliminar,"req_eliminar");
    }
}


//para grabar Seguimiento de expediente

function uploadAjax(r){

var inputFileImage = document.getElementById("archivoImage");
var rpta           = "";

var file = inputFileImage.files[0];
var data = new FormData();
data.append("archivo",file);
data.append("secuencia",r);
var url = "upload.php";

$.ajax({
url:url,
type:"POST",
contentType:false,
data:data,
processData:false,
cache:false}) .done(function( data ) {
var obj = JSON.parse(data);
if (obj.ok==true)
{ 
  document.getElementById('datepicker3').value='';
  document.getElementById('asistencia').value='';
  document.getElementById("archivoImage").value='';
  document.getElementById('botonSubidor').disabled = false;
	alert('Registro de Hecho creado correctamente');
	document.getElementById("cerrarmodal").click();
	window.location.reload();
};
});

}

function regconciliacion()
{
	  document.getElementById('botonSubidor').disabled = true;
    var txtidecon  = document.getElementById('txtidecon').value;
    var txtfecpro  = document.getElementById('datepicker3').value;
    var txtasiscon  = document.getElementById('asistencia').value;
    var txtnompro  = document.getElementById("archivoImage").value;
    var txtcodreg  = document.getElementById("txtidereg").value;
    var txtopcion  = document.getElementById("txtcodopc").value;

	  if (document.getElementById("datepicker3").value == "") { alert('Debe ingresar fecha');   document.getElementById("datepicker3").focus(); document.getElementById('botonSubidor').disabled = false; return false;}
	  if (document.getElementById("asistencia").value == "")      { alert('Debe ingresar asistencia');  document.getElementById("asistencia").focus(); document.getElementById('botonSubidor').disabled = false; return false;}

    req_regHecho   = createRequest();
    php_regHecho   = "regconciliacion_sql.php";
    param_regHecho =  "v_idecon="+encodeURIComponent(txtidecon)+
                     "&v_asiscon="+encodeURIComponent(txtasiscon)+
                     "&v_fecpro="+encodeURIComponent(txtfecpro)+
                     "&v_codopc="+encodeURIComponent(txtopcion)+
                     "&v_codreg="+encodeURIComponent(txtcodreg)+
                     "&v_nompro="+encodeURIComponent(txtnompro);
    // alert(param_regHecho);
    sendRequestPost(php_regHecho,param_regHecho,"req_regHecho");
}

function handle_req_regHecho()
{
	var cr = completeRequest(req_regHecho);

	if(cr == "complete")
	{	var r = req_regHecho.responseText;
		req_regHecho = null;
    php_regHecho = null;
    param_regHecho = null;

		if(r.length == 0)
		{
			alert(r);
			window.location.reload();
		}
		else
			if (IsNumeric(r)==true)
			{
				if (document.getElementById("archivoImage").value != "")
    			  uploadAjax(r);
    	  else
    	  {
    	  	  alert('Registro de Hecho grabado correctamente.');
					  document.getElementById('datepicker3').value='';
					  document.getElementById('asistencia').value='';
					  document.getElementById("archivoImage").value='';
					  document.getElementById('botonSubidor').disabled = false;
    	  	  window.location.reload();
    	  }
			}
			else
			{
				alert(r);
				document.getElementById('botonSubidor').disabled = false;
			}
    }
    else if( cr == "error")
    {   
		  req_regHecho = createRequest();
      sendRequestPost(php_regHecho,param_regHecho,"req_regHecho");
    }
}

//Eliminar Registro Tachito

function eliminarsegexp(tipo,fila)
{
if (confirm('Esta seguro de eliminar este registro?')) 
{
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar2_sql.php";
    param_eliminar =  "v_tipo="+tipo+
                      "&v_fila="+fila;
    sendRequestPost(php_eliminar,param_eliminar,"req_eliminar");
} else {
    // Do nothing!
}	
}

function handle_req_eliminar()
{
	var cr = completeRequest(req_eliminar);

	if(cr == "complete")
	{	var r = req_eliminar.responseText;
		req_eliminar = null;
        php_eliminar = null;
        param_eliminar = null;

		if(r.length == 0)
		{
			alert(r);
			window.location.reload();
		}
		else
			if (IsNumeric(r)==true)
			{
				alert('Registro eliminado correctamente.');
				window.location.reload();
			}
			else
			{
				alert(r);
			}
    }
    else if( cr == "error")
    {   
		req_eliminar = createRequest();
	    sendRequestPost(php_eliminar,param_eliminar,"req_eliminar");
    }
}
