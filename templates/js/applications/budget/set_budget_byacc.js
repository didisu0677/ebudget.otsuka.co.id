function refreshlock() {
	$.ajax({
		url		: 'budget/set_budget_byacc/check_lock',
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

$('.btn-refresh').click(function(){
	get_data();
	refreshlock();
});

$('#panel_view').change(function(){
	get_data();
	refreshlock();
});

$('#branch').change(function(){
    $('#v_branch').val($('#branch option:selected').text());
	get_data();
	refreshlock();
});

$('#divisi').change(function(){
    $('#v_department').val($('#divisi option:selected').text());
 	get_data();
	refreshlock();
});

$('#sub_account').change(function(){
	$('#alocated_subaccount').val($('#sub_account').val());
	get_data();
	refreshlock();
});

$('#alokasi').change(function(){
	get_data();
	refreshlock();
});

$('#alocated_subaccount').change(function(){
	get_data();
	refreshlock();
});

$('#lstuser').change(function(){
	get_profile($(this).val());
	get_data();
	refreshlock();
});

function get_data() {
//	$('.overlay-wrap').removeClass('hidden');
	refreshlock();
	var page = 'budget/set_budget_byacc/data';
    page 	+= '/'+$('#username').val();
    page 	+= '/'+$('#alokasi').val();
    page 	+= '/'+$('#branch').val();
	page 	+= '/'+$('#divisi').val();
	page 	+= '/'+$('#panel_view').val();
	
	 if($('#alocated_subaccount').val()){
		 page 	+= '/'+$('#alocated_subaccount').val();
	 }else{
		 page 	+= '/'+$('#sub_account').val();
	 }
	

	
	$.ajax({
		url			: page,
		dataType	: 'json',
		success		: function(response) {
			$('tbody').html(response.table);
			screen_fix();
			freeze_table();
//			$('.overlay-wrap').addClass('hidden');
		}
	});
}

$('#splitmonth').click(function(){
	var totalsplit = 0;
	var budget_1_year = $('#Total').val();
	totalsplit = budget_1_year /12;


	for(i=0;i<=12;i++)
	{
		if(i< 10) {
			$('#B_0'+ i).val(totalsplit);
		} else {
			$('#B_'+ i).val(totalsplit);
		}
	}
});

function get_profile(e) {
	$('#btn-show').attr('disabled',true);
	$('.overlay-wrap').removeClass('hidden');
	refreshlock();
	var page = 'budget/set_budget_byacc/get_profile';
    page 	+= '/'+$('#lstuser').val();
	page 	+= '/'+$('#panel_tahun').val();

	
	$.ajax({
        url         : page,
     //   data        : {'username':e},
		dataType	: 'json',
        success     : function(response){

        	$('#username').attr('readonly',true);
            $('#cost_center').attr('readonly',true);
            $('#bisunit').attr('readonly',true);
            $('#nama').attr('readonly',true);
            $('#panel_tahun').attr('readonly',true);
            $('#alokasi').attr('readonly',true);
            $('#bisunit').val(response.bisunit);
            $('#username').val(response.username);
            $('#cost_center').val(response.cost_center);
            $('#nama').val(response.nama);
            $('#panel_tahun').val(response.tahun_budget);
    
            $('#alokasi').val(response.id_alokasi).trigger('change');
            $('#account').val(response.account).trigger('change');

     //       $('#subaccount').val(response.subaccount).trigger('change');

            get_alocationtype($('#cost_center').val(),$('#alokasi').val(),$('#username').val());
            get_subaccount($('#cost_center').val(),$('#alokasi').val(),$('#username').val());
            get_department($('#alokasi').val());
            get_branch($('#cost_center').val());
	    
            $('#branch').val(response.branch1).trigger('change');
	    	$('#divisi').val(response.cost_center).trigger('change');
       //     $('#sub_account').val(response.subaccount).trigger('change');
         
            $('#v_year').val(response.tahun_budget);
            $('#v_department').val($('#divisi option:selected').text());
            $('#v_branch').val($('#branch option:selected').text());


			$('.overlay-wrap').addClass('hidden');
			$('#btn-show').removeAttr('disabled');
        }
    });
}



function delete_data(e){
    $.ajax({
        url         : 'budget/set_budget_byacc/delete',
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
    $('#loader').hide();
    $('#panel-tab2').css({'visibility':'hidden'});
    
    $('a[href="#tab2"]').click(function(){
    	setTimeout(function(){
	    	screen_fix();
	    	freeze_table();
    	}, 500);  	
    	$('#panel-tab2').css({'visibility':'visible'});
    });
    $('a[href="#tab1"]').click(function(){
    	$('#panel-tab2').css({'visibility':'hidden'});
    });
    
    $("#gl_account").select2({
        placeholder: "Please Select"
    });
    
    $("#divisi").select2({
        placeholder: "Please Select"
    });
    
    $("#alokasi").select2({
        placeholder: "Please Select"
    });
    
    $("#import_alokasi").select2({
    	placeholder: "Please Select"
    });
    
    $("#branch").select2({
        placeholder: "Please Select"
    });
       
    $("#account").select2({
        placeholder: "Please Search and Select ..."
    });
    
    $("#sub_account").select2({
        placeholder: "Please Search and Select ..."
    });
    
    $("#lstuser").select2({
        placeholder: "Please Search and Select ..."
    });


	get_profile($('#username').val());
	get_data();

    
	var e = "0";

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



$(document).on('click','.btn-delete',function(){
    $('#modal-confirm .modal-body').text(lang('are_you_sure_to_delete_this_data'));
    $('#modal-confirm').modal('show');
    $('#confirm-yes').attr('onclick','delete_data("'+$(this).attr("data-value")+'")');
	return false;
});


$(document).on('click','.btn-clone',function(){
	$('#popover-clone').popover('hide');
	clone_budget();
	return false;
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
	
	var currentdate = new Date(); 
	var datetime = currentdate.getDate() + "/"
	                + (currentdate.getMonth()+1)  + "/" 
	                + currentdate.getFullYear() + " @ "  
	                + currentdate.getHours() + ":"  
	                + currentdate.getMinutes() + ":" 
	                + currentdate.getSeconds();
	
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
	table += '<tr><td colspan="1">PT. Otsuka Indonesia</td></tr>';
	table += '<tr><td colspan="1"> Budget Expenses </td><td colspan="25">: '+$('#panel_tahun').val()+'</td></tr>';
	table += '<tr><td colspan="1"> Division </td><td colspan="25">: '+$('#bisunit').val()+'</td></tr>';
	table += '<tr><td colspan="1"> Department1 </td><td colspan="25">: '+$('#divisi option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Product </td><td colspan="25">: '+$('#sub_account option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Branch </td><td colspan="25">: '+$('#branch option:selected').text()+'</td></tr>';
	table += '<tr><td colspan="1"> Print date </td><td colspan="25">: '+datetime+'</td></tr>';

	
	table += '</table><br />';
	table += '<table border="1">';
	table += $('.table-download').html();
	table += '</table>';
	var target = table;
	window.open('data:application/vnd.ms-excel,' + encodeURIComponent(target));
	$('.bg-grey-1,.bg-grey-2.bg-grey-2-1,.bg-grey-2-2,.bg-grey-3').each(function(){
		$(this).removeAttr('bgcolor');
	});
});

$(document).on('focus','.edit-value',function(){
	$(this).parent().removeClass('edited');
});
$(document).on('blur','.edit-value',function(){
	var tr = $(this).closest('tr');
	if($(this).text() != $(this).attr('data-value')) {
		$(this).addClass('edited');
	}
	if(tr.find('td.edited').length > 0) {
		tr.addClass('edited-row');
	} else {
		tr.removeClass('edited-row');
	}
});
$(document).on('keyup','.edit-value',function(e){
	var wh 			= e.which;
	if((48 <= wh && wh <= 57) || (96 <= wh && wh <= 105) || wh == 8) {
		if($(this).text() == '') {
			$(this).text('');
		} else {
			var n = parseInt($(this).text().replace(/[^0-9\-]/g,''),10);
		    $(this).text(n.toLocaleString());
		    var selection = window.getSelection();
			var range = document.createRange();
			selection.removeAllRanges();
			range.selectNodeContents($(this)[0]);
			range.collapse(false);
			selection.addRange(range);
			$(this)[0].focus();
		}
	}
});
$(document).on('keypress','.edit-value',function(e){
	var wh 			= e.which;
	if (e.shiftKey) {
		if(wh == 0) return true;
	}
	if(e.metaKey || e.ctrlKey) {
		if(wh == 86 || wh == 118) {
			$(this)[0].onchange = function(){
				$(this)[0].innerHTML = $(this)[0].innerHTML.replace(/[^0-9\-]/g, '');
			}
		}
		return true;
	}
	if(wh == 0 || wh == 8 || wh == 45 || (48 <= wh && wh <= 57) || (96 <= wh && wh <= 105)) 
		return true;
	return false;
});


$('#btn-show').click(function(){
	 $('#tabUL a[href="#tab2"]').trigger('click');
});

$('#btn-inputbudget').click(function(){
	var i = 0;
	$('.edited').each(function(){
		i++;
	});
	if(i == 0) {
        $('#modal-dialog .modal-body').text(lang('no_edited_data'));
        $('#modal-dialog').modal('show');
	} else {
//		var konten = '';
//		$('.edited').each(function() {
//			konten += '<div class="item form-group">';
//			konten += '<label class="control-label col-md-4 col-sm-5 col-xs-12" for="show_account">';
//			konten += $(this).attr('data-id');
//			konten += '</label>';
//			konten += '<div class="col-md-8 col-sm-7 col-xs-12">';
//			konten += '<textarea data-id="'+$(this).attr('data-id')+'" class="form-control reason" rows="3" required></textarea>';
//			konten += '</div>';
//			konten += '</div>';
//		});
//		$('#form-content').html(konten);
//   	get_profile();
//    	get_data();
        $('#modal').modal('show');
	}
	return false;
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
	            	get_data();
	   //         	get_profile();
	   //             $('#modal .alert').removeClass('alert-warning').addClass('alert-success');
	   //             $('#modal .alert .msg').text(response.message);
	   //             $('#modal').modal('hide');
	   //             $('#modal-dialog .modal-body').text(response.message);
	   //             $('#modal-dialog').modal('show');
	   //             RefreshTable('#datatable', lang('datatable'));
	            }else{
	           //     $('#modal .alert').removeClass('alert-warning').addClass('alert-danger');
	           //     $('#modal .alert .msg').text(response.message);
	                $('#modal-dialog .modal-body').text(response.message);
	                $('#modal-dialog').modal('show');
	            }
	        }
	    });
	} else {
    	$('#confirm').addClass('error');
        $('#confirm').parent().append('<label for="confirm" class="error" id="confirm-error">' + lang('confirm_password_incorrect') + '</label>');		
	}
	return false;
});

$('#form2').submit(function(){
    $('#modal').modal('hide');
	var data_edit = {};
	var i = 0;
//	$('.edited').each(function(){
//		var content = $(this).children('div');
//		if(typeof data_edit[content.attr('data-id')] == 'undefined') {
//			data_edit[content.attr('data-id')] = {};
//		}
//		data_edit[content.attr('data-id')][content.attr('data-name')] = content.text().replace(/[^0-9\-]/g,'');
//		i++;
//	});
	
	$('.edited').each(function(){
		var content = $(this).children('div');
		if(typeof data_edit[$(this).attr('data-id')] == 'undefined') {
			data_edit[$(this).attr('data-id')] = {};
		}
		data_edit[$(this).attr('data-id')][$(this).attr('data-name')] = $(this).text().replace(/[^0-9\-]/g,'');
		i++;
	});
	
//	$('.reason').each(function(){
//		if(typeof data_edit[$(this).attr('data-id')] == 'undefined') {
//			data_edit[$(this).attr('data-id')] = {};
//		}
//		data_edit[$(this).attr('data-id')]['alasan_perubahan'] = $(this).val();
//	});
	var jsonString = JSON.stringify(data_edit);
//	$('.overlay-wrap').removeClass('hidden');
	$.ajax({
		url		: 'budget/set_budget_byacc/edit_data',
		data 	: {
			'json' : jsonString
		},
		type 	: 'POST',
		success	: function(response) {
			if(response == 'success') {
				get_data();
			    $('#modal').modal('hide');
	            }else{
	                $('#modal .alert').removeClass('alert-warning').addClass('alert-danger');
	                $('#modal .alert .msg').text(response.message);
	            }
	        }
	});
	return false;
});



function get_alocationtype(e,f,g) {
	$.ajax({
        url         : 'budget/set_budget_byacc/get_alocationtype',
        data        : {'cost_center':e,'id_alokasi':f,'username':g},
        type        : 'POST',
        cache		: false,
        async		: false,
        success     : function( response ){
       		$('#team').html(response);
          }
    });
}

function get_subaccount(e,f,g) {
	$.ajax({
        url         : 'budget/set_budget_byacc/get_subaccount',
        data        : {'cost_center':e,'id_alokasi':f,'username':g},
        type        : 'POST',
        cache		: false,
        async		: false,
        success     : function( response ){
       		$('#alocated_subaccount').html(response);
       		if( $('#alokasi').val() == 5){
       			$('#sub_account').html(response);
       			$("#sub_account").select2();
       			$('#import_charge').html(response);
       			$("#import_charge").select2();
       		}else{
       			var konten = '';
       			konten = '<option value=""></option>';
       			$('#sub_account').html(konten);
       			$('#sub_account').val('');
       			$("#sub_account").select2();
       			$('#import_charge').val('');
       			$("#import_charge").select2();
       			get_data();
       		}
        }
    });
}


$('#btn-alocation').click(function(){
//	alert('sucess');
	alocation_process();
	return false ;
});


function alocation_process() {
    $('#btn-alocation').attr('disabled',true);
    $('#loader').show();
	var sub_account ='';
	$.ajax({
        url         : 'budget/set_budget_byacc/alocation_process',
		data		: {'username':$('#username').val(), 'tahun_budget' : $('#panel_tahun').val(), 
					   'kode_divisi' : $('#divisi').val(),'branch' : $('#branch').val(), 'sub_account' : $('#sub_account').val()},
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
            }             
        }   
	});
}

function get_department(e) {
	$.ajax({
	    url         : 'budget/set_budget_byacc/get_department',
	    data        : {'id_alokasi':e},
	    type        : 'POST',
	    async		: false,
	    cache		: false,
	    success     : function( response ){
	    	$('#divisi').html(response);
	    	$('#divisi').select2();
	    	$('#import_department').html(response);
	    	$('#import_department').select2();
	    	
	    }
	});		
}

function get_branch(e) {
	$.ajax({
	    url         : 'budget/set_budget_byacc/get_branch',
	    data        : {'cost_center':e},
	    type        : 'POST',
	    async		: false,
	    cache		: false,
	    success     : function( response ){
	    	$('#branch').html(response);
	    	$('#import_branch').html(response);
	    	$('#import_branch').select2();
	    }
	});		
}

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
                $('#modal-import .alert .msg').html(response.message);
                $('#modal-import').modal('hide');
                $('#modal-dialog .modal-body').html(response.message);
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

	$('#import_department').val($('#divisi').val()).trigger("change");
	$('#import_charge').val($('#sub_account').val()).trigger("change");
	$('#import_branch').val($('#branch').val()).trigger("change");
	$('#import_alokasi').val($('#alokasi').val()).trigger("change");
	$('#btn-upload').text(lang('upload')).removeAttr('disabled');
	$('#send-import').removeAttr('disabled');
    $('#modal-import .alert').hide();
    $('#modal-import').modal('show');
    $('#div_import_type').show();
//	$('#tabUL a[href="#tab2"]').trigger('click');
});
