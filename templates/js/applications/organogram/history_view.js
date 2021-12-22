function get_data() {
	$.ajax({
		url			: 'organogram/history/data_view',
		data		: {'id_history_organogram':$('#id').val()},
		type		: 'POST',
		dataType	: 'json',
		cache		: false,
		async		: false,
		success		: function(response) {
        	$('#chart').html("");
            if(response.diagram != "") {
	        	$("#org").html(response.diagram).jOrgChart({
	                chartElement : '#chart',
	                dragAndDrop  : false
	            });
	        	$('#chart').css({'overflow':'auto'});
	        	$('#chart .node').each(function(){
	        		$(this).css({'white-space':'nowrap'});
	        	});
            }
		}
	});
}
$(document).ready(function(){
	get_data();
	$('#btn-print').click(function(){
		$(this).hide();
		window.print();
		$(this).show();
	});
});