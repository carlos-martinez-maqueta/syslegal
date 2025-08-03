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
	if (tipodoc.options[tipodoc.selectedIndex].value==0) { alert('Seleccione el tipo de documento');          document.getElementById("tipodoc").focus(); return false;}
	if (document.getElementById("documento").value == "") { alert('Ingrese el numero de documento');          document.getElementById("documento").focus(); return false;}
	//if (document.getElementById("inputmask-tel").value == "") { alert('Debe ingresar su teléfono fijo');      document.getElementById("inputmask-tel").focus(); return false;}
	//if (document.getElementById("inputmask-mov").value == "") { alert('Debe ingresar su teléfono móvil');     document.getElementById("inputmask-tel").focus(); return false;}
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

	var txtcodrep = document.getElementById('codrep').value;
	var txtcodcli = document.getElementById('codcli').value;
	var txtnomrep = document.getElementById('nombres').value;
	var txtaperep = document.getElementById('apellidos').value;
	var txttiprep = document.getElementById('tipodoc').value;
	var txtdocrep = document.getElementById('documento').value;
	var txttelrep = document.getElementById('inputmask-tel').value;
	var txtanerep = document.getElementById('inputmask-ane').value;
	var txttelrep = document.getElementById('inputmask-mov').value;
	var txtmairep = document.getElementById('email').value;

    req_actualizar = createRequest();
    php_actualizar = "jrepresenta_sql.php";
    param_actualizar =  "v_codrep="+encodeURIComponent(txtcodrep)+
                       "&v_codcli="+encodeURIComponent(txtcodcli)+
                       "&v_nomrep="+encodeURIComponent(txtnomrep)+
                       "&v_aperep="+encodeURIComponent(txtaperep)+
                       "&v_tiprep="+encodeURIComponent(txttiprep)+
                       "&v_docrep="+encodeURIComponent(txtdocrep)+
                       "&v_telrep="+encodeURIComponent(txttelrep)+
                       "&v_movrep="+encodeURIComponent(txttelrep)+
                       "&v_anerep="+encodeURIComponent(txtanerep)+
                       "&v_mairep="+encodeURIComponent(txtmairep);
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
				window.location.href='jrepresenta_ficha.php?v_codcli='+txtcodcli+'&v_codrep='+r;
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

function VerRepresenta(codcli,codrep)
{
	var cadurl = 'jrepresenta_ficha.php?v_codcli='+codcli+'&v_codrep='+codrep;
	window.location.href = cadurl;
	return true;
}

function AddRepresenta(codcli)
{
	var cadurl = 'jrepresenta_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}
function cancelar()
{
	var cadurl = 'jrepresenta.php';
	window.location.href = cadurl;
	return true;
}

function eliminar(tipo)
{
    var txtcodrep  = document.getElementById('codrep').value;
    var txtflgbor  = document.getElementById('flgbor').value;
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar_sql.php";
    param_eliminar = "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_iderep="+encodeURIComponent(txtcodrep)+
                      "&v_tabla=jrepresenta";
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