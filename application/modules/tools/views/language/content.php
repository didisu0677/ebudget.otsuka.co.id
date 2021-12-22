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
                    <th><?php echo lang('lbl_language'); ?></th>
                    <th width="40px" class="text-center"><?php echo lang('lbl_flag'); ?></th>
                    <th width="80px" class="text-center"><?php echo lang('lbl_action'); ?></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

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
                <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_add_new'); ?></h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <span class="msg"></span>
                </div>
                <form class="form-horizontal form-label-left" method="post" action="tools/language/add" id="form">
                    <div class="item form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="bahasa">
                            <?php echo lang('lbl_language'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="bahasa" class="form-control col-md-7 col-xs-12" name="bahasa" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>                                    
                    <div class="item form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="textarea">
                            <?php echo lang('lbl_flag'); ?><br />
                            <small><?php echo lang('lbl_recomended'); ?> : 16 x 12 (px)</small>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <div class="thumbnail">
                                <img src="application/language/english/flag.png" id="image-upload" />
                            </div>
                            <br />
                            <label for="upload-icon" class="btn btn-info btn-xs" id="btn-upload"><?php echo lang('lbl_upload'); ?></label>
                            <input type="hidden" name="icon" id="icon" value="" />
                            <input type="hidden" name="old_icon" id="icon-old" value="flag.png" />
                        </div>
                    </div>
                    <br />
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-4">
                            <button id="send" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_save'); ?></button>
                            <button type="reset" class="btn btn-danger btn-xs" onclick="$('#modal').modal('hide'); return false;"><?php echo lang('lbl_cancel'); ?></button>
                        </div>
                    </div>
                </form>                                
                <form id="file-upload" action="upload" method="POST" enctype="multipart/form-data" class="hidden">
                    <input type="hidden" name="file" value="temp_folder">
                    <input type="hidden" name="image_width" value="16">
                    <input type="hidden" name="image_height" value="12">
                    <input type="file" name="image" id="upload-icon"/>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade dialog" id="modal-edit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-one">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_edit'); ?></h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <span class="msg"></span>
                </div>
                <form class="form-horizontal form-label-left" method="post" action="tools/language/edit" id="form-edit">
                    <div class="form-list"></div>
                    <br />
                    <div class="form-group" id="form-button">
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