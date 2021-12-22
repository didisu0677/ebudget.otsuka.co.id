function refreshDatatable() {
	var page = 'master_data/user_budget/data';
    page 	+= '/'+$('#panel_tahun').val();
    oTable.fnReloadAjax(page);
}

$('#panel_tahun').change(function(){
	refreshDatatable();
});

function delete_data(e){
    $.ajax({
        url         : 'master_data/user_budget/delete',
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
	refreshDatatable();
	
    $("#name").select2({
        placeholder: "Please Search and Select ..."
    });
    
    $("#account").select2({
        placeholder: "Please Search and Select ..."
    });
    
    $("#account_svc").select2({
        placeholder: "Please Search and Select ..."
    });
    
    $("#subaccount").select2({
        placeholder: "Please Search and Select ..."
    });
    
    $("#id_alokasi").select2({
        placeholder: "Please Search and Select ..."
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
        $('#name').attr('disabled',false);
        $('#password').attr('required',true);
        $('#username').attr('disabled',true);
        $('#cost_center').attr('disabled',true);
    //    $('#kode_divisi').attr('disabled',true);
        $('#id').val("");
        $("#account").select2("val", "");
        $("#subaccount").select2("val", "");
        $("#id_alokasi").select2("val", "");
    }else{
        $('#modal .modal-title').text( lang('edit') );
        $('#password').attr('placeholder',lang('empty_if_not_change')).removeAttr('required');
        $.ajax({
            url         : 'master_data/user_budget/get_data',
            data        : {'id' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
            	$('#id').val(response.id);
                $('#name').val(response.username).trigger('change')
                $('#name').val(response.username).attr('disabled',true);
                $('#cost_center').val(response.cost_center).attr('readonly',true);
             //   $('#kode_divisi').val(response.kode_divisi).attr('readonly',true);
                $('#username').val(response.username).attr('readonly',true);
                $('#id_group').val(response.id_group);
                $('#id_alokasi').val(response.id_alokasi).trigger('change');
                $('#tahun_budget').val(response.tahun_budget);
                $('#account').val(response.account).trigger('change');
                $('#subaccount').val(response.subaccount).trigger('change');	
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


$('#name').change(function(){
    $.ajax({
        url         : 'master_data/user_budget/get_userdetail',
        data        : {'username':$(this).val()},
        type        : 'POST',
        async		: false,
        cache		: false,
        success     : function( response ){
        	$('#username').html(response);
        	$('#cost_center').html(response);
        }
    });		
});

$('#btn-lock-selected').click(function(){
	$('#modal-confirm .modal-body').text(lang('are_you_sure_to_lock_all_user') + '?');
    $('#modal-confirm').modal('show');
    $('#confirm-yes').attr('onclick','lock_user()');
    return false;
});

function lock_user(){
    $.ajax({
        url         : 'master_data/user_budget/lock',
        data        : {'tahun' : $('#panel_tahun').val()},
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


$('#btn-unlock-selected').click(function(){
	$('#modal-confirm .modal-body').text(lang('are_you_sure_to_unlock_all_user') + '?');
    $('#modal-confirm').modal('show');
    $('#confirm-yes').attr('onclick','unlock_user()');
    return false;
});

function lock_user(){
    $.ajax({
        url         : 'master_data/user_budget/lock',
        data        : {'tahun' : $('#panel_tahun').val()},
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

function unlock_user(){
    $.ajax({
        url         : 'master_data/user_budget/unlock',
        data        : {'tahun' : $('#panel_tahun').val()},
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
