function get_product() {
	if($('#panel_kode_team').val() == '0') {
		$('#panel_kode_product_group').html('');
	} else {
		$.ajax({
			url		: 'reports/by_outlet/get_product',
			data	: {'kode_team':$('#panel_kode_team').val()},
			type	: 'POST',
			async	: false,
			success	: function(konten) {
				$('#panel_kode_product').html(konten);
			}
		});
	}
}
function view_table(e) {
	if(e != 'export') {
		$('.overlay-wrap').removeClass('hidden');
		e	='report';
	}
	$.ajax({
		url		: 'reports/by_outlet/view_report',
		data	: {
			'tahun'			: $('#panel_tahun').val(),
			'bulan'			: $('#panel_bulan').val(),
			'kode_team'		: $('#panel_kode_team').val(),
			'kode_produk'	: $('#panel_kode_product').val(),
			'frekuensi'		: $('#frekuensi').val(),
			'view_by'		: $('#view_by').val(),
			'open'			: e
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
$('#btn-show').click(function(){
	view_table();
	return false;
});
$(document).ready(function(){
	get_product();
	view_table();
});
$('#btn-export').click(function(){
	window.open($(this).attr('href') + '?tahun=' + $('#panel_tahun').val() + '&bulan=' + $('#panel_bulan').val() + '&team=' + $('#panel_kode_team').val() + '&produk=' + $('#panel_kode_product').val() + '&view=' + $('#panel_view').val(),'_blank');
	return false;
});