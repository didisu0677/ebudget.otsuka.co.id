function refreshDatatable() {
	var page = 'documents/remindervmr/data';
    page 	+= '/'+$('#panel_jenis_vehicle').val();
    oTable.fnReloadAjax(page);
}

var emailatasan = '';
function delete_data(e){
    $.ajax({
        url         : 'documents/remindervmr/delete',
        data        : {'kode':e},
        type        : 'POST',
        dataType    : 'json',
        async		: false,
        cache		: false,
        success     : function( response ){
            if(response.status == 'ok'){
                RefreshTable('#datatable', lang('datatable'));
                update_parent_dropdown();
            }
            $('#modal-confirm').modal('hide');
            $('#modal-dialog .modal-body').text(response.message);
            $('#modal-dialog').modal('show');
        }
    });
}

$('#panel_jenis_vehicle').change(function(){
	refreshDatatable();
});

function update_parent_dropdown() {
    $.ajax({
        url         : 'documents/remindervmr/get_parent',
        async		: false,
        cache		: false,
        success     : function( response ){
        	$('#kode_parent').html(response);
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

$( document ).ready(function() {
    $(".datepicker").datepicker({ 
        format: 'dd-mm-yyyy'
    });
//    $(".datepicker").on("change", function () {
 //       var fromdate = $(this).val();
 //   });
}); 

//$(document).ready(function(){
//    $('.datepicker').datepicker({
//        format  : 'dd-mm-yyyy'
//    });
//});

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
                update_parent_dropdown();
            }else{
                $('#modal .alert').removeClass('alert-warning').addClass('alert-danger');
                $('#modal .alert .msg').text(response.message);
            }
        }
    });
	return false;
});
$(document).on('click','.btn-input', '#datatable_additional .btn-popup', function(){
	$('#form')[0].reset();
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
    $('#modal').modal('show');
    $('#edit_ve_emailatasan-list').html('');
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text( lang('add_new') );
        $('#ve_key_string').removeAttr('readonly');
        $('#id').val("");
    }else{
        $('#modal .modal-title').text( lang('edit') );
        $.ajax({
            url         : 'documents/remindervmr/get_data',
            data        : {'id' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
            	$('#id').val(response.id);
                $('#ve_key_string').val(response.ve_key_string).attr('readonly',true);
                $('#ve_desc').val(response.ve_desc).attr('readonly',true);
                $('#ve_year').val(response.ve_year).attr('readonly',true);
                $('#ve_user').val(response.ve_user).attr('readonly',true);
                $('#ve_nmuser').val(response.ve_nmuser).attr('readonly',true);
                $('#ve_simdate').val(response.ve_simdate);
                $('#ve_ownershipdate').val(response.ve_ownershipdate);
                $('#ve_email').val(response.ve_email);
                $('#ve_emailatasan').val(response.ve_emailatasan);

                
//                $class_list=response.ve_emailatasan;  
                
//                var emailatasan =  $class_list.split(',') ;
//                $.each(emailatasan,function(e,d){
//                	if(e == 0){
//                        $('#ve_emailatasan').val(d);
//                	} else {
//                		emailatasan = $('#ve_emailatasan').html();
//                		var konten  = '<div class="item form-group">';
//                		konten += '<label class="control-label col-md-3 col-sm-4 col-xs-12"></label><div class="col-md-6 col-sm-6 col-xs-10">';
//                		konten += '<input class="form-control col-md-7 col-xs-12 ve_emailatasan'+d+'" name="ve_emailatasan[]" required>'+emailatasan+'</div>';
//                		konten += '<div class="col-md-2 col-sm-2 col-xs-2"><a href="javascript:;" class="btn btn-xs btn-danger remove-employee"><i class="fa fa-close"></i> '+lang('remove')+'</a>';
//                		konten += '</div></div>';
//                		$('#edit_ve_emailatasan-list').append(konten);
//            			$('.ve_emailatasan'+d).val(d);           
            			
//                	}
//                });
                
                
                if(response.status == 0){
                    $('#status0').prop('checked',true);
                }  
            }
        });
    }
    return false;
});


$('#edit_add-ve_emailatasan').click(function(){
	emailatasan = $('#ve_emailatasan').html();
	var konten  = '<div class="item form-group">';
	konten += '<label class="control-label col-md-3 col-sm-4 col-xs-12"></label><div class="col-md-6 col-sm-6 col-xs-6">';
	konten += '<input class="form-control col-md-7 col-xs-12 ve_emailatasan" name="ve_emailatasan[]" required>'+emailatasan+'</div>';
	konten += '<div class="col-md-2 col-sm-2 col-xs-2"><a href="javascript:;" class="btn btn-xs btn-danger remove-employee"><i class="fa fa-close"></i> '+lang('remove')+'</a>';
	konten += '</div></div>';
	$('#edit_ve_emailatasan-list').append(konten);
});

$(document).on('click','.remove-employee',function(){
	$(this).parent().parent().remove();
});

$(document).on('click','.btn-delete',function(){
    $('#modal-confirm .modal-body').text(lang('are_you_sure_to_delete_this_data'));
    $('#modal-confirm').modal('show');
    $('#confirm-yes').attr('onclick','delete_data("'+$(this).attr("data-value")+'")');
	return false;
});