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
	
  var mda2      = document.getElementsByName('radiomda2');
  var txtcodmd2 = 0;
    
  if (mda2[0].checked==true) txtcodmd2 = 1;
  if (mda2[1].checked==true) txtcodmd2 = 2;
  
  var estcon  = document.getElementById("estcon");
	if (estcon.options[estcon.selectedIndex].value==0) { alert('Seleccione si tiene conciliacion');           document.getElementById("estcon").focus(); return false;}
  if (estcon.options[estcon.selectedIndex].value==1)
  {
	if (document.getElementById("inputmask-impdeu").value == "") { alert('Debe ingresar la deuda');           document.getElementById("inputmask-impdeu").focus(); return false;}
  if (txtcodmd1==0) { alert('Debe elegir la moneda');                                                       return false;}
	}
/*	
	if (centro.options[centro.selectedIndex].value==0) { alert('Seleccione el centro de conciliación');       document.getElementById("centro").focus(); return false;}
	if (document.getElementById("datepicker1").value == "") { alert('Debe ingresar fecha de conciliacion 1'); document.getElementById("datepicker1").focus(); return false;}
	if (document.getElementById("datepicker2").value == "") { alert('Debe ingresar fecha de conciliacion 2'); document.getElementById("datepicker2").focus(); return false;}
	if (document.getElementById("inputmask-impdeu").value == "") { alert('Debe ingresar la deuda');           document.getElementById("inputmask-impdeu").focus(); return false;}
	if (document.getElementById("txtrescon").value == "") { alert('Debe ingresar resultado conciliacion');    document.getElementById("txtrescon").focus(); return false;}
	if (document.getElementById("inputmask-imptot").value == "") { alert('Debe ingresar el total');           document.getElementById("inputmask-imptot").focus(); return false;}
  if (document.getElementById("inputmask-cuo").value == "") { alert('Debe ingresar la cantidad de cuotas'); document.getElementById("inputmask-cuo").focus(); return false;}
  if (txtcodmd1==0) { alert('Debe elegir la moneda');                                                       return false;}
  if (txtcodmd2==0) { alert('Debe elegir la moneda');                                                       return false;}
	var cuo = limpia(document.getElementById("inputmask-cuo").value);
  if (cuo>5) { alert('La cantidad de cuotas solo puede ser hasta 5'); document.getElementById("inputmask-cuo").focus(); return false;}

  for (i = 1; i <= cuo; i++) 
  {
		if (document.getElementById("fechacuota"+i).value=="")
    { 
     	 alert('Debe ingresar la fecha');
     	 document.getElementById("fechacuota"+i).focus(); 
     	 return false;
    }
    if (document.getElementById("inputmask-importe"+i).value=="")
    { 
     	 alert('Debe ingresar el importe');
     	 document.getElementById("inputmask-importe"+i).focus(); 
     	 return false;
    }
  }
  
  var totdig = 0;
  var imptot = limpia(document.getElementById("inputmask-imptot").value);
  for (i = 1; i <= cuo; i++) 
    	totdig = totdig + limpia(document.getElementById("inputmask-importe"+i).value);
  if (imptot!=totdig)
  {
  	alert('La sumatoria de las importes de las cuotas no coincide con el importe total. Revise!!!');
  	return false;
  }
*/  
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
	var cadurl = 'jconciliar_ficha.php?v_itmdeu='+itmdeu+'&v_idedeu='+idedeu+'&v_idecli='+idecli+'&v_idecon='+idecon;
	window.location.href = cadurl;
	return true;
}

