<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
            <div class="pull-right">
                <?php if($access['input']) { ?>
                <a class="btn btn-info btn-xs btn-import"><i class="fa fa-download"></i> &nbsp; <?php echo lang('lbl_import'); ?></a>
                <?php } ?>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="row-panel">
            <form class="form-panel">
                <label><?php echo lang('lbl_branch'); ?></label>
                <select class="form-control" id="panel_branch">
                	<option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php foreach($branch as $d){ ?>
                    <option value="<?php echo $d->kode_branch; ?>"><?php echo $d->branch_name; ?></option>
                    <?php } ?>
                </select>

                <label><?php echo lang('lbl_division'); ?></label>
                <select class="form-control" id="panel_kode_divisi">
                	<option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php foreach($divisi as $d){ ?>
                    <option value="<?php echo $d->noaccount; ?>"><?php echo $d->keterangan; ?></option>
                    <?php } ?>
                </select>
                <label><?php echo lang('lbl_gl_account'); ?></label>
                <select class="form-control" id="panel_kode_account">
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php foreach($gl_account as $d){ ?>
                    <option value="<?php echo $d->acctmfg1; ?>"><?php echo $d->acctname; ?></option>
                    <?php } ?>
                </select>
                <label><?php echo lang('lbl_year'); ?></label>
                <select class="form-control" id="panel_year">
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php for($i = date('Y'); $i >= $start_year; $i--){ ?>
                    <option value="<?php echo $i; ?>"<?php if($i == date('Y')) echo ' selected'; ?>><?php echo $i; ?></option>
                    <?php } ?>
                </select>

            </form>
        </div>
    </div>
    <table class="table table-striped table-bordered table-hover table-custom" id="datatable">
        <thead>
            <tr>
                <th width="10px"><?php echo lang('lbl_number'); ?></th>
                <th><?php echo lang('lbl_branch'); ?></th>
                <th><?php echo lang('lbl_posting_date'); ?></th>
                <th><?php echo lang('lbl_gl_account'); ?></th>
                <th><?php echo lang('lbl_gl_description'); ?></th>
                <th><?php echo lang('lbl_sub_account_code'); ?></th>
                <th><?php echo lang('lbl_sub_account_description'); ?></th>
                <th><?php echo lang('lbl_cost_center'); ?></th>
                <th><?php echo lang('lbl_cost_center_description'); ?></th>
                <th width="300px"><?php echo lang('lbl_description'); ?></th>
                <th><?php echo lang('lbl_bc_debit'); ?></th>
                <th><?php echo lang('lbl_bc_credit'); ?></th>                                                               

            </tr>
        </thead>
    </table>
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
                <form class="form-horizontal form-label-left" method="post" action="budget/gl_expenses/import" id="form-import">
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="file">
                            <?php echo lang('lbl_file'); ?> (*.csv)
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <div class="input-group">
                                <input class="form-control" id="nama_file" disabled>
                                <input type="hidden" name="file" id="link_file" />
                                <input type="hidden" name="tahun" id="tahun" />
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