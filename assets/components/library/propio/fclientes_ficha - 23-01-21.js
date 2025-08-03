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

function regContacto()
{
	if (document.getElementById("anombres").value == "")   { alert('Debe ingresar sus nombres');           document.getElementById("anombres").focus();   return false;}
	if (document.getElementById("aapellidos").value == "") { alert('Debe ingresar sus apellidos');         document.getElementById("aapellidos").focus(); return false;}
	if (document.getElementById("atelefono").value == "")  { alert('Debe ingresar su teléfono fijo');      document.getElementById("atelefono").focus();  return false;}
	if (document.getElementById("aemail").value != "")
	ValidaEmail();
	var txtcodcon = document.getElementById('txtidereg').value;
	var txtcodcli = document.getElementById('codcli').value;
	var txtnomcon = document.getElementById('anombres').value;
	var txtapecon = document.getElementById('aapellidos').value;
	var txttelcon = document.getElementById('atelefono').value;
	var txtanecon = document.getElementById('aanexo').value;
	var txtcarcon = document.getElementById('acargo').value;
	var txtmaicon = document.getElementById('aemail').value;

    req_regContacto   = createRequest();
    php_regContacto   = "fcontactos_sql.php";
    param_regContacto = "v_idecon="+encodeURIComponent(txtcodcon)+
                       "&v_idecli="+encodeURIComponent(txtcodcli)+
                       "&v_nomcon="+encodeURIComponent(txtnomcon)+
                       "&v_apecon="+encodeURIComponent(txtapecon)+
                       "&v_telcon="+encodeURIComponent(txttelcon)+
                       "&v_anecon="+encodeURIComponent(txtanecon)+
                       "&v_carcon="+encodeURIComponent(txtcarcon)+
                       "&v_maicon="+encodeURIComponent(txtmaicon);
    // alert(param_regContacto);
    sendRequestPost(php_regContacto,param_regContacto,"req_regContacto");
}

function handle_req_regContacto()
{
	var cr = completeRequest(req_regContacto);

	if(cr == "complete")
	{	var r = req_regContacto.responseText;
		req_regContacto = null;
    php_regContacto = null;
    param_regContacto = null;

		if(r.length == 0)
		{
			alert(r);
			window.location.reload();
		}
		else
			if (IsNumeric(r)==true)
			{
    	  	alert('Registro de Contacto grabado correctamente.');
    	  	window.location.reload();
			}
			else
			{
				alert(r);
				document.getElementById('botonSubidor').disabled = false;
			}
    }
    else if( cr == "error")
    {   
		  req_regContacto = createRequest();
      sendRequestPost(php_regContacto,param_regContacto,"req_regContacto");
    }
}

function IsNumeric(input){
    var RE = /^-{0,1}\d*\.{0,1}\d+$/;
    return (RE.test(input));
}


function EliRegistro(tipo,fila)
{
if (confirm('Esta seguro de eliminar este registro?')) 
{
    req_eliregistro   = createRequest();
    php_eliregistro   = "fborrar4_sql.php";
    param_eliregistro =  "v_tipo="+tipo+
                      "&v_fila="+fila;
    sendRequestPost(php_eliregistro,param_eliregistro,"req_eliregistro");
} else {
    // Do nothing!
}	
}

function handle_req_eliregistro()
{
	var cr = completeRequest(req_eliregistro);

	if(cr == "complete")
	{	var r = req_eliregistro.responseText;
		req_eliregistro = null;
        php_eliregistro = null;
        param_eliregistro = null;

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
		req_eliregistro = createRequest();
	    sendRequestPost(php_eliregistro,param_eliregistro,"req_eliregistro");
    }
}

function VerRegistro(x,y)
{ 
	document.getElementById('txtcodopc').value=x;
	document.getElementById('txtidereg').value=y;
	regLeer(x,y);
}

