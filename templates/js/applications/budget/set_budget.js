$(document).ready(function(){
	get_data();
	refreshlock();
});


$('#panel_tahun').change(function(){
	get_data();
	refreshlock();
});

$('#panel_branch').change(function(){
	get_data();
	refreshlock();
});

$('#panel_kode_divisi').change(function(){
	get_data();
	refreshlock();
});

function refreshlock() {
	$.ajax({
		url		: 'budget/set_budget/check_lock',
		data	: {'tahun':$('#panel_tahun').val()},
		type	: 'POST',
		success	: function(msg) {
			if(msg == 'lock') {
				$('#popover-clone').css({'visibility':'hidden'});
				$('#btn-add-new').css({'visibility':'hidden'});
				$('#btn-delete-selected').css({'visibility':'hidden'});
			} else {
				$('#popover-clone').css({'visibility':'visible'});
				$('#btn-add-new').css({'visibility':'visible'});
				$('#btn-delete-selected').css({'visibility':'visible'});
			}
		}
	});
}

$('#gl_account').change(function(){
	get_accountname($(this).val());
	$.ajax({
		url		: 'budget/set_budget/get_group',
		data	: {'gl_account':$(this).val(), 'kode_branch' : $('#panel_branch').val(), 'kode_divisi' : $('#panel_kode_divisi').val()},
		type	: 'post',
		success	: function(response) {
			$('#id_group').html(response);
		}
	});
});


function get_data() {
	var page = 'budget/set_budget/data';
	page 	+= '/'+$('#panel_tahun').val();
    page 	+= '/'+$('#panel_branch').val();
	page 	+= '/'+$('#panel_kode_divisi').val();
	
	$.ajax({
		url			: page,
		dataType	: 'json',
		success		: function(response) {
			$('tbody').html(response.table);
			$('#parent_id').html(response.option);
            $('#chk_all').prop('checked',false);
		}
	});
}


function get_accountname(e) {
	$.ajax({
        url         : 'budget/set_budget/get_accountname',
        data        : {'id':e},
        type        : 'POST',
        cache		: false,
        async		: false,
        success     : function( response ){
        //	if(t == "refresh") {
        //		$('#panel_kode_team').html(response);
        //	} else {
        		$('#item_name1').html(response);
        //	}
        }
    });
}

function get_itemname() {
	$.ajax({
        url         : 'budget/set_budget/get_itemname',
        data        : {'id':e},
        type        : 'POST',
        cache		: false,
        async		: false,
        success     : function( response ){
        //	if(t == "refresh") {
        //		$('#panel_kode_team').html(response);
        //	} else {
        		$('#item_name2').html(response);
        //	}
        }
    });
}

function delete_data(e){
    $.ajax({
        url         : 'budget/set_budget/delete',
        data        : {'id':e,'tahun' : $('#panel_tahun').val()},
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


$(document).ready(function(){
    $("#gl_account").select2({
        placeholder: "Please Select"
    });
    
	get_data();
	var e = "0";
	get_accountname(e);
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
                get_data();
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
    $('#cost_center2').attr("disabled", true)
    $('#entity2').attr("disabled", true)
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text(lang('add_new') );
        $('#id').val("");
        $('#entity').val($('#panel_branch').val());
        $('#cost_center').val($('#panel_kode_divisi').val());
        $('#entity2').val($('#panel_branch').val());
        $('#cost_center2').val($('#panel_kode_divisi').val());
        $('#tahun_budget').val($('#panel_tahun').val());
    }else{
        $('#modal .modal-title').text( lang('edit') );
        $.ajax({
            url         : 'budget/set_budget/get_data',
            data        : {'id' : $(this).attr('data-value'),'tahun' : $('#panel_tahun').val()},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
                $('#id').val(response.id);
                $('#parent_id').val(response.parent_id);
                $('#gl_account').val(response.gl_account);
                $('#gl_description').val(response.gl_description);
                $('#entity').val(response.entity);
                $('#cost_center').val(response.cost_center);
                $('#entity2').val(response.entity);
                $('#cost_center2').val(response.cost_center);
                $('#item_name').val(response.item_name);
                $('#tahun_budget').val($('#panel_tahun').val());
                $('#ytd_cur').val(response.ytd_cur);
                $('#estimate').val(response.estimate);
                $('#B_01').val(response.B_01);
                $('#B_02').val(response.B_02);
                $('#B_03').val(response.B_03);
                $('#B_04').val(response.B_04);
                $('#B_05').val(response.B_05);
                $('#B_06').val(response.B_06);
                $('#B_07').val(response.B_07);
                $('#B_08').val(response.B_08);
                $('#B_09').val(response.B_09);
                $('#B_10').val(response.B_10);
                $('#B_11').val(response.B_11);
                $('#B_12').val(response.B_12);
                $('#urutan').val(response.urutan);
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
	clone_budget();
	return false;
});


$('#item_name').autocomplete({
    serviceUrl: 'budget/set_budget/autocomplete_item_budget',
    onSelect: function (suggestion) {
    	$('#hide_ot').val(suggestion.value);
		$('#item_name').removeClass('error');
    }
});

function clone_budget(){
	if( $('#content-clone select').val() == $('#panel_tahun').val() ) {
		$('#modal-dialog .modal-body').html(lang('can_not_do_a_clone_on_the_same_year'));
		$('#modal-dialog').modal('show');
	} else {
			$('.overlay-wrap').removeClass('hidden');
			$.ajax({
				url			: 'budget/set_budget/clone_budget/',
				data		: {
					'tahun_a'			: $('#content-clone select').val(),
					'tahun_d'			: $('#panel_tahun').val(),
					'branch'			: $('#panel_branch').val(),
					'kode_divisi'		: $('#panel_kode_divisi').val(),
					'branch_clone'		: $('#panel_branch').val(),
					'kode_divisi_clone'	: $('#panel_kode_divisi').val()
					
				},
				type		: 'post',
				success		: function(response) {
					$('#modal-dialog .modal-body').html(lang('budget_successfully_cloned'));
					$('#modal-dialog').modal('show');					
					get_data();
					$('.overlay-wrap').addClass('hidden');
				}
		});
	}
}

$('#export').click(function(){
	$('.bg-grey-2').each(function(){
		$(this).attr('bgcolor','#f4f4f4');
	});
	$('.bg-grey-2').each(function(){
		$(this).attr('bgcolor','#dddddd');
	});
	$('.bg-grey-2-1').each(function(){
		$(this).attr('bgcolor','#b4b4b4');
	});
	$('.bg-grey-2-2').each(function(){
		$(this).attr('bgcolor','#aaaaaa');
	});
	$('.bg-grey-2').each(function(){
		$(this).attr('bgcolor','#888888');
	});
	var table	= '<table>';
	table += '<tr><td colspan="1">'+lang('period')+'</td><td colspan="25">: '+$('#panel_tahun option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1">'+lang('division')+'</td><td colspan="25">: '+$('#panel_kode_divisi option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1">'+lang('branch')+'</td><td colspan="25">: '+$('#panel_branch option:selected').text()+'</td></tr>';
	table += '</table><br />';
	table += '<table border="1">';
	table += $('.table-custom').html();
	table += '</table>';
	var target = table;
	window.open('data:application/vnd.ms-excel,' + encodeURIComponent(target));
	$('.bg-grey-1,.bg-grey-2.bg-grey-2-1,.bg-grey-2-2,.bg-grey-3').each(function(){
		$(this).removeAttr('bgcolor');
	});
});



