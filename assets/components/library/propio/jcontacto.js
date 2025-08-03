function buscar()
{
	var buscar = document.getElementById("buscar").value;
	window.location='jcontacto.php?v_buscar='+buscar;
}

function AddContacto(codcli)
{
	var cadurl = 'jcontacto_ficha.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}

function VerCliente(codcli)
{
	var cadurl = 'jclientes.php?v_codcli='+codcli;
	window.location.href = cadurl;
	return true;
}