function regLeer(x,y)
{
    req_regLeer   = createRequest();
    php_regLeer   = "regLeerCliente2_sql.php";
    param_regLeer = "v_tipreg="+encodeURIComponent(x)+
                     "&v_fila="+encodeURIComponent(y);
    // alert(param_regLeer);
    sendRequestPost(php_regLeer,param_regLeer,"req_regLeer");
}

function handle_req_regLeer()
{
	var cr = completeRequest(req_regLeer);

	if(cr == "complete")
	{	var r = req_regLeer.responseText;
		req_regLeer = null;
    php_regLeer = null;
    param_regLeer = null;

		if(r.length != 0)
		{
			// alert(r);
			var elem = r.split('|');
			var x1   = elem[0];
			var y1   = elem[1];
			var a    = elem[2];			
			var b    = elem[3];			
			var c    = elem[4];			
			var d    = elem[5];			
			var e    = elem[6];			
			var f    = elem[7];			
			var g    = elem[8];			
			var h    = elem[9];			
			var i    = elem[10];
			var j    = elem[11];
			if (x1=='1')
			{
				 document.getElementById("anombres").value=c;
				 document.getElementById("aapellidos").value=d;
				 document.getElementById("atelefono").value=f;
				 document.getElementById("aanexo").value=g;
				 document.getElementById("acargo").value=e;
				 document.getElementById("aemail").value=h;
				 document.getElementById("frm-login").click();
			}
	  }
	}
  else if( cr == "error")
  {   
	  req_regLeer = createRequest();
     sendRequestPost(php_regLeer,param_regLeer,"req_regLeer");
  }
}

function limpiar()
{
//	if (document.getElementById('txtcodopc').value!=1)
//	{
				 document.getElementById("anombres").value="";
				 document.getElementById("aapellidos").value="";
				 document.getElementById("atelefono").value="";
				 document.getElementById("aanexo").value="";
				 document.getElementById("amovil").value="";
				 document.getElementById("acargo").value="";
				 document.getElementById("aemail").value="";
		
//	}
}

function inicializa()
{
	document.getElementById('txtcodopc').value='';
	document.getElementById('txtidereg').value='';
}

function ValidaEmail()
{
	var email = document.getElementById("aemail").value;
	var re = /[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}/igm;
	if (re.test(email)) 
	{
		return true;
	} 
	else 
	{
		alert('Ingrese una dirección de email válida.');
		document.getElementById("aemail").focus(); 
		return false;
	}
}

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
	if (document.getElementById("email").value != "")
	    ValidaMail();
	GrabarCliente();
}

function ValidaMail()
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
	var txtestcli = document.getElementById('bestcli').value;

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
                       "&v_estcli="+encodeURIComponent(txtestcli)+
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
				window.location.href='fclientes_ficha.php?v_codcli='+r;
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

function cancelar()
{
	var cadurl = 'fclientes.php';
	window.location.href = cadurl;
	return true;
}

function VerEmpresa(codcli,codemp)
{
	var cadurl = 'fempresas_ficha.php?v_codcli='+codcli+'&v_codemp='+codemp;
	window.location.href = cadurl;
	return true;
}

function AddEmpresa(codcli)
{
	var cadurl = 'fempresas_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

function VerDeudor(codcli,coddeu)
{
	var cadurl = 'fdeudores_ficha.php?v_codcli='+codcli+'&v_coddeu='+coddeu;
	window.location.href = cadurl;
	return true;
}

function AddDeudor(codcli)
{
	var cadurl = 'fdeudores_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

function VerJudicial(tipjud,deujud,idecli,idepro,idejud)
{
	var cadurl = 'fproceso_ficha.php?v_tipjud='+tipjud+'&v_deujud='+deujud+'&v_clijud='+idecli+'&v_idepro='+idepro+'&v_idejud='+idejud;
	window.location.href = cadurl;
	return true;
}

function AddJudicial(tipjud,deujud,idecli,idejud)
{
	var cadurl = 'fproceso_ficha.php?v_tipjud='+tipjud+'&v_deujud='+deujud+'&v_clijud='+idecli+'&v_idejud='+idejud;
	window.location.href = cadurl;
	return true;
}