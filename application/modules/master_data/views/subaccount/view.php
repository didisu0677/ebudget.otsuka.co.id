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
                <th><?php echo lang('lbl_code'); ?></th>
                <th><?php echo lang('lbl_description'); ?></th>    
                <th><?php echo '% Alocation'; ?></th>  
                <th><?php echo 'Division'; ?></th>             
                <th width="40px" class="text-center status"><?php echo lang('lbl_status'); ?></th>
                <th width="100px" class="text-center action"><?php echo lang('lbl_action'); ?></th>
            </tr>
        </thead>
    </table>
</div>

<lang key="quantity" value="<?php echo lang('lbl_quantity'); ?>"></lang>
<lang key="remove" value="<?php echo lang('lbl_remove'); ?>"></lang>
<lang key="datatable" value="<?php echo $datatable; ?>"></lang>
<lang key="upload" value="<?php echo lang('lbl_upload'); ?>"></lang>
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
                <form class="form-horizontal form-label-left" method="post" action="master_data/subaccount/save" id="form">
                    <input type="hidden" name="id" value="0" id="id" />
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="subaccount_code">
                            <?php echo lang('lbl_code'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="subaccount_code" class="form-control col-md-7 col-xs-12" name="subaccount_code" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="subaccount_desc">
                            <?php echo lang('lbl_description'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="subaccount_desc" class="form-control col-md-7 col-xs-12" name="subaccount_desc" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="prsn_aloc">
                            <?php echo '% Alocation'; ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="prsn_aloc" class="form-control col-md-7 col-xs-12" name="prsn_aloc" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="bisunit">
                            <?php echo 'Division'; ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="bisunit" class="form-control col-md-7 col-xs-12" name="bisunit" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="nip">
                            <?php echo 'Aloc. Department'; ?>
                        </label>
                        <div class="col-md-5 col-sm-5 col-xs-5">
                            <select id="nip" class="form-control col-md-7 col-xs-12" name="nip[]" required></select>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <input type="text" name="jml[]" class="form-control col-md-7 col-xs-12 jml" autocomplete="off" placeholder="<?php echo '% alocation'; ?>" required />
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                        	<a href="javascript:;" id="add-employee" class="btn btn-xs btn-primary"><i class="fa fa-plus"></i> <?php echo lang('lbl_add'); ?></a>
                        </div>
                    </div>
                    <div id="employee-list"></div>
                                        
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
                                                                                   
                    <br />
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-2">
                            <button id="send" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_save'); ?></button>
                            <button type="reset" class="btn btn-danger btn-xs" onclick="$('#modal').modal('hide'); return false;"><?php echo lang('lbl_cancel'); ?></button>
                        </div>
                    </div>
                </form>
                <form id="file-upload" action="upload" method="POST" enctype="multipart/form-data" class="hidden">
                    <input type="hidden" name="file" value="temp_folder">
                    <input type="hidden" name="image_width" value="1440">
                    <input type="hidden" name="image_height" value="301">
                    <input type="file" name="image" id="upload-icon"/>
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