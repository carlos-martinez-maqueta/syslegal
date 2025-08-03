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
	
  var mda1      = document.getElementsByName('radiomda1');
  var txtcodmda = 0;
    
  if (mda1[0].checked==true) txtcodmda = 1;
  if (mda1[1].checked==true) txtcodmda = 2;
	
  if (tippro.options[tippro.selectedIndex].value==0) { alert('Seleccione el tipo de proceso');          document.getElementById("tippro").focus(); return false;}
	if (document.getElementById("asupro").value == "") { alert('Debe ingresar el asunto');                document.getElementById("asupro").focus(); return false;}
  if (document.getElementById("exppro").value == "") { alert('Debe ingresar el expediente');            document.getElementById("exppro").focus(); return false;}
  if (document.getElementById("anopro").value == "") { alert('Debe ingresar el año del expediente');    document.getElementById("anopro").focus(); return false;}
	if (document.getElementById("juzpro").value == "") { alert('Debe ingresar el juzgado');               document.getElementById("juzpro").focus(); return false;}
	if (document.getElementById("dispro").value == "") { alert('Debe ingresar el distrito judicial');     document.getElementById("dispro").focus(); return false;}
	if (document.getElementById("esppro").value == "") { alert('Debe ingresar el especialista');          document.getElementById("esppro").focus(); return false;}
  if (de1pro.options[de1pro.selectedIndex].value==0) { alert('Seleccione el primer demandante');        document.getElementById("de1pro").focus(); return false;}
  if (dempro.options[dempro.selectedIndex].value==0) { alert('Seleccione el tipo de proceso');          document.getElementById("dempro").focus(); return false;}
  if (txtcodmda==0)                                  { alert('Debe ingresar la moneda');                return false;}
//	if (document.getElementById("salpro").value == "") { alert('Debe ingresar la sala');                  document.getElementById("salpro").focus(); return false;}
//	if (document.getElementById("ex1pro").value == "") { alert('Debe ingresar el expediente');            document.getElementById("ex1pro").focus(); return false;}
//	if (document.getElementById("an1pro").value == "") { alert('Debe ingresar el año del expediente');    document.getElementById("an1pro").focus(); return false;}
//	if (document.getElementById("ex2pro").value == "") { alert('Debe ingresar el expendiente cautelar');  document.getElementById("ex2pro").focus(); return false;}
//	if (document.getElementById("an2pro").value == "") { alert('Debe ingresar el año');                   document.getElementById("an2pro").focus(); return false;}
	if (document.getElementById("inputmask-importe1").value == "") { alert('Debe ingresar el monto de pretensión');           document.getElementById("inputmask-importe1").focus(); return false;}
//	if (document.getElementById("respro").value == "") { alert('Debe ingresar el resultado del juzgado'); document.getElementById("respro").focus(); return false;}
  
	GrabarProceso();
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

function VerProceso(tipjud,deujud,clijud,idepro)
{
	var cadurl = 'jproceso_ficha.php?v_tipjud='+tipjud+'&v_deujud='+deujud+'&v_clijud='+clijud+'&v_idepro='+idepro;
	window.location.href = cadurl;
	return true;
}

function AddProceso(tipjud,deujud,clijud)
{
	var cadurl = 'jproceso_ficha.php?v_tipjud='+tipjud+'&v_deujud='+deujud+'&v_clijud='+clijud;
	window.location.href = cadurl;
	return true;
}

// ----------------------------------------------------------------------------------------------------------------------
// ---------------------------------------------  proceso grabar cliente ------------------------------------------------
// ----------------------------------------------------------------------------------------------------------------------

var req_actualizar = null;

