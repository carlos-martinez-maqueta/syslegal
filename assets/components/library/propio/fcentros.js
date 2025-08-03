	var req_ubigeo = null;
	var lista_text = null;
	var tipocombo  = null;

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
	if (document.getElementById("nombres").value == "") { alert('Debe ingresar sus nombres');                 document.getElementById("nombres").focus(); return false;}
/*	
	if (document.getElementById("direccion").value == "") { alert('Debe ingresar su dirección');              document.getElementById("direccion").focus(); return false;}
	if (document.getElementById("departamento").value == "00") { alert('Debe seleccionar su Región');         document.getElementById("departamento").focus(); return false;}
	if (document.getElementById("provincia").value == "00") { alert('Debe seleccionar su Provincia');         document.getElementById("provincia").focus(); return false;}
	if (document.getElementById("distrito").value == "00") { alert('Debe seleccionar su Distrito');           document.getElementById("distrito").focus(); return false;}
	if (document.getElementById("inputmask-tel").value == "") { alert('Debe ingresar su teléfono fijo');      document.getElementById("inputmask-tel").focus(); return false;}
	if (document.getElementById("web").value == "") { alert('Debe ingresar su página WEB');                   document.getElementById("web").focus(); return false;}
	if (document.getElementById("email").value == "") { alert('Debe ingresar su email');                      document.getElementById("email").focus(); return false;}
*/	
  if (document.getElementById("email").value != "")
	ValidaEmail();
	GrabarCentro();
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
// ---------------------------------------------  proceso grabar Centro ------------------------------------------------
// ----------------------------------------------------------------------------------------------------------------------

var req_actualizar = null;

function GrabarCentro()
{
	document.getElementById('btnGrabar').disabled = true;

	var txtidecen = document.getElementById('codcen').value;
	var txtnomcen = document.getElementById('nombres').value;
	var txtdircen = document.getElementById('direccion').value;
	var txtdepcen = document.getElementById('departamento').value;
	var txtprocen = document.getElementById('provincia').value;
	var txtdiscen = document.getElementById('distrito').value;
	var txttelcen = document.getElementById('inputmask-tel').value;
	var txtwebcen = document.getElementById('web').value;
	var txtmaicen = document.getElementById('email').value;

    req_actualizar = createRequest();
    php_actualizar = "fcentros_sql.php";
    param_actualizar =  "v_idecen="+encodeURIComponent(txtidecen)+
                       "&v_nomcen="+encodeURIComponent(txtnomcen)+
                       "&v_dircen="+encodeURIComponent(txtdircen)+
                       "&v_depcen="+encodeURIComponent(txtdepcen)+
                       "&v_procen="+encodeURIComponent(txtprocen)+
                       "&v_discen="+encodeURIComponent(txtdiscen)+
                       "&v_telcen="+encodeURIComponent(txttelcen)+
                       "&v_webcen="+encodeURIComponent(txtwebcen)+
                       "&v_maicen="+encodeURIComponent(txtmaicen);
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
				window.location.href='fcentros.php?v_codcen='+r;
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


function VerCentro(codcen)
{
	var cadurl = 'fcentros.php?v_codcen='+codcen;
	window.location.href = cadurl;
	return true;
}

function NuevoCentro()
{
	var cadurl = 'fcentros.php';
	window.location.href = cadurl;
	return true;
}

function EliminarCentro(codcen)
{
}

function buscar()
{
	var buscar = document.getElementById("buscar").value;
	window.location='fcentros.php?v_buscar='+buscar;
}

function cancelar()
{
	var cadurl = 'fcentros.php';
	window.location.href = cadurl;
	return true;
}

function eliminar(tipo)
{
    var txtidecen = document.getElementById('codcen').value;
    var txtflgbor  = document.getElementById('flgbor').value;
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar_sql.php";
    param_eliminar = "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_idecen="+encodeURIComponent(txtidecen)+
                      "&v_tabla=centros";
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