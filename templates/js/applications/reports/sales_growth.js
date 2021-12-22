$(document).ready(function () {
    view_table();
});

$('#btn-show').click(function(){
	view_table();
	return false;
});

function view_table() {
	var last_tahun	= parseInt($('#tahun').val()) - 1;
	$('#nama_bulan').text($('#bulan option:selected').text());
	$('.last_year').text(last_tahun);
	$('.overlay-wrap').removeClass('hidden');
	$.ajax({
		url		: 'reports/sales_growth/view_report',
		data	: {
			'tahun'				: $('#tahun').val(),
			'bulan'				: $('#bulan').val(),
			'kode_divisi'		: $('#kode_divisi').val(),
			'price_by'			: $('#price_by').val(),
			'target_by'			: $('#target_by').val(),
			'kode_distributor'	: $('#kode_distributor').val(),
			'view_by'			: $('#view_by').val()
		},
		type	: 'post',
		success	: function(response) {
			$('tbody').html(response);
			$('.overlay-wrap').addClass('hidden');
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
$('#export').click(function(){
	$('.bg-grey-1').each(function(){
		$(this).attr('bgcolor','#f4f4f4');
	});
	$('.bg-grey-2').each(function(){
		$(this).attr('bgcolor','#dddddd');
	});
	$('.bg-grey-2-1').each(function(){
		$(this).attr('bgcolor','#b4b4b4');
	});
	$('.bg-grey-2-2').each(function(){
		$(this).attr('bgcolor','#aaaaaa');
	});
	$('.bg-grey-3').each(function(){
		$(this).attr('bgcolor','#888888');
	});
	var table	= '<table>';
	table += '<tr><td colspan="2">'+lang('period')+'</td><td colspan="25">: '+$('#bulan option:selected').text()+' '+$('#tahun option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="2">'+lang('division')+'</td><td colspan="25">: '+$('#kode_divisi option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="2">'+lang('distributor')+'</td><td colspan="25">: '+$('#kode_distributor option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="2">'+lang('price_by')+'</td><td colspan="25">: '+$('#price_by option:selected').text()+'</td></tr>';
	table += '</table><br />';
	table += $('.fixed-content').html();
	var target = table.replace(/<(table)[^>]+>/ig, '<table border="1">');
	window.open('data:application/vnd.ms-excel,' + encodeURIComponent(target));
	$('.bg-grey-1,.bg-grey-2.bg-grey-2-1,.bg-grey-2-2,.bg-grey-3').each(function(){
		$(this).removeAttr('bgcolor');
	});
});