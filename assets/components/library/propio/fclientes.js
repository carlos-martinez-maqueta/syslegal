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

    function datosP(opcion)
	{
		tipocombo = 'P';
		ubigeo(opcion,tipocombo);
	}

    function datosD(opcion)
	{
		tipocombo = 'D';
		ubigeo(opcion,'01');
	}
		
	function ubigeo(u,c)
	{
		var codprov  = '00';
		var coddpto  = document.getElementById("departamento");
		var coddpto  = coddpto.options[coddpto.selectedIndex].value;
		if(tipocombo == 'D')
		{
			var codprov  = document.getElementById("provincia");
			var codprov  = codprov.options[codprov.selectedIndex].value;
		}
		req_ubigeo   = createRequest();
		php_ubigeo   = "ubigeo_sql.php";
		param_ubigeo = "v_coddpto="+coddpto+"&v_codprov="+codprov+"&v_tipo="+tipocombo;
		// alert(param_ubigeo);
	
		sendRequestPost(php_ubigeo,param_ubigeo,"req_ubigeo");
	}
	
	function handle_req_ubigeo()
	{
		var cr = completeRequest(req_ubigeo);
		if(cr == "complete")
		{	
			if(tipocombo == 'D')
			{
				var lista = document.getElementById("distrito");
				lista.innerHTML = "";
			}
			if(tipocombo == 'P')
			{
				var lista = document.getElementById("distrito");
				lista.innerHTML = "";
				var lista = document.getElementById("provincia");
				lista.innerHTML = "";
			}

			var r = req_ubigeo.responseText;
			req_ubigeo = null;
			php_ubigeo = null;
			param_ubigeo = null;
			var res = r.split("||");
			for(i = 0; i < (res.length-1); i++)
			{
				var txt   = res[i];
				var opc   = txt.split("|");
				var opt   = document.createElement("option");
				opt.text  = opc[1];
				opt.value = opc[0];
				// document.getElementById('provincia').add(opt);
				lista.add(opt);
			}
	  }
	  else if( cr == "error")
	  {   req_ubigeo = createRequest();
		  sendRequestPost(php_ubigeo,param_ubigeo,"req_ubigeo");
	  }
	}
		
		
function grabar()
{	
	var tipodoc  = document.getElementById("tipodoc");
	if (document.getElementById("nombres").value == "") { alert('Debe ingresar sus nombres');                 document.getElementById("nombres").focus(); return false;}
	if (document.getElementById("apellidos").value == "") { alert('Debe ingresar sus apellidos');             document.getElementById("apellidos").focus(); return false;}
	if (tipodoc.options[tipodoc.selectedIndex].value==0) { alert('Seleccione el tipo de documento');          document.getElementById("tipodoc").focus(); return false;}
	if (document.getElementById("documento").value == "") { alert('Ingrese el numero de documento');          document.getElementById("documento").focus(); return false;}
	//if (document.getElementById("departamento").value == "00") { alert('Debe seleccionar su Región');         document.getElementById("departamento").focus(); return false;}
	//if (document.getElementById("provincia").value == "00") { alert('Debe seleccionar su Provincia');         document.getElementById("provincia").focus(); return false;}
	//if (document.getElementById("distrito").value == "00") { alert('Debe seleccionar su Distrito');           document.getElementById("distrito").focus(); return false;}
	//if (document.getElementById("datepicker1").value == "") { alert('Debe ingresar su fecha de nacimiento');  document.getElementById("datepicker1").focus(); return false;}
	//if (document.getElementById("direccion").value == "") { alert('Debe ingresar su dirección');              document.getElementById("direccion").focus(); return false;}
	//if (document.getElementById("inputmask-tel").value == "") { alert('Debe ingresar su teléfono fijo');      document.getElementById("inputmask-tel").focus(); return false;}
	//if (document.getElementById("inputmask-mov").value == "") { alert('Debe ingresar su teléfono móvil');     document.getElementById("inputmask-mov").focus(); return false;}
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

	var txtidecli = document.getElementById('codcli').value;
	var txtnomcli = document.getElementById('nombres').value;
	var txtapecli = document.getElementById('apellidos').value;
	var txttipcli = document.getElementById('tipodoc').value;
	var txtdoccli = document.getElementById('documento').value;
	var txtdepcli = document.getElementById('departamento').value;
	var txtprocli = document.getElementById('provincia').value;
	var txtdiscli = document.getElementById('distrito').value;
	var txtfeccli = document.getElementById('datepicker1').value;
	var txtdircli = document.getElementById('direccion').value;
	var txttelcli = document.getElementById('inputmask-tel').value;
	var txtmovcli = document.getElementById('inputmask-mov').value;
	var txtmaicli = document.getElementById('email').value;

    req_actualizar = createRequest();
    php_actualizar = "fclientes_sql.php";
    param_actualizar =  "v_idecli="+encodeURIComponent(txtidecli)+
                       "&v_nomcli="+encodeURIComponent(txtnomcli)+
                       "&v_apecli="+encodeURIComponent(txtapecli)+
                       "&v_tipcli="+encodeURIComponent(txttipcli)+
                       "&v_doccli="+encodeURIComponent(txtdoccli)+
                       "&v_depcli="+encodeURIComponent(txtdepcli)+
                       "&v_procli="+encodeURIComponent(txtprocli)+
                       "&v_discli="+encodeURIComponent(txtdiscli)+
                       "&v_feccli="+encodeURIComponent(txtfeccli)+
                       "&v_dircli="+encodeURIComponent(txtdircli)+
                       "&v_telcli="+encodeURIComponent(txttelcli)+
                       "&v_movcli="+encodeURIComponent(txtmovcli)+
                       "&v_maicli="+encodeURIComponent(txtmaicli);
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
				window.location.href='fclientes.php?v_codcli='+r;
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

function VerCliente(idecli)
{
	var cadurl = 'fclientes_ficha.php?v_codcli='+idecli;
	window.location.href = cadurl;
	return true;
}

function AddCliente()
{
	var cadurl = 'fclientes_ficha.php';
	window.location.href = cadurl;
	return true;
}

function cancelar()
{
	var cadurl = 'fclientes_ficha.php';
	window.location.href = cadurl;
	return true;
}

function eliminar(tipo)
{
    var txtidecli  = document.getElementById('codcli').value;
    var txtflgbor  = document.getElementById('flgbor').value;
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar_sql.php";
    param_eliminar = "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_idecli="+encodeURIComponent(txtidecli)+
                      "&v_tabla=clientes";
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