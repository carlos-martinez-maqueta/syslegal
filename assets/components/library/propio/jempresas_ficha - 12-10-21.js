	
function VerCliente(codcli)
{
	var cadurl = 'fcontactos_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

function VerClientePJ(codcli)
{
	var cadurl = 'jclientes_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

function VerEmpresa(codcli,codemp)
{
	var cadurl = 'jempresas_ficha.php?v_codcli='+codcli+'&v_codemp='+codemp;
	window.location.href = cadurl;
	return true;
}

function AddEmpresa(codcli)
{
	var cadurl = 'jempresas_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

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
	/*
	if (document.getElementById("inputmask-ruc").value == "") { alert('Debe ingresar su RUC');                document.getElementById("inputmask-ruc").focus(); return false;}
	if (document.getElementById("nombres").value == "") { alert('Debe ingresar la empresa deudora');          document.getElementById("nombres").focus(); return false;}
	if (document.getElementById("gerente").value == "") { alert('Debe ingresar sus gerente');                 document.getElementById("gerente").focus(); return false;}
	if (document.getElementById("departamento").value == "00") { alert('Debe seleccionar su Región');         document.getElementById("departamento").focus(); return false;}
	if (document.getElementById("provincia").value == "00") { alert('Debe seleccionar su Provincia');         document.getElementById("provincia").focus(); return false;}
	if (document.getElementById("distrito").value == "00") { alert('Debe seleccionar su Distrito');           document.getElementById("distrito").focus(); return false;}
	if (document.getElementById("direccion").value == "") { alert('Debe ingresar su dirección');              document.getElementById("direccion").focus(); return false;}
	if (document.getElementById("inputmask-tel").value == "") { alert('Debe ingresar su teléfono fijo');      document.getElementById("inputmask-tel").focus(); return false;}
	if (document.getElementById("inputmask-importe1").value == "") { alert('Debe ingresar la Deuda');         document.getElementById("inputmask-importe1").focus(); return false;}
//if (document.getElementById("inputmask-porcentaje").value == "") { alert('Debe ingresar el porcentaje');  document.getElementById("inputmask-porcentaje").focus(); return false;}
//if (document.getElementById("inputmask-importe2").value == "") { alert('Debe ingresar el valor');         document.getElementById("inputmask-importe2").focus(); return false;}
//if (document.getElementById("inputmask-importe3").value == "") { alert('Debe ingresar el total');         document.getElementById("inputmask-importe3").focus(); return false;}
*/

	Grabarempresa();
}

function IsNumeric(input){
    var RE = /^-{0,1}\d*\.{0,1}\d+$/;
    return (RE.test(input));
}
// ----------------------------------------------------------------------------------------------------------------------
// ---------------------------------------------  proceso grabar empente ------------------------------------------------
// ----------------------------------------------------------------------------------------------------------------------

var req_actualizar = null;

function BuscarEmpresa(codcli)
{
	document.getElementById('btnBuscar').disabled = true;
	if (document.getElementById("inputmask-ruc").value == "") { alert('Debe ingresar su RUC');                document.getElementById("inputmask-ruc").focus(); return false;}
	var coddni = document.getElementById("inputmask-ruc").value;
	var cadurl = 'jempresas_ficha.php?v_codcli='+codcli+'&v_rucemp='+coddni;
	window.location.href = cadurl;
	return true;
}

function Grabarempresa()
{
	//document.getElementById('btnGrabar').disabled = true;
  var test      = document.getElementsByName('radio');
  var txttipcal = 0;
    
  if (test[0].checked==true) txttipcal = 1;
  if (test[1].checked==true) txttipcal = 2;
  
  var mda1      = document.getElementsByName('radiomda1');
  var txtcodmda = 0;
    
  if (mda1[0].checked==true) txtcodmda = 1;
  if (mda1[1].checked==true) txtcodmda = 2;

	if (document.getElementById("inputmask-ruc").value == "") { alert('Debe ingresar su DNI');                document.getElementById("inputmask-ruc").focus(); return false;}
	if (document.getElementById("nombres").value == "") { alert('Debe ingresar sus nombres');                 document.getElementById("nombres").focus(); return false;}
//	if (document.getElementById("gerente").value == "") { alert('Debe ingresar sus gerente');                 document.getElementById("gerente").focus(); return false;}
//	if (document.getElementById("departamento").value == "00") { alert('Debe seleccionar su Región');         document.getElementById("departamento").focus(); return false;}
//	if (document.getElementById("provincia").value == "00") { alert('Debe seleccionar su Provincia');         document.getElementById("provincia").focus(); return false;}
//	if (document.getElementById("distrito").value == "00") { alert('Debe seleccionar su Distrito');           document.getElementById("distrito").focus(); return false;}
//	if (document.getElementById("direccion").value == "") { alert('Debe ingresar su dirección');              document.getElementById("direccion").focus(); return false;}
//  if (document.getElementById("inputmask-tel").value == "") { alert('Debe ingresar su teléfono fijo');      document.getElementById("inputmask-tel").focus(); return false;}
//	if (document.getElementById("inputmask-importe1").value == "") { alert('Debe ingresar la Deuda');         document.getElementById("inputmask-importe1").focus(); return false;}
//	if (txttipcal==0) { alert('Debe elegir la forma de calculo');                                             return false;}
//	if (txtcodmda==0) { alert('Debe elegir la moneda');                                                       return false;}
//if (document.getElementById("inputmask-porcentaje").value == "") { alert('Debe ingresar el porcentaje');  document.getElementById("inputmask-porcentaje").focus(); return false;}
//if (document.getElementById("inputmask-importe2").value == "") { alert('Debe ingresar el valor');         document.getElementById("inputmask-importe2").focus(); return false;}
//if (document.getElementById("inputmask-importe3").value == "") { alert('Debe ingresar el total');         document.getElementById("inputmask-importe3").focus(); return false;}


	var txtcodemp = document.getElementById('txtcodemp').value;
	var txtcodcli = document.getElementById('txtcodcli').value;
	var txtrucemp = document.getElementById('inputmask-ruc').value;
	var txtnomemp = document.getElementById('nombres').value;
	var txtgenemp = document.getElementById('gerente').value;
	var txtdepemp = document.getElementById('departamento').value;
	var txtproemp = document.getElementById('provincia').value;
	var txtdisemp = document.getElementById('distrito').value;
	var txtdiremp = document.getElementById('direccion').value;
	var txttelemp = document.getElementById('inputmask-tel').value;
	var txtim1emp = document.getElementById('inputmask-importe1').value;
	var txtim2emp = document.getElementById('inputmask-porcentaje').value;
	var txtim3emp = document.getElementById('inputmask-importe2').value;
	var txtim4emp = document.getElementById('inputmask-importe3').value;
	var txtim5emp = document.getElementById('inputmask-importe4').value;


    req_actualizar = createRequest();
    php_actualizar = "jempresas_sql.php";
    param_actualizar =  "v_ideemp="+encodeURIComponent(txtcodemp)+
                       "&v_idecli="+encodeURIComponent(txtcodcli)+
                       "&v_rucemp="+encodeURIComponent(txtrucemp)+
                       "&v_nomemp="+encodeURIComponent(txtnomemp)+
                       "&v_genemp="+encodeURIComponent(txtgenemp)+
                       "&v_depemp="+encodeURIComponent(txtdepemp)+
                       "&v_proemp="+encodeURIComponent(txtproemp)+
                       "&v_disemp="+encodeURIComponent(txtdisemp)+
                       "&v_diremp="+encodeURIComponent(txtdiremp)+
                       "&v_telemp="+encodeURIComponent(txttelemp)+
                       "&v_im1emp="+encodeURIComponent(txtim1emp)+
                       "&v_im2emp="+encodeURIComponent(txtim2emp)+
                       "&v_im3emp="+encodeURIComponent(txtim3emp)+
                       "&v_im4emp="+encodeURIComponent(txtim4emp)+
                       "&v_im5emp="+encodeURIComponent(txtim5emp)+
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
			window.location.href='jempresas_ficha.php?v_codcli='+txtcodcli+'&v_codemp='+r;
		}
		else
			if (IsNumeric(r)==true)
			{
				alert('Datos grabados correctamente.');
				var txtcodcli = document.getElementById('txtcodcli').value;
				window.location.href='jempresas_ficha.php?v_codcli='+txtcodcli+'&v_codemp='+r;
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
    var impdeu = limpia(document.getElementById('inputmask-importe1').value);
    var taspor = limpia(document.getElementById('inputmask-porcentaje').value);
    var calpor = limpia(document.getElementById('inputmask-importe2').value);
    var impval = limpia(document.getElementById('inputmask-importe3').value);
    var imptot = limpia(document.getElementById('inputmask-importe4').value);
    
    if (test[0].checked==true) // Por Valor
    {
    	//alert('por valor');
    	document.getElementById('inputmask-porcentaje').value = "0.00";
    	document.getElementById('inputmask-importe2').value = "0.00";
    	var imptot = impdeu + impval;
    	document.getElementById('inputmask-importe4').value = imptot * 100;
    }
    if (test[1].checked==true) // Por Porcentaje
    {
    	//alert('por porcentaje');
    	var calpor = (impdeu * taspor/100);
    	var calpor = Math.round(calpor * 100) / 100;
    	var imptot = impdeu + calpor;
    	var calpor = calpor.toFixed(2); 
    	var imptot = imptot.toFixed(2); 
    	var impdeu = impdeu.toFixed(2); 
    	document.getElementById('inputmask-importe3').value = "0.00";
    	document.getElementById('inputmask-importe2').value = calpor;
//  	document.getElementById('inputmask-importe4').value = imptot*100;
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
function cancelar()
{
	var cadurl = 'jclientes.php';
	window.location.href = cadurl;
	return true;
}

function eliminar(tipo)
{
    var txtcodemp  = document.getElementById('txtcodemp').value;
    var txtflgbor  = document.getElementById('flgbor').value;
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar_sql.php";
    param_eliminar = "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_ideemp="+encodeURIComponent(txtcodemp)+
                      "&v_tabla=jempresas";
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