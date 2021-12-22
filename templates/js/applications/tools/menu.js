function get_data() {
	$.ajax({
		url			: 'tools/menu/data',
		dataType	: 'json',
		success		: function(response) {
			$('tbody').html(response.table);
			$('#parent_id').html(response.option);
            $('#chk_all').prop('checked',false);
		}
	});
}
function delete_data(e){
    $.ajax({
        url         : 'tools/menu/delete',
        data        : {'id':e},
        type        : 'POST',
        dataType    : 'json',
        success     : function( response ){
            if(response.status == 'ok'){
            	get_data();
            }
            $('#modal-confirm').modal('hide');
            $('#modal-dialog .modal-body').text(response.message);
            $('#modal-dialog').modal('show');
        }
    });
}
$(document).ready(function(){
	get_data();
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
                get_data();
            }else{
                $('#modal .alert').removeClass('alert-warning').addClass('alert-danger');
                $('#modal .alert .msg').text(response.message);
            }
        }
    });
	return false;
});
$(document).on('click','.btn-input',function(){
	$('#form')[0].reset();
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
    $('#modal').modal('show');
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text( lang('add_new') );
        $('#id').val("");
    }else{
        $('#modal .modal-title').text( lang('edit') );
        $.ajax({
            url         : 'tools/menu/get_data',
            data        : {'id' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
                $('#id').val(response.id);
                $('#nama').val(response.nama);
                $('#parent_id').val(response.parent_id);
                $('#target').val(response.target);
                $('#urutan').val(response.urutan);
                if(response.akses_input == 1){
                    $('#akses_input').prop('checked',true);
                }
                if(response.akses_edit == 1){
                    $('#akses_edit').prop('checked',true);
                }
                if(response.akses_delete == 1){
                    $('#akses_delete').prop('checked',true);
                }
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