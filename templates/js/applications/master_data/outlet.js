var xhr			= null;
var url_import	= 'master_data/outlet/import';
function delete_data(e){
	var url	= 'master_data/outlet/delete_oi';
	if( $('#tab1').hasClass('active') ) {
		url = 'master_data/outlet/delete';
	}
    $.ajax({
        url         : url,
        data        : {'id':e},
        type        : 'POST',
        dataType    : 'json',
        success     : function( response ){
            if(response.status == 'ok'){
            	if( $('#tab1').hasClass('active') ) {
            		RefreshTable('#datatable', lang('datatable'));
            	} else {
            		RefreshTable_additional('#datatable_additional', lang('datatable_additional'));
            	}
            }
            $('#modal-confirm').modal('hide');
            $('#modal-dialog .modal-body').text(response.message);
            $('#modal-dialog').modal('show');
        }
    });
}
function merge_data(e){
	var url	= 'master_data/outlet/merge';
    $.ajax({
        url         : url,
        data        : {'id':e},
        type        : 'POST',
        dataType    : 'json',
        success     : function( response ){
            if(response.status == 'ok'){
        		RefreshTable('#datatable', lang('datatable'));
        		RefreshTable_additional('#datatable_additional', lang('datatable_additional'));
            }
            $('#modal-confirm').modal('hide');
            $('#modal-dialog .modal-body').text(response.message);
            $('#modal-dialog').modal('show');
        }
    });
}
$('#kode_distributor').change(function(){
    $.ajax({
        url         : 'master_data/outlet/get_branch',
        data        : {'kode':$(this).val()},
        type        : 'POST',
        async		: false,
        cache		: false,
        success     : function( response ){
        	$('#kode_branch').html(response);
        	$('#group').val('');
        	$('#group').autocomplete({
        	    serviceUrl: 'master_data/outlet/autocomplete_group?dis=' + $('#kode_distributor').val(),
        	    onSelect: function (suggestion) {}
        	});
        }
    });		
});
$('#kode_channel').change(function(){
    $.ajax({
        url         : 'master_data/outlet/get_sub_channel',
        data        : {'kode':$(this).val()},
        type        : 'POST',
        success     : function( response ){
        	$('#kode_sub_channel').html(response);
        }
    });		
});
function disabled_branch() {
	if($('#ot_oi option').length == 0) {
		$('#id_branch_oi').removeAttr('disabled');
	} else {
		$('#id_branch_oi').attr('disabled',true);		
		if($('#id_branch_oi').val() == "") {
			var id_outlet	= $("#ot_oi option:first").val();
			$.ajax({
				url		: 'master_data/outlet/get_outlet_by_id',
				data	: {'id':id_outlet},
				type	: 'POST',
				dataType: 'json',
				success	: function(response) {
					$('#id_branch_oi').val(response);
					get_outlet_distributor();
				}
			});
		}
	}
}

