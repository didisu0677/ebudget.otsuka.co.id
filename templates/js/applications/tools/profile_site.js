$(document).ready(function(){
	$('.alert').hide();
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

    $("#file-upload2").fileupload({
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
        $('#btn-upload2').text(progress + "%").attr('disabled',true);
        $('#btn-save').attr('disabled',true);
    }).on('fileuploaddone', function (e, data) {
        $('#btn-upload2').text(lang("upload")).removeAttr('disabled');
        $('#image-upload2').attr('src',data.result);
        $('#icon2').val(data.result);
        $('#btn-save').removeAttr('disabled');
    }).on('fileuploadfail', function (e, data) {
        alert('File upload failed.');
    }).on('fileuploadalways', function() {
    });                
});
$('#form').submit(function(){
	$('.alert').removeClass('alert-success').removeClass('alert-danger').addClass('alert-warning').show().addClass('flash');
    $('.alert .msg').html('<div class="spinner spinner-xs"></div> &nbsp; &nbsp; &nbsp; &nbsp; ' + lang('please_wait'));
    $.ajax({
        url         : $(this).attr('action'),
        data        : $(this).serialize(),
        type        : 'POST',
        dataType    : 'json',
        cache       : false,
        async       : false,
        success     : function(response){
            if(response.status == 'ok'){
                $('.alert').removeClass('alert-warning').addClass('alert-success');
                $('.alert .msg').text(response.message);
                location.reload();
            }else{
                $('.alert').removeClass('alert-warning').addClass('alert-danger');
                $('.alert .msg').text(response.message);
            }
        }
    });
	return false;
});