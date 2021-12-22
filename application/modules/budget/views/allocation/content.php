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
                <th><?php echo 'Allocation'; ?></th>
                <th><?php echo 'Total % Allocation'; ?></th>
                <th><?php echo 'Last Processed'; ?></th>
                <th><?php echo 'Processed by'; ?></th>
                <th width="100px" class="text-center action"><?php echo lang('lbl_action'); ?></th>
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
                <form class="form-horizontal form-label-left" method="post" action="budget/allocation/save" id="form">
                    <input type="hidden" name="id" value="0" id="id" />
                    
                     <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="kode_proses">
                            <?php echo 'Code'; ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="kode_proses" class="form-control col-md-7 col-xs-12" name="kode_proses" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="nama">
                            <?php echo 'Allocation'; ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="nama" class="form-control col-md-7 col-xs-12" name="nama" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="kode_divisi">
                            <?php echo 'Aloc. Department'; ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select id="kode_divisi" class="form-control col-md-6 col-xs-12" name="kode_divisi[]" multiple="multiple" required>
                                <option value=""></option>
                                <?php foreach($department as $g){ ?>
                                <option value="<?php echo $g->noaccount; ?>"><?php echo $g->noaccount.' - '.$g->keterangan; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="sub_account">
                            <?php echo 'Product'; ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select id="sub_account" class="form-control col-md-6 col-xs-12" name="sub_account[]" multiple="multiple" required>
                                <option value=""></option>
                                <?php foreach($sub_account as $g){ ?>
                                <option value="<?php echo $g->subaccount_code; ?>"><?php echo $g->subaccount_code.' - '.$g->subaccount_desc; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                                        
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="tahun_budget">
                            <?php echo lang('lbl_year'); ?>
                        </label>
                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <input type="number" min="2000" max="<?php echo date('Y')+1; ?>" name="tahun" id="tahun" class="form-control" value="<?php echo date('Y')+1; ?>" autocomplete="off" />
                        </div>
                    </div> 
                                                                                   
                    <br />
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-2">
                            <button id="send" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_save'); ?></button>
                            <button type="reset" class="btn btn-danger btn-xs" onclick="$('#modal').modal('hide'); return false;"><?php echo lang('lbl_cancel'); ?></button>
                        </div>
                    </div>
                    
                    </br>
                       	<div class ="item form form-group">
                            <div class="row">
                                <div class="col-md-12">
                                    <button id="btn-alocation" type="submit" class="btn btn-block btn-primary btn-xs"><?php echo lang('lbl_alocation_process'); ?></button>
                                </div>
                            </div>
                            
                            
                            <br>
                            <div class="row">    
                                <div class="col-md-12">
                                    <button id="btn-alocation-cimload" type="submit" class="btn btn-block btn-primary btn-xs"><?php echo 'Allocation Proses Cimload'; ?></button>
                                </div>
                            </div>
                            
                            <div class="spinner-ln" id="loader">
                                <div class="rect1"></div>
                                <div class="rect2"></div>
                                <div class="rect3"></div>
                                <div class="rect4"></div>
                                <div class="rect5"></div>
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