$(document).ready(function(){
	get_data();
});


$('#panel_tahun').change(function(){
	get_data();
});

$('#panel_bisunit').change(function(){
    $.ajax({
        url         : 'reports/rsummary_alocated/get_subaccount',
        data        : {'kode':$(this).val()},
        type        : 'POST',
        async		: false,
        cache		: false,
        success     : function( response ){
        	$('#panel_subaccount').html(response);
        	get_data();
          }
    });		
});

$('#panel_bisunit').change(function(){
	get_data();
});

$('#panel_subaccount').change(function(){
	get_data();
});


function get_data() {
	$('.overlay-wrap').removeClass('hidden');
	var page = 'reports/rsummary_alocated/data';
    page 	+= '/'+$('#panel_tahun').val();
    page 	+= '/'+$('#panel_bisunit').val();
    page 	+= '/'+$('#panel_subaccount').val();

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


$('#form-import').submit(function(){
	$('#modal-import .alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').show().addClass('flash');	
    $('#modal-import .alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
    $.ajax({
        url         : $(this).attr('action'),
        data        : $(this).serialize(),
        type        : 'POST',
        dataType    : 'json',
        cache       : false,
        async       : false,
        success     : function(response){
            if(response.status == 'ok'){
                $('#modal-import .alert').removeClass('alert-warning').addClass('alert-success');
                $('#modal-import .alert .msg').html(response.message);
                $('#modal-import').modal('hide');
                $('#modal-dialog .modal-body').html(response.message);
                $('#modal-dialog').modal('show');
                get_data();
            }else{
                $('#modal-import .alert').removeClass('alert-warning').addClass('alert-danger');
                $('#modal-import .alert .msg').text(response.message);
            }
        }, error	: function(xhr) {
        	$('#modal-import .alert').removeClass('alert-warning').addClass('alert-danger');
            $('#modal-import .alert .msg').text(lang('timeout'));
        }
    });
	return false;
});

$("#file-upload").fileupload({
	dataType: 'text',
    autoUpload: false,
    acceptFileTypes: /(\.|\/)(csv)$/i,
    maxFileSize: 10000000000000
}).on('fileuploadadd', function(e, data) {
    data.process();
}).on('fileuploadprocessalways', function (e, data) {
    if (data.files.error) {
        data.abort();
        alert(lang('allowed_file') + ' : csv');
    } else {
        data.submit();
    }
}).on('fileuploadprogressall', function (e, data) {
    var progress = parseInt(data.loaded / data.total * 100, 10);
	$('#btn-upload').text(progress + "%").attr('disabled',true);
	$('#send-import').attr('disabled',true);
}).on('fileuploaddone', function (e, data) {
    $('#btn-upload').text(lang('upload')).removeAttr('disabled');
	$('#send-import').removeAttr('disabled');
    $('#link_file').val(data.result);
    var base = new String(data.result).substring(data.result.lastIndexOf('/') + 1); 
    if(base.lastIndexOf("__") != -1)
        base = base.substring(base.lastIndexOf("__") + 2);
    $('#nama_file').val(base);
}).on('fileuploadfail', function (e, data) {
    alert('File upload failed.');
}).on('fileuploadalways', function() {
});
$('.btn-import').click(function(){
	$('#form-import')[0].reset();
    $('#btn-upload').text(lang('upload')).removeAttr('disabled');
	$('#send-import').removeAttr('disabled');
    $('#modal-import .alert').hide();
    $('#modal-import').modal('show');
    $('#div_import_type').show();
});


$('#export').click(function(){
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
	table += '<tr><td colspan="1"> Alocated Budget Expense </td><td colspan="25">: '+$('#panel_tahun option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Divisi </td><td colspan="25">: '+$('#panel_bisunit option:selected').text()+'</td></tr>';
//	table += '<tr><td colspan="1"> Department </td><td colspan="25">: '+$('#panel_department option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Product </td><td colspan="25">: '+$('#panel_subaccount option:selected').text()+'</td></tr>';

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

$('.btn-process').click(function(){
//	alert('sucess');
	proses_budget();
	return false ;
});


function proses_budget() {
    $('.btn-process').attr('disabled',true);
 //   $('#loader').show();
	var sub_account ='';
	$.ajax({
	    url         : 'reports/rsummary_alocated/proses_budget',
	    data        : {'tahun':$('#panel_tahun').val(),'division':$('#panel_bisunit').val(),'sub_account':$('#panel_subaccount').val()},
        type        : 'POST',
        dataType    : 'json',
        cache		: false,
        async		: false,
        success     : function( response ){
            if(response.status == 'ok'){
	            $('#modal .alert').removeClass('alert-warning').addClass('alert-success');
	            $('#modal .alert .msg').text(response.message);
	            $('#modal').modal('hide');
	            $('#modal-dialog .modal-body').text(response.message);
	            $('#modal-dialog').modal('show');
	          //  $('#loader').hide();
                get_data();
	        	$('.btn-process').removeAttr('disabled');
            }else{
	            $('#modal .alert').removeClass('alert-warning').addClass('alert-success');
	            $('#modal .alert .msg').text(response.message);
	            $('#modal').modal('hide');
	            $('#modal-dialog .modal-body').text(response.message);
	            $('#modal-dialog').modal('show');
	        	$('.btn-process').removeAttr('disabled');          	
            }             
        }   
	});
}


