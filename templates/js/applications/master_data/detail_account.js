function refreshDatatable() {
	var page = 'master_data/detail_account/data';
    page 	+= '/'+$('#panel_branch').val();
	page 	+= '/'+$('#panel_kode_divisi').val();
    page 	+= '/'+$('#panel_kode_account').val();
    oTable.fnReloadAjax(page);
}

$(document).ready(function(){
	refreshDatatable();
});

$('#panel_branch').change(function(){
	refreshDatatable();
});

$('#panel_kode_divisi').change(function(){
	refreshDatatable();
});

$('#panel_kode_account').change(function(){
	refreshDatatable();
});

function delete_data(e){
    $.ajax({
        url         : 'master_data/detail_account/delete',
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


$(document).on('click','.btn-input', function(){
	$('#form')[0].reset();
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
    $('#modal').modal('show');
    $('#cost_center').attr("readonly", true)
    $('#entity').attr("readonly", true)
//    $('#gl_account').attr("readonly", true)
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text(lang('add_new') );
        $('#id').val("");
 //       $('#gl_account').val($('#panel_kode_account').val());
        $('#entity').val($('#panel_branch').val());
        $('#cost_center').val($('#panel_kode_divisi').val());

    }else{
        $('#modal .modal-title').text( lang('edit') );
        $.ajax({
            url         : 'master_data/detail_account/get_data',
            data        : {'id' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
            	$('#id').val(response.id);
            //    $('#gl_account').val(response.gl_account);
                $('#entity').val(response.entity);                
                $('#cost_center').val(response.cost_center);
                $('#item_name').val(response.item_name);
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
