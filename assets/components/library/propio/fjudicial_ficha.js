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
  var mda1      = document.getElementsByName('radiomda1');
  var txtcodmd1 = 0;
    
  if (mda1[0].checked==true) txtcodmd1 = 1;
  if (mda1[1].checked==true) txtcodmd1 = 2;
	
  var mda2      = document.getElementsByName('radiomda2');
  var txtcodmd2 = 0;
    
  if (mda2[0].checked==true) txtcodmd2 = 1;
  if (mda2[1].checked==true) txtcodmd2 = 2;

  var mda3      = document.getElementsByName('radiomda3');
  var txtcodmd3 = 0;
    
  if (mda3[0].checked==true) txtcodmd3 = 1;
  if (mda3[1].checked==true) txtcodmd3 = 2;

  var i   = 0;
  if (document.getElementById("inputmask-impdeu").value == "") { alert('Debe ingresar el monto total');     document.getElementById("inputmask-impdeu").focus(); return false;}
  if (document.getElementById("inputmask-porcentaje").value == "") { alert('Debe ingresar el porcentaje');  document.getElementById("inputmask-porcentaje").focus(); return false;}
  if (txtcodmd1==0) { alert('Debe elegir la moneda');                                                       return false;}
/*  
  if (document.getElementById("inputmask-imptot").value == "") { alert('Debe haber cálculo de deuda');      document.getElementById("inputmask-imptot").focus(); return false;}

  if (document.getElementById("inputmask-impjud").value == "") { alert('Debe ingresar pago por presentar demanda');       document.getElementById("inputmask-impjud").focus(); return false;}
  if (document.getElementById("inputmask-caujud").value == "") { alert('Debe ingresar pago por medida cautelar');         document.getElementById("inputmask-caujud").focus(); return false;}
  if (document.getElementById("inputmask-segjud").value == "") { alert('Debe ingresar pago por seguimiento del proceso'); document.getElementById("inputmask-segjud").focus(); return false;}
  if (txtcodmd2==0) { alert('Debe elegir la moneda');                                                       return false;}

  if (document.getElementById("inputmask-cuo").value == "") { alert('Debe ingresar la cantidad de cuotas'); document.getElementById("inputmask-cuo").focus(); return false;}
  var cuo = limpia(document.getElementById("inputmask-cuo").value);
  if (cuo>20) { alert('La cantidad de cuotas solo puede ser hasta 20'); document.getElementById("inputmask-cuo").focus(); return false;}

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

*/  
	GrabarJudicial();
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

function VerJudicial(itmjud,deujud,clijud,idejud)
{
	var cadurl = 'fjudicial_ficha.php?v_tipjud='+itmjud+'&v_deujud='+deujud+'&v_clijud='+clijud+'&v_idejud='+idejud;
	window.location.href = cadurl;
	return true;
}

function AddJudicial(itmjud,deujud,clijud)
{
	var cadurl = 'fjudicial_ficha.php?v_tipjud='+itmjud+'&v_deujud='+deujud+'&v_clijud='+clijud;
	window.location.href = cadurl;
	return true;
}

function cancelar()
{
	var cadurl = 'fjudicial.php';
	window.location.href = cadurl;
	return true;
}

function Cuotas()
{
	var cuo = limpia(document.getElementById("inputmask-cuo").value);
  for (i = 1; i <= 10; i++) 
  {
    	document.getElementById("fechacuota"+i).disabled=false;
    	document.getElementById("fechapago"+i).disabled=false;
    	document.getElementById("inputmask-importe"+i).disabled=false;
  }
  
  for (i = 1; i <= 10; i++) 
  {
  	if (i<=cuo)
        i=i;
    else
    {
    	document.getElementById("fechacuota"+i).value="";
    	document.getElementById("fechacuota"+i).disabled=true;

    	document.getElementById("fechapago"+i).value="";
    	document.getElementById("fechapago"+i).disabled=true;

    	document.getElementById("inputmask-importe"+i).value="";
    	document.getElementById("inputmask-importe"+i).disabled=true;
    }
  }
}

