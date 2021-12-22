var c	= '';
function get_chart() {
	$('.overlay-wrap').removeClass('hidden');
	var url	= 'dashboard/get_chart';
	  url 	+= '/'+$('#panel_tahun').val();
      url 	+= '/'+$('#panel_bisunit').val();

	$.ajax({
		url			: url,
		data		: {'tahun':$('#panel_tahun').val(),'divisi':$('#panel_bisunit').val()},
		type		: 'POST',
		dataType	: 'json',
		success		: function(response) {
			var graph = new FusionCharts({
		        type: 'scrollcombi2d',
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


$(document).ready(function(){
    get_chart();
//    get_chart_ytd();
});

$('#panel_tahun').change(function(){
	get_chart();
});

$('#panel_bisunit').change(function(){
	get_chart();
});


$('.btn-download').click(function(){
	var response	= $(this).closest( ".tab-pane" ).find('table').parent().html();
	var target = response.replace(/<(a)[^>]+>/ig, "");
	target = target.replace(/<\/a>/g, "");
	window.open('data:application/vnd.ms-excel,' + encodeURIComponent(target));
})