function get_outlet_distributor() {
	var id		= $('#id_oi').val();
	var keyword	= $('#search_oi').val();
	var branch	= $('#id_branch_oi').val();
	var ot_oi	= "";
	$('#ot_oi option').each(function(){
		if(ot_oi == "") ot_oi = $(this).attr('value');
		else ot_oi += ',' + $(this).attr('value');
	});
	if(xhr != null){
        xhr.abort();
    }
    xhr = $.ajax({
		url		: 'master_data/outlet/get_outlet_distributor',
		data	: {'id':id,'keyword':keyword,'id_branch_oi':branch,'ot_oi':ot_oi},
		type	: 'POST',
		success	: function (response) {
			xhr = null;
			$('#ot_distributor').html(response);
		}
	});
}
$(document).ready(function(){
	$('#btn-delete-selected').click(function(){
        var id = '';
        var jumlah = 0;
        if( $('#tab1').hasClass('active') ) {
	        $('.chk:checked').each(function(){
	            if(id) id += ',' + $(this).val();
	            else id += $(this).val();
	        });
	        jumlah = $('.chk:checked').length;
        } else {
        	$('.chk_additional:checked').each(function(){
	            if(id) id += ',' + $(this).val();
	            else id += $(this).val();
	        });
	        jumlah = $('.chk_additional:checked').length;
        }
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
$('.btn-merge').click(function(){
    var id = '';
    var jumlah = 0;
    var first_branch 	= '';
    var last_branch		= '';
    var i = 0;
	$('.chk_additional:checked').each(function(){
		if(i == 0) {
			first_branch = $(this).closest('tr').find('td:nth-child(5)').text();
			last_branch = $(this).closest('tr').find('td:nth-child(5)').text();
		} else {
			if($(this).closest('tr').find('td:nth-child(5)').text() != last_branch) {
				last_branch = $(this).closest('tr').find('td:nth-child(5)').text();				
			}
		}
        if(id) id += ',' + $(this).val();
        else id += $(this).val();
        i++;
    });
	if(first_branch == last_branch) {
	    jumlah = $('.chk_additional:checked').length;
	    if(jumlah == 0 || jumlah == 1){
	    	$('#modal-dialog .modal-body').text(lang('must_be_at_least_2_data_selected'));
	        $('#modal-dialog').modal('show');
	    }else{
	        $('#modal-confirm .modal-body').text( jumlah + ' ' + lang('datas_selected') + ', ' + lang('are_you_sure_to_merge_the_selected_data') + '?');
	        $('#modal-confirm').modal('show');
	        $('#confirm-yes').attr('onclick','merge_data(\''+id+'\')');
	    }
	} else {
    	$('#modal-dialog .modal-body').text(lang('must_be_in_the_same_branch'));
        $('#modal-dialog').modal('show');
	}
    return false;
});
$('#form-import').submit(function(){
	$('#modal-import .alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').show().addClass('flash');	
    $('#modal-import .alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
    $.ajax({
        url         : url_import,
        data        : $(this).serialize(),
        type        : 'POST',
        dataType    : 'json',
        cache       : false,
        async       : false,
        success     : function(response){
            if(response.status == 'ok'){
                $('#modal-import .alert').removeClass('alert-warning').addClass('alert-success');                
                if(url_import == 'master_data/outlet/import') {
                	$('#modal-import .alert .msg').text(response.message);
                    $('#modal-import').modal('hide');
                    $('#modal-dialog .modal-body').html(response.message);
                    $('#modal-dialog').modal('show');
                	RefreshTable('#datatable', lang('datatable'));
                } else {
                	$('#modal-import .alert').hide();
                    $('#modal-import').modal('hide');
                    $('#modal-dialog .modal-body').html(response.message);
                    $('#modal-dialog').modal('show');
                	RefreshTable_additional('#datatable_additional', lang('datatable_additional'));
                }
            }else{
                $('#modal-import .alert').removeClass('alert-warning').addClass('alert-danger');
                $('#modal-import .alert .msg').text(response.message);
            }
        }, error	: function(xhr) {
        	$('#modal-import .alert').removeClass('alert-warning').addClass('alert-danger');
            $('#modal-import .alert .msg').text(lang('timeout'));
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
$('#form_oi').submit(function(){
	$('#modal_oi .alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').show().addClass('flash');	
    $('#modal_oi .alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
    var id				= $('#id_oi').val();
    var outlet			= $('#outlet_oi').val();
    var alamat			= $('#alamat_oi').val();
    var id_branch_oi	= $('#id_branch_oi').val();
    var status			= "0";
    var ot_oi			= "";
    if( $('#status1_oi').is(':checked') ) {
    	status = "1";
    }
    $('#ot_oi option').each(function(){
		if(ot_oi == "") ot_oi = $(this).attr('value') + ":" + $(this).text();
		else ot_oi += '~|' + $(this).attr('value') + ":" + $(this).text();
	});
    $.ajax({
        url         : $(this).attr('action'),
        data        : {'id':id,'id_branch_oi':id_branch_oi,'outlet':outlet,'alamat':alamat,'status':status,'ot_oi':ot_oi},
        type        : 'POST',
        dataType    : 'json',
        cache       : false,
        async       : false,
        success     : function(response){
            if(response.status == 'ok'){
                $('#modal_oi .alert').removeClass('alert-warning').addClass('alert-success');
                $('#modal_oi .alert .msg').text(response.message);
                $('#modal_oi').modal('hide');
                $('#modal-dialog .modal-body').text(response.message);
                $('#modal-dialog').modal('show');
                RefreshTable_additional('#datatable_additional', lang('datatable_additional'));
            }else{
                $('#modal_oi .alert').removeClass('alert-warning').addClass('alert-danger');
                $('#modal_oi .alert .msg').text(response.message);
            }
        }
    });
	return false;
});
$(document).on('click','.btn-input',function(){
	if( $('#tab1').hasClass('active') ) {
		$('#form')[0].reset();
	    $('#modal .alert').hide();
	    $('#modal #form-button').hide();
	    $('#modal').modal('show');
	    if( $(this).attr('data-value') == 0 ){
	        $('#modal .modal-title').text( lang('add_new') );
	        $('#kode').removeAttr('readonly');
	        $('#kode_subgroup').html('<option value=""></option>');
	        $('#kode_branch').html('<option value=""></option>');
	        $('#id').val("");
	        $('#id_parent').val('');
	    }else{
	        $('#modal .modal-title').text( lang('edit') );
	        $.ajax({
	            url         : 'master_data/outlet/get_data',
	            data        : {'id' : $(this).attr('data-value')},
	            type        : 'POST',
	            dataType    : 'json',
	            cache       : false,
	            async       : false,
	            success     : function(response){
	            	$('#id').val(response.id);
	                $('#kode').val(response.kode).attr('readonly',true);
	                $('#group').val(response.group);
	                $('#outlet').val(response.outlet);
	                $('#alamat').val(response.alamat);
	                $('#telepon').val(response.telepon);
	                $('#area').val(response.area);
	                $('#npwp').val(response.npwp);
	                $('#kode_pos').val(response.kode_pos);
	                $('#kode_distributor').val(response.kode_distributor);
	                $('#kode_channel').val(response.kode_channel);
	                $('#kode_sub_channel').html(response.sub_channel).val(response.kode_sub_channel);
	                $('#kode_branch').html(response.branch).val(response.kode_branch);
	                $('#parent').val(response.parent);
	                $('#id_parent').val(response.id_parent);
	                if(response.status == 0){
	                    $('#status0').prop('checked',true);
	                }                
	            }
	        });
	    }
    } else {
		$('#form_oi')[0].reset();
	    $('#modal_oi .alert').hide();
	    $('#modal_oi #form-button').hide();
	    $('#modal_oi').modal('show');
	    if( $(this).attr('data-value') == 0 ){
	        $('#modal_oi .modal-title').text( lang('add_new') );
	        $('#id_oi').val("");
	        $('#ot_oi').html('');
			$('#id_branch_oi').removeAttr('disabled').val('');
	    }else{
	        $('#modal .modal-title').text( lang('edit') );
	        $.ajax({
	            url         : 'master_data/outlet/get_data_oi',
	            data        : {'id' : $(this).attr('data-value')},
	            type        : 'POST',
	            dataType    : 'json',
	            cache       : false,
	            async       : false,
	            success     : function(response){
	            	$('#id_oi').val(response.id);
	                $('#outlet_oi').val(response.outlet);
	                $('#alamat_oi').val(response.alamat);
	                $('#ot_oi').html(response.ot_oi);
	    			$('#id_branch_oi').attr('disabled',true).val(response.id_branch_oi);
	                if(response.status == 0){
	                    $('#status0_oi').prop('checked',true);
	                }                
	            }
	        });
	    }
	    get_outlet_distributor();
    }
    return false;
});
$("#file-upload").fileupload({
	dataType: 'text',
    autoUpload: false,
    acceptFileTypes: /(\.|\/)(csv)$/i,
    maxFileSize: 10000000000000
}).on('fileuploadadd', function(e, data) {
    data.process();
}).on('fileuploadprocessalways', function (e, data) {
    if (data.files.error) {
        data.abort();
        alert(lang('allowed_file') + ' : csv');
    } else {
        data.submit();
    }
}).on('fileuploadprogressall', function (e, data) {
    var progress = parseInt(data.loaded / data.total * 100, 10);
	$('#btn-upload').text(progress + "%").attr('disabled',true);
	$('#send-import').attr('disabled',true);
}).on('fileuploaddone', function (e, data) {
    $('#btn-upload').text(lang('upload')).removeAttr('disabled');
	$('#send-import').removeAttr('disabled');
    $('#link_file').val(data.result);
    var base = new String(data.result).substring(data.result.lastIndexOf('/') + 1); 
    if(base.lastIndexOf("__") != -1)
        base = base.substring(base.lastIndexOf("__") + 2);
    $('#nama_file').val(base);
}).on('fileuploadfail', function (e, data) {
    alert('File upload failed.');
}).on('fileuploadalways', function() {
});
$('.btn-import').click(function(){
	$('#form-import')[0].reset();
    $('#btn-upload').text(lang('upload')).removeAttr('disabled');
	$('#send-import').removeAttr('disabled');
    $('#modal-import .alert').hide();
    $('#modal-import').modal('show');	
});
$(document).on('click','.btn-delete',function(){
    $('#modal-confirm .modal-body').text(lang('are_you_sure_to_delete_this_data'));
    $('#modal-confirm').modal('show');
    $('#confirm-yes').attr('onclick','delete_data("'+$(this).attr("data-value")+'")');
	return false;
});
$('#group').autocomplete({
    serviceUrl: 'master_data/outlet/autocomplete_group?dis=' + $('#kode_distributor').val(),
    onSelect: function (suggestion) {}
});
$('#parent').autocomplete({
    serviceUrl: 'master_data/outlet/autocomplete_parent',
    onSearchStart: function (query) {
    	$('#id_parent').val('');    	
    },
    onSelect: function (suggestion) {
    	$('#id_parent').val(suggestion.data);
    }
});
$('#chk_all_additional').click(function(){
    if (this.checked) {
    	$('.chk_additional').each(function(){
        	$(this).prop('checked', true);
        	$(this).parent().parent().addClass('checked');
    	});
    } else {
    	$('.chk_additional').each(function(){
        	$(this).prop('checked', false);
        	$(this).parent().parent().removeClass('checked');
    	});
    }
});
$(document).on('click','.chk_additional',function(){
	if(this.checked) {
		$(this).parent().parent().addClass('checked');
	} else {
		$(this).parent().parent().removeClass('checked');
	}
	if ($('.chk_additional:checked').length == $('.chk_additional').length) {
		$('#chk_all_additional').prop('checked',true);
    } else {
    	$('#chk_all_additional').prop('checked',false);
    }
});
$('#search_oi').keyup(function(){
	get_outlet_distributor();
});
$('.btn-transfer-add').click(function(){
	var all = true;
	if($('#ot_oi option').length == 0) all = false;
	var i = 0;
	$('#ot_distributor option').each(function(){
		if($(this).is(':selected')) {
			if(all == true || (all == false && i == 0) ) {
				$('#ot_oi').append('<option value="'+$(this).attr('value')+'" title="'+$(this).attr('title')+'">'+$(this).text()+'</option>');
				$(this).remove();
				get_outlet_distributor();
				disabled_branch();
			}
		}
		i++;
	});
});
$('.btn-transfer-delete').click(function(){
	var nip = "";
	var i = 0;
	$('#ot_oi option').each(function(){
		if($(this).is(':selected')) {
			$('#ot_distributor').append('<option value="'+$(this).attr('value')+'" title="'+$(this).attr('title')+'">'+$(this).text()+'</option>');
			$(this).remove();
			get_outlet_distributor();
			disabled_branch();
		}
		i++;
	});
});
var opt_ot_distributor_click = 0;
$(document).on('click','#ot_distributor option',function(){
	if(opt_ot_distributor_click == 0) { 
		opt_ot_distributor_click = new Date().getTime();;
	} else {
		if(((new Date().getTime())-opt_ot_distributor_click) < 300) {
			$('#ot_oi').append('<option value="'+$(this).attr('value')+'" title="'+$(this).attr('title')+'">'+$(this).text()+'</option>');
			$(this).remove();
			opt_ot_distributor_click = 0;
			get_outlet_distributor();
			disabled_branch();
        } else {
        	opt_ot_distributor_click = new Date().getTime();
        }
	}	
});
var opt_ot_oi_click = 0;
$(document).on('click','#ot_oi option',function(){
	if(opt_ot_oi_click == 0) { 
		opt_ot_oi_click = new Date().getTime();;
	} else {
		if(((new Date().getTime())-opt_ot_oi_click) < 300) {
			$('#ot_distributor').append('<option value="'+$(this).attr('value')+'" title="'+$(this).attr('title')+'">'+$(this).text()+'</option>');
			$(this).remove();
			opt_ot_oi_click = 0;
			get_outlet_distributor();
			disabled_branch();
        } else {
        	opt_ot_oi_click = new Date().getTime();
        }
	}	
});
$('.datatable-tabs a').click(function(){
	if($(this).attr('href') == '#tab1') {
//		$('.btn-import').show();
		$('.btn-merge').addClass('hidden');
		$('.btn-export').addClass('hidden');
		url_import	= 'master_data/outlet/import';
	} else {
//		$('.btn-import').hide();
		$('.btn-merge').removeClass('hidden');
		$('.btn-export').removeClass('hidden');
		url_import	= 'master_data/outlet/import_oi';
	}
});
$('#id_branch_oi').change(function(){
	get_outlet_distributor();
});