$(document).ready(function(){
	get_data();
});


$('#panel_bisunit').change(function(){
    $.ajax({
        url         : 'reports/summary_budget/get_subaccount',
        data        : {'kode':$(this).val()},
        type        : 'POST',
        async		: false,
        cache		: false,
        success     : function( response ){
        	$('#panel_subaccount').html(response);
          }
    });		
    
    $.ajax({
        url         : 'reports/summary_budget/get_department',
        data        : {'kode':$(this).val()},
        type        : 'POST',
        async		: false,
        cache		: false,
        success     : function( response ){
        	$('#panel_department').html(response);
          }
    });		  
    
	get_data();
});

$('#panel_tahun').change(function(){
	get_data();
});

$('#panel_bisunit').change(function(){
	get_data();
});

$('#panel_department').change(function(){
	get_data();
});

$('#panel_subaccount').change(function(){
	get_data();
});

$('#panel_branch').change(function(){
	get_data();
});
$('#panel_view').change(function(){
	get_data();
});

$('#panel_username').change(function(){
	get_data();
});


function get_data() {
	var page = 'reports/summary_budget/data';
    page 	+= '/'+$('#panel_tahun').val();
    page 	+= '/'+$('#panel_bisunit').val();
    page 	+= '/'+$('#panel_department').val();
    page 	+= '/'+$('#panel_subaccount').val();
	page 	+= '/'+$('#panel_view').val();
    page 	+= '/'+$('#panel_branch').val();
    page 	+= '/'+$('#panel_username').val();

	$('.overlay-wrap').removeClass('hidden');
	$.ajax({
		url			: page,
		dataType	: 'json',
		success		: function(response) {
			$('tbody').html(response.table);
			screen_fix();
			freeze_table();
			$('.overlay-wrap').addClass('hidden');
		}
	});
}

$('#btn-show').click(function(){
	get_data();
	return false;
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
	table += '<tr><td colspan="1"> Budget Expenses </td><td colspan="25">: '+$('#panel_tahun option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Divisi </td><td colspan="25">: '+$('#panel_bisunit option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Department </td><td colspan="25">: '+$('#panel_department option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Product </td><td colspan="25">: '+$('#panel_subaccount option:selected').text()+'</td></tr>';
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