// ----------------------------------------------------------------------------------------------------------------------
// ---------------------------------------------  proceso grabar cliente ------------------------------------------------
// ----------------------------------------------------------------------------------------------------------------------

var req_actualizar = null;

function GrabarJudicial()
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

  var mda3      = document.getElementsByName('radiomda3');
  var txtcodmd3 = 0;
    
  if (mda3[0].checked==true) txtcodmd3 = 1;
  if (mda3[1].checked==true) txtcodmd3 = 2;

	var txtidejud = document.getElementById('txtidejud').value;
	var txttipjud = document.getElementById('txttipjud').value;
	var txtdeujud = document.getElementById('txtdeujud').value;
	var txtclijud = document.getElementById('txtclijud').value;
	var txtidecon = document.getElementById('txtidecon').value;
	var txtmonjud = document.getElementById('inputmask-impdeu').value;
	var txtporjud = document.getElementById('inputmask-porcentaje').value;
	var txtcaljud = document.getElementById('inputmask-imptot').value;
	var txtdemjud = document.getElementById('inputmask-impjud').value;
	var txtcaujud = document.getElementById('inputmask-caujud').value;
	var txtsegjud = document.getElementById('inputmask-segjud').value;
	var txtcuojud = document.getElementById('inputmask-cuo').value;
	var txtf01jud = document.getElementById('fechacuota1').value;
	var txtp01jud = document.getElementById('fechapago1').value;
	var txti01jud = document.getElementById('inputmask-importe1').value;
	var txtf02jud = document.getElementById('fechacuota2').value;
	var txtp02jud = document.getElementById('fechapago2').value;
	var txti02jud = document.getElementById('inputmask-importe2').value;
	var txtf03jud = document.getElementById('fechacuota3').value;
	var txtp03jud = document.getElementById('fechapago3').value;
	var txti03jud = document.getElementById('inputmask-importe3').value;
	var txtf04jud = document.getElementById('fechacuota4').value;
	var txtp04jud = document.getElementById('fechapago4').value;
	var txti04jud = document.getElementById('inputmask-importe4').value;
	var txtf05jud = document.getElementById('fechacuota5').value;
	var txtp05jud = document.getElementById('fechapago5').value;
	var txti05jud = document.getElementById('inputmask-importe5').value;
	var txtf06jud = document.getElementById('fechacuota6').value;
	var txtp06jud = document.getElementById('fechapago6').value;
	var txti06jud = document.getElementById('inputmask-importe6').value;
	var txtf07jud = document.getElementById('fechacuota7').value;
	var txtp07jud = document.getElementById('fechapago7').value;
	var txti07jud = document.getElementById('inputmask-importe7').value;
	var txtf08jud = document.getElementById('fechacuota8').value;
	var txtp08jud = document.getElementById('fechapago8').value;
	var txti08jud = document.getElementById('inputmask-importe8').value;
	var txtf09jud = document.getElementById('fechacuota9').value;
	var txtp09jud = document.getElementById('fechapago9').value;
	var txti09jud = document.getElementById('inputmask-importe9').value;
	var txtf10jud = document.getElementById('fechacuota10').value;
	var txtp10jud = document.getElementById('fechapago10').value;
	var txti10jud = document.getElementById('inputmask-importe10').value;

    req_actualizar = createRequest();
    php_actualizar = "fjudicial_sql.php";
    param_actualizar =  "v_idejud="+encodeURIComponent(txtidejud)+
                       "&v_tipjud="+encodeURIComponent(txttipjud)+
                       "&v_deujud="+encodeURIComponent(txtdeujud)+
                       "&v_idecon="+encodeURIComponent(txtidecon)+
                       "&v_clijud="+encodeURIComponent(txtclijud)+
                       "&v_monjud="+encodeURIComponent(txtmonjud)+
                       "&v_porjud="+encodeURIComponent(txtporjud)+
                       "&v_caljud="+encodeURIComponent(txtcaljud)+
                       "&v_impjud="+encodeURIComponent(txtdemjud)+
                       "&v_caujud="+encodeURIComponent(txtcaujud)+
                       "&v_segjud="+encodeURIComponent(txtsegjud)+
                       "&v_cuojud="+encodeURIComponent(txtcuojud)+
                       "&v_f01jud="+encodeURIComponent(txtf01jud)+
                       "&v_p01jud="+encodeURIComponent(txtp01jud)+
                       "&v_i01jud="+encodeURIComponent(txti01jud)+
                       "&v_f02jud="+encodeURIComponent(txtf02jud)+
                       "&v_p02jud="+encodeURIComponent(txtp02jud)+
                       "&v_i02jud="+encodeURIComponent(txti02jud)+
                       "&v_f03jud="+encodeURIComponent(txtf03jud)+
                       "&v_p03jud="+encodeURIComponent(txtp03jud)+
                       "&v_i03jud="+encodeURIComponent(txti03jud)+
                       "&v_f04jud="+encodeURIComponent(txtf04jud)+
                       "&v_p04jud="+encodeURIComponent(txtp04jud)+
                       "&v_i04jud="+encodeURIComponent(txti04jud)+
                       "&v_f05jud="+encodeURIComponent(txtf05jud)+
                       "&v_p05jud="+encodeURIComponent(txtp05jud)+
                       "&v_i05jud="+encodeURIComponent(txti05jud)+
                       "&v_f06jud="+encodeURIComponent(txtf06jud)+
                       "&v_p06jud="+encodeURIComponent(txtp06jud)+
                       "&v_i06jud="+encodeURIComponent(txti06jud)+
                       "&v_f07jud="+encodeURIComponent(txtf07jud)+
                       "&v_p07jud="+encodeURIComponent(txtp07jud)+
                       "&v_i07jud="+encodeURIComponent(txti07jud)+
                       "&v_f08jud="+encodeURIComponent(txtf08jud)+
                       "&v_p08jud="+encodeURIComponent(txtp08jud)+
                       "&v_i08jud="+encodeURIComponent(txti08jud)+
                       "&v_f09jud="+encodeURIComponent(txtf09jud)+
                       "&v_p09jud="+encodeURIComponent(txtp09jud)+
                       "&v_i09jud="+encodeURIComponent(txti09jud)+
                       "&v_f10jud="+encodeURIComponent(txtf10jud)+
                       "&v_p10jud="+encodeURIComponent(txtp10jud)+
                       "&v_i10jud="+encodeURIComponent(txti10jud)+
                       "&v_codmd1="+encodeURIComponent(txtcodmd1)+
                       "&v_codmd2="+encodeURIComponent(txtcodmd2)+
                       "&v_codmd3="+encodeURIComponent(txtcodmd3);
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
    r = r.trim();
		if(r.length == 0)
		{
			alert(r);
			window.location.reload();
		}
		else
			if (IsNumeric(r)==true)
			{
				alert('Datos grabados correctamente.');
				var txttipjud = document.getElementById('txttipjud').value;
				var txtdeujud = document.getElementById('txtdeujud').value;
				var txtclijud = document.getElementById('txtclijud').value;
				var txtidecon = document.getElementById('txtidecon').value;
				var url='fjudicial_ficha.php?v_tipjud='+txttipjud+'&v_deujud='+txtdeujud+'&v_clijud='+txtclijud+'&v_idecon='+txtidecon+'&v_idejud='+r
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

function recalcula()
{
    var impdeu = limpia(document.getElementById('inputmask-impdeu').value);
    var taspor = limpia(document.getElementById('inputmask-porcentaje').value);
    
   	var calpor = (impdeu * taspor/100);
   	var calpor = Math.round(calpor * 100) / 100;
  //var imptot = impdeu + calpor/100;
   	var imptot = calpor;
   	var imptot = imptot.toFixed(2); 
//   	document.getElementById('inputmask-imptot').value = imptot*100;
   	document.getElementById('inputmask-imptot').value = imptot;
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

function eliminar(tipo)
{
    var txtidejud = document.getElementById('txtidejud').value;
    var txtflgbor  = document.getElementById('flgbor').value;
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar_sql.php";
    param_eliminar = "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_idejud="+encodeURIComponent(txtidejud)+
                      "&v_tabla=judicial";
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