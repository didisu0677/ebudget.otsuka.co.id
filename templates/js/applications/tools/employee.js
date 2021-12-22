function refreshDatatable() {
	var page = 'tools/employee/data';
    page 	+= '/'+$('#panel_kode_divisi').val();
    page 	+= '/'+$('#panel_kode_team').val();
    oTable.fnReloadAjax(page);
}
function delete_data(e){
    $.ajax({
        url         : 'tools/employee/delete',
        data        : {'nip':e},
        type        : 'POST',
        dataType    : 'json',
        success     : function( response ){
            if(response.status == 'ok'){
                RefreshTable('#datatable', lang('datatable'));
            }
            $('#modal-confirm').modal('hide');
            $('#modal-dialog .modal-body').text(response.message);
            $('#modal-dialog').modal('show');
        }
    });
}
function get_team(e,t) {
	$.ajax({
        url         : 'tools/employee/get_team',
        data        : {'kode':e,'for':t},
        type        : 'POST',
        cache		: false,
        async		: false,
        success     : function( response ){
        	if(t == "refresh") {
        		$('#panel_kode_team').html(response);
        	} else {
        		$('#team').html(response);
        	}
        }
    });
}
$('#panel_kode_divisi').change(function(){
	get_team($(this).val(),"refresh");
	refreshDatatable();
});
$('#panel_kode_team').change(function(){
	refreshDatatable();
});
$(document).ready(function(){
	$('.datepicker').datepicker({
		format	: 'dd-mm-yyyy'
	});
	$('#btn-delete-selected').click(function(){
        var id = '';
        $('.chk:checked').each(function(){
            if(id) id += ',' + $(this).val();
            else id += $(this).val();
        });
        var jumlah = $('.chk:checked').length;
        if(jumlah == 0){
        	$('#modal-dialog .modal-body').text(lang('no_data_selected'));
            $('#modal-dialog').modal('show');
        }else{
            $('#modal-confirm .modal-body').text( jumlah + ' ' + lang('datas_selected') + ', ' + lang('are_you_sure_to_delete_the_selected_data') + '?');
            $('#modal-confirm').modal('show');
            $('#confirm-yes').attr('onclick','delete_data(\''+id+'\')');
        }
        return false;
    });
});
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
                $('#modal-import .alert .msg').text(response.message);
                $('#modal-import').modal('hide');
                $('#modal-dialog .modal-body').text(response.message);
                $('#modal-dialog').modal('show');
                RefreshTable('#datatable', lang('datatable'));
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

$('#form').submit(function(){
	if($('#password').val() === $('#confirm').val()){
		$('#modal .alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').show().addClass('flash');	
	    $('#modal .alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
	    $.ajax({
	        url         : $(this).attr('action'),
	        data        : $(this).serialize(),
	        type        : 'POST',
	        dataType    : 'json',
	        cache       : false,
	        async       : false,
	        success     : function(response){
	            if(response.status == 'ok'){
	                $('#modal .alert').removeClass('alert-warning').addClass('alert-success');
	                $('#modal .alert .msg').text(response.message);
	                $('#modal').modal('hide');
	                $('#modal-dialog .modal-body').text(response.message);
	                $('#modal-dialog').modal('show');
	                RefreshTable('#datatable', lang('datatable'));
	            }else{
	                $('#modal .alert').removeClass('alert-warning').addClass('alert-danger');
	                $('#modal .alert .msg').text(response.message);
	            }
	        }
	    });
	}else{
    	$('#confirm').addClass('error');
        $('#confirm').parent().append('<label for="confirm" class="error" id="confirm-error">' + lang('confirm_password_incorrect') + '</label>');				
	}
	return false;
});
$('#confirm').keyup(function(){
    $(this).removeClass('error');
    $(this).parent().children('#confirm-error').remove();
});
$(document).on('click','.btn-input',function(){
	$('#form')[0].reset();
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
    $('#modal').modal('show');
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text( lang('add_new') );
        $('#password').attr('required',true);
        $('#nip').removeAttr('readonly');
        $('#id').val("");
        get_team($('#kode_divisi').val(),'form');
    }else{
        $('#modal .modal-title').text( lang('edit') );
        $('#password').attr('placeholder',lang('empty_if_not_change')).removeAttr('required');
        $.ajax({
            url         : 'tools/employee/get_data',
            data        : {'nip' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
            	$('#id').val("1");
                $('#nip').val(response.nip).attr('readonly',true);
                $('#nama').val(response.nama);
                $('#email').val(response.email);
                $('#telepon').val(response.telepon);
                $('#kode_divisi').val(response.kode_divisi);
                $('#team').html(response.team);
                var kode_team	= response.kode_team.split(',');
                $.each(kode_team,function(e,d){
                	$('input[type="checkbox"][value="'+d+'"]').prop('checked',true);
                });
                $('#id_group').val(response.id_group);
                $('#id_branch').val(response.id_branch);
                $('#tanggal_berhenti').val(response.tanggal_berhenti);
                if(response.status == 0){
                    $('#status0').prop('checked',true);
                }                
            }
        });
    }
    return false;
});
$(document).on('click','.btn-delete',function(){
    $('#modal-confirm .modal-body').text(lang('are_you_sure_to_delete_this_data'));
    $('#modal-confirm').modal('show');
    $('#confirm-yes').attr('onclick','delete_data("'+$(this).attr("data-value")+'")');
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
});