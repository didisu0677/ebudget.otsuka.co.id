var c	= '';
function get_chart(e) {
	$('.overlay-wrap').removeClass('hidden');
	var url	= 'dashboard/get_chart';
	if(e == 'performance') {
		url	= 'dashboard/get_chart_performance';
	}
	c = e;
	var i = 0;
	var ln = parseInt($('.breadcrumb li').length);
	$('.breadcrumb li').each(function(){
		if(i < 5) {
			if(i == 0) {
				url += '?d' + (i+1) + '=' + $(this).children('a').attr('href');
			} else {
				url += '&d' + (i+1) + '=' + $(this).children('a').attr('href');
			}
		} else {
			if(i+1 == ln) {
				url += '&d5=' + $(this).children('a').attr('href');
			}
		}
		i++;
	});
	$.ajax({
		url			: url,
		data		: {'tahun':$('#tahun').val(),'tipe':$('#tipe').val(),'frekuensi':$('#frekuensi').val()},
		type		: 'POST',
		dataType	: 'json',
		success		: function(response) {
			var graph = new FusionCharts({
		        type: 'mscombi2d',
		        renderAt: 'graph',
		        width: '100%',
		        height: '400',
		        dataFormat: 'json',
		        dataSource: response.graph
		    });
			graph.render();
			$('#table').html(response.table);
			$('.overlay-wrap').addClass('hidden');
		}
	});
}
function get_chart_ytd() {
	$('.overlay-wrap').removeClass('hidden');
	var url	= 'dashboard/get_chart_ytd';
	var i = 0;
	var ln = parseInt($('.breadcrumb li').length);
	$('.breadcrumb li').each(function(){
		if(i < 5) {
			if(i == 0) {
				url += '?d' + (i+1) + '=' + $(this).children('a').attr('href');
			} else {
				url += '&d' + (i+1) + '=' + $(this).children('a').attr('href');
			}
		} else {
			if(i+1 == ln) {
				url += '&d5=' + $(this).children('a').attr('href');
			}
		}
		i++;
	});
	$.ajax({
		url			: url,
		data		: {'tahun':$('#tahun').val(),'tipe':$('#tipe').val(),'bulan':$('#bulan').val()},
		type		: 'POST',
		dataType	: 'json',
		success		: function(response) {
			var graph = new FusionCharts({
		        type: 'msstackedcolumn2d',
		        renderAt: 'graph-ytd',
		        width: '100%',
		        height: '400',
		        dataFormat: 'json',
		        dataSource: response.graph
		    });
			graph.render();
			$('#table-ytd').html(response.table);
			$('.overlay-wrap').addClass('hidden');
		}
	});
}
function chartDetail(e,t) {
	$('.breadcrumb').append('<li><a href="' + e + '">' + t + '</a></li>');
	get_chart();
	get_chart_ytd();
}
function chartPerformance(e,t) {
	$('.breadcrumb').append('<li><a href="' + e + '">' + t + '</a></li>');
	get_chart('performance');
	get_chart_ytd();
}
$('#frekuensi').change(function(){
	$('a[href="#tab1"]').text($('#frekuensi option:selected').text());
	get_chart(c);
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
	get_chart();
	get_chart_ytd();
	return false;
});
$(document).ready(function(){
    get_chart();
    get_chart_ytd();
});
$('.btn-download').click(function(){
	var response	= $(this).closest( ".tab-pane" ).find('table').parent().html();
	var target = response.replace(/<(a)[^>]+>/ig, "");
	target = target.replace(/<\/a>/g, "");
	window.open('data:application/vnd.ms-excel,' + encodeURIComponent(target));
})