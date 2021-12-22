var br 		= '';
var team	= '';
function refreshDatatable() {
	var page = 'master_data/region/data';
    page 	+= '/'+$('#panel_kode_divisi').val();
    oTable.fnReloadAjax(page);
}
function delete_data(e){
    $.ajax({
        url         : 'master_data/region/delete',
        data        : {'kode':e},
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
	get_branch('all');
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
    var id				= $('#id').val();
    var kode			= $('#kode').val();
    var region			= $('#region').val();
    var kode_divisi		= $('#kode_divisi').val();
    var status			= "0";
    var ot_oi			= "";
    if( $('#status1_oi').is(':checked') ) {
    	status = "1";
    }
    $('#br_selected option').each(function(){
		if(ot_oi == "") ot_oi = $(this).attr('value') + ":" + $(this).text() + ":";
		else ot_oi += '~|' + $(this).attr('value') + ":" + $(this).text() + ":";
	});
    $('.additional_team').each(function(){
    	var id_branch = $(this).parent().parent().find('.additional_branch').val();
    	var nm_branch = $(this).parent().parent().find('.additional_branch option:selected').text();
		if(ot_oi == "") ot_oi = id_branch + ":" + nm_branch + ":" + $(this).val();
		else ot_oi += '~|' + id_branch + ":" + nm_branch + ":" + $(this).val();
    })
    $.ajax({
        url         : $(this).attr('action'),
        data        : {'id':id,'kode':kode,'region':region,'kode_divisi':kode_divisi,'status':status,'branch':ot_oi},
        type        : 'POST',
        dataType    : 'json',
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
    $('#br_list,#br_selected,#additional').html('');
    $('#kode_team').attr('disabled',true);
    team	= '';
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text( lang('add_new') );
        $('#kode').removeAttr('readonly');
        $('#kode_divisi').removeAttr('readonly');
        $('#id').val("");
    }else{
        $('#modal .modal-title').text( lang('edit') );
        $.ajax({
            url         : 'master_data/region/get_data',
            data        : {'kode' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            success     : function(response){
            	$('#id').val(response.id);
                $('#kode').val(response.kode).attr('readonly',true);
                $('#region').val(response.region);
                $('#kode_divisi').val(response.kode_divisi).attr('readonly',true);
                if(response.status == 0){
                    $('#status0_oi').prop('checked',true);
                }
                team += '<option value="">'+lang('team')+' :</option>';
                $.each(response.team,function(e,d){
                	team += '<option value="'+d.kode+'">'+d.kode+':'+d.team+'</option>';
                });
                $.each(response.detail,function(e,d){
                	if(d.kode_team == '') {
                		$('#br_selected').append('<option value="'+d.id_branch_oi+'">'+d.branch_oi+'</option>');
                	} else {
                		var konten	= '<div class="item form-group">';
                		konten += '<div class="col-md-5 col-sm-5 col-xs-5"><select class="form-control additional_team" required>'+team+'</select></div>';
                		konten += '<div class="col-md-5 col-sm-5 col-xs-5"><select class="form-control additional_branch" required>'+br+'</select></div>';
                		konten += '<div class="col-md-2 col-sm-2 col-xs-2"><a class="btn btn-danger btn-xs remove_additional"><i class="fa fa-close"></i></a></div>';
                		konten += '</div>';
                		$('#additional').append(konten);
                		$('.additional_team:last').val(d.kode_team);
                		$('.additional_branch:last').val(d.id_branch_oi);
                	}
                });
                get_branch();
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
$('#btn-additional').click(function(){
	if($('#kode_divisi').val() != '') {
		var konten	= '<div class="item form-group">';
		konten += '<div class="col-md-5 col-sm-5 col-xs-5"><select class="form-control additional_team" required>'+team+'</select></div>';
		konten += '<div class="col-md-5 col-sm-5 col-xs-5"><select class="form-control additional_branch" required>'+br+'</select></div>';
		konten += '<div class="col-md-2 col-sm-2 col-xs-2"><a class="btn btn-danger btn-xs remove_additional"><i class="fa fa-close"></i></a></div>';
		konten += '</div>';
		$('#additional').append(konten);
	}
	return false;
});
$(document).on('click','.remove_additional',function(){
	$(this).parent().parent().remove();
});
$('#kode_divisi').change(function(){
	$('#br_list').html('');
	$('#br_selected').html('');
	$('#additional').html('');
	get_branch();
	get_team();
});
function get_branch(e) {
	var k = "";
	if(e == 'all') k = 'all';
	$.ajax({
		url		: 'master_data/region/get_branch/' + k,
		data	: {'kode_divisi' : $('#kode_divisi').val()},
		type	: 'post',
		success	: function(response) {
			if(k == 'all') {
				br	= '<option value="">' + lang('branch') + ' :</option>' + response;
			} else {
				$('#br_list').html(response);
			}
		}
	});
}
function get_team() {
	$.ajax({
		url		: 'master_data/region/get_team',
		data	: {'kode_divisi' : $('#kode_divisi').val()},
		type	: 'post',
		success	: function(response) {
			team = '<option value="">' + lang('team') + ' :</option>' + response;
		}
	});
}
$('.btn-transfer-add').click(function(){
	$('#br_list option:selected').each(function(){
		$('#br_selected').append('<option value="'+$(this).attr('value')+'">'+$(this).text()+'</option>');
		$(this).remove();
	});
});
$('.btn-transfer-delete').click(function(){
	$('#br_selected option:selected').each(function(){
		$('#br_list').append('<option value="'+$(this).attr('value')+'">'+$(this).text()+'</option>');
		$(this).remove();
	});
});
var opt_ot_distributor_click = 0;
$(document).on('click','#br_list option',function(){
	if(opt_ot_distributor_click == 0) { 
		opt_ot_distributor_click = new Date().getTime();;
	} else {
		if(((new Date().getTime())-opt_ot_distributor_click) < 300) {
			$('#br_selected').append('<option value="'+$(this).attr('value')+'">'+$(this).text()+'</option>');
			$(this).remove();
			opt_ot_distributor_click = 0;
        } else {
        	opt_ot_distributor_click = new Date().getTime();
        }
	}	
});
var opt_ot_oi_click = 0;
$(document).on('click','#br_selected option',function(){
	if(opt_ot_oi_click == 0) { 
		opt_ot_oi_click = new Date().getTime();;
	} else {
		if(((new Date().getTime())-opt_ot_oi_click) < 300) {
			$('#br_list').append('<option value="'+$(this).attr('value')+'">'+$(this).text()+'</option>');
			$(this).remove();
			opt_ot_oi_click = 0;
        } else {
        	opt_ot_oi_click = new Date().getTime();
        }
	}	
});