function GrabarProceso()
{
	// document.getElementById('btnGrabar').disabled = true;

  var mda1      = document.getElementsByName('radiomda1');
  var txtcodmda = 0;
    
  if (mda1[0].checked==true) txtcodmda = 1;
  if (mda1[1].checked==true) txtcodmda = 2;

	var txttipjud = document.getElementById('tipjud').value;
	var txtdeujud = document.getElementById('deujud').value;
	var txtclijud = document.getElementById('clijud').value;
	var txtidejud = document.getElementById('idejud').value;
	var txtidepro = document.getElementById('idepro').value;
	var txttippro = document.getElementById('tippro').value;
	var txtasupro = document.getElementById('asupro').value;
	var txtexppro = document.getElementById('exppro').value;
	var txtanopro = document.getElementById('anopro').value;
	var txtjuzpro = document.getElementById('juzpro').value;
	var txtdispro = document.getElementById('dispro').value;
	var txtesppro = document.getElementById('esppro').value;
	var txtde1pro = document.getElementById('de1pro').value;
	var txtde2pro = document.getElementById('de2pro').value;
	var txtde3pro = document.getElementById('de3pro').value;
	var txtde4pro = document.getElementById('de4pro').value;
	var txtde5pro = document.getElementById('de5pro').value;
	//var txtdeupro = document.getElementById('deupro').value;
	var txtdeupro = '';
	var txtdempro = document.getElementById('dempro').value;
	var txtsalpro = document.getElementById('salpro').value;
	var txtex1pro = document.getElementById('ex1pro').value;
	var txtan1pro = document.getElementById('an1pro').value;
	var txtex2pro = document.getElementById('ex2pro').value;
	var txtan2pro = document.getElementById('an2pro').value;
	var txtmonpro = document.getElementById('inputmask-importe1').value;
	var txtrespro = document.getElementById('respro').value;

    req_actualizar = createRequest();
    php_actualizar = "jproceso_sql.php";
    param_actualizar =  "v_idepro="+encodeURIComponent(txtidepro)+
                       "&v_tipjud="+encodeURIComponent(txttipjud)+
                       "&v_deujud="+encodeURIComponent(txtdeujud)+
                       "&v_clijud="+encodeURIComponent(txtclijud)+
                       "&v_idejud="+encodeURIComponent(txtidejud)+
                       "&v_tippro="+encodeURIComponent(txttippro)+
                       "&v_asupro="+encodeURIComponent(txtasupro)+
                       "&v_exppro="+encodeURIComponent(txtexppro)+
                       "&v_anopro="+encodeURIComponent(txtanopro)+
                       "&v_juzpro="+encodeURIComponent(txtjuzpro)+
                       "&v_dispro="+encodeURIComponent(txtdispro)+
                       "&v_esppro="+encodeURIComponent(txtesppro)+
                       "&v_de1pro="+encodeURIComponent(txtde1pro)+
                       "&v_de2pro="+encodeURIComponent(txtde2pro)+
                       "&v_de3pro="+encodeURIComponent(txtde3pro)+
                       "&v_de4pro="+encodeURIComponent(txtde4pro)+
                       "&v_de5pro="+encodeURIComponent(txtde5pro)+
                       "&v_deupro="+encodeURIComponent(txtdeupro)+
                       "&v_dempro="+encodeURIComponent(txtdempro)+
                       "&v_salpro="+encodeURIComponent(txtsalpro)+
                       "&v_ex1pro="+encodeURIComponent(txtex1pro)+
                       "&v_an1pro="+encodeURIComponent(txtan1pro)+
                       "&v_ex2pro="+encodeURIComponent(txtex2pro)+
                       "&v_an2pro="+encodeURIComponent(txtan2pro)+
                       "&v_monpro="+encodeURIComponent(txtmonpro)+
                       "&v_respro="+encodeURIComponent(txtrespro)+
                       "&v_codmda="+encodeURIComponent(txtcodmda);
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
				var tipjud = document.getElementById('tipjud').value;
				var deujud = document.getElementById('deujud').value;
				var clijud = document.getElementById('clijud').value;
				var idejud = document.getElementById('idejud').value;
				var url='jproceso_ficha.php?v_tipjud='+tipjud+'&v_deujud='+deujud+'&v_clijud='+clijud+'&v_idejud='+idejud+'&v_idepro='+r
				// alert(url);
				window.location.href=url;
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
	var cadurl = 'jproceso.php';
	window.location.href = cadurl;
	return true;
}

function eliminar(tipo)
{
    var txtidepro  = document.getElementById('idepro').value;
    var txtflgbor  = document.getElementById('flgbor').value;
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar_sql.php";
    param_eliminar = "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_idepro="+encodeURIComponent(txtidepro)+
                      "&v_tabla=jproceso";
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

//Eliminar Seguimiento del Expediente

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
  //document.getElementById('motivo').options[0].selected="true";
  document.getElementById('motivo').value='';
  document.getElementById('detalle').value='';
  document.getElementById("autuno").options[0].selected="true";
  document.getElementById("archivoImage").value='';
  document.getElementById('botonSubidor').disabled = false;
	alert('Registro de Hecho creado correctamente');
	document.getElementById("cerrarmodal").click();
	window.location.reload();
};
});

}

