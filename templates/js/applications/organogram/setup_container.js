function get_team() {
	$.ajax({
		url			: 'organogram/setup_container/team',
		data		: {'kode_divisi':$('#kode_divisi').val()},
		type		: 'POST',
		cache		: false,
		async		: false,
		success		: function(response) {
			$('#kode_team').html(response);
		}
	});
}
function get_data(e) {
	if(e == 'loader') {
		$('.overlay-wrap').removeClass('hidden');
	}
	$.ajax({
		url			: 'organogram/setup_container/data',
		data		: {'kode_divisi':$('#kode_divisi').val(),'kode_team':$('#kode_team').val()},
		type		: 'POST',
		dataType	: 'json',
		cache		: false,
		async		: false,
		success		: function(response) {
			$('#tbody').html(response.table);
			$('#parent_id').html(response.option);
        	$('#chart').html("");
            if(response.diagram != "") {
	        	$("#org").html(response.diagram).jOrgChart({
	                chartElement : '#chart',
	                dragAndDrop  : true
	            });
            }
            if(e == 'loader') {
            	$('.overlay-wrap').addClass('hidden');
            }
		}
	});
}
function delete_data(e){
    $.ajax({
        url         : 'organogram/setup_container/delete',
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
function remove_organogram() {
	$.ajax({
        url         : 'organogram/setup_container/remove_organogram',
        data        : {'kode_divisi':$('#kode_divisi').val(), 'kode_team':$('#kode_team').val()},
        type        : 'POST',
        dataType    : 'json',
        success     : function( response ){
            $('#modal-confirm').modal('hide');
            $('#modal-dialog .modal-body').text(response.message);
            $('#modal-dialog').modal('show');
            get_data();
        }
	});
}
function clone_organogram(){
	if( $('#content-clone select').val() == $('#kode_team').val() ) {
		$('#modal-dialog .modal-body').html(lang('can_not_do_a_clone_on_the_same_team'));
		$('#modal-dialog').modal('show');
	} else {
		if($('#chart').html() != "") {
			$('#modal-dialog .modal-body').html(lang('organogram_not_empty'));
			$('#modal-dialog').modal('show');
		} else {
			$('.overlay-wrap').removeClass('hidden');
			$.ajax({
				url			: 'organogram/setup_container/clone_organogram/',
				data		: {
					'kode_team'			: $('#content-clone select').val(),
					'kode_team_clone'	: $('#kode_team').val(),
					'kode_divisi'		: $('#kode_divisi').val()
				},
				type		: 'post',
				success		: function(response) {
					$('#modal-dialog .modal-body').html(lang('organogram_successfully_cloned'));
					$('#modal-dialog').modal('show');					
					get_data();
					$('.overlay-wrap').addClass('hidden');
				}
			});	
		}
	}
}

$(document).ready(function(){
	get_data('loader');
	$('[data-toggle="popover"]').popover();
	$("#popover-clone").popover({
        html : true, 
        content: function() {
        	$('#content-clone select').html($('#kode_team').html());
        	return $("#content-clone").html();
        },
        title: function() {
        	return $(this).html();
        }
    });
});
$(document).on('click','.btn-clone',function(){
	$('#popover-clone').popover('hide');
	clone_organogram();
	return false;
});
$('#form').submit(function(){
	$('#modal .alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').show().addClass('flash');
    $('#modal .alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
    $.ajax({
        url         : $(this).attr('action'),
        data        : $(this).serialize() + "&kode_divisi=" + $('#kode_divisi').val() + "&kode_team=" + $('#kode_team').val(),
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
$('#level').change(function(){
	if($(this).val() == '9') {
	    $('#id_branch_oi').attr('required',true);
	    $('#id_branch_oi').parent().parent().show();
	} else {
	    $('#id_branch_oi').removeAttr('required').val('');
	    $('#id_branch_oi').parent().parent().hide();
	    $('#additional_branch').html('');
	}
});
$('#add_branch').click(function(){
	var konten = '<div class="item form-group">';
	konten	+= '<label class="control-label col-md-2 col-sm-3 col-xs-12"></label>';
	konten	+= '<div class="col-md-6 col-sm-6 col-xs-9">';
	konten	+= '<select class="form-control col-md-7 col-xs-12" name="id_branch_oi[]" required>';
	konten	+= $('#id_branch_oi').html();
	konten	+= '</select>';
	konten	+= '</div><div class="col-md-3 col-sm-3 col-xs-3">';
	konten	+= '<a href="javascript:;" class="btn btn-xs btn-danger remove_branch"><i class="fa fa-close"></i> '+lang('remove')+'</a>';
	konten	+= '</div></div>';
	$('#additional_branch').append(konten);
});
$(document).on('click','.remove_branch',function(){
	$(this).closest('.form-group').remove();
});
$(document).on('click','.btn-input',function(){
	$('#form')[0].reset();
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
    $('#modal').modal('show');
    $('#id_branch_oi').removeAttr('required').val('');
    $('#id_branch_oi').parent().parent().hide();
    $('#additional_branch').html('');
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text( lang('add_new') );
        $('#id').val("");
    }else{
        $('#modal .modal-title').text( lang('edit') );
        $.ajax({
            url         : 'organogram/setup_container/get_data',
            data        : {'id' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
                $('#id').val(response.id);
                $('#nama').val(response.nama);
                $('#level').val(response.level);
                if(response.level == '9') {
                	var id_branch_oi	= response.id_branch_oi.split(',');
            	    $('#id_branch_oi').attr('required',true).val(id_branch_oi[0]);
            	    $('#id_branch_oi').parent().parent().show();
            	    for(var i=1; i < id_branch_oi.length; i++) {
            	    	var konten = '<div class="item form-group">';
            	    	konten	+= '<label class="control-label col-md-2 col-sm-3 col-xs-12"></label>';
            	    	konten	+= '<div class="col-md-6 col-sm-6 col-xs-9">';
            	    	konten	+= '<select class="form-control col-md-7 col-xs-12 idb'+i+'" name="id_branch_oi[]" required>';
            	    	konten	+= $('#id_branch_oi').html();
            	    	konten	+= '</select>';
            	    	konten	+= '</div><div class="col-md-3 col-sm-3 col-xs-3">';
            	    	konten	+= '<a href="javascript:;" class="btn btn-xs btn-danger remove_branch"><i class="fa fa-close"></i> '+lang('remove')+'</a>';
            	    	konten	+= '</div></div>';
            	    	$('#additional_branch').append(konten);
            	    	$('#additional_branch select.idb' + i).val(id_branch_oi[i]);
            	    }
                }
                $('#parent_id').val(response.parent_id);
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
$('#btn-delete-organogram').click(function(){
    $('#modal-confirm .modal-body').text(lang('are_you_sure_to_remove_organogram') + '?');
    $('#modal-confirm').modal('show');
    $('#confirm-yes').attr('onclick','remove_organogram()');
	return false;
});