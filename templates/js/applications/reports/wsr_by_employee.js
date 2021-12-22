$(document).ready(function () {
	get_employee();
    view_table();
});

$('#btn-show').click(function(){
	view_table();
	return false;
});

$('#tahun,#bulan,#kode_divisi,#level').change(function(){
	get_employee();
});

function get_employee() {
	$.ajax({
		url		: 'reports/wsr_by_employee/get_employee',
		type	: 'post',
		data	: {
			'tahun'				: $('#tahun').val(),
			'bulan'				: $('#bulan').val(),
			'kode_divisi'		: $('#kode_divisi').val(),
			'level'				: $('#level').val(),
		},
		success	: function(response) {
			$('#employee').html(response);
		}
	})
}

function view_table(e) {
	if(e != 'export') {
		$('.overlay-wrap').removeClass('hidden');
		e	='report';
	}
	var url	= 'reports/wsr_by_employee/view_report';
	$.ajax({
		url		: url,
		data	: {
			'tahun'				: $('#tahun').val(),
			'bulan'				: $('#bulan').val(),
			'kode_divisi'		: $('#kode_divisi').val(),
			'price_by'			: $('#price_by').val(),
			'level'				: $('#level').val(),
			'employee'			: $('#employee').val(),
			'open'				: e
		},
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