function regHecho()
{
	  document.getElementById('botonSubidor').disabled = true;
    var txttippro  = document.getElementById('tipproces').value;
    var txtidepro  = document.getElementById('idepro').value;
    var txtfecpro  = document.getElementById('datepicker3').value;
    var txtmotpro  = document.getElementById('motivo').value;
    var txtdetpro  = document.getElementById('detalle').value;
    var txtautpro  = document.getElementById("autuno");
    var txtnompro  = document.getElementById("archivoImage").value;
    var txtcodreg  = document.getElementById("txtidereg").value;
    var txtopcion  = document.getElementById("txtcodopc").value;

	  if (document.getElementById("datepicker3").value == "") { alert('Debe ingresar fecha');   document.getElementById("datepicker3").focus(); document.getElementById('botonSubidor').disabled = false; return false;}
	  if (document.getElementById("motivo").value == "")      { alert('Debe ingresar motivo');  document.getElementById("motivo").focus(); document.getElementById('botonSubidor').disabled = false; return false;}
	  if (document.getElementById("detalle").value == "")     { alert('Debe ingresar detalle'); document.getElementById("detalle").focus(); document.getElementById('botonSubidor').disabled = false; return false;}
	  // if (document.getElementById("archivoImage").value == ""){ alert('Debe ingresar archivo'); document.getElementById("archivoImage").focus(); document.getElementById('botonSubidor').disabled = false; return false;}
	  if (txtautpro.options[txtautpro.selectedIndex].value==0) { alert('Seleccione el autor');  document.getElementById("autuno").focus(); document.getElementById('botonSubidor').disabled = false; return false;}
    var txtautpro  = document.getElementById("autuno").value;
    req_regHecho   = createRequest();
    php_regHecho   = "reghecho_sql.php";
    param_regHecho =  "v_tippro="+encodeURIComponent(txttippro)+
                     "&v_idepro="+encodeURIComponent(txtidepro)+
                     "&v_motpro="+encodeURIComponent(txtmotpro)+
                     "&v_detpro="+encodeURIComponent(txtdetpro)+
                     "&v_fecpro="+encodeURIComponent(txtfecpro)+
                     "&v_autpro="+encodeURIComponent(txtautpro)+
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
					  document.getElementById('motivo').value='';
					  document.getElementById('detalle').value='';
					  document.getElementById("autuno").options[0].selected="true";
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

//Para grabar seguimiento medida cautelar

function uploadAjax2(r){

var inputFileImage = document.getElementById("archivoImagec");
var rpta           = "";

var file = inputFileImage.files[0];
var data = new FormData();
data.append("archivo",file);
data.append("secuencia",r);
var url = "upload2.php";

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
  document.getElementById('datepicker5').value='';
  //document.getElementById('motivoc').options[0].selected="true";
  document.getElementById('motivoc').value='';
  document.getElementById('detallec').value='';
  document.getElementById("autunoc").options[0].selected="true";
  document.getElementById("archivoImagec").value='';
  document.getElementById('botonSubidor3').disabled = false;
	alert('Registro de Hecho creado correctamente');
	document.getElementById("cerrarmodal3").click();
	window.location.reload();
};
});

}

