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
  var tippro = cadena;	
  //alert(cadena);
	window.location='buscadorlp.php.php?v_nomemp='+nomemp+'&v_numdni'+numdni+'&v_numruc'+numruc+'&v_fecini'+fecini+'&v_fecfin'+fecfin+'&v_mtomin'+mtomin+'&v_mtomax'+mtomax+'&v_numexp'+numexp+'&v_numano'+numano+'&v_tippro'+tippro;
}

function VerCliente(codcli)
{
	var cadurl = 'fclientes.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

function VerContacto(codcli,codcon)
{
	var cadurl = 'fcontactos_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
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
