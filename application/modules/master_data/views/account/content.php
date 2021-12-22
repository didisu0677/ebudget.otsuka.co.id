<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
            <div class="pull-right">
                <?php if($access['delete']) { ?>
                <a class="btn btn-danger btn-xs" id="btn-delete-selected"><i class="fa fa-trash"></i> &nbsp; <?php echo lang('lbl_delete_selected_data'); ?></a>
                <?php } if($access['input']) { ?>
                <a class="btn btn-primary btn-xs btn-input" data-value="0"><i class="fa fa-plus"></i> &nbsp; <?php echo lang('lbl_add_new'); ?></a>
                <?php } ?>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <table class="table table-striped table-bordered table-hover table-custom" id="datatable">
        <thead>
            <tr>
                <th width="10px"><input type="checkbox" id="chk_all" /></th>
                <th><?php echo lang('lbl_acctmfg1'); ?></th>
                <th><?php echo lang('lbl_acctmfg2'); ?></th>
                <th><?php echo lang('lbl_post_div'); ?></th>
                <th><?php echo lang('lbl_acctname'); ?></th>
                <th><?php echo lang('lbl_postcode'); ?></th>
                <th><?php echo lang('lbl_postdesc'); ?></th>
                <th width="40px" class="text-center status"><?php echo lang('lbl_status'); ?></th>
                <th width="80px" class="text-center action"><?php echo lang('lbl_action'); ?></th>
            </tr>
        </thead>
    </table>
</div>

<lang key="datatable" value="<?php echo $datatable; ?>"></lang>
<lang key="add_new" value="<?php echo lang('lbl_add_new'); ?>"></lang>
<lang key="edit" value="<?php echo lang('lbl_edit'); ?>"></lang>
<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>
<lang key="are_you_sure_to_delete_this_data" value="<?php echo lang('lbl_are_you_sure_to_delete_this_data'); ?>"></lang>
<lang key="no_data_selected" value="<?php echo lang('lbl_no_data_selected'); ?>"></lang>
<lang key="datas_selected" value="<?php echo lang('lbl_datas_selected'); ?>"></lang>
<lang key="are_you_sure_to_delete_the_selected_data" value="<?php echo lang('lbl_are_you_sure_to_delete_the_selected_data'); ?>"></lang>

<div class="modal fade dialog" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-one">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <h4 class="modal-title" id="myModalLabel"></h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <span class="msg"></span>
                </div>
                <form class="form-horizontal form-label-left" method="post" action="master_data/account/save" id="form">
  				    <ul  class="nav nav-tabs">
                        <li class="active">
                            <a href="#info" data-toggle="tab"><?php echo lang('lbl_account_info'); ?></a>
                        </li>
                        <li>
                            <a href="#access" data-toggle="tab"><?php echo lang('lbl_rights_on_department') ?></a>
                        </li>
                        <li>
                            <a href="#alocation" data-toggle="tab"><?php echo lang('lbl_allocation') ?></a>
                        </li>
                    </ul>
                                        
                    <div class="clearfix"></div><br />
                    
  				<input type="hidden" name="id" value="0" id="id" />
                <div class="tab-content">
                	<div class="tab-pane active" id="info">
                        
                        <div class="item form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-12" for="acctmfg1">
                                <?php echo lang('lbl_acctmfg1'); ?>
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input id="acctmfg1" class="form-control col-md-7 col-xs-12" name="acctmfg1" autocomplete="off" value="" type="text" required />
                            </div>
                        </div>
                        
                        <div class="item form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-12" for="acctmfg2">
                                <?php echo lang('lbl_acctmfg2'); ?>
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input id="acctmfg2" class="form-control col-md-7 col-xs-12" name="acctmfg2" autocomplete="off" value="" type="text" required />
                            </div>
                        </div>
                        
                        <div class="item form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-12" for="post_div">
                                <?php echo lang('lbl_post_div'); ?>
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input id="post_div" class="form-control col-md-7 col-xs-12" name="post_div" autocomplete="off" value="" type="text" required />
                            </div>
                        </div>
                        
                        <div class="item form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-12" for="acctname">
                                <?php echo lang('lbl_acctname'); ?>
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input id="acctname" class="form-control col-md-7 col-xs-12" name="acctname" autocomplete="off" value="" type="text" required />
                            </div>
                        </div>
                        
                        <div class="item form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-12" for="postcode">
                                <?php echo lang('lbl_postcode'); ?>
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input id="postcode" class="form-control col-md-7 col-xs-12" name="postcode" autocomplete="off" value="" type="text" required />
                            </div>
                        </div>
    
                        <div class="item form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-12" for="postdesc">
                                <?php echo lang('lbl_postdesc'); ?>
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input id="postdesc" class="form-control col-md-7 col-xs-12" name="postdesc" autocomplete="off" value="" type="text" required />
                            </div>
                        </div>
    
    
    
                        <div class="item form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-12" for="status">
                                <?php echo lang('lbl_status'); ?>
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <div class="radio inline-block">
                                    <label>
                                        <input type="radio" name="status" id="status1" value="1" checked /> <?php echo lang('lbl_active'); ?>
                                    </label>
                                </div>
                                <div class="radio inline-block">
                                    <label>
                                        <input type="radio" name="status" id="status0" value="0" /> <?php echo lang('lbl_inactive'); ?>
                                    </label>
                                </div>
                            </div>
                        </div>        
                    </div>
                

                    <div class="tab-pane" id="access">
                    <?php foreach($divisi as $m1){ ?>
						<div class="item form-group">
						    <label class="col-md-4 col-sm-4 col-xs-12"> &nbsp; &nbsp; &nbsp <?php echo lang('lbl_'.$m1->keterangan) ? lang('lbl_'.$m1->keterangan): $m1->keterangan; ?></label>
                               <div class="checkbox inline-block">
                                    <label>
                                    <input type="hidden" name="id_divisi[]" value="<?php echo $m1->id; ?>" />
                                    <input type="hidden" name="id_user_akses[<?php echo $m1->id; ?>]" />
  
									<input type="checkbox" name="edit[<?php echo $m1->id; ?>]" id="chk-edit-<?php echo $m1->id; ?>" value="1" /> <?php echo lang('lbl_edit'); ?>

                                    </label>
                               </div>
                        </div>                        
					<?php } ?>                                         
                 	</div>
			
                    <br />
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-2">
                            <button id="send" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_save'); ?></button>
                            <button type="reset" class="btn btn-danger btn-xs" onclick="$('#modal').modal('hide'); return false;"><?php echo lang('lbl_cancel'); ?></button>
                        </div>
                    </div>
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