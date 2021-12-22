function refreshDatatable() {
	var page = 'budget/gl_expenses/data';
    page 	+= '/'+$('#panel_year').val();	
    page 	+= '/'+$('#panel_branch').val();
	page 	+= '/'+$('#panel_kode_divisi').val();
    page 	+= '/'+$('#panel_kode_account').val();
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
//	get_team($(this).val(),"refresh");
	refreshDatatable();
});
$('#panel_kode_account').change(function(){
	refreshDatatable();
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
	$('#tahun').val($('#panel_year').val());
    $('#modal-import').modal('show');
    $('#div_import_type').show();
});

