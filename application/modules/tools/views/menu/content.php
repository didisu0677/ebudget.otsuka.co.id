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
    <div class="fixed-content">
        <table class="table table-striped table-bordered table-hover table-custom">
            <thead>
                <tr>
                    <th width="10px"><input type="checkbox" id="chk_all" /></th>
                    <th><?php echo lang('lbl_menu'); ?></th>
                    <th><?php echo lang('lbl_target'); ?></th>
                    <th width="40px" class="text-center">#</th>
                    <th width="40px" class="text-center"><?php echo lang('lbl_status'); ?></th>
                    <th width="80px" class="text-center"><?php echo lang('lbl_action'); ?></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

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
                <form class="form-horizontal form-label-left" method="post" action="tools/menu/save" id="form">
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="parent_id">
                            <?php echo lang('lbl_parent'); ?>
                        </label>
                        <div class="col-md-10 col-sm-10 col-xs-12">
                            <input type="hidden" name="id" id="id" value="" />
                            <select id="parent_id" class="form-control col-md-7 col-xs-12" name="parent_id" required>
                                <option value="0"></option>
                            </select>
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="nama">
                            <?php echo lang('lbl_menu'); ?>
                        </label>
                        <div class="col-md-10 col-sm-10 col-xs-12">
                            <input id="nama" class="form-control col-md-7 col-xs-12" name="nama" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="target">
                            <?php echo lang('lbl_target'); ?>
                        </label>
                        <div class="col-md-10 col-sm-10 col-xs-12">
                            <input id="target" class="form-control col-md-7 col-xs-12" name="target" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="akses">
                            <?php echo lang('lbl_access'); ?>
                        </label>
                        <div class="col-md-10 col-sm-10 col-xs-12">
                            <div class="checkbox inline-block">
                                <label>
                                    <input type="checkbox" name="akses_view" value="1" checked disabled /> <?php echo lang('lbl_view'); ?>
                                </label>
                            </div>
                            <div class="checkbox inline-block">
                                <label>
                                    <input type="checkbox" name="akses_input" id="akses_input" value="1" /> <?php echo lang('lbl_input'); ?>
                                </label>
                            </div>
                            <div class="checkbox inline-block">
                                <label>
                                    <input type="checkbox" name="akses_edit" id="akses_edit" value="1" /> <?php echo lang('lbl_edit'); ?>
                                </label>
                            </div>
                            <div class="checkbox inline-block">
                                <label>
                                    <input type="checkbox" name="akses_delete" id="akses_delete" value="1" /> <?php echo lang('lbl_delete'); ?>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="urutan">
                            <?php echo lang('lbl_order'); ?>
                        </label>
                        <div class="col-md-2 col-sm-2 col-xs-6">
                            <input id="urutan" class="form-control col-md-7 col-xs-12" name="urutan" autocomplete="off" value="" type="number" required />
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