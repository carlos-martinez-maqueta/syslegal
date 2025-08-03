if (typeof $.fn.bdatepicker == 'undefined')
	$.fn.bdatepicker = $.fn.datepicker.noConflict();

$(function()
{

	/* DatePicker */
	// default
	$("#datepicker1").bdatepicker({
		format: 'dd-mm-yyyy',
		autoclose: true,
		startDate: "01-01-1900",
		todayBtn: true
	});

	// component
	$('#datepicker2').bdatepicker({
		format: 'dd-mm-yyyy',
		autoclose: true,
		startDate: "01-01-1900",
		todayBtn: true
	});

	// today button
	$('#datepicker3').bdatepicker({
		format: 'dd-mm-yyyy',
		autoclose: true,
		startDate: "01-01-1900",
		todayBtn: true
	});

	// advanced
	$('#datepicker4').bdatepicker({
		format: 'dd-mm-yyyy',
        autoclose: true,
        todayBtn: true,
        startDate: "01-01-1900",
        todayBtn: true
	});
	
	// advanced
	$('#datepicker5').bdatepicker({
		format: 'dd-mm-yyyy',
        autoclose: true,
        todayBtn: true,
        startDate: "01-01-1900",
        todayBtn: true
	});

	// component
	$('#fechacuota1').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechacuota2').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechacuota3').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechacuota4').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechacuota5').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechacuota6').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechacuota7').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechacuota8').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechacuota9').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechacuota10').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechapago1').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechapago2').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechapago3').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechapago4').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechapago5').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechapago6').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechapago7').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechapago8').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechapago9').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// component
	$('#fechapago10').bdatepicker({
		format: 'dd-mm-yyyy',
		startDate: "01-01-1900"
	});

	// other
	if ($('#datepicker').length) $("#datepicker").bdatepicker({ showOtherMonths:true });
	if ($('#datepicker-inline').length) $('#datepicker-inline').bdatepicker({ inline: true, showOtherMonths:true });

});