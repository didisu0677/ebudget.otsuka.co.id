function get_content() {
	var page = 'reports/ext_report/get_content';
    page 	+= '/'+$('#panel_tahun').val();
    page 	+= '/'+$('#sub_account').val();
    
	$('.overlay-wrap').removeClass('hidden');
	$.ajax({
		url		: page,
		data	: {'tahun':$('#panel_tahun').val()},
		type	: 'POST',
		success	: function(msg) {
			$('tbody').html(msg);
			screen_fix();
			freeze_table();
			$('.overlay-wrap').addClass('hidden');
		}
	});
}

$(document).ready(function(){
	get_content();
});

$('#panel_tahun').change(function(){
	get_content();
});

$('#sub_account').change(function(){
	get_content();
});


$('#export').click(function(){
	var currentdate = new Date(); 
	var datetime = currentdate.getDate() + "/"
	                + (currentdate.getMonth()+1)  + "/" 
	                + currentdate.getFullYear() + " @ "  
	                + currentdate.getHours() + ":"  
	                + currentdate.getMinutes() + ":" 
	                + currentdate.getSeconds();
	
	$('.bg-grey-2').each(function(){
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
	$('.bg-grey-2').each(function(){
		$(this).attr('bgcolor','#888888');
	});
	var table	= '<table>';
	table += '<tr><td colspan="1">PT. Otsuka Indonesia</td></tr>';
	table += '<tr><td colspan="1"> One Year Budget Report (YBGT) </td><td colspan="25">: '+$('#panel_tahun option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Divisi </td><td colspan="25">: '+$('#panel_bisunit option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Product </td><td colspan="25">: '+$('#sub_account option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Print date </td><td colspan="25">: '+datetime+'</td></tr>';
	table += '</table><br />';
	table += '<table border="1">';
	table += $('.table-download').html();
	table += '</table>';
	var target = table;
	window.open('data:application/vnd.ms-excel,' + encodeURIComponent(target));
	$('.bg-grey-1,.bg-grey-2.bg-grey-2-1,.bg-grey-2-2,.bg-grey-3').each(function(){
		$(this).removeAttr('bgcolor');
	});
});

