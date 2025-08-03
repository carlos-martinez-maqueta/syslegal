$(function()
{
	/*
	 * Input Masks
	 */
	$.extend($.inputmask.defaults, {
        'autounmask': true
    });

	$("#inputmask-date").inputmask("d/m/y", {autoUnmask: true});
    $("#inputmask-date-1").inputmask("d/m/y",{ "placeholder": "*"});
    $("#inputmask-date-2").inputmask("d/m/y",{ "placeholder": "dd/mm/yyyy" });
    $("#inputmask-phone").inputmask("mask", {"mask": "(999) 999-9999"});
    $("#inputmask-tax").inputmask({"mask": "99-9999999"});
    $("#inputmask-decimal").inputmask('decimal', { rightAlignNumerics: false });
    $("#inputmask-currency").inputmask('\u20AC 999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe1").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe2").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe3").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe4").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe5").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe6").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe7").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe8").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe9").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe10").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe11").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe12").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe13").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe14").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe15").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe16").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe17").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe18").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe19").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-importe20").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-impdeu").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-imptot").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-porcentaje").inputmask('\u0025 999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-ssn").inputmask("999-99-9999", {clearMaskOnLostFocus: true });
    $("#inputmask-ruc").inputmask("99999999999", {clearMaskOnLostFocus: true });
    $("#inputmask-dni").inputmask("99999999", {clearMaskOnLostFocus: true });
    $("#inputmask-ane").inputmask("999999", {clearMaskOnLostFocus: true });
    $("#inputmask-cuo").inputmask("99", {clearMaskOnLostFocus: true });
    $("#inputmask-impjud").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-caujud").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
    $("#inputmask-segjud").inputmask('999,999,999.99', { numericInput: true, rightAlignNumerics: false, greedy: false});
});