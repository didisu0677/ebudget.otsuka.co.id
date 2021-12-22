function refreshDatatable() {
	var page = 'budget/b_expenses/data';
    page 	+= '/'+$('#panel_year').val();
    page 	+= '/'+$('#panel_branch').val();
	page 	+= '/'+$('#panel_kode_divisi').val();

//    page 	+= '/'+$('#panel_view').val();
    oTable.fnReloadAjax(page);
}

$(document).ready(function(){
	refreshDatatable();
});

$('#panel_year').change(function(){
	refreshDatatable();
});

$('#panel_branch').change(function(){
	refreshDatatable();
});

$('#panel_kode_divisi').change(function(){
	refreshDatatable();
});


$(document).on('click','.btn-input',function(){
	$('#form')[0].reset();
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
    $('#modal').modal('show');
    if( $(this).attr('data-value') == 0 ){
        $('#modal .modal-title').text( lang('add_new') );
        $('#account').removeAttr('readonly');
        $('#id').val("");
   //     $('#acctmfg1').val("");
        $('#result').html('');
    }else{
        $('#modal .modal-title').text( lang('edit') );
        $.ajax({
            url         : 'budget/b_expenses/get_data',
            data        : {'id' : $(this).attr('data-value'), 'tahun' : $('#panel_year').val(), 'entity' : $('#panel_branch').val()},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
            	$('#id').val(response.id);
                $('#account').val(response.acctmfg1+':'+response.acctname).attr('readonly',true);
                $('#acctmfg1').val(response.acctmfg1);
                get_pricelist();
            }
        });
    }
    return false;
});

$(document).on('click','#datatable .btn-popup',function(){
	$('#employee-list').html('');
	$('#form input').each(function(){
		$(this).val('');
	});
    $('#modal .alert').hide();
    $('#modal').modal('show');
    $('#modal .modal-title').text( lang('edit') );
    $.ajax({
        url         : 'budget/b_expenses/get_data',
        data        : {'id' : $(this).attr('data-value'), 'tahun' : $('#panel_year').val(), 'entity' : $('#panel_branch').val(),'cost_center' : $('#panel_kode_divisi').val()},
        type        : 'POST',
        dataType    : 'json',
        cache       : false,
        async       : false,
        success     : function(response){
        	$('#id').val(response.id);
        	$('#entity').val(response.entity);
        	$('#cost_center').val(response.cost_center);
        	$('#gl_account').val(response.gl_account);
        	$('#gl_description').val(response.gl_description);
        //	$('#nip').html(response.employee);
        //	$('#unit').text(response.unit);
        	employee = response.employee;
        }
    });
    return false;
});


//$('#ot_add').autocomplete({
//    serviceUrl: 'budget/b_expenses/autocomplete_account',
//    onSelect: function (suggestion) {
//    	$('#hide_ot').val(suggestion.value);
//		$('#ot_add').removeClass('error');
//    }
//});


$('#ot_add').autocomplete({
    serviceUrl: 'budget/b_expenses/autocomplete_account',
    noCache : true,
    onSearchStart: function (query) {
    	$('#hide_ot').val('0');
    	$('#result').html('');
    },
    onSelect: function (suggestion) {
    	$('#hide_ot').val(suggestion.data);
    	get_detailbudget();
    }
});

function get_detailbudget() {
	$.ajax({
		url		: 'budget/b_expenses/get_detailbudget',
		data	: {'entity':$('#panel_branch').val(),'acctmfg1':$('#hide_ot').val()},
		type	: 'POST',
		success	: function(response) {
			$('#result').html(response);
			$('.money').mask("#,##0.00", {reverse: true});
		}
	});
}

//$('#panel_view').change(function(){
//	refreshDatatable();
//});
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
    $('#btn-upload').text(lang('upload')).removeAttr('disabled');
	$('#send-import').removeAttr('disabled');
    $('#modal-import .alert').hide();
    $('#modal-import').modal('show');
    $('#div_import_type').show();
});
$('#harga').change(function(){
	if($(this).val() == 'import') {
		$('#div_import_type').show();
	} else {
		$('#div_import_type').hide();
		
	}
});