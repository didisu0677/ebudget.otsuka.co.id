var save_drag = false;
function get_team() {
	$.ajax({
		url			: 'organogram/setup_member/team',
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
		url			: 'organogram/setup_member/data',
		data		: {'kode_divisi':$('#kode_divisi').val(),'kode_team':$('#kode_team').val()},
		type		: 'POST',
		dataType	: 'json',
		cache		: false,
		async		: false,
		success		: function(response) {
			$('#tbody').html(response.table);
			$('#employee-list').html(response.employee);
        	$('#chart').html("");
            if(response.diagram != "") {
	        	$("#org").html(response.diagram).jOrgChart({
	                chartElement : '#chart',
	                dragAndDrop  : false
	            });
            }
        	node_drag();
        	if(e == 'loader') {
        		$('.overlay-wrap').addClass('hidden');
        	}
		}
	});
}
function add_data(nip) {
	$.ajax({
		url		: 'organogram/setup_member/add',
		data	: {'id_organogram':$('#id').val(),'kode_divisi':$('#kode_divisi').val(),'kode_team':$('#kode_team').val(),'nip':nip},
		type	: 'post',
		async	: false,
		cache	: false,
		success	: function(){
			get_data();
		}
	});
}
function delete_data(nip) {
    $.ajax({
        url         : 'organogram/setup_member/delete',
        data        : {'id_organogram':$('#id').val(),'kode_divisi':$('#kode_divisi').val(),'kode_team':$('#kode_team').val(),'nip':nip},
        type        : 'POST',
		async		: false,
		cache		: false,
        success     : function(){
			get_data();
        }
    });
}
function node_drag(){
	$('a.e-node').draggable({
        cursor      : 'move',
        distance    : 40,
        helper      : 'clone',
        opacity     : 0.8,
        revert      : 'invalid',
        revertDuration : 100,
        snap        : 'a.e-node.expanded',
        snapMode    : 'inner',
        stack       : 'a.e-node'
    });	
	$('div.employee-node').droppable({
        accept      : 'a.e-node',          
        activeClass : 'drag-active',
        hoverClass  : 'drop-hover'
    });
	$('a.e-node').bind("dragstart", function handleDragStart( event, ui ){
		save_drag = true;
		var sourceNode = $(this);
		sourceNode.parentsUntil('div.employee-node')
			.find('*')
			.filter('.e-node:data(draggable)')
			.droppable('disable');
	});		
	$('div.employee-node').bind("drop", function handleDropEvent( event, ui ) {    
		  
        var targetID 	= $(this).attr("data-value");
        var sourceID 	= ui.draggable.attr("data-value");
        var sourceHTML 	= $('.e-node[data-value="'+sourceID+'"]').html();
        var sourceCSS	= $('.e-node[data-value="'+sourceID+'"]').attr('class');
        
        $('.e-node[data-value="'+sourceID+'"]').remove();
        $('.employee-node[data-value="'+targetID+'"]').append('<a data-value="'+sourceID+'" class="'+sourceCSS+'">'+sourceHTML+'</a>');
        if(save_drag == true){
	        $.ajax({
	        	url		: 'organogram/setup_member/edit_by_diagram',
	        	data	: {'id_organogram':targetID,'nip':sourceID,'kode_divisi':$('#kode_divisi').val(),'kode_team':$('#kode_team').val()},
	        	type	: 'post',
	        	async	: false,
	        	cache	: false,
	        	success	: function() {
	        		get_data();
	        		setTimeout(function(){
	        			node_drag();
	        		},100);
	        	}
	        });
	        save_drag = false;
        }
	});
}
function save_organogram(tanggal,e){
	var force = "";
	if(e == "force") force = "force";
	$('#modal-confirm').modal('hide');
	$('.modal-backdrop').each(function(){
		$(this).remove();
	});
	$('.overlay-wrap').removeClass('hidden');
	$.ajax({
		url			: 'organogram/setup_member/save_organogram/' + force,
		data		: {'tanggal':tanggal,'kode_divisi':$('#kode_divisi').val(),'kode_team':$('#kode_team').val()},
		type		: 'post',
		dataType	: 'json',
		async		: false,
		cache		: false,
		success		: function(response) {
			if(response.status != "exist"){
				$('#modal-dialog .modal-body').html(response.message);
				$('#modal-dialog').modal('show');
			} else {
				$('#modal-confirm .modal-body').html(response.message);
				$('#modal-confirm #confirm-yes').attr('onclick','save_organogram(\''+tanggal+'\',\'force\'); return false;');
				$('#modal-confirm').modal('show');
				setTimeout(function(){
					var i = 1;
					$('.modal-backdrop').each(function(){
						if(i > 1) {
							$(this).remove();
						}
						i++;
					});
				},100);
			}
			$('.overlay-wrap').addClass('hidden');
		}
	});	
}
$(document).ready(function(){
	get_data('loader');
	$('[data-toggle="popover"]').popover()
	$("#popover-save").popover({
        html : true, 
        content: function() {
          return $("#content-save").html();
        },
        title: function() {
          return $(this).html();
        }
    });
});
$(document).on('focus','input[name="tanggal"]',function(){
	$(this).datepicker({
		format : 'dd/mm/yyyy'
	});
});
$(document).on('click','.btn-save',function(){
	$('#popover-save').popover('hide');
	var tanggal = $(this).parent().parent().children('input[name="tanggal"]').val()
	save_organogram(tanggal);
	return false;
});
$('.btn-transfer-add').click(function(){
	var nip = "";
	var i = 0;
	$('#employee option').each(function(){
		if($(this).is(':selected')) {
			$('#organogram').append('<option value="'+$(this).attr('value')+'">'+$(this).text()+'</option>');
			$(this).remove();
			if(i == 0) nip += $(this).attr('value');
			else nip += "," + $(this).attr('value');
		}
		i++;
	});
	if(nip != "")
		add_data(nip);
});
$('.btn-transfer-delete').click(function(){
	var nip = "";
	var i = 0;
	$('#organogram option').each(function(){
		if($(this).is(':selected')) {
			$('#employee').append('<option value="'+$(this).attr('value')+'">'+$(this).text()+'</option>');
			$(this).remove();
			if(i == 0) nip += $(this).attr('value');
			else nip += "," + $(this).attr('value');
		}
		i++;
	});
	if(nip != "")
		delete_data(nip);
});
var opt_employee_click = 0;
$(document).on('click','#employee option',function(){
	if(opt_employee_click == 0) { 
		opt_employee_click = new Date().getTime();;
	} else {
		if(((new Date().getTime())-opt_employee_click) < 300) {
			$('#organogram').append('<option value="'+$(this).attr('value')+'">'+$(this).text()+'</option>');
			add_data($(this).attr('value'));
			$(this).remove();
			opt_employee_click = 0;
        } else {
        	opt_employee_click = new Date().getTime();
        }
	}	
});
var opt_organogram_click = 0;
$(document).on('click','#organogram option',function(){
	if(opt_organogram_click == 0) { 
		opt_organogram_click = new Date().getTime();;
	} else {
		if(((new Date().getTime())-opt_organogram_click) < 300) {
			$('#employee').append('<option value="'+$(this).attr('value')+'">'+$(this).text()+'</option>');
			delete_data($(this).attr('value'));
			$(this).remove();
			opt_organogram_click = 0;
        } else {
        	opt_organogram_click = new Date().getTime();
        }
	}	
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
$(document).on('click','.btn-input',function(){
	$('#form')[0].reset();
	$('#id').val("");
    $('#modal .alert').hide();
    $('#modal #form-button').hide();
    $('#modal').modal('show');
	$('#organogram').html("");
	$('#employee').html("");
    $('#modal .modal-title').text( $(this).parent().parent().find('td:first-child').text() );
    var id_organogram = $(this).attr('data-value');
    $.ajax({
    	url		: 'organogram/setup_member/get_data',
    	data	: {'id':$(this).attr('data-value'),'kode_divisi':$('#kode_divisi').val(),'kode_team':$('#kode_team').val()},
    	dataType: 'json',
    	type	: 'post',
    	success	: function(response) {
    		$('#id').val(id_organogram);
    		$('#organogram').html(response.organogram);
    		$('#employee').html(response.employee);
    	}
    });
    return false;
});
$(document).on('click','.btn-delete',function(){
    $('#modal-confirm .modal-body').text(lang('are_you_sure_to_delete_this_data'));
    $('#modal-confirm').modal('show');
    $('#confirm-yes').attr('onclick','delete_data("'+$(this).attr("data-value")+'")');
	return false;
});