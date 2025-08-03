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
	var numexp = document.getElementById("numexp").value;
	var numano = document.getElementById("numano").value;
  var tippro = cadena;	
  //alert(cadena);
	window.location='buscadorlc.php?v_nomemp='+nomemp+'&v_numdni='+numdni+'&v_numruc='+numruc+'&v_numexp='+numexp+'&v_numano='+numano+'&v_tippro='+tippro;
}

function VerRegistro(tipcli,idepro)
{
	var cadurl = 'buscadorlc_ficha.php?v_tipcli='+tipcli+'&v_idepro='+idepro;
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

function IsNumeric(input){
    var RE = /^-{0,1}\d*\.{0,1}\d+$/;
    return (RE.test(input));
}

function limpiar()
{
	var cadurl = 'buscadorlc.php';
	window.location.href = cadurl;
	return true;
}
