$(function()
{
	$('#modals-bootbox-alert').click(function()
	{
		bootbox.alert("Hello World!", function(result) 
		{
			$.gritter.add({
				title: 'Callback!',
				text: "I'm just a BootBox Alert callback!"
			});
		});
	});
	$('#modals-bootbox-confirm').click(function()
	{
		bootbox.confirm("Are you sure?", function(result) 
		{
			$.gritter.add({
				title: 'Callback!',
				text: "BootBox Confirm Callback with result: "+ result
			});
		});
	});
	$('#btnEliminar').click(function()
	{
		bootbox.confirm("Desea eliminar el registro?", function(result) 
		{
			if (result==true)
			{
			$.gritter.add({
				title: 'Mensaje!',
				text: "El registro se ha borrado de la base de datos",
				callback:eliminar(1)
			});
		  }
		});
	});
	$('#btnEliFisico').click(function()
	{
		bootbox.confirm("Desea eliminar definitivamente el registro y todos los registros relacionados?", function(result) 
		{
			if (result==true)
			{
			$.gritter.add({
				title: 'Mensaje!',
				text: "El registro se ha eliminado definitivamente de la base de datos",
				callback:eliminar(2)
			});
		  }
		});
	});
	$('#btnRestaurar').click(function()
	{
		bootbox.confirm("Desea restaurar el registro?", function(result) 
		{
			if (result==true)
			{
			$.gritter.add({
				title: 'Mensaje!',
				text: "El registro se ha restaurado en la base de datos",
				callback:eliminar(1)
			});
		  }
		});
	});
	$('#modals-bootbox-prompt').click(function()
	{
		bootbox.prompt("What is your name?", function(result) 
		{                
			if (result === null) {                                             
				$.gritter.add({
					title: 'Callback!',
					text: "BootBox Prompt Dismissed!"
				});                            
			} else {
				$.gritter.add({
					title: 'Hi ' + result,
					text: "BootBox Prompt Callback with result: "+ result
				});                          
			}
		});
	});
	$('#modals-bootbox-custom').click(function()
	{
		bootbox.dialog({
		  	message: "I am a custom dialog",
		  	title: "Custom title",
		  	buttons: {
		    	success: {
		      		label: "Success!",
		      		className: "btn-success",
		      		callback: function() {
		        		$.gritter.add({
							title: 'Callback!',
							text: "Great success"
						});
		      		}
		    	},
			    danger: {
			      	label: "Danger!",
			      	className: "btn-danger",
			      	callback: function() {
			        	$.gritter.add({
							title: 'Callback!',
							text: "Uh oh, look out!"
						});
			      	}
			    },
			    main: {
			      	label: "Click ME!",
			      	className: "btn-primary",
			      	callback: function() {
			        	$.gritter.add({
							title: 'Callback!',
							text: "Primary button!"
						});
			      	}
			    }
			}
		});
	});
});