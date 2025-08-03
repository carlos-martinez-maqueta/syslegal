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
  var test      = document.getElementsByName('radio');
  var txttipcal = 0;
    
  if (test[0].checked==true) txttipcal = 1;
  if (test[1].checked==true) txttipcal = 2;

  var mda1      = document.getElementsByName('radiomda1');
  var txtcodmda = 0;
    
  if (mda1[0].checked==true) txtcodmda = 1;
  if (mda1[1].checked==true) txtcodmda = 2;
/*	
	if (document.getElementById("inputmask-dni").value == "") { alert('Debe ingresar su DNI');                document.getElementById("inputmask-dni").focus(); return false;}
	if (document.getElementById("nombres").value == "") { alert('Debe ingresar sus nombres');                 document.getElementById("nombres").focus(); return false;}
	if (document.getElementById("apellidos").value == "") { alert('Debe ingresar sus apellidos');             document.getElementById("apellidos").focus(); return false;}
	if (document.getElementById("departamento").value == "00") { alert('Debe seleccionar su Región');         document.getElementById("departamento").focus(); return false;}
	if (document.getElementById("provincia").value == "00") { alert('Debe seleccionar su Provincia');         document.getElementById("provincia").focus(); return false;}
	if (document.getElementById("distrito").value == "00") { alert('Debe seleccionar su Distrito');           document.getElementById("distrito").focus(); return false;}
	if (document.getElementById("direccion").value == "") { alert('Debe ingresar su dirección');              document.getElementById("direccion").focus(); return false;}
	if (document.getElementById("trabajo").value == "") { alert('Debe ingresar su dirección de trabajo');     document.getElementById("trabajo").focus(); return false;}
	if (document.getElementById("inputmask-tel").value == "") { alert('Debe ingresar su teléfono fijo');      document.getElementById("inputmask-tel").focus(); return false;}
	if (document.getElementById("inputmask-mov").value == "") { alert('Debe ingresar su teléfono móvil');     document.getElementById("inputmask-mov").focus(); return false;}
	if (document.getElementById("email").value == "") { alert('Debe ingresar su email');                      document.getElementById("email").focus(); return false;}
	if (document.getElementById("inputmask-importe1").value == "") { alert('Debe ingresar la deuda');         document.getElementById("inputmask-importe1").focus(); return false;}
	if (txttipcal==0) { alert('Debe elegir la forma de calculo');                                             return false;}
	if (txtcodmda==0) { alert('Debe elegir la moneda');                                                       return false;}
//if (document.getElementById("inputmask-porcentaje").value == "") { alert('Debe ingresar el porcentaje');  document.getElementById("inputmask-porcentaje").focus(); return false;}
//if (document.getElementById("inputmask-importe2").value == "") { alert('Debe ingresar el valor');         document.getElementById("inputmask-importe2").focus(); return false;}
//if (document.getElementById("inputmask-importe3").value == "") { alert('Debe ingresar el total');         document.getElementById("inputmask-importe3").focus(); return false;}
*/
  if (document.getElementById("email").value != "")
	ValidaEmail();
	GrabarDeudor();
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
// ---------------------------------------------  proceso grabar deuente ------------------------------------------------
// ----------------------------------------------------------------------------------------------------------------------

var req_actualizar = null;

function BuscarDeudor(codcli)
{
	document.getElementById('btnBuscar').disabled = true;
	if (document.getElementById("inputmask-dni").value == "") { alert('Debe ingresar su DNI');                document.getElementById("inputmask-dni").focus(); return false;}
	var coddni = document.getElementById("inputmask-dni").value;
	var cadurl = 'jdeudores_ficha.php?v_codcli='+codcli+'&v_dnideu='+coddni;
	window.location.href = cadurl;
	return true;
}

