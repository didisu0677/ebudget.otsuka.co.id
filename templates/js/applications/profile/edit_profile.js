$(document).ready(function(){
	$('.alert').hide();           
});
$('#form').submit(function(){
	$('.alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').show().addClass('flash');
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
                location.reload();
            }else{
                $('.alert').removeClass('alert-warning').addClass('alert-danger');
                $('.alert .msg').text(response.message);
            }
        }
    });
	return false;
});