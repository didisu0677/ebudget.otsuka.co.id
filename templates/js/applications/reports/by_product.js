$(document).ready(function () {
    view_table();
});

$('#kode_divisi').change(function(){
	$.ajax({
		url		: 'reports/by_product/get_team',
		type	: 'POST',
		data	: {'divisi':$('#kode_divisi').val()},
		success	: function(response){
			$('#kode_team').html(response);
		}
	});
});

$('#btn-show').click(function(){
	view_table();
	return false;
});

function view_table(e) {
	if(e != 'export') {
		$('.overlay-wrap').removeClass('hidden');
		e	='report';
	}
	var url	= 'reports/by_product/view_report';
	var i = 0;
	$('.breadcrumb li').each(function(){
		if(i == 0) {
			url += '?d' + (i+1) + '=' + $(this).children('a').attr('href');
		} else {
			url += '&d' + (i+1) + '=' + $(this).children('a').attr('href');
		}
		i++;
	});
	$.ajax({
		url		: url,
		data	: {
			'tahun'				: $('#tahun').val(),
			'bulan'				: $('#bulan').val(),
			'kode_divisi'		: $('#kode_divisi').val(),
			'kode_team'			: $('#kode_team').val(),
			'kode_sector'		: $('#kode_sector').val(),
			'tipe'				: $('#tipe').val(),
			'price_by'			: $('#price_by').val(),
			'frekuensi'			: $('#frekuensi').val(),
			'kode_distributor'	: $('#kode_distributor').val(),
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
$(document).on('click','.usr',function(){
	$('.breadcrumb').append('<li><a href="' + $(this).attr('href') + '">' + $(this).text() + '</a></li>');
	view_table();
	return false;
});
$(document).on('click','.breadcrumb li a',function(){
	var href = $(this).attr('href');
	var del = false;	
	$('.breadcrumb li').each(function(){
		if(del) {
			$(this).remove();
		}	
		var compare_href = $(this).children('a').attr('href');
		if(href == compare_href) {
			del = true;
		}
	});
	view_table();
	return false;
});
$('#frekuensi').change(function(){
	if($(this).val() == 'bulanan' || $(this).val() == 'cycle') {
		$('.month-panel').hide();
	} else {
		$('.month-panel').show();		
	}
});
$('#export').click(function(){
	view_table('export');
});