var xhr	= null;
function refreshDatatable() {
	var page = 'master_data/product/data';
    page 	+= '/'+$('#panel_kode_divisi').val();
    page 	+= '/'+$('#panel_kode_team').val();
    page 	+= '/'+$('#panel_kode_group').val();
    page 	+= '/'+$('#panel_kode_subgroup').val();
    oTable.fnReloadAjax(page);
	var page_additional = 'master_data/product/data_oi';
    page_additional 	+= '/'+$('#panel_kode_divisi').val();
    page_additional 	+= '/'+$('#panel_kode_team').val();
    page_additional 	+= '/'+$('#panel_kode_group').val();
    page_additional 	+= '/'+$('#panel_kode_subgroup').val();
    oTable_additional.fnReloadAjax(page_additional);
}
function disabled_group_product() {
	if($('#ot_oi option').length == 0) {
		$('#group_oi').removeAttr('disabled');
		$('#kode_subgroup_oi').removeAttr('disabled');
	} else {
		$('#group_oi').attr('disabled',true);
		$('#kode_subgroup_oi').attr('disabled',true);		
		if($('#group_oi').val() == "") {
			var id_produk	= $("#ot_oi option:first").val();
			$.ajax({
				url		: 'master_data/product/get_product_by_id',
				data	: {'id':id_produk},
				type	: 'POST',
				dataType: 'json',
				success	: function(response) {
					$('#group_oi').val(response.group);
					$('#kode_subgroup_oi').html(response.subgroup).val(response.kode_subgroup);
					get_produk_distributor();
				}
			});
		}
	}
}
function get_team(divisi,e) {
	var a;
	$.ajax({
		url			: 'master_data/product/get_team/' + e,
		type		: 'post',
		data		: {'divisi':divisi},
		dataType	: 'json',
		cache		: false,
		async		: false,
		success		: function(response) {
			if(e == 'panel') {
				$('#panel_kode_team').html(response.team);
				$('#panel_kode_group').html(response.group);
				$('#panel_kode_subgroup').html(response.subgroup);
			}
			else $('#kode_team').html(response.team);
		}
		
	});
}
function get_product_group() {
	var a;
	$.ajax({
		url			: 'master_data/product/get_product_group/',
		type		: 'post',
		data		: {'divisi':$('#panel_kode_divisi').val(),'team':$('#panel_kode_team').val()},
		dataType	: 'json',
		cache		: false,
		async		: false,
		success		: function(response) {
			$('#panel_kode_group').html(response.group);
			$('#panel_kode_subgroup').html(response.subgroup);
		}
		
	});
}
function get_product_subgroup() {
	var a;
	$.ajax({
		url			: 'master_data/product/get_product_subgroup/',
		type		: 'post',
		data		: {'divisi':$('#panel_kode_divisi').val(),'team':$('#panel_kode_team').val(),'group':$('#panel_kode_group').val()},
		dataType	: 'json',
		cache		: false,
		async		: false,
		success		: function(response) {
			$('#panel_kode_subgroup').html(response.subgroup);
		}
		
	});
}
function delete_data(e){
	var url	= 'master_data/product/delete_oi';
	if( $('#tab1').hasClass('active') ) {
		url = 'master_data/product/delete';
	}
    $.ajax({
        url         : url,
        data        : {'kode':e},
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
function get_produk_distributor() {
	var id		= $('#id_oi').val();
	var keyword	= $('#search_oi').val();
	var kode_subgroup	= $('#kode_subgroup_oi').val();
	var group			= $('#group_oi').val();
	var split			= group.split(':');
	var kode_group		= split[0];
	var ot_oi	= "";
	$('#ot_oi option').each(function(){
		if(ot_oi == "") ot_oi = $(this).attr('value');
		else ot_oi += ',' + $(this).attr('value');
	});
	if(xhr != null){
        xhr.abort();
    }
    xhr = $.ajax({
		url		: 'master_data/product/get_product_distributor',
		data	: {'id':id,'keyword':keyword,'kode_subgroup':kode_subgroup,'kode_group':kode_group,'ot_oi':ot_oi},
		type	: 'POST',
		success	: function (response) {
			xhr = null;
			$('#ot_distributor').html(response);
		}
	});
}
$('#kode_divisi').change(function(){
	if($(this).val() == "")
		$('#kode_team').html('<option value=""></option>');
	else
		get_team($(this).val(),'form');
});
function get_subgroup(kode,e) {
    $.ajax({
        url         : 'master_data/product/get_subgroup',
        data        : {'kode':kode},
        type        : 'POST',
        async		: false,
        cache		: false,
        success     : function( response ){
        	if(e == 'oi')
        		$('#kode_subgroup_oi').html(response);
        	else
        		$('#kode_subgroup').html(response);
        }
    });	
}
$('#kode_subgroup_oi').change(function(){
	get_produk_distributor();
});
$('#kode_distributor').change(function(){
    $.ajax({
        url         : 'master_data/product/get_branch',
        data        : {'kode':$(this).val()},
        type        : 'POST',
        async		: false,
        cache		: false,
        success     : function( response ){
        	$('#kode_branch').html(response);
        }
    });		
});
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
$('#form-import').submit(function(){
	$('#modal-import .alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').show().addClass('flash');	
    $('#modal-import .alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
    $.ajax({
        url         : $(this).attr('action'),
        data        : $(this).serialize(),
        type        : 'POST',
        dataType    : 'json',
        cache       : false,
        async       : false,
        success     : function(response){
            if(response.status == 'ok'){
                $('#modal-import .alert').removeClass('alert-warning').addClass('alert-success');
                $('#modal-import .alert .msg').text(response.message);
                $('#modal-import').modal('hide');
                $('#modal-dialog .modal-body').text(response.message);
                $('#modal-dialog').modal('show');
                RefreshTable('#datatable', lang('datatable'));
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
    var nama			= $('#nama_oi').val();
    var alias			= $('#alias').val();
    var group			= $('#group_oi').val();
    var kode_subgroup	= $('#kode_subgroup_oi').val();
    var transaction_by	= $('#transaction_by').val();
    var status	= "0";
    var ot_oi	= "";
    if( $('#status1_oi').is(':checked') ) {
    	status = "1";
    }
    $('#ot_oi option').each(function(){
		if(ot_oi == "") ot_oi = $(this).attr('value') + ":" + $(this).text();
		else ot_oi += '~|' + $(this).attr('value') + ":" + $(this).text();
	});
    $.ajax({
        url         : $(this).attr('action'),
        data        : {'id':id,'nama':nama,'group':group,'kode_subgroup':kode_subgroup,'status':status,'ot_oi':ot_oi,'alias':alias,'transaction_by':transaction_by},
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
	    }else{
	        $('#modal .modal-title').text( lang('edit') );
	        $.ajax({
	            url         : 'master_data/product/get_data',
	            data        : {'kode' : $(this).attr('data-value')},
	            type        : 'POST',
	            dataType    : 'json',
	            cache       : false,
	            async       : false,
	            success     : function(response){
	            	$('#id').val("1");
	            	$('#cur_kode').val(response.kode);
	            	$('#cur_kode_distributor').val(response.kode_distributor);
	                $('#kode').val(response.kode).attr('readonly',true);
	                $('#group').val(response.group);
	                $('#nama').val(response.nama);
	                $('#kode_distributor').val(response.kode_distributor);
	                $('#kode_branch').html(response.branch).val(response.kode_branch);
	                $('#kode_subgroup').html(response.subgroup).val(response.kode_subgroup);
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
			$('#group_oi').removeAttr('disabled');
			$('#kode_subgroup_oi').removeAttr('disabled').html('');
	    }else{
	        $('#modal .modal-title').text( lang('edit') );
	        $.ajax({
	            url         : 'master_data/product/get_data_oi',
	            data        : {'id' : $(this).attr('data-value')},
	            type        : 'POST',
	            dataType    : 'json',
	            cache       : false,
	            async       : false,
	            success     : function(response){
	            	$('#id_oi').val(response.id);
	                $('#nama_oi').val(response.nama);
	                $('#alias').val(response.alias);
	                $('#group_oi').val(response.group).attr('disabled',true);
	                $('#kode_subgroup_oi').html(response.subgroup).val(response.kode_subgroup).attr('disabled',true);
	                $('#ot_oi').html(response.ot_oi);
	                $('#transaction_by').val(response.transaction_by);
	                if(response.status == 0){
	                    $('#status0_oi').prop('checked',true);
	                }                
	            }
	        });
	    }
	    get_produk_distributor();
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
    serviceUrl: 'master_data/product/autocomplete_group',
    onSearchStart: function (query) {
    	$('#kode_subgroup').html('<option value=""></option>');    	
    },
    onSelect: function (suggestion) {
    	get_subgroup(suggestion.data);
    }
});
$('#group_oi').autocomplete({
    serviceUrl: 'master_data/product/autocomplete_group',
    onSearchStart: function (query) {
    	$('#kode_subgroup_oi').html('<option value=""></option>');
    },
    onSelect: function (suggestion) {
    	get_subgroup(suggestion.data,'oi');
    	get_produk_distributor();
    }
});
$('#group_oi').keyup(function(){
	if($(this).val() == "")
		get_produk_distributor();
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
	get_produk_distributor();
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
				get_produk_distributor();
				disabled_group_product();
			}
		}
		i++;
	});
});
$('.btn-transfer-delete').click(function(){
	var i = 0;
	$('#ot_oi option').each(function(){
		if($(this).is(':selected')) {
			$('#ot_distributor').append('<option value="'+$(this).attr('value')+'" title="'+$(this).attr('title')+'">'+$(this).text()+'</option>');
			$(this).remove();
			get_produk_distributor();
			disabled_group_product();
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
			get_produk_distributor();
			disabled_group_product();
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
			get_produk_distributor();
			disabled_group_product();
        } else {
        	opt_ot_oi_click = new Date().getTime();
        }
	}	
});
$('.datatable-tabs a').click(function(){
	if($(this).attr('href') == '#tab1') {
		$('.btn-import').show();
		$('.btn-export').addClass('hidden');
	} else {
		$('.btn-export').removeClass('hidden');
		$('.btn-import').hide();
	}
});