function buscar()
{
	var buscar = document.getElementById("buscar").value;
	window.location='jrepresenta.php?v_buscar='+buscar;
}

function AddRepresenta(codcli)
{
	var cadurl = 'jrepresenta_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

function VerCliente(codcli)
{
	var cadurl = 'jclientes.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}