function GrabarDeudor()
{
	// document.getElementById('btnGrabar').disabled = true;

  var test      = document.getElementsByName('radio');
  var txttipcal = 0;
    
  if (test[0].checked==true) txttipcal = 1;
  if (test[1].checked==true) txttipcal = 2;

  var mda1      = document.getElementsByName('radiomda1');
  var txtcodmda = 0;
    
  if (mda1[0].checked==true) txtcodmda = 1;
  if (mda1[1].checked==true) txtcodmda = 2;


	if (document.getElementById("inputmask-dni").value == "") { alert('Debe ingresar su DNI');                document.getElementById("inputmask-dni").focus(); return false;}
	if (document.getElementById("nombres").value == "") { alert('Debe ingresar sus nombres');                 document.getElementById("nombres").focus(); return false;}
	if (document.getElementById("apellidos").value == "") { alert('Debe ingresar sus apellidos');             document.getElementById("apellidos").focus(); return false;}
//	if (document.getElementById("departamento").value == "00") { alert('Debe seleccionar su Región');         document.getElementById("departamento").focus(); return false;}
//	if (document.getElementById("provincia").value == "00") { alert('Debe seleccionar su Provincia');         document.getElementById("provincia").focus(); return false;}
//	if (document.getElementById("distrito").value == "00") { alert('Debe seleccionar su Distrito');           document.getElementById("distrito").focus(); return false;}
	if (document.getElementById("direccion").value == "") { alert('Debe ingresar su dirección');              document.getElementById("direccion").focus(); return false;}
//	if (document.getElementById("trabajo").value == "") { alert('Debe ingresar su dirección de trabajo');     document.getElementById("trabajo").focus(); return false;}
//	if (document.getElementById("inputmask-tel").value == "") { alert('Debe ingresar su teléfono fijo');      document.getElementById("inputmask-tel").focus(); return false;}
//	if (document.getElementById("inputmask-mov").value == "") { alert('Debe ingresar su teléfono móvil');     document.getElementById("inputmask-mov").focus(); return false;}
//	if (document.getElementById("email").value == "") { alert('Debe ingresar su email');                      document.getElementById("email").focus(); return false;}
	if (document.getElementById("inputmask-importe1").value == "") { alert('Debe ingresar la deuda');         document.getElementById("inputmask-importe1").focus(); return false;}
//	if (txttipcal==0) { alert('Debe elegir la forma de calculo');                                             return false;}
	if (txtcodmda==0) { alert('Debe elegir la moneda');                                                       return false;}
//if (document.getElementById("inputmask-porcentaje").value == "") { alert('Debe ingresar el porcentaje');  document.getElementById("inputmask-porcentaje").focus(); return false;}
//if (document.getElementById("inputmask-importe2").value == "") { alert('Debe ingresar el valor');         document.getElementById("inputmask-importe2").focus(); return false;}
//if (document.getElementById("inputmask-importe3").value == "") { alert('Debe ingresar el total');         document.getElementById("inputmask-importe3").focus(); return false;}


	var txtcoddeu = document.getElementById('txtcoddeu').value;
	var txtcodcli = document.getElementById('txtcodcli').value;
	var txtdnideu = document.getElementById('inputmask-dni').value;
	var txtnomdeu = document.getElementById('nombres').value;
	var txtapedeu = document.getElementById('apellidos').value;
	var txtdepdeu = document.getElementById('departamento').value;
	var txtprodeu = document.getElementById('provincia').value;
	var txtdisdeu = document.getElementById('distrito').value;
	var txtdirdeu = document.getElementById('direccion').value;
	var txttradeu = document.getElementById('trabajo').value;
	var txtteldeu = document.getElementById('inputmask-tel').value;
	var txtmovdeu = document.getElementById('inputmask-mov').value;
	var txtmaideu = document.getElementById('email').value;
	var txtim1deu = document.getElementById('inputmask-importe1').value;
	var txtim2deu = document.getElementById('inputmask-porcentaje').value;
	var txtim3deu = document.getElementById('inputmask-importe2').value;
	var txtim4deu = document.getElementById('inputmask-importe3').value;
	var txtim5deu = document.getElementById('inputmask-importe4').value;


    req_actualizar = createRequest();
    php_actualizar = "jdeudores_sql.php";
    param_actualizar =  "v_idedeu="+encodeURIComponent(txtcoddeu)+
                       "&v_idecli="+encodeURIComponent(txtcodcli)+
                       "&v_dnideu="+encodeURIComponent(txtdnideu)+
                       "&v_nomdeu="+encodeURIComponent(txtnomdeu)+
                       "&v_apedeu="+encodeURIComponent(txtapedeu)+
                       "&v_depdeu="+encodeURIComponent(txtdepdeu)+
                       "&v_prodeu="+encodeURIComponent(txtprodeu)+
                       "&v_disdeu="+encodeURIComponent(txtdisdeu)+
                       "&v_dirdeu="+encodeURIComponent(txtdirdeu)+
                       "&v_tradeu="+encodeURIComponent(txttradeu)+
                       "&v_teldeu="+encodeURIComponent(txtteldeu)+
                       "&v_movdeu="+encodeURIComponent(txtmovdeu)+
                       "&v_maideu="+encodeURIComponent(txtmaideu)+
                       "&v_im1deu="+encodeURIComponent(txtim1deu)+
                       "&v_im2deu="+encodeURIComponent(txtim2deu)+
                       "&v_im3deu="+encodeURIComponent(txtim3deu)+
                       "&v_im4deu="+encodeURIComponent(txtim4deu)+
                       "&v_im5deu="+encodeURIComponent(txtim5deu)+
                       "&v_codmda="+encodeURIComponent(txtcodmda)+
                       "&v_tipcal="+encodeURIComponent(txttipcal);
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
			var txtcodcli = document.getElementById('txtcodcli').value;
			window.location.href='jdeudores_ficha.php?v_codcli='+txtcodcli+'&v_coddeu='+r;
		}
		else
			if (IsNumeric(r)==true)
			{
				alert('Datos grabados correctamente.');
				var txtcodcli = document.getElementById('txtcodcli').value;
				window.location.href='jdeudores_ficha.php?v_codcli='+txtcodcli+'&v_coddeu='+r;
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

function recalcula()
{
    var test   = document.getElementsByName('radio');
    var calpor = 0;
    var imptot = 0;
    
    if (test[0].checked==true) // Por Valor
    {
    	//alert('por valor');
    	document.getElementById('inputmask-porcentaje').value = "0.00";
    	document.getElementById('inputmask-importe2').value = "0.00";
      var impval = limpia(document.getElementById('inputmask-importe3').value);
    	var imptot = impdeu + impval;
    	document.getElementById('inputmask-importe4').value = imptot * 100;
    }
    if (test[1].checked==true) // Por Porcentaje
    {
    	//alert('por porcentaje');
	    var impdeu = limpia(document.getElementById('inputmask-importe1').value);
	    var taspor = limpia(document.getElementById('inputmask-porcentaje').value);
    	var calpor = (impdeu * taspor/100);
    	var calpor = Math.round(calpor * 100) / 100;
    	var imptot = impdeu + calpor;
    	var calpor = calpor.toFixed(2); 
    	var imptot = imptot.toFixed(2); 
    	var impdeu = impdeu.toFixed(2); 
    	document.getElementById('inputmask-importe3').value = "0.00";
    	document.getElementById('inputmask-importe2').value = calpor;
    	document.getElementById('inputmask-importe4').value = imptot;
    }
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

function VerCliente(codcli)
{
	var cadurl = 'jcontactos_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

function VerClientePJ(codcli)
{
	var cadurl = 'jclientes_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

function VerDeudor(codcli,coddeu)
{
	var cadurl = 'jdeudores_ficha.php?v_codcli='+codcli+'&v_coddeu='+coddeu;
	window.location.href = cadurl;
	return true;
}

function AddDeudor(codcli)
{
	var cadurl = 'jdeudores_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}
function cancelar()
{
	var cadurl = 'jclientes.php';
	window.location.href = cadurl;
	return true;
}

function eliminar(tipo)
{
    var txtcoddeu = document.getElementById('txtcoddeu').value;
    var txtflgbor  = document.getElementById('flgbor').value;
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar_sql.php";
    param_eliminar = "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_idedeu="+encodeURIComponent(txtcoddeu)+
                      "&v_tabla=jdeudores";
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