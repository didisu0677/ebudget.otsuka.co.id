function parseQuery ( query ) {
   var Params = new Object ();
   if ( ! query ) return Params;
   var Pairs = query.split(/[;&]/);
   for ( var i = 0; i < Pairs.length; i++ ) {
      var KeyVal = Pairs[i].split('=');
      if ( ! KeyVal || KeyVal.length != 2 ) continue;
      var key = unescape( KeyVal[0] );
      var val = unescape( KeyVal[1] );
      val = val.replace(/\+/g, ' ');
      Params[key] = val;
   }
   return Params;
}

var scripts = document.getElementsByTagName('script');
var index = scripts.length - 1;
var myScript = scripts[index];
var queryString = myScript.src.replace(/^[^\?]+\??/,'');
var params = parseQuery( queryString );

var oTable;
function RefreshTable(tableId, urlData){
    $.getJSON(urlData, null, function( json ){
        table = $(tableId).dataTable();
        oSettings = table.fnSettings();
        table.fnClearTable(this);

        for (var i=0; i<json.aaData.length; i++){
            table.oApi._fnAddData(oSettings, json.aaData[i]);
        }
        
        oSettings.aiDisplay = oSettings.aiDisplayMaster.slice();
        table.aoColumnDefs = [ { "bSortable": false, "aTargets": [ 0 , "action" , "status" ] } ];
        table.fnDraw();
    });
    $('#chk_all').prop('checked',false);
}

$(document).ready(function(){
    oTable = $('#datatable').dataTable({
        "bProcessing"		: true,
        "bServerSide"		: true,
        "sAjaxSource"       : params['uri'],
        "bJQueryUI"         : true,
        "sPaginationType"   : "full_numbers",
        "aLengthMenu"		: [50, 100, 150, 200],
        "iDisplayLength"	: 50,
        "pageLength"		: 50,
        "iDisplayStart "    : 20,
        "fnInitComplete"    : function() {},
        "oLanguage": {
            "oPaginate": {
                "sFirst"    : "&laquo;",
                "sPrevious" : "&lsaquo;",
                "sLast"     : "&raquo;",
                "sNext"     : "&rsaquo;"
            },
            "sEmptyTable"       : lang('no_data_available_in_table'),
            "sInfo"             : lang('showing') + ' _START_ ' + lang('to') + ' _END_ ' + lang('of') + ' _TOTAL_ ' + lang('entries'),
            "sInfoEmpty"        : lang('showing') + ' 0 ' + lang('to') + ' 0 ' + lang('of') + ' 0 ' + lang('entries'),
            "sInfoFiltered"     : '(' + lang('filtered_from') + ' _MAX_ ' + lang('total_entries') + ')',
            "sLengthMenu"       : lang('show') + ' _MENU_ ' + lang('entries'),
            "sLoadingRecords"   : lang('loading') + '...',
            "sProcessing"       : lang('loading') + '...',
            "sSearch"           : lang('search') + ':',
            "sZeroRecords"      : lang('no_matching_records_found')
        },
        "fnDrawCallback": function ( oSettings ) {
            for ( var i=0, iLen=oSettings.aiDisplay.length ; i<iLen ; i++ )
            {
                var page = this.fnPagingInfo().iPage;
                var perpage = this.fnPagingInfo().iLength;
                if(params['multi_delete'] == 'true') {
	                var d_id = $('td:eq(0)', oSettings.aoData[ oSettings.aiDisplay[i] ].nTr ).text();
	                $('td:eq(0)', oSettings.aoData[ oSettings.aiDisplay[i] ].nTr ).html('<input type="checkbox" name="id[]" value="'+d_id+'" class="chk" />');
                } else {
                	$('td:eq(0)', oSettings.aoData[ oSettings.aiDisplay[i] ].nTr ).html( i + ( ( page * perpage ) + 1 ) );                        
                }
            }
        },
        'fnServerData': function(sSource, aoData, fnCallback){
            $.ajax({
                'dataType': 'json',
                'type'    : 'POST',
                'url'     : sSource,
                'data'    : aoData,
                'success' : fnCallback
            });
        },
        "aoColumnDefs": [ 
        	{ "bSortable": false, "aTargets": [ 0 , "action" , "status" ] },
            { "sClass": "text-right", "aTargets": [ "align-right" ] },
            { "sClass": "text-center", "aTargets": [ "align-center" ] }
        ],
        "aaSorting": [[ 1, 'asc' ]]                                
    });
});