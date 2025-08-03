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
  
	var cadena2= "";
  for (i = 1; i <= numtip; i++) 
  {
    	if (document.getElementById("ele_"+i+"-selection").style.display=="list-item")
    	{
    		if (cadena2=="")
    		    cadena2=""+i;
    		else
    			  cadena2=cadena2+"|"+i;
    	}
  }

	var cadena3= "";
  for (i = 1; i <= numtip; i++) 
  {
    	if (document.getElementById("el_"+i+"-selection").style.display=="list-item")
    	{
    		if (cadena3=="")
    		    cadena3=""+i;
    		else
    			  cadena3=cadena3+"|"+i;
    	}
  }
  
	var txtusucod = document.getElementById('usucod').value;
	var txtusunom = document.getElementById('usunom').value;
	var txtusudes = document.getElementById('usudes').value;
	var txtusupwd = document.getElementById('usupwd').value;
	var txtusumai = document.getElementById('usumai').value;
	var txtusucli = document.getElementById('usucli').value;
  var estusu    = document.getElementsByName('radiousu');
  var txtestusu = 0;
    
  if (estusu[0].checked==true) txtestusu = 1;
  if (estusu[1].checked==true) txtestusu = 2;
	
	var usutip    = document.getElementById("usutip");
	if (document.getElementById("usunom").value == "") { alert('Debe ingresar nombre de usuario');     document.getElementById("usunom").focus(); return false;}
	if (document.getElementById("usudes").value == "") { alert('Debe ingresar nombre completo');       document.getElementById("usudes").focus(); return false;}
	if (document.getElementById("usupwd").value == "") { alert('Debe ingresar clave');                 document.getElementById("usupwd").focus(); return false;}
	if (usutip.options[usutip.selectedIndex].value==0) { alert('Seleccione el tipo de usuario');       document.getElementById("usutip").focus(); return false;}
  if (txtestusu==0) { alert('Debe indicar si usuario esta Activo');                                  return false;}
	
	if (document.getElementById("usumai").value != "")
	{
	    if (ValidaEmail())
	       GrabarCliente();
	}
	else
	{
		GrabarCliente();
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


function IsNumeric(input){
    var RE = /^-{0,1}\d*\.{0,1}\d+$/;
    return (RE.test(input));
}


function VerUsuario(usucod)
{
	var cadurl = 'permisos.php?v_usucod='+usucod;
	window.location.href = cadurl;
	return true;
}

function AddUsuario()
{
	var cadurl = 'permisos.php';
	window.location.href = cadurl;
	return true;
}


function GrabarCliente()
{
	document.getElementById('btnGrabar').disabled = true;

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
	var cadena2 = "";
  for (i = 1; i <= numtip; i++) 
  {
    	if (document.getElementById("ele_"+i+"-selection").style.display=="list-item")
    	{
    		if (cadena2=="")
    		    cadena2=""+i;
    		else
    			  cadena2=cadena2+"|"+i;
    	}
  }
	var cadena3 = "";
  for (i = 1; i <= numtip; i++) 
  {
    	if (document.getElementById("el_"+i+"-selection").style.display=="list-item")
    	{
    		if (cadena3=="")
    		    cadena3=""+i;
    		else
    			  cadena3=cadena3+"|"+i;
    	}
  }
	var txtusucod = document.getElementById('usucod').value;
	var txtusunom = document.getElementById('usunom').value;
	var txtusudes = document.getElementById('usudes').value;
	var txtusupwd = document.getElementById('usupwd').value;
	var txtusumai = document.getElementById('usumai').value;
	var txtusucli = document.getElementById('usucli').value;
  var txtusutip = document.getElementById('usutip').value;
  var estusu    = document.getElementsByName('radiousu');
  var txtestusu = 0;
    
  if (estusu[0].checked==true) txtestusu = 1;
  if (estusu[1].checked==true) txtestusu = 2;
  
    req_actualizar = createRequest();
    php_actualizar = "permisos_sql.php";
    param_actualizar =  "v_usucod="+encodeURIComponent(txtusucod)+
                       "&v_usunom="+encodeURIComponent(txtusunom)+
                       "&v_usudes="+encodeURIComponent(txtusudes)+
                       "&v_usupwd="+encodeURIComponent(txtusupwd)+
                       "&v_usumai="+encodeURIComponent(txtusumai)+
                       "&v_usucli="+encodeURIComponent(txtusucli)+
                       "&v_usutip="+encodeURIComponent(txtusutip)+
                       "&v_usuest="+encodeURIComponent(txtestusu)+
                       "&v_usuper="+encodeURIComponent(cadena)+
                       "&v_delper="+encodeURIComponent(cadena2)+
                       "&v_fisper="+encodeURIComponent(cadena3);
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
				window.location.href='permisos.php?v_usucod='+r;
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

		
function ValidaEmail()
{
	var email = document.getElementById("usumai").value;
	var re = /[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}/igm;
	if (re.test(email)) 
	{
		return true;
	} 
	else 
	{
		alert('Ingrese una direccion de email valida.');
		document.getElementById("usumai").focus(); 
		return false;
	}
}

function eliminar(tipo)
{
    var txtusucod  = document.getElementById('usucod').value;
    req_eliminar   = createRequest();
    php_eliminar   = "feliminar_sql.php";
    param_eliminar = "v_idereg="+encodeURIComponent(txtusucod)+
                      "&v_tabla=usuarios";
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
	var cadurl = 'permisos.php';
	window.location.href = cadurl;
	return true;
}
