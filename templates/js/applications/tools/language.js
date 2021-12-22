function get_data() {
	$.ajax({
		url			: 'tools/language/data',
		dataType	: 'json',
		success		: function(response) {
			$('tbody').html(response.table);
            $('#chk_all').prop('checked',false);
		}
	});
}
function delete_data(e){
    $.ajax({
        url         : 'tools/language/delete',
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
$(document).ready(function(){
	get_data();
	$(document).ready(function() {
    	$("#file-upload").fileupload({
            dataType: 'text',
            autoUpload: false,
            acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
            maxFileSize: 500000
        }).on('fileuploadadd', function(e, data) {
            data.process();
        }).on('fileuploadprocessalways', function (e, data) {
            if (data.files.error) {
                data.abort();
                alert('Image file must be jpeg/jpg, png or gif with less than 5MB');
            } else {
                data.submit();
            }
            }).on('fileuploadprogressall', function (e, data) {
            var progress = parseInt(data.loaded / data.total * 100, 10);
            $('#btn-upload').text(progress + "%").attr('disabled',true);
            $('#btn-save').attr('disabled',true);
        }).on('fileuploaddone', function (e, data) {
            $('#btn-upload').text(lang('upload')).removeAttr('disabled');
            $('#image-upload').attr('src',data.result);
            $('#icon').val(data.result);
            $('#btn-save').removeAttr('disabled');
        }).on('fileuploadfail', function (e, data) {
            alert('File upload failed.');
        }).on('fileuploadalways', function() {
        });
    });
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
$('#form-edit').submit(function(){
	$('#modal-edit .alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').show().addClass('flash');
    $('#modal-edit .alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
    $.ajax({
        url         : $(this).attr('action'),
        data        : $(this).serialize(),
        type        : 'POST',
        dataType    : 'json',
        cache       : false,
        async       : false,
        success     : function(response){
            if(response.status == 'ok'){
                $('#modal-edit .alert').removeClass('alert-warning').addClass('alert-success');
                $('#modal-edit .alert .msg').text(response.message);
                $('#modal-edit').modal('hide');
                $('#modal-dialog .modal-body').text(response.message);
                $('#modal-dialog').modal('show');
            }else{
                $('#modal-edit .alert').removeClass('alert-warning').addClass('alert-danger');
                $('#modal-edit .alert .msg').text(response.message);
            }
        }
    });
	return false;
});
$(document).on('click','.btn-input',function(){	
    if( $(this).attr('data-value') == 0 ){
    	$('#form')[0].reset();
        $('#modal .alert').hide();
        $('#modal #form-button').hide();
        $('#modal').modal('show');
        $('#image-upload').attr('src','application/language/english/flag.png');
    }else{
    	$('#modal-edit .form-list').html('<div class="loader"></div>');
        $('#modal-edit .alert').hide();
        $('#modal-edit #form-button').hide();
        $('#modal-edit .modal-title').text( $(this).attr('data-value') );
        $('#modal-edit form').attr( 'action' , 'tools/language/edit/' + $(this).attr('data-value') );
        $('#modal-edit').modal('show');
        $.ajax({
            url         : 'tools/language/get_value',
            data        : {'language' : $(this).attr('data-value')},
            type        : 'POST',
            dataType    : 'json',
            cache       : false,
            async       : false,
            success     : function(response){
                var konten = '';
                for(i = 0; i < response.length; i++){
                    konten += '<div class="item form-group">';
                    konten += '<label class="control-label col-md-3 col-sm-3 col-xs-12">';
                    konten += response[i].lbl;
                    konten += '</label>';
                    konten += '<div class="col-md-8 col-sm-8 col-xs-12">';
                    konten += '<input class="form-control col-md-7 col-xs-12" name="val['+i+']" autocomplete="off" value="'+response[i].val+'" type="text" required />';
                    konten += '<input type="hidden" name="attr['+i+']" value="'+response[i].attr+'" />';
                    konten += '</div>';
                    konten += '</div>';
                }
                $('#modal-edit .form-list').html(konten);
                $('#modal-edit #form-button').show();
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