function regCautelar()
{
	  document.getElementById('botonSubidor3').disabled = true;
    var txttippro  = document.getElementById('tipproces').value;
    var txtidepro  = document.getElementById('idepro').value;
    var txtfecpro  = document.getElementById('datepicker5').value;
    var txtmotpro  = document.getElementById('motivoc').value;
    var txtdetpro  = document.getElementById('detallec').value;
    var txtautpro  = document.getElementById("autunoc");
    var txtnompro  = document.getElementById("archivoImagec").value;
    var txtcodreg  = document.getElementById("txtidereg").value;
    var txtopcion  = document.getElementById("txtcodopc").value;

	  if (document.getElementById("datepicker5").value == "") { alert('Debe ingresar fecha');   document.getElementById("datepicker5").focus(); document.getElementById('botonSubidor3').disabled = false; return false;}
	  if (document.getElementById("motivoc").value == "")      { alert('Debe ingresar motivo');  document.getElementById("motivoc").focus(); document.getElementById('botonSubidor3').disabled = false; return false;}
	  if (document.getElementById("detallec").value == "")     { alert('Debe ingresar detalle'); document.getElementById("detallec").focus(); document.getElementById('botonSubidor3').disabled = false; return false;}
	  // if (document.getElementById("archivoImagec").value == ""){ alert('Debe ingresar archivo'); document.getElementById("archivoImagec").focus(); document.getElementById('botonSubidor3').disabled = false; return false;}
	  if (txtautpro.options[txtautpro.selectedIndex].value==0) { alert('Seleccione el autor');  document.getElementById("autunoc").focus(); document.getElementById('botonSubidor3').disabled = false; return false;}
    var txtautpro  = document.getElementById("autunoc").value;
    req_regCautelar   = createRequest();
    php_regCautelar   = "regcautelar_sql.php";
    param_regCautelar =  "v_tippro="+encodeURIComponent(txttippro)+
                     "&v_idepro="+encodeURIComponent(txtidepro)+
                     "&v_motpro="+encodeURIComponent(txtmotpro)+
                     "&v_detpro="+encodeURIComponent(txtdetpro)+
                     "&v_fecpro="+encodeURIComponent(txtfecpro)+
                     "&v_autpro="+encodeURIComponent(txtautpro)+
                     "&v_codopc="+encodeURIComponent(txtopcion)+
                     "&v_codreg="+encodeURIComponent(txtcodreg)+                     
                     "&v_nompro="+encodeURIComponent(txtnompro);
    // alert(param_regCautelar);
    sendRequestPost(php_regCautelar,param_regCautelar,"req_regCautelar");
}

function handle_req_regCautelar()
{
	var cr = completeRequest(req_regCautelar);

	if(cr == "complete")
	{	var r = req_regCautelar.responseText;
		req_regCautelar = null;
    php_regCautelar = null;
    param_regCautelar = null;

		if(r.length == 0)
		{
			alert(r);
			window.location.reload();
		}
		else
			if (IsNumeric(r)==true)
			{
				if (document.getElementById("archivoImagec").value != "")
    			  uploadAjax2(r);
    	  else
    	  {
    	  	  alert('Registro de Seguimiento Cautelar grabado correctamente.');
					  document.getElementById('datepicker5').value='';
					  document.getElementById('motivoc').value='';
					  document.getElementById('detallec').value='';
					  document.getElementById("autunoc").options[0].selected="true";
					  document.getElementById("archivoImagec").value='';
					  document.getElementById('botonSubidor3').disabled = false;
    	  	  window.location.reload();
    	  }
			}
			else
			{
				alert(r);
				document.getElementById('botonSubidor3').disabled = false;
			}
    }
    else if( cr == "error")
    {   
		  req_regCautelar = createRequest();
      sendRequestPost(php_regCautelar,param_regCautelar,"req_regCautelar");
    }
}

//Para grabar hechos relevantes

function IsNumeric(input){
    var RE = /^-{0,1}\d*\.{0,1}\d+$/;
    return (RE.test(input));
}

function regGestion()
{
	  document.getElementById('botonSubidor2').disabled = true;
    var txttippro  = document.getElementById('tipproces').value;
    var txtidepro  = document.getElementById('idepro').value;
    var txtfecpro  = document.getElementById('datepicker4').value;
    var txtgesres  = document.getElementById('gesres').value;
    var txtgesfut  = document.getElementById('gesfut').value;
    var txtautpro  = document.getElementById("autdos");
    var txtcodreg  = document.getElementById("txtidereg").value;
    var txtopcion  = document.getElementById("txtcodopc").value;

	  if (document.getElementById("datepicker4").value == "") { alert('Debe ingresar fecha');   document.getElementById("datepicker4").focus(); document.getElementById('botonSubidor2').disabled = false; return false;}
	  if (document.getElementById("gesres").value == "")      { alert('Debe ingresar texto de gestion realizada');  document.getElementById("gesres").focus(); document.getElementById('botonSubidor2').disabled = false; return false;}
	  if (document.getElementById("gesfut").value == "")      { alert('Debe ingresar texto de gestion futura'); document.getElementById("gesfut").focus(); document.getElementById('botonSubidor2').disabled = false; return false;}
	  if (txtautpro.options[txtautpro.selectedIndex].value==0){ alert('Seleccione el autor');  document.getElementById("autdos").focus(); document.getElementById('botonSubidor2').disabled = false; return false;}
    var txtautpro  = document.getElementById("autdos").value;
    req_regGestion   = createRequest();
    php_regGestion   = "reggestion_sql.php";
    param_regGestion =  "v_tippro="+encodeURIComponent(txttippro)+
                     "&v_idepro="+encodeURIComponent(txtidepro)+
                     "&v_gesres="+encodeURIComponent(txtgesres)+
                     "&v_fecpro="+encodeURIComponent(txtfecpro)+
                     "&v_gesfut="+encodeURIComponent(txtgesfut)+
                     "&v_codopc="+encodeURIComponent(txtopcion)+
                     "&v_codreg="+encodeURIComponent(txtcodreg)+
                     "&v_autpro="+encodeURIComponent(txtautpro);
    // alert(param_regGestion);
    sendRequestPost(php_regGestion,param_regGestion,"req_regGestion");
}

