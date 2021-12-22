$(document).ready(function () {
	get_team();
	get_product_group();
	get_product_subgroup();
	get_product();
	view_table();
});

$('#btn-show').click(function(){
	view_table();
	return false;
});

$('#kode_divisi').change(function(){
	get_team();
	get_product_group();
	get_product_subgroup();
	get_product();
});

$('#kode_team').change(function(){
	get_product_group();
	get_product_subgroup();
	get_product();
});

$('#kode_produk_group').change(function(){
	get_product_subgroup();
	get_product();
});

$('#kode_produk_subgroup').change(function(){
	get_product();
});

function get_team() {
	$.ajax({
		url		: 'reports/by_rank/get_team',
		type	: 'post',
		data	: {'kode_divisi' : $('#kode_divisi').val()},
		async	: false,
		success	: function(response) {
			$('#kode_team').html(response);
		}
	})
}

function get_product_group() {
	$.ajax({
		url		: 'reports/by_rank/get_product_group',
		type	: 'post',
		data	: {'kode_team' : $('#kode_team').val()},
		async	: false,
		success	: function(response) {
			$('#kode_produk_group').html(response);
		}
	})
}

function get_product_subgroup() {
	$.ajax({
		url		: 'reports/by_rank/get_product_subgroup',
		type	: 'post',
		data	: {'kode_group' : $('#kode_produk_group').val()},
		async	: false,
		success	: function(response) {
			$('#kode_produk_subgroup').html(response);
		}
	})
}

function get_product() {
	$.ajax({
		url		: 'reports/by_rank/get_product',
		type	: 'post',
		data	: {'kode_subgroup' : $('#kode_produk_subgroup').val()},
		async	: false,
		success	: function(response) {
			$('#kode_produk').html(response);
		}
	})
}

function view_table(e,sort) {
	if(e != 'export') {
		$('.overlay-wrap').removeClass('hidden');
		e	='report';
	}
	if(!sort) sort = 'actual_qty';
	var url	= 'reports/by_rank/view_report';
	$.ajax({
		url		: url,
		data	: {
			'tahun'					: $('#tahun').val(),
			'bulan'					: $('#bulan').val(),
			'kode_divisi'			: $('#kode_divisi').val(),
			'kode_team'				: $('#kode_team').val(),
			'level'					: $('#level').val(),
			'kode_produk'			: $('#kode_produk').val(),
			'kode_group_produk' 	: $('#kode_produk_group').val(),
			'kode_subgroup_produk' 	: $('#kode_produk_subgroup').val(),
			'open'					: e,
			'sort'					: sort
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

$(document).on('click','th.sort',function(){
	view_table('',$(this).attr('data-value'));
});

$('#export').click(function(){
	view_table('export');
});