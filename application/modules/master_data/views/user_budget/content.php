<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
            <div class="pull-right">
                <?php if($access['delete']) { ?>
                <a class="btn btn-danger btn-xs" id="btn-lock-selected"><i class="fa fa-edit"></i> &nbsp; <?php echo 'Lock all user'; ?></a>
                <?php } if($access['input']) { ?>
	            <a class="btn btn-info btn-xs btn-import" id="btn-unlock-selected"><i class=""></i> &nbsp; <?php echo 'Un-Lock all user'; ?></a>
                <a class="btn btn-primary btn-xs btn-input" data-value="0"><i class="fa fa-plus"></i> &nbsp; <?php echo lang('lbl_add_new'); ?></a>
                <?php } ?>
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
              </form>
        </div>
    </div>
    <table class="table table-striped table-bordered table-hover table-custom" id="datatable">
        <thead>
            <tr>
                <th width="40px"><?php echo lang('lbl_no'); ?></th>
                <th width="150px"><?php echo lang('lbl_username'); ?></th>
                <th width="230px"><?php echo lang('lbl_name'); ?></th>
				<th><?php echo lang('lbl_division'); ?></th>
				<th><?php echo 'Tipe User'; ?></th>
                <th><?php echo 'Tahun Budget'; ?></th>
                <th width="40px" class="text-center status"><?php echo lang('lbl_status'); ?></th>
                <th width="80px" class="text-center action"><?php echo lang('lbl_action'); ?></th>
            </tr>
        </thead>
    </table>
</div>


<lang key="edit" value="<?php echo lang('lbl_edit'); ?>"></lang>
<lang key="quantity" value="<?php echo lang('lbl_quantity'); ?>"></lang>
<lang key="remove" value="<?php echo lang('lbl_remove'); ?>"></lang>

<lang key="datatable" value="<?php echo $datatable; ?>"></lang>
<lang key="add_new" value="<?php echo lang('lbl_add_new'); ?>"></lang>
<lang key="edit" value="<?php echo lang('lbl_edit'); ?>"></lang>
<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>
<lang key="are_you_sure_to_delete_this_data" value="<?php echo lang('lbl_are_you_sure_to_delete_this_data'); ?>"></lang>
<lang key="no_data_selected" value="<?php echo lang('lbl_no_data_selected'); ?>"></lang>
<lang key="datas_selected" value="<?php echo lang('lbl_datas_selected'); ?>"></lang>
<lang key="are_you_sure_to_delete_the_selected_data" value="<?php echo lang('lbl_are_you_sure_to_delete_the_selected_data'); ?>"></lang>
<lang key="are_you_sure_to_lock_all_user" value="<?php echo lang('lbl_are_you_sure_to_lock_all_user'); ?>"></lang>
<lang key="are_you_sure_to_unlock_all_user" value="<?php echo lang('lbl_are_you_sure_to_unlock_all_user'); ?>"></lang>
<lang key="confirm_password_incorrect" value="<?php echo lang('lbl_confirm_password_incorrect'); ?>"></lang>
<lang key="empty_if_not_change" value="<?php echo lang('lbl_empty_if_not_change'); ?>"></lang>

<div class="modal fade dialog" id="modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                <form class="form-horizontal form-label-left" method="post" action="master_data/user_budget/save" id="form">
                    <input type="hidden" name="id" value="0" id="id" />
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="name">
                            <?php echo lang('lbl_name'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select id="name" class="form-control col-md-6 col-xs-12" name="name" required>
                                <option value=""></option>
                                <?php foreach($user_budget as $g){ ?>
                                <option value="<?php echo $g->username; ?>"><?php echo trim($g->nama); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                      <div class="item form-group">
                    
                        <div class="col-md-9 col-sm-9 col-xs-12" id="username" >
                        	<input type ="hidden" id="username" class="form-control col-md-6 col-xs-12" name="username" autocomplete="off" value="" type="text" required />
                        </div>                        



                    </div>
                    

                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="id_alokasi">
                            <?php echo 'Alocation Type'; ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select id="id_alokasi" class="form-control col-md-6 col-xs-12" name="id_alokasi" required>
                                <option value=""></option>
                                <?php foreach($alokasi as $g){ ?>
                                <option value="<?php echo $g->id_alokasi; ?>"><?php echo $g->nama_alokasi; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="subaccount">
                            <?php echo 'Sub Account'; ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select id="subaccount" class="form-control col-md-6 col-xs-12" name="subaccount[]" multiple="multiple" required>
                                <option value=""></option>
                                <?php foreach($subaccount as $g){ ?>
                                <option value="<?php echo $g->subaccount_code; ?>"><?php echo $g->subaccount_code.' - '.$g->subaccount_desc; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="account">
                            <?php echo 'Account'; ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select id="account" class="form-control col-md-6 col-xs-12" name="account[]" multiple="multiple" required>
                                <option value=""></option>
                                <?php foreach($m_account as $g){ ?>
                                <option value="<?php echo $g->acctmfg1; ?>"><?php echo $g->acctmfg1.' - '.$g->acctname; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="tahun_budget">
                            <?php echo lang('lbl_budget_year'); ?>
                        </label>
                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <input type="number" min="2000" max="<?php echo date('Y')+1; ?>" name="tahun_budget" id="tahun_budget" class="form-control" value="<?php echo date('Y')+1; ?>" autocomplete="off" />
                        </div>
                    </div>	
                                        <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="status">
                            <?php echo lang('lbl_status'); ?>
                        </label>
                        <div class="col-md-10 col-sm-10 col-xs-12">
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