function handle_req_regGestion()
{
	var cr = completeRequest(req_regGestion);

	if(cr == "complete")
	{	var r = req_regGestion.responseText;
		req_regGestion = null;
    php_regGestion = null;
    param_regGestion = null;

		if(r.length == 0)
		{
			alert(r);
			window.location.reload();
		}
		else
			if (IsNumeric(r)==true)
			{
		    document.getElementById('datepicker4').value='';
		    document.getElementById('gesres').value='';
		    document.getElementById('gesfut').value='';
		    document.getElementById("autdos").options[0].selected="true";
		    document.getElementById('botonSubidor2').disabled = false;
			  alert('Registro de Gestion grabado correctamente.');
			  window.location.reload();
			}
			else
			{
				document.getElementById('botonSubidor2').disabled = false;
				alert(r);
			}
    }
    else if( cr == "error")
    {   
		  req_regGestion = createRequest();
      sendRequestPost(php_regGestion,param_regGestion,"req_regGestion");
    }
}


//Agregados

function VerRegistro(x,y)
{ 
	document.getElementById('txtcodopc').value=x;
	document.getElementById('txtidereg').value=y;
	regLeer(x,y);
}

function VerRegistroSeg(tipcli,idepro)
{
	var cadurl = 'buscadorlp_ficha.php?v_tipcli='+tipcli+'&v_idepro='+idepro;
	window.location.href = cadurl;
	return true;
}

function regLeer(x,y)
{
    req_regLeer   = createRequest();
    php_regLeer   = "regLeer_sql.php";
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
			if (x1=='1')
			{
				 document.getElementById("motivo").value=a;
				 document.getElementById("detalle").value=b;
				 document.getElementById("autuno").value=c;
				 document.getElementById("datepicker3").value=d;
			   document.getElementById("frm-login").click();
			}
			if (x1=='4')
			{
				 document.getElementById("motivoc").value=a;
				 document.getElementById("detallec").value=b;
				 document.getElementById("autunoc").value=c;
				 document.getElementById("datepicker5").value=d;
			   document.getElementById("frm-cautelar").click();
			}
			if (x1=='2')
			{
				 document.getElementById("gesres").value=a;
				 document.getElementById("gesfut").value=b;
				 document.getElementById("autdos").value=c;
				 document.getElementById("datepicker4").value=d;
			   document.getElementById("frm-gestion").click();
			}
			if (x1=='5')
			{
				 document.getElementById("motivo").value=a;
				 document.getElementById("detalle").value=b;
				 document.getElementById("autuno").value=c;
				 document.getElementById("datepicker3").value=d;
			   document.getElementById("frm-login").click();
			}
			//window.location.reload();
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
	if (document.getElementById('txtcodopc').value!=1)
	{
  document.getElementById('datepicker3').value='';
  document.getElementById('datepicker4').value='';
  document.getElementById('datepicker5').value='';
  document.getElementById('motivo').value='';
  document.getElementById('detalle').value='';
  document.getElementById("autuno").options[0].selected="true";
  document.getElementById('motivoc').value='';
  document.getElementById('detallec').value='';
  document.getElementById("autunoc").options[0].selected="true";
  document.getElementById('gesres').value='';
  document.getElementById('gesfut').value='';
  document.getElementById('autdos').value='';
	}
}

function inicializa()
{
	document.getElementById('txtcodopc').value='';
	document.getElementById('txtidereg').value='';
}

