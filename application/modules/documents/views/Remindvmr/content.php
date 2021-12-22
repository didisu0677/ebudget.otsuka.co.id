<head>
    <base href="<?php echo base_url(); ?>" />
    <link href="userdata/site-profile/<?php echo $site_favicon; ?>" rel="shortcut icon" />
    <link rel="stylesheet" href="templates/css/bootstrap.min.css" />
    <link rel="stylesheet" href="templates/css/font-awesome.min.css" />
    <link rel="stylesheet" href="templates/css/main.css" />
    <link rel="stylesheet" href="templates/css/jquery.jOrgChart.css" />
</head>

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
            	<button class="btn btn-success btn-xs" type="button" id="export"><?php echo 'Refresh Data SIM dan Email'; ?></button>

            </div>
            <div class="clearfix"></div>
        </div>
        
        <div class="row-panel">
            <form class="form-panel">
                <label><?php echo lang('lbl_jnsvehicle'); ?></label>
                <select class="form-control" id="panel_jenis_vehicle">
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php foreach($jnsvehicle as $d){ ?>
                    <option value="<?php echo $d->jns; ?>"><?php echo $d->nama; ?></option>
                    <?php } ?>
                </select>
            </form>
        </div>
    </div>
    <table class="table table-striped table-bordered table-hover table-custom" id="datatable">
        <thead>
            <tr>
                <th width="10px"><input type="checkbox" id="chk_all" /></th>
                <th width="40px"><?php echo lang('lbl_ve_user'); ?></th>
                <th width="200px"><?php echo lang('lbl_ve_username'); ?></th>
                <th><?php echo lang('lbl_ve_key_string'); ?></th>
                <th><?php echo lang('lbl_jnsvehicle'); ?></th>
                <th><?php echo lang('lbl_ve_desc'); ?></th>
                <th><?php echo lang('lbl_ve_year'); ?></th>
                <th><?php echo lang('lbl_ve_simdate'); ?></th>
                <th><?php echo lang('lbl_ve_ownership'); ?></th>
                <th width="200px"><?php echo lang('lbl_email'); ?></th>
                <th width="200px"><?php echo lang('lbl_ccemail'); ?></th>
                
                <th width="40px" class="text-center status"><?php echo lang('lbl_status'); ?></th>
                <th width="80px" class="text-center action"><?php echo lang('lbl_action'); ?></th>
            </tr>
        </thead>
    </table>
</div>

<lang key="datatable" value="<?php echo $datatable; ?>"></lang>
<lang key="remove" value="<?php echo lang('lbl_remove'); ?>"></lang>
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
                <form class="form-horizontal form-label-left" method="post" action="documents/remindervmr/save" id="form">
                    <input type="hidden" name="id" value="0" id="id" />
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="ve_key_string">
                            <?php echo lang('lbl_ve_key_string'); ?>
                        </label>
                        <div class="col-md-5 col-sm-5 col-xs-12">
                            <input id="ve_key_string" class="form-control col-md-7 col-xs-12" name="ve_key_string" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="ve_desc">
                            <?php echo lang('lbl_ve_desc'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="ve_desc" class="form-control col-md-7 col-xs-12" name="ve_desc" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="ve_year">
                            <?php echo lang('lbl_ve_year'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="ve_year" class="form-control col-md-7 col-xs-12" name="ve_year" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="ve_user">
                            <?php echo lang('lbl_ve_user'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="ve_user" class="form-control col-md-7 col-xs-12" name="ve_user" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="ve_nmuser">
                            <?php echo lang('lbl_ve_username'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="ve_nmuser" class="form-control col-md-7 col-xs-12" name="ve_nmuser" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="ve_simdate">
                            <?php echo lang('lbl_ve_simdate'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="ve_simdate" class="form-control datepicker" name="ve_simdate" autocomplete="off" value="<?php echo date("Y-m-d"); ?>"  type="text" placeholder= "dd-mm-yyyy"  />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="ve_ownershipdate">
                            <?php echo lang('lbl_ve_ownership'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="ve_ownershipdate" class="form-control datepicker" name="ve_ownershipdate" autocomplete="off" value="<?php echo date("Y-m-d"); ?>" type="text" placeholder= "dd-mm-yyyy" />
                        </div>
                    </div>
                   
		
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="ve_email">
                            <?php echo lang('lbl_email'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="ve_email" class="form-control col-md-7 col-xs-12" name="ve_email" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                                        
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="ve_emailatasan">
                            <?php echo lang('lbl_ccemail'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <textarea input type ="textarea" id="ve_emailatasan" class="form-control col-md-7 col-xs-12" name="ve_emailatasan" autocomplete="off" value="" type="text" placeholder="Gunakan tanda pemisah koma (,) dan spasi untuk pengisian lebih dari satu email" ></textarea>         
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="status">
                            <?php echo lang('lbl_status'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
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
                        <div class="col-md-6 col-md-offset-3">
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