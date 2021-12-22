function refreshDatatable() {
	var page = 'reports/transactions/data';
    page 	+= '/'+$('#panel_tahun').val();
    page 	+= '/'+$('#panel_bulan').val();
    page	+= '/'+$('#panel_kode_team').val();
    page	+= '/'+$('#panel_kode_product_group').val();
    page	+= '/'+$('#panel_view').val();
    oTable.fnReloadAjax(page);
}
function get_product_group() {
	if($('#panel_kode_team').val() == '0') {
		$('#panel_kode_product_group').html('<option value="0">'+lang('all')+'</option>');
	} else {
		$.ajax({
			url		: 'reports/transactions/get_product_group',
			data	: {'kode_team':$('#panel_kode_team').val()},
			type	: 'POST',
			async	: false,
			success	: function(konten) {
				$('#panel_kode_product_group').html(konten);
			}
		});
	}
};
$(document).ready(function(){
	refreshDatatable();
});
$('#btn-export').click(function(){
	window.open($(this).attr('href') + '?tahun=' + $('#panel_tahun').val() + '&bulan=' + $('#panel_bulan').val() + '&team=' + $('#panel_kode_team').val() + '&group_produk=' + $('#panel_kode_product_group').val() + '&view=' + $('#panel_view').val(),'_blank');
	return false;
});