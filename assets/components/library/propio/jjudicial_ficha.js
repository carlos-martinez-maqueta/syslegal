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

/*  var mda3      = document.getElementsByName('radiomda3');
  var txtcodmd3 = 0;
    
  if (mda3[0].checked==true) txtcodmd3 = 1;
  if (mda3[1].checked==true) txtcodmd3 = 2;*/

  var i   = 0;
  if (document.getElementById("inputmask-impdeu").value == "") { alert('Debe ingresar el monto total');     document.getElementById("inputmask-impdeu").focus(); return false;}
  if (document.getElementById("inputmask-porcentaje").value == "") { alert('Debe ingresar el porcentaje');  document.getElementById("inputmask-porcentaje").focus(); return false;}
  if (txtcodmd1==0) { alert('Debe elegir la moneda');                                                       return false;}
/*
  if (document.getElementById("inputmask-imptot").value == "") { alert('Debe haber cálculo de deuda');      document.getElementById("inputmask-imptot").focus(); return false;}

  if (document.getElementById("inputmask-impjud").value == "") { alert('Debe ingresar pago por presentar demanda');       document.getElementById("inputmask-impjud").focus(); return false;}
  if (document.getElementById("inputmask-caujud").value == "") { alert('Debe ingresar pago por medida cautelar');         document.getElementById("inputmask-caujud").focus(); return false;}
  if (document.getElementById("inputmask-segjud").value == "") { alert('Debe ingresar pago por seguimiento del proceso'); document.getElementById("inputmask-segjud").focus(); return false;}

  if (document.getElementById("inputmask-cuo").value == "") { alert('Debe ingresar la cantidad de cuotas'); document.getElementById("inputmask-cuo").focus(); return false;}
  if (txtcodmd2==0) { alert('Debe elegir la moneda');                                                       return false;}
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
	var cadurl = 'jjudicial_ficha.php?v_tipjud='+itmjud+'&v_deujud='+deujud+'&v_clijud='+clijud+'&v_idejud='+idejud;
	window.location.href = cadurl;
	return true;
}

function AddJudicial(itmjud,deujud,clijud)
{
	var cadurl = 'jjudicial_ficha.php?v_tipjud='+itmjud+'&v_deujud='+deujud+'&v_clijud='+clijud;
	window.location.href = cadurl;
	return true;
}

function Cuotas()
{
	var cuo = limpia(document.getElementById("inputmask-cuo").value);
  for (i = 1; i <= 10; i++) 
  {
 //   	document.getElementById("fechacuota"+i).disabled=false;
    	document.getElementById("fechapago"+i).disabled=false;
    	document.getElementById("inputmask-importe"+i).disabled=false;
  }
  
  for (i = 1; i <= 10; i++) 
  {
  	if (i<=cuo)
        i=i;
    else
    {
 //   	document.getElementById("fechacuota"+i).value="";
 //   	document.getElementById("fechacuota"+i).disabled=true;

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

	var txtidejud = document.getElementById('txtidejud').value;
	var txttipjud = document.getElementById('txttipjud').value;
	var txtdeujud = document.getElementById('txtdeujud').value;
	var txtclijud = document.getElementById('txtclijud').value;
	var txtidecon = document.getElementById('txtidecon').value;
	var txtmonjud = document.getElementById('inputmask-impdeu').value;
	var txtporjud = document.getElementById('inputmask-porcentaje').value;
	var txtcaljud = document.getElementById('inputmask-imptot').value;
	var txtdemjud = document.getElementById('inputmask-impjud').value;
	var txtcuojud = document.getElementById('inputmask-cuo').value;
	var txtp01jud = document.getElementById('fechapago1').value;
	var txti01jud = document.getElementById('inputmask-importe1').value;
	var txtp02jud = document.getElementById('fechapago2').value;
	var txti02jud = document.getElementById('inputmask-importe2').value;
	var txtp03jud = document.getElementById('fechapago3').value;
	var txti03jud = document.getElementById('inputmask-importe3').value;
	var txtp04jud = document.getElementById('fechapago4').value;
	var txti04jud = document.getElementById('inputmask-importe4').value;
	var txtp05jud = document.getElementById('fechapago5').value;
	var txti05jud = document.getElementById('inputmask-importe5').value;
	var txtp06jud = document.getElementById('fechapago6').value;
	var txti06jud = document.getElementById('inputmask-importe6').value;
	var txtp07jud = document.getElementById('fechapago7').value;
	var txti07jud = document.getElementById('inputmask-importe7').value;
	var txtp08jud = document.getElementById('fechapago8').value;
	var txti08jud = document.getElementById('inputmask-importe8').value;
    var txtp09jud = document.getElementById('fechapago9').value;
	var txti09jud = document.getElementById('inputmask-importe9').value;
	var txtp10jud = document.getElementById('fechapago10').value;
	var txti10jud = document.getElementById('inputmask-importe10').value;
	var txtp11jud = document.getElementById('fechapago11').value;
	var txti11jud = document.getElementById('inputmask-importe11').value;
	var txtp12jud = document.getElementById('fechapago12').value;
	var txti12jud = document.getElementById('inputmask-importe12').value;
	var txtp13jud = document.getElementById('fechapago13').value;
	var txti13jud = document.getElementById('inputmask-importe13').value;
	var txtp14jud = document.getElementById('fechapago14').value;
	var txti14jud = document.getElementById('inputmask-importe14').value;
	var txtp15jud = document.getElementById('fechapago15').value;
	var txti15jud = document.getElementById('inputmask-importe15').value;
	var txtp16jud = document.getElementById('fechapago16').value;
	var txti16jud = document.getElementById('inputmask-importe16').value;
	var txtp17jud = document.getElementById('fechapago17').value;
	var txti17jud = document.getElementById('inputmask-importe17').value;
	var txtp18jud = document.getElementById('fechapago18').value;
	var txti18jud = document.getElementById('inputmask-importe18').value;
	var txtp19jud = document.getElementById('fechapago19').value;
	var txti19jud = document.getElementById('inputmask-importe19').value;	
	var txtp20jud = document.getElementById('fechapago20').value;
	var txti20jud = document.getElementById('inputmask-importe20').value;
	var txtp21jud = document.getElementById('fechapago21').value;
	var txti21jud = document.getElementById('inputmask-importe21').value;
	var txtp22jud = document.getElementById('fechapago22').value;
	var txti22jud = document.getElementById('inputmask-importe22').value;
	var txtp23jud = document.getElementById('fechapago23').value;
	var txti23jud = document.getElementById('inputmask-importe23').value;
	var txtp24jud = document.getElementById('fechapago24').value;
	var txti24jud = document.getElementById('inputmask-importe24').value;
	var txtp25jud = document.getElementById('fechapago25').value;
	var txti25jud = document.getElementById('inputmask-importe25').value;
	var txtp26jud = document.getElementById('fechapago26').value;
	var txti26jud = document.getElementById('inputmask-importe26').value;
	var txtp27jud = document.getElementById('fechapago27').value;
	var txti27jud = document.getElementById('inputmask-importe27').value;
	var txtp28jud = document.getElementById('fechapago28').value;
	var txti28jud = document.getElementById('inputmask-importe28').value;
	var txtp29jud = document.getElementById('fechapago29').value;
	var txti29jud = document.getElementById('inputmask-importe29').value;
	var txtp30jud = document.getElementById('fechapago30').value;
	var txti30jud = document.getElementById('inputmask-importe30').value;


    req_actualizar = createRequest();
    php_actualizar = "jjudicial_sql.php";
    param_actualizar =  "v_idejud="+encodeURIComponent(txtidejud)+
                       "&v_tipjud="+encodeURIComponent(txttipjud)+
                       "&v_deujud="+encodeURIComponent(txtdeujud)+
                       "&v_idecon="+encodeURIComponent(txtidecon)+
                       "&v_clijud="+encodeURIComponent(txtclijud)+
                       "&v_monjud="+encodeURIComponent(txtmonjud)+
                       "&v_porjud="+encodeURIComponent(txtporjud)+
                       "&v_caljud="+encodeURIComponent(txtcaljud)+
                       "&v_impjud="+encodeURIComponent(txtdemjud)+
                       "&v_cuojud="+encodeURIComponent(txtcuojud)+
                       "&v_i01jud="+encodeURIComponent(txti01jud)+
                       "&v_i02jud="+encodeURIComponent(txti02jud)+
                       "&v_i03jud="+encodeURIComponent(txti03jud)+
                       "&v_i04jud="+encodeURIComponent(txti04jud)+
                       "&v_i05jud="+encodeURIComponent(txti05jud)+
                       "&v_i06jud="+encodeURIComponent(txti06jud)+
                       "&v_i07jud="+encodeURIComponent(txti07jud)+
                       "&v_i08jud="+encodeURIComponent(txti08jud)+
                       "&v_i09jud="+encodeURIComponent(txti09jud)+
                       "&v_i10jud="+encodeURIComponent(txti10jud)+
                       "&v_i11jud="+encodeURIComponent(txti11jud)+
                       "&v_i12jud="+encodeURIComponent(txti12jud)+
                       "&v_i13jud="+encodeURIComponent(txti13jud)+
                       "&v_i14jud="+encodeURIComponent(txti14jud)+
                       "&v_i15jud="+encodeURIComponent(txti15jud)+
                       "&v_i16jud="+encodeURIComponent(txti16jud)+
                       "&v_i17jud="+encodeURIComponent(txti17jud)+
                       "&v_i18jud="+encodeURIComponent(txti18jud)+
                       "&v_i19jud="+encodeURIComponent(txti19jud)+
                       "&v_i20jud="+encodeURIComponent(txti20jud)+
                       "&v_i21jud="+encodeURIComponent(txti21jud)+
                       "&v_i22jud="+encodeURIComponent(txti22jud)+
                       "&v_i23jud="+encodeURIComponent(txti23jud)+
                       "&v_i24jud="+encodeURIComponent(txti24jud)+
                       "&v_i25jud="+encodeURIComponent(txti25jud)+
                       "&v_i26jud="+encodeURIComponent(txti26jud)+
                       "&v_i27jud="+encodeURIComponent(txti27jud)+
                       "&v_i28jud="+encodeURIComponent(txti28jud)+
                       "&v_i29jud="+encodeURIComponent(txti29jud)+
                       "&v_i30jud="+encodeURIComponent(txti30jud)+					   
                       "&v_p01jud="+encodeURIComponent(txtp01jud)+
                       "&v_p02jud="+encodeURIComponent(txtp02jud)+
                       "&v_p03jud="+encodeURIComponent(txtp03jud)+
                       "&v_p04jud="+encodeURIComponent(txtp04jud)+
                       "&v_p05jud="+encodeURIComponent(txtp05jud)+
                       "&v_p06jud="+encodeURIComponent(txtp06jud)+
                       "&v_p07jud="+encodeURIComponent(txtp07jud)+
                       "&v_p08jud="+encodeURIComponent(txtp08jud)+
                       "&v_p09jud="+encodeURIComponent(txtp09jud)+
                       "&v_p10jud="+encodeURIComponent(txtp10jud)+
                       "&v_p11jud="+encodeURIComponent(txtp11jud)+
                       "&v_p12jud="+encodeURIComponent(txtp12jud)+
					   "&v_p13jud="+encodeURIComponent(txtp13jud)+
                       "&v_p14jud="+encodeURIComponent(txtp14jud)+
					   "&v_p15jud="+encodeURIComponent(txtp15jud)+
                       "&v_p16jud="+encodeURIComponent(txtp16jud)+
                       "&v_p17jud="+encodeURIComponent(txtp17jud)+
                       "&v_p18jud="+encodeURIComponent(txtp18jud)+
                       "&v_p19jud="+encodeURIComponent(txtp19jud)+
                       "&v_p20jud="+encodeURIComponent(txtp20jud)+
                       "&v_p21jud="+encodeURIComponent(txtp21jud)+
                       "&v_p22jud="+encodeURIComponent(txtp22jud)+
                       "&v_p23jud="+encodeURIComponent(txtp23jud)+
                       "&v_p24jud="+encodeURIComponent(txtp24jud)+
                       "&v_p25jud="+encodeURIComponent(txtp25jud)+
                       "&v_p26jud="+encodeURIComponent(txtp26jud)+
                       "&v_p27jud="+encodeURIComponent(txtp27jud)+
                       "&v_p28jud="+encodeURIComponent(txtp28jud)+
                       "&v_p29jud="+encodeURIComponent(txtp29jud)+
                       "&v_p30jud="+encodeURIComponent(txtp30jud)+                         
                       "&v_codmd1="+encodeURIComponent(txtcodmd1)+
                       "&v_codmd2="+encodeURIComponent(txtcodmd2);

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
				var txttipjud = document.getElementById('txttipjud').value;
				var txtdeujud = document.getElementById('txtdeujud').value;
				var txtclijud = document.getElementById('txtclijud').value;
				var txtidecon = document.getElementById('txtidecon').value;
				var url='jjudicial_ficha.php?v_tipjud='+txttipjud+'&v_deujud='+txtdeujud+'&v_clijud='+txtclijud+'&v_idecon='+txtidecon+'&v_idejud='+r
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
  //var imptot = impdeu + calpor;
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
function cancelar()
{
	var cadurl = 'jjudicial.php';
	window.location.href = cadurl;
	return true;
}

function eliminar(tipo)
{
    var txtidejud = document.getElementById('txtidejud').value;
    var txtflgbor  = document.getElementById('flgbor').value;
    req_eliminar   = createRequest();
    php_eliminar   = "fborrar_sql.php";
    param_eliminar = "v_flgbor="+txtflgbor+"&v_tippro="+tipo+"&v_idejud="+encodeURIComponent(txtidejud)+
                      "&v_tabla=jjudicial";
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