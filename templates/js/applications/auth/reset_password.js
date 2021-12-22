$(document).ready(function(){
	$('.alert').addClass('hidden');
});
$('#form').submit(function(){
	$('.alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').removeClass('hidden');
    $('.alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
	if($('#password').val() === $('#confirm').val()){
	    $.ajax({
	        url         : $(this).attr('action'),
	        data        : $(this).serialize(),
	        type        : 'POST',
	        dataType    : 'json',
	        cache       : false,
	        async       : false,
	        success     : function(response){
	            if(response.status == 'success'){
	                $('.alert').removeClass('alert-warning').addClass('alert-success');
	                $('.alert .msg').text(response.message);
	                setTimeout(function(){
		                window.location = 'login';
	                },1000);
	            }else{
	                $('.alert').removeClass('alert-warning').addClass('alert-danger');
	                $('.alert .msg').text(response.message);
	            }
	        }
	    });
	} else {
    	$('#confirm').addClass('error');
        $('.alert').removeClass('alert-warning').addClass('alert-danger');
        $('.alert .msg').text( lang('confirm_password_incorrect') );
	}
	return false;
});
$('#confirm').keyup(function(){
    $(this).removeClass('error');
});