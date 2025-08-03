function buscar()
{
	var buscar = document.getElementById("buscar").value;
	window.location='fcontactos.php?v_buscar='+buscar;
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
