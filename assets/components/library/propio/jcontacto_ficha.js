	var req_ubigeo = null;
	var lista_text = null;
	var tipocombo  = null;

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
	var tipodoc  = document.getElementById("tipodoc");
	if (document.getElementById("nombres").value == "") { alert('Debe ingresar sus nombres');                 document.getElementById("nombres").focus(); return false;}
	if (document.getElementById("apellidos").value == "") { alert('Debe ingresar sus apellidos');             document.getElementById("apellidos").focus(); return false;}
	if (document.getElementById("inputmask-tel").value == "") { alert('Debe ingresar su teléfono fijo');      document.getElementById("inputmask-tel").focus(); return false;}
	//if (document.getElementById("inputmask-mov").value == "") { alert('Debe ingresar su teléfono móvil');     document.getElementById("inputmask-mov").focus(); return false;}
	//if (document.getElementById("cargo").value == "") { alert('Debe ingresar su cargo');                      document.getElementById("cargo").focus(); return false;}
	//if (document.getElementById("email").value == "") { alert('Debe ingresar su email');                      document.getElementById("email").focus(); return false;}
	if (document.getElementById("email").value != "")
	ValidaEmail();
	GrabarCliente();
}

function ValidaEmail()
{
	var email = document.getElementById("email").value;
	var re = /[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}/igm;
	if (re.test(email)) 
	{
		return true;
	} 
	else 
	{
		alert('Ingrese una dirección de email válida.');
		document.getElementById("email").focus(); 
		return false;
	}
}

function IsNumeric(input){
    var RE = /^-{0,1}\d*\.{0,1}\d+$/;
    return (RE.test(input));
}
// ----------------------------------------------------------------------------------------------------------------------
// ---------------------------------------------  proceso grabar cliente ------------------------------------------------
// ----------------------------------------------------------------------------------------------------------------------

var req_actualizar = null;

function GrabarCliente()
{
	document.getElementById('btnGrabar').disabled = true;

	var txtcodcon = document.getElementById('codcon').value;
	var txtcodcli = document.getElementById('codcli').value;
	var txtnomcon = document.getElementById('nombres').value;
	var txtapecon = document.getElementById('apellidos').value;
	var txttelcon = document.getElementById('inputmask-tel').value;
	var txtanecon = document.getElementById('inputmask-ane').value;
	var txtmovcon = document.getElementById('inputmask-mov').value;
	var txtcarcon = document.getElementById('cargo').value;
	var txtmaicon = document.getElementById('email').value;

    req_actualizar = createRequest();
    php_actualizar = "jcontacto_sql.php";
    param_actualizar =  "v_codcon="+encodeURIComponent(txtcodcon)+
                       "&v_codcli="+encodeURIComponent(txtcodcli)+
                       "&v_nomcon="+encodeURIComponent(txtnomcon)+
                       "&v_apecon="+encodeURIComponent(txtapecon)+
                       "&v_telcon="+encodeURIComponent(txttelcon)+
                       "&v_anecon="+encodeURIComponent(txtanecon)+
                       "&v_movcon="+encodeURIComponent(txtmovcon)+
                       "&v_carcon="+encodeURIComponent(txtcarcon)+
                       "&v_maicon="+encodeURIComponent(txtmaicon);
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
				alert('Datos grabados correctamente.');
				var txtcodcli = document.getElementById('codcli').value;
				window.location.href='jcontacto_ficha.php?v_codcli='+txtcodcli+'&v_codcon='+r;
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

function VerContacto(codcli,codcon)
{
	var cadurl = 'jcontacto_ficha.php?v_codcli='+codcli+'&v_codcon='+codcon;
	window.location.href = cadurl;
	return true;
}

function AddContacto(codcli)
{
	var cadurl = 'jcontacto_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

function cancelar()
{
	var cadurl = 'jcontacto.php';
	window.location.href = cadurl;
	return true;
}

function eliminar(tipo)
{
    var txtcodcon  = document.getElementById('codcon').value;
    var txtflgbor  = document.getElementById('flgbor').value;
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar_sql.php";
    param_eliminar = "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_idecon="+encodeURIComponent(txtcodcon)+
                      "&v_tabla=jcontacto";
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