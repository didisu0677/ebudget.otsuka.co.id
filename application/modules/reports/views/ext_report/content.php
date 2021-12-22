<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
            <div class="pull-right">

            	<button class="btn btn-success btn-xs" type="button" id="export"><?php echo lang('lbl_export_to_excel'); ?></button>
 
            </div>
            

                
            <div class="clearfix"></div>
        </div>
        <div class="row-panel">       
			<form class = "form-panel" > 
                <label><?php echo lang('lbl_year'); ?></label>
                <select class="form-control" id="panel_tahun" name ="panel_tahun">
                    <?php foreach($tahun as $d){ ?>
                    <option value="<?php echo $d->tahun; ?>"><?php echo $d->tahun; ?></option>
                    <?php } ?>
                </select>
                
                   
                <label><?php echo lang('lbl_sub_account_code') . ' (Product)' ; ?></label>
                <select class="form-control" id="sub_account">
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php foreach($subaccount as $d){ ?>
                    <option value="<?php echo $d->subaccount_code; ?>"><?php echo $d->subaccount_desc; ?></option>
                    <?php } ?>
                </select>             
                </span>
                
           </form>
        </div>
    </div>
    <div class="fixed-content">
        <form id="form">
           <table class="table table-bordered table-custom table-hover table-freeze fixed-header table-download">

                   <thead>
                        <tr>
                         
                            <th class ="text-center" width =""> <?php echo lang('lbl_account'); ?></th>
        					<th class ="text-center" width ="200"><?php echo 'Total Budget'." - ".$tahun_budget; ?></th>
  
                        </tr>
                    </thead>

                <tbody></tbody>
            </table>
        </form>
    </div>
</div>
<div class="overlay-wrap hidden">
	<div class="overlay-shadow"></div>
	<div class="overlay-content">
		<div class="spinner"></div>
		<p><?php echo lang('lbl_please_wait'); ?>...</p>
	</div>
</div>
<div class="modal fade dialog" id="modal-dialog" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-one">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_information'); ?></h4>
            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
                <a class="btn btn-default btn-xs pull-right" onclick="$('#modal-dialog').modal('hide'); return false;"><?php echo lang('lbl_ok'); ?></a>
                <div class="clearfix"></div>
            </div>
        </div>
    </div>
</div>