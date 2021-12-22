$(document).ready(function () {
    view_table();
});
$('#btn-show').click(function(){
    view_table();
});
function view_table(e) {
	if(e != 'export') {
		$('.overlay-wrap').removeClass('hidden');
		e	='report';
	}
	var url	= 'reports/wsr_by_product/view_report?open=' + e;
	$.ajax({
		url		: url,
		data	: $('.form-panel').serialize(),
		type	: 'post',
		success	: function(response) {
			if(e == 'export') {
				var target = response.replace(/<(a)[^>]+>/ig, "");
				target = target.replace(/<\/a>/g, "");
				window.open('data:application/vnd.ms-excel,' + encodeURIComponent(target));
			} else {
				$('table').html(response);
				$('.overlay-wrap').addClass('hidden');
			}
		}
	});
}
$('#export').click(function(){
	view_table('export');
});