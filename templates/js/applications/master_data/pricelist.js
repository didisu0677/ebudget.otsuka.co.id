function delete_data(e){
    $.ajax({
        url         : 'master_data/pricelist/delete',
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
$(document).on('click','.btn-input',function(){
	$('#form')[0].reset();
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
    $('#modal').modal('show');
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text( lang('add_new') );
        $('#produk').removeAttr('readonly');
        $('#id').val("");
        $('#id_produk_oi').val("");
        $('#result').html('');
    }else{
        $('#modal .modal-title').text( lang('edit') );
        $.ajax({
            url         : 'master_data/pricelist/get_data',
            data        : {'id' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
            	$('#id').val(response.id);
                $('#produk').val(response.kode_produk+':'+response.nama_produk).attr('readonly',true);
                $('#id_produk_oi').val(response.id_produk_oi);
                get_pricelist();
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
$('#produk').autocomplete({
    serviceUrl: 'master_data/pricelist/autocomplete_product',
    noCache : true,
    onSearchStart: function (query) {
    	$('#id_produk_oi').val('0');
    	$('#result').html('');
    },
    onSelect: function (suggestion) {
    	$('#id_produk_oi').val(suggestion.data);
    	get_pricelist();
    }
});
function get_pricelist() {
	$.ajax({
		url		: 'master_data/pricelist/get_pricelist',
		data	: {'id_pricelist':$('#id').val(),'id_produk_oi':$('#id_produk_oi').val()},
		type	: 'POST',
		success	: function(response) {
			$('#result').html(response);
			$('.money').mask('000,000,000,000,000', {reverse: true});
		}
	});
}
$(document).on('focus','.datepicker',function(){
	$(this).datepicker({
		format : 'dd/mm/yyyy'
	});
});
$('.money').mask('000,000,000,000.000', {reverse: true});