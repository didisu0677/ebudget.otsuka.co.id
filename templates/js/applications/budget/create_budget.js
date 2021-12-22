$(document).ready(function(){
	refreshDatatable();
});


$(document).on('click','#datatable .btn-danger',function(){
	$.ajax({
		url		: 'budget/create_budget/action/unlock',
		data	: {'tbl':$(this).attr('data-value')},
		type	: 'POST',
		success	: function(msg){
            RefreshTable('#datatable', lang('datatable'));			
		}
	});
	return false;
});

$(document).on('click','#datatable .btn-success',function(){
	$.ajax({
		url		: 'budget/create_budget/action/lock',
		data	: {'tbl':$(this).attr('data-value')},
		type	: 'POST',
		success	: function(msg){
            RefreshTable('#datatable', lang('datatable'));			
		}
	});
	return false;
});

$('#form').submit(function(){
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
	return false;
});

$(document).on('click','.btn-input', '#datatable_additional .btn-popup', function(){
//	$('#form')[0].reset();
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
    $('#modal').modal('show');
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text( lang('add_new') );
 //       $('#id').val("");
    }
    return false;
});


