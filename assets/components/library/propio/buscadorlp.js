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

function buscar()
{
	var numtip = document.getElementById("numtip").value;
	var cadena = "";
  for (i = 1; i <= numtip; i++) 
  {
    	if (document.getElementById("elem_"+i+"-selection").style.display=="list-item")
    	{
    		if (cadena=="")
    		    cadena=""+i;
    		else
    			  cadena=cadena+"|"+i;
    	}
  }
	var nomemp = document.getElementById("nomemp").value;
	var numdni = document.getElementById("numdni").value;
	var numruc = document.getElementById("numruc").value;
	var fecini = document.getElementById("datepicker1").value;
	var fecfin = document.getElementById("datepicker2").value;
	var mtomin = document.getElementById("mtomin").value;
	var mtomax = document.getElementById("mtomax").value;
	var numexp = document.getElementById("numexp").value;
	var numano = document.getElementById("numano").value;
	var moneda = document.getElementById("moneda").value;
  var tippro = cadena;	
  //alert(cadena);
	window.location='buscadorlp.php?v_nomemp='+nomemp+'&v_numdni='+numdni+'&v_numruc='+numruc+'&v_fecini='+fecini+'&v_fecfin='+fecfin+'&v_mtomin='+mtomin+'&v_mtomax='+mtomax+'&v_numexp='+numexp+'&v_numano='+numano+'&v_tippro='+tippro+'&v_moneda='+moneda;
}

function buscar_nomemp()
{
	var numtip = document.getElementById("numtip").value;
	var cadena = "";
  for (i = 1; i <= numtip; i++) 
  {
    	if (document.getElementById("elem_"+i+"-selection").style.display=="list-item")
    	{
    		if (cadena=="")
    		    cadena=""+i;
    		else
    			  cadena=cadena+"|"+i;
    	}
  }
	var nomemp = document.getElementById("nomemp").value;	
  //alert(cadena);
	window.location='buscadorlp_nomemp.php?v_nomemp='+nomemp;
}

function buscar_dni()
{
	var numtip = document.getElementById("numtip").value;
	var cadena = "";
  for (i = 1; i <= numtip; i++) 
  {
    	if (document.getElementById("elem_"+i+"-selection").style.display=="list-item")
    	{
    		if (cadena=="")
    		    cadena=""+i;
    		else
    			  cadena=cadena+"|"+i;
    	}
  }
	var numdni = document.getElementById("numdni").value;
  //alert(cadena);
	window.location='buscadorlp_dni.php?&v_numdni='+numdni;
}

function buscar_ruc()
{
	var numtip = document.getElementById("numtip").value;
	var cadena = "";
  for (i = 1; i <= numtip; i++) 
  {
    	if (document.getElementById("elem_"+i+"-selection").style.display=="list-item")
    	{
    		if (cadena=="")
    		    cadena=""+i;
    		else
    			  cadena=cadena+"|"+i;
    	}
  }
	var numruc = document.getElementById("numruc").value;
  //alert(cadena);
	window.location='buscadorlp_ruc.php?&v_numruc='+numruc;
}

function buscar_exp()
{
	var numtip = document.getElementById("numtip").value;
	var cadena = "";
  for (i = 1; i <= numtip; i++) 
  {
    	if (document.getElementById("elem_"+i+"-selection").style.display=="list-item")
    	{
    		if (cadena=="")
    		    cadena=""+i;
    		else
    			  cadena=cadena+"|"+i;
    	}
  }
	var numexp = document.getElementById("numexp").value;
	var numano = document.getElementById("numano").value;
  //alert(cadena);
	window.location='buscadorlp_exp.php?&v_numexp='+numexp+'&v_numano='+numano;
}

function buscar_tippro()
{
	var numtip = document.getElementById("numtip").value;
	var cadena = "";
  for (i = 1; i <= numtip; i++) 
  {
    	if (document.getElementById("elem_"+i+"-selection").style.display=="list-item")
    	{
    		if (cadena=="")
    		    cadena=""+i;
    		else
    			  cadena=cadena+"|"+i;
    	}
  }
  var tippro = cadena;	
  //alert(cadena);
	window.location='buscadorlp_tippro.php?&v_tippro='+tippro;
}
function VerRegistro(tipcli,idepro)
{
	var cadurl = 'buscadorlp_ficha.php?v_tipcli='+tipcli+'&v_idepro='+idepro;
	window.location.href = cadurl;
	return true;
}

function VerReporte(tipcli,idepro)
{
	alert('Opción aún no implementada');
	return false;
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
	alert('Registro de Hecho creado correctamente');
	document.getElementById("cerrarmodal").click();
};
});

}

function regHecho()
{
    var txttippro  = document.getElementById('tippro').value;
    var txtidepro  = document.getElementById('idepro').value;
    var txtfecpro  = document.getElementById('datepicker3').value;
    var txtmotpro  = document.getElementById('motivo').value;
    var txtdetpro  = document.getElementById('detalle').value;
    var txtautpro  = document.getElementById('autor').value;
    var txtnompro  = document.getElementById("archivoImage").value;

	  if (document.getElementById("datepicker3").value == "") { alert('Debe ingresar fecha');   document.getElementById("datepicker3").focus(); return false;}
	  if (document.getElementById("motivo").value == "")      { alert('Debe ingresar motivo');  document.getElementById("motivo").focus(); return false;}
	  if (document.getElementById("detalle").value == "")     { alert('Debe ingresar detalle'); document.getElementById("detalle").focus(); return false;}
	  if (document.getElementById("archivoImage").value == ""){ alert('Debe ingresar archivo'); document.getElementById("archivoImage").focus(); return false;}
	  if (document.getElementById("autor").value == "")       { alert('Debe ingresar autor');   document.getElementById("autor").focus(); return false;}
    
    req_regHecho   = createRequest();
    php_regHecho   = "reghecho_sql.php";
    param_regHecho =  "v_tippro="+encodeURIComponent(txttippro)+
                     "&v_idepro="+encodeURIComponent(txtidepro)+
                     "&v_motpro="+encodeURIComponent(txtmotpro)+
                     "&v_detpro="+encodeURIComponent(txtdetpro)+
                     "&v_autpro="+encodeURIComponent(txtautpro)+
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
			  //alert('Registro de Hecho grabado correctamente.');
			  uploadAjax(r);
			}
			else
			{
				alert(r);
			}
    }
    else if( cr == "error")
    {   
		  req_regHecho = createRequest();
      sendRequestPost(php_regHecho,param_regHecho,"req_regHecho");
    }
}

function IsNumeric(input){
    var RE = /^-{0,1}\d*\.{0,1}\d+$/;
    return (RE.test(input));
}

function limpiar()
{
	var cadurl = 'buscadorlp.php';
	window.location.href = cadurl;
	return true;
}
