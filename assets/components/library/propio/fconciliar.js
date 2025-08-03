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
	var buscar = document.getElementById("buscar").value;
	window.location='fconciliar.php?v_buscar='+buscar;
}

function VerConcilia(idecon)
{
	var cadurl = 'fconciliar_ficha.php?v_idecon='+idecon;
	window.location.href = cadurl;
	return true;
}

/*function AddConcilia(itmdeu,idedeu,idecli)
{
	var cadurl = 'fconciliar_ficha.php?v_itmdeu='+itmdeu+'&v_idedeu='+idedeu+'&v_idecli='+idecli;
	window.location.href = cadurl;
	return true;
}*/

function AddConcilia()
{
	var cadurl = 'fconciliar_ficha.php';
	window.location.href = cadurl;
	return true;
}