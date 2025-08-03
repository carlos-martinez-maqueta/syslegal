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
	if (document.getElementById("nombres").value == "") { alert('Debe ingresar el tipo de proceso');                 document.getElementById("nombres").focus(); return false;}
	GrabarCentro();
}

function IsNumeric(input){
    var RE = /^-{0,1}\d*\.{0,1}\d+$/;
    return (RE.test(input));
}
// ----------------------------------------------------------------------------------------------------------------------
// ---------------------------------------------  proceso grabar Centro ------------------------------------------------
// ----------------------------------------------------------------------------------------------------------------------

var req_actualizar = null;

function GrabarCentro()
{
	document.getElementById('btnGrabar').disabled = true;

	var txtidecen = document.getElementById('codtip').value;
	var txtnomcen = document.getElementById('nombres').value;

    req_actualizar = createRequest();
    php_actualizar = "ftipos_sql.php";
    param_actualizar =  "v_codtip="+encodeURIComponent(txtidecen)+
                       "&v_destip="+encodeURIComponent(txtnomcen);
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
			alert('Datos grabados correctamente.');
			window.location.reload();
		}
		else
			if (IsNumeric(r)==true)
			{
				alert('Datos grabados correctamente.');
				window.location.href='ftipos.php?v_codtip='+r;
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


function VerCentro(codtip)
{
	var cadurl = 'ftipos.php?v_codtip='+codtip;
	window.location.href = cadurl;
	return true;
}

function NuevoCentro()
{
	var cadurl = 'ftipos.php';
	window.location.href = cadurl;
	return true;
}

function buscar()
{
	var buscar = document.getElementById("buscar").value;
	window.location='ftipos.php?v_buscar='+buscar;
}

function cancelar()
{
	var cadurl = 'ftipos.php';
	window.location.href = cadurl;
	return true;
}

function eliminar(tipo)
{
    var txtidecen = document.getElementById('codtip').value;
    var txtflgbor = document.getElementById('flgbor').value;
    req_eliminar  = createRequest();
    php_eliminar  = "fborrar_sql.php";
    param_eliminar= "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_codtip="+encodeURIComponent(txtidecen)+
                      "&v_tabla=tipos";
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