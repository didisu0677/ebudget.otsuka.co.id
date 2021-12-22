$('#form').submit(function(){
	$('.alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').removeClass('hidden');
    $('.alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
    $.ajax({
        url         : $(this).attr('action'),
        data        : $(this).serialize(),
        type        : 'POST',
        dataType    : 'json',
        cache       : false,
        async       : false,
        success     : function(response){
            if(response.status == 'ok'){
                $('.alert').removeClass('alert-warning').addClass('alert-success');
                $('.alert .msg').text(response.message);
                window.location = response.href;
            }else{
                $('.alert').removeClass('alert-warning').addClass('alert-danger');
                $('.alert .msg').text(response.message);
            }
        }
    });
	return false;
});
$('#btn-forgot').click(function(){
	$('#forgot-email').val('');
	$('#modal .alert').hide();
	$('#modal').modal('show');
	return false;
});
$('#form-forgot').submit(function(){
	$('#modal .alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').show();	
    $('#modal .alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
    $.ajax({
        url         : $(this).attr('action'),
        data        : $(this).serialize(),
        type        : 'POST',
        dataType    : 'json',
        success     : function(response){
            if(response.status == 'success'){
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
	return false;
});