var employee = '';

function delete_data(e){
    $.ajax({
        url         : 'master_data/subaccount/delete',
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
       //         update_parent_dropdown();
            }else{
                $('#modal .alert').removeClass('alert-warning').addClass('alert-danger');
                $('#modal .alert .msg').text(response.message);
            }
        }
    });
	return false;
});


$(document).on('click','.btn-input', '#datatable_additional .btn-popup', function(){
	$('#employee-list').html('');
	$('#form')[0].reset();
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
    $('#modal').modal('show');
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text( lang('add_new') );
     //   $('#noaccount').removeAttr('readonly');
        $('#id').val("");
    }else{
        $('#modal .modal-title').text( 'edit aaa' );
        $.ajax({
            url         : 'master_data/subaccount/get_data',
            data        : {'id' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
            	$('#id').val(response.id);
                $('#subaccount_code').val(response.subaccount_code);
                $('#subaccount_desc').val(response.subaccount_desc);
                $('#prsn_aloc').val(response.qty);
                $('#bisunit').val(response.bisunit);
            	$('#nip').html(response.employee);
                employee = response.employee;
                if(response.status == 0){
                    $('#status0').prop('checked',true);
                }         
            	var z = 1;
            	$.each(response.detail,function(e,d){
            		if(z == 1) {
            			$('#nip').val(d.nip);
            			$('.jml').val(d.qty);
            		} else {
            			var konten  = '<div class="item form-group">';
            			konten += '<label class="control-label col-md-2 col-sm-3 col-xs-12"></label><div class="col-md-5 col-sm-5 col-xs-5">';
            			konten += '<select class="form-control col-md-7 col-xs-12 idx-'+z+'" name="nip[]" required>'+employee+'</select></div>';            			konten += '<div class="col-md-2 col-sm-2 col-xs-2"><input type="text" name="jml[]" class="form-control col-md-7 col-xs-12 jml" autocomplete="off" value="'+d.qty+'" placeholder="'+'% alocation'+'" required />';
            			konten += '</div><div class="col-md-2 col-sm-2 col-xs-2"><a href="javascript:;" class="btn btn-xs btn-danger remove-employee"><i class="fa fa-close"></i> '+lang('remove')+'</a>';
            			konten += '</div></div>';
            			$('#employee-list').append(konten);
            			$('.idx-'+z).val(d.nip);
            		}
            		z++;
            	});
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


$('#add-employee').click(function(){
	var konten  = '<div class="item form-group">';
	konten += '<label class="control-label col-md-2 col-sm-3 col-xs-12"></label><div class="col-md-5 col-sm-5 col-xs-5">';
	konten += '<select class="form-control col-md-7 col-xs-12" name="nip[]" required>'+employee+'</select></div>';
	konten += '<div class="col-md-2 col-sm-2 col-xs-2"><input type="text" name="jml[]" class="form-control col-md-7 col-xs-12 jml" autocomplete="off" placeholder="'+'% alocation'+'" required />';
	konten += '</div><div class="col-md-2 col-sm-2 col-xs-2"><a href="javascript:;" class="btn btn-xs btn-danger remove-employee"><i class="fa fa-close"></i> '+lang('remove')+'</a>';
	konten += '</div></div>';
	$('#employee-list').append(konten);
});

$(document).on('click','.remove-employee',function(){
	$(this).parent().parent().remove();
});
