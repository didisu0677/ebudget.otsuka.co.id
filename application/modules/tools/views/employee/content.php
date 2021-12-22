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
                <a class="btn btn-info btn-xs btn-import"><i class="fa fa-download"></i> &nbsp; <?php echo lang('lbl_import'); ?></a>
                <a class="btn btn-primary btn-xs btn-input" data-value="0"><i class="fa fa-plus"></i> &nbsp; <?php echo lang('lbl_add_new'); ?></a>
                <?php } ?>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="row-panel">
            <form class="form-panel">
                <label><?php echo lang('lbl_division'); ?></label>
                <select class="form-control" id="panel_kode_divisi">
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php foreach($divisi as $d){ ?>
                    <option value="<?php echo $d->noaccount; ?>"><?php echo $d->keterangan; ?></option>
                    <?php } ?>
                </select>
                <label><?php echo lang('lbl_branch'); ?></label>
                <select class="form-control" id="panel_kode_team">
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php foreach($branch as $d){ ?>
                    <option value="<?php echo $d->kode_branch; ?>"><?php echo $d->branch_name; ?></option>
                    <?php } ?>
                </select>
            </form>
        </div>
    </div>
    <table class="table table-striped table-bordered table-hover table-custom" id="datatable">
        <thead>
            <tr>
                <th width="10px"><input type="checkbox" id="chk_all" /></th>
                <th><?php echo lang('lbl_employee_id'); ?></th>
                <th><?php echo lang('lbl_name'); ?></th>
                <th><?php echo lang('lbl_level'); ?></th>
                <th><?php echo lang('lbl_phone'); ?></th>
                <th><?php echo lang('lbl_email'); ?></th>
                <th width="40px" class="text-center status"><?php echo lang('lbl_status'); ?></th>
                <th width="80px" class="text-center action"><?php echo lang('lbl_action'); ?></th>
            </tr>
        </thead>
    </table>
</div>

<lang key="upload" value="<?php echo lang('lbl_upload'); ?>"></lang>
<lang key="allowed_file" value="<?php echo lang('lbl_allowed_file'); ?>"></lang>
<lang key="timeout" value="<?php echo lang('lbl_timeout'); ?>"></lang>
<lang key="datatable" value="<?php echo $datatable; ?>"></lang>
<lang key="add_new" value="<?php echo lang('lbl_add_new'); ?>"></lang>
<lang key="edit" value="<?php echo lang('lbl_edit'); ?>"></lang>
<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>
<lang key="are_you_sure_to_delete_this_data" value="<?php echo lang('lbl_are_you_sure_to_delete_this_data'); ?>"></lang>
<lang key="no_data_selected" value="<?php echo lang('lbl_no_data_selected'); ?>"></lang>
<lang key="datas_selected" value="<?php echo lang('lbl_datas_selected'); ?>"></lang>
<lang key="are_you_sure_to_delete_the_selected_data" value="<?php echo lang('lbl_are_you_sure_to_delete_the_selected_data'); ?>"></lang>
<lang key="confirm_password_incorrect" value="<?php echo lang('lbl_confirm_password_incorrect'); ?>"></lang>
<lang key="empty_if_not_change" value="<?php echo lang('lbl_empty_if_not_change'); ?>"></lang>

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
                <form class="form-horizontal form-label-left" method="post" action="tools/employee/save" id="form">
                    <input type="hidden" name="id" value="0" id="id" />
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="nip">
                            <?php echo lang('lbl_employee_id'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="nip" class="form-control col-md-7 col-xs-12" name="nip" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="password">
                            <?php echo lang('lbl_password'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="password" class="form-control col-md-7 col-xs-12" name="password" autocomplete="off" value="" type="password" />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="confirm">
                            <?php echo lang('lbl_confirm'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="confirm" class="form-control col-md-7 col-xs-12" autocomplete="off" value="" type="password" />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="nama">
                            <?php echo lang('lbl_name'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="nama" class="form-control col-md-7 col-xs-12" name="nama" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="telepon">
                            <?php echo lang('lbl_phone'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="telepon" class="form-control col-md-7 col-xs-12" name="telepon" autocomplete="off" value="" type="text" />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="email">
                            <?php echo lang('lbl_email'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="email" class="form-control col-md-7 col-xs-12" name="email" autocomplete="off" value="" type="email" />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="kode_divisi">
                            <?php echo lang('lbl_division'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select id="kode_divisi" class="form-control col-md-7 col-xs-12" name="kode_divisi" onchange="get_team($(this).val(),'form')">
                                <option value=""></option>
                                <?php foreach($bisunit as $d){ ?>
                                <option value="<?php echo $d->kode; ?>"><?php echo $d->divisi; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div id="team"></div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="id_branch">
                            <?php echo lang('lbl_branch'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select id="id_branch" class="form-control col-md-7 col-xs-12" name="id_branch">
                                <option value=""></option>
                                <?php foreach($branch as $d){ ?>
                                <option value="<?php echo $d->id; ?>"><?php echo $d->branch_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="id_group">
                            <?php echo lang('lbl_level'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select id="id_group" class="form-control col-md-7 col-xs-12" name="id_group" required>
                                <option value=""></option>
                                <?php foreach($group as $d){ ?>
                                <option value="<?php echo $d->id; ?>"><?php echo $d->nama; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="tanggal_berhenti">
                            <?php echo lang('lbl_resign_date'); ?>
                        </label>
                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <input id="tanggal_berhenti" class="form-control col-md-3 col-xs-12 datepicker" name="tanggal_berhenti" autocomplete="off" value="" type="text" />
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
                <form class="form-horizontal form-label-left" method="post" action="tools/employee/import" id="form-import">
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="file">
                            <?php echo lang('lbl_file'); ?> (*.csv)
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <div class="input-group">
                                <input class="form-control" id="nama_file" disabled>
                                <input type="hidden" name="file" id="link_file" />
                                <span class="input-group-btn">
                                    <label class="btn btn-xs btn-info" id="btn-upload" for="upload-file"><?php echo lang('lbl_upload'); ?></label>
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
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="overwrite">
                            &nbsp;
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <div class="checkbox inline-block">
                                <label>
                                    <input type="checkbox" name="overwrite" value="1" /><?php echo lang('lbl_overwrite_exiting_data'); ?>
                                </label>
                            </div>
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