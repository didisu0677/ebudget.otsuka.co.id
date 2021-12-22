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
            <form class="form-panel">
                <label><?php echo lang('lbl_year'); ?></label>
                <select class="form-control" id="panel_tahun" name ="panel_tahun">
                    <?php foreach($tahun as $d){ ?>
                    <option value="<?php echo $d->tahun; ?>"><?php echo $d->tahun; ?></option>
                    <?php } ?>
                </select>
                
                <span class="month-panel">  
                
                <label><?php echo lang('lbl_division'); ?></label>
                <select class="form-control" id="panel_bisunit" name="panel_bisunit">
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php if($user_id_group <= 2 ) { ?>
                    <option value="1"><?php echo 'TMBG'; ?></option>
                    <?php } ?>
                    <?php foreach($bisunit as $d){ ?>
                    <option value="<?php echo $d->kode; ?>"><?php echo $d->divisi; ?></option>
                    <?php } ?>
                </select>    
                
                <label><?php echo lang('lbl_department'); ?></label>
                <select class="form-control" id="panel_department" name="panel_department">
                 <option value="0"><?php echo lang('lbl_all'); ?></option>
                 </select>                
                </span>
                                 
                <label><?php echo lang('lbl_sub_account_code'); ?></label>
                <select class="form-control" id="panel_subaccount" name="panel_subaccount">
                <option value="0"><?php echo lang('lbl_all'); ?></option>
                </select>                
                </span>
                
                <label><?php echo lang('lbl_branch'); ?></label>
                <select class="form-control" id="panel_branch">
                	<option value="0"><?php echo lang('lbl_all'); ?></option>
                	<option value="1"><?php echo 'ALL BRANCH'; ?></option>
                    <?php foreach($branch as $d){ ?>
                    <option value="<?php echo $d->kode_branch; ?>"><?php echo $d->branch_name; ?></option>
                    <?php } ?>
                </select>
                
                <label><?php echo lang('lbl_username'); ?></label>
                <select class="form-control" id="panel_username" name="panel_username">
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php foreach($user as $d){ ?>
                    <option value="<?php echo $d->username; ?>"><?php echo $d->username ." - ".$d->nama; ?></option>
                    <?php } ?>
                </select>                
                </span>
                
                <label><?php echo lang('lbl_view'); ?></label>
                <select class="form-control" id="panel_view" name="panel_view">
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                    <option value="1"><?php echo lang('lbl_only_allowed_account'); ?></option>

                </select>
                <button type="button" class="btn btn-xs btn-info" id="btn-show"><?php echo lang('lbl_show'); ?></button>
                
              </form>
        </div>
    </div>
    
    
    <div class="fixed-content">
       <table class="table table-bordered table-custom table-hover table-freeze fixed-header table-download" col-freeze="1">
                    <thead>
                        <tr>
                         
                            <th class ="text-center" width ="400px"> <?php echo lang('lbl_account'); ?></th>
                            <?php 
                            for($i=1;$i<=12;$i++) {
        	            		echo '<th class ="text-center" width ="50px" >'.lang('lbl_'.strtolower(date('F',strtotime('2017'.'-'.sprintf('%02d',$i).'-01')))).'</th>';
        	        		}
        	        		?>
        	        		<th width="80px" class="text-center"><?php echo lang('lbl_totalbgt'); ?></th>
							<th class ="text-center" width ="50px"><?php echo 'Actual s/d '. lang('lbl_'.strtolower(date('F',strtotime($bulan_actual)))); ?></th>
                            <th class ="text-center" width ="50px"><?php echo lang('lbl_estimate'); ?></th>
        					<th class ="text-center" width ="80px"><?php echo lang('lbl_budget2'); ?></th>
        					<th class ="text-center" width ="40px"><?php echo lang('lbl_achievement'); ?></th>
        					<th class ="text-center" width ="40px"><?php echo lang('lbl_increase'); ?></th>
  
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
    </div>
</div>

<lang key="upload" value="<?php echo lang('lbl_upload'); ?>"></lang>
<lang key="allowed_file" value="<?php echo lang('lbl_allowed_file'); ?>"></lang>
<lang key="timeout" value="<?php echo lang('lbl_timeout'); ?>"></lang>
<lang key="datatable" value="<?php echo $datatable; ?>"></lang>
<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>

<div class="modal fade dialog" id="modal-import" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-one">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_import'); ?></h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <span class="msg"></span>
                </div>
                <form class="form-horizontal form-label-left" method="post" action="reports/rsummary_alocated/import" id="form-import">
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="file">
                            <?php echo lang('lbl_file'); ?> (*.csv)
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <div class="input-group">
                                <input class="form-control" id="nama_file" disabled>
                                <input type="hidden" name="file" id="link_file" />
                                <span class="input-group-btn">
                                    <label class="btn btn-xs btn-info" id="btn-upload" for="upload-file">Upload</label>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="delimiter">
                            <?php echo lang('lbl_delimiter'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select class="form-control" name="delimiter">
                                <option value=","><?php echo lang('lbl_comma'); ?> (,)</option>
                                <option value=";"><?php echo lang('lbl_semicolon'); ?> (;)</option>
                            </select>
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="tahun">
                            <?php echo lang('lbl_year'); ?>
                        </label>
                        <div class="col-md-5 col-sm-5 col-xs-12">
                            <input id="tahun" class="form-control col-md-7 col-xs-12" name="tahun" autocomplete="off" value="<?php echo date('Y')+1; ?>" type="number" required />
                            <input type="hidden" name="tabel" id="tabel" value="0" />
                        </div>
                    </div>  
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="harga">
                            <?php echo lang('lbl_sub_account_code'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                          <select id="sub_account" class="form-control col-md-8 col-xs-12" name="sub_account">
                            	<option value=""></option>
                                <?php foreach($subaccount as $d){ ?>
                                <option value="<?php echo $d->subaccount_code; ?>"><?php echo $d->subaccount_code ." | ".$d->subaccount_desc; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="tahun">
                            <?php echo 'Present Value ( x )'; ?>
                        </label>
                        <div class="col-md-5 col-sm-5 col-xs-12">
                            <input id="value_in" class="form-control col-md-7 col-xs-12" name="value_in" autocomplete="off" value="1000" type="number" required />
                            <input type="hidden" name="tabel" id="tabel" value="0" />
                        </div>
                    </div>  

                    <br />
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-2">
                            <button id="send-import" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_import'); ?></button>
                            <button type="reset" class="btn btn-danger btn-xs" onclick="$('#modal-import').modal('hide'); return false;"><?php echo lang('lbl_cancel'); ?></button>
                        </div>
                    </div>
                </form>
                <form id="file-upload" action="upload/upload_file" method="POST" enctype="multipart/form-data" class="hidden">
                    <input type="file" name="file" id="upload-file" />
                    <input type="hidden" name="dokumen" value="dokumen"/>
                </form>
            </div>
        </div>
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
<div class="modal fade dialog" id="modal-confirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-one">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_confirm'); ?></h4>
            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
                <div class="pull-right">
                    <a class="btn btn-success btn-xs" id="confirm-yes" onclick=""><?php echo lang('lbl_yes'); ?></a>
                    <a class="btn btn-danger btn-xs" onclick="$('#modal-confirm').modal('hide'); return false;"><?php echo lang('lbl_no'); ?></a>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
    </div>
</div>

<div class="overlay-wrap hidden">
	<div class="overlay-shadow"></div>
	<div class="overlay-content">
		<div class="spinner"></div>
		<p><?php echo lang('lbl_please_wait'); ?>...</p>
	</div>
</div>