function AddConcilia(itmdeu,idedeu,idecli)
{
	var cadurl = 'jconciliar_ficha.php?v_itmdeu='+itmdeu+'&v_idedeu='+idedeu+'&v_idecli='+idecli;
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
	
  var mda2      = document.getElementsByName('radiomda2');
  var txtcodmd2 = 0;
    
  if (mda2[0].checked==true) txtcodmd2 = 1;
  if (mda2[1].checked==true) txtcodmd2 = 2;
  
  var txtestcon = document.getElementById('estcon').value;
	var txtidecon = document.getElementById('txtidecon').value;
	var txtitmdeu = document.getElementById('txtitmdeu').value;
	var txtidedeu = document.getElementById('txtidedeu').value;
	var txtidecli = document.getElementById('txtidecli').value;
	var txtinicon = document.getElementById('datepicker1').value;
	var txtcencon = document.getElementById('centro').value;
	var txtfincon = document.getElementById('datepicker2').value;
	var txtdeucon = document.getElementById('inputmask-impdeu').value;
	var txtrescon = document.getElementById('txtrescon').value;
	var txttotcon = document.getElementById('inputmask-imptot').value;
	var txtcuocon = document.getElementById('inputmask-cuo').value;
	var txtf01con = document.getElementById('fechacuota1').value;
	var txti01con = document.getElementById('inputmask-importe1').value;
	var txtf02con = document.getElementById('fechacuota2').value;
	var txti02con = document.getElementById('inputmask-importe2').value;
	var txtf03con = document.getElementById('fechacuota3').value;
	var txti03con = document.getElementById('inputmask-importe3').value;
	var txtf04con = document.getElementById('fechacuota4').value;
	var txti04con = document.getElementById('inputmask-importe4').value;
	var txtf05con = document.getElementById('fechacuota5').value;
	var txti05con = document.getElementById('inputmask-importe5').value;

    req_actualizar = createRequest();
    php_actualizar = "jconciliar_sql.php";
    param_actualizar =  "v_idecon="+encodeURIComponent(txtidecon)+
                       "&v_itmdeu="+encodeURIComponent(txtitmdeu)+
                       "&v_idedeu="+encodeURIComponent(txtidedeu)+
                       "&v_idecli="+encodeURIComponent(txtidecli)+
                       "&v_inicon="+encodeURIComponent(txtinicon)+
                       "&v_fincon="+encodeURIComponent(txtfincon)+
                       "&v_deucon="+encodeURIComponent(txtdeucon)+
                       "&v_rescon="+encodeURIComponent(txtrescon)+
                       "&v_cencon="+encodeURIComponent(txtcencon)+
                       "&v_totcon="+encodeURIComponent(txttotcon)+
                       "&v_cuocon="+encodeURIComponent(txtcuocon)+
                       "&v_f01con="+encodeURIComponent(txtf01con)+
                       "&v_i01con="+encodeURIComponent(txti01con)+
                       "&v_f02con="+encodeURIComponent(txtf02con)+
                       "&v_i02con="+encodeURIComponent(txti02con)+
                       "&v_f03con="+encodeURIComponent(txtf03con)+
                       "&v_i03con="+encodeURIComponent(txti03con)+
                       "&v_f04con="+encodeURIComponent(txtf04con)+
                       "&v_i04con="+encodeURIComponent(txti04con)+
                       "&v_f05con="+encodeURIComponent(txtf05con)+
                       "&v_i05con="+encodeURIComponent(txti05con)+
                       "&v_codmd1="+encodeURIComponent(txtcodmd1)+
                       "&v_codmd2="+encodeURIComponent(txtcodmd2)+
                       "&v_estcon="+encodeURIComponent(txtestcon);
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
				var txtitmdeu = document.getElementById('txtitmdeu').value;
				var txtidedeu = document.getElementById('txtidedeu').value;
				var txtidecli = document.getElementById('txtidecli').value;
				var url='jconciliar_ficha.php?v_itmdeu='+txtitmdeu+'&v_idedeu='+txtidedeu+'&v_idecli='+txtidecli+'&v_idecon='+r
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
	var cadurl = 'jconciliar.php';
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
                      "&v_tabla=jconciliacion";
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
    var txttipcon  = document.getElementById('tipcon').value;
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
    param_regHecho =  "v_tipcon="+encodeURIComponent(txttipcon)+
                     "&v_idecon="+encodeURIComponent(txtidecon)+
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


//Ver Registro

function VerRegistro(x,y)
{ 
	document.getElementById('txtcodopc').value=x;
	document.getElementById('txtidereg').value=y;
	regLeer(x,y);
}

function regLeer(x,y)
{
    req_regLeer   = createRequest();
    php_regLeer   = "regLeerAsistencia_sql.php";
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

			if (x1=='1')
			{
				 document.getElementById("asistencia").value=a;	
				 document.getElementById("datepicker3").value=b;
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
				document.getElementById('datepicker3').value='';
				document.getElementById('asistencia').value='';
		
//	}
}

function inicializa()
{
	document.getElementById('txtcodopc').value='';
	document.getElementById('txtidereg').value='';
}


//Eliminar Registro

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
