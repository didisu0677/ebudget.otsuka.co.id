function delete_data(e){
    $.ajax({
        url         : 'documents/trademark/delete',
        data        : {'id':e},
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
$(document).ready(function(){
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

$( document ).ready(function() {
    $(".datepicker").datepicker({ 
        format: 'dd-mm-yyyy'
    });
//    $(".datepicker").on("change", function () {
 //       var fromdate = $(this).val();
 //   });
}); 

$(document).ready(function(){
    $("#file-upload").fileupload({
        dataType: 'text',
        autoUpload: false,
        maxFileSize: 10000000000000
    }).on('fileuploadadd', function(e, data) {
        data.process();
    }).on('fileuploadprocessalways', function (e, data) {
        if (data.files.error) {
            data.abort();
            alert('Error');
        } else {
            data.submit();
        }
    }).on('fileuploadprogressall', function (e, data) {
        var progress = parseInt(data.loaded / data.total * 100, 10);
        $('#btn-upload').text(progress + "%").attr('disabled',true);
    }).on('fileuploaddone', function (e, data) {
        $('#btn-upload').text("upload").removeAttr('disabled');
        $('#dokumen').val(data.result);
        var base = new String(data.result).substring(data.result.lastIndexOf('/') + 1); 
        if(base.lastIndexOf("__") != -1)
            base = base.substring(base.lastIndexOf("__") + 1);
        $('#file-name').val(base);
    }).on('fileuploadfail', function (e, data) {
        alert('File upload failed.');
    }).on('fileuploadalways', function() {
    });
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
	} else {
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
        $('#id').val(0);
    }else{
        $('#modal .modal-title').text( lang('edit') );
        $.ajax({
            url         : 'documents/trademark/get_data',
            data        : {'id' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
            	$('#id').val(response.id);
                $('#file-name').val(response.file);
                $('#dokumen').val('');
                $('#old_dokumen').val(response.file);
            	$('#nodaftar').val(response.nodaftar);
                $('#tgldaftar').val(response.tgldaftar);
                $('#tglterima').val(response.tglterima);
                $('#pendaftar').val(response.pendaftar);
                $('#merkdg').val(response.merkdg);
                $('#periode1').val(response.periode1);
                $('#periode2').val(response.periode2);
                $('#reviewdt').val(response.reviewdt);
                $('#docori').val(response.docori);
                $('#doccopy').val(response.doccopy);
                $('#email').val(response.email);
                $('#ccemail').val(response.ccemail);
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