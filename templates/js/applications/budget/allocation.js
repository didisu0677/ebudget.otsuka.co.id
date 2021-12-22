function delete_data(e){
    $.ajax({
        url         : 'budget/allocation/delete',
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
    $('#loader').hide();
    $("#kode_divisi").select2({
        placeholder: "Please Search and Select ..."
    });
    
    $("#sub_account").select2({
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
$(document).on('click','.btn-input',function(){
    $('#kode_divisi').val(0).trigger('change');
    $('#sub_account').val(0).trigger('change');
	$('#form')[0].reset();
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
	$('#btn-alocation').addClass('hidden');
    $('#modal').modal('show');
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text('add_new || allocation proses');
        $('#id').val("");
     }else{
        $('#modal .modal-title').text( 'edit || allocation proses' );
    	$('#btn-alocation').removeClass('hidden');
        $.ajax({
            url         : 'budget/allocation/get_data',
            data        : {'id' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
            	$('#id').val(response.id);
                $('#kode_proses').val(response.kode_proses);
                $('#nama').val(response.nama);
                $('#kode_divisi').val(response.kode_divisi).trigger('change');
                $('#sub_account').val(response.sub_account).trigger('change');
                $('#tahun').val(response.tahun);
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

$('#btn-alocation').click(function(){
//	alert('sucess');
	alocation_process();
	return false ;
});

$('#btn-alocation-cimload').click(function(){
//	alert('sucess');
	alocation_process_cimload();
	return false ;
});



function alocation_process() {
    $('#btn-alocation').attr('disabled',true);
    $('#loader').show();
	var sub_account ='';
	$.ajax({
        url         : 'budget/allocation/alocation_process',
		data		: {'kode_proses' : $('#kode_proses').val(),'tahun' : $('#tahun').val(), 'cost_center' : $('#kode_divisi').val(),'sub_account' : $('#sub_account').val()},
        type        : 'POST',
        dataType    : 'json',
        cache		: false,
        async		: false,
        success     : function( response ){
            if(response.status == 'ok'){
	            $('#modal .alert').removeClass('alert-warning').addClass('alert-success');
	            $('#modal .alert .msg').text(response.message);
	            $('#modal').modal('hide');
	            $('#modal-dialog .modal-body').text(response.message);
	            $('#modal-dialog').modal('show');
	            $('#loader').hide();
	        	$('#btn-alocation').removeAttr('disabled');
                RefreshTable('#datatable', lang('datatable'));
            }             
        }   
	});
}

function alocation_process_cimload() {
    $('#btn-alocation-cimload').attr('disabled',true);
    $('#loader').show();
	$.ajax({
        url         : 'budget/allocation/alocation_budget_cimload',
		data		: {'kode_proses' : $('#kode_proses').val(),'tahun' : $('#tahun').val(), 'cost_center' : $('#kode_divisi').val(),'sub_account' : $('#sub_account').val()},
        type        : 'POST',
        dataType    : 'json',
        cache		: false,
        async		: false,
        success     : function( response ){
            if(response.status == 'ok'){
	            $('#modal .alert').removeClass('alert-warning').addClass('alert-success');
	            $('#modal .alert .msg').text(response.message);
	            $('#modal').modal('hide');
	            $('#modal-dialog .modal-body').text(response.message);
	            $('#modal-dialog').modal('show');
	            $('#loader').hide();
	        	$('#btn-alocation-cimload').removeAttr('disabled');
                RefreshTable('#datatable', lang('datatable'));
            }             
        }   
	});
}