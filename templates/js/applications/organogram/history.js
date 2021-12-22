function refreshDatatable() {
	var page = 'organogram/history/data';
    page 	+= '/'+$('#panel_kode_divisi').val();
    page 	+= '/'+$('#panel_kode_team').val();
    oTable.fnReloadAjax(page);
}
function get_team(e) {
	$.ajax({
        url         : 'organogram/history/get_team',
        data        : {'kode':e},
        type        : 'POST',
        cache		: false,
        async		: false,
        success     : function( response ){
    		$('#panel_kode_team').html(response);
        }
    });
}
$('#panel_kode_divisi').change(function(){
	get_team($(this).val());
	refreshDatatable();
});
$('#panel_kode_team').change(function(){
	refreshDatatable();
});